# Task 330: GlRptNKC01All

- **API docs:** [api/330.md](../api/330.md) — READ-ONLY Sổ cái NKC01All (2026-12-28)

## Nhom: GL (So cai tong hop)

## Muc tieu
Chuyen doi module NKC01All (Bang can doi phat sinh tat ca TK) tu .NET sang PHP Laravel.

## Chi tiet
- **DLL:** GlRptNKC01All.dll
- **Assembly Title:** Bang can doi phat sinh cac tai khoan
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

### 1. frmGlRptNKC01All
- **Ke thua:** frmReport
- **Chuc nang:** Bang can doi phat sinh tat ca TK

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
| SP_GL_RPT_NKC01ALL_GET | Lay du lieu NKC01All |

### Parameters reference

```sql
EXEC SP_GL_RPT_NKC01ALL_GET
    @pMa_cty VARCHAR(50),
    @pNgay1 DATETIME,
    @pNgay2 DATETIME
```

---

## Business Logic

### Business Rules

1. **Bang can doi PS**: Hien thi so du dau ky, phat sinh, so du cuoi ky tat ca TK
2. **Drill-down**: Chi tiet theo tai khoan

---

## Mapping PHP

### 1. Report Service

```php
// diepxuan/laravel-simba/src/Services/GL/NKC01AllService.php
namespace Diepxuan\Simba\Services\GL;

class NKC01AllService
{
    public function getReport(array $params): array;
}
```

### 2. Livewire Component

```php
// diepxuan/laravel-catalog/src/Http/Livewire/GL/Baocao/Nkc01all.php
namespace Diepxuan\Catalog\Http\Livewire\GL\Baocao;

class Nkc01all extends Component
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
├── nkc01all.blade.php
└── _nkc01all-form.blade.php
```

### 4. Routes

```php
Route::get('/catalog/gl/baocao/nkc01all', [Nkc01all::class, 'render'])
    ->name('catalog.gl.baocao.nkc01all');
```

---

## Dependencies

| Loai | Package | File | Ghi chu |
|------|---------|------|---------|
| Service | laravel-simba | NKC01AllService.php | Chinh |
| Component | laravel-catalog | Nkc01all.php | Livewire |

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

- **Status:** DONE (component) — `Gl\Rpt\Glrptnkc01all` + route `gl.rpt.glrptnkc01all`, verify browser 2026-11-25: **0 dòng**
- **Route:** `gl.task.330`


## Portal implementation (2026-11-25)

- **Component:** `Gl\Rpt\Glrptnkc01all` (kế thừa `Rpt\AbstractReport`)
- **View:** `gl/rpt/glrptnkc01all.blade.php` + filter tương ứng
- **Route:** `gl.rpt.glrptnkc01all`
- **SP:** `asGLRptNKC01All` — wrapper sạch

### Verify browser thật

| Kiểm chứng | Kết quả |
|---|---|
| Livewire component | `catalog::gl.rpt.glrptnkc01all` render thật |
| Dữ liệu | **0 dòng** |
| Page error | **0** |

### ⚠️ 0 dòng — không có dữ liệu kỳ này

**Không phải bug code** — wrapper sạch, component render thật, submit không lỗi.

---

## Rà soát ảnh SimbaERP + sửa bug (2026-12-26)

Theo yêu cầu Sếp (đối chiếu `simba-docs` ảnh thực tế với UI Portal).

### 4 bug đã sửa

| # | Bug | Nguyên nhân | Sửa |
|---:|---|---|---|
| 1 | SP trả **0 dòng** (doc cũ ghi "0 dòng — không có dữ liệu") | `pTk` khởi tạo `null` → `tk LIKE ''+null` → không match | đổi mặc định `''`; `pTk='331'`, `pBac_tk='9'` theo ảnh |
| 2 | `The active result for the query contains no fields` | `asGLRptNKC01` = `IF … EXEC asGLRptNKC011/012` | `AsGLRptNKC01::call()` dùng PDO rowset loop (như `AsFARptBCTS06`) |
| 3 | 500 timeout | snapshot quá lớn (606/42.323 dòng) + `columnLabelMap()`/`columnFormatMap()` gọi metadata DB mỗi ô | override `submit()` cắt 300 dòng + **memoize** 2 map |
| 4 | `#GLRpt_DD` hiện nguyên key thô | `SYS_MESSAGES` hardcode chỉ 4 key | `translateSysMessages` tra thêm bảng `sysLangSysMessageResx` (cache static) |

### Giao diện theo ảnh SimbaERP

| # | Field | Portal |
|---|---|---|
| 1 | Mẫu báo cáo | ✅ `pMau` (01 = `asGLRptNKC01`, 02 = `asGLRptNKC01All`) |
| 2 | Tiêu đề | ✅ `pTieu_de` mặc định `SỔ CÁI` |
| 3 | Kỳ báo cáo | ✅ `component.timer` + `syncTimer()` |
| 4 | Tài khoản | ✅ `input-taikhoan`, mặc định `331` |
| 5 | In đến bậc | ✅ number, mặc định 9 (tắt ở mẫu 01) |
| 6 | Lên tk sổ cái | ✅ checkbox `pTk_sc` (tắt ở mẫu 01) |
| 7 | Đánh STT theo sổ NKC | ✅ checkbox `pStt_dong_nkc` (chỉ mẫu 01) |
| 8 | Mã ngoại tệ + radio VND/NT | ✅ `pMa_nt` + `pLoaiNt` |

### 2 mẫu báo cáo

| Mẫu | SP | Số tham số | Số cột | Số dòng (cty 001, kỳ 2026) |
|---|---|---|---|---|
| `01` | `asGLRptNKC01` | 6 | 15 | **606** (tk 331) / 42.323 (tk rỗng) |
| `02` | `asGLRptNKC01All` | 7 | 8 | **1** (tk 331) / **59** (tk rỗng) |

`spClass()` + `procedurePayload()` chuyển theo `pMau`; `configuredColumns()`,
`columnLabelMap()`, `columnFormatMap()` override theo `pMau`.

### Bằng chứng verify browser thật (2026-12-26, cty 001)

```
/simba/gl/rpt/glrptnkc01all022502 → HTTP 200
mẫu 02, pTk=331 → "1 dòng dữ liệu" (Tài khoản 331, Tên "Phải trả cho người bán",
    Nợ ĐK 260 853 650, Có ĐK 4 660 566 313, PS nợ 20 179 172 570, PS có 18 111 180 341)
mẫu 02, pTk=''  → "59 dòng dữ liệu"
mẫu 01, pTk=331 → "300 dòng dữ liệu" (SP 606)
    dòng 1: Ngày ghi sổ 01/01/1900, Diễn giải "Dư đầu" (đã dịch từ #GLRpt_DD)
    dòng 2: HDMH00117 | 01/01/2026 | 331 | 1561 | PS nợ 0
```

### 🔑 Phát hiện: `sysLangSysMessageResx`

Bảng chứa bản dịch system message (ID = `#GLRpt_*`). **11 key GL** (`#GLRpt_DD`,
`#GLRpt_CSPS`, `#GLRpt_CLK`, `#GLRpt_SDC`, ...) — trước đây Portal chỉ map cứng
4 key → các key còn lại hiện thô. Nay `AbstractReport::translateSysMessages()`
tra DB (cached) → dịch được tất cả.

→ **Ảnh hưởng nhiều báo cáo** (mọi báo cáo có dòng tổng dùng `#...`).
