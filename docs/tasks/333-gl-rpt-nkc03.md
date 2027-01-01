# Task 333: GlRptNkc03

- **API docs:** [api/333.md](../api/333.md) — READ-ONLY NKC03 Glrptnkc03022508 (2026-12-28)

## Nhom: GL (So cai tong hop)

## Muc tieu
Chuyen doi module Nkc03 (So nhat ky thu tien) tu .NET sang PHP Laravel.

## Chi tiet
- **DLL:** GlRptNkc03.dll
- **Assembly Title:** So nhat ky thu tien
- **Version:** 9.1.0.0
- **Namespace:** `AsiaErp.UserInterface`
- **Company:** Asia Software Development JSC
- **Ma_ct:** GL

## Cau truc du lieu

### Bang tham chieu

| Bang | Mo ta | Relationship |
|------|-------|---------------|
| DMTK | Danh muc tai khoan | Drilldown theo ds_tk_no, ds_tk_co |
| DMBP | Danh muc bo phan | Loc theo ma_bp |

### Parameters

| Parameter | Mo ta |
|-----------|-------|
| CompanyID | Ma cong ty |
| ngay1, ngay2 | Ngay bat dau/ket thuc |
| ds_tk_no | Danh sach TK no |
| ds_tk_co | Danh sach TK co |
| ma_bp | Ma bo phan |
| ma_nt | Ma ngoai te |

---

## Form classes

### 1. frmGlRptNkc03
- **Ke thua:** frmReport
- **Chuc nang:** So nhat ky thu tien

### Controls

| Control | Type | Mo ta |
|---------|------|-------|
| txtDs_Tk | AsTextBox | Danh sach TK no (par2) |
| txtDs_Tk_Du | AsTextBox | Danh sach TK co (par3) |
| txtMa_Bp | AsTextBox | Ma bo phan (par4) |
| cboKyBc | ComboBox | Chon ky bao cao |
| txtNgay1, txtNgay2 | AsMaskedTextBox | Ngay bat dau/ket thuc |
| cboMau_bc | ComboBox | Chon mau bao cao |
| txtMa_Nt | AsTextBox | Ma ngoai te |
| cmdOk, cmdCancel, cmdExcel | Button | Nut dieu khien |

---

## Stored Procedures

| SP Name | Mo ta |
|---------|-------|
| SP_GL_RPT_NKC03_GET | Lay du lieu so nhat ky thu tien |

### Parameters reference

```sql
EXEC SP_GL_RPT_NKC03_GET
    @pMa_cty VARCHAR(50),
    @pNgay1 DATETIME,
    @pNgay2 DATETIME,
    @pDs_tk_no VARCHAR(500) = NULL,
    @pDs_tk_co VARCHAR(500) = NULL,
    @pMa_bp VARCHAR(50) = NULL,
    @pMa_nt VARCHAR(50) = NULL
```

---

## Business Logic

### Business Rules

1. **So NK thu tien**: Hien thi cac CT thu tien theo ds_tk
2. **Loc theo ds_tk**: No/co theo danh sach TK
3. **Loc theo BP**: Theo ma_bo_phan

---

## Mapping PHP

### 1. Report Service

```php
// diepxuan/laravel-simba/src/Services/GL/NKC03Service.php
namespace Diepxuan\Simba\Services\GL;

class NKC03Service
{
    public function getReport(array $params): array;
}
```

### 2. Livewire Component

```php
// diepxuan/laravel-catalog/src/Http/Livewire/GL/Socai/Nkc03.php
namespace Diepxuan\Catalog\Http\Livewire\GL\Socai;

class Nkc03 extends Component
{
    const MA_CT = 'GL';

    public ?string $ds_tk_no = null;
    public ?string $ds_tk_co = null;
    public ?string $ma_bp = null;
    public ?Carbon $ngay1 = null;
    public ?Carbon $ngay2 = null;
    public ?string $ma_nt = null;
}
```

### 3. Views

```
resources/views/catalog/gl/socai/
├── nkc03.blade.php
└── _nkc03-form.blade.php
```

### 4. Routes

```php
Route::get('/catalog/gl/socai/nkc03', [Nkc03::class, 'render'])
    ->name('catalog.gl.socai.nkc03');
```

---

## Dependencies

| Loai | Package | File | Ghi chu |
|------|---------|------|---------|
| Service | laravel-simba | NKC03Service.php | Chinh |
| Component | laravel-catalog | Nkc03.php | Livewire |
| Lookup | laravel-simba | DMTK.php | Tai khoan |

---

## Progress Checklist

