# Task 324: GlRptBctc02

## Nhom: GL (So cai tong hop)

## Muc tieu
Chuyen doi module BCTC02 (Bang can doi ke toan) tu .NET sang PHP Laravel.

## Chi tiet
- **DLL:** GlRptBctc02.dll
- **Assembly Title:** Bang can doi ke toan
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
| ngay_bc | Ngay bao cao |

---

## Form classes

### 1. frmGlRptBctc02
- **Ke thua:** frmReport
- **Chuc nang:** Bang can doi ke toan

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
| SP_GL_RPT_BCTC02_GET | Lay du lieu BCTC02 |

### Parameters reference

```sql
EXEC SP_GL_RPT_BCTC02_GET
    @pMa_cty VARCHAR(50),
    @pQd_cdkt VARCHAR(50) = NULL,
    @pNgay_bc DATETIME
```

---

## Business Logic

### Business Rules

1. **Bang can doi KT**: Hien thi tai san, nguon von tai mot thoi diem
2. **Quyet dinh**: Ap dung qd_cdkt
3. **Drill-down**: Chi tiet theo tai khoan

---

## Mapping PHP

### 1. Report Service

```php
// diepxuan/laravel-simba/src/Services/GL/BCTC02Service.php
namespace Diepxuan\Simba\Services\GL;

class BCTC02Service
{
    public function getReport(array $params): array;
}
```

### 2. Livewire Component

```php
// diepxuan/laravel-catalog/src/Http/Livewire/GL/Baocao/Bctc02.php
namespace Diepxuan\Catalog\Http\Livewire\GL\Baocao;

class Bctc02 extends Component
{
    const MA_CT = 'GL';

    public ?string $qd_cdkt = null;
    public ?Carbon $ngay_bc = null;
    public ?string $ma_nt = null;
}
```

### 3. Views

```
resources/views/catalog/gl/baocao/
├── bctc02.blade.php
└── _bctc02-form.blade.php
```

### 4. Routes

```php
Route::get('/catalog/gl/baocao/bctc02', [Bctc02::class, 'render'])
    ->name('catalog.gl.baocao.bctc02');
```

---

## Dependencies

| Loai | Package | File | Ghi chu |
|------|---------|------|---------|
| Service | laravel-simba | BCTC02Service.php | Chinh |
| Component | laravel-catalog | Bctc02.php | Livewire |

---

## Progress Checklist

- [ ] Phan tich yeu cau & review DLL
- [ ] Tao Report Service
- [ ] Tao Livewire Component
- [ ] Tao Views
- [ ] Them Routes
- [ ] Test bao cao
- [ ] Test drill-down
- [ ] Test export Excel
- [ ] Integration test
---
## Audit Status
- **Ngày audit:** 2026-05-10
- **Kết quả:** PENDING — spec đầy đủ, chưa implement

## Portal implementation status

- **Status:** DONE (component) — `Gl\Rpt\Glrptbctc02` + route `gl.rpt.glrptbctc02`, verify browser 2026-11-25: **146 dòng / 16 cột**
- **Route:** `gl.task.324`


## Portal implementation (2026-11-25)

- **Component:** `Gl\Rpt\Glrptbctc02` (kế thừa `Rpt\AbstractReport`)
- **View:** `gl/rpt/glrptbctc02.blade.php` + filter tương ứng
- **Route:** `gl.rpt.glrptbctc02`
- **Wrapper:** sạch (docs khớp hoàn toàn)

### Verify browser thật

| Kiểm chứng | Kết quả |
|---|---|
| Livewire component | `catalog::gl.rpt.glrptbctc02` render thật |
| Dữ liệu | **146 dòng / 16 cột** |
| Page error | **0** |

---

## Rà soát ảnh SimbaERP + sửa UI (2026-12-27) — task 324

### Ảnh đối chiếu

`simba-docs/images/asia/gl/reports/glrptbctc02-bang-can-doi-ke-toan-{loc,ket-qua}.webp`
+ form gốc `frmGlRptBctc02.cs`.

### Form gốc (ảnh) — 4 field

| # | Nhãn ảnh | Default | Ghi chú |
|---:|---|---|---|
| 1 | **Mẫu báo cáo** | 01 | combo `cboMau_bc` |
| 2 | **Tiêu đề** | "BẢNG CÂN ĐỐI KẾ TOÁN" | `txtTieu_De` |
| 3 | **Kỳ báo cáo** | 31/12/2026 | **1 ô ngày** `txtNgay2` |
| 4 | **Chỉ lên cho các chỉ tiêu có số liệu** | ☐ | checkbox `chkChiTieuCoSoLieu` |

+ nút **KB Công thức** (cmdBS — chưa port, xem KB Công thức plan).

`LoadData()` = (CompanyID, **`CompanyInformations.Qd_cdkt`**, `txtNgay2`,
**`chkChiTieuCoSoLieu.Checked`**, **`MyReportInfo.ma_mau`**) — **5 tham số**.
`pDest` **KHÔNG** có trên form.

### 🔑 `pDest` — ĐÍCH GHI (INSERT `GLFinReportData`)

Từ `OBJECT_DEFINITION`:

```sql
if @pDest = '' or @pDest is null
    SELECT ... FROM #result     -- CHẾ ĐỘ ĐỌC → 94 dòng / 16 cột
else
    insert GLFinReportData (Id, ma_cty, Rep_id, stt, ma_so, tien0, tien, ...)
    select @pDest as id, @pma_cty, 'CDKT', ...   -- CHẾ ĐỘ GHI → 1 dòng / 1 cột
```

→ **`pDest='X'` ⇒ 1 dòng / 1 cột** (không phải kết quả báo cáo).

### 🔑 BUG ĐÃ SỬA

| # | Bug | Chi tiết |
|---:|---|---|
| 1 | **Thiếu Mẫu báo cáo + Tiêu đề** | thêm `pMau`, `pTieu_de` |
| 2 | **Filter dùng tên tham số thô** (pMau, pQd_cdkt, pNgay, pChiTieuCoSoLieu, pDest) | đổi sang **nhãn tiếng Việt theo ảnh** |
| 3 | **`pChiTieuCoSoLieu` textbox** | form gốc `chkChiTieuCoSoLieu.Checked` → đổi sang **checkbox** |
| 4 | **`pDest` hiện trên filter** | không có trên form + nguy hiểm (INSERT) → **ẨN**, mặc định `''` |
| 5 | **Thiếu default** `pQd_cdkt`, `pNgay`, `pMau='01'`, `pChiTieuCoSoLieu='0'` | `initialiseFilters()` lấy `company()->qd_cdkt` |

### Dữ liệu thật (cty 001, `pQd_cdkt='48'`, `pNgay='2026-12-31'`, `pDest=''`, `pMau='01'`)

| `pChiTieuCoSoLieu` | Số dòng / cột |
|---|---:|
| **0** | **94 / 16** |
| 1 | 42 / 16 |
| `pDest='X'` | 1 / 1 (chế độ ghi) |

### Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/gl/rpt/glrptbctc02 → 200
component catalog::gl.rpt.glrptbctc02
labels: Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Chỉ lên cho các chỉ tiêu có số liệu
submit → "94 dòng dữ liệu", errorMessage=null
```
