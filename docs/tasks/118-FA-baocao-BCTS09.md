# Task 118: FARptBCTS09

- **API docs:** [api/118.md](../api/118.md) — READ-ONLY tình hình TSCĐ 09 (2026-12-28)

## Nhom: FA (Fixed Assets - Tai san co dinh)

## Muc tieu
Chuyen doi chuc nang bao cao bien dong tai san 09 tu .NET sang PHP Laravel.

## Chi tiet
- **DLL:** FARptBCTS09.dll
- **Chuc nang:** Bao cao bien dong tai san 09 (So su dung)
- **Loai:** Report (Bao cao)
- **Assembly Title:** FARptBCTS09
- **Version:** 1.0.0.0
- **Namespace:** `AsiaErp.UserInterface`
- **Company:** Asia Software Development JSC
- **Ma_ct:** FA (report)

## Tai lieu tham khao
`/root/.openclaw/workspace/projects/SimbaSql/docs/decompiled/asia/FARptBCTS09.dll/README.md`

---

## Form classes

### frmFARptBCTS09 (Form bao cao)
- **Ke thua:** frmReport

### Controls chinh

| Control | Type | Mo ta |
|---------|------|-------|
| cboLoai | ComboBox | Loai (0=Tat ca, 1=Tai san, 2=Cong cu) |
| txtMa_ts | AsTextBox | Ma tai san |
| txtMa_cc | AsTextBox | Ma cong cu |
| txtMa_bpsd | AsTextBox | Ma bo phan su dung |
| txtNgay1 | AsMaskedTextBox | Tu ngay |
| txtNgay2 | AsMaskedTextBox | Den ngay |
| cboKyBc | ComboBox | Ky bao cao |
| cboMau_bc | ComboBox | Mau bao cao |
| txtTieu_De | TextBox | Tieu de bao cao |
| cmdOk | Button | Xem bao cao |
| cmdExcel | Button | Xuat Excel |

---

## Business Logic

### ComboBox Items (cboLoai)

| Index | Gia tri | Mo ta |
|-------|---------|-------|
| 0 | "Tat ca" | Hien thi ca tai san va cong cu |
| 1 | "Tai san" | Chi hien thi tai san |
| 2 | "Công cu" | Chi hien thi cong cu |

### Business Rules

1. **Dieu khien nhap lieu dong**:
   - Khi chon "Tai san": vo hieu hoa txtMa_cc
   - Khi chon "Công cu": vo hieu hoa txtMa_ts
   - Khi chon "Tat ca": cho phep nhap ca hai

---

## Mapping PHP

### 1. Livewire Component (Report Viewer)

```php
// diepxuan/laravel-catalog/src/Http/Livewire/FA/Reports/Baocaobiendong09.php
namespace Diepxuan\Catalog\Http\Livewire\FA\Reports;

class Baocaobiendong09 extends Component
{
    const MA_CT = 'FA';
    const REPORT_TYPE = 'BCTS09';

    public int $pLoai = 0; // 0=Tat ca, 1=TS, 2=CC
    public ?string $pMa_ts = null;
    public ?string $pMa_cc = null;
    public ?string $pMa_bpsd = null;
    public ?Carbon $pNgay1 = null;
    public ?Carbon $pNgay2 = null;
    public ?int $pKyBc = null;
    public ?int $pMau_bc = null;
    public string $pTieuDe = '';

    public function render(): View
    {
        return view('catalog::fa.reports.baocao-bien-dong-09');
    }
}
```

### 2. Routes

```php
Route::get('/bao-cao-bien-dong-09', [Baocaobiendong09::class, 'render'])
    ->name('catalog.fa.reports.bien-dong-09');
```

---

## Cấu trúc dữ liệu

| Bảng | Mô tả | Loại |
|------|--------|------|
| FATSO | Tai san co dinh | Master |
| FAMHTS | Hao mon tai san | Transaction |

## Stored Procedures

| SP Name | Mô tả |
|---------|-------|
| `FA_BCTS09_GET` | Lay du lieu bien dong 09 |

## Dependencies

| Package | Module | Mô tả |
|---------|--------|--------|
| diepxuan/catalog | FA | Module TSCĐ |
| diepxuan/reporting | CrystalReport | Xem bao cao |

## Progress Checklist

- [ ] Phan tich yeu cau & review task nay
- [ ] Tao Stored Procedure SP_FA_BCTS09_GET
- [ ] Tao Livewire Baocaobiendo ng09
- [ ] Tao View baocao-bien-dong-09.blade.php
- [ ] Them Routes
- [ ] Test dieu khien nhap lieu theo loai
---
## Audit Status
- **Ngày audit:** 2026-05-10
- **Kết quả:** FIXED — space trong tên class PHP (Baocaobiendo ng09 → Baocaobiendong09)
- **Batch:** 2