- [ ] Phan tich yeu cau & review DLL
- [ ] Tao Report Service
- [ ] Tao Livewire Component
- [ ] Tao Views
- [ ] Them Routes
- [ ] Test so NK thu tien
- [ ] Test loc ds_tk
- [ ] Test export Excel
- [ ] Integration test
---
## Audit Status
- **Ngày audit:** 2026-05-10
- **Kết quả:** PENDING — spec đầy đủ, chưa implement

## Portal implementation status

- **Status:** DONE — `Gl\Rpt\Glrptnkc03022508` + route `gl.rpt.glrptnkc03022508`, verify browser 2026-11-25 (**55 dòng, 22 cột**)
- **Route:** `gl.task.333`


## Portal implementation (2026-11-25)

- **Component:** `Gl\Rpt\Glrptnkc03022508` (kế thừa `Rpt\AbstractReport`)
- **View:** `gl/rpt/glrptnkc03022508.blade.php` + filter tương ứng
- **Route:** `gl.rpt.glrptnkc03022508` — **có suffix `022508`**
- **SP:** `asGLRptNKC03` — 7 tham số
- **Menu:** `02.25.08` — "Sổ nhật ký thu tiền"

### ⚠️ Route có suffix + xuất hiện ở 2 module

`GLRptNKC03` xuất hiện ở **4 menu active** thuộc **2 module**:

| MenuID | Module | Title |
|---|---|---|
| `02.25.08` | GL | Sổ nhật ký thu tiền |
| `02.25.11` | GL | Sổ nhật ký chi tiền |
| `04.20.08` | CA | Sổ nhật ký thu tiền |
| `04.20.11` | CA | Sổ nhật ký chi tiền |

→ Route phải có suffix để phân biệt: `glrptnkc03**022508**`, `glrptnkc03**022511**`, `carptnkc03...`

Đây là trường hợp **đặc biệt**: 1 DLL nhưng 2 chức năng khác nhau (thu/chi) × 2 module.

### Đối chiếu tham số

Wrapper `AsGLRptNKC03` — **7 tham số**: `pMa_Cty`, `pNgay_Ct1`, `pNgay_Ct2`,
`pTk_List`, `pTkdu_List`, `pMa_Bp`, `pMa_Nt`

> `procedures.md` **không có** `asGLRptNKC03` (chỉ có `asGLRptNKC031` — báo cáo khác).
> Tham số lấy từ wrapper + kiểm chứng bằng browser.

### Verify browser thật

| Kiểm chứng | Kết quả |
|---|---|
| Livewire component | `catalog::gl.rpt.glrptnkc03022508` render thật |
| Submit | **55 dòng, 22 cột** |
| 22 cột | `bold`, `has_sysmsg`, `ngay_ct`, `ngay_lct`, `so_ct`, ... |
| Page error | **0** |

---

## Rà soát simba-docs ảnh thực tế + nâng cấp UI (2026-12-26)

Theo yêu cầu Sếp: đối chiếu ảnh SimbaERP `simba-docs/images/asia/gl/reports/`
với UI Portal, cập nhật logic.

### Ảnh SimbaERP đối chiếu

| Ảnh | Nội dung |
|---|---|
| `glrptnkc03-so-nhat-ky-thu-tien.webp` | tab Điều kiện lọc — Mẫu báo cáo `1. Sổ nhật ký thu tiền`, Tiêu đề `SỔ NHẬT KÝ THU TIỀN`, Kỳ báo cáo combo Tháng 12 + 01/12–31/12/2026, Ds tài khoản nợ `111,112`, Ds tài khoản có, Mã bộ phận, Mã ngoại tệ + radio VND/Ngoại tệ |
| `glrptnkc03-so-nhat-ky-thu-tien-ket-qua.webp` | tab Kết quả — cột Ngày ghi sổ, Ngày CT, Số CT, Diễn giải, Tk nợ, Tk có, Phát sinh, Mã KH, Tên KH, Mã BP, Mã HĐ, Mã SPCT, Mã khế ước; dòng đầu `Tổng phát sinh` = 469 130 026 |
| `glrptnkc03-so-nhat-ky-chi-tien.webp` | tab Điều kiện lọc — Ds tài khoản **có** `111,112` |
| `glrptnkc03-so-nhat-ky-chi-tien-ket-qua.webp` | tab Kết quả nhật ký chi tiền |

### 🔑 Phát hiện: biến thể CA đã nâng cấp, biến thể GL chưa

