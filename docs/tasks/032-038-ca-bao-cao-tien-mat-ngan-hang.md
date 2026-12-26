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

## Rà soát ảnh SimbaERP + sửa bug `Carpttmnh06` (2026-12-26)

### Ảnh SimbaERP đối chiếu

Ảnh `carpttmnh06-so-chi-tiet-tien-vay-loc.webp`:
Mẫu báo cáo `1. Sổ chi tiết tiền vay` | Tiêu đề `SỔ CHI TIẾT TIỀN VAY`
| Kỳ báo cáo (tháng 1 + 01/01–31/01/2026) | **Tài khoản**
| **Mã ngoại tệ** + radio VND/Ngoại tệ | nút `Thực hiện`.

### ⚠️ BUG: `pNgay1`/`pNgay2` để `null` → SP **SQL ERROR**

```
Cannot insert the value NULL into column 'ngay_ct',
table 'tempdb.dbo....' column does not allow nulls
```

(SP tạo bảng tạm với cột `ngay_ct` **NOT NULL**)

| Payload | Số dòng (cty 001, kỳ 2026-01) |
|---|---:|
| `pNgay1/2 = null` | **SQL ERROR** |
| `pTk='111'` | **544 dòng / 28 cột** → cap 300 |
| `pTk=''` | **5245 dòng** → cap 300 |

**Đã sửa:** `pNgay1/2` `?string = null` → `string = ''`; thêm `pMau`,
`pTieu_de` = `SỔ CHI TIẾT TIỀN VAY`, `pLoaiNt` radio, `component.timer` +
`syncTimer()`, cap **300 dòng** (544→300, 5245→300).

### Tham số SP — 6/6

`@pMa_cty, @pNgay_ct1, @pNgay_ct2, @pTk, @pMa_Ku, @pMa_Nt` = `LoadData()`
(CompanyID, `txtNgay1`, `txtNgay2`, `txtMa_TK`, `txtMa_ku`, `txtMa_Nt`).

### Giao diện theo ảnh (3 field)

| # | Field | Portal |
|---|---|---|
| 1 | Mẫu báo cáo | ✅ `pMau` = `01` |
| 2 | Tiêu đề | ✅ `pTieu_de` = `SỔ CHI TIẾT TIỀN VAY` |
| 3 | Kỳ báo cáo | ✅ `component.timer` + `syncTimer()` |
| 4 | **Tài khoản** | ✅ `input-taikhoan wire:model="pTk"` |
| 5 | **Mã ngoại tệ** + radio | ✅ `pMa_Nt` + `pLoaiNt` VND/Ngoại tệ |

→ Trước đây 5 label thô (`Từ ngày`, `Đến ngày`, `Mã khế ước`, `Tài khoản`,
`Mã ngoại tệ`).

### Bằng chứng verify browser thật (2026-12-26, cty 001)

```
/simba/ca/rpt/carpttmnh06 → 200
labels: Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Chọn thời gian | Tài khoản
  | Mã ngoại tệ | VND | Ngoại tệ
default: pTk='', pMa_Nt=VND, kỳ 2026-01-01..2026-01-31
submit pTk='111' → "300 dòng dữ liệu" (cap từ 544), errorMessage=null
```

### Ghi chú

- `pMa_Ku` (Mã khế ước) form gốc có nhưng ảnh chưa hiện → giữ hidden để payload
  đủ 6 tham số.
- `pMa_Nt=''` → 5245 dòng; `pTk='111'` → 544 dòng.
