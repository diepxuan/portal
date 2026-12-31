# Task 291: GLRptBCPT05

- **API docs:** [api/291.md](../api/291.md) — READ-ONLY BCPT05 (asGLRptBCPT05) (2026-12-28)

## Nhom: GL (So cai tong hop)

## Muc tieu
Chuyen doi module bao cao BCPT05 tu .NET sang PHP Laravel.

## Chi tiet
- **DLL:** GLRptBCPT05.dll
- **Assembly Title:** Báo cáo biến động tài sản cố định
- **Version:** 9.1.0.0
- **Namespace:** `AsiaErp.UserInterface`
- **Company:** Asia Software Development JSC
- **Ma_ct:** GL

## Form classes

### 1. frmGLRptBCPT05
- **Ke thua:** frmReport
- **Loai:** Bao cao BCTC (Drilldown)

---

## Controls

| Control | Type | Mo ta |
|---------|------|-------|
| cboNam | ComboBox | Nam bao cao |
| cboKy | ComboBox | Ky ke toan |

---

## Stored Procedures

| SP Name | Mo ta |
|---------|-------|
| SP_GL_RPT_BCPT05_GET | Lay du lieu BCPT05 |

---

## Business Logic

1. **Tham so:** Nam va Ky ke toan
2. **Dieu kien:** Loc theo ky ke toan trong nam

---

## Mapping PHP

### 1. Report Service

```php
// diepxuan/laravel-simba/src/Services/GL/BCPT05ReportService.php
namespace Diepxuan\Simba\Services\GL;

class BCPT05ReportService
{
    public function getReport(int $nam, int $ky): array;
}
```

---

## Dependencies

| Loai | Package | File | Ghi chu |
|------|---------|------|---------|
| Service | laravel-simba | BCPT05ReportService.php | Chinh |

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

- **Status:** DONE — component `Gl\Rpt\Glrptbcpt05` + route `gl.rpt.glrptbcpt05`, verify browser 2026-11-25
- **Route:** `gl.rpt.glrptbcpt05`

## Portal implementation (2026-11-25)

- **Component:** `Diepxuan\Catalog\Http\Livewire\Gl\Rpt\Glrptbcpt05` (kế thừa `Rpt\AbstractReport`)
- **View:** `gl/rpt/glrptbcpt05.blade.php` + filter `gl/rpt/filters/glrptbcpt05.blade.php`
- **Route:** `gl.rpt.glrptbcpt05` (auto-registration)
- **SP:** `asGLRptBCPT05` qua wrapper `AsGLRptBCPT05` (**12 tham số** khớp docs)
- **Menu:** `02.60.14` — "So sánh tình hình thực hiện ngân sách"

### Đối chiếu form gốc `frmGLRptBCPT05.LoadData()`

| Tham số SP | Nguồn từ form gốc |
|---|---|
| `pMa_cty` | `CompanyInformations.CompanyID` |
| `pNam` | `DateAndTime.Year(txtNgay1.Value)` — **năm lấy từ ngày bắt đầu** |
| `pTK` | `txtTk.Text` |
| `pMa_phi` | `txtMa_phi.Text` |
| `pMa_BP` | `txtMa_bp.Text` |
| `pMa_spct` | `txtMa_spct.Text` |
| `pNgay1` / `pNgay2` | `txtNgay1.Value` / `txtNgay2.Value` |
| `pGroup1..pGroup4` | 4 combo nhóm cấp (`cboNhom_cap1..4` → `.SelectedItem.Key`) |

### Combo nhóm cấp — đúng `DataSource4CBO` gốc

| Key | Nhãn |
|---|---|
| `''` | Tất cả |
| `TK` | Tài khoản |
| `ma_bo` | Mã bộ phận |
| `ma_phi` | Mã phí |
| `ma_spct` | Mã sản phẩm công trình |

### Verify browser thật

| Kiểm chứng | Kết quả |
|---|---|
| `/simba/gl/rpt/glrptbcpt05` | **HTTP 200**, title "So sánh tình hình thực hiện ngân sách [SimbaERP]" |
| Số field lọc | **10** (2 ngày + 4 mã + 4 nhóm cấp) |
| Combo nhóm cấp | 5 option **khớp form gốc** |
| Bấm "Thực hiện" | SP gọi **thành công**, không `errorMessage` |
| Số dòng | **0** — công ty 001 không có dữ liệu kế toán |

> Component **85 dòng** nhờ `AbstractReport`.

---

## Rà soát ảnh SimbaERP + sửa bug (2026-12-27)

### Ảnh SimbaERP đối chiếu

Ảnh `glrptbcpt05-so-sanh-tinh-hinh-thuc-hien-ngan-sach-loc.webp` (menu 02.60.14):
Mẫu báo cáo `1. So sánh tình hình thực hiện ngân sách`
| Tiêu đề `SO SÁNH TÌNH HÌNH THỰC HIỆN NGÂN SÁCH`
| Kỳ báo cáo (tháng 1 + 01/01–31/01/2026)
| **Tài khoản `241`** | **Mã bộ phận** | **Mã phí** | **Mã spct**
| **Nhóm cấp 1..4** (4 combo) | **Mã ngoại tệ** + radio VND/Ngoại tệ.

