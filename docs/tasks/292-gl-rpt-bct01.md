# Task 292: GLRptBCT01

- **API docs:** [api/292.md](../api/292.md) — READ-ONLY BCT01 (asGLRptBCT01) (2026-12-28)

## Nhom: GL (So cai tong hop)

## Muc tieu
Chuyen doi module bao cao BCT01 (Bang can doi phat sinh) tu .NET sang PHP Laravel.

## Chi tiet
- **DLL:** GLRptBCT01.dll
- **Assembly Title:** Bang can doi phat sinh
- **Version:** 9.1.0.0
- **Namespace:** `AsiaErp.UserInterface`
- **Company:** Asia Software Development JSC
- **Ma_ct:** GL

## Form classes

### 1. frmGLRptBCT01
- **Ke thua:** frmReport
- **Loai:** Bao cao Drilldown

---

## Controls

| Control | Type | Mo ta |
|---------|------|-------|
| txtTk | AsTextBox | Tai khoan |
| txtBac | AsTextNumeric | Bac tai khoan (default = 9) |

---

## Stored Procedures

| SP Name | Mo ta |
|---------|-------|
| SP_GL_RPT_BCT01_GET | Lay du lieu BCT01 |
| SP_GL_RPT_BCT01_DRILL | Lay chi tiet drilldown |

---

## Business Logic

1. **Tai khoan:** Nhap tai khoan can xem
2. **Bac:** So bac hien thi (default = 9 hien thi tat ca)
3. **Drilldown:** Click vao tai khoan de xem chi tiet

---

## Mapping PHP

### 1. Report Service

```php
// diepxuan/laravel-simba/src/Services/GL/BCT01ReportService.php
namespace Diepxuan\Simba\Services\GL;

class BCT01ReportService
{
    public function getReport(string $tk, int $bac = 9): array;
    public function getDrilldown(string $tk, int $nam, int $ky): array;
}
```

---

## Dependencies

| Loai | Package | File | Ghi chu |
|------|---------|------|---------|
| Service | laravel-simba | BCT01ReportService.php | Chinh |

---

## Progress Checklist

- [ ] Phan tich yeu cau & review DLL
- [ ] Tao Report Service
- [ ] Tao Livewire Components
- [ ] Tao Views
- [ ] Them Routes
- [ ] Test report generation
---
## Audit Status
- **Ngày audit:** 2026-05-10
- **Kết quả:** PENDING — spec đầy đủ, chưa implement

## Portal implementation status

- **Status:** DONE — component `Gl\Rpt\Glrptbct01` + route `gl.rpt.glrptbct01`, verify browser 2026-11-25
- **Route:** `gl.rpt.glrptbct01`
- **Source:** `docs/project/simba-router-menu-matrix.md`, `SimbaRouteRegistry` / registry tương ứng.
- **Note:** Không code lại route đã có; execute SP/write vẫn chỉ mở khi metadata payload đã audit đủ.

## Portal implementation (2026-11-25)

- **Component:** `Diepxuan\Catalog\Http\Livewire\Gl\Rpt\Glrptbct01` (kế thừa `Rpt\AbstractReport`)
- **View:** `gl/rpt/glrptbct01.blade.php` + filter `gl/rpt/filters/glrptbct01.blade.php`
- **Route:** `gl.rpt.glrptbct01` (auto-registration)
- **SP:** `asGLRptBCT01` qua wrapper `AsGLRptBCT01` (**8 tham số** khớp docs)
- **Menu:** `02.40.02` — "Bảng kê hoá đơn, chứng từ HHDV mua vào"

### Đối chiếu form gốc `frmGLRptBCT01.LoadData()`

| Tham số SP | Nguồn từ form gốc |
|---|---|
| `pMa_cty` | `CompanyInformations.CompanyID` |
| `pNgay1` / `pNgay2` | `txtNgay1.Value` / `txtNgay2.Value` |
| `pThue_suat` | `txtThue_suat.Value` |
| `pTk_thue` | `txtTk.Text` ("Tài khoản thuế") |
| `pTk_du` | `txtTk_Du.Text` ("Tài khoản đ/ư") |
| `pMa_bp` | `txtMa_Bp.Text` ("Mã bộ phận") |
| `pMau_bc` | `cboMau_bc.SelectedIndex` |

### Verify browser thật

| Kiểm chứng | Kết quả |
|---|---|
| `/simba/gl/rpt/glrptbct01` | **HTTP 200**, title "Bảng kê hoá đơn, chứng từ HHDV mua vào [SimbaERP]" |
| Số field lọc | **6** |
| Bấm "Thực hiện" | SP gọi **thành công**, không `errorMessage` |
| Số dòng | **0** — công ty 001 không có dữ liệu kế toán |
| Page error | **0** |

> Component **63 dòng** nhờ `AbstractReport`.

---

