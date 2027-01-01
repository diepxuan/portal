# Task 066: PORptTH02

- **API docs:** [api/066.md](../api/066.md) — READ-ONLY tổng hợp mua hàng theo kỳ TH02 (2026-12-28)

## Nhom: PO (Purchase Order - Don hang mua)

## Muc tieu
Chuyen doi chuc nang bao cao tong hop mua hang 02 tu .NET sang PHP Laravel, dat ket qua tuong duong bao cao tong hop mua hang theo thoi gian (thang/quy/nam).

## Chi tiet
- **DLL:** PORptTH02.dll
- **Chuc nang:** Bao cao tong hop mua hang 02
- **Loai:** Report (RPT)
- **Assembly Title:** Bao cao tong hop mua hang 02
- **Version:** 9.1.0.0
- **Namespace:** `AsiaErp.UserInterface`
- **Company:** Asia Software Development JSC
- **Ma_ct:** PORptTH02 (Report PO)

## Tai lieu tham khao
`/root/.openclaw/workspace/projects/SimbaSql/docs/decompiled/asia/PORptTH02.dll/README.md`

---

## Cau truc du lieu

### Bang lien quan

| Bang | Mo ta | Relationship |
|------|-------|---------------|
| POMH | Phieu mua hang | Header chung tu mua |
| POMHCT | Chi tiet phieu mua | Detail chung tu mua |
| DMNCC | Danh muc nha cung cap | FK ma_ncc |
| DMVAT TU | Danh muc vat tu | FK ma_vt |
| DMKHO | Danh muc kho | FK ma_kho |

### Table Navigation

| Bang | Mo ta |
|------|-------|
| POMH | Lay du lieu chung tu mua |
| POMHCT | Lay chi tiet hang mua |

---

## Form classes

### frmPORptTH02 (Form bao cao)
- **Ke thua:** frmReport
- **Chuc nang:** Tao bao cao tong hop mua hang theo thoi gian

### Filter Controls

| Control | Type | Mo ta |
|---------|------|-------|
| cboLoai | ComboBox | Loai bao cao (thang/quy/nam) |
| cboLoai_ct | ComboBox | Loai chung tu (phieu nhap/hd mua) |
| cboLoaiPhieu | ComboBox | Loai phieu |
| txtTu_thang | AsTextNumeric | Tu thang |
| txtSo_ky | AsTextNumeric | So ky |
| txtNam | AsTextNumeric | Nam |
| cboMau_bc | ComboBox | Mau bao cao |
| cmdExcel | Button | Xuat Excel |
| cmdPrint | Button | In bao cao |

### Loai bao cao

| Gia tri | Mo ta |
|---------|-------|
| THANG | Theo thang (1-12) |
| QUY | Theo quy (1-4) |
| NAM | Theo nam |

### Loai chung tu

| Gia tri | Mo ta |
|---------|-------|
| PN | Phieu nhap mua |
| HD | Hoa don mua hang |

### Loai phieu ho tro

| Gia tri | Mo ta |
|---------|-------|
| PNMH | Phieu nhap mua |
| HDMUA | Hoa don mua hang |
| PYC | Phieu yeu cau mua |
| DHMUA | Don dat mua |
| PCMH | Phieu chi phi mua |
| XTRNCC | Xuat tra lai NCC |
| HDDV | Hoa don mua dich vu |
| HDNHK | Hoa don mua hang nhap khau |

---

## Stored Procedures

| SP Name | Mo ta |
|---------|-------|
| SP_PO_RPTTH02_GET | Lay du lieu bao cao tong hop 02 |
| SP_PO_RPTTH02_GETBYID | Lay chi tiet 1 ky |
| SP_PO_RPTTH02_FIND | Tim kiem bao cao |

### SP_GET (reference)

```sql
EXEC SP_PO_RPTTH02_GET
    @pMa_cty VARCHAR(50) = '001',
    @pLoai VARCHAR(10) = 'THANG',     -- THANG/QUY/NAM
    @pLoai_ct VARCHAR(10) = 'PN',     -- PN/HD
    @pLoai_phieu VARCHAR(100) = NULL,
    @pTu_thang INT = 1,
    @pSo_ky INT = 12,
    @pNam INT = 2024,
    @pMa_ncc VARCHAR(50) = NULL,
    @pMa_vt VARCHAR(50) = NULL
```

### SP_GETBYID (reference)

```sql
EXEC SP_PO_RPTTH02_GETBYID
    @pMa_cty VARCHAR(50) = '001',
    @pLoai VARCHAR(10),
    @pKy INT,
    @pNam INT
```

