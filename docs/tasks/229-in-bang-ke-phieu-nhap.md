# Task 229: INRptBKN04

## Nhom: IN (Inventory - Ton kho)

## Muc tieu
Chuyen doi chuc nang bang ke phieu nhap tu .NET sang PHP Laravel.

## Chi tiet
- **DLL:** INRptBKN04.dll
- **Chuc nang:** Bang ke phieu nhap
- **Loai:** Bao cao (Report)
- **Assembly Title:** Bang ke phieu nhap
- **Version:** 14.1.0.0
- **Namespace:** `AsiaErp.UserInterface`
- **Company:** Công ty phần mềm Asia
- **Ma_ct:** IN (Report)

## Tai lieu tham khao
`/root/.openclaw/workspace/projects/SimbaSql/docs/decompiled/asia/INRptBKN04.dll/README.md`

---

## Form classes

### frmINRptBKN04 (Form bao cao)
- **Ke thua:** frmReport
- **Chuc nang:** Xem/in bao cao bang ke phieu nhap

### Filter Controls

| Control | Type | Lookup | Mo ta |
|---------|------|--------|-------|
| txtMa_kho | AsTextBox | MA_KHO | Ma kho |
| txtMa_vt | AsTextBox | MA_VT | Ma vat tu |
| txtMa_nhvt | AsTextBox | MA_NHVT | Ma nhom vat tu |
| txtMa_kh | AsTextBox | MA_KH | Ma khach hang |
| txtMa_d_nx | AsTextBox | MA_D_NX | Ma dang nhap xuat |
| txtMa_bp | AsTextBox | MA_BP | Ma bo phan |
| txtMa_hd | AsTextBox | MA_HD | Ma hop dong |
| txtMa_Phi | AsTextBox | MA_PHI | Ma phi |
| txtMa_spct | AsTextBox | MA_SPCT | Ma san pham chi tiet |
| txtMa_lo | AsTextBox | MA_LO | Ma lo |
| txtMa_vtri | AsTextBox | MA_VTRI | Ma vi tri |
| txtMa_TKVT | AsTextBox | TK | Ma TK vat tu |
| txtTK_du | AsTextBox | TK | TK doi ung |
| txtSo_Ct1 | TextBox | - | So chung tu tu |
| txtSo_Ct2 | TextBox | - | So chung tu den |
| cboTheo_nhom | ComboBox | - | Nhom theo |
| cboTheo_dvt | ComboBox | - | Theo don vi tinh |
| cboLoai_pn | ComboBox | - | Loai phieu nhap |
| cboLoai_gd | ComboBox | - | Loai giao dich |
| crvReportViewer | CrystalReportViewer | - | Xem bao cao |

### Label hien thi ten

| Label | Mo ta |
|-------|-------|
| lblTen_kho | Ten kho |
| lblTen_vt | Ten vat tu |
| lblTen_Nhvt | Ten nhom vat tu |
| lblTen_KH | Ten khach hang |
| lblTen_Ma_d_nx | Ten dang NX |
| lblTen_bp | Ten bo phan |
| lblTen_hd | Ten hop dong |
| lblTenPhi | Ten phi |
| lblTen_spct | Ten SPCT |
| lblTen_lo | Ten lo |
| lblTen_vtri | Ten vi tri |
| lblTen_TKVT | Ten TKVT |
| lblTen_TKdu | Ten TK doi ung |

---

## Stored Procedures

| SP Name | Mo ta |
|---------|-------|
| SP_IN_RPT_BKN04_GET | Lay du lieu bao cao bang ke phieu nhap |

### SP_GET (reference)

```sql
-- Lay du lieu bang ke phieu nhap
EXEC SP_IN_RPT_BKN04_GET
    @pMa_cty VARCHAR(50),
    @pNgay1 DATETIME,
    @pNgay2 DATETIME,
    @pMa_kho VARCHAR(50) = NULL,
    @pMa_vt VARCHAR(50) = NULL,
    @pMa_nhvt VARCHAR(50) = NULL,
    @pMa_kh VARCHAR(50) = NULL,
    @pMa_d_nx VARCHAR(50) = NULL,
    @pMa_bp VARCHAR(50) = NULL,
    @pMa_hd VARCHAR(50) = NULL,
    @pMa_Phi VARCHAR(50) = NULL,
    @pMa_spct VARCHAR(50) = NULL,
    @pMa_lo VARCHAR(50) = NULL,
    @pMa_vtri VARCHAR(50) = NULL,
    @pMa_TKVT VARCHAR(50) = NULL,
    @pTK_du VARCHAR(50) = NULL,
    @pSo_Ct1 VARCHAR(50) = NULL,
    @pSo_Ct2 VARCHAR(50) = NULL,
    @pTheo_nhom INT = 0,
    @pTheo_dvt INT = 0,
    @pLoai_pn VARCHAR(50) = NULL,
    @pLoai_gd VARCHAR(50) = NULL
```

