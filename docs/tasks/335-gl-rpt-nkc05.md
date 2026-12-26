# Task 335: GlRptNkc05

## Nhom: GL (So cai tong hop)

## Muc tieu
Chuyen doi module Nkc05 (So nhat ky mua hang) tu .NET sang PHP Laravel.

## Chi tiet
- **DLL:** GlRptNkc05.dll
- **Assembly Title:** So nhat ky mua hang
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
| tk_phai_tra | TK phai tra (par2) |
| tk_hh | TK hang hoa (par3) |
| tk_nvl | TK nguyen vat lieu (par4) |
| tk_kho_khac | TK kho khac (par5) |
| ma_nt | Ma ngoai te |

---

## Form classes

### 1. frmGlRptNkc05
- **Ke thua:** frmReport
- **Chuc nang:** So nhat ky mua hang

### Controls

| Control | Type | Mo ta |
|---------|------|-------|
| txtTk_Phai_tra | AsTextBox | TK phai tra (par2) |
| txtTk_Hh | AsTextBox | TK hang hoa (par3) |
| txtTk_Nvl | AsTextBox | TK nguyen vat lieu (par4) |
| txtTk_Kho_khac | AsTextBox | TK kho khac (par5) |
| cboKyBc | ComboBox | Chon ky bao cao |
| txtNgay1, txtNgay2 | AsMaskedTextBox | Ngay bat dau/ket thuc |
| cboMau_bc | ComboBox | Chon mau bao cao |
| txtMa_Nt | AsTextBox | Ma ngoai te |
| cmdOk, cmdCancel, cmdExcel | Button | Nut dieu khien |

---

## Stored Procedures

| SP Name | Mo ta |
|---------|-------|
| SP_GL_RPT_NKC05_GET | Lay du lieu so nhat ky mua hang |

### Parameters reference

```sql
EXEC SP_GL_RPT_NKC05_GET
    @pMa_cty VARCHAR(50),
    @pNgay1 DATETIME,
    @pNgay2 DATETIME,
    @pTk_phai_tra VARCHAR(50) = NULL,
    @pTk_hh VARCHAR(50) = NULL,
    @pTk_nvl VARCHAR(50) = NULL,
    @pTk_kho_khac VARCHAR(50) = NULL,
    @pMa_nt VARCHAR(50) = NULL
```

---

## Business Logic

### Business Rules

1. **So NK mua hang**: Hien thi cac CT mua hang theo TK
2. **Loc theo TK**: Phai tra, hang hoa, nguyen vat lieu, kho khac
3. **Drill-down**: Chi tiet theo tai khoan

---

## Mapping PHP

### 1. Report Service

```php
// diepxuan/laravel-simba/src/Services/GL/NKC05Service.php
namespace Diepxuan\Simba\Services\GL;

class NKC05Service
{
    public function getReport(array $params): array;
}
```

### 2. Livewire Component

```php
// diepxuan/laravel-catalog/src/Http/Livewire/GL/Socai/Nkc05.php
namespace Diepxuan\Catalog\Http\Livewire\GL\Socai;

class Nkc05 extends Component
{
    const MA_CT = 'GL';

    public ?string $tk_phai_tra = null;
    public ?string $tk_hh = null;
    public ?string $tk_nvl = null;
    public ?string $tk_kho_khac = null;
    public ?Carbon $ngay1 = null;
    public ?Carbon $ngay2 = null;
    public ?string $ma_nt = null;
}
```

### 3. Views

```
resources/views/catalog/gl/socai/
├── nkc05.blade.php
└── _nkc05-form.blade.php
```

### 4. Routes

```php
Route::get('/catalog/gl/socai/nkc05', [Nkc05::class, 'render'])
    ->name('catalog.gl.socai.nkc05');
```

---

## Dependencies

| Loai | Package | File | Ghi chu |
|------|---------|------|---------|
| Service | laravel-simba | NKC05Service.php | Chinh |
| Component | laravel-catalog | Nkc05.php | Livewire |
| Lookup | laravel-simba | DMTK.php | Tai khoan |

---

## Progress Checklist

- [ ] Phan tich yeu cau & review DLL
- [ ] Tao Report Service
- [ ] Tao Livewire Component
- [ ] Tao Views
- [ ] Them Routes
- [ ] Test so NK mua hang
- [ ] Test drill-down
- [ ] Test export Excel
- [ ] Integration test
---
## Audit Status
- **Ngày audit:** 2026-05-10
- **Kết quả:** PENDING — spec đầy đủ, chưa implement

## Portal implementation status

