# Task 076: PORptTH01

- **API docs:** [api/076.md](../api/076.md) — READ-ONLY tổng hợp mua hàng TH01 (2026-12-28)

## Nhom: PO (Purchase Order - Don hang mua)

## Muc tieu
Chuyen doi chuc nang bao cao tong hop mua hang 01 tu .NET sang PHP Laravel, dat ket qua tuong duong bao cao tong hop mua hang theo nhieu tieu chi.

## Chi tiet
- **DLL:** PORptTH01.dll
- **Chuc nang:** Bao cao tong hop mua hang 01
- **Loai:** Report (RPT)
- **Assembly Title:** Bao cao tong hop mua hang 01
- **Version:** 9.1.0.0
- **Namespace:** `AsiaERP.UserInterface`
- **Company:** Asia Software Development JSC
- **Ma_ct:** PORptTH01

## Tai lieu tham khao
`/root/.openclaw/workspace/projects/SimbaSql/docs/decompiled/asia/PORptTH01.dll/README.md`

---

## Cau truc du lieu

### Bang lien quan

| Bang | Mo ta | Relationship |
|------|-------|---------------|
| POMH | Phieu mua hang | Header chung tu |
| POMHCT | Chi tiet phieu mua | Detail chung tu |
| DMNCC | Danh muc nha cung cap | FK ma_ncc |
| DMVAT TU | Danh muc vat tu | FK ma_vt |
| DMKHO | Danh muc kho | FK ma_kho |
| DMHD | Danh muc hop dong | FK ma_hd |
| DMHTTT | Hinh thuc thanh toan | FK ma_httt |

### Table Navigation

| Bang | Mo ta |
|------|-------|
| POMH | Lay danh sach chung tu |
| POMHCT | Lay chi tiet chung tu |

---

## Form classes

### frmPORptTH01 (Form bao cao)
- **Ke thua:** frmReport
- **Chuc nang:** Tong hop mua hang theo nhieu tieu chi

### Filter Controls

| Control | Type | Lookup | Mo ta |
|---------|------|--------|-------|
| cboLoaiPhieu | ComboBox | asSIGetDmSo_ct | Loai phieu |
| cboTrang_Thai | ComboBox | - | Trang thai |
| cboMau_bc | ComboBox | - | Mau bao cao |
| txtMA_DKTT | AsTextBox | MA_TT_PO | Dieu khoan TT |
| txtMA_HTTT | AsTextBox | MA_HTTT | Hinh thuc TT |
| txtMaLo | AsTextBox | MA_LO | Lo |
| txtMa_nhhd | AsTextBox | MA_NHHD | Nhom HD |
| txtMa_vtri | AsTextBox | MA_VITRI | Vi tri |
| txtMa_kho | AsTextBox | MA_KHO | Kho |
| txtMa_nh_vt | AsTextBox | MA_NHVT | Nhom VT |
| txtMa_vt | AsTextBox | MA_VT | Vat tu |
| txtMa_hd | AsTextBox | MA_HD | Hop dong |
| txtMa_nh_ncc | AsTextBox | MA_NHKH | Nhom NCC |
| txtMa_ncc | AsTextBox | MA_NCC (isncc=1) | NCC |
| txtMa_spct | AsTextBox | MA_SPCT | SPCT |
| txtMaPhi | AsTextBox | MA_PHI | Phi |
| txtPl_ncc1 | AsTextBox | MA_PLKH (loai=1) | PL NCC 1 |
| txtPl_ncc2 | AsTextBox | MA_PLKH (loai=2) | PL NCC 2 |
| txtPl_ncc3 | AsTextBox | MA_PLKH (loai=3) | PL NCC 3 |
| txtMa_Plvt1 | AsTextBox | MA_PLVT (loai=1) | PL VT 1 |
| txtMa_Plvt2 | AsTextBox | MA_PLVT (loai=2) | PL VT 2 |
| txtMa_plvt3 | AsTextBox | MA_PLVT (loai=3) | PL VT 3 |
| cmdExcel | Button | - | Xuat Excel |
| cmdPrint | Button | - | In bao cao |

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
| SP_PO_RPTTH01_GET | Lay du lieu bao cao |
| SP_PO_RPTTH01_FIND | Tim kiem bao cao |

### SP_GET (reference)