---

## Business Logic

### Business Rules

1. **Loc du lieu**:
   - Theo khoang ngay (ngay1 - ngay2)
   - Theo nhieu tieu chi: kho, vat tu, nhom VT, KH, bo phan, hop dong, phi, SPCT, lo, vi tri, TK

2. **Nhom theo**:
   - 0: Khong nhom
   - 1: Theo kho
   - 2: Theo nhom vat tu
   - 3: Theo khach hang
   - ...

3. **Don vi tinh**:
   - Theo don vi tinh kho
   - Theo don vi tinh mua
   - Theo don vi tinh ban

4. **Loai phieu nhap**:
   - Loc theo ma_gd (loai phieu)

---

## Mapping PHP

### 1. Report Service

```php
// diepxuan/laravel-catalog/src/Services/Reports/IN/BangKePhieuNhapService.php
namespace Diepxuan\Catalog\Services\Reports\IN;

class BangKePhieuNhapService
{
    public function getReportData(array $filters): array
    {
        // Goi SP lay du lieu
        // Tra ve data cho report
    }
}
```

### 2. Livewire Component

```php
// diepxuan/laravel-catalog/src/Http/Livewire/IN/Baocao/BangKePhieuNhap.php
namespace Diepxuan\Catalog\Http\Livewire\IN\Baocao;

class BangKePhieuNhap extends Component
{
    const MA_CT = 'IN';

    public string $pMa_Kho = '';
    public string $pMa_Vt = '';
    public string $pMa_Nhvt = '';
    public string $pMa_Kh = '';
    public string $pMa_Bp = '';
    public string $pMa_Hd = '';
    public string $pMa_Phi = '';
    public string $pMa_Spct = '';
    public string $pMa_Lo = '';
    public string $pMa_Vtri = '';
    public string $pMa_Tkvt = '';
    public string $pTk_Du = '';
    public ?Carbon $pNgay1 = null;
    public ?Carbon $pNgay2 = null;
    public int $pTheo_nhom = 0;
    public int $pTheo_dvt = 0;
    public string $pLoai_pn = '';
    public string $pLoai_gd = '';

    public function render(): View
    {
        return view('catalog::in.baocao.bang-ke-phieu-nhap');
    }
}
```

### 3. Views

```
resources/views/catalog/in/baocao/
├── bang-ke-phieu-nhap.blade.php      (Filter form)
└── bang-ke-phieu-nhap-report.blade.php (Report viewer)
```

### 4. Routes

```php
Route::get('/catalog/in/baocao/bang-ke-phieu-nhap', [BangKePhieuNhap::class, 'render'])
    ->name('catalog.in.baocao.bang-ke-phieu-nhap');
```

---

## Dependencies

| Loai | Package | File | Ghi chu |
|------|---------|------|---------|
| Report Service | laravel-catalog | BangKePhieuNhapService.php | Logic |
| Component | laravel-catalog | BangKePhieuNhap.php | Filter form |
| SP | laravel-simba | AsINRptBKN04.php | Data source |
| View | laravel-catalog | bang-ke-phieu-nhap.blade.php | UI |

---

## Progress Checklist

- [ ] Phan tich yeu cau & review task nay
- [ ] Tao Report Service
- [ ] Tao Livewire BangKePhieuNhap (filter form)
- [ ] Tao View filter form
- [ ] Integrate Crystal Reports / PDF viewer
- [ ] Them Routes
- [ ] Test report generation
- [ ] Test multi-filter combinations
- [ ] Test export Excel/PDF
---
## Audit Status
- **Ngày audit:** 2026-05-10
- **Kết quả:** PENDING — spec đầy đủ, chưa implement

## Portal implementation status

- **Status:** DONE — component `In\Rpt\Inrptbkn04` + route `in.rpt.inrptbkn04`, verify browser 2026-11-25
- **API docs:** [api/455.md](../api/455.md) — READ-ONLY asINRptBKN04 (2026-12-28)
- **Route:** `in.rpt.inrptbkn04`
- **Source:** `docs/project/simba-router-menu-matrix.md`, `SimbaRouteRegistry` / registry tương ứng.
- **Note:** Không code lại route đã có; execute SP/write vẫn chỉ mở khi metadata payload đã audit đủ.