| Biến thể | Patern UI | Trạng thái trước |
|---|---|---|
| `Ca\Rpt\Glrptnkc03042008` (04.20.08) | timer + input-taikhoan + input-bophan + radio VND/NT | **đã nâng cấp** (PR #447) |
| `Ca\Rpt\Glrptnkc03042011` (04.20.11) | như trên | **đã nâng cấp** (PR #447) |
| `Gl\Rpt\Glrptnkc03022508` (02.25.08) | 2 ô ngày thường + input text | **thiếu** |
| `Gl\Rpt\Glrptnkc03022511` (02.25.11) | 2 ô ngày thường + input text | **thiếu** |

→ 2 component GL dùng **cùng DLL, cùng SP** nhưng giao diện lạc hậu so với ảnh gốc.

### Việc đã làm

1. **`Gl\Rpt\Glrptnkc03022508`** — nâng cấp theo ảnh + chuẩn CA:
   - thêm `pMau = '01'`, `pTieu_de = 'SỔ NHẬT KÝ THU TIỀN'`, `pLoaiNt = 'VND'`
   - `pTk_List = '111,112'` (Ds TK nợ), `pTkdu_List = ''`
   - `syncTimer()` + `mount()` đồng bộ kỳ từ `component.timer`
   - `updatedPLoaiNt()` khoá/mở ô Mã ngoại tệ
2. **`Gl\Rpt\Glrptnkc03022511`** — tương tự, mặc định `pTkdu_List = '111,112'` (Ds TK có)
3. **2 filter view** viết lại theo thứ tự field ảnh SimbaERP:
   Mẫu báo cáo → Tiêu đề → Kỳ báo cáo (timer) → Ds TK nợ → Ds TK có → Mã bộ phận → Mã ngoại tệ + radio

### Đối chiếu §2.8.2 — 12 hạng mục (trang chuẩn `sorptbk01`)

| # | Hạng mục | Trang chuẩn | Trang này | Ghi chú |
|---:|---|---|---|---|
| 1 | Component render thật | ✅ | ✅ `catalog::gl.rpt.glrptnkc03022508` | |
| 2 | Route 200 | ✅ | ✅ `gl.rpt.glrptnkc03022508` | |
| 3 | Submit dữ liệu đúng kỳ | ✅ | ✅ **128 dòng** (thu) / **13 dòng** (chi) | kỳ 2026-12 |
| 4 | Bộ chọn kỳ (`component.timer`) | ✅ | ✅ thêm mới | |
| 5 | **Label cột tiếng Việt** | ✅ | ✅ `Ngày ghi sổ, Ngày CT, Số CT, Diễn giải, Tk nợ, Tk có, Phát sinh, Mã KH, Tên KH, Mã BP, Mã HĐ, Mã SPCT, Mã khế ước` | |
| 6 | Sticky header | ✅ | ✅ `report-shell` | |
| 7 | Cột số thứ tự `#` | ✅ | ✅ | |
| 8 | Màu/nền theo loại dòng | ✅ | ✅ (dòng `bold`) | |
| 9 | Click dòng → panel chi tiết | ✅ | ❌ **lý do:** SP `asGLRptNKC03` chỉ trả 1 resultset | báo cáo 1 bảng |
| 10 | Định dạng số theo `vi-VN` | ✅ | ✅ | |
| 11 | Số tiền theo loại tiền tệ | ✅ | ✅ radio VND/NT + ô Mã ngoại tệ | |
| 12 | Xuất Excel | ✅ | ✅ | |
| 13 | Empty state | ✅ | ✅ | |
| 14 | Hiển thị `errorMessage` | ✅ | ✅ | |

### Bằng chứng verify browser thật (2026-12-26, cty 001)

```
/simba/gl/rpt/glrptnkc03022508 → HTTP 200
component catalog::gl.rpt.glrptnkc03022508
labels: Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Ds tài khoản nợ | Ds tài khoản có | Mã bộ phận | Mã ngoại tệ | VND | Ngoại tệ
submit kỳ 2026-12-01..2026-12-31 → 128 dòng dữ liệu
           pTk_List='111,112' (TK nợ), pTkdu_List='' → tiêu đề SỔ NHẬT KÝ THU TIỀN

/simba/gl/rpt/glrptnkc03022511 → HTTP 200
submit kỳ 2026-12-01..2026-12-31 → 13 dòng dữ liệu
           pTk_List='' (TK nợ), pTkdu_List='111,112' (TK có) → tiêu đề SỔ NHẬT KÝ CHI TIỀN
```

### Đối chiếu tham số SP (from OBJECT_DEFINITION)

```sql
@pTk_List   -> g.tk     (cột ra `tk_no`)  = Ds tài khoản NỢ
@pTkdu_List -> g.tk_du  (cột ra `tk_co`)  = Ds tài khoản CÓ
```

| Test | Kết quả |
|---|---:|
| `pTk_List='111'` | 128 dòng (tk_no prefix 111, tk_co 131/511) |
| `pTkdu_List='131'` | 184 dòng (tk_no 111/521, tk_co 131) |

→ Khẳng định mapping trên (docblock CA variant ghi ngược — cần sửa).
