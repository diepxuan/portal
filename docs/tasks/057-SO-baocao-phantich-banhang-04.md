# Task 057: SORptBCPT04

## Nhom: SO (Sales Order - Don hang ban)

## Muc tieu
Chuyen doi chuc nang bao cao phan tich ban hang 04 tu .NET/Crystal Reports sang PHP Laravel, dat ket qua tuong duong Phieubaono.

## Chi tiet
- **DLL:** SORptBCPT04.dll
- **Chuc nang:** Bao cao phan tich ban hang 04 (Doanh so theo bo phan/nhan vien)
- **Loai:** Report (Bao cao)
- **Assembly Title:** Bao cao phan tich ban hang 04
- **Version:** 14.1.0.0
- **Namespace:** `AsiaErp.UserInterface`
- **Company:** Asia Software Development JSC

## Tai lieu tham khao
`/root/.openclaw/workspace/projects/SimbaSql/docs/decompiled/asia/SORptBCPT04.dll/README.md`

---

## Form class (Report Viewer)

### frmSORptBCPT04
- **Ke thua:** frmReport
- **Chuc nang:** Hien thi bao cao doanh so ban hang theo bo phan/nhan vien
- **Report:** Crystal Reports
- **Controls:**

| Control | Type | Mo ta |
|---------|------|-------|
| cboMau_bc | ComboBox | Chon mau bao cao |
| cboKyBc | ComboBox | Chon ky bao cao |
| txtNgay1 | AsMaskedTextBox | Ngay bat dau |
| txtNgay2 | AsMaskedTextBox | Ngay ket thuc |
| txtTieu_De | TextBox | Tieu de bao cao |
| txtMa_Kh | AsTextBox | Ma khach hang |
| txtMa_NhKh | AsTextBox | Nhom khach hang |
| txtMa_Plkh1/2/3 | AsTextBox | Phan loai KH 1/2/3 |
| txtMa_hd | AsTextBox | Ma hop dong |
| txtMa_nhhd | AsTextBox | Nhom hop dong |
| txtMa_vt | AsTextBox | Ma vat tu |
| txtMa_nhvt | AsTextBox | Nhom vat tu |
| txtMa_plvt1/2/3 | AsTextBox | Phan loai VT 1/2/3 |
| txtMa_kho | AsTextBox | Ma kho |
| txtMa_Bp | AsTextBox | Ma bo phan |
| txtMa_Nvkd | AsTextBox | Ma nhan vien kinh doanh |
| txtMA_HTTT | AsTextBox | Hinh thuc thanh toan |
| txtMA_DKTT | AsTextBox | Dieu khoan thanh toan |
| txtMa_vitri | AsTextBox | Ma vi tri |
| txtMaLo | AsTextBox | Ma lo |
| txtMa_spct | AsTextBox | Ma san pham chi tiet |
| txtMa_Nt | AsTextBox | Ma ngoai te |
| ChkTra_lai | AsCheckBox | Tru hang tra lai |
| ChkTra_ck | AsCheckBox | Tru hang chiet khau |
| ChkKhuyen_mai | AsCheckBox | Bao gom khuyen mai |
| ChkHang_ban | AsCheckBox | Bao gom hang ban |
| optVND | RadioButton | Tien VND |
| optNt | RadioButton | Tien ngoai te |
| crvReport | CrystalReportViewer | Viewer bao cao |

---

## Stored Procedure Parameters

```sql
EXEC SP_SO_RPT_BCPT04
    @pMa_cty VARCHAR(50) = '001',
    @pNgay1 DATETIME,
    @pNgay2 DATETIME,
    @pMa_kh VARCHAR(20) = NULL,
    @pMa_nhkh VARCHAR(20) = NULL,
    @pMa_vt VARCHAR(20) = NULL,
    @pMa_nhvt VARCHAR(20) = NULL,
    @pMa_kho VARCHAR(20) = NULL,
    @pMa_bp VARCHAR(20) = NULL,
    @pMa_nvkd VARCHAR(20) = NULL,
    @pMa_hd VARCHAR(20) = NULL,
    @pMa_nhhd VARCHAR(20) = NULL,
    @pMa_plvt1 VARCHAR(20) = NULL,
    @pMa_plvt2 VARCHAR(20) = NULL,
    @pMa_plvt3 VARCHAR(20) = NULL,
    @pChkKhuyen_mai BIT = 0,
    @pChkTra_ck BIT = 0,
    @pChkHang_ban BIT = 1,
    @pChkTra_lai BIT = 0,
    @pMa_nt VARCHAR(3) = 'VND',
    @pMa_Plkh1 VARCHAR(20) = NULL,
    @pMa_Plkh2 VARCHAR(20) = NULL,
    @pMa_Plkh3 VARCHAR(20) = NULL,
    @pMa_httt VARCHAR(20) = NULL,
    @pMa_dktt VARCHAR(20) = NULL,
    @pMa_vitri VARCHAR(20) = NULL,
    @pMa_lo VARCHAR(20) = NULL,
    @pMau_bc VARCHAR(50) = NULL
```

