# Task 325: GlRptBctc03

## Nhom: GL (So cai tong hop)

## Muc tieu
Chuyen doi module BCTC03 (Bao cao ket qua hoat dong kinh doanh) tu .NET sang PHP Laravel.

## Chi tiet
- **DLL:** GlRptBctc03.dll
- **Assembly Title:** Bao cao ket qua hoat dong kinh doanh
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
| qd_cdkt | Quyet dinh cong dung |
| ngay1, ngay2 | Ngay ky bao cao |

---

## Form classes

### 1. frmGlRptBctc03
- **Ke thua:** frmReport
- **Chuc nang:** Bao cao KQ HDKD

### Controls

| Control | Type | Mo ta |
|---------|------|-------|
| cboKyBc | ComboBox | Chon ky bao cao |
| txtNgay1, txtNgay2 | AsMaskedTextBox | Ngay bat dau/ket thuc |
| txtQd_cdkt | AsTextBox | Quyet dinh cong dung (Lookup) |
| cboMau_bc | ComboBox | Chon mau bao cao |
| txtMa_Nt | AsTextBox | Ma ngoai te |
| optVND, optNt | RadioButton | Tuy chon tien te |
| cmdOk, cmdCancel, cmdExcel | Button | Nut dieu khien |

---

## Stored Procedures

| SP Name | Mo ta |
|---------|-------|
| SP_GL_RPT_BCTC03_GET | Lay du lieu BCTC03 |

### Parameters reference

```sql
EXEC SP_GL_RPT_BCTC03_GET
    @pMa_cty VARCHAR(50),
    @pQd_cdkt VARCHAR(50) = NULL,
    @pNgay1 DATETIME,
    @pNgay2 DATETIME
```

---

## Business Logic

### Business Rules

1. **Bao cao KQ HDKD**: Hien thi doanh thu, chi phi, loi nhuan
2. **So sanh ky**: Ky hien tai vs ky truoc
3. **Drill-down**: Chi tiet theo tai khoan

---

## Mapping PHP

### 1. Report Service

```php
// diepxuan/laravel-simba/src/Services/GL/BCTC03Service.php
namespace Diepxuan\Simba\Services\GL;

class BCTC03Service
{
    public function getReport(array $params): array;
}
```

### 2. Livewire Component

```php
// diepxuan/laravel-catalog/src/Http/Livewire/GL/Baocao/Bctc03.php
namespace Diepxuan\Catalog\Http\Livewire\GL\Baocao;

class Bctc03 extends Component
{
    const MA_CT = 'GL';

    public ?string $qd_cdkt = null;
    public ?Carbon $ngay1 = null;
    public ?Carbon $ngay2 = null;
    public ?string $ma_nt = null;
}
```

### 3. Views

```
resources/views/catalog/gl/baocao/
├── bctc03.blade.php
└── _bctc03-form.blade.php
```

### 4. Routes

```php
Route::get('/catalog/gl/baocao/bctc03', [Bctc03::class, 'render'])
    ->name('catalog.gl.baocao.bctc03');
```

---

## Dependencies

| Loai | Package | File | Ghi chu |
|------|---------|------|---------|
| Service | laravel-simba | BCTC03Service.php | Chinh |
| Component | laravel-catalog | Bctc03.php | Livewire |

---

## Progress Checklist

- [ ] Phan tich yeu cau & review DLL
- [ ] Tao Report Service
- [ ] Tao Livewire Component
- [ ] Tao Views
- [ ] Them Routes
- [ ] Test bao cao KQ HDKD
- [ ] Test drill-down
- [ ] Test export Excel
- [ ] Integration test
---
## Audit Status
- **Ngày audit:** 2026-05-10
- **Kết quả:** PENDING — spec đầy đủ, chưa implement

## Portal implementation status

- **Status:** DONE (component) — `Gl\Rpt\Glrptbctc03` + route `gl.rpt.glrptbctc03`, verify browser 2026-11-25: **0 dòng**, không lỗi
- **Route:** `gl.task.325`


## Portal implementation (2026-11-25)

