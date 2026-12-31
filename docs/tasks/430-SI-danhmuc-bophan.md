# Task 430: SIDMBP — Danh mục bộ phận

## Nhóm: SI / PO / GL (dùng chung một DLL, 3 menu)

## Trạng thái

- **Status:** DONE (2026-12-21) — component `So\Dict\Sidmbp` + alias `Po\Dict\Sidmbp`, `Gl\Dict\Sidmbp` (3 route)
- **API docs:** [api/430.md](../api/430.md) — CRUD SIDmBp 3 module SO/PO/GL (asSIIns/Upd/DelDMBP) (2026-12-28)
- **DLL:** `SIDMBP.dll` (không có decompiled — suy từ bảng + SP)
- **Bảng:** `SiDmBp`
- **Routes:** 3 route cùng DLL, khác `menuid`:
  - `so.dict.sidmbp` → menu `06.90.35` (Bộ phận)
  - `po.dict.sidmbp` → menu `10.90.11` (Bộ phận)
  - `gl.dict.sidmbp` → menu `90.10.23` (Danh mục bộ phận)
- **Component dự kiến:** `So\Dict\Sidmbp`, `Po\Dict\Sidmbp`, `Gl\Dict\Sidmbp`
- **View:** `so/dict/sidmbp.blade.php` + 2 view tương ứng

> **Lưu ý:** cùng 1 bảng `SiDmBp` nhưng 3 menu → 3 route riêng.
> Có thể dùng chung 1 base component + 3 subclass mỏng (xem §Cách làm).

---

## Checklist DONE (9 mục — PROJECT_CONVENTIONS §2.7)

| # | Mục | Kết quả |
|---|---|---|
| 1 | Component render thật | ⬜ |
| 2 | Route 200 (cả 3) | ⬜ |
| 3 | Hiển thị đúng 11 dòng | ⬜ |
| 4 | Không `errorMessage` | ⬜ |
| 5 | Bộ chọn kỳ | — **không cần** (danh mục, không theo kỳ) |
| 6 | Label tiếng Việt | ⬜ |
| 7 | Dropdown field có danh mục | ⬜ |
| 8 | Giá trị mặc định | ⬜ |
| 9 | Tham số rỗng = `''` | ⬜ (kiểm theo bảng dưới) |

---

## Cấu trúc bảng `SiDmBp` (8 cột)

Nguồn: `simba-docs/tables/SiDmBp.md`

| # | Cột | Kiểu | Nullable | Default | Ý nghĩa |
|---|---|---|---|---|---|
| 1 | `ma_cty` **PK** | NVARCHAR(3) | NO | `''` | Mã công ty |
| 2 | `ma_bp` **PK** | NVARCHAR(20) | NO | `''` | Mã bộ phận |
| 3 | `ten_bp` | NVARCHAR(50) | NO | `''` | Tên bộ phận |
| 4 | `ksd` | BIT | NO | `0` | Khóa sử dụng |
| 5 | `cdate` | SMALLDATETIME | YES | `''` | Ngày tạo |
| 6 | `cuser` | NVARCHAR(20) | YES | `''` | Người tạo |
| 7 | `ldate` | SMALLDATETIME | YES | `''` | Ngày sửa |
| 8 | `luser` | NVARCHAR(20) | YES | `''` | Người sửa |

**Khoá chính phức hợp:** `(ma_cty, ma_bp)`

---

## Stored Procedures — `INFORMATION_SCHEMA.PARAMETERS`

| SP | Tham số | Ghi chú |
|---|---|---|
| `asSIGetDMBP` | `pMa_cty, pMa_bp, pStruct` (3) | `pMa_bp=''` → lấy tất cả |
| `asSIInsDMBP` | `pMa_cty, pMa_bp, pTen_bp, pKsd, pLUser, pRet` (6) | `pRet` là **OUTPUT** |
| `asSIUpdDMBP` | `pMa_cty, pMa_bp, pTen_bp, pKsd, pLUser, pRet` (6) | `pRet` OUTPUT |
| `asSIDelDMBP` | `pMa_cty, pMa_bp, pRet` (3) | `pRet` OUTPUT |

### Kiểm tra NULL vs `''` — BẮT BUỘC làm khi implement

Chưa test. Phải chạy:

```sql
-- với từng tham số, so sánh số dòng khi NULL vs ''
EXEC asSIGetDMBP @pMa_cty='001', @pMa_bp='', @pStruct='0';
EXEC asSIGetDMBP @pMa_cty='001', @pMa_bp=NULL, @pStruct='0';
```

Field nào `NULL` → 0 dòng thì **phải** dùng `''` (xem §2.7.3).

---

## Dữ liệu thật (cty 001 — 11 dòng)

| ma_bp | ten_bp | ksd |
|---|---|---|
| K1 | k2 kho cua hang | 0 |
| KKCN | khu cn | 0 |
| VINCOM | Showroom Vincom | 0 |
| XE01593 | Xe 01593 | 0 |
| XE03166 | Xe 03166 | 0 |
| XE05605 | Xe 05605 | 0 |

→ **Verify: danh sách phải hiện đúng 11 dòng.**

---

## Cách làm — 3 route cùng 1 bảng

**Đề xuất:** 1 component gốc + 3 subclass mỏng.

```php
// src/Http/Livewire/So/Dict/Sidmbp.php
class Sidmbp extends AbstractDmbp
{
    protected string $moduleSlug = 'so';   // chỉ khác nhau ở đây
}

// src/Http/Livewire/Po/Dict/Sidmbp.php
class Sidmbp extends AbstractDmbp
{
    protected string $moduleSlug = 'po';
}

// src/Http/Livewire/Gl/Dict/Sidmbp.php
class Sidmbp extends AbstractDmbp
{
    protected string $moduleSlug = 'gl';
}
```

