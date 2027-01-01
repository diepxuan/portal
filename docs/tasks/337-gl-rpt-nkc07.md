# Task 337: GlRptNkc07

**API docs:** [api/487.md](../api/487.md) — READ-ONLY Glrptf5nkc07 (asGLRptF5NKC07) (2026-12-28)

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

## Rà soát ảnh SimbaERP + sửa UI (2026-12-27) — task 337

### Ảnh đối chiếu

`simba-docs/images/asia/gl/reports/glrptnkc07-so-chi-tiet-cua-mot-tai-khoan-{loc,ket-qua}.webp`
+ form gốc `frmGlRptNkc07.cs`.

### Form gốc (ảnh) — 5 field

| # | Nhãn ảnh | Default | Ghi chú |
|---:|---|---|---|
| 1 | **Mẫu báo cáo** | 01 | combo `cboMau_bc` |
| 2 | **Tiêu đề** | "SỔ CHỮ T CỦA MỘT TÀI KHOẢN" | `txtTieu_De` |
| 3 | **Kỳ báo cáo** | 01/12→31/12/2026 | tháng + cặp ngày |
| 4 | **Tài khoản** | **331** | **BẮT BUỘC** (`ValidData` = `ChkEmtyTextBox(txtTk)`) |
| 5 | **Mã ngoại tệ** | VND | + radio VND/Ngoại tệ |

`LoadData()` = (CompanyID, `txtNgay1`, `txtNgay2`, `txtTk`, `txtMa_Nt`) → SP
`asGLRptNKC07` **5 tham số**: `@pMa_Cty, @Ngay_ct1, @Ngay_ct2, @pTk, @pMa_nt`.

### 🔑 5 BUG ĐÃ SỬA

| # | Bug | Chi tiết |
|---:|---|---|
| 1 | **Thiếu Mẫu báo cáo + Tiêu đề** | thêm `pMau`, `pTieu_de` |
| 2 | **Filter dùng tên tham số thô** (`Ngay_ct1`, `pTk`, `pMa_nt`) | đổi sang **nhãn tiếng Việt theo ảnh** |
| 3 | **KHÔNG validate `pTk` bắt buộc** | form gốc `ValidData()` = `ChkEmtyTextBox(txtTk)` → thêm `validateReport()` |
| 4 | **Filter có field `pNhom_tk` KHÔNG tồn tại trong SP** | SP chỉ 5 tham số → **bỏ** |
| 5 | **Thiếu default** `pTk='331'`, `pMa_nt='VND'`, ngày đầu/cuối tháng | `initialiseFilters()` (ảnh: Tài khoản = 331) |

+ `submit()` cap 300 dòng.

### Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/gl/rpt/glrptnkc07 → 200
labels: Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Tài khoản | Mã ngoại tệ
default: pTk=331, pMa_nt=VND
submit (default) → "10 dòng dữ liệu", errorMessage=null
XOÁ TRỐNG pTk → submit → hiện "Phải nhập Tài khoản." (hasMsg=true), 0 dòng
```
