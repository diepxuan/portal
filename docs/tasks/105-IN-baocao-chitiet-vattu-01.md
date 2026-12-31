# Task 105: INRptCTVT01

## Nhom: IN (Inventory - Ton kho)

## Muc tieu
Chuyen doi chuc nang bao cao chi tiet vat tu 01 tu .NET sang PHP Laravel.

## Chi tiet
- **DLL:** INRptCTVT01.dll
- **Chuc nang:** Bao cao chi tiet vat tu 01
- **Loai:** Report (Bao cao)
- **Assembly Title:** Bao cao chi tiet vat tu 01
- **Version:** 9.1.0.0
- **Namespace:** `AsiaERP.UserInterface`
- **Company:** Asia Software Development JSC
- **Ma_ct:** IN (report)

## Tai lieu tham khao
`/root/.openclaw/workspace/projects/SimbaSql/docs/decompiled/asia/INRptCTVT01.dll/README.md`

---

## Form classes

### frmINRptCTVT01 (Form bao cao)
- **Ke thua:** frmReport
- **Chuc nang:** Hien thi bao cao chi tiet vat tu theo vat tu va kho

### Controls chinh

| Control | Type | Mo ta |
|---------|------|-------|
| cboKyBc | ComboBox | Ky bao cao |
| txtNgay1 | AsMaskedTextBox | Tu ngay |
| txtNgay2 | AsMaskedTextBox | Den ngay |
| txtMa_vt | AsTextBox | Ma vat tu (bat buoc) |
| txtMa_kho | AsTextBox | Ma kho (bat buoc) |
| txtMa_vitri | AsTextBox | Ma vi tri |
| txtTK_VT | AsTextBox | TK vat tu |
| cboDVT | ComboBox | Don vi tinh (0=kho, 1=mua, 2=ban) |
| txtMa_Nt | AsTextBox | Ma ngoai te |
| cboMau_bc | ComboBox | Mau bao cao |
| crvReportViewer | CrystalReportViewer | Xem va in bao cao |

---

## Stored Procedures

| SP Name | Mo ta |
|---------|-------|
| SP_IN_RPT_CTVT01_GET | Lay du lieu bao cao chi tiet vat tu 01 |

### SP_GET (reference)

```sql
-- Lay du lieu bao cao chi tiet vat tu 01
EXEC SP_IN_RPT_CTVT01_GET
    @pMa_cty VARCHAR(50) = '001',
    @pKyBc INT = NULL,
    @pNgay1 DATETIME = NULL,
    @pNgay2 DATETIME = NULL,
    @pMa_vt VARCHAR(50),
    @pMa_kho VARCHAR(50),
    @pMa_vitri VARCHAR(50) = NULL,
    @pTK_VT VARCHAR(50) = NULL,
    @pDVT INT = 0,
    @pMa_Nt VARCHAR(10) = 'VND'
```

---

## Business Logic

### Validate Rules

| Rule | Field | Message |
|------|-------|---------|
| Required | ma_vt | 'Ma vat tu khong duoc trong' |
| Required | ma_kho | 'Ma kho khong duoc trong' |

### Business Rules

1. **Bat buoc**: ma_vt va ma_kho bat buoc nhap
2. **Tu dong fill**: Khi nhap ma_vt -> tu dong hien thi ten_vt, dvt
3. **DVT**: Chon cach hien thi don vi tinh
4. **Ton dau/cuoi**: Tinh ton dau ky, phat sinh, ton cuoi ky

---

## Mapping PHP

### 1. Livewire Component (Report Viewer)

```php
// diepxuan/laravel-catalog/src/Http/Livewire/IN/Reports/Baocaochitietvattu.php
namespace Diepxuan\Catalog\Http\Livewire\IN\Reports;

class Baocaochitietvattu extends Component
{
    const MA_CT = 'IN';
    const REPORT_TYPE = 'CTVT01';

    public ?string $pMa_cty = '001';
    public ?int $pKyBc = null;
    public ?Carbon $pNgay1 = null;
    public ?Carbon $pNgay2 = null;
    public ?string $pMa_vt = null;  // Bat buoc
    public ?string $pMa_kho = null; // Bat buoc
    public ?string $pMa_vitri = null;
    public ?string $pTK_VT = null;
    public int $pDVT = 0;
    public ?string $pMa_nt = 'VND';

    protected $rules = [
        'pMa_vt' => 'required|string|max:50',
        'pMa_kho' => 'required|string|max:50',
    ];

    public function updatedPMaVt($value): void
    {
        // Auto-fill ten_vt, dvt
    }

    public function render(): View
    {
        return view('catalog::in.reports.baocao-chi-tiet-vat-tu');
    }
}
```

