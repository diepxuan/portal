# Task 230: INRptBKX04

## Nhom: IN (Inventory - Ton kho)

## Muc tieu
Chuyen doi chuc nang bang ke phieu xuat tu .NET sang PHP Laravel.

## Chi tiet
- **DLL:** INRptBKX04.dll
- **Chuc nang:** Bang ke phieu xuat
- **Loai:** Bao cao (Report)
- **Assembly Title:** Bang ke phieu xuat
- **Version:** 14.1.0.0
- **Namespace:** `AsiaErp.UserInterface`
- **Company:** Công ty phần mềm Asia
- **Ma_ct:** IN (Report)

## Tai lieu tham khao
`/root/.openclaw/workspace/projects/SimbaSql/docs/decompiled/asia/INRptBKX04.dll/README.md`

---

## Form classes

### frmINRptBKX04 (Form bao cao)
- **Ke thua:** frmReport
- **Chuc nang:** Xem/in bao cao bang ke phieu xuat

### Filter Controls

| Control | Type | Lookup | Mo ta |
|---------|------|--------|-------|
| txtMa_kho | AsTextBox | MA_KHO | Ma kho |
| txtMa_vt | AsTextBox | MA_VT | Ma vat tu |
| txtMa_nhvt | AsTextBox | MA_NHVT | Ma nhom vat tu |
| txtMa_kh | AsTextBox | MA_KH | Ma khach hang |
| txtMa_BP | AsTextBox | MA_BP | Ma bo phan |
| txtMa_hd | AsTextBox | MA_HD | Ma hop dong |
| txtMa_Phi | AsTextBox | MA_PHI | Ma phi |
| txtMa_SPCT | AsTextBox | MA_SPCT | Ma san pham chi tiet |
| txtMa_lo | AsTextBox | MA_LO | Ma lo |
| txtTK | AsTextBox | TK | Tai khoan |
| txtTK_DU | AsTextBox | TK | TK doi ung |
| txtSo_ct1 | TextBox | - | So chung tu tu |
| txtSo_ct2 | TextBox | - | So chung tu den |
| cboNhom_theo | AsComboBox | - | Nhom theo |
| cboTheo_DVT | AsComboBox | - | Theo don vi tinh |
| cboLoai_phieu | AsComboBox | - | Loai phieu |
| cboLoai_gd | ComboBox | - | Loai giao dich |
| crvReportViewer | CrystalReportViewer | - | Xem bao cao |

---

## Stored Procedures

| SP Name | Mo ta |
|---------|-------|
| SP_IN_RPT_BKX04_GET | Lay du lieu bao cao bang ke phieu xuat |

---

## Business Logic

### Business Rules

1. **Loc du lieu**: Theo khoang ngay va nhieu tieu chi loc
2. **Nhom theo**: Theo kho, nhom VT, KH, bo phan, hop dong, phi, SPCT, lo, TK
3. **Don vi tinh**: Kho, mua, ban
4. **Loai phieu xuat**: Loc theo ma_gd

---

## Mapping PHP

### 1. Livewire Component

```php
// diepxuan/laravel-catalog/src/Http/Livewire/IN/Baocao/BangKePhieuXuat.php
namespace Diepxuan\Catalog\Http\Livewire\IN\Baocao;

class BangKePhieuXuat extends Component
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
    public string $pMa_Tk = '';
    public string $pMa_Tkdu = '';
    public ?Carbon $pNgay1 = null;
    public ?Carbon $pNgay2 = null;
    public int $pNhom_theo = 0;
    public int $pTheo_dvt = 0;
    public string $pLoai_phieu = '';
    public string $pLoai_gd = '';

    public function render(): View
    {
        return view('catalog::in.baocao.bang-ke-phieu-xuat');
    }
}
```

### 2. Views

```
resources/views/catalog/in/baocao/
├── bang-ke-phieu-xuat.blade.php      (Filter form)
└── bang-ke-phieu-xuat-report.blade.php (Report viewer)
```

### 3. Routes

```php
Route::prefix('catalog/in/baocao')
    ->name('catalog.in.baocao.')
    ->group(function () {
        Route::get('/bang-ke-phieu-xuat', [BangKePhieuXuat::class, 'render'])
            ->name('bang-ke-phieu-xuat');
    });
```

---

## Dependencies

| Loai | Package | File | Ghi chu |
|------|---------|------|---------|
| Component | laravel-catalog | BangKePhieuXuat.php | Filter form |
| SP | laravel-simba | AsINRptBKX04.php | Data source |
| View | laravel-catalog | bang-ke-phieu-xuat.blade.php | UI |

---

## Progress Checklist

- [ ] Phan tich yeu cau & review task nay
- [ ] Tao Livewire BangKePhieuXuat (filter form)
- [ ] Tao View filter form
- [ ] Integrate report viewer
- [ ] Them Routes
- [ ] Test report generation
- [ ] Test multi-filter combinations
---
## Audit Status
- **Ngày audit:** 2026-05-10
- **Kết quả:** PENDING — spec đầy đủ, chưa implement

