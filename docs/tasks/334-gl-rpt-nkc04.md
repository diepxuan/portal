# Task 334: GlRptNkc04

## Nhom: GL (So cai tong hop)

## Muc tieu
Chuyen doi module Nkc04 (So nhat ky ban hang) tu .NET sang PHP Laravel.

## Chi tiet
- **DLL:** GlRptNkc04.dll
- **Assembly Title:** So nhat ky ban hang
- **Version:** 9.1.0.0
- **Namespace:** `AsiaErp.UserInterface`
- **Company:** Asia Software Development JSC
- **Ma_ct:** GL

## Cau truc du lieu

### Bang tham chieu

| Bang | Mo ta | Relationship |
|------|-------|---------------|
| DMTK | Danh muc tai khoan | Drilldown theo tk |
| DMKH | Danh muc khach hang | Lookup ma_kh |

### Parameters

| Parameter | Mo ta |
|-----------|-------|
| CompanyID | Ma cong ty |
| ngay1, ngay2 | Ngay bat dau/ket thuc |
| tk_phai_thu | TK phai thu (par2) |
| tk_dt_hh | TK doanh thu hang hoa (par3) |
| tk_dt_tp | TK doanh thu thanh pham (par4) |
| tk_dt_dv | TK doanh thu dich vu (par5) |
| ma_nt | Ma ngoai te |

---

## Form classes

### 1. frmGlRptNkc04
- **Ke thua:** frmReport
- **Chuc nang:** So nhat ky ban hang

### Controls

| Control | Type | Mo ta |
|---------|------|-------|
| txtTk_Phai_thu | AsTextBox | TK phai thu (par2) |
| txtTk_Dt_hh | AsTextBox | TK DT hang hoa (par3) |
| txtTk_Dt_tp | AsTextBox | TK DT thanh pham (par4) |
| txtTk_Dt_dv | AsTextBox | TK DT dich vu (par5) |
| cboKyBc | ComboBox | Chon ky bao cao |
| txtNgay1, txtNgay2 | AsMaskedTextBox | Ngay bat dau/ket thuc |
| cboMau_bc | ComboBox | Chon mau bao cao |
| txtMa_Nt | AsTextBox | Ma ngoai te |
| cmdOk, cmdCancel, cmdExcel | Button | Nut dieu khien |

---

## Stored Procedures

| SP Name | Mo ta |
|---------|-------|
| SP_GL_RPT_NKC04_GET | Lay du lieu so nhat ky ban hang |

### Parameters reference

```sql
EXEC SP_GL_RPT_NKC04_GET
    @pMa_cty VARCHAR(50),
    @pNgay1 DATETIME,
    @pNgay2 DATETIME,
    @pTk_phai_thu VARCHAR(50) = NULL,
    @pTk_dt_hh VARCHAR(50) = NULL,
    @pTk_dt_tp VARCHAR(50) = NULL,
    @pTk_dt_dv VARCHAR(50) = NULL,
    @pMa_nt VARCHAR(50) = NULL
```

---

## Business Logic

### Business Rules

1. **So NK ban hang**: Hien thi cac CT ban hang theo TK DT
2. **Loc theo TK**: Phai thu, DT hang hoa, thanh pham, dich vu
3. **Drill-down**: Chi tiet theo tai khoan

---

## Mapping PHP

### 1. Report Service

```php
// diepxuan/laravel-simba/src/Services/GL/NKC04Service.php
namespace Diepxuan\Simba\Services\GL;

class NKC04Service
{
    public function getReport(array $params): array;
}
```

### 2. Livewire Component

```php
// diepxuan/laravel-catalog/src/Http/Livewire/GL/Socai/Nkc04.php
namespace Diepxuan\Catalog\Http\Livewire\GL\Socai;

class Nkc04 extends Component
{
    const MA_CT = 'GL';

    public ?string $tk_phai_thu = null;
    public ?string $tk_dt_hh = null;
    public ?string $tk_dt_tp = null;
    public ?string $tk_dt_dv = null;
    public ?Carbon $ngay1 = null;
    public ?Carbon $ngay2 = null;
    public ?string $ma_nt = null;
}
```

### 3. Views

```
resources/views/catalog/gl/socai/
├── nkc04.blade.php
└── _nkc04-form.blade.php
```

### 4. Routes

```php
Route::get('/catalog/gl/socai/nkc04', [Nkc04::class, 'render'])
    ->name('catalog.gl.socai.nkc04');
```

---

## Dependencies

| Loai | Package | File | Ghi chu |
|------|---------|------|---------|
| Service | laravel-simba | NKC04Service.php | Chinh |
| Component | laravel-catalog | Nkc04.php | Livewire |
| Lookup | laravel-simba | DMTK.php | Tai khoan |

