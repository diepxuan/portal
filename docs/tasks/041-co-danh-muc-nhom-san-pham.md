# Task 041: CO - Danh muc nhom san pham

## Thong tin co ban

| Thuoc tinh | Gia tri |
|------------|---------|
| **DLL** | CODMNHSPCT.dll |
| **Module** | CO (Manufacturing) |
| **Loai** | Danh muc (DM) |
| **Trang thai** | Da phan tich |

## Mo ta chuc nang

Quan ly danh muc nhom san pham cong trinh - phan loai san pham de bao cao gia thanh.

## Form classes

| Class | Ke thua | Muc dich |
|-------|---------|----------|
| frmCODMNHSPCT | frmDMView | Form xem danh sach |
| frmCODMNHSPCTEdit | - | Form sua |

## CSDL

| Bang | Mo ta |
|------|-------|
| DMNHSPCT | Nhom san pham cong trinh |

## Cấu trúc dữ liệu

| Bảng | Mô tả | Loại |
|------|--------|------|
| DMNHSPCT | Nhóm sản phẩm công trình | Master |

## Stored Procedures

| SP Name | Mô tả |
|---------|-------|
| `asCOGetDMNHSPCT` | Lấy danh sách nhóm SP |
| `asCOInsDMNHSPCT` | Thêm nhóm SP |
| `asCOUpdDMNHSPCT` | Cập nhật nhóm SP |
| `asCODelDMNHSPCT` | Xóa nhóm SP |

## Business Logic

1. **Phân loại SP**: Nhóm sản phẩm phục vụ báo cáo giá thành
2. **Hierarchical**: Có thể có cấp cha/con
3. **Validate**: Mã nhóm, Tên nhóm bắt buộc

## Mapping PHP

```php
// diepxuan/laravel-catalog/src/Http/Livewire/CO/Catalogs/NhomsanphamCongtrinh.php
namespace Diepxuan\Catalog\Http\Livewire\CO\Catalogs;

class NhomsanphamCongtrinh extends Component
{
    const MA_CT = 'CO';
    const LIST_TYPE = 'DMNHSPCT';

    public function render(): View
    {
        return view('catalog::co.catalogs.nhom-san-pham');
    }
}
```

## Dependencies

| Package | Module | Mô tả |
|---------|--------|--------|
| diepxuan/catalog | CO | Module sản xuất |

## Progress Checklist

- [x] Phan tich DLL
- [ ] Tim kiem mapping SP
- [ ] Tao Model DMNHSPCT
- [ ] Tao Livewire NhomsanphamCongtrinh
- [ ] Tao View
- [ ] Test CRUD
---
## Audit Status
- **Ngày audit:** 2026-05-10
- **Kết quả:** PENDING — spec đầy đủ, chưa implement

## Portal implementation status

- **Status:** SHELL_ONLY — route `co.dict.codmnhspct` ton tai nhung la `SimbaPage` shell (chua co Livewire component). Chua co man hinh CRUD.
- **Route:** `co.dict.codmnhspct` (truoc ghi sai la `co.dmnhspct`)
- **Source:** SimbaDictionaryRegistry / SimbaRouteRegistry.


---

## 🔑 SỬA TÊN BẢNG/SP BỊA (2026-12-27 — task 535)

Spec cũ ghi các SP **không tồn tại** trong DB Simba: `DMNHSPCT_Get`, `DMNHSPCT_Insert`, `DMNHSPCT_Update`, `DMNHSPCT_Delete`.
DLL `CODMNHSPCT.dll` → bảng **`CoDmNhSpct`** (0 dòng), SP `asCOGetDMNHSPCT` / `asCOInsDMNHSPCT` / `asCOUpdDMNHSPCT` / `asCODelDMNHSPCT` (từ `sysDAOInfo`).

Tên bảng đúng: **`CoDmNhSpct`** (0 dòng cty 001).
