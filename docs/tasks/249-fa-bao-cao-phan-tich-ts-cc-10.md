# Task 249: FARptBCPT10

- **API docs:** [api/249.md](../api/249.md) — READ-ONLY phân tích TSCĐ 10 (2026-12-28)

## Nhom: FA (Fixed Assets - Tai san co dinh)

## Muc tieu
Chuyen doi chuc nang bao cao phan tich tai san va cong cu 10 tu .NET sang PHP Laravel.

## Chi tiet
- **DLL:** FARptBCPT10.dll
- **Chuc nang:** Bao cao phan tich tai san & cong cu 10
- **Loai:** Bao cao (Report)
- **Assembly Title:** FARptBCPT10
- **Version:** 1.0.0.0
- **Namespace:** `AsiaErp.UserInterface`
- **Company:** Asia Software Development JSC
- **Ma_ct:** FA (Report)

## Tai lieu tham khao
`/root/.openclaw/workspace/projects/SimbaSql/docs/decompiled/asia/FARptBCPT10.dll/README.md`

---

## Form classes

### frmFARptBCPT10 (Form bao cao)
- **Ke thua:** frmReport
- **Chuc nang:** Xem/in bao cao phan tich TS & CCDC

### Filter Controls

| Control | Type | Lookup | Mo ta |
|---------|------|--------|-------|
| cboTheo_nhom | ComboBox | - | Nhom theo (BP/PHI/SPCT) |
| txtMa_BPSD | AsTextBox | MA_BPSD | Ma BPSD |
| txtMa_cc | AsTextBox | MA_CC | Ma cong cu |
| txtMa_phi | AsTextBox | MA_phi | Ma phi |
| txtMa_spct | AsTextBox | MA_SPCT | Ma SPCT |
| txtTK_PB | AsTextBox | TK | TK phan bo |
| txtTK_CP | AsTextBox | TK | TK chi phi |
| txtNgay1 | AsMaskedTextBox | - | Ngay bat dau |
| txtNgay2 | AsMaskedTextBox | - | Ngay ket thuc |
| cboKyBc | ComboBox | - | Ky bao cao |
| cboMau_bc | ComboBox | - | Mau bao cao |
| txtTieu_De | TextBox | - | Tieu de |

---

## Stored Procedures

| SP Name | Mo ta |
|---------|-------|
| SP_FA_RPT_BCPT10_GET | Lay du lieu bao cao phan tich TS/CC 10 |

---

## Business Logic

### Business Rules

1. **Bao cao tich hop TS + CCDC**:
   - Phan tich ca tai san va cong cu
   - Tich hop tai khoan (TK_PB, TK_CP)

2. **Nhom theo**:
   - BP su dung
   - Ma phi
   - Ma SPCT

3. **Tai khoan**:
   - TK phan bo (TK_PB)
   - TK chi phi (TK_CP)

---

## Mapping PHP

### 1. Livewire Component

```php
// diepxuan/laravel-catalog/src/Http/Livewire/FA/Baocao/PhanTichTsCc10.php
namespace Diepxuan\Catalog\Http\Livewire\FA\Baocao;

class PhanTichTsCc10 extends Component
{
    const MA_CT = 'FA';

    public int $pTheo_nhom = 0;
    public string $pMa_Bpsd = '';
    public string $pMa_Cc = '';
    public string $pMa_Phi = '';
    public string $pMa_Spct = '';
    public string $pTk_Pb = '';
    public string $pTk_Cp = '';
    public ?Carbon $pNgay1 = null;
    public ?Carbon $pNgay2 = null;
    public string $pKyBc = '';
    public string $pTieu_De = '';

    public function render(): View
    {
        return view('catalog::fa.baocao.phan-tich-ts-cc-10');
    }
}
```

---

## Dependencies

| Loai | Package | File | Ghi chu |
|------|---------|------|---------|
| Component | laravel-catalog | PhanTichTsCc10.php | Filter form |
| SP | laravel-simba | AsFARptBCPT10.php | Data source |
| View | laravel-catalog | phan-tich-ts-cc-10.blade.php | UI |

---

## Progress Checklist

- [ ] Phan tich yeu cau & review task nay
- [ ] Tao Livewire PhanTichTsCc10
- [ ] Tao View filter form
- [ ] Integrate report viewer
- [ ] Them Routes
- [ ] Test report generation
---
## Audit Status
- **Ngày audit:** 2026-05-10
- **Kết quả:** PENDING — spec đầy đủ, chưa implement

