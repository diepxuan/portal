# Task 319: GlRptBCT04

**API docs:** [api/319.md](../api/319.md) — READ-ONLY list asGLRptBCT04 (2026-12-28)

## Nhom: GL (So cai tong hop)

## Muc tieu
Chuyen doi module BCT04 (Bao cao LCTT - Phuong phap truc tiep) tu .NET sang PHP Laravel.

## Chi tiet
- **DLL:** GlRptBCT04.dll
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

### 1. frmGlRptBCT04
- **Ke thua:** frmReport
- **Chuc nang:** Bao cao LCTT (Direct Method) v04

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
| SP_GL_RPT_BCT04_GET | Lay du lieu BCT04 LCTT |

### Parameters reference

```sql
EXEC SP_GL_RPT_BCT04_GET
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
// diepxuan/laravel-simba/src/Services/GL/BCT04Service.php
namespace Diepxuan\Simba\Services\GL;

class BCT04Service
{
    public function getReport(array $params): array;
}
```

### 2. Livewire Component

```php
// diepxuan/laravel-catalog/src/Http/Livewire/GL/Baocao/Bct04.php
namespace Diepxuan\Catalog\Http\Livewire\GL\Baocao;

class Bct04 extends Component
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
├── bct04.blade.php
└── _bct04-form.blade.php
```

### 4. Routes

```php
Route::get('/catalog/gl/baocao/bct04', [Bct04::class, 'render'])
    ->name('catalog.gl.baocao.bct04');
```

---

## Dependencies

| Loai | Package | File | Ghi chu |
|------|---------|------|---------|
| Service | laravel-simba | BCT04Service.php | Chinh |
| Component | laravel-catalog | Bct04.php | Livewire |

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

- **Status:** DONE — component `Gl\Rpt\Glrptbct04` + route `gl.rpt.glrptbct04`, verify browser 2026-11-25
- **Route:** `gl.rpt.glrptbct04`

## Portal implementation (2026-11-25)

- **Component:** `Gl\Rpt\Glrptbct04` (kế thừa `Rpt\AbstractReport`)
- **View:** `gl/rpt/glrptbct04.blade.php` + filter `gl/rpt/filters/glrptbct04.blade.php`
- **Route:** `gl.rpt.glrptbct04` (auto-registration)
- **SP:** `asGLRptBCT04` qua wrapper `AsGLRptBCT04`
- **Menu:** `02.40.14` — Tờ khai thuế TNDN tạm tính

### Đối chiếu SP

Wrapper truyền **4 tham số**: `pMa_Cty`, `pNgay1`, `pNgay2`, `pMau`
(khớp `simba-docs/procedures/GL/procedures.md`).

> DLL `BCT04` **không có** trong `simba-docs/decompiled/`, nên tham số lấy từ
> wrapper + procedures.md. Không đối chiếu được `LoadData()` gốc — cần lưu ý
> khi có phản hồi sai số liệu từ người dùng.

### Verify browser thật

| Kiểm chứng | Kết quả |
|---|---|
| `/simba/gl/rpt/glrptbct04` | **HTTP 200**, title "Tờ khai thuế TNDN tạm tính [SimbaERP]" |
| Số field lọc | **3** (Từ ngày, Đến ngày, Mẫu báo cáo) |
| Bấm "Thực hiện" | SP gọi **thành công**, không `errorMessage` |
| Số dòng | **0** |
| Page error | **0** |

---

## Rà soát ảnh SimbaERP + sửa UI (2026-12-27) — task 319

### Ảnh đối chiếu

`simba-docs/images/asia/gl/reports/glrptbct04-to-khai-thue-tndn-tam-tinh-{loc,ket-qua,chi-tieu}.webp`.

### Form gốc (ảnh) — 3 field

| # | Nhãn ảnh | Default | Ghi chú |
|---:|---|---|---|
| 1 | **Mẫu báo cáo** | 01 | `cboMau_bc` |
| 2 | **Tiêu đề** | "TỜ KHAI THUẾ THU NHẬP DOANH NGHIỆP TẠM TÍNH" | `txtTieu_De` |
| 3 | **Kỳ báo cáo** | 01/12→31/12/2026 | tháng + cặp ngày |

+ nút **KB Công thức** (cmdBS — chưa port).

### 🔑 2 BUG ĐÃ SỬA

| # | Bug | Chi tiết |
|---:|---|---|
| 1 | **Thiếu Tiêu đề** | thêm `pTieu_de` (component đã có `pMau`) |
| 2 | **Nhãn "Từ ngày"/"Đến ngày"** | ảnh ghi **"Kỳ báo cáo"** (tháng + cặp ngày) → đổi nhãn |

+ thêm default `pNgay1`/`pNgay2` (đầu/cuối tháng), `submit()` cap 300 dòng.

### Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/gl/rpt/glrptbct04 → 200
component catalog::gl.rpt.glrptbct04
labels: Mẫu báo cáo | Tiêu đề | Kỳ báo cáo
default: pNgay1=2026-12-01, pNgay2=2026-12-31
submit → "28 dòng dữ liệu", errorMessage=null
```
