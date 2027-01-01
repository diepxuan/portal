# Task 303: GLRptCTGS01

- **API docs:** [api/303.md](../api/303.md) — READ-ONLY CTGS01 (asGLRptCTGS01) (2026-12-28)

## Nhom: GL (So cai tong hop)

## Muc tieu
Chuyen doi module Bang ke hoa don, chung tu hang hoa, dich vu mua vao tu .NET sang PHP Laravel.

## Chi tiet
- **DLL:** GLRptCTGS01.dll
- **Assembly Title:** Bang ke hoa don, chung tu hang hoa, dich vu mua vao
- **Version:** 9.1.0.0
- **Namespace:** `AsiaErp.UserInterface`
- **Company:** Asia Software Development JSC
- **Ma_ct:** GL

## Cau truc du lieu

### Bang tham chieu

| Bang | Mo ta | Relationship |
|------|-------|---------------|
| DMKH | Danh muc khach hang | Lookup ma_kh |
| DMVT | Danh muc vat tu | Lookup ma_vt |
| DMHTKK | He thong ke toan | Thong tin ky ke toan |

### Parameters

| Parameter | Mo ta |
|-----------|-------|
| CompanyID | Ma cong ty |
| ngay1, ngay2 | Ngay bat dau/ket thuc |
| so_ct | So chung tu tu/den |
| ma_nt | Ma ngoai te |

---

## Form classes

### 1. frmGLRptCTGS01
- **Ke thua:** frmReport
- **Chuc nang:** Bang ke hoa don, chung tu mua vao

### Controls

| Control | Type | Mo ta |
|---------|------|-------|
| cboKyBc | ComboBox | Chon ky bao cao |
| txtNgay1, txtNgay2 | AsMaskedTextBox | Ngay bat dau/ket thuc |
| txtSo_ct1, txtSo_ct2 | AsTextBox | So chung tu tu/den |
| cboMau_bc | ComboBox | Chon mau bao cao |
| txtMa_Nt | AsTextBox | Ma ngoai te |
| cmdOk, cmdCancel, cmdExcel, cmdModifyReport | Button | Nut dieu khien |
| dgvBC | DataGridView | Luoi hien thi du lieu |

---

## Stored Procedures

| SP Name | Mo ta |
|---------|-------|
| SP_GL_RPT_CTGS01_GET | Lay du lieu bang ke mua vao |

### Parameters reference

```sql
EXEC SP_GL_RPT_CTGS01_GET
    @pMa_cty VARCHAR(50),
    @pNgay1 DATETIME,
    @pNgay2 DATETIME,
    @pSo_ct1 VARCHAR(50) = NULL,
    @pSo_ct2 VARCHAR(50) = NULL,
    @pMa_nt VARCHAR(50) = NULL
```

---

## Business Logic

### Business Rules

1. **Bang ke mua vao**: Hien thi chi tiet cac chung tu mua hang
2. **Loc theo ngay**: Theo ngay chung tu
3. **Loc theo so CT**: Theo so chung tu tu/den
4. **Ngoai te**: Hien thi theo ma_nt

---

## Mapping PHP

### 1. Report Service

```php
// diepxuan/laravel-simba/src/Services/GL/CTGS01Service.php
namespace Diepxuan\Simba\Services\GL;

class CTGS01Service
{
    public function getReport(array $params): array;
}
```

### 2. Livewire Component

```php
// diepxuan/laravel-catalog/src/Http/Livewire/GL/Baocao/Ctgs01.php
namespace Diepxuan\Catalog\Http\Livewire\GL\Baocao;

class Ctgs01 extends Component
{
    const MA_CT = 'GL';

    public ?Carbon $ngay1 = null;
    public ?Carbon $ngay2 = null;
    public ?string $so_ct1 = null;
    public ?string $so_ct2 = null;
    public ?string $ma_nt = null;
}
```

### 3. Views

```
resources/views/catalog/gl/baocao/
├── ctgs01.blade.php
└── _ctgs01-form.blade.php
```

### 4. Routes

```php
Route::get('/catalog/gl/baocao/ctgs01', [Ctgs01::class, 'render'])
    ->name('catalog.gl.baocao.ctgs01');
```

---

## Dependencies

| Loai | Package | File | Ghi chu |
|------|---------|------|---------|
| Service | laravel-simba | CTGS01Service.php | Chinh |
| Component | laravel-catalog | Ctgs01.php | Livewire |
| Lookup | laravel-simba | DMKH.php | Khach hang |
| Lookup | laravel-simba | DMVT.php | Vat tu |

---

## Progress Checklist

- [ ] Phan tich yeu cau & review DLL
- [ ] Tao Report Service
- [ ] Tao Livewire Component
- [ ] Tao Views
- [ ] Them Routes
- [ ] Test bao cao
- [ ] Test loc so CT
- [ ] Test export Excel
- [ ] Integration test
---
## Audit Status
- **Ngày audit:** 2026-05-10
- **Kết quả:** PENDING — spec đầy đủ, chưa implement

## Portal implementation status

- **Status:** DONE (component) — `Gl\Rpt\Glrptctgs01` + route `gl.rpt.glrptctgs01`; verify browser 2026-11-25: component render thật, **0 dòng** (công ty 001 không dùng sổ đăng ký CTGS)
- **Source:** `docs/project/simba-router-menu-matrix.md`, `SimbaRouteRegistry` / registry tương ứng.
- **Note:** Không code lại route đã có; execute SP/write vẫn chỉ mở khi metadata payload đã audit đủ.


