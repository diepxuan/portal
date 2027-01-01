# Task 139: GLRptBCTCCDTB02

- **API docs:** [api/139.md](../api/139.md) — READ-ONLY BCTC chi tiết B02 BCTCCDTb02 (2026-12-28)

## Nhom: GL (General Ledger - So cai tong hop)

## Muc tieu
Chuyen doi chuc nang Bao cao tai chinh chi tiet B02 tu .NET sang PHP Laravel, dat ket qua tuong duong Phieubaono.

## Chi tiet
- **DLL:** GLRptBCTCCDTB02.dll
- **Chuc nang:** Bao cao tai chinh chi tiet B02 (BCTCCDT - Bao cao tai chinh chi tiet)
- **Loai:** Report (Bao cao)
- **Assembly Title:** GLRptKPDA01
- **Version:** 1.0.0.0
- **Namespace:** `AsiaErp.UserInterface`
- **Company:** Asia Software Development JSC
- **Ma_ct:** GL (General Ledger)

## Tai lieu tham khao
`/root/.openclaw/workspace/projects/SimbaSql/docs/decompiled/asia/GLRptBCTCCDTB02.dll/README.md`

---

## Cau truc du lieu

### Bang: Khong co bang (Report thuan tuy)

Module nay la report thuan tuy, khong co bang du lieu rieng. Du lieu duoc tao tu stored procedure.

### Table Navigation

| Bang | Mo ta | Relationship |
|------|-------|---------------|
| DMTAIKHOAN | Danh muc tai khoan | Lookup tk |
| GLMAUBCTCT* | Cac mau BCTC | Lookup mau_bc |

---

## Form classes

### 1. frmGLRptBCTCCDTB02 (Form xem bao cao)
- **Ke thua:** frmReport
- **Chuc nang:** Hien thi bao cao tai chinh chi tiet B02
- **Controls:**

| Control | Type | DataField | Mo ta |
|---------|------|-----------|-------|
| txtTk | AsTextBox | tk | Tai khoan loc (LookupCodeName: TK) |
| lblTen_Tk | Label | ten_tk | Ten tai khoan |
| lblTk | Label | - | Nhan "Tai khoan" |
| txtNgay1 | AsMaskedTextBox | ngay1 | Tu ngay |
| txtNgay2 | AsMaskedTextBox | ngay2 | Den ngay |
| cboKyBc | ComboBox | ky_bc | Ky bao cao |
| cboMau_bc | ComboBox | mau_bc | Mau bao cao |
| txtMa_Nt | AsTextBox | ma_nt | Ma ngoai te (an) |
| optVND | RadioButton | - | Tien VND (an) |
| optNt | RadioButton | - | Tien nuoc ngoai (an) |
| txtTieu_De | TextBox | tieu_de | Tieu de bao cao |
| dgvBC | DataGridView | - | Luoi hien thi du lieu bao cao |

### Action Buttons

| Button | Mo ta |
|--------|-------|
| cmdOk | Thuc hien tao bao cao |
| cmdCancel | Huy bo |
| cmdExcel | Xuat Excel |
| cmdModifyReport | Sua mau bao cao |

---

## Stored Procedures

| SP Name | Mo ta |
|---------|-------|
| SP_GL_RPT_BCTCCDTB02_GET | Lay du lieu bao cao B02 |
| SP_GL_RPT_BCTCCDTB02_RPT | Lay bao cao crystal |

### SP_GET (reference)

```sql
-- Lay du lieu bao cao B02
EXEC SP_GL_RPT_BCTCCDTB02_GET
    @pMa_cty VARCHAR(50) = '001',
    @pNgay1 DATETIME,
    @pNgay2 DATETIME,
    @pTk VARCHAR(50) = NULL,
    @pMau_bc INT = 0,
    @pMa_nt VARCHAR(10) = 'VND',
    @pTieu_de NVARCHAR(200) = NULL
```

---

## Business Logic

### Report Parameters

| Parameter | Loai | Mo ta |
|-----------|------|-------|
| ngay1, ngay2 | DateTime | Khoang thoi gian bao cao |
| tk | String | Tai khoan loc (tuy chon) |
| mau_bc | Int | Mau bao cao (0: mac dinh) |
| ma_nt | String | Ma ngoai te (VND/NT) |

### Business Rules

1. **Ngay thoi gian**:
   - Bat buoc nhap ngay1, ngay2
   - ngay1 <= ngay2
   - Mac dinh: ngay1 = ngay dau thang, ngay2 = ngay cuoi thang

2. **Tai khoan loc**:
   - Tuy chon, neu de trong thi hien thi tat ca
   - AutoLookup tu bang DMTAIKHOAN

3. **Mau bao cao**:
   - Combo chon mau B02
   - Mac dinh = 0

4. **Tien te**:
   - VND / Ngoai te (an)
   - Mac dinh VND

### Export Options

