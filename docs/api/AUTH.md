# API Authentication — Thiết kế cho app mobile

> Thiết kế xác thực API để app mobile dùng được, tách khỏi session cookie của web.
>
> Cập nhật: 2026-11-28

---

## 1. Vấn đề hiện tại

| Vấn đề | Chi tiết |
|---|---|
| **Chỉ có session cookie** | Web dùng session (Jetstream + Fortify). App không giữ được cookie. |
| **Sanctum chưa bật token** | `config/sanctum.php` `guard => ['web']`; model `User` chưa có `HasApiTokens` |
| **`auth:sanctum` redirect 302** | Thay vì 401 JSON, gây hiểu nhầm là endpoint chết |
| **Chưa có endpoint cấp token** | Không có `POST /api/v1/auth/token` |

---

## 2. Thiết kế đề xuất — Sanctum Personal Access Token

### 2.1. Vì sao chọn Sanctum

| Tiêu chí | Sanctum | Passport | JWT tự chế |
|---|---|---|---|
| Đã cài sẵn | ✅ `laravel/sanctum ^4.0` | ❌ | ❌ |
| Độ phức tạp | Thấp — 1 trait + 1 migration | Cao — OAuth2 full | Trung bình |
| Phù hợp app mobile first-party | ✅ Đúng use case | Cho third-party OAuth | Được |
| Revoke token | ✅ Có sẵn | ✅ | Phải tự làm |
| Ability/scope | ✅ Có | ✅ | Phải tự làm |

**Chọn Sanctum** — đã cài, đúng use case (app first-party của chính công ty), không cần OAuth2 flow phức tạp.

### 2.2b. Bắt buộc 2FA (task 442)

**Nguyên tắc: API KHÔNG được yếu hơn web.** Nếu user đã bật 2FA trên web thì API cũng phải yêu cầu.

#### Phân loại trạng thái

| `two_factor_secret` | `two_factor_confirmed_at` | Trạng thái | API hành vi |
|---|---|---|---|
| `null` | `null` | Chưa bật | **Cấp token luôn** |
| có | `null` | Đã tạo, chưa confirm | **Cấp token luôn** (Fortify `confirm => true` coi là chưa bật) |
| có | có | **Đã bật** | **Yêu cầu 2FA** |

#### Luồng 2 bước

**Bước 1 — `POST /api/v1/auth/token`**

User chưa bật 2FA → cấp token như cũ.

User đã bật 2FA → **không cấp token**, trả:

```json
{
  "two_factor_required": true,
  "challenge_token": "0hWWeVGGf1dZuLCS8xQk...",
  "expires_at": "2026-12-07T05:30:00+07:00",
  "ttl": 300,
  "methods": ["totp", "recovery_code"]
}
```

HTTP **200** (không phải lỗi — đây là bước xác thực bổ sung).

**Bước 2 — `POST /api/v1/auth/two-factor`**

```json
{ "challenge_token": "...", "code": "123456" }
```

hoặc:

```json
{ "challenge_token": "...", "recovery_code": "abc123def4-xyz789ghi0" }
```

Thành công → cấp token:

```json
{
  "token": "9|yyyyy",
  "abilities": ["*"],
  "expires_at": "...",
  "user": { ... },
  "two_factor_confirmed": true
}
```

#### Xử lý lỗi

| Trường hợp | HTTP | Message |
|---|---|---|
| Mã sai, còn lượt | **422** | "Mã xác thực không đúng. Còn N lần thử." |
| Hết 5 lượt | **429** | "Quá nhiều lần thử. Vui lòng đăng nhập lại." |
| Challenge không tồn tại / hết hạn | **422** | "Phiên xác thực đã hết hạn. Vui lòng đăng nhập lại." |
| Recovery code đã dùng | **422** | (như mã sai) |

#### Chống brute force — 4 lớp

| Lớp | Thông số |
|---|---|
| Rate limit route | `throttle:5,1` (5 lần/phút/IP) |
| Đếm số lần sai theo challenge | **5 lần** → huỷ challenge |
| TTL challenge | **5 phút** |
| Log | `Log::warning` mọi lần thất bại (không log mã/challenge) |

Tổng: 5 challenge × 5 lần = 25 lần / 5 phút. Xác suất đoán mã 6 số (1/1.000.000) không đáng kể.

#### Lưu trữ challenge — Cache

```
Cache key : api:2fa:challenge:{64 ký tự random}
TTL       : 5 phút
Nội dung  : user_id, device, attempts, started
Dùng 1 lần: xoá sau khi xác thực thành công
```

**Lưu ý hạ tầng:** hiện `CACHE_DRIVER=file` — chạy tốt trên 1 server. Nếu scale nhiều server phải đổi sang `redis`/`memcached`.

#### Thu hồi token cũ — bắt buộc sau khi deploy

Token cấp trước task 442 **không qua 2FA** và còn sống tới 30 ngày.

