# Task 040: CO - Dinh muc chi tiet

## Thong tin co ban

| Thuoc tinh | Gia tri |
|------------|---------|
| **DLL** | CODD1.dll |
| **Module** | CO (Manufacturing) |
| **Loai** | Danh muc (DM) |
| **Trang thai** | Da phan tich |

## Mo ta chuc nang

Khai bao cac but toan ket chuyen tu dong - dinh muc chi phi theo san pham.

## Form classes

| Class | Ke thua | Muc dich |
|-------|---------|----------|
| frmCoDD1 | frmDMComplexView | Form quan ly dinh muc |
| frmCoDD1Edit | frmDMComplexEdit | Form nhap lieu |
| frmCoDD1Filter | frmDMComplexFilter | Form loc |

## Controls chinh

| Control | Type | Mo ta |
|---------|------|-------|
| txtMa_Spct | AsTextBox | Ma san pham chi tiet |
| txtTK | AsTextBox | Tai khoan |
| txtSo_luong | AsTextNumeric | So luong |
| txtTien | AsTextNumeric | Gia tri dinh muc |

## CSDL

| Bang | Mo ta |
|------|-------|
| CODMD1 | Dinh muc chi tiet |

## Cấu trúc dữ liệu

| Bảng | Mô tả | Loại |
|------|--------|------|
| CODMD1 | Định mức chi tiết | Master |

## Stored Procedures

| SP Name | Mô tả |
|---------|-------|
| `asGetcodd` | Lấy danh sách định mức |
| `asInscodd` | Thêm định mức |
| `asUpdcodd` | Cập nhật định mức |
| `asDelcodd` | Xóa định mức |

## Business Logic

1. **Kết chuyển tự động**: Bút toán kết chuyển chi phí theo định mức
2. **Lọc phức tạp**: Có nhiều tiêu chí lọc (sản phẩm, BP, VT)
3. **Validate**: Mã SPCT, TK bắt buộc nhập

## Mapping PHP

```php
// diepxuan/laravel-catalog/src/Http/Livewire/CO/Catalogs/Dinhmuclchitiet.php
namespace Diepxuan\Catalog\Http\Livewire\CO\Catalogs;

class Dinhmuclchitiet extends Component
{
    const MA_CT = 'CO';
    const LIST_TYPE = 'CODMD1';

    public function render(): View
    {
        return view('catalog::co.catalogs.dinh-muc-chi-tiet');
    }
}
```

## Dependencies

| Package | Module | Mô tả |
|---------|--------|--------|
| diepxuan/catalog | CO | Module sản xuất |
| diepxuan/system | Commons | Lookup SP, TK |

## Progress Checklist

- [x] Phan tich DLL
- [ ] Tim kiem mapping SP
- [ ] Tao Model CODMD1
- [ ] Tao Livewire Dinhmuclchitiet
- [ ] Tao View
- [ ] Test CRUD
---
## Audit Status
- **Ngày audit:** 2026-05-10
- **Kết quả:** PENDING — spec đầy đủ, chưa implement

## Portal implementation status

- **Status:** DONE (2026-12-21) — component `Co\Proc\Codd1181011` (route `co.proc.codd1181011`)
- **API docs:** [api/040.md](../api/040.md) — (2026-12-12)
- **Route:** `co.dinhmucchitiet` (`/co/danhmuc/dinh-muc-chi-tiet`)
- **SP:** `asGetCOdd` with `pMa_cty`, `pNam`, `pThang`, `pMa_spct`, `pTk`
- **Note:** Chỉ đọc dữ liệu, chưa mở insert/update/delete khi chưa audit rule khóa sổ và payload ghi.


---

## Xác nhận lại 2026-12-21 — DONE

- **Component:** `Co\Proc\Codd1181011`
- **Route:** `co.proc.codd1181011`
- **Menu:** `18.10.11` — Nhập giá trị sản phẩm dở dang
- **Bằng chứng browser thật:** HTTP 200, component render thật, **2 dòng — "Không có dữ liệu."**

> Doc này ghi `SHELL_ONLY` từ trước, nhưng component **đã được port** ở đợt
> trước (scan cũ bỏ sót vì DLL ghi dạng bảng `| **DLL** |`). Đã verify lại và
> cập nhật DONE.


---

## 🔑 SỬA TÊN BẢNG/SP BỊA (2026-12-27 — task 535)

Spec cũ ghi các SP **không tồn tại** trong DB Simba: `CODMD1_Get`, `CODMD1_Insert`, `CODMD1_Update`, `CODMD1_Delete`.
DLL `CODD1.dll` (menu 18.30.02, `sysDictionaryComplexInfo` code_name `MA_SPCT_DD`, table_name **`CODD`**) → SP `asGetcodd` / `asInscodd` / `asUpdcodd` / `asDelcodd` (từ `sysDAOInfo`). **Không** phải `CODMD1`/`CODMD1_Get`.

Tên bảng đúng: **`CODD`** (0 dòng cty 001).