## Rà soát ảnh SimbaERP + sửa 2 bug (2026-12-26)

### Ảnh SimbaERP đối chiếu

Ảnh `glrptbct01-bang-ke-hoa-don-mua-vao-loc.webp`:
Mẫu báo cáo `1. Bảng kê hoá đơn, chứng từ hàng hoá, dịch vụ mua vào`
| Tiêu đề `BẢNG KÊ HOÁ ĐƠN, CHỨNG TỪ HÀNG HOÁ, DỊCH VỤ MUA VÀO`
| Kỳ báo cáo (tháng 12 + 01/12–31/12/2026)
| **Thuế suất `0.00`** | **Tài khoản thuế `331`** | **Tài khoản đ/ư** | **Mã bộ phận**.

### 🔑 2 BUG ĐÃ SỬA

| # | Bug | Chi tiết |
|---:|---|---|
| 1 | **`pThue_suat` mặc định `10`** | phải **`0`** — form gốc `txtThue_suat.Text = "0.00"` + ảnh `0.00`; SP `@pThue_suat INT = 5` với comment **"Neu = 0 thi lay het"** |
| 2 | **`pTk_thue` mặc định trống** | phải **`331`** — ảnh `331`, form gốc `txtTk`; SP `@pTk_thue NVARCHAR(20)='13311'` |

→ Trước đây component: `public ?int $pThue_suat = 10;` · `public string $pTk_thue = '';`
→ Đã sửa: `public int $pThue_suat = 0;` · `public string $pTk_thue = '331';`

### Sửa khác

- `pNgay1`/`pNgay2` `?string = null` → `string = ''` + `component.timer` +
  `syncTimer()`
- Thêm `pMau`, `pTieu_de` = `BẢNG KÊ HOÁ ĐƠN, CHỨNG TỪ HÀNG HOÁ, DỊCH VỤ MUA VÀO`
- 5 label thô → **5 field** theo ảnh; `Tài khoản thuế`/`Tài khoản đ/ư` dùng
  `input-taikhoan`

### Tham số SP — 8/8

`@pMa_cty, @pNgay1, @pNgay2, @pThue_suat INT, @pTk_thue, @pTk_du, @pMa_bp,
@pMau_bc INT` = `LoadData()` (CompanyID, `txtNgay1`, `txtNgay2`, `txtThue_suat`,
`txtTk`, `txtTk_Du`, `txtMa_Bp`, `cboMau_bc.SelectedIndex`).

### ⚠️ Dữ liệu thật (cty 001)

SP trả **1 dòng header** `#GLRpt_TPS` (20 cột) với mọi kỳ (2026-12, 2026-01..12,
2026-01) — module GL **chưa có chứng từ mua vào** ở cty 001. Test nhiều tổ hợp
(`pThue_suat` 0/10, `pTk_thue` 331/'', `pMau_bc` 0/1) đều 1 dòng header.

### Giao diện theo ảnh (5 field)

| # | Field | Portal |
|---|---|---|
| 1 | Mẫu báo cáo | ✅ `pMau` = `01` |
| 2 | Tiêu đề | ✅ `pTieu_de` = `BẢNG KÊ HOÁ ĐƠN, CHỨNG TỪ HÀNG HOÁ, DỊCH VỤ MUA VÀO` |
| 3 | Kỳ báo cáo | ✅ `component.timer` + `syncTimer()` |
| 4 | **Thuế suất** | ✅ `pThue_suat` = **0** (`0.00` theo ảnh) |
| 5 | **Tài khoản thuế** | ✅ `input-taikhoan`, mặc định **`331`** |
| 6 | **Tài khoản đ/ư** | ✅ `input-taikhoan wire:model="pTk_du"` |
| 7 | **Mã bộ phận** | ✅ `pMa_bp` |

→ Trước đây 5 label thô (`Từ ngày`, `Đến ngày`, `Mã bộ phận`, `Thuế suất`,
`Tài khoản thuế`, `Tài khoản đ/ư`).

### Bằng chứng verify browser thật (2026-12-26, cty 001)

```
/simba/gl/rpt/glrptbct01 → 200
labels: Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Chọn thời gian | Thuế suất
  | Tài khoản thuế | Tài khoản đ/ư | Mã bộ phận
default: pThue_suat=0, pTk_thue=331, kỳ 2026-12-01..2026-12-31
submit kỳ 2026-12 → "1 dòng dữ liệu", errorMessage=null
```

### Ghi chú

- `pMau_bc` là **SelectedIndex** (0 = mẫu 01), khác với BCT02 (`pThue_suat=0.00`,
  `pTk=331`) nhưng BCT01 có **8 tham số** (BCT02 chỉ 6, không có `pMa_bp`/`pMau_bc`).
- `pThue_suat = 0` = "lấy hết" theo comment SP — đúng với ý nghĩa form gốc.
