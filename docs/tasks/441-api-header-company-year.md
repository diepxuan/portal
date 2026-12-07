# Task 441: API nhận công ty/năm qua header `X-Company-Id` / `X-Year`

## Status

**DONE** — client gửi header, server áp dụng + trả lại; đã verify HTTP thật.

## Nhóm: SYSTEM (API context)

---

## 1. Vấn đề

Sếp kiểm tra: *"API nhận `year`, `Company id` từ client bằng cách nào? Trên app thấy header trả về `X-Company-Id`, có sử dụng được không?"*

Em kiểm chứng và **phát hiện: header đó KHÔNG tồn tại**:

```bash
grep -rn "X-Company-Id\|X-Year" diepxuan/ app/ --include="*.php"   →  0
```

Response thật của `/api/v1/me` chỉ có `X-RateLimit-*` và `phpdebugbar-id`.

**Hiện trạng trước khi sửa:**

| Thứ | Cách nhận |
|---|---|
| Công ty | query param `?ma_cty=` (optional), không truyền thì lấy session |
| Năm | **không nhận từ client** — luôn lấy session |

Nghĩa là app **không thể** chọn công ty/năm; nếu app có gửi header thì Portal **bỏ qua**.

---

## 2. Giải pháp — header `X-Company-Id` + `X-Year`

### Vì sao header thay vì query param

| Tiêu chí | Header | Query param |
|---|---|---|
| Không lặp ở mọi URL | ✅ | ❌ `?ma_cty=` mọi call |
| Không lẫn với filter nghiệp vụ | ✅ | ❌ trông giống filter |
| Middleware xử lý 1 chỗ | ✅ | ❌ |

### Kiến trúc

| Thành phần | Vai trò |
|---|---|
| `Support\RequestContext` | Đọc header → validate → cache theo request (scoped binding) |
| `Http\Middleware\ResolveApiContext` | Áp context cho route API, trả lại header trong response |
| `Support\CompanyCode::current()` | Đọc qua `RequestContext` |
| `CatalogService::year()` | Đọc `X-Year` khi `request()->is('api/*')` |

**Thiết kế stateless:** API không ghi session. Client tự nhớ company/year và gửi header mỗi request.

---

## 3. Chi tiết xử lý

### Validate

| Header | Luật | Lỗi |
|---|---|---|
| `X-Company-Id` | chuẩn hoá leading zero (`1`→`001`), tối đa 3 ký tự | **422** |
| `X-Company-Id` | phải nằm trong `companies()` của user | **403** |
| `X-Year` | số nguyên, 2006–2100 | **422** |

### Response luôn trả lại

```
X-Company-Id: 001
X-Year: 2026
```

Để client đối chiếu ngữ cảnh server đang dùng — hữu ích khi client **không** gửi header mà server tự suy ra.

### CORS

`config/cors.php` `exposed_headers` = `['X-Company-Id', 'X-Year']` — để Expo Web đọc được (app native không bị CORS).

---

## 4. Bug đã gặp và fix

### Đệ quy vô hạn

Lần đầu triển khai gây **500 sau 30 giây** (maximum execution time):

```
RequestContext::company()
  → CompanyCode::current()
    → RequestContext::company()   ← lặp vô hạn
```

**Nguyên nhân:** `RequestContext` fallback gọi `CompanyCode::current()`, mà `CompanyCode::current()` lại gọi `RequestContext`.

**Fix:** `RequestContext` đọc **trực tiếp** `CatalogService::company()` ở nhánh fallback, không đi qua `CompanyCode`.

---

## Checklist

- [x] `Support/RequestContext` — đọc header, validate, cache theo request
- [x] Scoped binding trong `CatalogServiceProvider`
- [x] `Http/Middleware/ResolveApiContext` — áp context + trả header
- [x] Gắn middleware vào group `auth:sanctum` của API
- [x] `CompanyCode::current()` đọc qua `RequestContext`
- [x] `CatalogService::year()` đọc `X-Year` khi API
- [x] `ResolvesCompany` trait đọc qua `RequestContext`
- [x] `MeController` trả thêm thông tin context
- [x] `config/cors.php` exposed headers
- [x] Docs `docs/api/README.md` §5b
- [x] Test 18 cases

**Hoàn thành: 11/11 mục (100%)**

---

## Bằng chứng kiểm chứng — HTTP thật

| # | Test | Kết quả |
|---|---|---|
| 1 | Không gửi header | **200** + `X-Company-Id: 001`, `X-Year: 2026` |
| 2 | Gửi `X-Company-Id: 001`, `X-Year: 2025` | **200**, `year` trong body = **2025** |
| 3 | `X-Year: 1999` | **422** "Năm không hợp lệ: 1999. Phải trong khoảng 2006–2100." |
| 4 | `X-Year: abc` | **422** "Header X-Year không hợp lệ: 'abc'. Phải là số nguyên 4 chữ số." |
| 5 | `X-Company-Id: 999` (ngoài quyền) | **403** "Không có quyền truy cập công ty '999'." |
| 6 | `X-Company-Id: 0001ABC` (quá dài) | **422** "Mã công ty là NVARCHAR(3), vd 001." |
| 7 | `X-Company-Id: 1` (thiếu leading zero) | **200**, chuẩn hoá thành `001` |
| 8 | Kho API + header | **200**, 19 kho, echo lại header |

### Web không hồi quy — 15 trang, 0 lỗi

`/simba`, `indmkho` (20 dòng), `indmvt` (3663), `ardmkh` SO (666), `ardmkh` PO (97), `cadmku` (2), `gldmtk` (311), `codmbom` (9), `sovchso3`, `povchpo3`, `cavchca4` (3), `smks`, `sorptbk01`, `farptbcts01`.

### Test

| Bộ | Kết quả |
|---|---|
| `RequestContextTest` (mới) | **18 tests, 26 assertions** |
| + CompanyCode + MaCtyKeyType + KhoaSo | **64 tests, 112 assertions** |

---

## 5. Luồng dành cho app

```
1. POST /api/v1/auth/token     → token
2. GET  /api/v1/me             → company + companies + year
3. Lưu company/year vào SecureStore/AsyncStorage
4. Mỗi request: gửi X-Company-Id + X-Year
```

Đổi công ty = đổi header, **không cần gọi API đổi**, không cần logout.

---

## Liên quan

- [`docs/api/README.md`](../api/README.md) §5b — chi tiết ngữ cảnh header
- [`docs/api/AUTH.md`](../api/AUTH.md) — xác thực token
- [`docs/api/EXPO.md`](../api/EXPO.md) — tích hợp Expo
- [Task 440](440-bo-hoan-toan-smodel-cty.md) — bỏ fallback `SModel::CTY`
