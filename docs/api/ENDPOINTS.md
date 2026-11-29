# API Endpoints — Hiện trạng chi tiết

> Tài liệu chi tiết từng endpoint API hiện có trong Portal, kèm bằng chứng test thực tế.
>
> Cập nhật: 2026-11-28 · Test trên `http://portal.diepxuan.corp`

---

## 1. Tổng quan

| Nhóm | Số endpoint | Trạng thái thực tế |
|---|---:|---|
| `/api/user` | 1 | 302 redirect (auth chưa cấu hình) |
| `/api/v1/SoPh3` | 5 | **Hỏng** — lỗi runtime |
| `/api/v1/products` | 5 | 501 Not Implemented |
| `/api/v1/categories` | 5 | 501 Not Implemented |
| **Tổng** | **16** | **0 endpoint dùng được** |

### Kết quả test HTTP thực tế

```bash
$ curl -o /dev/null -w "%{http_code}" http://portal.diepxuan.corp/api/v1/SoPh3
302

$ curl -o /dev/null -w "%{http_code}" http://portal.diepxuan.corp/api/v1/products
302

$ curl -o /dev/null -w "%{http_code}" http://portal.diepxuan.corp/api/v1/categories
302

$ curl -o /dev/null -w "%{http_code}" http://portal.diepxuan.corp/api/user
302
```

**Tất cả trả 302** — vì middleware `auth:sanctum` redirect về `/login` khi không có session, thay vì trả 401 JSON.

---

## 2. `GET /api/user`

### Định nghĩa

```php
// routes/api.php
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
```

### Hành vi thực tế

| Input | Output |
|---|---|
| Không có cookie session | `302 /login` (HTML) |
| Có cookie session web | `200` JSON user |

### Vấn đề

- **Không dùng được cho app mobile** vì app không có cookie session.
- Sanctum chưa cấu hình `HasApiTokens` trên model `User` → không thể tạo personal access token.

### Cần sửa

```php
// app/Models/User.php
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens;   // ← thêm
    // ...
}
```

---

## 3. `api/v1/SoPh3` — hỏng

### Định nghĩa

```php
// diepxuan/laravel-catalog/routes/api.php
Route::middleware(['auth:sanctum'])->prefix('v1')->group(function (): void {
    Route::apiResource('SoPh3', SoPh3Controller::class);
});
```

### Code hiện tại

```php
namespace Diepxuan\Catalog\Http\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SoPh3Controller extends Controller
{
    public function index(Request $request)
    {
        return SoPh3::getAsSoFilt3([         // ❌ SoPh3 không import
            'pMa_Cty'   => \CatalogService::company()->id,
            'pNgay_Ct1' => \CatalogService::timerFrom(),
            'pNgay_Ct2' => \CatalogService::timerTo(),
            'pMa_CT'    => $this->pMa_CT,    // ❌ property không khai báo
            'pMa_Kh'    => $this->pMa_Kh,    // ❌
            'pMa_Nt'    => $this->pMa_Nt,    // ❌
            'pMa_Bp'    => $this->pMa_Bp,    // ❌
        ]);
    }

    public function store(Request $request): void {}    // ❌ rỗng
    public function show(string $id): void {}           // ❌ rỗng
    public function update(Request $request, string $id): void {}  // ❌
    public function destroy(string $id): void {}        // ❌
}
```

### Danh sách lỗi

| # | Lỗi | Loại | Hậu quả |
|---|---|---|---|
| 1 | `SoPh3` không được `use` | Fatal | `Class "SoPh3" not found` |
| 2 | `$this->pMa_CT` không khai báo | Runtime | `Undefined property` |
| 3 | `$this->pMa_Kh` không khai báo | Runtime | `Undefined property` |
| 4 | `$this->pMa_Nt` không khai báo | Runtime | `Undefined property` |
| 5 | `$this->pMa_Bp` không khai báo | Runtime | `Undefined property` |
| 6 | 4/5 method trả `void` | Logic | Response rỗng, không có JSON |
| 7 | Không có validation | Bảo mật | Nếu sửa xong, POST/PUT nhận mọi input |

### Kết luận

**Không có giá trị tái sử dụng.** Nên **xoá** và viết lại theo kiến trúc Action/Query/Resource.

### Nếu viết lại — shape đề xuất

```http
GET /api/v1/hoa-don-ban?ngay_ct_tu=2026-11-01&ngay_ct_den=2026-11-30&per_page=50
Authorization: Bearer <token>
```

```json
{
  "data": [
    {
      "id": "001wSO30000000633055",
      "so_ct": "HDBH01782",
      "ngay_ct": "2025-09-03",
      "ma_kh": "KL",
      "ten_kh": "Khách lẻ",
      "ma_nt": "VND",
      "t_tt_nt": 23750002,
      "trang_thai": "2"
    }
  ],
  "meta": { "current_page": 1, "per_page": 50, "total": 157 }
}
```

---

## 4. `api/v1/products` — stub 501

### Code hiện tại

```php
// diepxuan/laravel-catalog/src/Http/Controllers/CatalogController.php
public function index(): JsonResponse
{
    return response()->json(['message' => 'Catalog API is not implemented.'], 501);
}
```