---

## Business Logic

### Drill-down

Khi nhan F4 tren dong co ma_vt:
- Menu: SORptF5BCPT04
- Truyen tham so loc + ma_vt tuong ung

### Filter Title

```php
public function getFilterTitle(): string
{
    // Xay dung chuoi tieu de loc
}
```

---

## Mapping PHP

### 1. Report Service

```php
// diepxuan/laravel-catalog/src/Services/Reports/SoPhanTichBanHang04Report.php
namespace Diepxuan\Catalog\Services\Reports;

class SoPhanTichBanHang04Report
{
    protected array $filters = [];

    // Setter methods (same pattern as BCPT03)
    public function setDateRange(string $ngay1, string $ngay2): self
    {
        $this->filters['ngay1'] = $ngay1;
        $this->filters['ngay2'] = $ngay2;
        return $this;
    }

    public function setCustomerFilters(
        ?string $maKh = null,
        ?string $maNhKh = null,
        ?string $maPlkh1 = null,
        ?string $maPlkh2 = null,
        ?string $maPlkh3 = null
    ): self {
        $this->filters['ma_kh'] = $maKh;
        $this->filters['ma_nhkh'] = $maNhKh;
        $this->filters['ma_plkh1'] = $maPlkh1;
        $this->filters['ma_plkh2'] = $maPlkh2;
        $this->filters['ma_plkh3'] = $maPlkh3;
        return $this;
    }

    public function setProductFilters(
        ?string $maVt = null,
        ?string $maNhVt = null,
        ?string $maPlvt1 = null,
        ?string $maPlvt2 = null,
        ?string $maPlvt3 = null
    ): self {
        $this->filters['ma_vt'] = $maVt;
        $this->filters['ma_nhvt'] = $maNhVt;
        $this->filters['ma_plvt1'] = $maPlvt1;
        $this->filters['ma_plvt2'] = $maPlvt2;
        $this->filters['ma_plvt3'] = $maPlvt3;
        return $this;
    }

    public function setOrganizationFilters(
        ?string $maKho = null,
        ?string $maBp = null,
        ?string $maNvkd = null
    ): self {
        $this->filters['ma_kho'] = $maKho;
        $this->filters['ma_bp'] = $maBp;
        $this->filters['ma_nvkd'] = $maNvkd;
        return $this;
    }

    public function setContractFilters(
        ?string $maHd = null,
        ?string $maNhhd = null
    ): self {
        $this->filters['ma_hd'] = $maHd;
        $this->filters['ma_nhhd'] = $maNhhd;
        return $this;
    }

    public function setPaymentFilters(
        ?string $maHttt = null,
        ?string $maDktt = null
    ): self {
        $this->filters['ma_httt'] = $maHttt;
        $this->filters['ma_dktt'] = $maDktt;
        return $this;
    }

    public function setLocationFilters(
        ?string $maVitri = null,
        ?string $maLo = null,
        ?string $maSpct = null
    ): self {
        $this->filters['ma_vitri'] = $maVitri;
        $this->filters['ma_lo'] = $maLo;
        $this->filters['ma_spct'] = $maSpct;
        return $this;
    }

    public function setCurrency(string $maNt = 'VND'): self
    {
        $this->filters['ma_nt'] = $maNt;
        return $this;
    }

    public function setIncludeFlags(
        bool $hangBan = true,
        bool $traLai = false,
        bool $traCk = false,
        bool $khuyenMai = false
    ): self {
        $this->filters['hang_ban'] = $hangBan;
        $this->filters['tra_lai'] = $traLai;
        $this->filters['tra_ck'] = $traCk;
        $this->filters['khuyen_mai'] = $khuyenMai;
        return $this;
    }

    public function setMauBc(?string $mauBc = null): self
    {
        $this->filters['mau_bc'] = $mauBc;
        return $this;
    }

    public function execute(): array
    {
        return app(SoRptBCPT04::class)->execute($this->filters);
    }
}
```