### 2. Views

```
resources/views/catalog/in/reports/
└── baocao-chi-tiet-vat-tu.blade.php
```

### 3. Routes

```php
Route::get('/bao-cao-chi-tiet-vat-tu', [Baocaochitietvattu::class, 'render'])
    ->name('catalog.in.reports.chi-tiet-vat-tu');
```

---

## Dependencies

| Loai | Package | File | Ghi chu |
|------|---------|------|---------|
| Model | laravel-simba | DMVT.php | Vat tu |
| Component | laravel-catalog | Baocaochitietvattu.php | Report viewer |

---

## Progress Checklist

- [ ] Phan tich yeu cau & review task nay
- [ ] Tao Stored Procedure SP_IN_CTVT01_GET
- [ ] Tao Livewire Baocaochitietvattu
- [ ] Tao View baocao-chi-tiet-vat-tu.blade.php
- [ ] Them Routes
- [ ] Validate bat buoc ma_vt, ma_kho
- [ ] Test Crystal Report integration
---
## Audit Status
- **Ngày audit:** 2026-05-10
- **Kết quả:** PENDING — spec đầy đủ, chưa implement

## Portal implementation status

- **Status:** DONE (2026-12-21) — component `In\Rpt\Inrptctvt01` + 2 alias (in.rpt.inrptctvt01142002 / 1142029)
- **API docs:** [api/105.md](../api/105.md) — READ-ONLY 3 menu (2026-12-12)
- **Source:** `docs/project/simba-router-menu-matrix.md`, `SimbaRouteRegistry` / registry tương ứng.
- **Note:** Không code lại route đã có; execute SP/write vẫn chỉ mở khi metadata payload đã audit đủ.


---

## Bằng chứng verify (2026-12-21)

- Component: `In\Rpt\Inrptctvt01` (extends AbstractReport) + alias
  `Inrptctvt01142002` (menu 14.20.02 Thẻ kho) / `Inrptctvt01142029`
  (menu 14.20.29 Sổ chi tiết vật tư)
- SP: `asINRptCTVT01` (10 tham số)
- Bảng dữ liệu: `InCt` (1.778.486 dòng)

### Điều kiện lọc đặc biệt

SP definition: `WHERE ... a.ma_vt = @pMa_vt AND a.ma_kho = @pMa_kho ...`
→ dùng dấu **'='** (không LIKE) nên **bắt buộc nhập đúng cả `pMa_vt` và `pMa_kho`**.
Để trống một trong hai → **0 dòng**.

### Browser thật (CUNHN16 + KKCN, kỳ 2026)

| Route | HTTP | component | rows |
|---|---|---:|---:|
| `/simba/in/rpt/inrptctvt01142002` | 200 | `catalog::in.rpt.inrptctvt01142002` | **360** |
| `/simba/in/rpt/inrptctvt01142029` | 200 | `catalog::in.rpt.inrptctvt01142029` | **360** |

- `errorMessage = null`, footer "360 dòng dữ liệu"
- Mẫu báo cáo `pMau_bc`: `01` = Sổ chi tiết vật tư, `02` = Thẻ kho

---

## Rà soát ảnh SimbaERP + sửa bug (2026-12-26)

### Ảnh SimbaERP đối chiếu

Ảnh `inrptctvt01-so-chi-tiet-vat-tu-loc.webp`: Mẫu báo cáo `1. Sổ chi tiết vật tư`
| Tiêu đề `SỔ CHI TIẾT VẬT TƯ` | Kỳ báo cáo (tháng 12 + 01/12–31/12/2026)
| **Mã kho** | **Mã vật tư** (`RNW9F1620`) | **TK VT** | **Đơn vị tính** (`Đơn vị kho`).

