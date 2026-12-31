# Task 323: GlRptBctc01

- **API docs:** [api/323.md](../api/323.md) — READ-ONLY BCTC01 (asGLRptBCTC01) (2026-12-28)

## Nhom: GL (So cai tong hop)

## Muc tieu
Chuyen doi module BCTC01 (Bang can doi phat sinh cac tai khoan) tu .NET sang PHP Laravel.

## Chi tiet
- **DLL:** GlRptBctc01.dll
- **Assembly Title:** Bang can doi phat sinh cac tai khoan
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

### 1. frmGlRptBctc01
- **Ke thua:** frmReport
- **Chuc nang:** Bang can doi phat sinh cac tai khoan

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
| SP_GL_RPT_BCTC01_GET | Lay du lieu BCTC01 |

### Parameters reference

```sql
EXEC SP_GL_RPT_BCTC01_GET
    @pMa_cty VARCHAR(50),
    @pNgay1 DATETIME,
    @pNgay2 DATETIME
```

---

## Business Logic

### Business Rules

1. **Bang can doi PS**: Hien thi so du dau ky, phat sinh, so du cuoi ky
2. **Drill-down**: Chi tiet theo tai khoan

---

## Mapping PHP

### 1. Report Service

```php
// diepxuan/laravel-simba/src/Services/GL/BCTC01Service.php
namespace Diepxuan\Simba\Services\GL;

class BCTC01Service
{
    public function getReport(array $params): array;
}
```

### 2. Livewire Component

```php
// diepxuan/laravel-catalog/src/Http/Livewire/GL/Baocao/Bctc01.php
namespace Diepxuan\Catalog\Http\Livewire\GL\Baocao;

class Bctc01 extends Component
{
    const MA_CT = 'GL';

    public ?Carbon $ngay1 = null;
    public ?Carbon $ngay2 = null;
    public ?string $ma_nt = null;
}
```

### 3. Views

```
resources/views/catalog/gl/baocao/
├── bctc01.blade.php
└── _bctc01-form.blade.php
```

### 4. Routes

```php
Route::get('/catalog/gl/baocao/bctc01', [Bctc01::class, 'render'])
    ->name('catalog.gl.baocao.bctc01');
```

---

## Dependencies

| Loai | Package | File | Ghi chu |
|------|---------|------|---------|
| Service | laravel-simba | BCTC01Service.php | Chinh |
| Component | laravel-catalog | Bctc01.php | Livewire |

---

## Progress Checklist

- [ ] Phan tich yeu cau & review DLL
- [ ] Tao Report Service
- [ ] Tao Livewire Component
- [ ] Tao Views
- [ ] Them Routes
- [ ] Test bao cao
- [ ] Test drill-down
- [ ] Test export Excel
- [ ] Integration test
---
## Audit Status
- **Ngày audit:** 2026-05-10
- **Kết quả:** PENDING — spec đầy đủ, chưa implement

## Portal implementation status

- **Status:** DONE (component) — `Gl\Rpt\Glrptbctc01` + route `gl.rpt.glrptbctc01`, verify browser 2026-11-25: **0 dòng** (cần pMau/pQd_cdkt đúng)
- **Route:** `gl.task.323`


## Portal implementation (2026-11-25)

- **Component:** `Gl\Rpt\Glrptbctc01` (kế thừa `Rpt\AbstractReport`)
- **View:** `gl/rpt/glrptbctc01.blade.php` + filter tương ứng
- **Route:** `gl.rpt.glrptbctc01`
- **SP:** `asGLRptBCTC01` — 7 tham số, wrapper sạch

### Verify browser thật

| Kiểm chứng | Kết quả |
|---|---|
| Livewire component | `catalog::gl.rpt.glrptbctc01` render thật |
| 2026 / 2024 | **0 dòng**, không `errorMessage` |
| Page error | **0** |

### ⚠️ 0 dòng — cần tham số mẫu báo cáo

Báo cáo cần `pMau` (mẫu báo cáo) và `pTk`/`pBac_tk`/`pTk_sc` có giá trị cụ thể
đúng cấu hình. Để trống → SP trả rỗng.

**Cần:** người dùng quen SimbaERP xác nhận giá trị đúng.

---

## Rà soát ảnh SimbaERP + nâng cấp UI (2026-12-26)

### Nguồn đối chiếu

- Ảnh `simba-docs/images/asia/gl/reports/glrptbctc01-bang-can-doi-so-phat-sinh-loc.webp`
- Form gốc `simba-docs/decompiled/asia/GlRptBctc01.dll/AsiaErp.UserInterface/frmGlRptBctc01.cs`
  (`LoadData()` — 7 tham số đúng thứ tự SP)

### Giao diện theo ảnh (7 field)

| # | Field | Portal |
|---|---|---|
| 1 | Mẫu báo cáo | ✅ `pMau` = `01` |
| 2 | Tiêu đề | ✅ `pTieu_de` = `BẢNG CÂN ĐỐI SỐ PHÁT SINH` |
| 3 | Kỳ báo cáo | ✅ `component.timer` + `syncTimer()` |
| 4 | Tài khoản | ✅ `input-taikhoan`, mặc định **`331`** (ảnh) |
| 5 | **In đến bậc** | ✅ `pBac_tk` number, mặc định **`9`** |
| 6 | **Lên cho tk sổ cái** | ✅ checkbox `pTk_sc` (BIT) |
| 7 | Mã ngoại tệ + radio | ✅ `pMa_nt` + `pLoaiNt` |

### 🔑 Xác nhận tham số SP `asGLRptBCTC01` (7)

`@pMa_cty, @Ngay_ct1, @Ngay_ct2, @pTk (=''), @pBac_tk INT=9, @pTk_sc BIT=0, @pMa_nt (='')`
— kiểm chứng `INFORMATION_SCHEMA.PARAMETERS`.

`@pTk_sc = 1` → `@TKSC=0` (chỉ lên tài khoản sổ cái).

### Hiệu quả default theo ảnh (cty 001, kỳ 2026-12)

| `pTk` | `pBac_tk` | `pTk_sc` | Số dòng |
|---|---|---:|---:|
| **`331`** | **`9`** | **0** (ảnh) | **2** (27 cột) |
| `''` (bỏ trống) | `9` | 0 | **60** |
| `331` | `''` | `''` | 1 |
| `null` (component cũ) | `null` | `null` | 0 |

→ Component cũ để `null` → **0 dòng**; default ảnh ra **2 dòng**.

### Bằng chứng verify browser thật (2026-12-26, cty 001)

```
/simba/gl/rpt/glrptbctc01 → HTTP 200
labels: Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Tài khoản | In đến bậc
  | Lên cho tk sổ cái | Mã ngoại tệ | VND | Ngoại tệ
default: pTk=331, pBac_tk=9, pTk_sc=0
submit kỳ 2026-12-01..2026-12-31 → "2 dòng dữ liệu"
```

### Đối chiếu §2.8.2

Đủ: component, route 200, submit đúng kỳ, timer, **label cột tiếng Việt**, sticky
header, cột `#`, format `vi-VN`, radio VND/NT, xuất Excel, empty state, `errorMessage`.
Chấp nhận thiếu: click dòng → chi tiết (SP 1 resultset).