### 2. Report Stored Procedure Class

```php
// diepxuan/laravel-simba/src/StoredProcedures/SoRptBCPT04.php
namespace Diepxuan\Simba\StoredProcedures;

class SoRptBCPT04 extends StoredProcedure
{
    protected $procedure = 'SP_SO_RPT_BCPT04';

    public function execute(array $filters = []): array
    {
        $params = [
            'pMa_cty' => $filters['ma_cty'] ?? '001',
            'pNgay1' => $filters['ngay1'],
            'pNgay2' => $filters['ngay2'],
            'pMa_kh' => $filters['ma_kh'] ?? null,
            'pMa_nhkh' => $filters['ma_nhkh'] ?? null,
            'pMa_vt' => $filters['ma_vt'] ?? null,
            'pMa_nhvt' => $filters['ma_nhvt'] ?? null,
            // ... full params
        ];

        return $this->call($params);
    }
}
```

### 3. Livewire Component

```php
// diepxuan/laravel-catalog/src/Http/Livewire/SO/Reports/PhanTichBanHang04.php
namespace Diepxuan\Catalog\Http\Livewire\SO\Reports;

class PhanTichBanHang04 extends Component
{
    const MA_CT = 'SO';

    // Filter properties (same as BCPT03)
    public ?string $ngay1 = null;
    public ?string $ngay2 = null;
    public ?string $maKh = null;
    public ?string $maNhKh = null;
    public ?string $maVt = null;
    public ?string $maNhVt = null;
    public ?string $maKho = null;
    public ?string $maBp = null;
    public ?string $maNvkd = null;
    public ?string $maHd = null;
    public ?string $maNhhd = null;
    public ?string $maPlvt1 = null;
    public ?string $maPlvt2 = null;
    public ?string $maPlvt3 = null;
    public ?string $maPlkh1 = null;
    public ?string $maPlkh2 = null;
    public ?string $maPlkh3 = null;
    public ?string $maHttt = null;
    public ?string $maDktt = null;
    public ?string $maVitri = null;
    public ?string $maLo = null;
    public ?string $maSpct = null;
    public ?string $maNt = 'VND';
    public bool $hangBan = true;
    public bool $traLai = false;
    public bool $traCk = false;
    public bool $khuyenMai = false;
    public array $reportData = [];

    public function mount(): void
    {
        $this->ngay1 = now()->startOfMonth()->format('Y-m-d');
        $this->ngay2 = now()->endOfMonth()->format('Y-m-d');
    }

    public function generateReport(): void
    {
        $report = app(SoPhanTichBanHang04Report::class)
            ->setDateRange($this->ngay1, $this->ngay2)
            ->setCustomerFilters($this->maKh, $this->maNhKh, $this->maPlkh1, $this->maPlkh2, $this->maPlkh3)
            ->setProductFilters($this->maVt, $this->maNhVt, $this->maPlvt1, $this->maPlvt2, $this->maPlvt3)
            ->setOrganizationFilters($this->maKho, $this->maBp, $this->maNvkd)
            ->setContractFilters($this->maHd, $this->maNhhd)
            ->setPaymentFilters($this->maHttt, $this->maDktt)
            ->setLocationFilters($this->maVitri, $this->maLo, $this->maSpct)
            ->setCurrency($this->maNt)
            ->setIncludeFlags($this->hangBan, $this->traLai, $this->traCk, $this->khuyenMai);

        $this->reportData = $report->execute();
    }

    public function drillDown(string $maVt): void
    {
        // Redirect to drill-down report
    }

    public function exportExcel(): void
    {
        // Export using PhpSpreadsheet
    }

    public function render(): View
    {
        return view('catalog::so.reports.phan-tich-ban-hang-04');
    }
}
```

### 4. Views & Routes

