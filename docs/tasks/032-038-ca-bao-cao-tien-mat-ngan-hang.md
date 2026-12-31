# Task 032-038: CA - Bao cao tien mat ngan hang

## Thong tin co ban

| Thuoc tinh | Gia tri |
|------------|---------|
| **DLL** | CARptTMNH01.dll - CARptTMNH07.dll |
| **Module** | CA (Cash & Banking) |
| **Loai** | Bao cao |
| **Trang thai** | Da phan tich |

## Mo ta chuc nang

Nhom 7 bao cao tien mat/ngân hang - hien thi cac so chi tiet, so quy, bao cao vay no.

## Form classes

| DLL | Class | Muc dich |
|-----|-------|----------|
| CARptTMNH01.dll | frmCARptTMNH01 | So chi tiet TM/NH |
| CARptTMNH02.dll | frmCARptTMNH02 | So quy TM/NH |
| CARptTMNH03.dll | frmCARptTMNH03 | So chi tiet vay theo khe uoc |
| CARptTMNH04.dll | frmCARptTMNH04 | Tong hop theo nhan vien/nhom KH |
| CARptTMNH05.dll | frmCARptTMNH05 | Tinh hinh vay no theo khe uoc |
| CARptTMNH06.dll | frmCARptTMNH06 | So chi tiet vay (Crystal Report) |
| CARptTMNH07.dll | frmCARptTMNH07 | Tong hop vay no TK va khe uoc |

## Controls chung

| Control | Type | Mo ta |
|---------|------|-------|
| txtTk | AsTextBox | Tai khoan (bat buoc) |
| lblTen_Tk | Label | Ten tai khoan |
| txtNgay1/txtNgay2 | AsMaskedTextBox | Khoang thoi gian |
| cboMau_bc | ComboBox | Mau bao cao |
| optVND/optNt | RadioButton | Loai tien |

## Cấu trúc dữ liệu

| Bảng | Mô tả | Loại |
|------|--------|------|
| CARptTMNH01-07 | Báo cáo TM/NH | Reports |

## Stored Procedures

| DLL | SP Name | Mô tả |
|-----|---------|-------|
| CARptTMNH01.dll | `CA_TMNH01_GET` | Sổ chi tiết TM/NH |
| CARptTMNH02.dll | `CA_TMNH02_GET` | Sổ quỹ TM/NH |
| CARptTMNH03.dll | `CA_TMNH03_GET` | Sổ chi tiết vay theo KHU |
| CARptTMNH04.dll | `CA_TMNH04_GET` | Tổng hợp NV/KH |
| CARptTMNH05.dll | `CA_TMNH05_GET` | Tình hình vay theo KHU |
| CARptTMNH06.dll | `CA_TMNH06_GET` | Sổ chi tiết vay (CR) |
| CARptTMNH07.dll | `CA_TMNH07_GET` | Tổng hợp vay TK & KHU |

## Business Logic

1. **Bắt buộc TK**: Phải chọn ít nhất 1 TK để xem báo cáo
2. **Loại tiền**: VND hoặc Ngoại tệ (tùy chọn)
3. **Khoảng thời gian**: Từ ngày - Đến ngày
4. **Drill-down**: F4 để xem chi tiết từng dòng

## Mapping PHP

```php
// diepxuan/laravel-catalog/src/Http/Livewire/CA/Reports/BaocaoTienmatNganhang.php
namespace Diepxuan\Catalog\Http\Livewire\CA\Reports;

class BaocaoTienmatNganhang extends Component
{
    public int $pReportType = 1; // 1-7
    public ?string $pMa_tk = null;
    public ?Carbon $pNgay1 = null;
    public ?Carbon $pNgay2 = null;
    public string $pLoai_tien = 'VND';

    public function render(): View
    {
        return view('catalog::ca.reports.bao-cao-tien-mat-ngan-hang');
    }
}
```

## Dependencies

| Package | Module | Mô tả |
|---------|--------|--------|
| diepxuan/catalog | CA | Module tiền mặt/ngân hàng |
| diepxuan/system | Commons | Lookup TK |
| diepxuan/reporting | CrystalReport | Xem báo cáo |

## Progress Checklist

- [x] Phan tich DLL
- [ ] Tim kiem mapping SP cho 7 bao cao
- [ ] Tao Livewire BaocaoTienmatNganhang
- [ ] Tao View (7 tab/loai)
- [ ] Test drill-down
---
## Audit Status
- **Ngày audit:** 2026-05-10
- **Kết quả:** PENDING — spec đầy đủ, chưa implement

## Portal implementation status

- **Status:** DONE (2026-12-21) — component `Ca\Rpt\Carpttmnh01` / `Carpttmnh02` (route `ca.rpt.carpttmnh01042002 / ca.rpt.carpttmnh01042032 / ca.rpt.carpttmnh02`)
- **API docs:** [api/032.md](../api/032.md) — (2026-12-12)
- **Routes:** ca.tienmat.quy, ca.nganhang.quy, ca.thu, ca.chi, ca.rpt.tmnh06, ca.rpt.bk01, ca.rpt.tmnh01a
- **Note:** Các menu CA inactive trong sysMenu chưa mở route execute.


