# Task 234: Tổng hợp hàng xuất theo hai chỉ tiêu (INRptTHX02)

## Nhom: IN (Inventory)

- **Status:** DONE (component) — `In\Rpt\Inrptthx02` + route `in.rpt.inrptthx02`; verify browser 2026-11-25: component render thật, submit không lỗi, **1 dòng header**
- **API docs:** [api/455.md](../api/455.md) — READ-ONLY asINRptTHX02 (2026-12-28)
- **Route:** `in.rpt.inrptthx02`
- **Loai:** Báo cáo (Report)
- **DLL:** INRptTHX02.dll
- **Menu:** `14.20.24` — "Tổng hợp hàng xuất theo hai chỉ tiêu"

## Tham số — 28 (sau khi bỏ pSysMsg1)

`asINRptTHX02`: `pMa_cty`, `pNgay1`, `pNgay2`, `pCtu1`, `pCtu2`, `pLoai_px`,
`pLoai_gd`, `pGroup`, `pDetail`, `pMa_kh`, `pMa_nhkh`, `pMa_Hd`, `pMa_dangnx`,
`pMa_kho`, `pMa_khon`, `pMa_vitri`, `pMa_vt`, `pNhom_VT`, `pTK_VT`, `pMa_bp`,
`pPSDC`, `pMa_NT`, `pTk_Du`, `pMa_lo`, `pMa_phi`, `pNgoai_te`, `pMa_spct`, `pDVT`

### 🐛 Bug wrapper đã sửa

Wrapper cũ 29 tham số, thừa `pSysMsg1` → đã bỏ, còn **28**.

## Portal implementation (2026-11-25)

- **Component:** `In\Rpt\Inrptthx02` (kế thừa `Rpt\AbstractReport`)
- **View:** `in/rpt/inrptthx02.blade.php` + filter tương ứng
- **Route:** `in.rpt.inrptthx02`

### Verify browser thật

| Kiểm chứng | Kết quả |
|---|---|
| Livewire component | `catalog::in.rpt.inrptthx02` render thật |
| Submit | **1 dòng, 11 cột** |
| 11 cột | `bold`, `has_sysmsg`, `ma_group`, `ten_group`, `ma_detail`, ... |
| Page error | **0** |

### ⚠️ Cùng hiện tượng với task 233 (THN02)

Chỉ 1 dòng header (`ten_group` là tiêu đề). Cả 2 báo cáo "hai chỉ tiêu" đều vậy.

**Giả thuyết mạnh nhất:** `pGroup`/`pDetail` cần giá trị cụ thể từ danh mục
(VD mã nhóm chỉ tiêu thật) chứ không phải tên field. Em đã thử
`TK`/`ma_vt`/`ma_kh` — chưa đúng.

**Cần:** người dùng quen SimbaERP xác nhận cách chọn "hai chỉ tiêu" trên form gốc.

---

## Rà soát ảnh SimbaERP + sửa bug (2026-12-26)

### Ảnh SimbaERP đối chiếu

Ảnh `inrptthx02-tong-hop-hang-xuat-hai-chi-tieu-loc.webp`: Mẫu báo cáo
`1. Tổng hợp hàng xuất kho theo hai chỉ tiêu`
| Tiêu đề `TỔNG HỢP HÀNG XUẤT KHO THEO HAI CHỈ TIÊU`
| Kỳ báo cáo (tháng 12 + 01/12–31/12/2026)
| **Nhóm theo** (`Khách hàng`) | **Chi tiết theo** (`Khách hàng`)
| **Loại phiếu xuất** (`Tất cả`) | **Loại giao dịch** (`Tất cả`)
| Chứng từ số → đến số | **Mã kho nhập** | **Mã kho xuất** | Mã vật tư
| Nhóm vật tư | TK vật tư | TK đối ứng | Mã khách hàng | Mã bộ phận | Mã hợp đồng
| Mã SPCT | Mã phí | Mã lô | **Theo ĐVT** (`Chứng từ`)
| ☑ **Tính phát sinh điều chuyển** | Mã ngoại tệ + radio VND/Ngoại tệ.

### ⚠️ BUG: 27 property `?string = null` → SP trả **1 dòng rỗng**

| Payload | Số dòng (cty 001, kỳ 2026-12) |
|---|---:|
| `null` | **1** (rỗng) |
| `''` + defaults | **185 dòng / 11 cột** |
| `pGroup=''`, `pDetail=''` | 1 |

