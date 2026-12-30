**API docs:** [api/311.md](../api/311.md) — READ-ONLY asGLRptF5CTGS01 (2026-12-28)

# Task 311: GLRptF5CTGS01

## Nhom: GL (So cai tong hop)

## Muc tieu
Chuyen doi module F5CTGS01 tu .NET sang PHP Laravel.

## Chi tiet
- **DLL:** GLRptF5CTGS01.dll
- **Assembly Title:** GLRptF5CTGS01
- **Version:** 1.0.0.0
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

### 1. frmGLRptF5CTGS01
- **Ke thua:** frmReport
- **Chuc nang:** Bao cao F5 CTGS01

### Controls

| Control | Type | Mo ta |
|---------|------|-------|
| cboKyBc | ComboBox | Chon ky bao cao |
| txtNgay1, txtNgay2 | AsMaskedTextBox | Ngay bat dau/ket thuc |
| cboMau_bc | ComboBox | Chon mau bao cao |
| txtTieu_De | TextBox | Tieu de bao cao |
| cmdOk, cmdCancel, cmdExcel | Button | Nut dieu khien |

---

## Stored Procedures

| SP Name | Mo ta |
|---------|-------|
| SP_GL_RPT_F5CTGS01_GET | Lay du lieu CTGS01 |

### Parameters reference

```sql
EXEC SP_GL_RPT_F5CTGS01_GET
    @pMa_cty VARCHAR(50),
    @pNgay1 DATETIME,
    @pNgay2 DATETIME
```

---

## Business Logic

### Business Rules

1. **Bao cao tong hop**: Hien thi tong hop cac chung tu
2. **Drill-down F5**: Chi tiet theo tai khoan

---

## Mapping PHP

### 1. Report Service

```php
// diepxuan/laravel-simba/src/Services/GL/F5CTGS01Service.php
namespace Diepxuan\Simba\Services\GL;

class F5CTGS01Service
{
    public function getReport(array $params): array;
}
```

### 2. Livewire Component

```php
// diepxuan/laravel-catalog/src/Http/Livewire/GL/Baocao/F5ctgs01.php
namespace Diepxuan\Catalog\Http\Livewire\GL\Baocao;

class F5ctgs01 extends Component
{
    const MA_CT = 'GL';

    public ?Carbon $ngay1 = null;
    public ?Carbon $ngay2 = null;
}
```

### 3. Views

```
resources/views/catalog/gl/baocao/
├── f5ctgs01.blade.php
└── _f5ctgs01-form.blade.php
```

### 4. Routes

```php
Route::get('/catalog/gl/baocao/f5ctgs01', [F5ctgs01::class, 'render'])
    ->name('catalog.gl.baocao.f5ctgs01');
```

---

## Dependencies

| Loai | Package | File | Ghi chu |
|------|---------|------|---------|
| Service | laravel-simba | F5CTGS01Service.php | Chinh |
| Component | laravel-catalog | F5ctgs01.php | Livewire |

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

- **Status:** SHELL_ONLY — route `gl.task.311` KHONG ton tai trong `route:list`. Chua co man hinh CRUD; can port Livewire component.
- **Route:** `gl.task.311`

---

## Port màn hình F5 — GLRptF5CTGS01 (menu 02.80.35) (2026-12-27)

### Trạng thái mới

- **Status:** DONE — component `Gl\Rpt\Glrptf5ctgs01` + route `gl.rpt.glrptf5ctgs01`,
  verify browser thật 2026-12-27 (**1,374 dòng / 35 cột**)
- **Menu:** `02.80.35` — "F5 - Sổ đăng ký chứng từ ghi sổ"
- **DLL:** `GLRptF5CTGS01.dll` — `frmGLRptF5CTGS01 : frmDrilldownReport`
- **SP:** `asGLRptF5CTGS01` — **7 tham số**

### 🔑 Phát hiện: menu F5 có `sysMenu.type = ''`

Giống task 486/487: 13 menu `02.80.*` có `type = ''` → `SimbaMenuRouteMetadata.sourceTypeFor()`
trả `null` → **không tự sinh route**. Phải thêm `MENU_ROUTE_OVERRIDES` thủ công:

```php
'02.80.35' => [
    'route_name'  => 'gl.rpt.glrptf5ctgs01',
    'url'         => '/simba/gl/rpt/glrptf5ctgs01',
    'source_type' => self::TYPE_REPORT,
],
```

### Tham số SP — 7/7

`@pMa_cty, @pNgay_lo, @pSo_lo, @pTk, @pTk_du, @pNgay1, @pNgay2`
(nguồn: `INFORMATION_SCHEMA.PARAMETERS` + comment mẫu trong SP:
`'999', '2012/01/31', 'BN.000000001', '', '', '2012/01/01', '2012/01/31'`).

⚠️ Chú ý **`pMa_cty`** (chữ thường `cty`) — đúng chính tả SP.

### Dữ liệu thật (cty 001)

| `pNgay1..pNgay2` | `pNgay_lo`/`pSo_lo` | `pTk` | Số dòng |
|---|---|---|---:|
| **2026-12-01..2026-12-31** | `''`/`''` | `''` | **1374 / 35 cột** |
| `''` | `2026-12-01`/`2026-12-31` | `''` | **0** |
| `''` | `''` | `131` | **0** |

→ **Bắt buộc có khoảng ngày** (`pNgay1..pNgay2`); `pNgay_lo`/`pSo_lo`/`pTk`/`pTk_du`
là bộ lọc bổ sung (khi `pNgay1/pNgay2` rỗng thì SP trả 0 dòng).

### Giao diện (6 field)

Tiêu đề `SỔ ĐĂNG KÝ CHỨNG TỪ GHI SỔ` · Kỳ báo cáo (`component.timer` + `syncTimer`)
· Ngày lô (`x-input-date`) · Số lô · Tài khoản (`input-taikhoan`) · Tài khoản đ/ư
(`input-taikhoan`)

Form gốc là **drilldown** (`frmDrilldownReport`) nên không có form lọc riêng —
Portal dựng filter từ 7 tham số SP.

### Ghi chú

- `submit()` cap **300 dòng** cho UI (đồng nhất `Glrptf5th01`).
- `view` = `catalog::gl.rpt.glrptf5ctgs01` (report-shell + filter
  `gl/rpt/filters/glrptf5ctgs01`).
- **Còn 10 menu `02.80.*` chưa có component** (`02.80.05/11/14/17/20/23/26/29/32/38/41` =
  11 menu) + F5 của IN/PO/SO.

### Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/gl/rpt/glrptf5ctgs01 → 200
labels: Tiêu đề | Kỳ báo cáo | Chọn thời gian | Ngày lô | Số lô | Tài khoản | Tài khoản đ/ư
default: pNgay1=2026-12-01, pNgay2=2026-12-31
submit → "300 dòng dữ liệu" (cap từ 1,374), errorMessage=null, KHÔNG 500
```