```sql
EXEC SP_PO_RPTTH01_GET
    @pMa_cty VARCHAR(50) = '001',
    @pLoai_phieu VARCHAR(100) = NULL,
    @pTrang_thai VARCHAR(50) = NULL,
    @pTu_ngay DATETIME = NULL,
    @pDen_ngay DATETIME = NULL,
    @pSo_ct1 VARCHAR(50) = NULL,
    @pSo_ct2 VARCHAR(50) = NULL,
    @pMa_ncc VARCHAR(50) = NULL,
    @pMa_nh_ncc VARCHAR(50) = NULL,
    @pMa_vt VARCHAR(50) = NULL,
    @pMa_nh_vt VARCHAR(50) = NULL,
    @pMa_kho VARCHAR(50) = NULL,
    @pMa_hd VARCHAR(50) = NULL,
    @pMa_httt VARCHAR(50) = NULL,
    @pMa_dktt VARCHAR(50) = NULL,
    @pMa_nt VARCHAR(10) = 'VND'
```

### SP_FIND (reference)

```sql
EXEC SP_PO_RPTTH01_FIND
    @pMa_cty VARCHAR(50) = '001',
    @pSearch NVARCHAR(200) = NULL
```

---

## Business Logic

### Validate Rules

| Rule | Field | Message |
|------|-------|---------|
| Tu_ngay <= Den_ngay | tu_ngay, den_ngay | 'Tu ngay phai nho hon den ngay' |

### Business Rules

1. **Tong hop theo nhieu tieu chi**:
   - NCC, VT, kho, HD...
   - Theo ngay, loai phieu, trang thai

2. **Drill-down (F5)**:
   - Click vao dong -> Chi tiet
   - Truyen tham so: stt_rec, ma_vt, ma_ncc

3. **Xuat bao cao**:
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
// diepxuan/laravel-simba/src/StoredProcedures/PO/AsPOGetRptTH01.php
namespace Diepxuan\Simba\StoredProcedures\PO;

class AsPOGetRptTH01 extends StoredProcedure
{
    protected $procedure = 'SP_PO_RPTTH01_GET';
    protected $params = [
        'pMa_cty',
        'pLoai_phieu',
        'pTrang_thai',
        'pTu_ngay',
        'pDen_ngay',
        'pSo_ct1',
        'pSo_ct2',
        'pMa_ncc',
        'pMa_nh_ncc',
        'pMa_vt',
        'pMa_nh_vt',
        'pMa_kho',
        'pMa_hd',
        'pMa_httt',
        'pMa_dktt',
        'pMa_nt',
    ];
}
```

### 3. Livewire Component

```php
// diepxuan/laravel-catalog/src/Http/Livewire/PO/Report/TonghopMua01.php
namespace Diepxuan\Catalog\Http\Livewire\PO\Report;

class TonghopMua01 extends Component
{
    public ?string $pLoai_phieu = null;
    public ?string $pTrang_thai = null;
    public ?string $pTu_ngay = null;
    public ?string $pDen_ngay = null;
    public ?string $pSo_ct1 = null;
    public ?string $pSo_ct2 = null;
    public ?string $pMa_ncc = null;
    public ?string $pMa_nh_ncc = null;
    public ?string $pMa_vt = null;
    public ?string $pMa_nh_vt = null;
    public ?string $pMa_kho = null;
    public ?string $pMa_hd = null;
    public ?string $pMa_httt = null;
    public ?string $pMa_dktt = null;
    public ?string $pMa_lo = null;
    public ?string $pMa_vtri = null;
    public ?string $pMa_nhhd = null;
    public ?string $pMa_phi = null;
    public ?string $pMa_spct = null;
    public ?string $pMau_bc = null;
    public ?string $pMa_nt = 'VND';

    public Collection $pData;
    public array $pColumns = [];

    protected $rules = [
        'pTu_ngay' => 'nullable|date',
        'pDen_ngay' => 'nullable|date|after_or_equal:pTu_ngay',
    ];

    public function mount(): void
    {
        $this->pData = collect([]);
        $this->pColumns = ['stt_rec', 'so_ct', 'ngay_ct', 'ma_ncc', 'ten_ncc', 't_tien', 't_thue', 't_tt'];
    }

    public function loadData(): void
    {
        $result = AsPOGetRptTH01::run([
            'pMa_cty' => '001',
            'pLoai_phieu' => $this->pLoai_phieu,
            'pTrang_thai' => $this->pTrang_thai,
            'pTu_ngay' => $this->pTu_ngay,
            'pDen_ngay' => $this->pDen_ngay,
            'pSo_ct1' => $this->pSo_ct1,
            'pSo_ct2' => $this->pSo_ct2,
            'pMa_ncc' => $this->pMa_ncc,
            'pMa_nh_ncc' => $this->pMa_nh_ncc,
            'pMa_vt' => $this->pMa_vt,
            'pMa_nh_vt' => $this->pMa_nh_vt,
            'pMa_kho' => $this->pMa_kho,
            'pMa_hd' => $this->pMa_hd,
            'pMa_httt' => $this->pMa_httt,
            'pMa_dktt' => $this->pMa_dktt,
            'pMa_nt' => $this->pMa_nt,
        ]);
        $this->pData = collect($result);
    }

