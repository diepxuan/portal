**API docs:** [api/289.md](../api/289.md) — READ-ONLY asGLRptBCPT03 (2026-12-28)

# Task 289: GLRptBCPT03

## Nhom: GL (So cai tong hop)

## Muc tieu
Chuyen doi module bao cao BCPT03 tu .NET sang PHP Laravel.

## Chi tiet
- **DLL:** GLRptBCPT03.dll
- **Assembly Title:** Báo cáo biến động tài sản cố định
- **Version:** 9.1.0.0
- **Namespace:** `AsiaErp.UserInterface`
- **Company:** Asia Software Development JSC
- **Ma_ct:** GL

## Form classes

### 1. frmGLRptBCPT03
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
| SP_GL_RPT_BCPT03_GET | Lay du lieu BCPT03 |

---

## Business Logic

1. **Tham so:** Nam va Ky ke toan
2. **Dieu kien:** Loc theo ky ke toan trong nam

---

## Mapping PHP

### 1. Report Service

```php
// diepxuan/laravel-simba/src/Services/GL/BCPT03ReportService.php
namespace Diepxuan\Simba\Services\GL;

class BCPT03ReportService
{
    public function getReport(int $nam, int $ky): array;
}
```

---

## Dependencies

| Loai | Package | File | Ghi chu |
|------|---------|------|---------|
| Service | laravel-simba | BCPT03ReportService.php | Chinh |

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

- **Status:** DONE (component) — `Gl\Rpt\Glrptbcpt03` + route `gl.rpt.glrptbcpt03`, verify browser 2026-11-25: **0 dòng**, không lỗi
- **Route:** `gl.task.289`


## Portal implementation (2026-11-25)

- **Component:** `Gl\Rpt\Glrptbcpt03` (kế thừa `Rpt\AbstractReport`)
- **Route:** `gl.rpt.glrptbcpt03`
- **SP:** `asGLRptBCPT03` — **6 tham số**

### 🔧 Hoàn thiện wrapper RỖNG

Trước đây `AsGLRptBCPT03` tồn tại nhưng **mảng tham số rỗng** (`[]`) → không gọi được SP.

Em đã:
1. Đọc form gốc `frmGLRptBCPT03.LoadData()` → 5 tham số
2. SP báo thiếu `@pLoai` → phát hiện tham số thứ 6 không có trong form
3. Thử vị trí `pLoai`: đặt thứ 2 → OK

**6 tham số đúng:** `pMa_Cty`, `pLoai`, `pThang`, `pNam`, `pSo_ky`, `pMau`

### 🎯 Phát hiện: form gốc THIẾU tham số

Form gốc **không có** `txtLoai` nhưng SP **yêu cầu** `@pLoai`.

Đây là **trường hợp ngược** với các task trước (form gửi tham số SP không nhận).
Lần này: **SP cần tham số form không gửi**.

→ Càng khẳng định: **error message của SP là nguồn duy nhất đáng tin**.

### Verify browser thật

| Kiểm chứng | Kết quả |
|---|---|
| Livewire component | `catalog::gl.rpt.glrptbcpt03` render thật |
| Submit | **0 dòng**, không `errorMessage` |
| Page error | **0** |

---

## Rà soát ảnh SimbaERP + sửa UI (2026-12-27) — task 289

### Ảnh đối chiếu

`simba-docs/images/asia/gl/reports/glrptbcpt03-bang-can-doi-ke-toan-theo-ky-loc.webp`
+ form gốc `frmGLRptBCPT03.cs`.

### Form gốc (ảnh) — 5 field

| # | Nhãn ảnh | Default | Ghi chú |
|---:|---|---|---|
| 1 | **Mẫu báo cáo** | 01 | combo `cboMau_bc` |
| 2 | **Tiêu đề** | "BẢNG CÂN ĐỐI KẾ TOÁN THEO THÁNG" | `txtTieu_De` |
| 3 | **Loại** | "Theo tháng" | combo `cboLoai_bc` |
| 4 | **Từ tháng** | 1 | `txtMonth` |
| 5 | **Số kỳ** | 1 | `txtSo_ky` |

`LoadData()` = (`MyReportInfo.ma_mau`, CompanyID, `txtMonth`,
`SystemInformations.FinancialYear`, `txtSo_ky`, `cboLoai_bc.SelectedValue`)
→ SP `asGLRptBCPT03` **6 tham số**: `@pmau, @pma_cty, @pThang, @pNam,
@pSo_ky, @pLoai`.

### 🔑 2 BUG ĐÃ SỬA

| # | Bug | Chi tiết |
|---:|---|---|
| 1 | **Portal có field `pGroup` KHÔNG tồn tại trong SP** | SP chỉ 6 tham số → **bỏ `pGroup`** khỏi filter |
| 2 | **Thiếu combo Loại (`pLoai`)** | form gốc `cboLoai_bc` → **thêm** (Theo tháng/quý/năm) |

+ thêm `pTieu_de`, default `pMau='01'`, `pThang=tháng hiện tại`,
`pNam=năm`, `pSo_ky='1'`, `pLoai='1'`; cap 300 dòng.

### 🚨 SP đọc `glfinreportdata` — phụ thuộc BCTC02

Từ `OBJECT_DEFINITION`: `FROM glfinreportdata WHERE Id = @id` — bảng này được
**`asGLRptBCTC02` ghi vào** khi `pDest` khác rỗng (task 324). Hiện
`GlFinReportData` = **0 dòng** → BCPT03 trả 0 dòng là **đúng dữ liệu**.

⚠️ **KHÔNG test `pDest` khác rỗng** — sẽ INSERT vào bảng thật (xem task 324 + plan đợt 126).

### Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/gl/rpt/glrptbcpt03 → 200
component catalog::gl.rpt.glrptbcpt03
labels: Mẫu báo cáo | Tiêu đề | Loại | Từ tháng | Số kỳ
default: pMau=01, pThang=12, pNam=2026, pSo_ky=1, pLoai=1
submit → 0 dòng, errorMessage=null
```
