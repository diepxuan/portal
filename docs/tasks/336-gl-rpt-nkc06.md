# Task 336: GlRptNkc06

## Nhom: GL (So cai tong hop)

## Muc tieu
Chuyen doi module Nkc06 (So chi tiet cac tai khoan) tu .NET sang PHP Laravel.

## Chi tiet
- **DLL:** GlRptNkc06.dll
- **Assembly Title:** So chi tiet cac tai khoan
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

### 1. frmGlRptNkc06
- **Ke thua:** frmReport
- **Chuc nang:** So chi tiet cac tai khoan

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
| SP_GL_RPT_NKC06_GET | Lay du lieu so chi tiet cac tai khoan |

### Parameters reference

```sql
EXEC SP_GL_RPT_NKC06_GET
    @pMa_cty VARCHAR(50),
    @pNgay1 DATETIME,
    @pNgay2 DATETIME
```

---

## Business Logic

### Business Rules

1. **So chi tiet TK**: Hien thi chi tiet nhieu tai khoan
2. **Drill-down**: Chi tiet theo tai khoan

---

## Mapping PHP

### 1. Report Service

```php
// diepxuan/laravel-simba/src/Services/GL/NKC06Service.php
namespace Diepxuan\Simba\Services\GL;

class NKC06Service
{
    public function getReport(array $params): array;
}
```

### 2. Livewire Component

```php
// diepxuan/laravel-catalog/src/Http/Livewire/GL/Socai/Nkc06.php
namespace Diepxuan\Catalog\Http\Livewire\GL\Socai;

class Nkc06 extends Component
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
├── nkc06.blade.php
└── _nkc06-form.blade.php
```

### 4. Routes

```php
Route::get('/catalog/gl/socai/nkc06', [Nkc06::class, 'render'])
    ->name('catalog.gl.socai.nkc06');
```

---

## Dependencies

| Loai | Package | File | Ghi chu |
|------|---------|------|---------|
| Service | laravel-simba | NKC06Service.php | Chinh |
| Component | laravel-catalog | Nkc06.php | Livewire |

---

## Progress Checklist

- [ ] Phan tich yeu cau & review DLL
- [ ] Tao Report Service
- [ ] Tao Livewire Component
- [ ] Tao Views
- [ ] Them Routes
- [ ] Test so chi tiet TK
- [ ] Test drill-down
- [ ] Test export Excel
- [ ] Integration test
---
## Audit Status
- **Ngày audit:** 2026-05-10
- **Kết quả:** PENDING — spec đầy đủ, chưa implement

## Portal implementation status

- **Status:** DONE — `Gl\Rpt\Glrptnkc06` + route `gl.rpt.glrptnkc06`, verify browser 2026-11-25: **31 dòng, 26 cột** (2 giây)
- **Route:** `gl.task.336`


## Portal implementation (2026-11-25)

- **Component:** `Gl\Rpt\Glrptnkc06` (kế thừa `Rpt\AbstractReport`)
- **Route:** `gl.rpt.glrptnkc06`
- **SP:** `asGLRptNKC06` — 5 tham số (wrapper sạch)

### ✅ Lo ngại về hiệu năng đã được giải quyết

Trước đây em ghi nhận SP mất **4m47s**. Nay đo lại: chỉ **2 giây**.

Có thể lần chậm trước là do:
- Server đang xử lý request khác
- Lần đầu chưa cache query plan

### Verify browser thật

| Kiểm chứng | Kết quả |
|---|---|
| Livewire component | `catalog::gl.rpt.glrptnkc06` render thật |
| Submit (pTk=111, 2024) | **31 dòng, 26 cột** |
| Thời gian | **2 giây** |
| Page error | **0** |

**26 cột:** `ma_kh`, `stt_rec`, `ma_ct`, `ngay_ct`, `ngay_lct`, ...

---

## Rà soát ảnh SimbaERP + sửa UI (2026-12-27) — task 336

### Ảnh đối chiếu

`simba-docs/images/asia/gl/reports/glrptnkc06-so-chi-tiet-tai-khoan-{loc,ket-qua}.webp`
+ form gốc `frmGlRptNkc06.cs`.

### Form gốc (ảnh) — 5 field

| # | Nhãn ảnh | Default | Ghi chú |
|---:|---|---|---|
| 1 | **Mẫu báo cáo** | 01 | combo `cboMau_bc` |
| 2 | **Tiêu đề** | "SỔ CHI TIẾT TÀI KHOẢN" | `txtTieu_De` |
| 3 | **Kỳ báo cáo** | 01/12→31/12/2026 | tháng + cặp ngày |
| 4 | **Tài khoản** | — | **BẮT BUỘC** (`ValidData` = `ChkEmtyTextBox(txtTk)`) |
| 5 | **Mã ngoại tệ** | VND | + radio VND/Ngoại tệ |

`LoadData()` = (CompanyID, `txtNgay1`, `txtNgay2`, `txtTk`, `txtMa_Nt`) → SP
`asGLRptNKC06` **5 tham số**: `@pMa_cty, @pNgay_ct1, @pNgay_ct2, @pTk, @pMa_Nt`.

### 🔑 4 BUG ĐÃ SỬA

| # | Bug | Chi tiết |
|---:|---|---|
| 1 | **Thiếu Mẫu báo cáo + Tiêu đề** | thêm `pMau`, `pTieu_de` |
| 2 | **Filter dùng tên tham số thô** (`pNgay_ct1`, `pTk`, `pMa_Nt`) | đổi sang **nhãn tiếng Việt theo ảnh** |
| 3 | **KHÔNG validate `pTk` bắt buộc** | form gốc `ValidData()` = `ChkEmtyTextBox(txtTk)` → thêm `validateReport()`: `pTk → required` |
| 4 | **Thiếu default** `pMa_Nt='VND'`, ngày đầu/cuối tháng | `initialiseFilters()` |

+ thêm `submit()` cap 300 dòng.

### Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/gl/rpt/glrptnkc06 → 200
labels: Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Tài khoản | Mã ngoại tệ
default: pTk=null, pMa_Nt=VND
BỎ TRỐNG pTk → submit → hiện "Phải nhập Tài khoản." (hasMsg=true), 0 dòng
pTk='131' → submit → "300 dòng dữ liệu" (cap), errorMessage=null
```