---

## Xác nhận lại 2026-12-21 — DONE

- **Component:** `Ca\Rpt\Carpttmnh01` / `Carpttmnh02`
- **Route:** `ca.rpt.carpttmnh01042002 / ca.rpt.carpttmnh01042032 / ca.rpt.carpttmnh02`
- **Menu:** `04.20.02 / 04.20.32 / 04.20.05` — Sổ quỹ tiền mặt / Sổ kế toán chi tiết quỹ / Sổ tiền gửi ngân hàng
- **Bằng chứng browser thật:** HTTP 200, component render thật, **124 / 124 / 1 dòng**

> Doc này ghi `SHELL_ONLY` từ trước, nhưng component **đã được port** ở đợt
> trước (scan cũ bỏ sót vì DLL ghi dạng bảng `| **DLL** |`). Đã verify lại và
> cập nhật DONE.

---

## Rà soát ảnh SimbaERP + port chuẩn `Carpttmnh01` (2026-12-26)

### Ảnh SimbaERP đối chiếu

Ảnh `carpttmnh01-so-quy-tien-mat-loc.webp`:
Mẫu báo cáo `1. Sổ quỹ tiền mặt` | Tiêu đề `SỔ QUỸ TIỀN MẶT`
| Kỳ báo cáo (tháng 1 + 01/01–31/01/2026)
| **Tài khoản `111`** | **Mã ngoại tệ** + radio VND/Ngoại tệ | nút `Thực hiện`.

Ảnh thứ 2 `carpttmnh01-so-ke-toan-chi-tiet-quy-tien-mat-loc.webp` (menu 04.20.32).

### 🔑 BUG CẤU TRÚC: component cũ **KHÔNG kế thừa `AbstractReport`**

`Carpttmnh01` trước đây `extends Livewire\Component` — dùng riêng
`GlCt::getCARptTMNH01` + `layout('catalog::layouts.app')`, **không có
report-shell / chọn kỳ / timer / bảng dữ liệu chuẩn**, khác hẳn `Carpttmnh02`
(đã port `AbstractReport` + report-shell).

**Đã port sang chuẩn `AbstractReport`** (giống `Carpttmnh02`):

- `spClass() = AsCARptTMNH01::class`
- `procedurePayload()` — 5 tham số **đúng thứ tự SP**:
  `pMa_Cty, pTk, pNgay_Ct1, pNgay_Ct2, pMa_Nt`
  (lưu ý tên SP: `@pNgay_Ct1` **và** `@pNgay_ct2` — thường/hoa khác nhau)
- `pTk` mặc định `111` (ảnh), `pMa_Nt` `VND`, `pLoaiNt` radio VND/NT
  (chuyển `VND` → tự đặt `pMa_Nt='VND'`)
- `pMau = '01'`, `pTieu_de` = `SỔ QUỸ TIỀN MẶT`, `component.timer` + `syncTimer()`
- View `ca/rpt/carpttmnh01.blade.php` → report-shell + filter
  `ca/rpt/filters/carpttmnh01.blade.php`

### 🔑 PHÁT HIỆN: menu 04.20.32 trỏ SP **rỗng ruột**

| Menu | Tên | `ma_mau` | `sysReportInfo.sp` |
|---|---|---:|---|
| **04.20.02** | Sổ quỹ tiền mặt | 01 | `asCARptTMNH01` → **463 dòng** |
| **04.20.32** | Sổ kế toán chi tiết quỹ tiền mặt | 02 | **`asCARptTMNH01a`** |

`OBJECT_DEFINITION(asCARptTMNH01a)`: **0 câu `SELECT`**, chỉ 3 `INSERT` →
SP **không trả result set** → `ProcedureCaller` báo
*"The active result for the query contains no fields"*.

→ Alias `Carpttmnh01042032` giữ **`asCARptTMNH01`** (cùng họ; tránh lỗi no-fields),
`pMau = '02'` (mẫu chi tiết); ghi chú rõ trong component.

### Dữ liệu thật (cty 001)

| Kỳ | `pTk` | `pMa_Nt` | Số dòng |
|---|---|---|---:|
| 2026-01 | 111 | VND | **463** (22 cột) |
| 2026-01 | 111 | `''` | 463 |
| null | 111 | VND | 3 |

### Bằng chứng verify browser thật (2026-12-26, cty 001)

```
/simba/ca/rpt/carpttmnh01 → 200 (alias carpttmnh01042002)
labels: Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Chọn thời gian | Tài khoản
  | Mã ngoại tệ | VND | Ngoại tệ
default pTk=111, pMa_Nt=VND
submit kỳ 2026-01 → "463 dòng dữ liệu", errorMessage=null
/simba/ca/rpt/carpttmnh01042032 → 200 (tk=111)
```

### Ghi chú

- SP `asCARptTMNH01` param `@pNgay_Ct1` (C hoa) + `@pNgay_ct2` (c thường) —
  payload giữ đúng chính tả này (SQL Server case-insensitive nhưng wrapper dùng
  key khớp tham số).
- `GlCt::getCARptTMNH01` (model cũ) không còn dùng cho report này.