    public function drilldown(string $sttRec): RedirectResponse
    {
        return redirect()->route('catalog.po.report.tonghopf5', [
            'stt_rec' => $sttRec,
        ]);
    }

    public function exportExcel(): void
    {
        // Xuat Excel
    }

    public function render(): View
    {
        return view('catalog::po.report.tonghopmua01');
    }
}
```

### 4. Views

```
resources/views/catalog/po/report/
├── tonghopmua01.blade.php
└── _tonghopmua01-row.blade.php
```

### 5. Routes

```php
Route::prefix('catalog/po/report')
    ->name('catalog.po.report.')
    ->group(function () {
        Route::get('/tong-hop-mua-01', [TonghopMua01::class, 'render'])
            ->name('tonghopmua01');
        Route::get('/tong-hop-mua-01/export', [TonghopMua01::class, 'exportExcel'])
            ->name('tonghopmua01.export');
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
| Model | laravel-simba | DMKHO.php | Kho |
| Model | laravel-simba | DMHD.php | Hop dong |
| Model | laravel-simba | DMHTTT.php | Hinh thuc TT |
| SP | laravel-simba | AsPOGetRptTH01.php | Get report data |
| Component | laravel-catalog | TonghopMua01.php | Form bao cao |
| Component | laravel-catalog | TonghopF5.php | Drill-down form |

---

## Progress Checklist

- [ ] Phan tich yeu cau & review task nay
- [ ] Tao Stored Procedure classes (Get, Find)
- [ ] Tao Model POMH, POMHCT
- [ ] Tao Livewire TonghopMua01
- [ ] Tao Views
- [ ] Them Routes
- [ ] Test xem bao cao
- [ ] Test drill-down (F5)
- [ ] Test xuat Excel
---
## Audit Status
- **Ngày audit:** 2026-05-10
- **Kết quả:** PENDING — spec đầy đủ, chưa implement

## Portal implementation status

- **Status:** DONE (component) — `Po\Rpt\Porptth01` + route `po.rpt.porptth01`, verify browser 2026-11-25: **0 dòng**, không lỗi
- **Source:** `docs/project/simba-router-menu-matrix.md`, `SimbaRouteRegistry` / registry tương ứng.
- **Note:** Không code lại route đã có; execute SP/write vẫn chỉ mở khi metadata payload đã audit đủ.


## Portal implementation (2026-11-25)

- **Component:** `Po\Rpt\Porptth01` (kế thừa `Rpt\AbstractReport`)
- **View:** `po/rpt/porptth01.blade.php` + filter tương ứng
- **Route:** `po.rpt.porptth01`
- **SP:** `asPORptTH01` — **13 tham số** (sau khi loại bỏ)

### 🐛 Bug wrapper — 2 tầng lỗi

**Tầng 1: thừa system params** — `pSysMsg1`, `ParamDefines` + biến thể trùng tên.

**Tầng 2: FORM GỐC gửi tham số SP KHÔNG NHẬN** — 9 tham số ma:

`pMa_ncc`, `pMa_nh_ncc`, `pPl_ncc2`, `pPl_ncc3`, `pMa_vtri`, `pMa_loai`,
`pMaLo`, `pMaPhi`, `pMA_DKTT`, `pCT1`, `pCT2`

→ Mỗi lần SP báo `@pX is not a parameter`, bỏ đúng `pX`, lặp lại.

**Kết quả: 13 tham số đúng** — SP không còn lỗi.

### 🔑 Phương pháp hiệu quả: vòng lặp tự động

```
submit → đọc log → lấy "@pX is not a parameter" → bỏ pX → lặp
```

Sau ~9 vòng là ra bộ tham số đúng. **Nhanh hơn nhiều so với đoán.**

### Verify browser thật

| Kiểm chứng | Kết quả |
|---|---|
| Livewire component | `catalog::po.rpt.porptth01` render thật |
| Submit | **0 dòng**, không `errorMessage` |
| Page error | **0** |

### ⚠️ 0 dòng — module PO không có dữ liệu

Nhất quán với các task PO khác. **Không phải bug code.**

---

## Rà soát ảnh SimbaERP + form gốc + sửa bug (2026-12-26)

### Nguồn đối chiếu

- Ảnh `simba-docs/images/asia/po/reports/porptth01-tong-hop-mua-hang.webp`
- Form gốc `simba-docs/decompiled/asia/PORptTH01.dll/AsiaERP.UserInterface/frmPORptTH01.cs`
  (`LoadData()` dòng 2381 — 25 tham số đúng thứ tự SP)

### 🔑 BUG ĐÃ SỬA: wrapper gửi **13/25**, component tên sai 22 property

SP `asPORptTH01` có **25 tham số**:

```
@pMa_cty, @pNgay1, @pNgay2, @pMa_kh, @pMa_nhkh, @pMa_plkh1, @pMa_plkh2,
@pMa_plkh3, @pMa_hd, @pMa_kho, @pMa_vitri, @pMa_vt, @pMa_nhvt, @pMa_NT,
@pMa_ct, @pTrang_thai, @pMa_nhhd, @pMa_plvt1, @pMa_plvt2, @pMa_plvt3,
@pMa_lo, @pMa_Phi, @pMa_httt, @pMa_TT, @pMa_spct
```

| Vấn đề | Chi tiết |
|---|---|
| Wrapper `AsPORptTH01` | gửi **13/25** — thiếu `pMa_kh, pMa_nhkh, pMa_plkh1..3, pMa_vitri, pMa_nhvt, pMa_ct, pTrang_thai, pMa_lo, pMa_Phi, pMa_httt, pMa_TT` |
| Component props | 17 property **tên sai**: `pMa_ncc` (SP: `pMa_kh`), `pPl_ncc1` (`pMa_plkh1`), `pMa_nh_vt` (`pMa_nhvt`), `pMA_HTTT` (`pMa_httt`)… |
| Filter bind | 22 property **không tồn tại** (bug im lặng) |

→ **Đã sửa:** wrapper gửi đủ 25 (nhận cả tên cũ lẫn tên SP); component khai báo
đủ 22 property đúng tên SP; payload gửi đủ 25 tham số.

### Giao diện theo ảnh + form gốc (22 field)

| # | Field | Portal |
|---|---|---|
| 1 | Mẫu báo cáo | ✅ `pMau` = `04` (sysReportInfo menu 10.20.08) |
| 2 | Tiêu đề | ✅ `pTieu_de` = `TỔNG HỢP HÓA ĐƠN MUA HÀNG TRONG NƯỚC` |
| 3 | Kỳ báo cáo | ✅ `component.timer` + `syncTimer()` |
| 4 | **Loại phiếu** | ✅ select `pMa_ct` (Tất cả / PO1–PO6); form gốc `cboLoaiPhieu` |
| 5 | Mã nhà cung cấp | ✅ `input-khachhang mode="nhacungcap"` |
| 6-8 | P loại NCC1/2/3 | ✅ `pMa_plkh1/2/3` |
| 9-10 | Mã hợp đồng · Nhóm hợp đồng | ✅ `pMa_hd` · `pMa_nhhd` |
| 11 | Hình thức TT | ✅ `input-httt module-id="PO"` |
| 12 | **Điều khoản TT** | ✅ `pMa_TT` (form gốc `lblDkTT`) |
| 13-14 | Mã kho · Mã lô | ✅ `input-indmkho` · `pMa_lo` |
| 15 | **Mã vị trí** | ✅ `pMa_vitri` (form gốc `lblMa_vitri`) |
| 16-17 | Mã phí · Mã SPCT | ✅ `pMa_Phi` · `pMa_spct` |
| 18-19 | Mã vật tư · Mã nhóm vật tư | ✅ `input-indmvt` · `input-indmnhvt` |
| 20 | Mã ngoại tệ + radio VND/NT | ✅ `pMa_Nt` + `pLoaiNt` |

### 🔑 BUG PHỤ: alias class 500 — `Type of ...::$pMa_ct must be string`

Alias `Porptth01102008/…` (5 file) redeclare `public ?string $pMa_ct` trong khi
base class khai báo `public string $pMa_ct` → **PHP fatal** (trang 500, không phải
bug DB). Đã đổi `pMa_ct`/`pMau` sang `?string` trong base class; alias cũng khai
báo `pMau` (04..08) đúng `sysReportInfo.ma_mau`.

### Bằng chứng verify browser thật (2026-12-26, cty 001)

```
/simba/po/rpt/porptth01 → HTTP 200 (comp catalog::po.rpt.porptth01102008,
                                     pMa_ct=PO3 từ alias, pMau=04)
labels (22): Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Loại phiếu | Mã nhà cung cấp
  | P loại NCC1..3 | Mã hợp đồng | Nhóm hợp đồng | Hình thức TT | Điều khoản TT
  | Mã kho | Mã lô | Mã vị trí | Mã phí | Mã SPCT | Mã vật tư | Mã nhóm vật tư
  | Mã ngoại tệ | VND | Ngoại tệ
submit kỳ 2026-01-01..2026-01-31 → "164 dòng dữ liệu"
```

### Ghi chú

- Trước đây doc ghi 0 dòng (do wrapper thiếu tham số + chọn kỳ không có dữ liệu).
- Bug wrapper thiếu tham số thứ 7 (sau `AsGLRptTH01`, `AsCORptGt01/02/03`,
  `AsGLRptBCTCCDTf03A`, `AsPORptBCPT03`).