Cả 5 method (`index`, `store`, `show`, `update`, `destroy`) đều trả 501.

### Vấn đề thiết kế

| Vấn đề | Chi tiết |
|---|---|
| **Tên không khớp nghiệp vụ** | SimbaERP không có khái niệm `product`. Đúng phải là **vật tư** (`InDmVt`) hoặc **nhóm vật tư** (`InDmNhoMvt`). |
| **Không rõ resource nào** | `products` có thể là vật tư, hàng hóa, hoặc sản phẩm — không map được vào bảng nào |
| **Giữ lại gây nhầm** | Developer mới đọc route list tưởng đã có API sản phẩm |

### Đề xuất

Xoá, thay bằng:

```
GET /api/v1/vat-tu          → AsINGetDMVT  (bảng InDmVt)
GET /api/v1/vat-tu/{ma_vt}  → AsINGetDMVT  (lọc exact match)
```

---

## 5. `api/v1/categories` — stub 501

Cùng hình thức `products` — trả 501 ở cả 5 method.

### Vấn đề

`categories` không có nghĩa nghiệp vụ tương ứng trong SimbaERP. Các danh mục phân loại thực tế:

| SimbaERP | Nghiệp vụ |
|---|---|
| `InDmNhoMvt` | Nhóm vật tư |
| `InDmPlvt` | Phân loại vật tư |
| `ArDmNhoKh` | Nhóm khách hàng |
| `ArDmPlkh` | Phân loại khách hàng |
| `GlDmTk` | Tài khoản (thay vì "category") |

### Đề xuất

Xoá, dùng tên cụ thể theo nghiệp vụ.

---

## 6. Vấn đề hạ tầng — chi tiết

### 6.1. Auth redirect thay vì 401

**Hiện tượng:**

```
GET /api/v1/products  (không có token)
→ 302 Location: http://portal.diepxuan.corp/login
```

**Nguyên nhân:** Laravel `auth` middleware mặc định redirect cho request không phải JSON (không có header `Accept: application/json`).

**Giải pháp:**

```php
// bootstrap/app.php
->withExceptions(function (Exceptions $exceptions): void {
    $exceptions->shouldRenderJsonWhen(
        fn (Request $request) => $request->is('api/*') || $request->expectsJson()
    );
})
```

Hoặc gửi header `Accept: application/json` từ client:

```bash
curl -H "Accept: application/json" http://portal.diepxuan.corp/api/v1/products
# → 401 {"message":"Unauthenticated."}
```

### 6.2. Sanctum chưa bật token

`config/sanctum.php`:

```php
'guard' => ['web'],   // chỉ web session, không có token guard cho API
```

Cần:
1. `HasApiTokens` trait trên `User`
2. Cột `personal_access_tokens` table (migration có sẵn từ Sanctum)
3. Endpoint cấp token: `POST /api/v1/auth/token`

### 6.3. Không có CORS cho app

`config/cors.php` chưa cấu hình. App mobile (React Native, Flutter) gọi API sẽ bị chặn nếu chạy trên web view.

Cần:

```php
// config/cors.php
'paths' => ['api/*'],
'allowed_origins' => ['*'],   // hoặc domain cụ thể của app
'allowed_methods' => ['*'],
'allowed_headers' => ['*'],
```

### 6.4. Không có rate limiting

Chưa có `throttle` middleware cho API group. Cần:

```php
// diepxuan/laravel-catalog/routes/api.php
Route::middleware(['auth:sanctum', 'throttle:60,1'])->prefix('v1')->group(...);
```

### 6.5. Không có versioning policy

`/api/v1` có tồn tại nhưng không có quy ước:
- Khi nào tăng lên `v2`?
- Có giữ `v1` song song không?
- Breaking change định nghĩa thế nào?

Xem §6 trong [`README.md`](README.md) để biết đề xuất.

---

## 7. Kế hoạch sửa — thứ tự thực hiện

| Bước | Việc | Kiểm chứng |
|---|---|---|
| 1 | Thêm `HasApiTokens` vào `User` | `User::first()->createToken('test')` chạy được |
| 2 | Sửa `bootstrap/app.php` render JSON cho `api/*` | `curl api/v1/xxx` → 401 JSON thay vì 302 |
| 3 | Cấu hình `config/cors.php` | App gọi được từ origin khác |
| 4 | Thêm `throttle` cho API group | Gọi quá 60 lần/phút → 429 |
| 5 | Xoá `SoPh3Controller`, `CatalogController`, `CategoryController` | `route:list` không còn `products`/`categories`/`SoPh3` |
| 6 | Viết `POST /api/v1/auth/token` | Cấp token thành công, dùng token gọi `/api/v1/me` được |
| 7 | Viết `GET /api/v1/me` | Trả thông tin user + công ty + năm |

Sau bước 7, API đã **sẵn sàng** để thêm resource mới theo pattern Action/Query/Resource.

---

## Liên quan

- [`README.md`](README.md) — kiến trúc tổng thể + lộ trình đầy đủ
- [`ROADMAP.md`](ROADMAP.md) — mapping kiểm chứng + endpoint Phase 1
- [`_mapping-full.md`](_mapping-full.md) — bảng đầy đủ 493 route
- [`AUTH.md`](AUTH.md) — thiết kế authentication cho app
