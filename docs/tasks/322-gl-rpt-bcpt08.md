# Task 322: GlRptBcpt08

- **API docs:** [api/322.md](../api/322.md) — READ-ONLY phân tích chỉ tiêu TC BCPT08 (2026-12-28)

## Nhom: GL (So cai tong hop)

## Muc tieu
Chuyen doi module BCPT08 (Bao cao ket qua hoat dong SXKD) tu .NET sang PHP Laravel.

## Chi tiet
- **DLL:** GlRptBcpt08.dll
- **Assembly Title:** Bao cao ket qua hoat dong san xuat kinh doanh
- **Version:** 1.0.0.0
- **Namespace:** `AsiaErp.UserInterface`
- **Company:** ASIASOFT
- **Ma_ct:** GL

## Cau truc du lieu

### Bang tham chieu

| Bang | Mo ta | Relationship |
|------|-------|---------------|
| DMTK | Danh muc tai khoan | Drilldown theo tk |
| DMKHO | Danh muc kho | Lookup ma_kho |

### Parameters

| Parameter | Mo ta |
|-----------|-------|
| CompanyID | Ma cong ty |
| ngay1, ngay2 | Ngay bat dau/ket thuc |
| ma_kho | Ma kho (optional) |

---

## Form classes

### 1. frmGlRptBcpt08
- **Ke thua:** frmReport
- **Chuc nang:** Bao cao ket qua SXKD

### Controls

| Control | Type | Mo ta |
|---------|------|-------|
| cboKyBc | ComboBox | Chon ky bao cao |
| txtNgay1, txtNgay2 | AsMaskedTextBox | Ngay bat dau/ket thuc |
| txtMa_kho | AsTextBox | Ma kho (AutoLookup) |
| cboMau_bc | ComboBox | Chon mau bao cao |
| txtMa_Nt | AsTextBox | Ma ngoai te |
| cmdOk, cmdCancel, cmdExcel | Button | Nut dieu khien |

---

## Stored Procedures

| SP Name | Mo ta |
|---------|-------|
| SP_GL_RPT_BCPT08_GET | Lay du lieu BCPT08 |

### Parameters reference

```sql
EXEC SP_GL_RPT_BCPT08_GET
    @pMa_cty VARCHAR(50),
    @pNgay1 DATETIME,
    @pNgay2 DATETIME,
    @pMa_kho VARCHAR(50) = NULL
```

---

## Business Logic

### Business Rules

1. **Bao cao KQ SXKD**: Hien thi ket qua hoat dong san xuat kinh doanh
2. **Loc theo kho**: Loc theo ma_kho neu co
3. **Drill-down**: Chi tiet theo tai khoan

---

## Mapping PHP

### 1. Report Service

```php
// diepxuan/laravel-simba/src/Services/GL/BCPT08Service.php
namespace Diepxuan\Simba\Services\GL;

class BCPT08Service
{
    public function getReport(array $params): array;
}
```

### 2. Livewire Component

```php
// diepxuan/laravel-catalog/src/Http/Livewire/GL/Baocao/Bcpt08.php
namespace Diepxuan\Catalog\Http\Livewire\GL\Baocao;

class Bcpt08 extends Component
{
    const MA_CT = 'GL';

    public ?Carbon $ngay1 = null;
    public ?Carbon $ngay2 = null;
    public ?string $ma_kho = null;
    public ?string $ma_nt = null;
}
```

### 3. Views

```
resources/views/catalog/gl/baocao/
├── bcpt08.blade.php
└── _bcpt08-form.blade.php
```

### 4. Routes

```php
Route::get('/catalog/gl/baocao/bcpt08', [Bcpt08::class, 'render'])
    ->name('catalog.gl.baocao.bcpt08');
```

---

## Dependencies

| Loai | Package | File | Ghi chu |
|------|---------|------|---------|
| Service | laravel-simba | BCPT08Service.php | Chinh |
| Component | laravel-catalog | Bcpt08.php | Livewire |
| Lookup | laravel-simba | DMKHO.php | Kho |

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

- **Status:** DONE (component) — `Gl\Rpt\Glrptbcpt08` + route `gl.rpt.glrptbcpt08`, verify browser 2026-11-25: **0 dòng**
- **Route:** `gl.task.322`


## Portal implementation (2026-11-25)

- **Component:** `Gl\Rpt\Glrptbcpt08` (kế thừa `Rpt\AbstractReport`)
- **View:** `gl/rpt/glrptbcpt08.blade.php` + filter tương ứng
- **Route:** `gl.rpt.glrptbcpt08`
- **SP:** `asGLRptBCPT08` — wrapper sạch

### Verify browser thật

| Kiểm chứng | Kết quả |
|---|---|
| Livewire component | `catalog::gl.rpt.glrptbcpt08` render thật |
| Dữ liệu | **0 dòng** |
| Page error | **0** |

### ⚠️ 0 dòng — không có dữ liệu kỳ này

**Không phải bug code** — wrapper sạch, component render thật, submit không lỗi.

---

## Rà soát ảnh SimbaERP + nâng cấp UI (2026-12-26)

### Ảnh SimbaERP đối chiếu

Ảnh `glrptbcpt08-phan-tich-chi-tieu-tai-chinh-loc.webp`:
Mẫu báo cáo `1. Báo cáo phân tích chỉ tiêu tài chính`
| Tiêu đề `BÁO CÁO PHÂN TÍCH CHỈ TIÊU TÀI CHÍNH`
| Kỳ báo cáo (tháng 1 + 01/01–31/01/2026) | nút `Thực hiện` + `KB Công thức`.

### Tham số SP — khớp 3/3

`asGLRptBCPT08` (3 tham số): `@pma_cty, @pNgay1, @pNgay2` = form gốc `LoadData()`
(CompanyID, `txtNgay1`, `txtNgay2`).

### Giao diện theo ảnh (3 field)

| # | Field | Portal |
|---|---|---|
| 1 | Mẫu báo cáo | ✅ `pMau` = `01` |
| 2 | Tiêu đề | ✅ `pTieu_de` = `BÁO CÁO PHÂN TÍCH CHỈ TIÊU TÀI CHÍNH` |
| 3 | Kỳ báo cáo | ✅ `component.timer` + `syncTimer()` |
| — | nút `KB Công thức` | ❌ chưa port (như BCTC02/03) |

→ Trước đây 2 label thô (`pNgay1`, `pNgay2`) + chưa có timer.

### ⚠️ 0 dòng — chứng minh nguyên nhân

SP đọc `glmaubctc06` + **`glfinreportdata`**:

| Bảng | Số dòng |
|---|---:|
| `glmaubctc06` | 64 |
| **`glfinreportdata`** | **0** |

→ Bảng số liệu tài chính **rỗng** → báo cáo luôn 0 dòng (test 2026-01, 2026-12,
2025, cty 001/002 đều 0). **Không phải bug code.**

### Bằng chứng verify browser thật (2026-12-26, cty 001)

```
/simba/gl/rpt/glrptbcpt08 → HTTP 200 (alias catalog::gl.rpt.glrptbcpt08026002)
labels: Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Chọn thời gian
default pNgay1=2026-12-01, pNgay2=2026-12-31 (timer)
submit kỳ 2026-01 → 0 dòng, "Chưa có dữ liệu", errorMessage=null
```

### Ghi chú

- Cùng nguyên nhân 0 dòng với **task 289** (`GLRptBCPT03`) — `glfinreportdata` rỗng.
- `KB Công thức` (cmdBS) chưa port.
