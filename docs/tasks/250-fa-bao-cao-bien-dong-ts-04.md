# Task 250: FARptBCTS04

- **API docs:** [api/250.md](../api/250.md) — READ-ONLY biến động TSCĐ 04 (2026-12-28)

## Nhom: FA (Fixed Assets - Tai san co dinh)

## Muc tieu
Chuyen doi chuc nang bao cao bien dong tai san 04 tu .NET sang PHP Laravel.

## Chi tiet
- **DLL:** FARptBCTS04.dll
- **Chuc nang:** Bao cao bien dong tai san 04
- **Loai:** Bao cao (Report)
- **Assembly Title:** FARptBCTS04
- **Version:** 1.0.0.0
- **Namespace:** `AsiaErp.UserInterface`
- **Company:** Asia Software Development JSC
- **Ma_ct:** FA (Report)

## Tai lieu tham khao
`/root/.openclaw/workspace/projects/SimbaSql/docs/decompiled/asia/FARptBCTS04.dll/README.md`

---

## Form classes

### frmFARptBCTS04 (Form bao cao)
- **Ke thua:** frmReport
- **Chuc nang:** Xem/in bao cao bien dong tai san

### Filter Controls

| Control | Type | Lookup | Mo ta |
|---------|------|--------|-------|
| txtMa_ts | AsTextBox | MA_TS | Ma tai san |
| txtMa_Nhts1 | AsTextBox | MA_NHTS (loai_nh=1) | Ma nhom TS1 |
| txtMa_Nhts2 | AsTextBox | MA_NHTS (loai_nh=2) | Ma nhom TS2 |
| txtMa_Nhts3 | AsTextBox | MA_NHTS (loai_nh=3) | Ma nhom TS3 |
| txtMa_BPSD | AsTextBox | MA_BPSD | Ma BPSD |
| txtMa_Phi | AsTextBox | MA_PHI | Ma phi |
| txtMa_SPCT | AsTextBox | MA_SPCT | Ma SPCT |
| cboNhom_cap1 | AsComboBox | - | Nhom cap 1 |
| cboNhom_cap2 | AsComboBox | - | Nhom cap 2 |
| cboNhom_cap3 | AsComboBox | - | Nhom cap 3 |
| cboKyBc | ComboBox | - | Ky bao cao |
| cboMau_bc | ComboBox | - | Mau bao cao |
| txtTieu_De | TextBox | - | Tieu de |

### Nhom cap items

| Value | Text |
|-------|-------|
| Ma_bpsd | Bo phan su dung |
| ma_phi | Phi |
| ma_spct | San pham CT |
| ma_nhts1 | Nhom tai san 1 |
| ma_nhts2 | Nhom tai san 2 |
| ma_nhts3 | Nhom tai san 3 |

---

## Stored Procedures

| SP Name | Mo ta |
|---------|-------|
| SP_FA_RPT_BCTS04_GET | Lay du lieu bao cao bien dong tai san 04 |

---

## Business Logic

### Business Rules

1. **Nhom 3 cap**:
   - cboNhom_cap1 (required)
   - cboNhom_cap2 (dependent, exclude cap1)
   - cboNhom_cap3 (dependent, exclude cap1+2)

2. **Loc theo 3 cap nhom TS**:
   - MA_NHTS1/2/3

3. **Khoang ngay**:
   - Tu ngay - den ngay

---

## Mapping PHP

### 1. Livewire Component

```php
// diepxuan/laravel-catalog/src/Http/Livewire/FA/Baocao/BienDongTaisan04.php
namespace Diepxuan\Catalog\Http\Livewire\FA\Baocao;

class BienDongTaisan04 extends Component
{
    const MA_CT = 'FA';

    public string $pMa_Ts = '';
    public string $pMa_Nhts1 = '';
    public string $pMa_Nhts2 = '';
    public string $pMa_Nhts3 = '';
    public string $pMa_Bpsd = '';
    public string $pMa_Phi = '';
    public string $pMa_Spct = '';
    public string $pNhom_cap1 = '';
    public string $pNhom_cap2 = '';
    public string $pNhom_cap3 = '';
    public ?Carbon $pNgay1 = null;
    public ?Carbon $pNgay2 = null;
    public string $pKyBc = '';
    public string $pTieu_De = '';

    public function updatedPNhomCap1(string $value): void
    {
        // Filter cap2 options
    }

    public function render(): View
    {
        return view('catalog::fa.baocao.bien-dong-taisan-04');
    }
}
```

---

## Dependencies

| Loai | Package | File | Ghi chu |
|------|---------|------|---------|
| Component | laravel-catalog | BienDongTaisan04.php | Filter form |
| SP | laravel-simba | AsFARptBCTS04.php | Data source |
| View | laravel-catalog | bien-dong-taisan-04.blade.php | UI |

---

## Progress Checklist

- [ ] Phan tich yeu cau & review task nay
- [ ] Tao Livewire BienDongTaisan04
- [ ] Tao View filter form
- [ ] Integrate report viewer
- [ ] Them Routes
- [ ] Test report generation
- [ ] Test cascade dropdown
---
## Audit Status
- **Ngày audit:** 2026-05-10
- **Kết quả:** PENDING — spec đầy đủ, chưa implement

## Portal implementation status