## Portal implementation (2026-11-25)

- **Component:** `Gl\Rpt\Glrptctgs01` (kế thừa `Rpt\AbstractReport`)
- **View:** `gl/rpt/glrptctgs01.blade.php` + filter `gl/rpt/filters/glrptctgs01.blade.php`
- **Route:** `gl.rpt.glrptctgs01`
- **SP:** `asGLRptCTGS01` — **3 tham số**: `pMa_cty`, `pNgay_ct1`, `pNgay_ct2`
- **Menu:** `02.20.11` — "Sổ đăng ký chứng từ ghi sổ"

### Đối chiếu 3 nguồn — khớp

| Nguồn | Tham số |
|---|---|
| `procedures.md` | pMa_cty, pNgay_ct1, pNgay_ct2 |
| Wrapper `AsGLRptCTGS01` | giống hệt |
| Component payload | giống hệt |

→ Không cần sửa wrapper.

### Verify browser thật

| Kiểm chứng | Kết quả |
|---|---|
| Livewire component | `catalog::gl.rpt.glrptctgs01` **render thật** |
| Tab + nút Thực hiện | có |
| Submit 2026/2024/2020/2015 | **0 dòng**, không `errorMessage` |
| Submit dải rộng 2000-2030 | **0 dòng** |
| Page error | **0** |

### Vì sao 0 dòng — KHÔNG phải bug

`asGLRptCTGS01` trả rỗng vì **công ty 001 không dùng hình thức kế toán
"Chứng từ ghi sổ"**. Báo cáo này chỉ có dữ liệu với doanh nghiệp áp dụng
hình thức CTGS (Sổ đăng ký chứng từ ghi sổ).

Đối chiếu: `asGLRptNKC02` (Sổ nhật ký chung) **có 109 dòng** — xác nhận
công ty 001 dùng hình thức Nhật ký chung.

> Component đã đúng, wrapper đã đúng. Khi có công ty dùng CTGS thì báo cáo
> sẽ tự có dữ liệu.

---

## Rà soát ảnh SimbaERP + sửa bug (2026-12-27)

### Ảnh SimbaERP đối chiếu

Ảnh `glrptctgs01-so-dang-ky-chung-tu-ghi-so-loc.webp` (menu 02.20.11):
Mẫu báo cáo `1. Sổ đăng ký chứng từ ghi sổ`
| Tiêu đề `SỔ ĐĂNG KÝ CHỨNG TỪ GHI SỔ`
| Kỳ báo cáo (tháng 12 + 01/12–31/12/2026)
| **Mã ngoại tệ** + radio VND/Ngoại tệ | nút `Thực hiện`.

### ⚠️ BUG ĐÃ SỬA

| # | Bug | Chi tiết |
|---:|---|---|
| 1 | **`pNgay1`/`pNgay2` = `null`** | → `string = ''` + `component.timer` + `syncTimer()` |
| 2 | **thiếu Mẫu báo cáo / Tiêu đề / timer** | ảnh có đủ 4 khối |
| 3 | **thiếu Mã ngoại tệ + radio VND/Ngoại tệ** | form gốc có `txtMa_Nt`, `lblMa_nt` |
| 4 | **2 label thô** (`Từ ngày`, `Đến ngày`) | thay bằng 4 field theo ảnh |

### Tham số SP — 3/3

`@pMa_cty, @pNgay_ct1, @pNgay_ct2` = `LoadData()` (CompanyID, `txtNgay1`,
`txtNgay2`).

⚠️ Form gốc `LoadData()` **gửi thêm `txtMa_Nt` (4 giá trị)** nhưng SP
`asGLRptCTGS01` **chỉ có 3 tham số** — **không có `@pMa_Nt`** → Portal hiển thị
ô `Mã ngoại tệ` + radio (UI-only, disable khi chọn VND), **không gửi payload**
(không bịa tham số).

### ⚠️ Dữ liệu thật: **0 dòng** — bảng `glctgs` TRỐNG

| Bảng | Số dòng |
|---|---:|
| **`glctgs`** | **0** |
| `glct` | 812.042 |

SP `asGLRptCTGS01` SUM `glctgs` theo `ngay_lo`/`so_lo` → bảng trống → **0 dòng**
mọi kỳ 2026 (đúng dữ liệu, KHÔNG phải lỗi). Test 2026-12, 2026-01..12, `null`
— đều 0 dòng.

### Giao diện theo ảnh (4 field)

| # | Field | Portal |
|---|---|---|
| 1 | Mẫu báo cáo | ✅ `pMau` = `01` |
| 2 | Tiêu đề | ✅ `pTieu_de` = `SỔ ĐĂNG KÝ CHỨNG TỪ GHI SỔ` |
| 3 | Kỳ báo cáo | ✅ `component.timer` + `syncTimer()` |
| 4 | **Mã ngoại tệ** + radio | ✅ `pMa_Nt` + `pLoaiNt` (UI-only, disable khi VND) |

### Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/gl/rpt/glrptctgs01 → 200
labels: Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Chọn thời gian | Mã ngoại tệ
  | VND | Ngoại tệ
default: pMau=01, pMa_Nt=VND, kỳ 2026-12-01..2026-12-31
submit → 0 dòng, errorMessage=null, KHÔNG 500
```

### Ghi chú

- Cùng họ `GLRptCTGS02` (menu 02.20.14) — cả hai đọc `glctgs` (trống) nên đều 0 dòng.
- `pMa_Nt` không gửi payload — nếu SP sau này thêm tham số thì bật lại.