```bash
php artisan api:revoke-tokens --dry-run     # đếm trước
php artisan api:revoke-tokens               # thu hồi tất cả
php artisan api:revoke-tokens --user=9      # chỉ 1 user
php artisan api:revoke-tokens --expired-only
```

**Hành vi client:** request kế tiếp nhận **401** → app **tự logout**, không cần thông báo riêng.

#### Tương thích ngược

| Tình huống | Trước | Sau |
|---|---|---|
| User chưa bật 2FA + app cũ | OK | **OK** (không đổi) |
| User đã bật 2FA + app cũ | OK (lỗ hổng) | Nhận `two_factor_required` → **phải cập nhật app** |
| Token cũ | Sống 30 ngày | **Thu hồi** khi chạy command |

---

### 2.3. Luồng xác thực

```
┌─────────┐                                    ┌──────────┐
│   APP   │                                    │  Portal  │
└────┬────┘                                    └────┬─────┘
     │                                              │
     │ 1. POST /api/v1/auth/token                   │
     │    { email, password, device_name }          │
     │─────────────────────────────────────────────>│
     │                                              │
     │                              ┌───────────────┴──────────────┐
     │                              │ Verify password (Hash::check)│
     │                              │ Tạo personal access token    │
     │                              └───────────────┬──────────────┘
     │ 2. { token, abilities, expires_at }          │
     │<─────────────────────────────────────────────│
     │                                              │
     │ 3. Lưu token vào secure storage              │
     │    (Keychain iOS / EncryptedSharedPrefs      │
     │     Android)                                 │
     │                                              │
     │ 4. GET /api/v1/me                            │
     │    Authorization: Bearer <token>             │
     │─────────────────────────────────────────────>│
     │                                              │
     │                              ┌───────────────┴──────────────┐
     │                              │ Sanctum verify token         │
     │                              │ Trả user info                │
     │                              └───────────────┬──────────────┘
     │ 5. { data: { id, name, email, ... } }        │
     │<─────────────────────────────────────────────│
     │                                              │
```

### 2.3. Token lifecycle

| Sự kiện | Hành vi |
|---|---|
| Đăng nhập | Tạo token mới, **cho phép nhiều token** (1 thiết bị = 1 token) |
| Hết hạn | `expires_at = now()->addDays(30)` — app phải refresh |
| Đăng xuất | `POST /api/v1/auth/revoke` → xóa token hiện tại |
| Đổi mật khẩu | Xóa **tất cả** token của user (bảo mật) |
| Bị khóa tài khoản | Xóa tất cả token |

---

## 3. Triển khai — code mẫu

### 3.1. Bật `HasApiTokens`

```php
// app/Models/User.php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;   // ← thêm

class User extends Authenticatable
{
    use HasApiTokens;   // ← thêm
    // ...
}
```

### 3.2. Migration Sanctum (nếu chưa có)

```bash
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
php artisan migrate
```

> **Lưu ý:** máy dev không kết nối DB từ shell (xem `TOOLS.md` §"Môi trường thực thi"). Chạy migration trên server có kết nối DB, hoặc nhờ Sếp.

### 3.3. Controller cấp token

```php
// diepxuan/laravel-catalog/src/Http/Api/V1/AuthController.php
namespace Diepxuan\Catalog\Http\Api\V1;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

final class AuthController
{
    public function token(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email'       => ['required', 'email'],
            'password'    => ['required', 'string'],
            'device_name' => ['required', 'string', 'max:100'],
        ]);

        $user = User::where('email', $data['email'])->first();

        if (!$user || !Hash::check($data['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Email hoặc mật khẩu không đúng.'],
            ]);
        }

        // 1 thiết bị = 1 token: xoá token cũ cùng device_name (nếu có)
        $user->tokens()->where('name', $data['device_name'])->delete();

        $token = $user->createToken(
            $data['device_name'],
            ['*'],
            now()->addDays(30)
        );

        return response()->json([
            'token'      => $token->plainTextToken,
            'abilities'  => ['*'],
            'expires_at' => now()->addDays(30)->toIso8601String(),
            'user'       => [
                'id'    => $user->id,
                'name'  => $user->name,
                'email' => $user->email,
            ],
        ]);
    }

    public function revoke(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Đã đăng xuất.']);
    }
}
```

### 3.4. Routes

```php
// diepxuan/laravel-catalog/routes/api.php
Route::prefix('v1')->group(function (): void {
    // Public
    Route::post('auth/token', [AuthController::class, 'token'])
        ->middleware('throttle:5,1')          // 5 lần/phút, chống brute force
        ->name('api.auth.token');

    // Protected
    Route::middleware(['auth:sanctum', 'throttle:60,1'])->group(function (): void {
        Route::post('auth/revoke', [AuthController::class, 'revoke'])->name('api.auth.revoke');
        Route::get('me', MeController::class)->name('api.me');
        // ... các resource khác
    });
});
```

