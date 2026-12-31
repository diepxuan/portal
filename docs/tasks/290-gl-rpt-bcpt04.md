# Task 290: GLRptBCPT04

- **API docs:** [api/290.md](../api/290.md) — READ-ONLY BCPT04 (asGLRptBCPT04) (2026-12-28)

## Nhom: GL (So cai tong hop)

## Muc tieu
Chuyen doi module bao cao BCPT04 tu .NET sang PHP Laravel.

## Chi tiet
- **DLL:** GLRptBCPT04.dll
- **Assembly Title:** Báo cáo biến động tài sản cố định
- **Version:** 9.1.0.0
- **Namespace:** `AsiaErp.UserInterface`
- **Company:** Asia Software Development JSC
- **Ma_ct:** GL

## Form classes

### 1. frmGLRptBCPT04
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
| SP_GL_RPT_BCPT04_GET | Lay du lieu BCPT04 |

---

## Business Logic

1. **Tham so:** Nam va Ky ke toan
2. **Dieu kien:** Loc theo ky ke toan trong nam

---

## Mapping PHP

### 1. Report Service

```php
// diepxuan/laravel-simba/src/Services/GL/BCPT04ReportService.php
namespace Diepxuan\Simba\Services\GL;

class BCPT04ReportService
{
    public function getReport(int $nam, int $ky): array;
}
```

---

## Dependencies

| Loai | Package | File | Ghi chu |
|------|---------|------|---------|
| Service | laravel-simba | BCPT04ReportService.php | Chinh |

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

- **Status:** DONE — component `Gl\Rpt\Glrptbcpt04` + route `gl.rpt.glrptbcpt04`, verify browser 2026-11-25
- **Route:** `gl.rpt.glrptbcpt04`

## Portal implementation (2026-11-25)

- **Component:** `Diepxuan\Catalog\Http\Livewire\Gl\Rpt\Glrptbcpt04` (kế thừa `Rpt\AbstractReport`)
- **View:** `gl/rpt/glrptbcpt04.blade.php` + filter `gl/rpt/filters/glrptbcpt04.blade.php`
- **Route:** `gl.rpt.glrptbcpt04` (auto-registration theo convention)
- **SP:** `asGLRptBCPT04` qua wrapper `AsGLRptBCPT04` (**7 tham số** khớp docs)
- **Menu:** `02.60.11` — "Kết quả hoạt động kinh doanh theo kỳ"

### Đối chiếu form gốc `frmGLRptBCPT04.LoadData()`

| Tham số SP | Nguồn từ form gốc |
|---|---|
| `pMa_Cty` | `CompanyInformations.CompanyID` |
| `pNam` | `SystemInformations.FinancialYear` (năm tài chính) |
| `pThang1` | `Conversions.ToInteger(cboThang1.Text)` |
| `pThang2` | `Conversions.ToInteger(cboThang2.Text)` |
| `pQuyThang` | `cboQuy_Thang.SelectedIndex + 1` → **1 = Theo quý, 2 = Theo tháng** |
| `pMau` | `MyReportInfo.ma_mau` (mẫu báo cáo) |
| `pMa_bp` | `txtMa_bp.Text` |

Nhãn UI lấy từ `lbl*.Text`: "Kỳ này", "Từ tháng", "đến tháng", "Mã bộ phận".

### Verify browser thật

| Kiểm chứng | Kết quả |
|---|---|
| `/simba/gl/rpt/glrptbcpt04` | **HTTP 200**, title "Kết quả hoạt động kinh doanh theo kỳ [SimbaERP]" |
| Số field lọc | **5** (Năm, Từ tháng, Đến tháng, Kỳ báo cáo, Mã bộ phận) |
| Combo "Kỳ báo cáo" | 2 option **khớp form gốc**: Theo quý / Theo tháng |
| Bấm "Thực hiện" | SP gọi **thành công**, không `errorMessage` |
| Số dòng | **0** — công ty 001 không có dữ liệu kế toán |

> Component chỉ **59 dòng** nhờ kế thừa `AbstractReport` (so với ~250 dòng nếu viết độc lập).

---

## Rà soát ảnh SimbaERP + sửa bug (2026-12-27)

### Ảnh SimbaERP đối chiếu