### SP_FIND (reference)

```sql
EXEC SP_PO_RPTTH02_FIND
    @pMa_cty VARCHAR(50) = '001',
    @pSearch NVARCHAR(200) = NULL
```

---

## Business Logic

### Validate Rules

| Rule | Field | Message |
|------|-------|---------|
| Min 1, Max 12 | tu_thang | 'Thang 1-12' |
| Min 1900, Max 2079 | nam | 'Nam 1900-2079' |
| Valid so ky | so_ky | 'So ky hop le' |
| So ky <= 12 | so_ky | 'So ky khong vuot qua 12' |

### Business Rules

1. **Loai bao cao**:
   - THANG: Hien thi 12 thang
   - QUY: Hien thi 4 quy
   - NAM: Hien thi 1 dong tong hop

2. **Drill-down (F5)**:
   - Click vao ky -> Hien thi chi tiet thang/quy
   - Truyen tham so: ma_vt, ma_ncc, tu_ngay, den_ngay

3. **Tinh toan**:
   - Tong hop theo ky (thang/quy/nam)
   - Tinh tong tien, tien thue, tong thanh toan

4. **Xuat bao cao**:
   - Crystal Report
   - Excel

---

## Mapping PHP

### 1. Model

```php
// diepxuan/laravel-simba/src/Models/PO/POMH.php
namespace Diepxuan\Simba\Models\PO;

class POMH extends Model
{
    protected $table = 'POMH';
    protected $primaryKey = 'stt_rec';
    public $incrementing = false;
    protected $connection = 'simba';

    public function chiTiet()
    {
        return $this->hasMany(POMHCT::class, 'stt_rec', 'stt_rec');
    }

    public function nhaCungCap()
    {
        return $this->belongsTo(DMNCC::class, 'ma_ncc', 'ma_ncc');
    }
}
```

### 2. Stored Procedure Classes

```php
// diepxuan/laravel-simba/src/StoredProcedures/PO/AsPOGetRptTH02.php
namespace Diepxuan\Simba\StoredProcedures\PO;

class AsPOGetRptTH02 extends StoredProcedure
{
    protected $procedure = 'SP_PO_RPTTH02_GET';
    protected $params = [
        'pMa_cty',
        'pLoai',
        'pLoai_ct',
        'pLoai_phieu',
        'pTu_thang',
        'pSo_ky',
        'pNam',
        'pMa_ncc',
        'pMa_vt',
    ];
}

// diepxuan/laravel-simba/src/StoredProcedures/PO/AsPOGetRptTH02ById.php
class AsPOGetRptTH02ById extends StoredProcedure
{
    protected $procedure = 'SP_PO_RPTTH02_GETBYID';
    protected $params = [
        'pMa_cty',
        'pLoai',
        'pKy',
        'pNam',
    ];
}
```

### 3. Livewire Component (Form bao cao)

```php
// diepxuan/laravel-catalog/src/Http/Livewire/PO/Report/TonghopMua02.php
namespace Diepxuan\Catalog\Http\Livewire\PO\Report;

class TonghopMua02 extends Component
{
    public string $pLoai = 'THANG';
    public string $pLoai_ct = 'PN';
    public string $pLoai_phieu = '';
    public int $pTu_thang = 1;
    public int $pSo_ky = 12;
    public int $pNam = 2024;
    public ?string $pMau_bc = null;
    public ?string $pMa_ncc = null;
    public ?string $pMa_vt = null;

    public Collection $pData;
    public array $pColumns = [];

    protected $rules = [
        'pTu_thang' => 'required|integer|min:1|max:12',
        'pNam' => 'required|integer|min:1900|max:2079',
        'pSo_ky' => 'required|integer|min:1|max:12',
    ];

    public function mount(): void
    {
        $this->pData = collect([]);
        $this->pColumns = ['ky', 'so_ct', 't_tien', 't_thue', 't_tt'];
    }

    public function loadData(): void
    {
        $result = AsPOGetRptTH02::run([
            'pMa_cty' => '001',
            'pLoai' => $this->pLoai,
            'pLoai_ct' => $this->pLoai_ct,
            'pLoai_phieu' => $this->pLoai_phieu ?: null,
            'pTu_thang' => $this->pTu_thang,
            'pSo_ky' => $this->pSo_ky,
            'pNam' => $this->pNam,
            'pMa_ncc' => $this->pMa_ncc,
            'pMa_vt' => $this->pMa_vt,
        ]);
        $this->pData = collect($result);
    }

    public function drilldown(int $ky): RedirectResponse
    {
        return redirect()->route('catalog.po.report.tonghopf5', [
            'loai' => $this->pLoai,
            'ky' => $ky,
            'nam' => $this->pNam,
        ]);
    }

    public function exportExcel(): void
    {
        // Xuat Excel
    }

    public function render(): View
    {
        return view('catalog::po.report.tonghopmua02');
    }
}
```

