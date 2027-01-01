# Task 306: GLRptCTGS05

- **API docs:** [api/306.md](../api/306.md) — READ-ONLY bảng kê CT ghi sổ CTGS05 (2026-12-28)

## Nhom: GL (So cai tong hop)

## Muc tieu
Chuyen doi module Bang ke chung tu CTGS05 tu .NET sang PHP Laravel.

## Chi tiet
- **DLL:** GLRptCTGS05.dll
- **Assembly Title:** Bang ke chung tu
- **Version:** 9.1.0.0
- **Namespace:** `AsiaErp.UserInterface`
- **Company:** Asia Software Development JSC
- **Ma_ct:** GL

## Cau truc du lieu

### Bang tham chieu

| Bang | Mo ta | Relationship |
|------|-------|---------------|
| DMLO | Danh muc lo | Loc theo ngay lo |

### Parameters

| Parameter | Mo ta |
|-----------|-------|
| CompanyID | Ma cong ty |
| ngay_ct1, ngay_ct2 | Ngay chung tu |
| ngay_lo1, ngay_lo2 | Ngay lo |

---

## Form classes

### 1. frmGLRptCTGS05
- **Ke thua:** frmReport
- **Chuc nang:** Bang ke chung tu

### Controls

| Control | Type | Mo ta |
|---------|------|-------|
| cboKyBc | ComboBox | Chon ky bao cao |
| txtNgay1, txtNgay2 | AsMaskedTextBox | Ngay chung tu |
| txtNgay_lo1, txtNgay_lo2 | AsMaskedTextBox | Ngay lo |
| cboMau_bc | ComboBox | Chon mau bao cao |
| cmdOk, cmdCancel, cmdExcel | Button | Nut dieu khien |

---

## Stored Procedures

| SP Name | Mo ta |
|---------|-------|
| SP_GL_RPT_CTGS05_GET | Lay du lieu bang ke CTGS05 |

### Parameters reference

```sql
EXEC SP_GL_RPT_CTGS05_GET
    @pMa_cty VARCHAR(50),
    @pNgay_ct1 DATETIME,
    @pNgay_ct2 DATETIME,
    @pNgay_lo1 DATETIME = NULL,
    @pNgay_lo2 DATETIME = NULL
```

---

## Business Logic

### Business Rules

1. **Loc theo ngay CT**: Theo ngay chung tu
2. **Loc theo ngay lo**: Theo ngay nhap lo (khac ngay CT)
3. **Tong hop**: Hien thi chi tiet cac chung tu

---

## Mapping PHP

### 1. Report Service

```php
// diepxuan/laravel-simba/src/Services/GL/CTGS05Service.php
namespace Diepxuan\Simba\Services\GL;

class CTGS05Service
{
    public function getReport(array $params): array;
}
```

### 2. Livewire Component

```php
// diepxuan/laravel-catalog/src/Http/Livewire/GL/Baocao/Ctgs05.php
namespace Diepxuan\Catalog\Http\Livewire\GL\Baocao;

class Ctgs05 extends Component
{
    const MA_CT = 'GL';

    public ?Carbon $ngay_ct1 = null;
    public ?Carbon $ngay_ct2 = null;
    public ?Carbon $ngay_lo1 = null;
    public ?Carbon $ngay_lo2 = null;
}
```

### 3. Views

```
resources/views/catalog/gl/baocao/
├── ctgs05.blade.php
└── _ctgs05-form.blade.php
```

### 4. Routes

```php
Route::get('/catalog/gl/baocao/ctgs05', [Ctgs05::class, 'render'])
    ->name('catalog.gl.baocao.ctgs05');
```

---

## Dependencies

| Loai | Package | File | Ghi chu |
|------|---------|------|---------|
| Service | laravel-simba | CTGS05Service.php | Chinh |
| Component | laravel-catalog | Ctgs05.php | Livewire |
| Lookup | laravel-simba | DMLO.php | Lo |

---

## Progress Checklist

- [ ] Phan tich yeu cau & review DLL
- [ ] Tao Report Service
- [ ] Tao Livewire Component
- [ ] Tao Views
- [ ] Them Routes
- [ ] Test bao cao
- [ ] Test loc ngay lo
- [ ] Test export Excel
- [ ] Integration test
---
## Audit Status
- **Ngày audit:** 2026-05-10
- **Kết quả:** PENDING — spec đầy đủ, chưa implement

## Portal implementation status

- **Status:** DONE (component) — `Gl\Rpt\Glrptctgs05` + route `gl.rpt.glrptctgs05`, verify browser 2026-11-25: **1 dòng / 29 cột**
- **Source:** `docs/project/simba-router-menu-matrix.md`, `SimbaRouteRegistry` / registry tương ứng.
- **Note:** Không code lại route đã có; execute SP/write vẫn chỉ mở khi metadata payload đã audit đủ.