### ⚠️ BUG: `pNgay1`/`pNgay2` để `null` + 6 property `?string = null`

| Payload | Số dòng (cty 001, kỳ 2026-12) |
|---|---:|
| `pNgay1/2 = null` (hoặc `ma_vt`/`ma_kho` trống) | **0** |
| **vt=ANWDR1420, kho=KXE01593** (2026-12) | **4 dòng / 33 cột** |
| cùng vt/kho, kỳ 2026-01..2026-12 | **8 dòng** |
| `pDVT=1` / `2` | 4 |
| `pMau_bc=01` | 4 |

→ SP `WHERE ma_vt = @pMa_vt AND ma_kho = @pMa_kho` — **bắt buộc nhập cả 2**
(doc cũ đã ghi, nay xác nhận lại bằng dữ liệu thật).

**Đã sửa:** 8 property `?string = null` → `string = ''`; `pDVT` mặc định `'0'`
(Đơn vị kho); thêm `pMau`, `pTieu_de`, `component.timer` + `syncTimer()`.

### 🔑 `@pDVT` — **3 lựa chọn** (form gốc `cboDVT`)

| Giá trị | Nhãn form gốc |
|---|---|
| **`0`** | Đơn vị **kho** |
| `1` | Đơn vị **mua** |
| `2` | Đơn vị **bán** |

Form gốc `DictionaryEntry("0"/"1"/"2", ...)`.

### 🔑 `@pMau_bc` — 2 mẫu (SP comment)

`01` = **Sổ chi tiết vật tư** · `02` = **Thẻ kho**.
`sysReportInfo` menu **14.20.02** `ma_mau=01` · menu **14.20.29** `ma_mau=02`.

### Tham số SP — 10/10

`@pMa_cty, @pNgay1, @pNgay2, @pMa_vt, @pMa_kho, @pMa_vitri, @pMau_bc, @pDVT,
@pTK_vt, @pMa_nt` = `LoadData()` (CompanyID, `txtNgay1`, `txtNgay2`, `txtMa_vt`,
`txtMa_kho`, `txtMa_vitri`, `MyReportInfo.ma_mau`, `cboDVT.SelectedValue`,
`txtTK_VT`, `txtMa_Nt`).

### Giao diện theo ảnh (6 field)

| # | Field | Portal |
|---|---|---|
| 1 | Mẫu báo cáo | ✅ `pMau` = `01` |
| 2 | Tiêu đề | ✅ `pTieu_de` = `SỔ CHI TIẾT VẬT TƯ` |
| 3 | Kỳ báo cáo | ✅ `component.timer` + `syncTimer()` |
| 4 | **Mã kho** | ✅ `input-indmkho wire:model="pMa_kho"` |
| 5 | **Mã vật tư** | ✅ `input-indmvt wire:model="pMa_vt"` |
| 6 | **TK VT** | ✅ `input-taikhoan wire:model="pTK_vt"` |
| 7 | **Đơn vị tính** | ✅ select 3 lựa chọn `pDVT` |

→ Trước đây 7 label thô (`pMau_bc`, `pMa_vitri`, `pTK_vt`, `pMa_nt`,
`Mã vật tư (bắt buộc)`, `Mã kho (bắt buộc)`, `Đơn vị tính`).

### Bằng chứng verify browser thật (2026-12-26, cty 001)

```
/simba/in/rpt/inrptctvt01142029 → 200 (alias menu 14.20.29 — Sổ chi tiết vật tư)
labels: Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Chọn thời gian | Mã kho
  | Mã vật tư | TK VT | Đơn vị tính
default: pMa_kho='', pMa_vt='', pDVT=0, pMau_bc=02
submit pMa_kho=KXE01593, pMa_vt=ANWDR1420 → "4 dòng dữ liệu", errorMessage=null
```

### Ghi chú

- Alias `Inrptctvt01142002` (Thẻ kho) và `Inrptctvt01142029` (Sổ chi tiết) kế
  thừa cùng component.
- `pMa_vitri` (Mã vị trí) ảnh chưa hiện → giữ hidden để payload đủ 10 tham số.