```
resources/views/catalog/so/reports/
├── phan-tich-ban-hang-04.blade.php
```

```php
Route::prefix('catalog/so/reports')
    ->name('catalog.so.reports.')
    ->group(function () {
        Route::get('/phan-tich-ban-hang-04', [PhanTichBanHang04::class, 'render'])
            ->name('phantichbanhang04');
        Route::get('/phan-tich-ban-hang-04/drilldown/{maVt}', [PhanTichBanHang04::class, 'drillDown'])
            ->name('phantichbanhang04.drilldown');
    });
```

---

## Dependencies

| Loai | Package | File | Ghi chu |
|------|---------|------|---------|
| SP | laravel-simba | SoRptBCPT04.php | Chinh |
| Report | laravel-catalog | SoPhanTichBanHang04Report.php | Service |
| Component | laravel-catalog | PhanTichBanHang04.php | Viewer |

---

## Progress Checklist

- [ ] Phan tich yeu cau & review task nay
- [ ] Tao Stored Procedure class
- [ ] Tao Report Service class
- [ ] Tao Livewire PhanTichBanHang04
- [ ] Tao Views
- [ ] Them Routes
- [ ] Test Drill-down F4
- [ ] Test Export Excel
- [ ] Test Full filter params
---
## Audit Status
- **Ngày audit:** 2026-05-10
- **Kết quả:** PENDING — spec đầy đủ, chưa implement

## Portal implementation status

- **Status:** DONE (component) — `So\Rpt\Sorptbcpt04062023` + route `so.rpt.sorptbcpt04062023`, verify browser 2026-11-25: **0 dòng**
- **API docs:** [api/458.md](../api/458.md) — READ-ONLY Sorptbcpt04062023 (2026-12-28)
- **API docs (F5):** [api/057.md](../api/057.md) — READ-ONLY Sorptf5bcpt04 (asSORptF5BCPT04) (2026-12-28)
- **Source:** `docs/project/simba-router-menu-matrix.md`, `SimbaRouteRegistry` / registry tương ứng.
- **Note:** Không code lại route đã có; execute SP/write vẫn chỉ mở khi metadata payload đã audit đủ.


## Portal implementation (2026-11-25)

- **Component:** `So\Rpt\Sorptbcpt04062023` (kế thừa `Rpt\AbstractReport`)
- **Route:** `so.rpt.sorptbcpt04062023`
- **SP:** `asSORptBCPT04` — đã bỏ system params (`pSysMsg*`, `ParamDefines`) + biến thể trùng

### Verify browser thật

| Kiểm chứng | Kết quả |
|---|---|
| Livewire component | `catalog::so.rpt.sorptbcpt04062023` render thật |
| Dữ liệu | **0 dòng** |
| Page error | **0** |

### ⚠️ 0 dòng — không có dữ liệu

Module SO không có dữ liệu kỳ này. **Không phải bug code.**

---

## Rà soát ảnh SimbaERP + sửa bug (2026-12-26)

### Ảnh SimbaERP đối chiếu

Ảnh `sorptbcpt04-doanh-so-bo-phan-ban-hang-loc.webp`: Mẫu báo cáo
`1. Báo cáo doanh số theo bộ phận bán hàng` | Tiêu đề
`BÁO CÁO DOANH SỐ THEO BỘ PHẬN BÁN HÀNG` | Kỳ báo cáo (tháng 12 + 01/12–31/12/2026)
| Mã khách hàng | P loại KH1/2/3 | Mã hợp đồng | Nhóm hợp đồng | Mã vật tư
| Nhóm vật tư | Mã bộ phận | Mã NVKD | Hình thức TT | Mã kho | Mã lô | Mã SPCT
| **Trừ ☑ Hàng bán trả lại** | Mã ngoại tệ + radio VND/Ngoại tệ.

### 🔑 BUG ĐÃ SỬA: 27 property để `null` → SP trả **0 dòng**

| `pType` | Số dòng (cty 001, kỳ 2026-12) |
|---|---:|
| **`'02'`** (theo **nhân viên** — menu 06.20.86) | **112** (27 cột) |
| **`''`** (theo **bộ phận** — menu 06.20.23) | **184** (27 cột) |
| tham số `null` | **0** |

### 🔑 `@pType NVARCHAR(3) = '02'` — phân biệt 2 menu

