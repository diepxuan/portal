# Task 304: GLRptCTGS02

## Nhom: GL (So cai tong hop)

## Muc tieu
Chuyen doi module Bang ke hoa don, chung tu hang hoa, dich vu mua vao (CTGS02) tu .NET sang PHP Laravel.

## Chi tiet
- **DLL:** GLRptCTGS02.dll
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

### Parameters

| Parameter | Mo ta |
|-----------|-------|
| CompanyID | Ma cong ty |
| ngay1, ngay2 | Ngay bat dau/ket thuc |
| so_ct | So chung tu tu/den |
| ma_nt | Ma ngoai te |

---

## Form classes

### 1. frmGLRptCTGS02
- **Ke thua:** frmReport
- **Chuc nang:** Bang ke hoa don, chung tu mua vao (v2)

### Controls

| Control | Type | Mo ta |
|---------|------|-------|
| cboKyBc | ComboBox | Chon ky bao cao |
| txtNgay1, txtNgay2 | AsMaskedTextBox | Ngay bat dau/ket thuc |
| txtSo_ct1, txtSo_ct2 | AsTextBox | So chung tu tu/den |
| cboMau_bc | ComboBox | Chon mau bao cao |
| txtMa_Nt | AsTextBox | Ma ngoai te |
| cmdOk, cmdCancel, cmdExcel, cmdModifyReport | Button | Nut dieu khien |
| dgvBC | DataGridView | Luoi hien thi (cho phep edit cot tag) |

---

## Stored Procedures

| SP Name | Mo ta |
|---------|-------|
| SP_GL_RPT_CTGS02_GET | Lay du lieu bang ke mua vao v2 |

### Parameters reference

```sql
EXEC SP_GL_RPT_CTGS02_GET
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
2. **Edit tag**: Cho phep edit cot tag trong luoi (dgvBC_CellEnter)
3. **Loc theo ngay**: Theo ngay chung tu
4. **Loc theo so CT**: Theo so chung tu tu/den

---

## Mapping PHP

### 1. Report Service

```php
// diepxuan/laravel-simba/src/Services/GL/CTGS02Service.php
namespace Diepxuan\Simba\Services\GL;

class CTGS02Service
{
    public function getReport(array $params): array;
    public function updateTag(array $data): bool;
}
```

### 2. Livewire Component

```php
// diepxuan/laravel-catalog/src/Http/Livewire/GL/Baocao/Ctgs02.php
namespace Diepxuan\Catalog\Http\Livewire\GL\Baocao;

class Ctgs02 extends Component
{
    const MA_CT = 'GL';

    public ?Carbon $ngay1 = null;
    public ?Carbon $ngay2 = null;
    public ?string $so_ct1 = null;
    public ?string $so_ct2 = null;
    public ?string $ma_nt = null;
    public array $danhSach = [];
}
```

### 3. Views

```
resources/views/catalog/gl/baocao/
├── ctgs02.blade.php
└── _ctgs02-form.blade.php
```

### 4. Routes

```php
Route::get('/catalog/gl/baocao/ctgs02', [Ctgs02::class, 'render'])
    ->name('catalog.gl.baocao.ctgs02');
Route::post('/catalog/gl/baocao/ctgs02/update-tag', ...)
    ->name('catalog.gl.baocao.ctgs02.updateTag');