- **Status:** DONE (component) — `Gl\Rpt\Glrptnkc05` + route `gl.rpt.glrptnkc05`, verify browser 2026-11-25: **1 dòng / 30 cột**
- **Route:** `gl.task.335`


## Portal implementation (2026-11-25)

- **Component:** `Gl\Rpt\Glrptnkc05` (kế thừa `Rpt\AbstractReport`)
- **View:** `gl/rpt/glrptnkc05.blade.php` + filter tương ứng
- **Route:** `gl.rpt.glrptnkc05`

### Verify browser thật

| Kiểm chứng | Kết quả |
|---|---|
| Livewire component | `catalog::gl.rpt.glrptnkc05` render thật |
| Dữ liệu | **1 dòng / 30 cột** |
| Page error | **0** |

---

## Rà soát ảnh SimbaERP + nâng cấp UI (2026-12-26)

Theo yêu cầu Sếp: đối chiếu `simba-docs/images/asia/gl/reports/glrptnkc05-*.webp`
+ `simba-docs/asia/gl/reports/GLRptNkc05.md` với UI Portal.

### Ảnh SimbaERP đối chiếu

Ảnh `glrptnkc05-so-nhat-ky-mua-hang-loc.webp`:
Mẫu báo cáo `1. Sổ nhật ký mua hàng` | Tiêu đề `SỔ NHẬT KÝ MUA HÀNG`
| Kỳ báo cáo (tháng 12 + 01/12–31/12/2026)
| **TK hàng hoá `156`** | **TK NVL `152`** | **TK kho khác `153,151`**
| **TK phải trả `331,111,112`** | Mã ngoại tệ + radio VND/Ngoại tệ.

### 🔑 Xác nhận mapping tham số SP (OBJECT_DEFINITION asGLRptNKC05)

```sql
@pDs_Tk_hh   -> g.tk     (TK hàng hoá)
@pDs_Tk_Nvl  -> g.tk     (TK nguyên vật liệu)
@pDs_Tk_khac -> g.tk     (TK kho khác)
@pDs_Tk_pt   -> g.tk_du  (TK phải trả — đối ứng)
```

### Default theo ảnh → hiệu quả dữ liệu

| Cấu hình | Số dòng (cty 001, kỳ 2026-12) |
|---|---:|
| **default theo ảnh** (`hh=156, Nvl=152, khac=153,151, pt=331,111,112`) | **9** |
| để trống hết | 1 (chỉ dòng tổng) |

→ Trước đây component để `null` hết → chỉ ra 1 dòng tổng; giờ default theo ảnh
ra **9 dòng**.

### Giao diện theo ảnh (đã làm)

| # | Field | Portal |
|---|---|---|
| 1 | Mẫu báo cáo | ✅ `pMau` = `01` |
| 2 | Tiêu đề | ✅ `pTieu_de` = `SỔ NHẬT KÝ MUA HÀNG` |
| 3 | Kỳ báo cáo | ✅ `component.timer` + `syncTimer()` |
| 4 | TK hàng hoá | ✅ `input-taikhoan` multiple, mặc định `156` |
| 5 | TK NVL | ✅ mặc định `152` |
| 6 | TK kho khác | ✅ mặc định `153,151` |
| 7 | TK phải trả | ✅ mặc định `331,111,112` |
| 8 | Mã ngoại tệ + radio VND/NT | ✅ `pMa_Nt` + `pLoaiNt` |

### Bằng chứng verify browser thật (2026-12-26, cty 001)

```
/simba/gl/rpt/glrptnkc05 → HTTP 200
labels: Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | TK hàng hoá | TK NVL
        | TK kho khác | TK phải trả | Mã ngoại tệ | VND | Ngoại tệ
default: hh=156, nvl=152, khac=153,151, pt=331,111,112
submit kỳ 2026-12-01..2026-12-31 → "9 dòng dữ liệu"
cột: # | Ngày ghi sổ | Số CT | Ngày CT | Diễn giải | TK nợ (HH&NVL)
     | TK nợ khác | TK có | Tiền HH | Tiền NVL | Tiền khác | Phải trả
     | Mã NCC | Tên NCC | Hợp đồng
```

### Đối chiếu §2.8.2

Đủ: component, route 200, submit đúng kỳ, timer, **label cột tiếng Việt**, sticky
header, cột `#`, dòng tổng `bold` (Tổng phát sinh 453 481 003), format `vi-VN`,
radio VND/NT, xuất Excel, empty state, `errorMessage`.
Chấp nhận thiếu: click dòng → chi tiết (SP 1 resultset).