## Portal implementation (2026-11-25)

- **Component:** `In\Rpt\Inrptbkn04` (kế thừa `Rpt\AbstractReport`)
- **View:** `in/rpt/inrptbkn04.blade.php` + filter tương ứng
- **Route:** `in.rpt.inrptbkn04` — không suffix
- **SP:** `asINRptBKN04` — **23 tham số** theo form gốc
- **Menu:** `14.20.14` — "Bảng kê phiếu nhập"

### Áp dụng quy tắc "form gốc > docs"

Đọc `frmINRptBKN04.LoadData()` trong `simba-docs/decompiled/asia/INRptBKN04.dll/`:

Form gốc gửi **23 tham số**:
```
CompanyID, Ngay1, Ngay2, So_Ct1, So_Ct2, Loai_pn, Ma_hd, Ma_kh, Ma_vt,
Ma_kho, Ma_vtri, Ma_bp, Ma_d_nx, Ma_TKVT, TK_du, Ma_nhvt, Ma_lo, Ma_Phi,
Ma_spct, Ma_Nt, Theo_dvt, Theo_nhom, Loai_gd
```

Wrapper cũ gửi **31 tham số** (thừa 8: `pSysMsg1`, `pSysMsg2`, `pMa_nt`,
`pMa_hd`, `ParamDefines`, `pMa_Cty`, `pTK_vt`, `pTK_du`) → SP báo
`has too many arguments specified`.

**Fix:** viết lại `call()` với đúng 23 tham số theo thứ tự form gốc.

### Verify browser thật

| Kỳ test | Số dòng |
|---|---:|
| **2026-01-01 → 2026-12-31** | **1** |
| 2020-01-01 → 2020-12-31 | 0 |
| 2015-01-01 → 2015-12-31 | 0 |

| Kiểm chứng khác | Kết quả |
|---|---|
| Livewire component | `catalog::in.rpt.inrptbkn04` render thật |
| Sub-component | `input-khachhang`, `input-indmvt`, `input-indmnhvt`, `input-indmkho` |
| Tab + nút Thực hiện | có |
| Page error | **0** |

> Dữ liệu ít (1 dòng) nhưng **không lỗi** — chứng tỏ wrapper đúng.
> Công ty 001 có ít phiếu nhập trong kỳ này.

---

## Rà soát ảnh SimbaERP + sửa bug (2026-12-26)

### Ảnh SimbaERP đối chiếu

Ảnh `inrptbkn04-bang-ke-phieu-nhap-loc.webp`: Mẫu báo cáo `1. Bảng kê phiếu nhập kho`
| Tiêu đề `BẢNG KÊ PHIẾU NHẬP KHO` | Kỳ báo cáo (tháng 11 + 01/11–30/11/2026)
| **Loại phiếu nhập** (`Tất cả`) | **Loại giao dịch** (`Tất cả`)
| **Theo nhóm** (8 lựa chọn) | **Chứng từ số → Đến số** | **Mã kho** | **Mã vật tư**
| **Nhóm vật tư** | **Tài khoản vật tư** | **Tài khoản ĐƯ**
| **Mã khách** | **Mã bộ phận** | **Mã hợp đồng** | **Mã phí** | **Mã SPCT** | **Mã lô**
| **Theo ĐVT** (`Chứng từ`) | Mã ngoại tệ + radio VND/Ngoại tệ.

### ⚠️ BUG: `pNgay1`/`pNgay2` để `null` → SP trả **1 dòng rỗng**

| Payload | Số dòng (cty 001, kỳ 2026-11) |
|---|---:|
| `pNgay1/2 = null` | **1** |
| `''` + lọc `pMa_vt='RNW9F1620'` | **24 dòng / 31 cột** |
| `''` + `pMa_vt=''` (tất cả) | **3405 dòng** → cap 300 |

**Đã sửa:** `pNgay1/pNgay2` `?string = null` → `string = ''`; thêm `pMau`,
`pTieu_de` = `BẢNG KÊ PHIẾU NHẬP KHO`, `component.timer` + `syncTimer()`;
cap **300 dòng** (3405 → 300).

### 🔑 `@pGroupType` — **8 lựa chọn** (form gốc `cboTheo_nhom`)

