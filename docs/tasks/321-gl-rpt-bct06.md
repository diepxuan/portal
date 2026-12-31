# Task 321: GlRptBCT06

- **API docs:** [api/321.md](../api/321.md) — READ-ONLY BCT06 (asGLRptBCT06) (2026-12-28)

## Nhom: GL (So cai tong hop)

## Muc tieu
Chuyen doi module BCT06 (Bao cao LCTT - Phuong phap truc tiep) tu .NET sang PHP Laravel.

## Chi tiet
- **DLL:** GlRptBCT06.dll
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
| ngay1, ngay2 | Ngay bat dau/ket thuc |

---

## Form classes

### 1. frmGlRptBCT06
- **Ke thua:** frmReport
- **Chuc nang:** Bao cao LCTT (Direct Method) v06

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
| SP_GL_RPT_BCT06_GET | Lay du lieu BCT06 LCTT |

### Parameters reference

```sql
EXEC SP_GL_RPT_BCT06_GET
    @pMa_cty VARCHAR(50),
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
// diepxuan/laravel-simba/src/Services/GL/BCT06Service.php
namespace Diepxuan\Simba\Services\GL;

class BCT06Service
{
    public function getReport(array $params): array;
}
```

### 2. Livewire Component

```php
// diepxuan/laravel-catalog/src/Http/Livewire/GL/Baocao/Bct06.php
namespace Diepxuan\Catalog\Http\Livewire\GL\Baocao;

class Bct06 extends Component
{
    const MA_CT = 'GL';

    public ?Carbon $ngay1 = null;
    public ?Carbon $ngay2 = null;
    public ?string $ma_nt = null;
}
```

### 3. Views

```
resources/views/catalog/gl/baocao/
├── bct06.blade.php
└── _bct06-form.blade.php
```

### 4. Routes

```php
Route::get('/catalog/gl/baocao/bct06', [Bct06::class, 'render'])
    ->name('catalog.gl.baocao.bct06');
```

---

## Dependencies

| Loai | Package | File | Ghi chu |
|------|---------|------|---------|
| Service | laravel-simba | BCT06Service.php | Chinh |
| Component | laravel-catalog | Bct06.php | Livewire |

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

- **Status:** DONE — component `Gl\Rpt\Glrptbct06` + route `gl.rpt.glrptbct06`, verify browser 2026-11-25
- **Route:** `gl.rpt.glrptbct06`

## Portal implementation (2026-11-25)

- **Component:** `Gl\Rpt\Glrptbct06` (kế thừa `Rpt\AbstractReport`)
- **View:** `gl/rpt/glrptbct06.blade.php` + filter `gl/rpt/filters/glrptbct06.blade.php`
- **Route:** `gl.rpt.glrptbct06` (auto-registration)
- **SP:** `asGLRptBCT06` qua wrapper `AsGLRptBCT06`
- **Menu:** `02.40.20` — Phụ lục kết quả HĐSXKD

### Đối chiếu SP

Wrapper **4 tham số**: `pMa_Cty`, `pNgay1`, `pNgay2`, `pMau` (khớp procedures.md).

> DLL `BCT06` không có trong `simba-docs/decompiled/` → không đối chiếu được
> `LoadData()`. Tham số lấy từ wrapper + procedures.md.

### Verify browser thật

| Kiểm chứng | Kết quả |
|---|---|
| `/simba/gl/rpt/glrptbct06` | **HTTP 200**, title "Phụ lục kết quả HĐSXKD [SimbaERP]" |
| Số field | **3** |
| Submit | SP gọi thành công, không `errorMessage` |
| Page error | **0** |

---

## Rà soát ảnh SimbaERP + sửa bug (2026-12-26)

### Ảnh SimbaERP đối chiếu

Ảnh `glrptbct06-phu-luc-kqhd-sxkd-loc.webp`:
Mẫu báo cáo `1. Phụ lục kết quả hoạt động sản xuất kinh doanh`
| Tiêu đề `PHỤ LỤC KẾT QUẢ HOẠT ĐỘNG SẢN XUẤT KINH DOANH`
| Kỳ báo cáo (tháng 12 + 01/12–31/12/2026) | nút `Thực hiện` + `KB Công thức`.

### 🔑 BUG ĐÃ SỬA: `pMau` kiểu **`int = 0`** (sai)

SP `@pMau CHAR(3) = '01'` → phải truyền **chuỗi `'01'`**, không phải số.

| Payload | Số dòng (cty 001, kỳ 2026-12) |
|---|---:|
| `pMau = 0` (int — code cũ) | **0** |
| `pMau = ''` | **0** |
| **`pMau = '01'`** | **20 dòng / 11 cột** |

**Đã sửa:** `pMau` `int` → `string '01'`; `pNgay1`/`pNgay2` `?string = null` →
`string = ''`; thêm `pTieu_de`, `component.timer` + `syncTimer()`.

→ SP `asGLRptBCT06` **không** báo lỗi SQL khi `pNgay = null` (khác `BCT05` —
bảng tạm `TaTndn03` của BCT05 có cột `ngay1` NOT NULL); nhưng vẫn nên truyền kỳ.

### Tham số SP — 4/4

`@pMa_Cty, @pNgay1, @pNgay2, @pMau CHAR(3)='01'` — khớp wrapper + component.

### Giao diện theo ảnh (3 field)

| # | Field | Portal |
|---|---|---|
| 1 | Mẫu báo cáo | ✅ `pMau` = `'01'` (chuỗi CHAR(3)) |
| 2 | Tiêu đề | ✅ `pTieu_de` = `PHỤ LỤC KẾT QUẢ HOẠT ĐỘNG SẢN XUẤT KINH DOANH` |
| 3 | Kỳ báo cáo | ✅ `component.timer` + `syncTimer()` |
| — | nút `KB Công thức` | ❌ chưa port (như BCTC02/03/BCT04/BCT05) |

→ Trước đây 3 label thô (`pMau`, `pNgay1`, `pNgay2`).

### Bằng chứng verify browser thật (2026-12-26, cty 001)

```
/simba/gl/rpt/glrptbct06 → 200
labels: Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Chọn thời gian
default: pMau='01', pNgay1/2 = 2026-12-01..2026-12-31
submit → "20 dòng dữ liệu", errorMessage=null, KHÔNG 500
```

### Ghi chú

- **3 báo cáo cùng họ** `GLRptBCT04/05/06` đều: `@pMau CHAR(3)='01'` (phải là
  chuỗi, không phải int); BCT04 & BCT05 có bảng tạm với cột `ngay1` NOT NULL →
  `pNgay = null` gây **SQL ERROR**.
- `pMau=''` → 0 dòng.
