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

## Rà soát ảnh SimbaERP + nâng cấp UI (2026-12-26)

Theo yêu cầu Sếp: đối chiếu `simba-docs/images/asia/gl/reports/glrptbcpt03-*.webp`
với UI Portal.

### Ảnh SimbaERP đối chiếu

Ảnh `glrptbcpt03-bang-can-doi-ke-toan-theo-ky-loc.webp`:
Mẫu báo cáo `1. Bảng cân đối kế toán theo kỳ` | Tiêu đề `BẢNG CÂN ĐỐI KẾ TOÁN THEO THÁNG`
| **Loại** (combo `Theo tháng`) | **Từ tháng** [1] | **Số kỳ** [1] | nút `Thực hiện`.

Ảnh `-ket-qua.webp`: tab Kết quả có cột `ma_so, ngay, tien0, tien, chi_tieu, tm`.

### 🔑 2 BUG ĐÃ SỬA

| # | Bug | Chi tiết |
|---:|---|---|
| 1 | Filter bind `wire:model="pGroup"` | property **không tồn tại** — SP cũng **không có** tham số `@pGroup` |
| 2 | Sai kiểu/giá trị tham số SP | SP nhận `@pmau, @pma_cty, @pThang(INT), @pNam(INT), @pSo_ky(INT), @pLoai(NVARCHAR)` — component cũ gửi `pMau` nhưng **không truyền `@pLoai`** đúng giá trị (`''` mặc định = không match) |

→ **Đã sửa:** xoá `pGroup`; thêm `pLoai` (dropdown `THANG`/`QUY`/`NAM`), `pThang`,
`pNam`, `pSo_ky`; payload gửi đúng `pmau, pma_cty, pThang, pNam, pSo_ky, pLoai`.

### Giao diện theo ảnh

| # | Field | Portal |
|---|---|---|
| 1 | Mẫu báo cáo | ✅ `pMau` = `01` |
| 2 | Tiêu đề | ✅ `pTieu_de` tự đổi theo `pLoai` (THÁNG/QUÝ/NĂM) |
| 3 | **Loại** | ✅ select `THANG`/`QUY`/`NAM` |
| 4 | Từ tháng | ✅ `pThang` |
| 5 | Năm | ✅ `pNam` |
| 6 | Số kỳ | ✅ `pSo_ky` |
| — | ~~Nhóm~~ (`pGroup`) | ❌ **đã xoá** (SP không có tham số) |

### ⚠️ 0 dòng — chứng minh nguyên nhân (không phải bug code)

SP `asGLRptBCPT03` đọc **`glfinreportdata`** (qua `glmaubctc02`):

| Bảng | Số dòng |
|---|---:|
| `glfinreportdata` | **0** |
| `glmaubctc02` | 524 |

→ Bảng số liệu tài chính **rỗng** → báo cáo luôn 0 dòng (đã test `pLoai` = THANG/NAM/'' đều 0).

### Bằng chứng verify browser thật (2026-12-26, cty 001)

```
/simba/gl/rpt/glrptbcpt03 → HTTP 200
labels: Mẫu báo cáo | Tiêu đề | Loại | Từ tháng | Năm | Số kỳ
values: pLoai=THANG, pThang=1, pNam=2026, pSo_ky=1
submit → 0 dòng (glfinreportdata rỗng), "Chưa có dữ liệu", errorMessage=null
```

### Đối chiếu §2.8.2

Đủ: component, route 200, submit không lỗi, **label cột tiếng Việt**, sticky header,
cột `#`, format, xuất Excel, empty state, `errorMessage`. Thiếu: "Kỳ báo cáo
(timer)" — báo cáo dùng tham số tháng/năm/số kỳ (theo ảnh); dữ liệu 0 dòng
(nguồn `glfinreportdata` rỗng — chờ dữ liệu).
