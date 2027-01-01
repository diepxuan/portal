# Task 298: GLRptBCTCCDTF03D

- **API docs:** [api/298.md](../api/298.md) — READ-ONLY Chi phí bán quản lý dự án BCTCCDTf03D (2026-12-28)

## Nhom: GL (So cai tong hop)

## Muc tieu
Chuyen doi module bao cao BCTCCDTF03D (Bao cao tai chinh chi tiet F03D) tu .NET sang PHP Laravel.

## Chi tiet
- **DLL:** GLRptBCTCCDTF03D.dll
- **Assembly Title:** GLRptKPDA01
- **Version:** 1.0.0.0
- **Namespace:** `AsiaErp.UserInterface`
- **Company:** Asia Software Development JSC
- **Ma_ct:** GL

## Cau truc du lieu

### Bang tham chieu

| Bang | Mo ta | Relationship |
|------|-------|---------------|
| DMTK | Danh muc tai khoan | Lookup theo tk |

### Parameters

| Parameter | Mo ta |
|-----------|-------|
| CompanyID | Ma cong ty |
| ngay_ct1, ngay_ct2 | Ngay bat dau/ket thuc |
| tk | Tai khoan loc (par1) |

---

## Form classes

### 1. frmGLRptBCTCCDTF03D
- **Ke thua:** frmReport
- **Chuc nang:** Bao cao tai chinh chi tiet F03D - loc theo tai khoan

### Controls

| Control | Type | Mo ta |
|---------|------|-------|
| txtTk | AsTextBox | Tai khoan loc (AutoLookup, LookupCodeName=TK, par1) |
| lblTen_Tk | Label | Hien thi ten tai khoan |
| lblTk | Label | Nhan "Tai khoan" |
| txtNgay1, txtNgay2 | AsMaskedTextBox | Ngay bat dau/ket thuc |
| cboKyBc | ComboBox | Chon ky bao cao |
| cboMau_bc | ComboBox | Chon mau bao cao |
| txtTieu_De | TextBox | Tieu de bao cao |
| txtMa_Nt | AsTextBox | Ma ngoai te (an) |
| optVND, optNt | RadioButton | Tuy chon tien te (an) |
| cmdOk, cmdCancel, cmdExcel, cmdModifyReport | Button | Nut dieu khien |

---

## Stored Procedures

| SP Name | Mo ta |
|---------|-------|
| SP_GL_RPT_CCDTF03D_GET | Lay du lieu bao cao F03D |

### Parameters reference

```sql
EXEC SP_GL_RPT_CCDTF03D_GET
    @pMa_cty VARCHAR(50),
    @pNgay1 DATETIME,
    @pNgay2 DATETIME,
    @pTk VARCHAR(50) = NULL
```

---

## Business Logic

### Validate Rules

| Rule | Field | Message |
|------|-------|---------|
| Optional | tk | Cho phep de trong |

### Business Rules

1. **Loc theo tai khoan**: Chon mot tai khoan cu the de loc bao cao
2. **Gia tri mac dinh**: Doc tu MyMenuInfo.par1
3. **FilterTitle**: "Tai khoan: [ma_tk - ten_tk]"
4. **Chi VND**: An tuy chon ngoai te

---

## Mapping PHP

### 1. Report Service

```php
// diepxuan/laravel-simba/src/Services/GL/BCTCCDTF03DService.php
namespace Diepxuan\Simba\Services\GL;

class BCTCCDTF03DService
{
    public function getReport(array $params): array
    {
        // CompanyID, ngay1, ngay2, tk
    }
}
```

### 2. Livewire Component

```php
// diepxuan/laravel-catalog/src/Http/Livewire/GL/Baocao/Bctccdtf03d.php
namespace Diepxuan\Catalog\Http\Livewire\GL\Baocao;

class Bctccdtf03d extends Component
{
    const MA_CT = 'GL';

    public ?string $tk = null;
    public ?string $ky_bc = null;
    public ?string $mau_bc = null;
    public ?Carbon $ngay1 = null;
    public ?Carbon $ngay2 = null;
}
```

### 3. Views

```
resources/views/catalog/gl/baocao/
├── bctccdtf03d.blade.php
└── _bctccdtf03d-form.blade.php
```

### 4. Routes

```php
Route::get('/catalog/gl/baocao/bctccdtf03d', [Bctccdtf03d::class, 'render'])
    ->name('catalog.gl.baocao.bctccdtf03d');
```