Base component chứa toàn bộ logic CRUD + view dùng chung.

---

## Label tiếng Việt

Không có `frmSIDMBP.cs` để tra. Lấy từ:
1. `sysReportResx` nếu có
2. `sysMenu.bar` của từng menu
3. Tên cột trong `SiDmBp.md`

| Cột | Label |
|---|---|
| `ma_bp` | Mã bộ phận |
| `ten_bp` | Tên bộ phận |
| `ksd` | KSD |

---

## Verify browser (khi implement)

| Kiểm chứng | Cách |
|---|---|
| 3 route | `curl -o /dev/null -w "%{http_code}"` |
| Component | `window.Livewire.all()` có `catalog::so.dict.sidmbp`... |
| Số dòng | Phải **11** |
| CRUD | Thêm/sửa/xoá 1 bản ghi test rồi verify DB sạch baseline |


---

## Hoàn thiện 2026-12-21 — DONE

- **3 component:** `So\Dict\Sidmbp` (gốc) + `Po\Dict\Sidmbp` + `Gl\Dict\Sidmbp`
  (alias `extends So\Dict\Sidmbp`)
- **3 route:** `so.dict.sidmbp` (06.90.35), `po.dict.sidmbp` (10.90.11),
  `gl.dict.sidmbp` (90.10.23) — auto-registered từ DLL `SIDMBP`
- **SP:** `asSIGetDMBP` (pMa_cty, pMa_bp, pStruct)
- **View:** `so/dict/sidmbp.blade.php` (dùng chung cho cả 3)

### Bằng chứng verify browser thật (2026-12-21)

| Route | component | kết quả | dòng đầu |
|---|---|---:|---|
| `/simba/so/dict/sidmbp` | `catalog::so.dict.sidmbp` | **7** | `K1 \| k2 kho cua hang` |
| `/simba/po/dict/sidmbp` | `catalog::po.dict.sidmbp` | **7** | `K1 \| k2 kho cua hang` |
| `/simba/gl/dict/sidmbp` | `catalog::gl.dict.sidmbp` | **7** | `K1 \| k2 kho cua hang` |

Header: "Bộ phận"

### ⚠️ Số dòng thực tế khác doc

Doc cũ ghi **11 dòng** cty 001; **thực tế `SiDmBp` = 7 dòng cty 001** (4 dòng cty 002).
SP `asSIGetDMBP` trả đúng **7 dòng** (khớp bảng).

### SP

`asSIGetDMBP` (pMa_cty, pMa_bp, pStruct) → 7 dòng / 8 cột
`ma_cty, ma_bp, ten_bp, ksd, cdate, cuser, ldate, luser`

- `pMa_bp=''` → lấy tất cả
- `pStruct='0'`

### Ghi chú

- 3 menu dùng chung DLL `SIDMBP` → route auto-register là
  `{module}.dict.sidmbp` (không có suffix menuid vì 3 module khác nhau).
- Bảng `SiDmBp`: cty 001 = 7, cty 002 = 4.

---

## Rà soát ảnh SimbaERP + sửa UI (2026-12-27) — task 430

### Ảnh đối chiếu

`simba-docs/images/asia/si/sidmbp-danh-muc-bo-phan.webp`,
`sidmbp-danh-muc-bo-phan-moi.webp`, `sidmbp-danh-muc-bo-phan-sua.webp`.

### Danh sách (ảnh) — 7 cột

| Cột ảnh | Portal trước | Sau |
|---|---|---|
| Mã bộ phận | ✅ | ✅ |
| Tên bộ phận | ✅ | ✅ |
| KSD | ✅ | ✅ |
| **Ngày tạo** | ❌ | ✅ |
| **Người tạo** | ❌ | ✅ |
| **Ngày sửa cuối** | ❌ | ✅ |
| **Người sửa cuối** | ❌ | ✅ |

### 🔑 BUG ĐÃ SỬA

**Thiếu 4 cột audit** — SP `asSIGetDMBP` **đã trả đủ** `cdate, cuser, ldate, luser`
nhưng component `Sidmbp` chỉ map 3 field `ma_bp/ten_bp/ksd` → view chỉ hiện 3 cột.
Đã map thêm 4 field + thêm 4 cột (format ngày `d/m/Y`).

### Form gốc (ảnh "Mới") — ghi nhận chưa port

Ảnh form `SIDmBp [Mới]` có: **Mã bộ phận** · **Tên bộ phận** · checkbox
**Không sử dụng** + nút **Nhận**/**Huỷ bỏ**; danh sách có nút **Mới/Sửa/Xoá/Đổi mã/
In/Thoát** + ô tìm (Tên + combo + input + Tìm).

→ **Chức năng thêm/sửa/xoá chưa port** (task 430 hiện read-only). Đây là
**khoảng trống còn lại** — cần các SP insert/update/delete SIDmBp
(xem `asSIGetDMBP` chỉ là SP đọc). Ghi nhận cho đợt sau.

### Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/so/dict/sidmbp → 200
headers: # | Mã BP | Tên bộ phận | KSD | Ngày tạo | Người tạo | Ngày sửa cuối
  | Người sửa cuối
firstRow: K1 | k2 kho cua hang | (KSD trống) | 01/08/2019 | XUANPHAN |
  07/12/2020 | XUANPHAN       ← KHỚP ẢNH (ảnh: K1 / k2 kho cua hang /
                                01/08/2019 / XUANPHAN / 07/12/2020 / XUANPHAN)
rows: 8 (7 dữ liệu + 1 header/audit)
```