### 4. Views

```
resources/views/catalog/po/report/
├── tonghopmua02.blade.php
└── _tonghopmua02-row.blade.php
```

### 5. Routes

```php
Route::prefix('catalog/po/report')
    ->name('catalog.po.report.')
    ->group(function () {
        Route::get('/tong-hop-mua-02', [TonghopMua02::class, 'render'])
            ->name('tonghopmua02');
        Route::get('/tong-hop-mua-02/export', [TonghopMua02::class, 'exportExcel'])
            ->name('tonghopmua02.export');
    });
```

---

## Dependencies

| Loai | Package | File | Ghi chu |
|------|---------|------|---------|
| Model | laravel-simba | POMH.php | Chung tu mua |
| Model | laravel-simba | POMHCT.php | Chi tiet chung tu |
| Model | laravel-simba | DMNCC.php | Nha cung cap |
| Model | laravel-simba | DMVAT TU.php | Vat tu |
| SP | laravel-simba | AsPOGetRptTH02.php | Get report data |
| SP | laravel-simba | AsPOGetRptTH02ById.php | Get by ID |
| Component | laravel-catalog | TonghopMua02.php | Form bao cao |
| Component | laravel-catalog | TonghopF5.php | Drill-down form |

---

## Progress Checklist

- [ ] Phan tich yeu cau & review task nay
- [ ] Tao Stored Procedure classes (Get, GetById, Find)
- [ ] Tao Model POMH, POMHCT
- [ ] Tao Livewire TonghopMua02 (form bao cao)
- [ ] Tao Views (list + drilldown)
- [ ] Them Routes
- [ ] Test xem bao cao
- [ ] Test xuat Excel
- [ ] Test drill-down (F5)
---
## Audit Status
- **Ngày audit:** 2026-05-10
- **Kết quả:** PENDING — spec đầy đủ, chưa implement

## Portal implementation status

- **Status:** DONE (component) — `Po\Rpt\Porptth02` + route `po.rpt.porptth02`, verify browser 2026-11-25: render thật, **0 dòng** (công ty 001 không có dữ liệu mua hàng)
- **Source:** `docs/project/simba-router-menu-matrix.md`, `SimbaRouteRegistry` / registry tương ứng.
- **Note:** Không code lại route đã có; execute SP/write vẫn chỉ mở khi metadata payload đã audit đủ.


## Portal implementation (2026-11-25)

- **Component:** `Po\Rpt\Porptth02` (kế thừa `Rpt\AbstractReport`)
- **View:** `po/rpt/porptth02.blade.php` + filter tương ứng
- **Route:** `po.rpt.porptth02`
- **Menu:** báo cáo tổng hợp mua hàng

### 🐛 Bug wrapper `AsPORptTH02` — đã sửa

| Nguồn | Số tham số |
|---|---:|
| Wrapper **cũ** | 12 |
| Form gốc `frmPORptTH02.LoadData()` | **8** |
| Wrapper **sau fix** | **8** |

Wrapper cũ thừa 4 tham số: `par`, `par1`, `pSoLoai`, `pSoQuy`
→ SP báo `has too many arguments specified`.

**8 tham số đúng** (theo form gốc): `pma_cty`, `pLoai`, `pMa_ct`, `pThang`,
`pNam`, `pSo_ky`, `pMa_nt`, `pIs_nt`

### Verify browser thật

| Kỳ test | Số dòng | errorMessage |
|---|---:|---|
| 2026 tháng 1 | 0 | null |
| 2024 tháng 1 | 0 | null |
| 2020 tháng 1 | 0 | null |
| 2015 tháng 1 | 0 | null |

| Kiểm chứng | Kết quả |
|---|---|
| Livewire component | `catalog::po.rpt.porptth02` render thật |
| Page error | **0** |

### ⚠️ 0 dòng — không có dữ liệu

Công ty 001 không có dữ liệu mua hàng (PO) ở mọi kỳ đã thử.

**Không phải bug code** — wrapper đã fix đúng, submit không lỗi.

---

## Rà soát ảnh SimbaERP + sửa bug (2026-12-26)

### Ảnh SimbaERP đối chiếu

