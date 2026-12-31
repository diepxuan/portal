# Task 325: GlRptBctc03

- **API docs:** [api/325.md](../api/325.md) — READ-ONLY BCTC03 (asGLRptBCTC03) (2026-12-28)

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

## Rà soát ảnh SimbaERP + sửa bug (2026-12-26)

Theo yêu cầu Sếp: đối chiếu `simba-docs/images/asia/gl/reports/glrptbctc03-*.webp`
+ `simba-docs/asia/gl/reports/GLRptBctc03.md` với UI Portal.

### 🔑 BUG ĐÃ SỬA: `pQd_cdkt = null` → SP trả **0 dòng**

Doc cũ kết luận: *"0 dòng — có thể cần `pQd_cdkt` … Không phải bug code."*
Thực tế **CHÍNH `pQd_cdkt` là nguyên nhân**:

| `pQd_cdkt` | Số dòng (cty 001, kỳ 2026) |
|---|---:|
| **`'48'`** (đúng — `syscompany.qd_cdkt`) | **20** |
| `'200'` (default SP) | 23 |
| `null` (trước khi sửa) | **0** |
| `''` | **0** |

**Đã sửa:** callback `resolveQdCdkt()` — ô nhập tay, trống thì lấy
`\CatalogService::company()->qd_cdkt`.

### Giao diện theo ảnh SimbaERP

Ảnh `glrptbctc03-bao-cao-kqhd-kinh-doanh-loc.webp`:
Mẫu báo cáo `1. Báo cáo kết quả hoạt động kinh doanh` | Tiêu đề
`BÁO CÁO KẾT QUẢ HOẠT ĐỘNG KINH DOANH` | **Kỳ báo cáo** (tháng + dải ngày
01/01/2026–31/01/2026) | **Kỳ trước** (tháng + dải ngày 01/01/2025–31/01/2025)
| Mã bộ phận | Mã ngoại tệ + radio VND/Ngoại tệ | nút `Thực hiện` + `KB Công thức`.

| # | Field | Portal |
|---|---|---|
| 1 | Mẫu báo cáo | ✅ `pMau` mặc định `01` |
| 2 | Tiêu đề | ✅ `pTieu_de` |
| 3 | Kỳ báo cáo | ✅ `pNgay_Ct1` / `pNgay_Ct2` + `syncTimer()` |
| 4 | **Kỳ trước** | ✅ `pNgay_Ct01` / `pNgay_Ct02` (auto = kỳ này **lùi 1 năm**) |
| 5 | Mã bộ phận | ✅ `input-bophan` |
| 6 | Mã ngoại tệ + radio VND/NT | ✅ `pMa_Nt` + `pLoaiNt` |

### Bằng chứng verify browser thật (2026-12-26, cty 001)

```
/simba/gl/rpt/glrptbctc03 → HTTP 200
labels: Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Kỳ trước | Mã bộ phận
        | Mã ngoại tệ | VND | Ngoại tệ
kỳ mặc định từ timer: 2026-12-01..2026-12-31 (kỳ trước: 2025-12-01..2025-12-31)
submit → "20 dòng dữ liệu" (trước khi sửa: 0 dòng)
```

### Đối chiếu §2.8.2

| # | Hạng mục | Trang chuẩn | Trang này |
|---:|---|---|---|
| 1 | Component render thật | ✅ | ✅ |
| 2 | Route 200 | ✅ | ✅ |
| 3 | Submit đúng kỳ | ✅ | ✅ **20 dòng** |
| 4 | Bộ chọn kỳ | ✅ | ✅ (kỳ + kỳ trước) |
| 5 | Label cột tiếng Việt | ✅ | ✅ |
| 6 | Sticky header | ✅ | ✅ |
| 7 | Cột `#` | ✅ | ✅ |
| 8 | Màu dòng `bold` | ✅ | ✅ |
| 9 | Click dòng → chi tiết | ✅ | ❌ SP 1 resultset |
| 10 | Định dạng số `vi-VN` | ✅ | ✅ |
| 11 | Số tiền theo loại tiền tệ | ✅ | ✅ radio VND/NT |
| 12 | Xuất Excel | ✅ | ✅ |
| 13 | Empty state | ✅ | ✅ |
| 14 | `errorMessage` | ✅ | ✅ |

### Ghi chú

- `KB Công thức` (cmdBS) chưa port.
- Cùng bug `pQd_cdkt` với **task 324 (BCTC02)** — đã sửa PR #564.
