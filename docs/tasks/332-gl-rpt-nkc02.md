# Task 332: GlRptNkc02

- **API docs:** [api/332.md](../api/332.md) — READ-ONLY NKC02 (asGLRptNKC02) (2026-12-28)

## Nhom: GL (So cai tong hop)

## Muc tieu
Chuyen doi module Nkc02 (So nhat ky chung) tu .NET sang PHP Laravel.

## Chi tiet
- **DLL:** GlRptNkc02.dll
- **Assembly Title:** So nhat ky chung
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
| ma_nt | Ma ngoai te |

---

## Form classes

### 1. frmGlRptNkc02
- **Ke thua:** frmReport
- **Chuc nang:** So nhat ky chung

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
| SP_GL_RPT_NKC02_GET | Lay du lieu so nhat ky chung |

### Parameters reference

```sql
EXEC SP_GL_RPT_NKC02_GET
    @pMa_cty VARCHAR(50),
    @pNgay1 DATETIME,
    @pNgay2 DATETIME,
    @pMa_nt VARCHAR(50) = NULL
```

---

## Business Logic

### Business Rules

1. **So NK chung**: Hien thi tat ca CT theo thu tu ngay, so
2. **Drill-down**: Chi tiet theo tai khoan

---

## Mapping PHP

### 1. Report Service

```php
// diepxuan/laravel-simba/src/Services/GL/NKC02Service.php
namespace Diepxuan\Simba\Services\GL;

class NKC02Service
{
    public function getReport(array $params): array;
}
```

### 2. Livewire Component

```php
// diepxuan/laravel-catalog/src/Http/Livewire/GL/Socai/Nkc02.php
namespace Diepxuan\Catalog\Http\Livewire\GL\Socai;

class Nkc02 extends Component
{
    const MA_CT = 'GL';

    public ?Carbon $ngay1 = null;
    public ?Carbon $ngay2 = null;
    public ?string $ma_nt = null;
}
```

### 3. Views

```
resources/views/catalog/gl/socai/
├── nkc02.blade.php
└── _nkc02-form.blade.php
```

### 4. Routes

```php
Route::get('/catalog/gl/socai/nkc02', [Nkc02::class, 'render'])
    ->name('catalog.gl.socai.nkc02');
```

---

## Dependencies

| Loai | Package | File | Ghi chu |
|------|---------|------|---------|
| Service | laravel-simba | NKC02Service.php | Chinh |
| Component | laravel-catalog | Nkc02.php | Livewire |

---

## Progress Checklist

- [ ] Phan tich yeu cau & review DLL
- [ ] Tao Report Service
- [ ] Tao Livewire Component
- [ ] Tao Views
- [ ] Them Routes
- [ ] Test so NK chung
- [ ] Test drill-down
- [ ] Test export Excel
- [ ] Integration test
---
## Audit Status
- **Ngày audit:** 2026-05-10
- **Kết quả:** PENDING — spec đầy đủ, chưa implement

## Portal implementation status

- **Status:** DONE (component) — `Gl\Rpt\Glrptnkc02` + route `gl.rpt.glrptnkc02`, verify browser 2026-11-26: **123 dòng / 24 cột**
- **Route:** `gl.rpt.glrptnkc02`

---

## Rà soát ảnh SimbaERP + sửa bug (2026-12-27)

### Ảnh SimbaERP đối chiếu

Ảnh `glrptnkc02-so-nhat-ky-chung-loc.webp`:
Mẫu báo cáo `1. Sổ nhật ký chung` | Tiêu đề `SỔ NHẬT KÝ CHUNG`
| Kỳ báo cáo (**Cả năm** + 01/01–31/12/2026)
| **Mã ngoại tệ** + radio VND/Ngoại tệ | nút `Thực hiện`.

### ⚠️ BUG ĐÃ SỬA

| # | Bug | Chi tiết |
|---:|---|---|
| 1 | **`pNgay1`/`pNgay2 = null`** | SP trả **1 dòng rỗng** (không phải lỗi) — kỳ cả năm → **31625 dòng** |
| 2 | **thiếu Mẫu báo cáo / Tiêu đề / timer** | ảnh có đủ 4 khối |
| 3 | **thiếu radio VND/Ngoại tệ** | ảnh có radio, form gốc `optVND`/`optNt` |
| 4 | **31.625 dòng không cap** | → cap **300 dòng** cho UI |

**Đã sửa:** `pNgay1/2` `?string = null` → `string = ''`; thêm `pMau`,
`pTieu_de` = `SỔ NHẬT KÝ CHUNG`, `pLoaiNt` radio + `updatedPLoaiNt`, `component.timer`
+ `syncTimer()`, cap 300.

### Tham số SP — 4/4

`@pMa_cty, @pNgay_ct1, @pNgay_ct2, @pMa_Nt` = `LoadData()` (CompanyID,
`txtNgay1`, `txtNgay2`, `txtMa_Nt`).

### Dữ liệu thật (cty 001)

| Kỳ | `pMa_Nt` | Số dòng / cột |
|---|---|---:|
| 2026-01..12 | VND | **31625 / 24** → cap 300 |
| 2026-01..12 | `''` | 31625 |
| 2026-12 | VND | 1087 |
| null | VND | 1 |

### Giao diện theo ảnh (4 field)

| # | Field | Portal |
|---|---|---|
| 1 | Mẫu báo cáo | ✅ `pMau` = `01` |
| 2 | Tiêu đề | ✅ `pTieu_de` = `SỔ NHẬT KÝ CHUNG` |
| 3 | Kỳ báo cáo (Cả năm) | ✅ `component.timer` + `syncTimer()` |
| 4 | **Mã ngoại tệ** + radio | ✅ `pMa_Nt` + `pLoaiNt` VND/Ngoại tệ |

→ Trước đây 3 label thô (`Từ ngày`, `Đến ngày`, `Mã ngoại tệ`).

### Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/gl/rpt/glrptnkc02 → 200
labels: Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Chọn thời gian | Mã ngoại tệ
  | VND | Ngoại tệ
default: pMa_Nt=VND, kỳ 2026-12-01..2026-12-31
submit kỳ 2026-01..12 → "300 dòng dữ liệu" (cap từ 31625), errorMessage=null
```

### Ghi chú

- `pNgay = null` → SP trả **1 dòng rỗng** (khác các report CA/GL khác trả 0 hoặc
  SQL ERROR) — vẫn là bug vì người dùng thấy dòng trống thay vì lỗi.
- Kỳ "Cả năm" trên ảnh = tháng 1..12 → component.timer chọn kỳ; chưa port combo
  "Kỳ báo cáo" (Cả năm/quý/tháng) như ảnh — cần ghi nhận cho task sau.