Ảnh `glrptbcpt04-kqhd-kinh-doanh-theo-ky-loc.webp` (menu 02.60.11):
Mẫu báo cáo `1. Báo cáo kết quả hoạt động kinh doanh theo kỳ`
| Tiêu đề `BÁO CÁO KẾT QUẢ HOẠT ĐỘNG KINH DOANH THEO KỲ`
| **Từ tháng → đến tháng** (1 → 1) | **Quý / Tháng** (`Theo quý`)
| **Mã bộ phận** | nút `Thực hiện`.

⚠️ Ảnh **KHÔNG có ô "Năm"** — form gốc lấy `SystemInformations.FinancialYear`
(chọn năm làm việc ở thanh trên cùng toàn cục).

### 🔑 BUG: `pMau = ''` → SP trả **0 dòng**

| Payload | Số dòng / cột |
|---|---:|
| **`pMau=''`** (code cũ) | **0** |
| **`pMau='01'`** (đúng `sysReportInfo.ma_mau`) + tháng 1..12 | **164 dòng / 20 cột** |
| `pMau='01'` quý (`pQuyThang=1`) tháng 1..12 | 164 |
| `pMau='01'` tháng (`pQuyThang=2`) tháng 1..12 | 492 |
| tháng 1..1 | 41 |

**Đã sửa:** `pMau` `''` → **`'01'`** (mau 01 của `sysReportInfo` menu 02.60.11).

### Sửa khác (theo ảnh)

| # | Bug | Chi tiết |
|---:|---|---|
| 1 | thiếu **Mẫu báo cáo** | thêm `pMau` input `01` |
| 2 | thiếu **Tiêu đề** | thêm `pTieu_de` = `BÁO CÁO KẾT QUẢ HOẠT ĐỘNG KINH DOANH THEO KỲ` |
| 3 | **"Năm" hiển thị** nhưng ảnh không có | ẩn `pNam` (hidden) — vẫn gửi payload (form gốc `FinancialYear`) |
| 4 | 2 dòng "Từ tháng"/"Đến tháng" | gộp 1 dòng **Từ tháng → đến tháng** như ảnh |
| 5 | nhãn **Kỳ báo cáo** | ảnh dùng **`Quý / Tháng`** → đổi nhãn |

### 🔑 `@pQuyThang` — 2 lựa chọn (form gốc `cboQuy_Thang`)

| Giá trị | Nhãn |
|---|---|
| **`1`** | Theo **quý** (`"Theo quý"`) |
| `2` | Theo **tháng** (`"Theo tháng"`) |

Form gốc `LoadData()`: `pQuyThang = cboQuy_Thang.SelectedIndex + 1` — đúng
khớp `QUY_THANG_OPTIONS = ['1' => 'Theo quý', '2' => 'Theo tháng']`.

### Tham số SP — 7/7

`@pMa_Cty, @pNam, @pThang1, @pThang2, @pQuyThang, @pMau, @pMa_bp` = `LoadData()`
(CompanyID, `FinancialYear`, `cboThang1.Text`, `cboThang2.Text`,
`cboQuy_Thang.SelectedIndex+1`, `MyReportInfo.ma_mau`, `txtMa_bp`).

### Giao diện theo ảnh (5 field)

| # | Field | Portal |
|---|---|---|
| 1 | Mẫu báo cáo | ✅ `pMau` = `01` |
| 2 | Tiêu đề | ✅ `pTieu_de` |
| 3 | **Từ tháng → đến tháng** | ✅ 2 select 1 dòng |
| 4 | **Quý / Tháng** | ✅ `pQuyThang` (2) |
| 5 | **Mã bộ phận** | ✅ `pMa_bp` |
| — | Năm | hidden (ảnh không có) |

### Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/gl/rpt/glrptbcpt04 → 200
labels: Mẫu báo cáo | Tiêu đề | Từ tháng | Quý / Tháng | Mã bộ phận
default: pMau=01, pQuyThang=1, pThang1=1, pThang2=12, pNam=2026
submit tháng 1..12 → "164 dòng dữ liệu", errorMessage=null (TRƯỚC: 0 dòng)
```

### Ghi chú

- Trước đây `pMau=''` → báo cáo luôn **0 dòng** ở mọi kỳ.
- Ảnh có "Mẫu báo cáo" với 1 lựa chọn `1. Báo cáo kết quả hoạt động kinh doanh theo kỳ`.
