# Task 337: GlRptNkc07

## Nhom: GL (So cai tong hop)

## Muc tieu
Chuyen doi module Nkc07 (So cai chu T cua mot tai khoan) tu .NET sang PHP Laravel.

## Chi tiet
- **DLL:** GlRptNkc07.dll
- **Assembly Title:** So cai chu T cua mot tai khoan
- **Version:** 9.1.0.0
- **Namespace:** `AsiaErp.UserInterface`
- **Company:** Asia Software Development JSC
- **Ma_ct:** GL

## Cau truc du lieu

### Bang tham chieu

| Bang | Mo ta | Relationship |
|------|-------|---------------|
| DMTK | Danh muc tai khoan | Drilldown theo tk |

### Parameters

| Parameter | Mo ta |
|-----------|-------|
| CompanyID | Ma cong ty |
| ngay1, ngay2 | Ngay bat dau/ket thuc |

---

## Form classes

### 1. frmGlRptNkc07
- **Ke thua:** frmReport
- **Chuc nang:** So cai chu T cua mot tai khoan

### Controls

| Control | Type | Mo ta |
|---------|------|-------|
| cboKyBc | ComboBox | Chon ky bao cao |
| txtNgay1, txtNgay2 | AsMaskedTextBox | Ngay bat dau/ket thuc |
| cboMau_bc | ComboBox | Chon mau bao cao |
| txtMa_Nt | AsTextBox | Ma ngoai te |
| optVND, optNt | RadioButton | Tuy chon tien te |
| cmdOk, cmdCancel, cmdExcel | Button | Nut dieu khien |

---

## Stored Procedures

| SP Name | Mo ta |
|---------|-------|
| SP_GL_RPT_NKC07_GET | Lay du lieu so cai chu T |

### Parameters reference

```sql
EXEC SP_GL_RPT_NKC07_GET
    @pMa_cty VARCHAR(50),
    @pNgay1 DATETIME,
    @pNgay2 DATETIME
```

---

## Business Logic

### Business Rules

1. **So cai chu T**: Hien thi so cai dang chu T cho mot tai khoan
2. **Drill-down**: Chi tiet theo tai khoan

---

## Mapping PHP

### 1. Report Service

```php
// diepxuan/laravel-simba/src/Services/GL/NKC07Service.php
namespace Diepxuan\Simba\Services\GL;

class NKC07Service
{
    public function getReport(array $params): array;
}
```

### 2. Livewire Component

```php
// diepxuan/laravel-catalog/src/Http/Livewire/GL/Socai/Nkc07.php
namespace Diepxuan\Catalog\Http\Livewire\GL\Socai;

class Nkc07 extends Component
{
    const MA_CT = 'GL';

    public ?Carbon $ngay1 = null;
    public ?Carbon $ngay2 = null;
    public ?string $ma_nt = null;
}
```

### 3. Views

```
resources/views/catalog/gl/socai/
├── nkc07.blade.php
└── _nkc07-form.blade.php
```

### 4. Routes

```php
Route::get('/catalog/gl/socai/nkc07', [Nkc07::class, 'render'])
    ->name('catalog.gl.socai.nkc07');
```

---

## Dependencies

| Loai | Package | File | Ghi chu |
|------|---------|------|---------|
| Service | laravel-simba | NKC07Service.php | Chinh |
| Component | laravel-catalog | Nkc07.php | Livewire |

---

## Progress Checklist

- [ ] Phan tich yeu cau & review DLL
- [ ] Tao Report Service
- [ ] Tao Livewire Component
- [ ] Tao Views
- [ ] Them Routes
- [ ] Test so cai chu T
- [ ] Test drill-down
- [ ] Test export Excel
- [ ] Integration test
---
## Audit Status
- **Ngày audit:** 2026-05-10
- **Kết quả:** PENDING — spec đầy đủ, chưa implement

## Portal implementation status

- **Status:** DONE (component) — `Gl\Rpt\Glrptnkc07` + route `gl.rpt.glrptnkc07`, verify browser 2026-11-25: **3 dòng / 14 cột**
- **Route:** `gl.task.337`


## Portal implementation (2026-11-25)