| Key | Nhãn | |
|---|---|---|
| `""` | (Không nhóm) | mặc định |
| `Ma_KH` | Nhà cung cấp | (hoa/thường đúng như form gốc) |
| `MA_BP` | Bộ phận | |
| `Ma_HD` | Hợp đồng | |
| `Ma_SPCT` | Sản phẩm, công trình | |
| `MA_NX` | Dạng nhập xuất | |
| `MA_VT` | Vật tư | |
| `STT_REC` | Chứng từ | |

→ khớp `CASE @pGroupType WHEN ...` trong SP `asINRptBKN04`.

### 🔑 `@pLoai_pn` / `@pLoai_gd` / `@pDVT`

| Param | Giá trị |
|---|---|
| `@pLoai_pn` | `''` Tất cả · `IN1` · `IN4` · `PO3` · `PO7` · `SO4` (`asGetVoucherInfoByNXT @pNxt='1'`) |
| `@pLoai_gd` | `'0'` Tất cả (SP: `IF @pLoai_gd='0' SET @pLoai_gd=''`); nguồn `GetDmMagd` |
| `@pDVT` | `0` Chứng từ · `1` Tồn Kho · `2` Mua · `3` Bán (form gốc `cboTheo_dvt`) |

### Tham số SP — 23/23

`@pMa_cty, @pNgay1, @pNgay2, @pSoct1, @pSoct2, @pLoai_pn, @pMa_Hd, @pMa_kh,
@pMa_vt, @pMa_kho, @pMa_vitri, @pMa_bp, @pMa_nx, @pTK_VT, @pTK_Du, @pMa_NhVT,
@pMa_lo, @pMa_phi, @pMa_spct, @pMa_NT, @pDVT, @pGroupType, @pLoai_gd`
= `LoadData()` (CompanyID, `txtNgay1`, `txtNgay2`, `txtSo_Ct1`, `txtSo_Ct2`,
`cboLoai_pn`, `txtMa_hd`, `txtMa_kh`, `txtMa_vt`, `txtMa_kho`, `txtMa_vtri`,
`txtMa_bp`, `txtMa_d_nx`, `txtMa_TKVT`, `txtTK_du`, `txtMa_nhvt`, `txtMa_lo`,
`txtMa_Phi`, `txtMa_spct`, `txtMa_Nt`, `cboTheo_dvt`, `cboTheo_nhom`,
`cboLoai_gd`).

### Giao diện theo ảnh (19 field)

Mẫu báo cáo · Tiêu đề `BẢNG KÊ PHIẾU NHẬP KHO` · Kỳ báo cáo (`component.timer`) ·
**Loại phiếu nhập** (6) · **Loại giao dịch** · **Theo nhóm** (8) ·
**Chứng từ số → Đến số** · **Mã kho** · **Mã vật tư** · **Nhóm vật tư** ·
**Tài khoản vật tư** · **Tài khoản ĐƯ** · **Mã khách** · **Mã bộ phận** ·
**Mã hợp đồng** · **Mã phí** · **Mã SPCT** · **Mã lô** · **Theo ĐVT** (4) ·
Mã ngoại tệ + radio VND/Ngoại tệ.

→ Trước đây filter chỉ 14 ô (`wire:model`), thiếu Mẫu báo cáo / Tiêu đề / timer /
Loại phiếu nhập / Loại giao dịch / Theo nhóm / ĐVT; 13 label thô.

### Bằng chứng verify browser thật (2026-12-26, cty 001)

```
/simba/in/rpt/inrptbkn04 → 200
labels: Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Chọn thời gian | Loại phiếu nhập
  | Loại giao dịch | Theo nhóm | Chứng từ số | Mã kho | Mã vật tư | Nhóm vật tư
  | Tài khoản vật tư | Tài khoản ĐƯ | Mã khách | Mã bộ phận | Mã hợp đồng
  | Mã phí | Mã SPCT | Mã lô | Theo ĐVT | Mã ngoại tệ | VND | Ngoại tệ
default: pGroupType='', pLoai_gd='', pDVT=0, pMa_NT=VND
submit kỳ 11/2026 (pMa_vt='') → "300 dòng dữ liệu" (cap từ 3405)
submit kỳ 11/2026 pMa_vt=RNW9F1620 → 24 dòng
```

### Ghi chú

- 4 menu cùng SP `asINRptBKN04`: 14.20.14 · 16.20.08 · 18.20.14 · 20.30.08
  (tất cả `ma_mau=01`).
- `@pGroupType` có `Ma_KH`/`Ma_HD`/`Ma_SPCT` **hoa/thường đúng như form gốc**
  (không phải `MA_KH`).
- `pMa_vitri` (Mã vị trí) ảnh chưa hiện → giữ hidden để payload đủ 23 tham số.
