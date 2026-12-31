# Task 100: IN - Danh muc kho

- **API docs:** [api/100.md](../api/100.md) — CRUD đầy đủ (task 579, 2026-12-28)

## Thong tin co ban

| Thuoc tinh | Gia tri |
|------------|---------|
| **DLL** | INDMKHO.dll |
| **Module** | IN (Inventory) |
| **Loai** | Danh muc (DM) |
| **Trang thai** | Da phan tich |
| **API docs** | [api/100.md](api/100.md) |

## Muc tieu
Chuyen doi chuc nang danh muc kho tu .NET sang PHP Laravel.

## Cấu trúc dữ liệu

| Bảng | Mô tả | Loại |
|------|--------|------|
| DMKHO | Danh muc kho | Master |

## Form classes

| Class | Ke thua | Muc dich |
|-------|---------|----------|
| frmINDMKHO | frmDMView | Form xem danh sach |
| frmINDMKHOEdit | frmDMEdit | Form them/sua |

## Stored Procedures

| SP Name | Mô tả |
|---------|-------|
| `DMKHO_Get` | Lay danh sach kho |
| `DMKHO_Insert` | Them kho |
| `DMKHO_Update` | Cap nhat kho |
| `DMKHO_Delete` | Xoa kho |

## Business Logic

1. **Ma kho duy nhat**: Khong trung lap tren cung cong ty
2. **Kho mac dinh**: Chi 1 kho mac dinh trong he thong
3. **Phan quyen**: Gan quyen truy cap kho cho nguoi dung

## Mapping PHP

```php
// diepxuan/laravel-catalog/src/Http/Livewire/IN/Catalogs/Danhmuckho.php
namespace Diepxuan\Catalog\Http\Livewire\IN\Catalogs;

class Danhmuckho extends Component
{
    const MA_CT = 'IN';
    const LIST_TYPE = 'DMKHO';

    public function render(): View
    {
        return view('catalog::in.catalogs.danh-muc-kho');
    }
}
```

## Dependencies

| Package | Module | Mô tả |
|---------|--------|--------|
| diepxuan/catalog | IN | Module ton kho |

## Progress Checklist

- [x] Phan tich DLL
- [ ] Tim kiem mapping SP
- [ ] Tao Model DMKHO
- [ ] Tao Livewire Danhmuckho
- [ ] Tao View
- [ ] Test CRUD

---
## Audit Status
- **Ngày audit:** 2026-05-10
- **Kết quả:** PENDING — spec đầy đủ, chưa implement

## Portal implementation status

- **Status:** DONE (2026-12-21) — component `In\Dict\Indmkho` (route `in.dict.indmkho`)
- **Route:** `in.khohang`
- **Note:** Route đã có hoặc shell metadata; write/transfer execute chỉ mở khi payload/side effect được audit.


---

## Xác nhận lại 2026-12-21 — DONE

- **Component:** `In\Dict\Indmkho`
- **Route:** `in.dict.indmkho`
- **Menu:** `14.90.14` — Kho hàng
- **Bằng chứng browser thật:** HTTP 200, component render thật, **20 dòng**

> Doc này ghi `SHELL_ONLY` từ trước, nhưng component **đã được port** ở đợt
> trước (scan cũ bỏ sót vì DLL ghi dạng bảng `| **DLL** |`). Đã verify lại và
> cập nhật DONE.


---

## Cập nhật (2026-12-28 — task 579): CRUD + Đổi mã + 16 cột theo ảnh SimbaERP

Ảnh `indmkho-danh-muc-kho.webp`: 14 cột + **Mới · Sửa · Xoá · Đổi mã · In**.
DLL `frmINDMKHO : frmDMView` **KHÔNG ẩn nút nào**; `frmINDMKHOEdit`:
`txtMa_Kho.Enabled = false` khi Sửa.
Component trước (task 100) chỉ **read-only** qua `mount()` + `IndmkhoQuery`.
SP: `asINGetDMKHO`(3) → **cty 001 = 19 dòng**; `asINInsDMKHO`/`asINUpdDMKHO`(14),
`asINDelDMKHO`(3); `asDoiMa` (`MA_KHO`/`INDMKHO`; sidmma incdfifo/incdvt/InCdVt13/
inct/indmkho).
🐛 **3 wrapper bug**: `AsINInsDMKHO`/`AsINUpdDMKHO`/`AsINDelDMKHO` truyền `pRet`
dạng input → đổi thành output.

Verify `/simba/in/dict/indmkho` → 200, 16 cột, **19 rows**, modal `Kho hàng [Mới]`
11 label.