Ảnh `porptth02-tong-hop-theo-ky.webp`: Mẫu báo cáo
`1. Tổng hợp hóa đơn mua hàng trong nước theo kỳ` | Tiêu đề
`TỔNG HỢP HÓA ĐƠN MUA HÀNG TRONG NƯỚC THEO KỲ` | **Loại** (`Theo tháng`)
| **Loại phiếu** (`Hoá đơn mua hàng trong nước`) | **Từ tháng `1`** | **Năm `2026`**
| **Số kỳ `1`** | **Mã ngoại tệ** + radio VND/Ngoại tệ.

### ⚠️ BUG: 7 property để `null` → SP trả **0 dòng**

| `pLoai` | `pMa_ct` | Số dòng (cty 001, 2026) |
|---|---|---:|
| THANG | **PO3** (ảnh) | **232** (22 cột) |
| QUY | PO3 | 380 |
| NAM | PO3 | **1245 → cap 300** |
| THANG | PO2 (không tồn tại trong `asSIGetDmSo_ct`) | 0 |
| THANG | PO4/PO5/PO6/PO7 | 0 (cty 001 không có dữ liệu) |

### Tham số SP — 8/8

`asPORptTH02`: `@pma_cty, @pLoai NVARCHAR(5), @pMa_ct NVARCHAR(10),
@pThang INT, @pNam INT, @pSo_ky INT, @pMa_nt NVARCHAR(3)='VND', @pIs_nt BIT=0`.

| `@pLoai` | Ý nghĩa |
|---|---|
| `THANG` | Theo tháng |
| `QUY` | Theo quý |
| `NAM` | Theo năm |

`@pMa_nt` mặc định **`VND`** (SP default + ảnh).

### 🔑 5 menu cùng DLL — khác `sysReportInfo.par0`

| Menu | Mẫu | `par0` (loại phiếu) | Tên |
|---|---:|---|---|
| 10.20.11 | 04 | **PO3** | HĐ mua hàng trong nước |
| 10.20.11 | 05 | **PO7** | HĐ nhập khẩu |
| 10.20.11 | 06 | **PO6** | HĐ dịch vụ |
| 10.20.11 | 07 | **PO4** | Phiếu nhập chi phí |
| 10.20.11 | 08 | **PO5** | Phiếu xuất trả lại NCC |

→ 5 alias `Porptth02102011/71/74/77/80` đã set `pMa_ct` tương ứng; thêm menu
10.20.71/74/77/80 cùng route.

`asSIGetDmSo_ct @pPhan_he='PO'` → **6 giá trị**: PO1 (Đơn hàng mua) · PO3 (HĐ
mua hàng trong nước) · PO4 (Phiếu nhập chi phí) · PO5 (Phiếu xuất trả lại NCC)
· PO6 (HĐ mua dịch vụ) · PO7 (HĐ mua hàng nhập khẩu).

### Giao diện theo ảnh (8 field)

Mẫu báo cáo · Tiêu đề `TỔNG HỢP HÓA ĐƠN MUA HÀNG TRONG NƯỚC THEO KỲ` ·
**Loại** (THANG/QUY/NAM) · **Loại phiếu** (6 PO + Tất cả) · **Từ tháng `1`** ·
**Năm `2026`** · **Số kỳ `1`** · **Mã ngoại tệ** `VND` + radio VND/Ngoại tệ.

→ Trước đây 6 label thô (`pLoai`, `pMa_ct`, `pThang`, `pNam`, `pSo_ky`, `pMa_nt`)
và thiếu Mẫu báo cáo / Tiêu đề.

### Bằng chứng verify browser thật (2026-12-26, cty 001)

```
/simba/po/rpt/porptth02 → 200 (alias porptth02102011)
labels: Mẫu báo cáo | Tiêu đề | Loại | Loại phiếu | Từ tháng | Số kỳ
  | Mã ngoại tệ | VND | Ngoại tệ
default: pLoai=THANG, pMa_ct=PO3, pThang=1, pNam=2026, pSo_ky=1, pMa_nt=VND
submit tháng 1/2026 → "232 dòng dữ liệu", errorMessage=null
/po/rpt/porptth02102071 → 200 (PO7) · ...102074 → 200 (PO6)
/po/rpt/porptth02102077 → 200 (PO4) · ...102080 → 200 (PO5)
```

### Ghi chú

- 4 alias PO7/PO6/PO4/PO5 trả 0 dòng ở cty 001 vì **không có dữ liệu** các loại
  phiếu đó (không phải lỗi code) — pMa_ct đúng.
- `pNam` mặc định năm hiện tại (ảnh 2026).