```

---

## Dependencies

| Loai | Package | File | Ghi chu |
|------|---------|------|---------|
| Service | laravel-simba | CTGS02Service.php | Chinh |
| Component | laravel-catalog | Ctgs02.php | Livewire |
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
- [ ] Test edit tag
- [ ] Test export Excel
- [ ] Integration test
---
## Audit Status
- **Ngày audit:** 2026-05-10
- **Kết quả:** PENDING — spec đầy đủ, chưa implement

## Portal implementation status

- **Status:** DONE (component) — `Gl\Rpt\Glrptctgs02` + route `gl.rpt.glrptctgs02`, verify browser 2026-11-25: render thật, **0 dòng** (công ty 001 dùng Nhật ký chung, không dùng CTGS)
- **Source:** `docs/project/simba-router-menu-matrix.md`, `SimbaRouteRegistry` / registry tương ứng.
- **Note:** Không code lại route đã có; execute SP/write vẫn chỉ mở khi metadata payload đã audit đủ.


## Portal implementation (2026-11-25)

- **Component:** `Gl\Rpt\Glrptctgs02` (kế thừa `Rpt\AbstractReport`)
- **View:** `gl/rpt/glrptctgs02.blade.php` + filter tương ứng
- **Route:** `gl.rpt.glrptctgs02`

### 🐛 Bug wrapper `AsGLRptCTGS02` — phát hiện tài liệu SAI

Em thử lần lượt 3 bộ tham số, mỗi lần đọc error message của SP:

| Thử | Số params | SP báo |
|---|---:|---|
| 1 | 6 (wrapper gốc + `pCtu2`) | `has too many arguments specified` |
| 2 | 5 (theo `procedures.md`, gồm `pMa_Nt`) | `@pMa_Nt is not a parameter for procedure asGLRptCTGS02` |
| 3 | **4** (`pMa_cty`, `pNgay_ct1`, `pNgay_ct2`, `pCtu1`) | ✅ **OK** |

**Kết luận: `procedures.md` SAI** — ghi có `pMa_Nt` nhưng SP thật **không có**.

**4 tham số đúng:** `pMa_cty`, `pNgay_ct1`, `pNgay_ct2`, `pCtu1`

> Đây là trường hợp **đầu tiên** docs ghi tham số SP không tồn tại. Trước đó
> docs chỉ thiếu hoặc sai tên.

### Verify browser thật

| Kỳ test | Số dòng | errorMessage |
|---|---:|---|
| 2026 | 0 | **null** ✅ |
| 2024 | 0 | **null** ✅ |

| Kiểm chứng | Kết quả |
|---|---|
| Livewire component | `catalog::gl.rpt.glrptctgs02` render thật |
| Page error | **0** |

### ⚠️ 0 dòng — nhất quán với hình thức kế toán

Cùng lý do với task 303, 327: công ty 001 dùng **Nhật ký chung**, không dùng
**Chứng từ ghi sổ**.

| Báo cáo | Số dòng |
|---|---:|
| `GLRptNKC02` (Nhật ký chung) | **109** ✅ |
| `GLRptCTGS01` | 0 |
| `GLRptCTGS02` | 0 |
| `GLRptBK01` | 1 (header) |

**Không phải bug code.**

---

## Rà soát ảnh SimbaERP + sửa 3 bug (2026-12-27)

### Ảnh SimbaERP đối chiếu

Ảnh `glrptctgs02-chung-tu-ghi-so-loc.webp`:
Mẫu báo cáo `1. Chứng từ ghi sổ` | Tiêu đề `CHỨNG TỪ GHI SỔ`
| Kỳ báo cáo (tháng 12 + 01/12–31/12/2026)
| **Chứng từ từ số → đến số** | **Mã ngoại tệ** + radio VND/Ngoại tệ | nút `Thực hiện`.

### 🔑 3 BUG ĐÃ SỬA

| # | Bug | Chi tiết |
|---:|---|---|
| 1 | **wrapper `AsGLRptCTGS02` thiếu `pCtu2`** | SP có **5 tham số** `@pMa_cty, @pNgay_ct1, @pNgay_ct2, @pCtu1, @pCtu2`; wrapper chỉ gửi 4. ⚠️ **ĐÍNH CHÍNH**: `@pCtu2 NVARCHAR(12) = ''` **có default** → gọi thiếu **KHÔNG lỗi SQL**, SP **âm thầm dùng default `''`** → bộ lọc "đến số" của người dùng bị **bỏ qua** (luôn tra `''`). Đã thêm `pCtu2` |
| 2 | **component thiếu property `$pCtu2`** | filter bind `wire:model="pCtu2"` (ô "đến số") nhưng component **không có property** → Livewire không nhận giá trị, không bao giờ tới SP; đã thêm property + payload |
| 3 | **`pNgay_ct1/pNgay_ct2/pCtu1` để `null`** | → `string = ''` + `component.timer` + `syncTimer()` |

**Đã sửa thêm:** `pMau` = `'01'`, `pTieu_de` = `CHỨNG TỪ GHI SỔ`; filter 4 ô →
**6 field** theo ảnh (thêm Mẫu báo cáo / Tiêu đề / timer / radio).

### ⚠️ `@pMa_Nt` — UI-only (SP không có tham số)

Form gốc `frmGLRptCTGS02.LoadData()` gửi 6 giá trị (có `txtMa_Nt`), **nhưng SP
`asGLRptCTGS02` không có `@pMa_Nt`** — bị comment: `--@pMa_Nt nvarchar(3)`.
→ Ảnh có ô `Mã ngoại tệ` + radio VND/Ngoại tệ, nhưng Portal **không gửi payload**
(hiển thị disable để không bịa tham số).

### Tham số SP — 5/5

`@pMa_cty, @pNgay_ct1, @pNgay_ct2, @pCtu1, @pCtu2` = `LoadData()` (bỏ `txtMa_Nt`).

### Dữ liệu thật

| Bảng | Số dòng |
|---|---:|
| **`glctgs`** | **0** (bảng TRỐNG) |
| `glct(001)` | 811.740 (2016-09-30 .. 2026-12-23) |

SP `asGLRptCTGS02` đọc `glct` LEFT/INNER JOIN `glctgs` theo `so_lo`/`ngay_lo` →
**0 dòng** với mọi kỳ 2026 — **đúng dữ liệu, KHÔNG phải lỗi**.

### Giao diện theo ảnh (6 field)

Mẫu báo cáo · Tiêu đề `CHỨNG TỪ GHI SỔ` · Kỳ báo cáo (`component.timer`) ·
**Chứng từ từ số → đến số** · **Mã ngoại tệ** + radio VND/Ngoại tệ (UI-only)

→ Trước đây 4 ô (`Từ ngày`, `Đến ngày`, `Số chứng từ`, `Mã ngoại tệ`); thiếu
Mẫu báo cáo / Tiêu đề / timer.

### Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/gl/rpt/glrptctgs02 → 200
labels: Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Chọn thời gian | Chứng từ từ số
  | Mã ngoại tệ | VND | Ngoại tệ
default: pCtu2='', kỳ 2026-12-01..2026-12-31
submit → 0 dòng dữ liệu, errorMessage=null, KHÔNG 500
```