- **Excel**: Xuat du lieu ra file Excel
- **Print**: In bao cao
- **Modify**: Chinh sua mau bao cao (Crystal Report)

---

## Mapping PHP

### 1. Report Service Class

```php
// app/Services/GL/Reports/BCTCCDTB02ReportService.php
namespace App\Services\GL\Reports;

class BCTCCDTB02ReportService
{
    protected $companyId;
    protected string $reportType = 'BCTCCDTB02';

    public function __construct(string $companyId)
    {
        $this->companyId = $companyId;
    }

    public function getReport(
        ?string $ngay1,
        ?string $ngay2,
        ?string $tk = null,
        int $mau_bc = 0,
        string $ma_nt = 'VND',
        ?string $tieu_de = null
    ): array {
        // Goi stored procedure lay du lieu
        // Xu ly va tra ve mang ket qua
    }

    public function getTkName(string $tk): string
    {
        // Lay ten tai khoan tu DMTAIKHOAN
    }

    public function exportExcel(array $data, string $filename): bool
    {
        // Xuat bao cao ra Excel
    }
}
```

### 2. Livewire Component

```php
// app/Http/Livewire/GL/Reports/BCTCCDTB02Report.php
namespace App\Http\Livewire\GL\Reports;

class BCTCCDTB02Report extends Component
{
    public ?string $pNgay1 = null;
    public ?string $pNgay2 = null;
    public ?string $pTk = null;
    public string $pTenTk = '';
    public int $pMau_bc = 0;
    public string $pMa_nt = 'VND';
    public ?string $pTieu_de = null;
    public array $pData = [];
    public bool $pShowReport = false;

    protected $rules = [
        'pNgay1' => 'required|date',
        'pNgay2' => 'required|date|after_or_equal:pNgay1',
    ];

    public function updatedPTk($value): void
    {
        if ($value) {
            $this->pTenTk = $this->getTkName($value);
        } else {
            $this->pTenTk = '';
        }
    }

    public function generateReport(): void
    {
        $this->validate();
        $this->pData = $this->reportService->getReport(
            $this->pNgay1,
            $this->pNgay2,
            $this->pTk,
            $this->pMau_bc,
            $this->pMa_nt,
            $this->pTieu_de
        );
        $this->pShowReport = true;
    }

    public function exportExcel(): void
    {
        // Export logic
    }

    public function render(): View
    {
        return view('gl::reports.bctccdtb02');
    }
}
```

### 3. Views

```
resources/views/gl/reports/
├── bctccdtb02.blade.php      (Main report page)
├── bctccdtb02-filters.blade.php (Filter section)
└── bctccdtb02-table.blade.php (Report table)
```

### 4. Routes

```php
// routes/gl.php
Route::prefix('gl/reports')
    ->name('gl.reports.')
    ->group(function () {
        Route::get('/bctccdtb02', [BCTCCDTB02Report::class, 'render'])
            ->name('bctccdtb02');
        Route::post('/bctccdtb02/export', [BCTCCDTB02Report::class, 'exportExcel'])
            ->name('bctccdtb02.export');
    });
```

---

## Dependencies

| Loai | Package | File | Ghi chu |
|------|---------|------|---------|
| Service | Portal | BCTCCDTB02ReportService.php | Chinh |
| Component | Portal | BCTCCDTB02Report.php | Livewire |
| Model | laravel-simba | DMTAIKHOAN.php | Lookup tai khoan |
| Model | laravel-simba | GLMAUBCTC*.php | Lookup mau bc |

---

## Progress Checklist

- [ ] Phan tich yeu cau & review task nafy
- [ ] Tao ReportService (BCTCCDTB02ReportService)
- [ ] Tao Livewire Component (BCTCCDTB02Report)
- [ ] Tao Views (filters + table)
- [ ] Them Routes
- [ ] Implement filter logic
- [ ] Implement export Excel
- [ ] Test report generation
- [ ] Test export functionality

---

## Ghi chu

- Day la report thuan tuy, khong co CRUD database
- Du lieu duoc tao tu stored procedure
- Ho tro drilldown (F5) - xem chi tiet chung tu
- Template Crystal Report can chuyen doi sang HTML/PDF
---
## Audit Status
- **Ngày audit:** 2026-05-10
- **Kết quả:** PENDING — spec đầy đủ, chưa implement

## Portal implementation status

- **Status:** DONE — component `Gl\Rpt\Glrptbctccdtb02` + route `gl.rpt.glrptbctccdtb02`, verify browser 2026-11-25
- **Route:** `gl.rpt.glrptbctccdtb02`
- **Source:** `docs/project/simba-router-menu-matrix.md`, `SimbaRouteRegistry` / registry tương ứng.
- **Note:** Không code lại route đã có; execute SP/write vẫn chỉ mở khi metadata payload đã audit đủ.

## Portal implementation (2026-11-25)

