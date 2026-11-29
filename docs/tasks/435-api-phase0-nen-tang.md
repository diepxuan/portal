# Task 435: API Phase 0 — nền tảng xác thực cho app Expo

## Status

**DONE** — đã triển khai, verify bằng browser + HTTP thật.

## Bối cảnh

Trước task này Portal **không có endpoint API nào dùng được** (0/16):

| Nhóm | Trạng thái |
|---|---|
| `/api/user` | 302 redirect HTML thay vì 401 JSON |
| `/api/v1/SoPh3` | Hỏng — `SoPh3` không import, 4 property không khai báo, 4/5 method `void` |
| `/api/v1/products`, `/api/v1/categories` | Stub 501, tên không khớp nghiệp vụ SimbaERP |
| Sanctum token | `HasApiTokens` đã có trên `User` nhưng chưa có endpoint cấp token |
| `config/cors.php` | **Không tồn tại** |

App dùng **Expo (React Native)** cần Bearer token + JSON để kết nối. Tài liệu thiết kế: `docs/api/` (PR #435).

## Thay đổi

### 1. `bootstrap/app.php` — trả JSON thay vì redirect

```php
->withExceptions(function (Exceptions $exceptions) {
    // API trả JSON thay vì redirect /login khi thiếu token.
    $exceptions->shouldRenderJsonWhen(
        static fn (Request $request): bool => $request->is('api/*') || $request->expectsJson()
    );
})
```

**Kết quả:** `302` → **`401`** + `{"message":"Unauthenticated."}`, `Content-Type: application/json`.

### 2. `config/cors.php` — file mới

Cho phép app Expo gọi API:

| Origin | Kết quả |
|---|---|
| `http://localhost:8081` (Expo Web dev) | ✅ 204 + ACAO |
| `http://192.168.1.50:8081` (LAN) | ✅ 204 + ACAO |
| `https://abc123.exp.direct` (Expo tunnel) | ✅ 204 + ACAO |
| `https://evil.example.com` | ❌ không có ACAO |

`supports_credentials => false` vì dùng Bearer token, không dùng cookie.

**Lỗi đã gặp:** ban đầu dùng `app()->environment('local')` trong config → `Target class [env] does not exist` (config load trước khi app boot). Sửa thành `env('APP_ENV')`.

### 3. Endpoint mới — `Http/Api/V1/`

| Method | Endpoint | Chức năng |
|---|---|---|
| POST | `/api/v1/auth/token` | Cấp token (throttle 5/phút) |
| POST | `/api/v1/auth/revoke` | Thu hồi token hiện tại |
| GET | `/api/v1/me` | User + công ty + danh sách công ty + năm |

`AuthController`:
- 1 thiết bị = 1 token (`device_name`), đăng nhập lại thu hồi token cũ
- Token TTL 30 ngày
- Message lỗi tiếng Việt
- Không phân biệt "email không tồn tại" vs "sai mật khẩu" (chống dò tài khoản)

`MeController`:
- Bọc `catalog()` trong `safe()` — lỗi DB/session không làm sập endpoint
- Trả `company`, `companies`, `year` — 3 thông tin app cần trước mọi call khác

### 4. `routes/api.php` — viết lại

Xoá `products`, `categories`, `SoPh3`. Thêm `auth/token` (public, throttle 5) và `auth/revoke` + `me` (protected, throttle 60).

### 5. Xoá code chết

| File | Lý do |
|---|---|
| `Http/Api/SoPh3Controller.php` | Hỏng hoàn toàn — 3 loại lỗi chặn |
| `Http/Controllers/CategoryController.php` | Stub 501, tên sai nghiệp vụ |

`CatalogController.php` **giữ lại** — `laravel-magento/routes/api.php` còn import.

### 6. Sửa lỗi gốc — `CatalogService::$user` sai kiểu

Đây là bug **có sẵn từ trước**, chỉ lộ ra khi `/me` gọi `catalog()->company()`:

```
TypeError: Cannot assign App\Models\User to property
Diepxuan\Catalog\Services\CatalogService::$user
of type ?Diepxuan\Catalog\Models\User
```

**Nguyên nhân:** `config/auth.php` cấu hình `App\Models\User`, nhưng `CatalogService` khai báo property kiểu `?Catalog\Models\User`. Hai class không liên quan kế thừa → TypeError. Lỗi bị `try/catch` nuốt im lặng → `/me` trả `company = null`.

**Sửa:**
- Property + method `user()` đổi sang `?Authenticatable`
- Guard `method_exists($laravelUser, 'simbaLink')` trước khi dùng
- Tách logic liên kết Simba sang trait `Catalog\Models\Concerns\HasSimbaLink`
- `App\Models\User` và `Catalog\Models\User` cùng dùng trait

## Verification

### HTTP thật

| Test | Kết quả |
|---|---|
| Không token → `/api/v1/me` | **401** `{"message":"Unauthenticated."}` |
| Sai mật khẩu → `/auth/token` | **422** "Email hoặc mật khẩu không đúng." |
| Đúng mật khẩu → `/auth/token` | **200** + token 50 ký tự |
| Có token → `/api/v1/me` | **200** user + company + companies + year |
| `/auth/revoke` | **200** "Đã đăng xuất." |
| Dùng lại token đã revoke | **401** |
| Login 7 lần (limit 5/phút) | lần 1-5 = 422, lần 6-7 = **429** |
| CORS 4 origin | 3 hợp lệ 204, 1 chặn |

### `/me` response thật

```json
{
  "data": {
    "user": { "id": 9, "name": "Tran Ngoc Duc", "email": "ductn@diepxuan.com" },
    "company": { "ma_cty": "1", "ten_cty": "Công ty TNHH Điệp Xuân" },
    "companies": [{ "ma_cty": "1", "ten_cty": "Công ty TNHH Điệp Xuân" }],
    "year": 2026
  }
}
```

### Không hồi quy web

| Trang | HTTP |
|---|---|
| `/simba` | 200 |
| `/simba/so/dict/ardmkh` | 200 |
| `/simba/si/vch/smks` | 200 |
| `/dashboard` | 200 |

Browser thật (`http://portal.diepxuan.corp/simba`): sidebar hiển thị `DUCTN`, `Công ty TNHH Điệp Xuân`, `2026`, `665 menu / 661 total · 357 bật · 304 tắt · 495 menu đã map Portal`. **0 console error.**

### Test tự động

`tests/Unit/Packages/Simba/SimbaModelLayerResponsibilityTest.php` — **10 tests, 12 assertions, OK**.

## Việc còn lại (Phase 1)

Phase 0 mới là nền tảng. App chưa có dữ liệu để hiển thị — cần Phase 1 (danh mục):

| Endpoint | Nguồn SP |
|---|---|
| `GET /api/v1/doi-tuong` | `AsARGetDMKH` |
| `GET /api/v1/vat-tu` | `AsINGetDMVT` |
| `GET /api/v1/kho` | `AsINGetDMKHO` |
| `GET /api/v1/tai-khoan` | `AsGLGetDMTK` |
| `GET /api/v1/hoa-don-ban` | `asSoFilt3` |

Nghiệp vụ phải đặt trong `Actions/`/`Queries/` để web và app dùng chung — xem `docs/api/README.md` §4.

## Liên quan

- `docs/api/README.md` — kiến trúc
- `docs/api/AUTH.md` — thiết kế Sanctum
- `docs/api/EXPO.md` — code mẫu Expo
- `docs/api/ROADMAP.md` — 54 endpoint
- PR #435 — tài liệu API
