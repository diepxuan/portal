# Task 041: CO - Danh muc nhom san pham

- **API docs:** [api/560.md](../api/560.md) — CRUD CoDmNhspct nhóm công trình (asCOIns/Upd/DelDMNHSPCT) (2026-12-28)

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
| `DMNHSPCT_Get` | Lấy danh sách nhóm SP |
| `DMNHSPCT_Insert` | Thêm nhóm SP |
| `DMNHSPCT_Update` | Cập nhật nhóm SP |
| `DMNHSPCT_Delete` | Xóa nhóm SP |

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

## Cập nhật (2026-12-28 — task 560): SHELL_ONLY → DONE (component mới + CRUD + fix 4 wrapper)

Trước: **SHELL_ONLY** — metadata `co.dict.codmnhspct` có nhưng **không có route,
không có component**. Nay tạo mới `Co\Dict\Codmnhspct` + view + route tự sinh.

Ảnh `codmnhspct-nhom-cong-trinh.webp` + `...-moi.webp`: **12 cột** (Mã nhóm, Tên
nhóm, Cấp, Nhóm mẹ, STT nhóm, Tên nhóm SPCT, Ghi chú, KSD, Ngày tạo, Người tạo,
Ngày sửa, Người sửa) + **Mới/Sửa/Xoá/Đổi mã/In** — DLL `frmCODMNHSPCT :
frmDMView` không ẩn nút nào.

SP (`sysDAOInfo` table `CODMNHSPCT`):
- `asCOGetDMNHSPCT` (3) — `SPACE((cap-1)*3)+ten_nhspct AS ten_nhspct_view`,
  `LEFT JOIN codmnhspct b` (nhóm mẹ) → cty 001 = **0 dòng**
- `asCOInsDMNHSPCT` (11), `asCOUpdDMNHSPCT` (11), `asCODelDMNHSPCT` (3,
  `afChkExistsCodeDict` → **pRet=50004** nếu đã dùng, xong còn `asUpdateLevel2Tree`)
- đổi mã: `asDoiMa` (`MA_NHSPCT` / `CODMNHSPCT`); `sidmma` MA_NHSPCT có
  `codmnhspct.ma_nhspct`, `codmspct.ma_nhspct`

🐛 **4 wrapper bug đã fix trong task này**:
- `AsCOGetDMNHSPCT::call()` truyền **`[]`** (mất cả 3 param)
- `AsCOUpdDMNHSPCT::call()` truyền **`[]`** (mất cả 11 param)
- `AsCOInsDMNHSPCT::call()` **thiếu `pMa_cty`** + thiếu `pRet` output
- `AsCODelDMNHSPCT::call()` thiếu `pRet` output

Verify `/simba/co/dict/codmnhspct` → 200, 13 cột, 0 dòng, nút Mới/In,
modal `Nhóm công trình [Mới]` 8 label.