## Portal implementation (2026-11-25)

- **Component:** `Gl\Rpt\Glrptctgs05` (kế thừa `Rpt\AbstractReport`)
- **View:** `gl/rpt/glrptctgs05.blade.php` + filter tương ứng
- **Route:** `gl.rpt.glrptctgs05`
- **SP:** `asGLRptCTGS05` — wrapper sạch

### Verify browser thật

| Kiểm chứng | Kết quả |
|---|---|
| Livewire component | `catalog::gl.rpt.glrptctgs05` render thật |
| Dữ liệu | **1 dòng / 29 cột** |
| Page error | **0** |

---

## Rà soát ảnh SimbaERP + form gốc + nâng cấp UI (2026-12-26)

### Nguồn đối chiếu

- Ảnh `simba-docs/images/asia/gl/reports/glrptctgs05-bang-ke-chung-tu-ghi-so-loc.webp`
  + `-ket-qua.webp`
- Form gốc `simba-docs/decompiled/asia/GLRptCTGS05.dll/AsiaErp.UserInterface/frmGLRptCTGS05.cs`
  (`LoadData()` — 24 tham số đúng thứ tự SP)

### Giao diện theo ảnh + form gốc (22 field)

| # | Field | Portal |
|---|---|---|
| 1 | Mẫu báo cáo | ✅ `pMau` = `01` |
| 2 | Tiêu đề | ✅ `pTieu_de` = `BẢNG KÊ CHỨNG TỪ` |
| 3 | Kỳ báo cáo | ✅ `component.timer` + `syncTimer()` |
| 4 | Chứng từ số → đến số | ✅ `pso_ct1` / `pso_ct2` |
| 5 | **Ngày lô** (dải ngày) | ✅ `pngay_lo1` / `pngay_lo2` |
| 6 | Số lô → đến số | ✅ `pso_lo1` / `pso_lo2` |
| 7 | Tài khoản | ✅ `input-taikhoan`, mặc định **`331`** (ảnh) |
| 8 | Tài khoản đ/ư | ✅ `input-taikhoan wire:model="ptk_du"` |
| 9-13 | Mã khách hàng · Nhóm KH · P.loại KH1/2/3 | ✅ `input-khachhang` + `pnhom_kh` + `pma_plkh1..3` |
| 14-17 | Mã bộ phận · Mã phí · Mã hợp đồng · **Mã khế ước** | ✅ `input-bophan` · `pma_phi` · `pma_hd` · `pma_ku` |
| 18-19 | Mã SPCT · **Mã Ct** | ✅ `pma_spct` · `pma_ct` |
| 20 | **Diễn giải** | ✅ `pdien_giai` |
| 21 | Mã ngoại tệ + radio | ✅ `pma_nt` + `pLoaiNt` |

→ Trước đây 22 label thô (`pngay_ct1`, `pma_plkh1`, `ptk`…); nay đúng nhãn ảnh.

### 🔑 Đồng bộ Ngày lô theo kỳ báo cáo

`syncTimer()` set `pngay_ct1/ct2` từ timer, và nếu `pngay_lo1/lo2` trống thì gán
bằng kỳ báo cáo (form gốc mặc định Ngày lô = tháng của kỳ).

### Dữ liệu thật (cty 001, kỳ 2026-12, `ptk='331'`)

| `pngay_lo1/2` | Số dòng |
|---|---:|
| trống | **23** (29 cột) |
| 2026-12-01..2026-12-31 | **1** (chỉ dòng "Tổng cộng" — đúng ảnh kết quả) |

→ Khớp ảnh `-ket-qua.webp` (chỉ 1 dòng Tổng cộng). Trước đây component để `null`
hết → 1 dòng.

### Bằng chứng verify browser thật (2026-12-26, cty 001)

```
/simba/gl/rpt/glrptctgs05 → HTTP 200
labels (22): Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Chứng từ số | Ngày lô | Số lô
  | Tài khoản | Tài khoản đ/ư | Mã khách hàng | Nhóm KH | P.loại KH1..3
  | Mã bộ phận | Mã phí | Mã hợp đồng | Mã khế ước | Mã SPCT | Mã Ct
  | Diễn giải | Mã ngoại tệ | VND | Ngoại tệ
default ptk=331, ngày lô = kỳ 2026-12
submit kỳ 2026-12-01..2026-12-31 → "1 dòng dữ liệu"
```

### Ghi chú

- Wrapper `AsGLRptCTGS05` đã đủ 24 tham số, component payload cũng đủ → chỉ thiếu UI.
- Đây là bug **binding không tồn tại** không có ở report này (label thô, không phải
  binding sai).
