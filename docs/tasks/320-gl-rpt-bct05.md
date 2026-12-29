# Task 320: GlRptBCT05

**API docs:** [api/320.md](../api/320.md) — READ-ONLY list asGLRptBCT05 (2026-12-28)

## Nhom: GL (So cai tong hop)

## Muc tieu
Chuyen doi module BCT05 (Bao cao LCTT - Phuong phap truc tiep) tu .NET sang PHP Laravel.

## Chi tiet
- **DLL:** GlRptBCT05.dll
- **Assembly Title:** Bao cao luu chuyen tien te theo phuong phap truc tiep
- **Version:** 9.1.0.0
- **Namespace:** `AsiaErp.UserInterface`
- **Company:** Asia Software Development JSC
- **Ma_ct:** GL

## Cau truc du lieu

### Bang tham chieu

| Bang | Mo ta | Relationship |
|------|-------|---------------|
| DMTK | Danh muc tai khoan | Drilldown theo tk |

### Parameters

| Parameter | Mo ta |
|-----------|-------|
| CompanyID | Ma cong ty |
| ngay1, ngay2 | Ngay bat dau/ket thuc |

---

## Form classes

### 1. frmGlRptBCT05
- **Ke thua:** frmReport
- **Chuc nang:** Bao cao LCTT (Direct Method) v05

### Controls

| Control | Type | Mo ta |
|---------|------|-------|
| cboKyBc | ComboBox | Chon ky bao cao |
| txtNgay1, txtNgay2 | AsMaskedTextBox | Ngay bat dau/ket thuc |
| cboMau_bc | ComboBox | Chon mau bao cao |
| txtMa_Nt | AsTextBox | Ma ngoai te |
| optVND, optNt | RadioButton | Tuy chon tien te |
| cmdOk, cmdCancel, cmdExcel | Button | Nut dieu khien |

---

## Stored Procedures

| SP Name | Mo ta |
|---------|-------|
| SP_GL_RPT_BCT05_GET | Lay du lieu BCT05 LCTT |

### Parameters reference

```sql
EXEC SP_GL_RPT_BCT05_GET
    @pMa_cty VARCHAR(50),
    @pNgay1 DATETIME,
    @pNgay2 DATETIME
```

---

## Business Logic

### Business Rules

1. **LCTT Direct**: Phan loai dong tien theo HDKD, dau tu, tai chinh
2. **So sanh ky**: Ky hien tai vs ky truoc
3. **Drill-down**: Chi tiet theo tai khoan

---

## Mapping PHP

### 1. Report Service

```php
// diepxuan/laravel-simba/src/Services/GL/BCT05Service.php
namespace Diepxuan\Simba\Services\GL;

class BCT05Service
{
    public function getReport(array $params): array;
}
```

### 2. Livewire Component

```php
// diepxuan/laravel-catalog/src/Http/Livewire/GL/Baocao/Bct05.php
namespace Diepxuan\Catalog\Http\Livewire\GL\Baocao;

class Bct05 extends Component
{
    const MA_CT = 'GL';

    public ?Carbon $ngay1 = null;
    public ?Carbon $ngay2 = null;
    public ?string $ma_nt = null;
}
```

### 3. Views

```
resources/views/catalog/gl/baocao/
├── bct05.blade.php
└── _bct05-form.blade.php
```

### 4. Routes

```php
Route::get('/catalog/gl/baocao/bct05', [Bct05::class, 'render'])
    ->name('catalog.gl.baocao.bct05');
```

---

## Dependencies

| Loai | Package | File | Ghi chu |
|------|---------|------|---------|
| Service | laravel-simba | BCT05Service.php | Chinh |
| Component | laravel-catalog | Bct05.php | Livewire |

---

## Progress Checklist

- [ ] Phan tich yeu cau & review DLL
- [ ] Tao Report Service
- [ ] Tao Livewire Component
- [ ] Tao Views
- [ ] Them Routes
- [ ] Test bao cao LCTT
- [ ] Test drill-down
- [ ] Test export Excel
- [ ] Integration test
---
## Audit Status
- **Ngày audit:** 2026-05-10
- **Kết quả:** PENDING — spec đầy đủ, chưa implement

## Portal implementation status

- **Status:** DONE — component `Gl\Rpt\Glrptbct05` + route `gl.rpt.glrptbct05`, verify browser 2026-11-25
- **Route:** `gl.rpt.glrptbct05`

## Portal implementation (2026-11-25)

- **Component:** `Gl\Rpt\Glrptbct05` (kế thừa `Rpt\AbstractReport`)
- **View:** `gl/rpt/glrptbct05.blade.php` + filter `gl/rpt/filters/glrptbct05.blade.php`
- **Route:** `gl.rpt.glrptbct05` (auto-registration)
- **SP:** `asGLRptBCT05` qua wrapper `AsGLRptBCT05`
- **Menu:** `02.40.17` — Tờ khai quyết toán thuế TNDN

### Đối chiếu SP

Wrapper **4 tham số**: `pMa_Cty`, `pNgay1`, `pNgay2`, `pMau` (khớp procedures.md).

> DLL `BCT05` không có trong `simba-docs/decompiled/` → không đối chiếu được
> `LoadData()`. Tham số lấy từ wrapper + procedures.md.

### Verify browser thật

| Kiểm chứng | Kết quả |
|---|---|
| `/simba/gl/rpt/glrptbct05` | **HTTP 200**, title "Tờ khai quyết toán thuế TNDN [SimbaERP]" |
| Số field | **3** |
| Submit | SP gọi thành công, không `errorMessage` |
| Page error | **0** |

---

## Rà soát ảnh SimbaERP + sửa UI (2026-12-27) — task 320

### Ảnh đối chiếu

`simba-docs/images/asia/gl/reports/glrptbct05-to-khai-quyet-toan-thue-tndn-{loc,ket-qua,chi-tieu}.webp`.

### Form gốc (ảnh) — 3 field

| # | Nhãn ảnh | Default | Ghi chú |
|---:|---|---|---|
| 1 | **Mẫu báo cáo** | 01 | `cboMau_bc` |
| 2 | **Tiêu đề** | "TỜ KHAI QUYẾT TOÁN THUẾ THU NHẬP DOANH NGHIỆP" | `txtTieu_De` |
| 3 | **Kỳ báo cáo** | 01/12→31/12/2026 | tháng + cặp ngày |

+ nút **KB Công thức** (cmdBS — chưa port).

### 🔑 2 BUG ĐÃ SỬA

| # | Bug | Chi tiết |
|---:|---|---|
| 1 | **Thiếu Tiêu đề** | thêm `pTieu_de` |
| 2 | **Nhãn "Từ ngày"/"Đến ngày"** | ảnh ghi **"Kỳ báo cáo"** (tháng + cặp ngày) → đổi nhãn |

+ default `pNgay1`/`pNgay2` (đầu/cuối tháng), `submit()` cap 300 dòng.

### Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/gl/rpt/glrptbct05 → 200
component catalog::gl.rpt.glrptbct05
labels: Mẫu báo cáo | Tiêu đề | Kỳ báo cáo
default: pNgay1=2026-12-01, pNgay2=2026-12-31
submit → 0 dòng, errorMessage=null
```