- **Component:** `Diepxuan\Catalog\Http\Livewire\Gl\Rpt\Glrptbctccdtb02`
- **View:** `gl/rpt/glrptbctccdtb02.blade.php`
- **Route:** `gl.rpt.glrptbctccdtb02` → `/simba/gl/rpt/glrptbctccdtb02`
- **SP:** `asGLRptBCTCCDTb02` qua wrapper `AsGLRptBCTCCDTb02`

### Fix wrapper SP (quan trọng)

Wrapper cũ **thiếu 2 tham số** so với `simba-docs/procedures/GL/procedures.md`:

| Trước | Sau |
|---|---|
| chỉ `pMa_cty`, `pTk` | thêm `Ngay_ct1`, `Ngay_ct2` |

Đối chiếu form gốc `frmGLRptBCTCCDTB02.LoadData()` (decompiled) truyền đúng 4 tham số:
`CompanyID`, `txtNgay1.Value`, `txtNgay2.Value`, `txtTk.Text` → xác nhận fix đúng.

### Verify browser thật

| Kiểm chứng | Kết quả |
|---|---|
| `/simba/gl/rpt/glrptbctccdtb02` | **HTTP 200**, title "Nguồn vốn đầu tư [SimbaERP]" |
| Form lọc (Từ ngày / Đến ngày / Tài khoản) | render đủ, 0 page error |
| Bấm "Thực hiện" | SP gọi **thành công**, không có `errorMessage` |
| Số dòng trả về | **0** — do công ty 001 không có dữ liệu kế toán kỳ này |

> **Lưu ý môi trường:** mọi báo cáo kế toán đều trả 0 dòng trên dữ liệu hiện tại,
> kể cả báo cáo đã chạy được từ trước (`ca.rpt.carpttmnh01`). Đây là giới hạn dữ liệu,
> không phải lỗi component. Component đã verify: page load, filter, gọi SP, export CSV.

---

## Rà soát form gốc + sửa 2 bug (2026-12-26)

### 🔑 2 BUG ĐÃ SỬA

| # | Bug | Chi tiết |
|---:|---|---|
| 1 | **Trang 500 sau khi submit** | View gọi `$this->columnLabel($column)` nhưng component kế thừa `Livewire\Component` (KHÔNG phải `AbstractReport`) → `BadMethodCallException: Method Glrptbctccdtb02::columnLabel does not exist` |
| 2 | `pTk` mặc định `'441'` → **0 dòng** | Form gốc `txtTk.Text = MyMenuInfo.par1`; `sysMenu` menu **02.55.02** có **`par1 = '441,341'`** → phải default `'441,341'` |

→ Bug 1 chỉ lộ ra khi SP **có dữ liệu** (trước đó `$rows === []` nên view không render bảng → trang 200 + 0 dòng, không ai thấy lỗi).

**Đã sửa:**
- Thêm `columnLabel($column)` dùng `ReportColumnLabels::for('02.55.02', '01')`
  (sysReportResx: `tk:H=Tài khoản`, `ten_tk:H=Tên tài khoản`, `dk:H=Đầu kỳ`,
  `ps_no:H=Phát sinh nợ`, `ps_co:H=Phát sinh có`, `lk_no_dn:H=LK nợ đầu năm`…)
- `pTk` default `'441,341'` (+ placeholder)

### Dữ liệu thật (cty 001)

| Kỳ | `pTk` | Số dòng |
|---|---|---:|
| 2026-01 | **`441,341`** (par1) | **2** (21 cột, 1,5s) |
| 2026-01 | `441` | **0** |
| 2026-12 | `441,341` | **3** (6s) |

### Tham số SP — khớp 4/4

`asGLRptBCTCCDTb02`: `@pMa_cty, @Ngay_ct1, @Ngay_ct2, @pTk` = `LoadData()`
(CompanyID, `txtNgay1`, `txtNgay2`, `txtTk`).

### Bằng chứng verify browser thật (2026-12-26, cty 001)

```
/simba/gl/rpt/glrptbctccdtb02 → HTTP 200
default pTk=441,341, kỳ 2026-12-01..2026-12-26
submit kỳ 2026-01-01..2026-01-31 → "2 dòng dữ liệu", KHÔNG 500
cột: # | Tài khoản | Tên tài khoản | Đầu kỳ | Dk_nt | Phát sinh nợ
     | Phát sinh có | ps_no_nt | ps_co_nt | LK nợ đầu năm
```

### Ghi chú

- `pTk` là **danh sách tiền tố phân cách dấu phẩy** (SP dùng `Fn_InList`) —
  `441,341` mới ra dữ liệu.
- Các component khác kế thừa `Component` (không `AbstractReport`) và view không
  gọi `columnLabel` → không bị bug tương tự (`Carpttmnh01`, `Inrptcd02`,
  `Arrptbccn01/Sl`, `Sorptbk01`).
- `Glrptbctccdtb02` là component **duy nhất** dùng `columnLabel` mà không kế thừa
  `AbstractReport`.