## Portal implementation status

- **Status:** DONE (component) — `Fa\Rpt\Farptbcpt10` + route `fa.rpt.farptbcpt10`, verify browser 2026-11-25: **1 dòng / 27 cột**
- **Source:** `docs/project/simba-router-menu-matrix.md`, `SimbaRouteRegistry` / registry tương ứng.
- **Note:** Không code lại route đã có; execute SP/write vẫn chỉ mở khi metadata payload đã audit đủ.


## Portal implementation (2026-11-25)

- **Component:** `Fa\Rpt\Farptbcpt10` (kế thừa `Rpt\AbstractReport`)
- **Route:** `fa.rpt.farptbcpt10`
- **SP:** `asFARptBCPT10` — 9 tham số
- **Hạng B2:** SP không có trong `procedures.md`

### Verify browser thật

| Kiểm chứng | Kết quả |
|---|---|
| Livewire component | `catalog::fa.rpt.farptbcpt10` render thật |
| Dữ liệu | **1 dòng / 27 cột** |
| Page error | **0** |

---

## Rà soát form gốc + nâng cấp UI (2026-12-26)

FA module **chưa có ảnh** → đối chiếu **form gốc** `frmFARptBCPT10.cs`.

### Tham số SP — khớp 9/9

| SP `asFARptBCPT10` (9) | Form gốc `LoadData()` |
|---|---|
| `@pMa_Cty` | CompanyID |
| `@pNgay_dk` / `@pNgay_ck` | `txtNgay1` / `txtNgay2` |
| `@pMa_bpsd` | `txtMa_BPSD` |
| `@pMa_cc` | `txtMa_cc` |
| `@pMa_phi` | `txtMa_phi` |
| `@pMa_spct` | `txtMa_spct` |
| `@pTk_PB` | `txtTK_PB` ("TK phân bổ") |
| `@PTk_CP` | `txtTK_CP` ("TK chi phí") |

→ Component + wrapper đã khớp 9 tham số.

### Giao diện theo form gốc (8 field)

| # | Field | Portal |
|---|---|---|
| 1 | Mẫu báo cáo | ✅ `pMau` = `01` |
| 2 | Tiêu đề | ✅ `pTieu_de` = `BÁO CÁO PHÂN TÍCH TSCĐ VÀ CCDC` |
| 3 | Kỳ báo cáo (dải ngày) | ✅ `pNgay_dk` / `pNgay_ck` + `syncTimer()` |
| 4 | **Mã BPSD** | ✅ `pMa_bpsd` |
| 5 | **Mã công cụ** | ✅ `pMa_cc` |
| 6 | **Mã phí** | ✅ `pMa_phi` |
| 7 | **Mã SPCT** | ✅ `pMa_spct` |
| 8-9 | **TK phân bổ** · **TK chi phí** | ✅ `input-taikhoan` `pTk_PB` / `PTk_CP` |

→ Trước đây 8 label thô (`pMa_spct`, `pMa_bpsd`, `pMa_phi`, `pNgay_dk`,
`pNgay_ck`, `pMa_cc`, `pTk_PB`, `PTk_CP`).

### 🔑 Combo "Theo nhóm" — form gốc **Visible = false**

Form gốc có `cboTheo_nhom` (**3 lựa chọn**: BP sử dụng · Mã phí · Mã SPCT)
nhưng `lblTheo_nhom.Visible = false` và **KHÔNG** gửi trong `LoadData()` →
Portal **giữ ẩn** (đúng form gốc).

### Dữ liệu thật

| Cty | Kỳ | Số dòng |
|---|---|---:|
| **001** | 2026 | **1** (27 cột) |
| 001 | 2020–2026 | 1 |
| 002 | 2026 | 1 |

### Bằng chứng verify browser thật (2026-12-26, cty 001)

```
/simba/fa/rpt/farptbcpt10 → HTTP 200
labels: Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Mã BPSD | Mã công cụ | Mã phí
  | Mã SPCT | TK phân bổ | TK chi phí
default pNgay_dk=2026-12-01, pNgay_ck=2026-12-31 (timer)
submit kỳ 2026 → "1 dòng dữ liệu"
```

### Ghi chú

- Field "Theo nhóm" **không có** trong SP params (chỉ 9 tham số trên) — xác nhận
  form gốc không dùng.
- `PTk_CP` giữ nguyên tên property cũ (hoa) — SP param là `@PTk_CP`.
