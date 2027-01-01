# Task 039: CO - Dinh muc nguyen vat lieu (BOM)

## Thong tin co ban

| Thuoc tinh | Gia tri |
|------------|---------|
| **DLL** | CODMBOM.dll |
| **Module** | CO (Manufacturing) |
| **Loai** | Danh muc (DM) |
| **Trang thai** | Da phan tich |

## Mo ta chuc nang

Quan ly dinh muc nguyen vat lieu theo cau truc san pham (Bill of Materials).

## Form classes

| Class | Ke thua | Muc dich |
|-------|---------|----------|
| frmCODMBOM | frmAsiaRoot | Form quan ly BOM |

## Controls chinh

| Control | Type | Mo ta |
|---------|------|-------|
| txtMa_sp | AsTextBox | Ma san pham |
| txtSDate/txtEDate | AsMaskedTextBox | Ngay hieu luc |
| txtDon_gia_luong | AsTextNumeric | Don gia nhan cong |
| txtMa_vt | AsTextBox | Ma vat tu |
| txtSo_luong | AsTextNumeric | So luong dinh muc |
| chkVt_chinh | AsCheckBox | Vat tu chinh |
| dgvCTVT | DataGridView | Chi tiet vat tu |
| dgvListVt | DataGridView | Danh sach vat tu |

## CSDL

| Bang | Mo ta |
|------|-------|
| DMBOMPH | BOM master |
| DMBOMCT | BOM chi tiet |

## Cấu trúc dữ liệu

| Bảng | Mô tả | Loại |
|------|--------|------|
| DMBOMPH | BOM master | Master |
| DMBOMCT | BOM chi tiết vật tư | Detail |

## Stored Procedures

| SP Name | Mô tả |
|---------|-------|
| `asCOGetDMCoBomPH` | Lấy danh sách BOM |
| `asCOInsDMCoBomPH` | Thêm BOM header |
| `asCOUpdDMCoBomPH` | Cập nhật BOM header |
| `asCODelDMCoBomPH` | Xóa BOM header |
| `asCOInsDMCoBomCT` | Thêm dòng vật tư |
| `asCOUpdDMCoBomCT` | Cập nhật dòng vật tư |
| `asCODelDMCoBomCT` | Xóa dòng vật tư |

## Business Logic

1. **Hiệu lực**: BOM có ngày bắt đầu và ngày kết thúc
2. **Vật tư chính**: Chỉ 1 vật tư chính (vt_chinh=1) cho mỗi BOM
3. **Cấu trúc đệ quy**: Có thể lồng BOM (BOM trong BOM)

## Mapping PHP

```php
// diepxuan/laravel-catalog/src/Http/Livewire/CO/Catalogs/Dinhmuclom.php
namespace Diepxuan\Catalog\Http\Livewire\CO\Catalogs;

class Dinhmuclom extends Component
{
    const MA_CT = 'CO';
    const LIST_TYPE = 'DMBOM';

    public function render(): View
    {
        return view('catalog::co.catalogs.dinh-muc-bom');
    }
}
```

## Dependencies

| Package | Module | Mô tả |
|---------|--------|--------|
| diepxuan/catalog | CO | Module sản xuất |
| diepxuan/catalog | DMVT | Lookup vật tư |
| diepxuan/system | Commons | Lookup đơn giá |

## Progress Checklist

- [x] Phan tich DLL
- [ ] Tim kiem mapping SP
- [ ] Tao Model DMBOMPH, DMBOMCT
- [ ] Tao Livewire Dinhmuclom
- [ ] Tao View (2 lưới)
- [ ] Test CRUD
---
## Audit Status
- **Ngày audit:** 2026-05-10
- **Kết quả:** PENDING — spec đầy đủ, chưa implement

## Portal implementation status

- **Status:** DONE (2026-12-21) — component `Co\Dict\Codmbom` (route `co.dict.codmbom`)
- **API docs:** [api/166.md](../api/166.md) — (2026-12-12)
- **Route:** `co.dmbom` (`/co/danhmuc/dinh-muc-bom`)
- **SP:** `asCOGetDMCoBomPH`, `asCOGetDMCoBomCT`
- **Note:** Chỉ đọc header/detail, chưa insert/update/delete vì BOM có business rule vật tư chính và recursive BOM cần audit payload đầy đủ.


---

## Xác nhận lại 2026-12-21 — DONE

- **Component:** `Co\Dict\Codmbom`
- **Route:** `co.dict.codmbom`
- **Menu:** `18.90.11` — Định mức sản phẩm (BOM)
- **Bằng chứng browser thật:** HTTP 200, component render thật, **9 dòng**

> Doc này ghi `SHELL_ONLY` từ trước, nhưng component **đã được port** ở đợt
> trước (scan cũ bỏ sót vì DLL ghi dạng bảng `| **DLL** |`). Đã verify lại và
> cập nhật DONE.


---

## 🔑 SỬA TÊN BẢNG/SP BỊA (2026-12-27 — task 535)

Spec cũ ghi các SP **không tồn tại** trong DB Simba: `DMBOMPH_Get`, `DMBOMPH_Insert`, `DMBOMPH_Update`, `DMBOMPH_Delete`, `DMBOMCT_Insert`, `DMBOMCT_Update`, `DMBOMCT_Delete`.
DLL `CODMBOM.dll` → bảng **`CoDmBomPh`** (9 dòng)/**`CoDmBomCt`** (25 dòng), SP `asCOGetDMCoBomPH` / `asCOInsDMCoBomPH` / `asCOUpdDMCoBomPH` / `asCODelDMCoBomPH` + `...CT` (cùng pattern, từ `sysDAOInfo`+`sys.procedures`).

Tên bảng đúng: **`CoDmBomPh`** (9 dòng) / **`CoDmBomCt`** (25 dòng).
