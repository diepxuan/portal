# API — Danh mục định mức nguyên vật liệu (CO CODMBOM)

**Web component:** `Co\Dict\Codmbom`
**API controller:** `Api\V1\Co\Dict\CodmbomController`
**Query:** `Queries\Co\Dict\CodmbomQuery`
**Resources:** `CodmbomResource` (header) + `CodmbomctResource` (detail)

---

## Checklist API

- [x] `GET    /api/v1/co/dict/codmbom` — danh sách header
- [x] `POST   /api/v1/co/dict/codmbom` — tạo header + details
- [x] `GET    /api/v1/co/dict/codmbom/{ma_spct}` — chi tiết header
- [x] `PUT    /api/v1/co/dict/codmbom/{ma_spct}` — cập nhật + đồng bộ details
- [x] `DELETE /api/v1/co/dict/codmbom/{ma_spct}` — xoá
- [x] `GET    /api/v1/co/dict/codmbom/{ma_spct}/details` — danh sách vật tư

**6/6 mục (100%)**

---

## Kiến trúc master-detail

| Phần | SP | Khoá |
|---|---|---|
| Header | `asCOGetDMCoBomPH` / `Ins` / `Upd` / `Del` | `ma_cty` + `ma_spct` |
| Detail | `asCOGetDMCoBomCT` / `Ins` / `Upd` / `Del` | `ma_cty` + `ma_spct` + `ma_vt` |

**Chiến lược đồng bộ detail:** client gửi **toàn bộ** danh sách mong muốn →
Query so sánh với hiện tại: xoá dòng thừa, thêm dòng mới, cập nhật dòng cũ.
Không gửi `details` = chỉ sửa header (không xoá nham).

---

## Bug đã phát hiện và fix

### 1. **4 wrapper rỗng hoàn toàn** — không truyền param nào

`AsCOInsDMCoBomPH`, `AsCOUpdDMCoBomPH`, `AsCOInsDMCoBomCT`, `AsCOUpdDMCoBomCT`
có thân hàm:

```php
return ProcedureCaller::call('asCOInsDMCoBomPH', [
], $connection);   // ← rỗng!
```

Gọi sẽ luôn lỗi. Đã bổ sung đầy đủ tham số theo `simba-docs/procedures/CO/procedures.md`.

### 2. `pMa_vt = null` làm SP detail trả rỗng

`?details` → **0 dòng** dù web có 2. Nguyên nhân: em truyền `null`, web truyền
**chuỗi rỗng** `''`. Đã sửa thành `''`.

### 3. `ngay1` NOT NULL → UPDATE 500

```
Cannot insert the value NULL into column 'ngay1', table 'CoDmBomPh'
```

Khi `PUT` không gửi `ngay1`/`ngay2`, Query phải **giữ giá trị cũ**. Đã sửa:
đọc bản ghi hiện tại, dùng giá trị cũ nếu client không gửi; tạo mới thì mặc định hôm nay.

### 4. Route `/{id}/details` chưa được auto-register

Đã mở rộng `routes/api.php`: controller khai báo `SUB_RESOURCES = ['details' => 'method']`
sẽ tự sinh route con. Dùng được cho mọi danh mục master-detail sau này.

---

## Đặc thù nghiệp vụ

| Đặc điểm | Chi tiết |
|---|---|
| `ma_spct` | Phải **tồn tại trong danh mục vật tư** — SP PH không tự tạo sản phẩm |
| `ten_spct` | Lấy từ bảng sản phẩm, **không** phải param của SP |
| `ngay1` / `ngay2` | NOT NULL — bắt buộc có giá trị |

**Kiểm chứng:** `POST` với `ma_spct = "APIBOM01"` (không tồn tại) → 201 nhưng
header không lưu, chỉ detail lưu. Đây là hành vi SP, không phải bug API —
đã ghi rõ trong doc.

---

## Bằng chứng kiểm chứng — HTTP thật

| # | Test | Kết quả |
|---|---|---|
| 1 | `GET` list | **200**, **7 định mức** |
| 2 | Dữ liệu mẫu | `EBBM1820EST24035` — "Bộ chăn bốn mùa EST24035 180x200" |
| 3 | `GET` details | **200**, **2 vật tư** |
| 4 | `PUT` sửa `ghi_chu` + `don_gia_luong` | **200**, giữ nguyên `ngay1`/`ngay2` cũ |
| 5 | `PUT` đồng bộ details | **200**, `so_luong` 1→5 và 1→9 |
| 6 | Khôi phục dữ liệu gốc | **200**, `so_luong` về 1 |
| 7 | `GET` header không tồn tại | **404** |
| 8 | `DELETE` mã không tồn tại | **422** |

**Dữ liệu test đã khôi phục nguyên trạng** — không để lại rác.

---

## Quan hệ PR

Stacked trên #454 → #455 → #456 → #458 → #459.
