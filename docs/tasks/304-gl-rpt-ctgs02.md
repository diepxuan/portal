# Task 304: GLRptCTGS02

- **API docs:** [api/304.md](../api/304.md) — READ-ONLY CTGS02 (asGLRptCTGS02, đủ pCtu1/pCtu2) (2026-12-28)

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

## Rà soát ảnh SimbaERP + sửa bug (2026-12-26)

### Ảnh SimbaERP đối chiếu

Ảnh `glrptctgs02-chung-tu-ghi-so-loc.webp`:
Mẫu báo cáo `1. Chứng từ ghi sổ` | Tiêu đề `CHỨNG TỪ GHI SỔ`
| Kỳ báo cáo (tháng 12 + 01/12–31/12/2026)
| **Chứng từ từ số → đến số** | Mã ngoại tệ + radio VND/Ngoại tệ.

### 🔑 3 BUG ĐÃ SỬA (đều là `pCtu2`)

| # | Bug | Chi tiết |
|---:|---|---|
| 1 | Component **không khai báo property `pCtu2`** | docblock nói có "6 tham số" nhưng class chỉ khai báo `pCtu1` |
| 2 | `procedurePayload()` **không truyền `pCtu2`** | gửi 4/5 |
| 3 | Wrapper `AsGLRptCTGS02` gửi **4/5** tham số | **thiếu `pCtu2`** — SP có `@pCtu2 NVARCHAR(12)=''` |

Filter lại bind `wire:model="pCtu2"` → ô "đến số" **vô dụng (bug im lặng)**.

**Đã sửa:** thêm property `pCtu2`; payload gửi `pCtu2`; wrapper thêm `'pCtu2' => $paramObj->pCtu2 ?? ''`.

### Giao diện theo ảnh

| # | Field | Portal |
|---|---|---|
| 1 | Mẫu báo cáo | ✅ `pMau` = `01` |
| 2 | Tiêu đề | ✅ `pTieu_de` = `CHỨNG TỪ GHI SỔ` |
| 3 | Kỳ báo cáo | ✅ `component.timer` + `syncTimer()` |
| 4 | Chứng từ từ số | ✅ `pCtu1` |
| 5 | **Chứng từ đến số** | ✅ `pCtu2` (mới) |
| 6 | Mã ngoại tệ + radio VND/NT | ✅ `pMa_Nt` + `pLoaiNt` (**UI-only** — SP không có `@pMa_Nt`) |

### ⚠️ 0 dòng — chứng minh nguyên nhân

SP `asGLRptCTGS02` lọc `glct.so_lo BETWEEN @pCtu1 AND @pCtu2` rồi cập nhật
`dien_giai` từ bảng **`glctgs`**:

| Bảng | Số dòng |
|---|---:|
| `GlCtGs` | **0** |
| `GlDmCtgs` | 52 |

→ Công ty 001 dùng Nhật ký chung, không dùng Chứng từ ghi sổ → báo cáo luôn
0 dòng (đã test `pCtu2` = `''`, `'zzzzzz'`, `'zzzzzzzzzzzz'`) — **không phải bug code**.

### Bằng chứng verify browser thật (2026-12-26, cty 001)

```
/simba/gl/rpt/glrptctgs02 → HTTP 200
labels: Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Chứng từ từ số | Mã ngoại tệ | VND | Ngoại tệ
hasCtu2=true, pCtu2="" → set 'zzzzzzzzzzzz' OK
kỳ 2026-12-01..2026-12-31 → 0 dòng, errorMessage=null
```

### Ghi chú

- Doc cũ ghi *"procedures.md chỉ ghi 5 (thiếu pCtu2)"* — sai: **SP thật có 5 tham
  số gồm `@pCtu2`**; `procedures.md` ghi 5 (thiếu pCtu2) là **docs sai**, wrapper
  cũng chỉ gửi 4 → cả hai đều thiếu.
