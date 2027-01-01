# Task 288: GLRptBCPT02

- **API docs:** [api/288.md](../api/288.md) — READ-ONLY BCPT02 (asGLRptBCPT02, đủ pMaNt) (2026-12-28)

## Nhom: GL (So cai tong hop)

## Muc tieu
Chuyen doi module bao cao BCPT02 tu .NET sang PHP Laravel.

## Chi tiet
- **DLL:** GLRptBCPT02.dll
- **Assembly Title:** Báo cáo biến động tài sản cố định
- **Version:** 9.1.0.0
- **Namespace:** `AsiaErp.UserInterface`
- **Company:** Asia Software Development JSC
- **Ma_ct:** GL

## Form classes

### 1. frmGLRptBCPT02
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
| SP_GL_RPT_BCPT02_GET | Lay du lieu BCPT02 |

---

## Business Logic

1. **Tham so:** Nam va Ky ke toan
2. **Dieu kien:** Loc theo ky ke toan trong nam

---

## Mapping PHP

### 1. Report Service

```php
// diepxuan/laravel-simba/src/Services/GL/BCPT02ReportService.php
namespace Diepxuan\Simba\Services\GL;

class BCPT02ReportService
{
    public function getReport(int $nam, int $ky): array;
}
```

---

## Dependencies

| Loai | Package | File | Ghi chu |
|------|---------|------|---------|
| Service | laravel-simba | BCPT02ReportService.php | Chinh |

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

- **Status:** DONE — component `Gl\Rpt\Glrptbcpt02` + route `gl.rpt.glrptbcpt02`, verify browser 2026-11-25
- **Route:** `gl.rpt.glrptbcpt02`

## Portal implementation (2026-11-25)

- **Component:** `Gl\Rpt\Glrptbcpt02` (kế thừa `Rpt\AbstractReport`)
- **View:** `gl/rpt/glrptbcpt02.blade.php` + filter `gl/rpt/filters/glrptbcpt02.blade.php`
- **Route:** `gl.rpt.glrptbcpt02` (auto-registration)
- **SP:** `asGLRptBCPT02` qua wrapper `AsGLRptBCPT02`
- **Menu:** `02.60.05` — "Bảng cân đối phát sinh một TK theo ngày"

### ⚠️ procedures.md ghi SP "Không có tham số" — SAI

`simba-docs/procedures/GL/procedures.md` mục `asGLRptBCPT02` ghi:

> | *Không có* | - | - | - |

Nhưng **form gốc + wrapper đều có 5 tham số**. Em lấy từ `frmGLRptBCPT02.LoadData()`:

| Tham số SP | Nguồn từ form gốc |
|---|---|
| `pMa_Cty` | `CompanyInformations.CompanyID` |
| `pTk` | `txtTk.Text` |
| `pNgay1` / `pNgay2` | `txtNgay1/2.Value` |
| `pMa_Nt` | `txtMa_Nt.Text` |

→ **Bài học:** `procedures.md` có thể ghi thiếu/sai. Form gốc decompiled là nguồn đáng tin hơn khi docs mâu thuẫn.

### Verify browser thật

| Kiểm chứng | Kết quả |
|---|---|
| `/simba/gl/rpt/glrptbcpt02` | **HTTP 200**, title "Bảng cân đối phát sinh một TK theo ngày [SimbaERP]" |
| Số field lọc | **4** |
| Bấm "Thực hiện" | SP gọi **thành công**, không `errorMessage` (kể cả kỳ rộng 2010-2026, TK 1111) |
| Số dòng | **0** |
| Page error | **0** |

---

## Rà soát ảnh SimbaERP + sửa 2 bug (2026-12-27)

### Ảnh SimbaERP đối chiếu

Ảnh `glrptbcpt02-bang-can-doi-phat-sinh-mot-tk-theo-ngay-loc.webp`:
Mẫu báo cáo `1. Bảng cân đối phát sinh một tài khoản theo ngày`
| Tiêu đề `BẢNG CÂN ĐỐI PHÁT SINH MỘT TÀI KHOẢN THEO NGÀY`
| Kỳ báo cáo (tháng 1 + 01/01–31/01/2026)
| **Tài khoản `241`** | **Mã ngoại tệ** + radio VND/Ngoại tệ | nút `Thực hiện`.

