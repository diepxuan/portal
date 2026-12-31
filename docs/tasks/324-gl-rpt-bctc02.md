# Task 324: GlRptBctc02

- **API docs:** [api/324.md](../api/324.md) — READ-ONLY BCTC02 (asGLRptBCTC02) (2026-12-28)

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

## Rà soát ảnh SimbaERP + sửa bug (2026-12-26)

Theo yêu cầu Sếp: đối chiếu `simba-docs/images/asia/gl/reports/glrptbctc02-*.webp`
+ `simba-docs/asia/gl/reports/GLRptBctc02.md` với UI Portal.

### Ảnh SimbaERP đối chiếu

| Ảnh | Nội dung |
|---|---|
| `glrptbctc02-bang-can-doi-ke-toan-loc.webp` | Mẫu báo cáo `1. Bảng cân đối kế toán`, **Tiêu đề `BẢNG CÂN ĐỐI KẾ TOÁN`**, **Kỳ báo cáo = 31/12/2026** (1 ô ngày, KHÔNG dải ngày), checkbox **`Chỉ lên cho các chỉ tiêu có số liệu`**, nút `Thực hiện`, `KB Công thức` |
| `glrptbctc02-bang-can-doi-ke-toan-ket-qua.webp` | tab Kết quả — Stt, Chỉ tiêu, Mã số, Tài khoản, Số cuối kỳ, Số đầu kỳ |

`GLRptBctc02.md` §2.1.2 ghi rõ: `cboKyBc`, `txtNgay1`, `txtMa_Nt`, `optVND`,
`optNt` đều **Visible=false** — chỉ dùng **1 ngày** (`txtNgay2`) + checkbox
`chkChiTieuCoSoLieu`. Báo cáo **không hỗ trợ đa tiền tệ**.

### 🔑 BUG ĐÃ SỬA: `pQd_cdkt` để `null` → SP dùng default `'200'` (SAI chế độ kế toán)

`simba-docs` §3.2 bước 1: tham số [1] = **`CompanyInformations.Qd_cdkt`**
= `syscompany.qd_cdkt` (cty 001 = **`48`**, cty 002 = `48`).

Component cũ để `pQd_cdkt = null` → SP rơi về default `'200'` → **146 dòng**
(chế độ TT 200) thay vì **94 dòng** (chế độ QĐ 48).

| `pQd_cdkt` | pChiTieuCoSoLieu=0 | =1 |
|---|---:|---:|
| **`'48'`** (đúng syscompany) | **94** | **42** |
| `'200'` (default SP) | 146 | 39 |
| `null` (trước khi sửa) | 146 | 39 |
| `''` | 0 | 0 |

**Đã sửa:** component đọc `\CatalogService::company()->qd_cdkt` khi ô trống.

### Giao diện theo ảnh

| # | Field | Portal |
|---|---|---|
| 1 | Mẫu báo cáo | ✅ `pMau` mặc định `01` |
| 2 | Tiêu đề | ✅ `pTieu_de` = `BẢNG CÂN ĐỐI KẾ TOÁN` |
| 3 | Kỳ báo cáo | ✅ `component.timer` — **chỉ lấy `timer['to']`** (1 ngày cuối kỳ) |
| 4 | Chỉ lên cho các chỉ tiêu có số liệu | ✅ checkbox `pChiTieuCoSoLieu` (0/1) |

### Bằng chứng verify browser thật (2026-12-26, cty 001)

```
/simba/gl/rpt/glrptbctc02 → HTTP 200
labels: Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Chỉ lên cho các chỉ tiêu có số liệu
pNgay=2026-12-31, pChiTieuCoSoLieu=0 → "94 dòng dữ liệu"
pNgay=2026-12-31, pChiTieuCoSoLieu=1 → "42 dòng dữ liệu"
cột: # | Stt | Chỉ tiêu | Mã số | Tài khoản | Số cuối kỳ | Số đầu kỳ | TM
```

### Đối chiếu §2.8.2

| # | Hạng mục | Trang chuẩn | Trang này |
|---:|---|---|---|
| 1 | Component render thật | ✅ | ✅ |
| 2 | Route 200 | ✅ | ✅ |
| 3 | Submit đúng kỳ | ✅ | ✅ 94 / 42 dòng |
| 4 | Bộ chọn kỳ | ✅ | ✅ (1 ngày cuối kỳ) |
| 5 | Label cột tiếng Việt | ✅ | ✅ |
| 6 | Sticky header | ✅ | ✅ |
| 7 | Cột `#` | ✅ | ✅ |
| 8 | Màu dòng `bold` | ✅ | ✅ |
| 9 | Click dòng → chi tiết | ✅ | ❌ SP 1 resultset |
| 10 | Định dạng số `vi-VN` | ✅ | ✅ |
| 11 | Số tiền theo loại tiền tệ | ✅ | ❌ báo cáo **chỉ VND** (docs: optNt ẩn) |
| 12 | Xuất Excel | ✅ | ✅ |
| 13 | Empty state | ✅ | ✅ |
| 14 | `errorMessage` | ✅ | ✅ |

### Ghi chú

- `KB Công thức` (cmdBS → `frmGLMauBS01`) **chưa port** — cần task riêng.
- **2 mẫu** `sysReportInfo` (`01` + `02`) + `09` = `asGLRptBCTC02_CheckSL` (chưa port).
