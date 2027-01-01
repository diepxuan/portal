# Task 326: GlRptBctc04

- **API docs:** [api/326.md](../api/326.md) — READ-ONLY lưu chuyển tiền tệ BCTC04 (2026-12-28)

## Nhom: GL (So cai tong hop)

## Muc tieu
Chuyen doi module BCTC04 (Bao cao LCTT - Phuong phap truc tiep) tu .NET sang PHP Laravel.

## Chi tiet
- **DLL:** GlRptBctc04.dll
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
| qd_cdkt | Quyet dinh cong dung |
| ngay1, ngay2 | Ngay ky bao cao |

---

## Form classes

### 1. frmGlRptBctc04
- **Ke thua:** frmReport
- **Chuc nang:** Bao cao LCTT (Direct Method) v04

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
| SP_GL_RPT_BCTC04_GET | Lay du lieu BCTC04 LCTT |

### Parameters reference

```sql
EXEC SP_GL_RPT_BCTC04_GET
    @pMa_cty VARCHAR(50),
    @pQd_cdkt VARCHAR(50) = NULL,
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
// diepxuan/laravel-simba/src/Services/GL/BCTC04Service.php
namespace Diepxuan\Simba\Services\GL;

class BCTC04Service
{
    public function getReport(array $params): array;
}
```

### 2. Livewire Component

```php
// diepxuan/laravel-catalog/src/Http/Livewire/GL/Baocao/Bctc04.php
namespace Diepxuan\Catalog\Http\Livewire\GL\Baocao;

class Bctc04 extends Component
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
├── bctc04.blade.php
└── _bctc04-form.blade.php
```

### 4. Routes

```php
Route::get('/catalog/gl/baocao/bctc04', [Bctc04::class, 'render'])
    ->name('catalog.gl.baocao.bctc04');
```

---

## Dependencies

| Loai | Package | File | Ghi chu |
|------|---------|------|---------|
| Service | laravel-simba | BCTC04Service.php | Chinh |
| Component | laravel-catalog | Bctc04.php | Livewire |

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

- **Status:** DONE (component) — `Gl\Rpt\Glrptbctc04` + route `gl.rpt.glrptbctc04`, verify browser 2026-11-25: **0 dòng**
- **Route:** `gl.task.326`


## Portal implementation (2026-11-25)

- **Component:** `Gl\Rpt\Glrptbctc04` (kế thừa `Rpt\AbstractReport`)
- **View:** `gl/rpt/glrptbctc04.blade.php` + filter tương ứng
- **Route:** `gl.rpt.glrptbctc04`
- **Wrapper:** sạch (docs khớp hoàn toàn)

### ⚠️ 0 dòng — cần tham số mẫu báo cáo

Component render thật, submit không lỗi, nhưng SP trả rỗng.

Báo cáo này cần `pMau` (mẫu báo cáo) và/hoặc `pQd_cdkt` (quyết định chế độ kế toán)
có giá trị cụ thể đúng với cấu hình công ty. Em đã thử để trống — SP trả rỗng.

**Cần:** người dùng quen SimbaERP xác nhận giá trị `pMau`/`pQd_cdkt` đúng.

### Verify browser thật

| Kiểm chứng | Kết quả |
|---|---|
| Livewire component | `catalog::gl.rpt.glrptbctc04` render thật |
| Dữ liệu | **0 dòng** |
| Page error | **0** |

---

## Rà soát ảnh SimbaERP + tìm ra nguyên nhân 0 dòng (2026-12-26)

### Ảnh SimbaERP đối chiếu

Ảnh `glrptbctc04-luu-chuyen-tien-te-truc-tiep-loc.webp`:
Mẫu báo cáo `1. Báo cáo lưu chuyển tiền tệ (pp trực tiếp)`
| Tiêu đề `BÁO CÁO LƯU CHUYỂN TIỀN TỆ`
| **Kỳ báo cáo** (tháng 1 + 01/01–31/01/2026)
| **Kỳ trước** (tháng 1 + 01/01–31/01/2025)
| Mã ngoại tệ + radio VND/Ngoại tệ | nút `Thực hiện` + `KB Công thức`.

### 🔑 ĐÃ TÌM RA NGUYÊN NHÂN "0 DÒNG / >180s" — **`pQd_cdkt` để `null`**

Form gốc `frmGlRptBctc04.cs` `LoadData()` dòng 431:
`arrayList.Add(CompanyInformations.Qd_cdkt)` → **bắt buộc** truyền
`syscompany.qd_cdkt` của công ty (cty 001 = **`48`**; `glmaubctc04.so_qd` = 48/200).

| `pQd_cdkt` | Kết quả |
|---|---|
| `null` / `''` | **0 dòng trong 0s** (không phải chậm!) |
| **`'48'`** (syscompany) | **30 dòng / 20 cột** — **~89s** |
| `'200'` | 30 dòng — **~94s** |

→ **Đã sửa:** `pQd_cdkt` lấy `\CatalogService::company()->qd_cdkt` khi trống
(như engine .NET lấy `CompanyInformations.Qd_cdkt`).

### ⚠️ HIỆU NĂNG

SP `asGLRptBCTC04` thực sự chạy **~89–94s** mỗi kỳ (test 2026-01) — **vẫn chậm**,
chỉ không phải "0 dòng". Cần tối ưu SP ở task riêng (tables `gldmtk` 311 +
`glct` 812.042 + `glcdtk` 1.225, `glmaubctc04` 120).

### Tham số SP — 8/8

`@pMa_Cty, @pQd_cdkt, @pNgay_Ct1, @pNgay_Ct2, @pNgay_Ct01, @pNgay_Ct02, @pMau, @pMa_nt`.

### Giao diện theo ảnh (5 field)

| # | Field | Portal |
|---|---|---|
| 1 | Mẫu báo cáo | ✅ `pMau` = `01` |
| 2 | Tiêu đề | ✅ `pTieu_de` = `BÁO CÁO LƯU CHUYỂN TIỀN TỆ` |
| 3 | **Kỳ báo cáo** | ✅ `pNgay_Ct1` / `pNgay_Ct2` (`component.timer`) |
| 4 | **Kỳ trước** | ✅ `pNgay_Ct01` / `pNgay_Ct02` (mặc định năm trước cùng tháng) |
| 5 | Mã ngoại tệ | ✅ `pMa_nt` + radio VND/Ngoại tệ |

→ Trước đây 7 label thô (`pQd_cdkt`, `pNgay_Ct1/2`, `pNgay_Ct01/02`, `pMau`, `pMa_nt`)
và thiếu timer / Kỳ trước riêng.

### Ghi chú thêm

- `pQd_cdkt` chuyển `?string = null` → `string = ''` (7 property).
- Giữ `pQd_cdkt` lấy từ `syscompany` — không để người dùng nhập tay (đúng ảnh:
  không có ô nhập qd_cdkt).
- `KB Công thức` (cmdBS) chưa port (như BCTC02/03).

### Bằng chứng verify browser thật (2026-12-26, cty 001)

```
/simba/gl/rpt/glrptbctc04 → 200
labels: Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Chọn thời gian | Kỳ trước
  | Mã ngoại tệ | VND | Ngoại tệ
default: pQd_cdkt=48 (syscompany), pNgay_Ct1/2=2026-01-01..2026-01-31,
  pNgay_Ct01/02=2025-01-01..2025-01-31
submit → "30 dòng dữ liệu", errorMessage=null (SP chạy ~89s)
```