- **Component:** `Gl\Rpt\Glrptnkc07` (kế thừa `Rpt\AbstractReport`)
- **View:** `gl/rpt/glrptnkc07.blade.php` + filter tương ứng
- **Route:** `gl.rpt.glrptnkc07`

### 🐛 Bug wrapper `AsGLRptNKC07` — đã sửa

Wrapper cũ gửi **6 tham số** nhưng SP chỉ nhận **5**:

| Bỏ | Giữ |
|---|---|
| `pNhom_tk` | `pMa_Cty`, `Ngay_ct1`, `Ngay_ct2`, `pTk`, `pMa_nt` |

→ SP báo `has too many arguments specified`.

> `procedures.md` **có** `pNhom_tk`, nhưng SP thật **không có**.
> Đây là trường hợp thứ 2 docs ghi tham số không tồn tại.

### Verify browser thật

| Kiểm chứng | Kết quả |
|---|---|
| Livewire component | `catalog::gl.rpt.glrptnkc07` render thật |
| Dữ liệu | **3 dòng / 14 cột** |
| Page error | **0** |

---

## Rà soát ảnh SimbaERP + nâng cấp UI (2026-12-26)

Theo yêu cầu Sếp: đối chiếu `simba-docs/images/asia/gl/reports/glrptnkc07-*.webp`
với UI Portal.

### Ảnh SimbaERP đối chiếu

Ảnh `glrptnkc07-so-chi-tiet-cua-mot-tai-khoan-loc.webp` — **5 field**:
Mẫu báo cáo `1. Sổ chữ T của một tài khoản` | Tiêu đề `SỔ CHỮ T CỦA MỘT TÀI KHOẢN`
| Kỳ báo cáo (tháng 12 + 01/12–31/12/2026) | **Tài khoản `331`**
| Mã ngoại tệ + radio VND/Ngoại tệ.

**KHÔNG có field "Nhóm TK"** — xác nhận lại: `@pNhom_tk` bị **comment trong SP**
(`--@pNhom_tk nvarchar(1)` trong `OBJECT_DEFINITION asGLRptNKC07`), SP chỉ 5 tham số.

### 🔑 BUG ĐÃ SỬA: filter bind `wire:model="pNhom_tk"` vào property KHÔNG tồn tại

Filter cũ có ô `pNhom_tk` bind vào property `pNhom_tk` **không có** trong
component (`Gl\Rpt\Glrptnkc07`) → Livewire bỏ qua (không 500 nhưng nhập liệu
mất hút, UI hiện ô vô dụng).

**Đã xoá** khỏi filter view; thêm các field theo ảnh.

### Giao diện theo ảnh

| # | Field | Portal |
|---|---|---|
| 1 | Mẫu báo cáo | ✅ `pMau` = `01` |
| 2 | Tiêu đề | ✅ `pTieu_de` = `SỔ CHỮ T CỦA MỘT TÀI KHOẢN` |
| 3 | Kỳ báo cáo | ✅ `component.timer` + `syncTimer()` |
| 4 | Tài khoản | ✅ `input-taikhoan`, mặc định `331` (ảnh) |
| 5 | Mã ngoại tệ + radio VND/NT | ✅ `pMa_nt` + `pLoaiNt` |
| — | ~~Nhóm TK~~ | ❌ **đã xoá** (SP không có tham số) |

### Bằng chứng verify browser thật (2026-12-26, cty 001)

```
/simba/gl/rpt/glrptnkc07 → HTTP 200
labels: Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Tài khoản | Mã ngoại tệ | VND | Ngoại tệ
default pTk=331, kỳ 2026-12-01..2026-12-31 → "10 dòng dữ liệu"
```

### Đối chiếu §2.8.2

Đủ: component, route 200, submit đúng kỳ, timer, **label cột tiếng Việt**, sticky
header, cột `#`, format `vi-VN`, radio VND/NT, xuất Excel, empty state, `errorMessage`.
Chấp nhận thiếu: click dòng → chi tiết (SP 1 resultset).

### Ghi chú

- Trước đây doc ghi "3 dòng / 14 cột" — nay với `pTk=331` kỳ 2026-12 ra **10 dòng**
  (do đổi mặc định từ `null` → `331` như ảnh).
- Cùng loại bug "binding không tồn tại" còn **17 filter** khác (xem task 490).