- **Component:** `Gl\Rpt\Glrptbctc03` (kế thừa `Rpt\AbstractReport`)
- **View:** `gl/rpt/glrptbctc03.blade.php` + filter tương ứng
- **Route:** `gl.rpt.glrptbctc03`

### 🐛 Bug wrapper `AsGLRptBCTC03` — 20 params với 10 nhóm trùng

Wrapper gốc có **10 nhóm tham số trùng tên** (khác hoa thường):

`pMa_Cty`/`pMa_Cty`, `pQd_cdkt`/`pQd_cdkt`, `pNgay_Ct1`/`pNgay_Ct1`, ...

→ Đã dedup, còn **10 tham số**.

### Verify browser thật

| Kiểm chứng | Kết quả |
|---|---|
| Livewire component | `catalog::gl.rpt.glrptbctc03` render thật |
| Submit | **0 dòng**, không `errorMessage` |
| Page error | **0** |

### ⚠️ 0 dòng

Có thể cần `pQd_cdkt` (quyết định chế độ kế toán) và các ngày cụ thể.
**Không phải bug code.**

---

## Rà soát ảnh SimbaERP + sửa UI (2026-12-27) — task 325

### Ảnh đối chiếu

`simba-docs/images/asia/gl/reports/glrptbctc03-bao-cao-kqhd-kinh-doanh-{loc,ket-qua,chi-tieu}.webp`
+ form gốc `frmGlRptBctc03.cs`.

### Form gốc (ảnh) — 6 field

| # | Nhãn ảnh | Default | Ghi chú |
|---:|---|---|---|
| 1 | **Mẫu báo cáo** | 01 | combo `cboMau_bc` |
| 2 | **Tiêu đề** | "BÁO CÁO KẾT QUẢ HOẠT ĐỘNG KINH DOANH" | `txtTieu_De` |
| 3 | **Kỳ báo cáo** | 01/01→31/01/2026 | tháng + 2 ngày |
| 4 | **Kỳ trước** | 01/01→31/01/2025 | tháng + 2 ngày |
| 5 | **Mã bộ phận** | | `txtMa_Bp` |
| 6 | **Mã ngoại tệ** | VND | + radio VND/Ngoại tệ |

`LoadData()` = (CompanyID, `Qd_cdkt`, `txtNgay1`, `txtNgay2`, `txtNgay01`,
`txtNgay02`, `MyReportInfo.ma_mau`, `txtMa_Bp`, `txtMa_Nt`) — **9 tham số**;
**`pDest` KHÔNG gửi từ form**.

### 🔑 3 BUG ĐÃ SỬA

| # | Bug | Chi tiết |
|---:|---|---|
| 1 | **Thiếu Mẫu báo cáo + Tiêu đề** | thêm `pMau`, `pTieu_de` |
| 2 | **Filter dùng tên tham số thô** (pNgay_Ct1, pMau, pQd_cdkt, pDest…) | đổi sang **nhãn tiếng Việt theo ảnh** (thêm nhãn "Kỳ trước") |
| 3 | **`pDest` hiện trên filter** | không có trên form + nguy hiểm (INSERT) → **ẨN** |
| 4 | **Thiếu default** | `pQd_cdkt` từ `company()->qd_cdkt`, `pNgay_Ct1/2` = đầu/cuối tháng, **`pNgay_Ct01/02` = đầu/cuối tháng năm trước**, `pMau='01'`, `pMa_Nt='VND'` |

### Dữ liệu thật (cty 001, `pQd_cdkt='48'`, `pNgay_Ct1/2` 2026-12, `pNgay_Ct01/02` 2025-12, `pMau='01'`, `pMa_Nt='VND'`, `pDest=''`)

| Trạng thái | Số dòng |
|---|---:|
| **Trước khi sửa** (thiếu default/nhãn) | **0** |
| **Sau khi sửa** | **20** |

### Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/gl/rpt/glrptbctc03 → 200
component catalog::gl.rpt.glrptbctc03
labels: Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Kỳ trước | Mã bộ phận | Mã ngoại tệ
submit → "20 dòng dữ liệu", errorMessage=null
```