### Ghi chú

- **3 mẫu cùng DLL**: menu 02.20.14 (CTGS02) + CTGS01/CTGS03/CTGS05 (DLL khác).
- Wrapper `AsGLRptCTGS02` trước đây bị **procedures.md ghi thiếu pCtu2** — đã
  ghi rõ trong docstring component.


---

### ĐÍNH CHÍNH kỹ thuật (2026-12-27, cùng ngày)

Sau khi kiểm chứng lại bằng `ProcedureCaller::call('asGLRptCTGS02', ...)`:

| Lời gọi | Kết quả thật |
|---|---|
| **4 key** (wrapper cũ, thiếu `pCtu2`) | **0 dòng — KHÔNG LỖI** (vì `@pCtu2 NVARCHAR(12) = ''` **có default**) |
| **5 key** (wrapper mới) | 0 dòng |

→ **KHÔNG** phải *"expects parameter '@pCtu2'"* như ghi ban đầu. Bug thật là
**bộ lọc "đến số" bị bỏ qua âm thầm** (SP dùng default `''`).

**Bài học audit:** `INFORMATION_SCHEMA.PARAMETERS.has_default_value` của SQL Server
**luôn = 0** với default viết trong T-SQL (`@p NVARCHAR(12) = ''`) — chỉ đúng với
default khai báo bằng `sp_bindefault`. → Muốn biết tham số có default phải **parse
`OBJECT_DEFINITION`**, không dùng `has_default_value`.

→ Vì vậy "audit 18 wrapper thiếu tham số" ở đợt 82 là **danh sách ứng viên**, KHÔNG
phải 18 bug lỗi SQL: chỉ những SP **không có default** (vd `asGLRptBCPT02` — cả 5
tham số đều không default → lỗi thật; `asGLRptCTGS02` — `pCtu1/pCtu2` có default)
mới gây lỗi.
