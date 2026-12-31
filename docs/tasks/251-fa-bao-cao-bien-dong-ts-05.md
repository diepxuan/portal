# Task 251: FARptBCTS05

- **API docs:** [api/251.md](../api/251.md) — READ-ONLY tình hình TSCĐ 05 (2026-12-28)

## Nhom: FA (Fixed Assets - Tai san co dinh)

## Muc tieu
Chuyen doi chuc nang bao cao bien dong tai san 05 tu .NET sang PHP Laravel.

## Chi tiet
- **DLL:** FARptBCTS05.dll
- **Chuc nang:** Bao cao bien dong tai san 05
- **Loai:** Bao cao (Report)
- **Assembly Title:** FARptBCTS05
- **Version:** 1.0.0.0
- **Namespace:** `AsiaErp.UserInterface`
- **Company:** Asia Software Development JSC
- **Ma_ct:** FA (Report)

## Tai lieu tham khao
`/root/.openclaw/workspace/projects/SimbaSql/docs/decompiled/asia/FARptBCTS05.dll/README.md`

---

## Form classes

### frmFARptBCTS05 (Form bao cao)
- **Ke thua:** frmReport
- **Chuc nang:** Xem/in bao cao bien dong tai san

### Filter Controls

| Control | Type | Lookup | Mo ta |
|---------|------|--------|-------|
| txtMa_BPSD | AsTextBox | MA_BPSD | Ma bo phan su dung |
| txtMa_Phi | AsTextBox | MA_PHI | Ma phi |
| txtMa_SPCT | AsTextBox | MA_SPCT | Ma SPCT |
| cboKyBc | ComboBox | - | Ky bao cao |
| txtNgay1, txtNgay2 | DateTimePicker | - | Tu ngay - den ngay |
| cboMau_bc | ComboBox | - | Mau bao cao |
| txtTieu_De | TextBox | - | Tieu de |

---

## Stored Procedures

| SP Name | Mo ta |
|---------|-------|
| SP_FA_RPT_BCTS05_GET | Lay du lieu bao cao bien dong tai san 05 |

---

## Business Logic

### Business Rules

1. **3 tieu chi loc**:
   - BPSD (bo phan su dung)
   - Ma phi
   - Ma SPCT

2. **Khoang ngay**:
   - Tu ngay - den ngay

3. **Filter title**:
   - Hien thi ca ma va ten (format: "Ma: [code - name]")

---

## Mapping PHP

### 1. Livewire Component

```php
// diepxuan/laravel-catalog/src/Http/Livewire/FA/Baocao/BienDongTaisan05.php
namespace Diepxuan\Catalog\Http\Livewire\FA\Baocao;

class BienDongTaisan05 extends Component
{
    const MA_CT = 'FA';

    public string $pMa_Bpsd = '';
    public string $pMa_Phi = '';
    public string $pMa_Spct = '';
    public ?Carbon $pNgay1 = null;
    public ?Carbon $pNgay2 = null;
    public string $pKyBc = '';
    public string $pTieu_De = '';

    public function render(): View
    {
        return view('catalog::fa.baocao.bien-dong-taisan-05');
    }
}
```

---

## Dependencies

| Loai | Package | File | Ghi chu |
|------|---------|------|---------|
| Component | laravel-catalog | BienDongTaisan05.php | Filter form |
| SP | laravel-simba | AsFARptBCTS05.php | Data source |
| View | laravel-catalog | bien-dong-taisan-05.blade.php | UI |

---

## Progress Checklist

- [ ] Phan tich yeu cau & review task nay
- [ ] Tao Livewire BienDongTaisan05
- [ ] Tao View filter form
- [ ] Integrate report viewer
- [ ] Them Routes
- [ ] Test report generation
---
## Audit Status
- **Ngày audit:** 2026-05-10
- **Kết quả:** PENDING — spec đầy đủ, chưa implement

## Portal implementation status