---

## Dependencies

| Loai | Package | File | Ghi chu |
|------|---------|------|---------|
| Service | laravel-simba | BCTCCDTF03DService.php | Chinh |
| Component | laravel-catalog | Bctccdtf03d.php | Livewire |
| Lookup | laravel-simba | DMTK.php | Tai khoan |

---

## Progress Checklist

- [ ] Phan tich yeu cau & review DLL
- [ ] Tao Report Service
- [ ] Tao Livewire Component
- [ ] Tao Views
- [ ] Them Routes
- [ ] Test report output
- [ ] Test AutoLookup
- [ ] Test export Excel
- [ ] Integration test
---
## Audit Status
- **Ngày audit:** 2026-05-10
- **Kết quả:** PENDING — spec đầy đủ, chưa implement

## Portal implementation status

- **Status:** DONE (component) — `Gl\Rpt\Glrptbctccdtf03d` + route `gl.rpt.glrptbctccdtf03d`, verify browser 2026-11-25: **0 dòng**
- **Route:** `gl.task.298`


## Portal implementation (2026-11-25)

- **Component:** `Gl\Rpt\Glrptbctccdtf03d` (kế thừa `Rpt\AbstractReport`)
- **Route:** `gl.rpt.glrptbctccdtf03d`
- **SP:** `asGLRptBCTCCDTf03D` — 4 tham số
- **Hạng B2:** SP không có trong `procedures.md`

### Verify browser thật

| Kiểm chứng | Kết quả |
|---|---|
| Livewire component | `catalog::gl.rpt.glrptbctccdtf03d` render thật |
| Dữ liệu | **0 dòng** |
| Page error | **0** |

---

## Rà soát ảnh SimbaERP + nâng cấp UI (2026-12-26)

### Ảnh SimbaERP + form gốc đối chiếu

Ảnh `glrptbctccdtf03d-chi-phi-ban-quan-ly-du-an-loc.webp`;
form gốc `frmGLRptBCTCCDTF03D.cs` (`LoadData()` — 4 tham số).

| Field ảnh | Tham số SP |
|---|---|
| Mẫu báo cáo | sysReportInfo |
| Tiêu đề `CHI PHÍ BÁN QUẢN LÝ DỰ ÁN` | `pTieu_de` |
| Kỳ báo cáo | `pNgay1` / `pNgay2` |
| **Tài khoản `241`** | `pTk` (`MyMenuInfo.par1`) |

### Tham số SP — khớp 4/4

`asGLRptBCTCCDTf03D`: `@pMa_cty, @pNgay1, @pNgay2, @pTk` = `LoadData()`
(CompanyID, `txtNgay1`, `txtNgay2`, `txtTk`).

Form gốc `txtTk.Text = MyMenuInfo.par1` — mặc định **`241`** theo ảnh.

### Giao diện theo ảnh (3 field)

| # | Field | Portal |
|---|---|---|
| 1 | Mẫu báo cáo | ✅ `pMau` = `01` |
| 2 | Tiêu đề | ✅ `pTieu_de` = `CHI PHÍ BÁN QUẢN LÝ DỰ ÁN` |
| 3 | Kỳ báo cáo | ✅ `component.timer` + `syncTimer()` |
| 4 | **Tài khoản** | ✅ `input-taikhoan wire:model="pTk"`, mặc định **`241`** |

→ Trước đây 3 label thô (`pNgay1`, `pNgay2`, `pTk`) + chưa timer.

### Dữ liệu thật (cty 001, kỳ 2026-01)

| `pTk` | Số dòng |
|---|---:|
| **`241`** (ảnh) | **1** (9 cột) |
| `2411` | 0 |
| `''` (bỏ trống) | **75** |

cty 002 kỳ 2026-01 `pTk=''` → 45 dòng.

→ Mặc định `241` theo ảnh ra **1 dòng**; bỏ trống ra **75 dòng**.

### Bằng chứng verify browser thật (2026-12-26, cty 001)

```
/simba/gl/rpt/glrptbctccdtf03d → HTTP 200
labels: Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Tài khoản
default pTk=241, kỳ 2026-01-01..2026-01-31
submit → "1 dòng dữ liệu"
```

### Ghi chú

- `pTk` là tiền tố tài khoản (`LIKE @pTk + '%'`) — `241` gom toàn bộ TK 241x.
- Trước đây component để `null` hết → SP trả 75 dòng (chưa lọc TK).