### 🔑 BUG 1 (NGHIÊM TRỌNG): wrapper `AsGLRptBCPT02` chỉ gửi **1/5 tham số**

```php
// TRƯỚC (SAI)
return ProcedureCaller::call('asGLRptBCPT02', [
    'pMa_cty' => $paramObj->pMa_cty ?? null
], $connection);
```

→ SQL Server báo: *"Procedure or function 'asGLRptBCPT02' **expects parameter
'@pTk', which was not supplied**"* — báo cáo **không chạy được** ở mọi kỳ.

**Đã sửa:** wrapper gửi đủ **5 tham số**: `pMa_cty, pTk, pNgay1, pNgay2, pMaNt`
(nguồn: `INFORMATION_SCHEMA.PARAMETERS` + `frmGLRptBCPT02.LoadData()`).

### 🔑 BUG 2: payload key **`pMa_Nt`** (có gạch dưới) ≠ SP **`@pMaNt`**

SP dùng `@pMaNt` (không gạch dưới) → payload `pMa_Nt` tạo ra `@pMa_Nt` không tồn
tại → **đã đổi key thành `pMaNt`** trong `procedurePayload()`.

### Sửa khác

- `pTk` mặc định `''` → **`'241'`** (ảnh)
- `pNgay1/2` `?string = null` → `string = ''` + `component.timer` + `syncTimer()`
- thêm `pMau`, `pTieu_de` = `BẢNG CÂN ĐỐI PHÁT SINH MỘT TÀI KHOẢN THEO NGÀY`,
  radio `pLoaiNt` VND/NT
- filter 4 ô → **5 field** theo ảnh (`Tài khoản` dùng `input-taikhoan`)

### Dữ liệu thật (cty 001, kỳ 2026-01)

| `pTk` | Số dòng / cột |
|---|---:|
| **`241`** (ảnh) | **0** — cty 001 chưa có dữ liệu TK 241 kỳ 2026 |
| **`131`** | **30 dòng / 13 cột** |
| `111` | 31 |
| `''` | 31 |
| `131` kỳ 2026-12 | 15 |

→ `glct(001)` = **811.740** dòng; TK có dữ liệu nhiều nhất 2026: **131**.

### Giao diện theo ảnh (5 field)

Mẫu báo cáo · Tiêu đề `BẢNG CÂN ĐỐI PHÁT SINH MỘT TÀI KHOẢN THEO NGÀY` ·
Kỳ báo cáo (`component.timer`) · **Tài khoản `241`** · **Mã ngoại tệ** + radio
VND/Ngoại tệ

### Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/gl/rpt/glrptbcpt02 → 200
labels: Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Chọn thời gian | Tài khoản
  | Mã ngoại tệ | VND | Ngoại tệ
default: pTk=241, pMa_Nt=VND, kỳ 2026-01-01..2026-01-31
submit pTk=241 → 0 dòng (không lỗi)
submit pTk=131 → "30 dòng dữ liệu", errorMessage=null, KHÔNG 500
```

### 🔑 AUDIT PHÁT SINH: 18 wrapper report **thiếu tham số**

Sau khi phát hiện bug BCPT02, audit `INFORMATION_SCHEMA.PARAMETERS` × dùng
trong `Http/Livewire/*/Rpt/*.php`:

| Wrapper | keys / required |
|---|---:|
| **`AsGLRptBCPT02`** | **1 / 5** ← đã sửa |
| `AsGLRptBCTCCDTf03A` | 5 / 10 |
| `AsGLRptTH01` | 19 / 23 |
| `AsSORptBK01` | 0 / 28 (`procedureParams()` riêng) |
| `AsPORptTH01` / `TH03` | 13 / 25 |
| `AsSORptBCPT03` | 24 / 29 |
| `AsARRptBCCN02/03/04/05`, `AsARRptBK01`, `AsCORptGt01/02/03`,
  `AsFARptBCTS08/09`, `AsGLRptCTGS02`, `AsPORptBCPT03`, `AsSORptBCPT04/06`,
  `AsSORptBK02`, `AsSORptTH01/02` | thiếu 1–8 mỗi cái |

→ **cần rà soát từng cái** (một số wrapper dùng `procedureParams()` hoặc chỉ có
tham số có default nên không lỗi — phải kiểm từng SP).