### 3.5. Trả 401 JSON thay vì redirect

```php
// bootstrap/app.php
->withExceptions(function (Exceptions $exceptions): void {
    $exceptions->shouldRenderJsonWhen(
        fn (Request $request) => $request->is('api/*') || $request->expectsJson()
    );
})
```

### 3.6. CORS

```php
// config/cors.php
return [
    'paths' => ['api/*'],
    'allowed_methods' => ['*'],
    'allowed_origins' => [
        'https://app.diepxuan.io.vn',   // web app (nếu có)
        'capacitor://localhost',        // Capacitor iOS
        'http://localhost',             // dev
    ],
    'allowed_headers' => ['*'],
    'exposed_headers' => [],
    'max_age' => 0,
    'supports_credentials' => false,    // dùng Bearer token, không cần cookie
];
```

> App native (React Native / Flutter) **không bị CORS** vì không phải browser. CORS chỉ cần nếu app chạy web view / Capacitor.

---

## 4. Bảo mật

### 4.1. Yêu cầu bắt buộc

| Yêu cầu | Cách làm |
|---|---|
| HTTPS only | Bắt buộc — token truyền qua header |
| Token lưu an toàn | Keychain (iOS) / EncryptedSharedPreferences (Android) — **không** AsyncStorage thường |
| Không log token | Cấu hình middleware ẩn `Authorization` header khỏi log |
| Rate limit login | `throttle:5,1` cho `auth/token` |
| Token hết hạn | 30 ngày, app phải refresh hoặc đăng nhập lại |
| Revoke khi đổi mật khẩu | Observer trên `User::updating` |

### 4.2. Ability / scope (nếu cần phân quyền)

```php
$token = $user->createToken('ios-app', [
    'doi-tuong:read',
    'hoa-don-ban:read',
    'hoa-don-ban:write',
]);
```

Kiểm tra trong controller:

```php
if (!$request->user()->tokenCan('hoa-don-ban:write')) {
    abort(403, 'Không có quyền thực hiện.');
}
```

### 4.3. Ràng buộc nghiệp vụ — không được bỏ qua

App **không được** bypass các guard nghiệp vụ đã có trên web:

| Guard | Áp dụng cho API |
|---|---|
| `KhoaSo::assertDocumentDateNotLocked()` | POST/PUT/DELETE chứng từ |
| Kiểm tra `ksd` (khóa sử dụng) | Danh mục inactive không cho dùng |
| Cờ `iskh`/`isncc`/`isnv` | Không hardcode, lấy từ client |
| Đủ 35 cột NOT NULL | Payload ARDMKH |
| Chính xác mã (`firstExactMatch`) | Tra cứu đối tượng |

---

## 5. So sánh: web dùng session, app dùng token

| Khía cạnh | Web (hiện tại) | App (đề xuất) |
|---|---|---|
| Cơ chế | Session cookie (`diepxuan_portal_session`) | Bearer token (Sanctum) |
| Lưu ở client | Browser cookie jar | Keychain / EncryptedPrefs |
| Hết hạn | `SESSION_LIFETIME=120` phút | 30 ngày |
| CSRF | Bắt buộc (`_token`) | Không cần (stateless) |
| Multi-device | 1 session / browser | N token / N thiết bị |
| Logout | `POST /logout` (Fortify) | `POST /api/v1/auth/revoke` |
| Route middleware | `web` + `CorpAutoLogin` | `api` + `auth:sanctum` |

**Quan trọng:** hai cơ chế **song song, độc lập**. Thêm API không ảnh hưởng web, và ngược lại.

---

## 6. Checklist triển khai

- [ ] `HasApiTokens` trên `User`
- [ ] Migration `personal_access_tokens` đã chạy trên server
- [ ] `bootstrap/app.php` render JSON cho `api/*`
- [ ] `config/cors.php` cấu hình đúng origin
- [ ] `config/sanctum.php` rà lại (stateful domains nếu cần)
- [ ] `POST /api/v1/auth/token` hoạt động
- [ ] `POST /api/v1/auth/revoke` hoạt động
- [ ] `GET /api/v1/me` trả đúng user
- [ ] `throttle:5,1` cho login, `throttle:60,1` cho resource
- [ ] Test: token hết hạn → 401 JSON
- [ ] Test: token sai → 401 JSON
- [ ] Test: không token → 401 JSON (không phải 302)
- [ ] Test: quá rate limit → 429
- [ ] Log không chứa token

---

## Liên quan

- [`README.md`](README.md) — kiến trúc tổng thể
- [`ENDPOINTS.md`](ENDPOINTS.md) — hiện trạng API
- [`ROADMAP.md`](ROADMAP.md) — mapping kiểm chứng + endpoint Phase 1
- `config/sanctum.php`, `config/cors.php`, `bootstrap/app.php`
