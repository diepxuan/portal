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

## Rà soát ảnh SimbaERP + sửa bug `Carpttmnh02` (2026-12-26)

### Ảnh SimbaERP đối chiếu

Ảnh `carpttmnh02-so-tien-gui-ngan-hang.webp`:
Mẫu báo cáo `1. Sổ tiền gửi ngân hàng` | Tiêu đề `SỔ TIỀN GỬI NGÂN HÀNG`
| Kỳ báo cáo (tháng 1 + 01/01–31/01/2026) | **Tài khoản `112`**
| **Mã ngoại tệ** + radio VND/Ngoại tệ | nút `Thực hiện`.

### 🔑 BUG 1: `pTk` mặc định **`331`** (SAI — TK phải trả)

Phải là **`112`** (TK tiền gửi ngân hàng) theo:
- **`sysMenu.par2`** menu 04.20.05 = **`112`** (đối chiếu `SELECT menuid, par2 FROM sysMenu WHERE menuid LIKE '04.20.%'` → `04.20.02 par2=111`, **`04.20.05 par2=112`**)
- ảnh `Tài khoản 112`
- form gốc `frmCARptTMNH01.cs` dòng 240: `txtTk.Text = base.MyMenuInfo.par2`

→ **Đã sửa:** `public string $pTk = '112';` (trước: `'331'`).

### 🔑 BUG 2: `pNgay1`/`pNgay2` để `null` → SP **SQL ERROR**

```
Cannot insert the value NULL into column 'Ngay_ct',
table 'tempdb.dbo....' column does not allow nulls
```

| Payload | Số dòng (cty 001, kỳ 2026-01) |
|---|---:|
| `pNgay1/2 = null` | **SQL ERROR** |
| **`pTk='112'`** (đúng) | **29 dòng / 25 cột** |
| `pTk='331'` | 81 dòng |
| `pTk=''` | **5245 dòng** → cap 300 |

**Đã sửa:** `pNgay1/2` `?string = null` → `string = ''`; thêm `pMau`,
`pTieu_de` = `SỔ TIỀN GỬI NGÂN HÀNG`, `component.timer` + `syncTimer()`;
cap **300 dòng** (5245→300).

### Giao diện theo ảnh (4 field)

| # | Field | Portal |
|---|---|---|
| 1 | Mẫu báo cáo | ✅ `pMau` = `01` |
| 2 | Tiêu đề | ✅ `pTieu_de` = `SỔ TIỀN GỬI NGÂN HÀNG` |
| 3 | Kỳ báo cáo | ✅ `component.timer` + `syncTimer()` |
| 4 | **Tài khoản** | ✅ `input-taikhoan`, mặc định **`112`** |
| 5 | **Mã ngoại tệ** + radio | ✅ `pMa_Nt` + `pLoaiNt` VND/Ngoại tệ |

→ Trước đây 3 field (`Kỳ báo cáo`, `Tài khoản`, `Mã ngoại tệ`) — thiếu Mẫu báo
cáo / Tiêu đề.

### Bằng chứng verify browser thật (2026-12-26, cty 001)

```
/simba/ca/rpt/carpttmnh02 → 200
labels: Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Chọn thời gian | Tài khoản
  | Mã ngoại tệ | VND | Ngoại tệ
default pTk=112, pMa_Nt=VND, kỳ 2026-01-01..2026-01-31
submit → "29 dòng dữ liệu", errorMessage=null, KHÔNG 500
```

### Ghi chú

- **`sysMenu.par2`** là nguồn xác nhận tài khoản mặc định cho các báo cáo CA
  (04.20.02 = 111, 04.20.05 = 112). `Carpttmnh01` đã đúng `111`.
