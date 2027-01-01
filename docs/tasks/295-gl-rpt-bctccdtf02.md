# Task 295: GLRptBCTCCDTF02

- **API docs:** [api/295.md](../api/295.md) — READ-ONLY Chi tiết nguồn vốn đầu tư BCTCCDTf02 (2026-12-28)

## Nhom: GL (So cai tong hop)

## Muc tieu
Chuyen doi module bao cao BCTCCDTF02 tu .NET sang PHP Laravel.

## Chi tiet
- **DLL:** GLRptBCTCCDTF02.dll
- **Assembly Title:** Bao cao tai chinh tong hop
- **Version:** 9.1.0.0
- **Namespace:** `AsiaErp.UserInterface`
- **Company:** Asia Software Development JSC
- **Ma_ct:** GL

## Form classes

### 1. frmGLRptBCTCCDTF02
- **Ke thua:** frmReport

---

## Controls

| Control | Type | Mo ta |
|---------|------|-------|
| cboMau | ComboBox | Mau bao cao |
| cboNam | ComboBox | Nam bao cao |
| cboKy | ComboBox | Ky bao cao |

---

## Stored Procedures

| SP Name | Mo ta |
|---------|-------|
| SP_GL_RPT_CCDTF02_GET | Lay du lieu CCDTF02 |

---

## Business Logic

1. **Mau:** Chon mau bao cao
2. **Nam/Ky:** Thoi gian bao cao

---

## Mapping PHP

### 1. Report Service

```php
// diepxuan/laravel-simba/src/Services/GL/CCDTF02ReportService.php
namespace Diepxuan\Simba\Services\GL;

class CCDTF02ReportService
{
    public function getReport(string $mau, int $nam, int $ky): array;
}
```

---

## Dependencies

| Loai | Package | File | Ghi chu |
|------|---------|------|---------|
| Service | laravel-simba | CCDTF02ReportService.php | Chinh |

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

- **Status:** DONE — component `Gl\Rpt\Glrptbctccdtf02` + route `gl.rpt.glrptbctccdtf02`, verify browser 2026-11-25
- **Route:** `gl.rpt.glrptbctccdtf02`

## Portal implementation (2026-11-25)

- **Component:** `Gl\Rpt\Glrptbctccdtf02` (kế thừa `Rpt\AbstractReport`)
- **View:** `gl/rpt/glrptbctccdtf02.blade.php` + filter `gl/rpt/filters/glrptbctccdtf02.blade.php`
- **Route:** `gl.rpt.glrptbctccdtf02` (auto-registration)
- **SP:** `asGLRptBCTCCDTF02` qua wrapper `AsGLRptBCTCCDTF02` (**5 tham số** khớp docs)
- **Menu:** `02.55.05` — "Chi tiết nguồn vốn đầu tư"

### Đối chiếu form gốc `frmGLRptBCTCCDTF02.LoadData()`

| Tham số SP | Nguồn từ form gốc |
|---|---|
| `pMa_cty` | `CompanyInformations.CompanyID` |
| `Ngay_ct1` / `Ngay_ct2` | `txtNgay1/2.Value` |
| `pTk` | `txtTk.Text` |
| `pMa_spct` | `txtMa_SPCT.Text` |

### Verify browser thật

| Kiểm chứng | Kết quả |
|---|---|
| `/simba/gl/rpt/glrptbctccdtf02` | **HTTP 200**, title "Chi tiết nguồn vốn đầu tư [SimbaERP]" |
| Số field lọc | **4** |
| Bấm "Thực hiện" | SP gọi **thành công**, không `errorMessage` |
| Số dòng | **0** |
| Page error | **0** |

> Component **57 dòng** nhờ `AbstractReport`.

---

## Rà soát ảnh SimbaERP + nâng cấp UI (2026-12-26)

### Ảnh SimbaERP đối chiếu

Ảnh `glrptbctccdtf02-chi-tiet-nguon-von-dau-tu-loc.webp`:
Mẫu báo cáo `1. Chi tiết nguồn vốn đầu tư` | Tiêu đề `CHI TIẾT NGUỒN VỐN ĐẦU TƯ`
| Kỳ báo cáo (tháng 1 + 01/01–31/01/2026) | **Tài khoản `441`** | **Mã SPCT**.

### Tham số SP — khớp 5/5

`asGLRptBCTCCDTf02`: `@pMa_cty, @Ngay_ct1, @Ngay_ct2, @pTk, @pMa_spct` = form gốc
`LoadData()` (CompanyID, `txtNgay1`, `txtNgay2`, `txtTk`, `txtMa_SPCT`).
Form gốc `txtTk.Text = MyMenuInfo.par1` — mặc định **`441`** theo ảnh.

### Giao diện theo ảnh (4 field)

| # | Field | Portal |
|---|---|---|
| 1 | Mẫu báo cáo | ✅ `pMau` = `01` |
| 2 | Tiêu đề | ✅ `pTieu_de` = `CHI TIẾT NGUỒN VỐN ĐẦU TƯ` |
| 3 | Kỳ báo cáo | ✅ `component.timer` + `syncTimer()` |
| 4 | Tài khoản | ✅ `input-taikhoan wire:model="pTk"`, mặc định **`441`** |
| 5 | Mã SPCT | ✅ `pMa_spct` |

→ Trước đây 2 label thô (`Từ ngày`, `Đến ngày`), chưa timer, `pTk` trống.

### ⚠️ 0 dòng — chứng minh nguyên nhân

| Bảng | Số dòng |
|---|---:|
| `glct` | 812.042 |
| **`colk`** | **0** |
| **`afdudautkspct`** | **KHÔNG TỒN TẠI** |

→ Test 2026-01 tk=441, tk='' và 2026-12 tk=441 → đều 0 dòng. **Không phải bug code.**

### Bằng chứng verify browser thật (2026-12-26, cty 001)

```
/simba/gl/rpt/glrptbctccdtf02 → HTTP 200
labels: Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Tài khoản | Mã SPCT
default pTk=441, pNgay_ct1/2 từ timer
submit kỳ 2026-01 → 0 dòng, "Chưa có dữ liệu", errorMessage=null
```

### Ghi chú

- `afdudautkspct` **không tồn tại** trong DB — SP tham chiếu bảng danh mục
  `afDuDauTuTkSpct` (chưa được tạo/đã đổi tên); `colk` (lũy kế) rỗng.
- Cùng họ 0 dòng với các báo cáo đầu tư `BCTCCDTf03A` (task 296), `BCTCCDTb03`
  (task 294 — có 1 dòng).
