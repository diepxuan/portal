**API docs:** [api/310.md](../api/310.md) — READ-ONLY asGLRptF5BCTC03CT (2026-12-28)

# Task 310: GLRptF5BCTC03CT

## Nhom: GL (So cai tong hop)

## Muc tieu
Chuyen doi module F5BCTC03CT (Bao cao BCTC03 chi tiet) tu .NET sang PHP Laravel.

## Chi tiet
- **DLL:** GLRptF5BCTC03CT.dll
- **Assembly Title:** GLRptF5CTGS01
- **Version:** 1.0.0.0
- **Namespace:** `AsiaErp.UserInterface`
- **Company:** Asia Software Development JSC
- **Ma_ct:** GL

## Cau truc du lieu

### Bang tham chieu

| Bang | Mo ta | Relationship |
|------|-------|---------------|
| DMTK | Danh muc tai khoan | Drilldown theo tk_no, tk_co |

### Parameters

| Parameter | Mo ta |
|-----------|-------|
| CompanyID | Ma cong ty |
| ngay_ct1, ngay_ct2 | Ngay bat dau/ket thuc |
| tk_no | Tai khoan no |
| tk_co | Tai khoan co |
| chi_tieu | Ten chi tieu |
| ma_nt | Ma ngoai te |

---

## Form classes

### 1. frmGLRptF5BCTC03CT
- **Ke thua:** frmReport
- **Chuc nang:** Bao cao BCTC03 chi tiet

### Controls

| Control | Type | Mo ta |
|---------|------|-------|
| txtTk_no | AsTextBox | Tai khoan no |
| txtTk_co | AsTextBox | Tai khoan co |
| cboKyBc | ComboBox | Chon ky bao cao |
| txtNgay1, txtNgay2 | AsMaskedTextBox | Ngay bat dau/ket thuc |
| cboMau_bc | ComboBox | Chon mau bao cao |
| txtMa_Nt | AsTextBox | Ma ngoai te |
| cmdOk, cmdCancel, cmdExcel, cmdModifyReport | Button | Nut dieu khien |

---

## Stored Procedures

| SP Name | Mo ta |
|---------|-------|
| SP_GL_RPT_F5BCTC03CT_GET | Lay du lieu BCTC03CT |

### Parameters reference

```sql
EXEC SP_GL_RPT_F5BCTC03CT_GET
    @pMa_cty VARCHAR(50),
    @pNgay1 DATETIME,
    @pNgay2 DATETIME,
    @pTk_no VARCHAR(50) = NULL,
    @pTk_co VARCHAR(50) = NULL,
    @pMa_nt VARCHAR(50) = NULL
```

---

## Business Logic

### Business Rules

1. **Loc TK no/co**: Chi tiet theo tk_no hoac tk_co
2. **Drill-down**: Theo chi_tieu (ten chi tieu)
3. **Hien thi chi tieu**: Lay tu drilldown_menuid1

---

## Mapping PHP

### 1. Report Service

```php
// diepxuan/laravel-simba/src/Services/GL/F5BCTC03CTService.php
namespace Diepxuan\Simba\Services\GL;

class F5BCTC03CTService
{
    public function getReport(array $params): array;
}
```

### 2. Livewire Component

```php
// diepxuan/laravel-catalog/src/Http/Livewire/GL/Baocao/F5bctc03ct.php
namespace Diepxuan\Catalog\Http\Livewire\GL\Baocao;

class F5bctc03ct extends Component
{
    const MA_CT = 'GL';

    public ?string $tk_no = null;
    public ?string $tk_co = null;
    public ?Carbon $ngay1 = null;
    public ?Carbon $ngay2 = null;
    public ?string $ma_nt = null;
}
```

### 3. Views

```
resources/views/catalog/gl/baocao/
├── f5bctc03ct.blade.php
└── _f5bctc03ct-form.blade.php
```

### 4. Routes

```php
Route::get('/catalog/gl/baocao/f5bctc03ct', [F5bctc03ct::class, 'render'])
    ->name('catalog.gl.baocao.f5bctc03ct');
```