- **Status:** DONE (component) — `Fa\Rpt\Farptbcts05` + route `fa.rpt.farptbcts05`, verify browser 2026-11-25: **1 dòng / 13 cột**
- **Source:** `docs/project/simba-router-menu-matrix.md`, `SimbaRouteRegistry` / registry tương ứng.
- **Note:** Không code lại route đã có; execute SP/write vẫn chỉ mở khi metadata payload đã audit đủ.


## Portal implementation (2026-11-25)

- **Component:** `Fa\Rpt\Farptbcts05` (kế thừa `Rpt\AbstractReport`)
- **Route:** `fa.rpt.farptbcts05`
- **SP:** `asFARptBCTS05` — 6 tham số
- **Hạng B2:** SP không có trong `procedures.md`

### Verify browser thật

| Kiểm chứng | Kết quả |
|---|---|
| Livewire component | `catalog::fa.rpt.farptbcts05` render thật |
| Dữ liệu | **1 dòng / 13 cột** |
| Page error | **0** |

---

## Rà soát form gốc + nâng cấp UI (2026-12-26)

FA module **chưa có ảnh** → đối chiếu **form gốc** `frmFARptBCTS05.cs`
+ `simba-docs/asia/fa/reports/FARptBCTS05.md`.

### Đối chiếu tham số SP (khớp, không thiếu/thừa)

| SP `asFARptBCTS05` (6 tham số) | Form gốc `LoadData()` |
|---|---|
| `@pMa_Cty` | CompanyID |
| `@pNgay_Dk` | `txtNgay1` |
| `@pNgay_Ck` | `txtNgay2` |
| `@pMa_bpsd` | `txtMa_BPSD` (lookup `MA_BPSD`, MaxLength=8) |
| `@pMa_phi` | `txtMa_Phi` (lookup `MA_PHI`) |
| `@pMa_spct` | `txtMa_SPCT` (lookup `MA_SPCT`) |

→ Wrapper `AsFARptBCTS05` + component **đã khớp** 6 tham số, `payload` đủ.

### Giao diện theo form gốc (7 field)

| # | Field | Portal |
|---|---|---|
| 1 | Mẫu báo cáo | ✅ `pMau` = `01` |
| 2 | Tiêu đề | ✅ `pTieu_de` = `TÌNH HÌNH TÀI SẢN CỐ ĐỊNH` |
| 3 | Kỳ báo cáo (từ ngày → đến ngày) | ✅ `pNgay_Dk` / `pNgay_Ck` + `syncTimer()` |
| 4 | **Mã BPSD** | ✅ `pMa_bpsd` (maxlength 8) |
| 5 | **Mã phí** | ✅ `pMa_phi` |
| 6 | **Mã SPCT** | ✅ `pMa_spct` |
| 7 | radio VND/Ngoại tệ | ✅ `pLoaiNt` (form gốc `optVND.Visible = false` — chỉ UI) |

→ Trước đây filter bind 5 label thô (`pMa_spct`, `pMa_bpsd`, `pMa_phi`,
`pNgay_Dk`, `pNgay_Ck`).

### Dữ liệu thật

| Cty | Kỳ | Số dòng |
|---|---|---:|
| **001** | 2026-12 (mặc định) | **1** |
| **001** | 2020-01-01..2026-12-31 | 1 |

### Bằng chứng verify browser thật (2026-12-26, cty 001)

```
/simba/fa/rpt/farptbcts05 → HTTP 200
labels: Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Mã BPSD | Mã phí | Mã SPCT
  | Loại tiền | VND | Ngoại tệ
default pNgay_Dk=2026-01-01 (timer), pNgay_Ck=2026-12-31
submit kỳ 2020-01-01..2026-12-31 → "1 dòng dữ liệu"
```

### Ghi chú

- Form gốc `optVND.Visible = false` (radio ẩn) — Portal vẫn hiện cho nhất quán
  với các báo cáo khác (chỉ UI, không truyền vào SP).
- Wrapper + component đã đúng trước đó; chỉ thiếu nhãn tiếng Việt + timer.