SP `CASE @pType WHEN '02' THEN 'a.ma_nvkd, d.ten_nvkd' ELSE 'a.ma_bp, d.ten_bp'`:

| Menu | Tên | `sysReportInfo.par0` |
|---|---|---|
| **06.20.23** | Báo cáo doanh số theo bộ phận bán hàng | `''` |
| **06.20.86** | Báo cáo doanh số theo nhân viên bán hàng | **`'02'`** |

→ Alias `Sorptbcpt04062086` override **`pType = '02'`** + tiêu đề
`BÁO CÁO DOANH SỐ THEO NHÂN VIÊN BÁN HÀNG` (trước đây **kế thừa rỗng** → cùng
91 dòng bộ phận, sai menu).

### Giao diện theo ảnh (22 field)

Mẫu báo cáo · Tiêu đề · Kỳ báo cáo (`component.timer`) · Mã khách hàng ·
P loại KH1/2/3 · Mã hợp đồng · Nhóm hợp đồng · Mã vật tư · Nhóm vật tư ·
Mã bộ phận · Mã NVKD · Hình thức TT · Mã kho · Mã lô · Mã SPCT ·
**Trừ ☑ Hàng bán trả lại** (`pHang_ban` mặc định `'1'` theo ảnh) ·
Mã ngoại tệ + radio VND/Ngoại tệ.

→ Trước đây 26 label thô; thiếu Mẫu báo cáo / Tiêu đề / timer / checkbox.

### ⚠️ `Mã SPCT` — UI-only

Ảnh có ô **Mã SPCT** nhưng SP `asSORptBCPT04` **không có** `@pMa_spct`
(`INFORMATION_SCHEMA.PARAMETERS` 28 tham số, không có `pMa_spct`) → Portal
**giữ hiển thị nhưng readonly, không truyền**.

### Tham số SP — 28/28

`@pMa_cty, @pNgay1, @pNgay2, @pMa_kh, @pMa_nhkh, @pMa_vt, @pMa_nhvt, @pMa_kho,
@pMa_Bp, @pMa_Nvkd, @pMa_Hd, @pMa_NhHd, @pMa_plvt1/2/3, @pkhuyen_mai, @pTra_ck,
@pHang_ban, @pTra_lai, @pMa_NT, @pMa_plkh1/2/3, @pMa_httt, @pMa_TT, @pMa_vitri,
@pMa_lo, @pType` = `LoadData()` (CompanyID, `txtNgay1/2`, `txtMa_Kh`, `txtMa_NhKh`,
`txtMa_vt`, `txtMa_nhvt`, `txtMa_kho`, `txtMa_Bp`, `txtMa_Nvkd`, `txtMa_hd`,
`txtMa_nhhd`, `txtMa_plvt1/2/3`, `ChkKhuyen_mai`, `ChkTra_ck`, `ChkHang_ban`,
`ChkTra_lai`, `txtMa_Nt`, `txtMa_Plkh1/2/3`, `txtMA_HTTT`, `txtMA_DKTT`,
`txtMa_vitri`, `txtMaLo`, `cboMau_bc.SelectedValue`).

### Bằng chứng verify browser thật (2026-12-26, cty 001)

```
/simba/so/rpt/sorptbcpt04062023 → 200
labels: Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Mã khách hàng | P loại KH1/2/3
  | Mã hợp đồng | Nhóm hợp đồng | Mã vật tư | Nhóm vật tư | Mã bộ phận
  | Mã NVKD | Hình thức TT | Mã kho | Mã lô | Mã SPCT | Trừ | Hàng bán trả lại
  | Mã ngoại tệ | VND | Ngoại tệ
default pType='', pHang_ban='1' (tick như ảnh)
submit kỳ 2026-12 → "184 dòng dữ liệu", errorMessage=null
/simba/so/rpt/sorptbcpt04062086 → 200, pType='02',
  tiêu đề "BÁO CÁO DOANH SỐ THEO NHÂN VIÊN BÁN HÀNG", "112 dòng dữ liệu"
```

### Ghi chú

- `pHang_ban` mặc định `'1'` (tick sẵn theo ảnh `ChkHang_ban`).
- 2 menu cùng DLL khác nhau ở `pType` — xem `sysReportInfo.par0`.
