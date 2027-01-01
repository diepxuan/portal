# Task 294: GLRptBCTCCDTB03

- **API docs:** [api/294.md](../api/294.md) — READ-ONLY Thực hiện đầu tư BCTCCDTb03 (2026-12-28)

## Nhom: GL (So cai tong hop)

## Muc tieu
Chuyen doi module bao cao BCTCCDTB03 tu .NET sang PHP Laravel.

## Chi tiet
- **DLL:** GLRptBCTCCDTB03.dll
- **Assembly Title:** Bao cao tai chinh tong hop
- **Version:** 9.1.0.0
- **Namespace:** `AsiaErp.UserInterface`
- **Company:** Asia Software Development JSC
- **Ma_ct:** GL

## Form classes

### 1. frmGLRptBCTCCDTB03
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
| SP_GL_RPT_CCDTB03_GET | Lay du lieu CCDTB03 |

---

## Business Logic

1. **Mau:** Chon mau bao cao
2. **Nam/Ky:** Thoi gian bao cao

---

## Mapping PHP

### 1. Report Service

```php
// diepxuan/laravel-simba/src/Services/GL/CCDTB03ReportService.php
namespace Diepxuan\Simba\Services\GL;

class CCDTB03ReportService
{
    public function getReport(string $mau, int $nam, int $ky): array;
}
```

---

## Dependencies

| Loai | Package | File | Ghi chu |
|------|---------|------|---------|
| Service | laravel-simba | CCDTB03ReportService.php | Chinh |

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

- **Status:** DONE (component) — `Gl\Rpt\Glrptbctccdtb03` + route `gl.rpt.glrptbctccdtb03`, verify browser 2026-11-25: **0 dòng**, không lỗi
- **Source:** `docs/project/simba-router-menu-matrix.md`, `SimbaRouteRegistry` / registry tương ứng.
- **Note:** Không code lại route đã có; execute SP/write vẫn chỉ mở khi metadata payload đã audit đủ.


## Portal implementation (2026-11-25)

- **Component:** `Gl\Rpt\Glrptbctccdtb03` (kế thừa `Rpt\AbstractReport`)
- **Route:** `gl.rpt.glrptbctccdtb03`
- **SP:** `asGLRptBCTCCDTb03` — **5 tham số**
- **Hạng B2:** SP không có trong `procedures.md` — tham số lấy từ wrapper

### Verify browser thật

| Kiểm chứng | Kết quả |
|---|---|
| Livewire component | `catalog::gl.rpt.glrptbctccdtb03` render thật |
| Submit | **0 dòng**, không `errorMessage` |
| Page error | **0** |

### ⚠️ 0 dòng

Không có dữ liệu kỳ này. **Không phải bug code** — component + wrapper đều không lỗi.

---

## Rà soát ảnh SimbaERP + nâng cấp UI (2026-12-26)

### Ảnh SimbaERP đối chiếu

Ảnh `glrptbctccdtb03-thuc-hien-dau-tu-loc.webp`:
Mẫu báo cáo `1. Thực hiện đầu tư` | Tiêu đề `THỰC HIỆN ĐẦU TƯ`
| Kỳ báo cáo (tháng 1 + 01/01–31/01/2026)
| **Tài khoản `241`** | **Bậc tài khoản `6`**.

### Default theo ảnh → hiệu quả dữ liệu (cty 001, kỳ 2026-01)

| `pTk` | `pBac` | Số dòng |
|---|---|---:|
| **`241`** | **`6`** (ảnh) | **1** (13 cột) |
| `241211` | `6` | 0 |
| `241` | `''` | 0 |
| `null` (component cũ) | `null` | 0 |

→ Component cũ để `null` hết → **0 dòng**; default theo ảnh ra **1 dòng**.

### Giao diện theo ảnh (5 field)

| # | Field | Portal |
|---|---|---|
| 1 | Mẫu báo cáo | ✅ `pMau` = `01` |
| 2 | Tiêu đề | ✅ `pTieu_de` = `THỰC HIỆN ĐẦU TƯ` |
| 3 | Kỳ báo cáo | ✅ `component.timer` + `syncTimer()` |
| 4 | Tài khoản | ✅ `input-taikhoan wire:model="pTk"`, mặc định **`241`** |
| 5 | Bậc tài khoản | ✅ `pBac` number, mặc định **`6`** (SP `@pBac int = 6`) |

### Bằng chứng verify browser thật (2026-12-26, cty 001)

```
/simba/gl/rpt/glrptbctccdtb03 → HTTP 200
labels: Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Tài khoản | Bậc tài khoản
default pTk=241, pBac=6
submit kỳ 2026-01-01..2026-01-31 → "1 dòng dữ liệu"
```

### Ghi chú

SP `asGLRptBCTCCDTb03` (5 tham số): `@pTk` default `241211`, `@pBac INT = 6`.
`@pBac` là **INT** (không phải string) → payload cast `(int) $this->pBac`.

### Đối chiếu §2.8.2

Đủ: component, route 200, submit đúng kỳ, timer, **label cột tiếng Việt**, sticky
header, cột `#`, format `vi-VN`, xuất Excel, empty state, `errorMessage`.
Chấp nhận thiếu: click dòng → chi tiết (SP 1 resultset); đa tiền tệ (SP không có
tham số mã NT).