---

## Progress Checklist

- [ ] Phan tich yeu cau & review DLL
- [ ] Tao Report Service
- [ ] Tao Livewire Component
- [ ] Tao Views
- [ ] Them Routes
- [ ] Test so NK ban hang
- [ ] Test drill-down
- [ ] Test export Excel
- [ ] Integration test
---
## Audit Status
- **Ngày audit:** 2026-05-10
- **Kết quả:** PENDING — spec đầy đủ, chưa implement

## Portal implementation status

- **Status:** DONE (component) — `Gl\Rpt\Glrptnkc04` + route `gl.rpt.glrptnkc04`, verify browser 2026-11-25: **1 dòng / 27 cột**
- **API docs:** [api/458.md](../api/458.md) — READ-ONLY Glrptnkc04 (2026-12-28)
- **Route:** `gl.task.334`


## Portal implementation (2026-11-25)

- **Component:** `Gl\Rpt\Glrptnkc04` (kế thừa `Rpt\AbstractReport`)
- **View:** `gl/rpt/glrptnkc04.blade.php` + filter tương ứng
- **Route:** `gl.rpt.glrptnkc04`

### Verify browser thật

| Kiểm chứng | Kết quả |
|---|---|
| Livewire component | `catalog::gl.rpt.glrptnkc04` render thật |
| Dữ liệu | **1 dòng / 27 cột** |
| Page error | **0** |

---

## Rà soát ảnh SimbaERP + nâng cấp UI (2026-12-26)

### Ảnh SimbaERP đối chiếu

Ảnh `glrptnkc04-so-nhat-ky-ban-hang-loc.webp`:
Mẫu báo cáo `1. Sổ nhật ký bán hàng` | Tiêu đề `SỔ NHẬT KÝ BÁN HÀNG`
| Kỳ báo cáo (tháng 12 + 01/12–31/12/2026)
| **TKDT hàng hoá `5111`** | **TKDT thành phẩm `5112`** | **TKDT dịch vụ `5113`**
| **TK phải thu `131,111,112`** | Mã ngoại tệ + radio VND/Ngoại tệ.

### 🔑 Mapping xác nhận (OBJECT_DEFINITION asGLRptNKC04)

```sql
@pDs_Tk_Pt    -> g.tk     (TK phải thu — 131,111,112)
@pDs_Tk_Dt_Hh -> g.tk_du  (TKDT hàng hoá — 5111)
@pDs_Tk_Dt_Tp -> g.tk_du  (TKDT thành phẩm — 5112)
@pDs_Tk_Dt_Dv -> g.tk_du  (TKDT dịch vụ — 5113)
```

### Default theo ảnh → hiệu quả dữ liệu

| Cấu hình | Số dòng (cty 001, kỳ 2026-12) |
|---|---:|
| **default theo ảnh** (`hh=5111, tp=5112, dv=5113, pt=131,111,112`) | **137** (0,8s) |
| component cũ (null hết) | 0 |

### Giao diện theo ảnh (7 field)

| # | Field | Portal |
|---|---|---|
| 1 | Mẫu báo cáo | ✅ `pMau` = `01` |
| 2 | Tiêu đề | ✅ `pTieu_de` = `SỔ NHẬT KÝ BÁN HÀNG` |
| 3 | Kỳ báo cáo | ✅ `component.timer` + `syncTimer()` |
| 4 | TKDT hàng hoá | ✅ `input-taikhoan multiple`, mặc định `5111` |
| 5 | TKDT thành phẩm | ✅ mặc định `5112` |
| 6 | TKDT dịch vụ | ✅ mặc định `5113` |
| 7 | TK phải thu | ✅ mặc định `131,111,112` |
| 8 | Mã ngoại tệ + radio VND/NT | ✅ `pMa_Nt` + `pLoaiNt` |

### Bằng chứng verify browser thật (2026-12-26, cty 001)

```
/simba/gl/rpt/glrptnkc04 → HTTP 200
labels: Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | TKDT hàng hoá | TKDT thành phẩm
  | TKDT dịch vụ | TK phải thu | Mã ngoại tệ | VND | Ngoại tệ
defaults: 5111 / 5112 / 5113 / 131,111,112
submit kỳ 2026-12-01..2026-12-31 → "137 dòng dữ liệu"
```

### Ghi chú

Đối chiếu §2.8.2: đủ component, route 200, submit đúng kỳ, timer, **label cột tiếng
Việt**, sticky header, cột `#`, format `vi-VN`, radio VND/NT, xuất Excel, empty
state, `errorMessage`. Chấp nhận thiếu: click dòng → chi tiết (SP 1 resultset).