## Portal implementation status

- **Status:** DONE (component) — `In\Rpt\Inrptbkx04` + route `in.rpt.inrptbkx04`, verify browser 2026-11-25: **1 dòng / 31 cột**
- **API docs:** [api/455.md](../api/455.md) — READ-ONLY asINRptBKX04 (2026-12-28)
- **Source:** `docs/project/simba-router-menu-matrix.md`, `SimbaRouteRegistry` / registry tương ứng.
- **Note:** Không code lại route đã có; execute SP/write vẫn chỉ mở khi metadata payload đã audit đủ.


## Portal implementation (2026-11-25)

- **Component:** `In\Rpt\Inrptbkx04` (kế thừa `Rpt\AbstractReport`)
- **Route:** `in.rpt.inrptbkx04`
- **SP:** `asINRptBKX04` — đã bỏ system params (`pSysMsg*`, `ParamDefines`) + biến thể trùng

### Verify browser thật

| Kiểm chứng | Kết quả |
|---|---|
| Livewire component | `catalog::in.rpt.inrptbkx04` render thật |
| Dữ liệu | **1 dòng / 31 cột** |
| Page error | **0** |

---

## Rà soát ảnh SimbaERP + nâng cấp UI (2026-12-26)

Theo yêu cầu Sếp: đối chiếu `simba-docs/images/asia/in/reports/inrptbkx04-*.webp`
với UI Portal.

### Ảnh SimbaERP đối chiếu

Ảnh `inrptbkx04-bang-ke-phieu-xuat-loc.webp` — **21 field**:
Mẫu báo cáo `1. Bảng kê phiếu xuất kho` | Tiêu đề | Kỳ báo cáo (tháng 11 +
01/11/2026–30/11/2026) | **Loại phiếu xuất** | **Loại giao dịch** | **Nhóm theo**
| C/từ từ số – đến số | Mã kho xuất | Mã vật tư | Mã nhóm vật tư | Tài khoản vật tư
| **Tài khoản ĐỨ** | Mã khách hàng | Mã hợp đồng | **S/P công trình** | Mã bộ phận
| Mã phí | Mã lô | **Theo ĐVT** | Mã ngoại tệ + radio VND/Ngoại tệ.

### Việc đã làm

1. **Filter view** viết lại theo đúng thứ tự field ảnh (trước đây label thô:
   `pNgay1`, `pSoct1`, `PMa_nhvt`… — **20 label thô**).
2. **Component** thêm:
   - `pMau = '02'` (sysReportInfo oleh menu 14.20.20), `pTieu_de = 'BẢNG KÊ PHIẾU XUẤT KHO'`
   - `pLoaiNt` radio VND/NT + `updatedPLoaiNt()` khoá ô Mã ngoại tệ
   - `syncTimer()` + `mount()` đồng bộ kỳ từ `component.timer`
   - **`submit()` cắt 300 dòng** — SP trả **4.566 dòng** (~22–27s) → snapshot quá lớn
3. Input dùng component chuẩn: `input-indmkho`, `input-indmvt`, `input-indmnhvt`,
   `input-taikhoan` (×2), `input-bophan`, `input-khachhang`.

### Bằng chứng verify browser thật (2026-12-26, cty 001)

```
/simba/in/rpt/inrptbkx04 → HTTP 200
labels: Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Loại phiếu xuất | Loại giao dịch
  | Nhóm theo | C/từ từ số | Mã kho xuất | Mã vật tư | Mã nhóm vật tư
  | Tài khoản vật tư | Tài khoản ĐỨ | Mã lô | Theo ĐVT | Mã khách hàng
  | Mã hợp đồng | S/P công trình | Mã bộ phận | Mã phí | Mã ngoại tệ | VND | Ngoại tệ

kỳ 2026-11, ptk_vt=331, pMa_kh=CCNHUNGGOI → "1 dòng dữ liệu"
kỳ 2026-11 (không lọc) → "300 dòng dữ liệu" (SP 4.566, cắt 300)
cột: # | Ngày ct | Số ct | Diễn giải | Mã Vt | Tên Vt | ĐVT | Số lượng | Đơn giá | Thành tiền
```

### SP `asINRptBKX04` (21 tham số)

| | |
|---|---:|
| Số dòng (cty 001, kỳ 2026-11, không lọc) | **4.566** |
| Thời gian | ~22–27s |

### Ghi chú

- `sysReportInfo`: 3 menu active (`14.20.20` mau 02, `18.20.20` mau 01,
  `20.30.14` mau 01) — dùng chung SP; task 455/456 là alias CO/FA.
- Kỳ 2026-12 (mặc định) trả 0 dòng → phải đặt kỳ 2026-11 mới thấy dữ liệu.