### 🔑 BUG ĐÃ SỬA

| # | Bug | Chi tiết |
|---:|---|---|
| 1 | **`pTk = ''`** | ảnh `Tài khoản 241` → **`'241'`** |
| 2 | **`pNgay1`/`pNgay2` = `null`** | → `string ''` + `component.timer` + `syncTimer()` |
| 3 | thiếu **Mẫu báo cáo / Tiêu đề** | thêm `pMau`=`01`, `pTieu_de`=`SO SÁNH TÌNH HÌNH THỰC HIỆN NGÂN SÁCH` |
| 4 | **thiếu 4 combo Nhóm cấp 1..4** | filter cũ chỉ có 6 ô (`Từ ngày`, `Đến ngày`, `Mã SPCT`, `Tài khoản`, `Mã phí`, `Mã bộ phận`) — **không có Nhóm cấp 1/2/3/4** (payload vẫn gửi `pGroup1..4` nhưng không có UI) → thêm 4 select |

### 🔑 `@pGroup1..4` — 5 lựa chọn (form gốc `DataSource4CBO`)

| Key | Nhãn |
|---|---|
| `""` | Tất cả (mặc định, `SelectedIndex = 0`) |
| `TK` | Tài khoản |
| `ma_bo` | Mã bộ phận |
| `ma_phi` | Mã phí |
| `ma_spct` | Mã sản phẩm công trình |

Form gốc `InitOtherComponents()`: `DictionaryEntry("", "")`, `("TK", cbo.Items[0])`,
`("ma_bo", Items[1])`, `("ma_phi", Items[2])`, `("ma_spct", Items[3])` —
khớp `GROUP_OPTIONS` trong component.

### 🔑 `@pNam` — suy từ `pNgay1` (form gốc `Year(txtNgay1.Value)`)

Đã đúng: `'pNam' => (int) date('Y', strtotime($this->pNgay1))`.

### ⚠️ `Mã ngoại tệ` — UI-only (SP không có tham số)

Ảnh có ô `Mã ngoại tệ` + radio VND/Ngoại tệ; form gốc `GetFilterTitle()` nhắc
`txtMa_Nt` nhưng **SP `asGLRptBCPT05` không có tham số ngoại tệ** (12 tham số:
`@pMa_cty, @pNam, @pTK, @pMa_phi, @pMa_BP, @pMa_spct, @pNgay1, @pNgay2, @pGroup1..4`)
→ Portal hiển thị disable, **không gửi payload** (không bịa tham số).

### Tham số SP — 12/12

`@pMa_cty, @pNam, @pTK, @pMa_phi, @pMa_BP, @pMa_spct, @pNgay1, @pNgay2,
@pGroup1, @pGroup2, @pGroup3, @pGroup4` = `LoadData()`.

### ⚠️ Dữ liệu thật: **0 dòng** (bảng `glbudget` TRỐNG)

| Bảng | Số dòng |
|---|---:|
| **`glbudget`** | **0** |
| `glct` | 812.042 |

SP đọc `glbudget` (ngân sách) JOIN `glct` → không có dự toán → **0 dòng** mọi kỳ
(đúng dữ liệu, KHÔNG phải lỗi). Đã test `pTk=''`/`'241'`, kỳ tháng/năm, `pNgay=null`
— tất cả 0 dòng.

### Giao diện theo ảnh (12 field)

Mẫu báo cáo · Tiêu đề · Kỳ báo cáo (`component.timer`) · **Tài khoản `241`** ·
**Mã bộ phận** · **Mã phí** · **Mã spct** · **Nhóm cấp 1..4** (4 select, 5 lựa
chọn) · **Mã ngoại tệ** + radio VND/Ngoại tệ (UI-only, disable)

→ Trước đây 6 ô; thiếu Mẫu báo cáo / Tiêu đề / timer / 4 Nhóm cấp / Mã ngoại tệ.

### Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/gl/rpt/glrptbcpt05 → 200
labels: Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Chọn thời gian | Tài khoản
  | Mã bộ phận | Mã phí | Mã spct | Nhóm cấp 1 | Nhóm cấp 2 | Nhóm cấp 3
  | Nhóm cấp 4 | Mã ngoại tệ | VND | Ngoại tệ
default: pTk=241, pGroup1='', pMau=01, kỳ 2026-01-01..2026-01-31
submit → 0 dòng, errorMessage=null, KHÔNG 500
```

### Ghi chú

- `glbudget` trống là do dữ liệu, không phải lỗi Portal.
- Form gốc còn combo **Kiểu dự toán** (`cboKieu_DT`) — không có trên ảnh, không
  có trong SP → bỏ qua.