## Portal implementation status

- **Status:** DONE (component) — `Fa\Rpt\Farptbcts09` + route `fa.rpt.farptbcts09`, verify browser 2026-11-25: **2 dòng / 16 cột**
- **Source:** `docs/project/simba-router-menu-matrix.md`, `SimbaRouteRegistry` / registry tương ứng.
- **Note:** Không code lại route đã có; execute SP/write vẫn chỉ mở khi metadata payload đã audit đủ.


## Portal implementation (2026-11-25)

- **Component:** `Fa\Rpt\Farptbcts09` (kế thừa `Rpt\AbstractReport`)
- **Route:** `fa.rpt.farptbcts09`
- **SP:** `asFARptBCTS09` — 7 tham số
- **Hạng B2:** SP không có trong `procedures.md`

### Verify browser thật

| Kiểm chứng | Kết quả |
|---|---|
| Livewire component | `catalog::fa.rpt.farptbcts09` render thật |
| Dữ liệu | **2 dòng / 16 cột** |
| Page error | **0** |

---

## Rà soát form gốc + nâng cấp UI (2026-12-26)

FA module **chưa có ảnh** → đối chiếu **form gốc** `frmFARptBCTS09.cs`.

### Tham số SP — khớp 7/7 (8 kể cả OUTPUT)

| SP `asFARptBCTS09` | Form gốc `LoadData()` |
|---|---|
| `@pMa_cty` | CompanyID |
| `@pNgay1` / `@pNgay2` | `txtNgay1` / `txtNgay2` |
| `@pMa_tscd` | `txtMa_ts` |
| `@pMa_cc` | `txtMa_cc` |
| `@pMa_bpsd` | `txtMa_bpsd` |
| `@pLoai TINYINT = 0` | `cboLoai.SelectedIndex` |
| `@pRet INT = 0 OUTPUT` | (OUTPUT, default) |

### 🔑 `@pLoai` — **combo 3 lựa chọn**, kiểu TINYINT (form gốc)

`cboLoai.Items = ["Tất cả", "Tài sản", "Công cụ"]` → `SelectedIndex`:

| `pLoai` | Ý nghĩa | SP xử lý |
|---:|---|---|
| **0** | Tất cả | cả TSCĐ + CCDC (2 dòng ở cty 001) |
| **1** | Tài sản | `IF @pLoai=1` → TSCĐ |
| **2** | Công cụ | `ELSE IF @pLoai=2` → CCDC |

→ Trước đây filter bind **text** (`pLoai`), component để `null` → SP default 0.
Nay combo 3 giá trị + payload cast `(int)`.

### Giao diện theo form gốc (7 field)

| # | Field | Portal |
|---|---|---|
| 1 | **Báo cáo** (`cboMau_bc` — label "Báo cáo") | ✅ `pMau` = `01` |
| 2 | Tiêu đề | ✅ `pTieu_de` = `TÌNH HÌNH TÀI SẢN CỐ ĐỊNH` |
| 3 | Kỳ báo cáo (dải ngày) | ✅ `pNgay1` / `pNgay2` + `syncTimer()` |
| 4 | **Tài sản/công cụ** | ✅ select `pLoai` (0/1/2) |
| 5 | **Mã tài sản** | ✅ `pMa_tscd` |
| 6 | **Mã công cụ, dụng cụ** | ✅ `pMa_cc` |
| 7 | **Mã bộ phận sử dụng** | ✅ `pMa_bpsd` |

→ Trước đây 6 label thô (`pNgay1`, `pNgay2`, `pMa_bpsd`, `pMa_tscd`, `pMa_cc`, `pLoai`).

### Dữ liệu thật

| Cty | `pLoai` | Số dòng |
|---|---:|---:|
| **001** | **0** (Tất cả) | **2** (16 cột) |
| 001 | 1 (Tài sản) | 0 |
| 001 | 2 (Công cụ) | 0 |
| **002** | 1 (Tài sản) | **1** |

### Bằng chứng verify browser thật (2026-12-26, cty 001)

```
/simba/fa/rpt/farptbcts09 → HTTP 200
labels: Báo cáo | Tiêu đề | Kỳ báo cáo | Tài sản/công cụ | Mã tài sản
  | Mã công cụ, dụng cụ | Mã bộ phận sử dụng
default pLoai=0, kỳ từ timer
submit kỳ 2026 → "2 dòng dữ liệu"
```

### Ghi chú

- `@pLoai` là **TINYINT** → payload cast `(int)`.
- `@pRet` OUTPUT có default 0 → wrapper 7 input là đủ (doc cũ ghi 6/7 — SP thật 8).