**Đã sửa:** 27 property → `string = ''`; defaults `pGroup='MA_KH'`, `pDetail='MA_KH'`,
`pLoai_gd='0'`, `pDVT='0'`, `pPSDC='1'` (tick theo ảnh), `pNgoai_te='0'`;
thêm `pMau`, `pTieu_de`, `component.timer`.

### 🔑 `@pLoai_px` — giá trị thật từ SP `asGetVoucherInfoByNXT @pNxt='2'`

Form gốc `cboLoai_px.DataSource = Environment.GetDanhSachChungTuXuat()`
→ SP `asGetVoucherInfoByNXT @pNxt='2' @pLanguage='vi-VN'`:

| Key | Nhãn | |
|---|---|---|
| `""` | Tất cả | (framework thêm `#BASEVOUCHER_ALL_TEXT`) |
| `IN2` | Phiếu xuất kho | |
| `IN3` | Phiếu xuất điều chuyển kho | |
| `IN5` | Phiếu xuất công cụ dụng cụ | |
| `PO5` | Phiếu xuất trả lại nhà cung cấp | |
| `SO3` | Hoá đơn bán hàng | |

→ Lúc đầu em định dùng tên nhãn form gốc (IN6/IN7/IN8) — **SAI**; SP thật trả
`IN2, IN3, IN5, PO5, SO3` (đã đối chiếu `asGetVoucherInfoByNXT`).

### 🔑 `@pGroup`/`@pDetail` 5 lựa chọn (SP `CASE ... WHEN`)

`MA_KH` Khách hàng (default) · `MA_NX` Dạng Nhập/Xuất · `MA_HD` Hợp đồng ·
`MA_SPCT` SPCT · `MA_VT` Mặt hàng.

### Tham số SP — 28/28

`@pMa_cty, @pNgay1, @pNgay2, @pCtu1, @pCtu2, @pLoai_px, @pLoai_gd, @pGroup,
@pDetail, @pMa_kh, @pMa_nhkh, @pMa_Hd, @pMa_dangnx, @pMa_kho, @pMa_khon,
@pMa_vitri, @pMa_vt, @pNhom_VT, @pTK_VT, @pMa_bp, @pPSDC, @pMa_NT, @pTk_Du,
@pMa_lo, @pMa_phi, @pNgoai_te, @pMa_spct, @pDVT` = `LoadData()`.

### Giao diện theo ảnh (22 field)

Mẫu báo cáo · Tiêu đề `TỔNG HỢP HÀNG XUẤT KHO THEO HAI CHỈ TIÊU` · Kỳ báo cáo
(`component.timer`) · **Nhóm theo** (5) · **Chi tiết theo** (5) ·
**Loại phiếu xuất** (6) · **Loại giao dịch** · **Chứng từ số → đến số** ·
**Mã kho nhập** · **Mã kho xuất** · Mã vật tư · Nhóm vật tư · TK vật tư ·
TK đối ứng · Mã khách hàng · Mã bộ phận · Mã hợp đồng · Mã SPCT · Mã phí ·
Mã lô · **Theo ĐVT** (4) · ☑ **Tính phát sinh điều chuyển** · Mã ngoại tệ +
radio VND/Ngoại tệ.

→ Trước đây filter chỉ 11 ô; 11 label thô.

### Bằng chứng verify browser thật (2026-12-26, cty 001)

```
/simba/in/rpt/inrptthx02 → 200
labels: Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Chọn thời gian | Nhóm theo
  | Chi tiết theo | Loại phiếu xuất | Loại giao dịch | Chứng từ số | Mã kho nhập
  | Mã kho xuất | Mã vật tư | Nhóm vật tư | TK vật tư | TK đối ứng | Mã khách hàng
  | Mã bộ phận | Mã hợp đồng | Mã SPCT | Mã phí | Mã lô | Theo ĐVT | PS điều chuyển
  | Tính phát sinh điều chuyển | Mã ngoại tệ | VND | Ngoại tệ
default: pGroup=MA_KH, pDetail=MA_KH, pLoai_px='', pPSDC=1, pNgoai_te=0, pDVT=0
submit kỳ 2026-12 → "185 dòng dữ liệu", errorMessage=null
```

### Ghi chú

- `pLoai_gd` (Loại giao dịch) nguồn từ `GetDmMagd(ma_ct)` — cần SP riêng;
  Portal giữ input text (default `'0'` = Tất cả).
- Các field form gốc có nhưng ảnh chưa hiện (`pMa_nhkh`, `pMa_dangnx`, `pMa_vitri`)
  giữ hidden để payload đủ 28 tham số.