---

## Dependencies

| Loai | Package | File | Ghi chu |
|------|---------|------|---------|
| Service | laravel-simba | F5BCTC03CTService.php | Chinh |
| Component | laravel-catalog | F5bctc03ct.php | Livewire |
| Lookup | laravel-simba | DMTK.php | Tai khoan |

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

- **Status:** SHELL_ONLY — route `gl.task.310` KHONG ton tai trong `route:list`. Chua co man hinh CRUD; can port Livewire component.
- **Route:** `gl.task.310`

---

## Port màn hình F5 — GLRptF5BCTC03CT (menu 02.80.32) (2026-12-27)

### Trạng thái mới

- **Status:** DONE — component `Gl\Rpt\Glrptf5bctc03ct` + route `gl.rpt.glrptf5bctc03ct`,
  verify browser thật 2026-12-27 (**121 dòng / 15 cột**)
- **Menu:** `02.80.32` — "F5 - Kết quả hoạt động sản xuất kinh doanh/lưu chuyển
  tiền tệ - chi tiết"
- **DLL:** `GLRptF5BCTC03CT.dll` — `frmGLRptF5BCTC03CT : frmDrilldownReport`
- **SP:** `asGLRptF5BCTC03CT` — **6 tham số**

### 🔑 Menu F5 có `sysMenu.type = ''` → không tự sinh route

```php
'02.80.32' => [
    'route_name'  => 'gl.rpt.glrptf5bctc03ct',
    'url'         => '/simba/gl/rpt/glrptf5bctc03ct',
    'source_type' => self::TYPE_REPORT,
],
```

### 🔑 BUG/ĐẶC THÙ SP: `dbo.Fn_InList` — **`pTk`/`pTk_du` rỗng ⇒ 0 dòng**

SP WHERE:
```sql
where g.ma_cty = @pMa_cty
  and dbo.Fn_InList(g.tk, @pTk) = 1
  and dbo.Fn_InList(g.tk_du, @pTk_du) = 1
  and g.ngay_ct between @pNgay1 and @pNgay2
```

`Fn_InList(@cItem, @strList)`: `@cItem=''` → trả 1, **nhưng `@strList=''`** → vòng
while không match → **0** → **`@pTk`/`@pTk_du` rỗng ⇒ SP trả 0 dòng**.

| `pTk` | `pTk_du` | Kỳ | Số dòng |
|---|---|---|---:|
| `''` | `''` | 2026-12 | **0** |
| `'131'` | `''` | 2026-12 | **0** |
| **`'1111'`** | **`'131'`** | **2026-12** | **121 / 15 cột** |
| `'1111'` | `'131'` | 2026-01..12 | **3.900** → cap 300 |

→ `@pTk` / `@pTk_du` là **DANH SÁCH tài khoản** (chú thích SP: "danh sach tai
khoan" / "danh sach tai khoan doi ung"), KHÔNG phải 1 tài khoản đơn.
`@pNo_co`: `'1'` lấy PS Nợ, khác `'1'` lấy PS Có (comment SP; phần lọc Nợ/Có bị
comment trong WHERE nên cả 0/1/'' đều 121 dòng với dữ liệu này).

### Tham số SP — 6/6 (wrapper đã đủ)

`@pMa_cty, @pTk, @pTk_du, @pNo_co, @pNgay1, @pNgay2`.

### Giao diện (5 field)

Tiêu đề · Kỳ báo cáo (`component.timer` + `syncTimer`) ·
**Danh sách tài khoản** (text) · **Danh sách TK đối ứng** (text) ·
**Nợ / Có** (select `0 - Tất cả` / `1 - Lấy PS Nợ`)

### Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/gl/rpt/glrptf5bctc03ct → 200
labels: Tiêu đề | Kỳ báo cáo | Chọn thời gian | Danh sách tài khoản
  | Danh sách TK đối ứng | Nợ / Có
submit pTk='1111', pTk_du='131', kỳ 2026-12 → "121 dòng dữ liệu", errorMessage=null
```