- **Status:** DONE (component) — `Fa\Rpt\Farptbcts04` + route `fa.rpt.farptbcts04`, verify browser 2026-11-25: **0 dòng**
- **Source:** `docs/project/simba-router-menu-matrix.md`, `SimbaRouteRegistry` / registry tương ứng.
- **Note:** Không code lại route đã có; execute SP/write vẫn chỉ mở khi metadata payload đã audit đủ.


## Portal implementation (2026-11-25)

- **Component:** `Fa\Rpt\Farptbcts04` (kế thừa `Rpt\AbstractReport`)
- **Route:** `fa.rpt.farptbcts04`
- **SP:** `asFARptBCTS04` — 13 tham số
- **Hạng B2:** SP không có trong `procedures.md`

### Verify browser thật

| Kiểm chứng | Kết quả |
|---|---|
| Livewire component | `catalog::fa.rpt.farptbcts04` render thật |
| Dữ liệu | **0 dòng** |
| Page error | **0** |

---

## Rà soát form gốc + sửa bug (2026-12-26)

FA module **chưa có ảnh** trong `simba-docs/images/` → đối chiếu **form gốc**
`simba-docs/decompiled/asia/FARptBCTS04.dll/.../frmFARptBCTS04.cs`.

### 🔑 BUG ĐÃ SỬA: filter bind **3 property KHÔNG tồn tại** (`pGroup1/2/3`)

Component cũ chỉ có **12 property** — thiếu `pGroup1`, `pGroup2`, `pGroup3`,
trong khi filter có 3 ô `wire:model="pGroup1/2/3"` → **3 ô nhập vô dụng** (bug
im lặng).

Form gốc `LoadData()` gửi **13 tham số**:
`CompanyID, txtNgay1, txtNgay2, txtMa_ts, txtMa_Nhts1/2/3, txtMa_BPSD,
txtMa_Phi, txtMa_SPCT, cap1, cap2, cap3`.

`cap1/2/3` lấy từ 3 combo `cboNhom_cap1/2/3` — **7 lựa chọn**:

| Key | Nhãn |
|---|---|
| `""` | (Không nhóm) |
| `Ma_bpsd` | Bộ phận sử dụng |
| `ma_phi` | Phí |
| `ma_spct` | Sản phẩm công trình |
| `ma_nhts1` | Nhóm tài sản 1 |
| `ma_nhts2` | Nhóm tài sản 2 |
| `ma_nhts3` | Nhóm tài sản 3 |

SP `asFARptBCTS04` nhận `@pGroup1/2/3 NVARCHAR(50)` và
`CASE @pGroup1 WHEN 'Ma_bpsd' THEN Ma_bpsd WHEN 'ma_phi' THEN ma_phi ...`.

→ **Đã sửa:** thêm 3 property; filter thành 3 combo 7 lựa chọn.

### Giao diện theo form gốc (13 field)

| # | Field | Portal |
|---|---|---|
| 1 | Mẫu báo cáo | ✅ `pMau` = `01` |
| 2 | Tiêu đề | ✅ `pTieu_de` = `BIẾN ĐỘNG TÀI SẢN CỐ ĐỊNH` |
| 3 | Kỳ báo cáo (từ ngày → đến ngày) | ✅ `pNgay_dk` / `pNgay_ck` |
| 4-6 | **Nhóm cấp 1/2/3** | ✅ select `pGroup1/2/3` (7 lựa chọn) |
| 7 | Mã TS | ✅ `pMa_ts` |
| 8-10 | Mã nhóm TS1/2/3 | ✅ `pMa_Nhts1/2/3` |
| 11 | Mã BPSD | ✅ `pMa_bpsd` |
| 12 | Mã phí | ✅ `pMa_phi` |
| 13 | Mã SPCT | ✅ `pMa_spct` |
| — | radio VND/Ngoại tệ | ✅ `pLoaiNt` (chỉ UI) |

### Dữ liệu thật

| Cty | Kỳ | Số dòng |
|---|---|---:|
| **001** | 2026 (mặc định) | **0** (không có TSCĐ — doc cũ) |
| **002** | 2020-01-01..2026-12-31 | **2** |

Test 4 tổ hợp `pGroup1/2/3` (trống / `Ma_bpsd` / `ma_nhts1-3` / `null`) ở cty 001
đều 0 dòng — đúng vì cty 001 không có TSCĐ.

### Bằng chứng verify browser thật (2026-12-26, cty 001)

```
/simba/fa/rpt/farptbcts04 → HTTP 200
labels: Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Nhóm cấp 1 | Nhóm cấp 2 | Nhóm cấp 3
  | Mã TS | Mã nhóm TS1 | Mã nhóm TS2 | Mã nhóm TS3 | Mã BPSD | Mã phí | Mã SPCT
  | Loại tiền | VND | Ngoại tệ
default: pGroup1/2/3 = '' (3 combo 7 lựa chọn), pNgay_dk/ck từ timer
submit → 0 dòng, "Chưa có dữ liệu", errorMessage=null
```

### Ghi chú

- Form gốc `txtMa_Nt` bị `Enabled = false`; radio `optVND`/`optNt` chỉ UI —
  không truyền vào SP.
- Bug **binding không tồn tại** thứ 19? — xem task 490 (audit trước không bắt
  được vì filter này có `pGroup1/2/3` **cho phép** nhưng component thiếu → là
  loại lỗi "thiếu property").
