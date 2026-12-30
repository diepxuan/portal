# Task 233: Tổng hợp hàng nhập theo hai chỉ tiêu (INRptTHN02)

## Nhom: IN (Inventory)

- **Status:** DONE (component) — `In\Rpt\Inrptthn02` + route `in.rpt.inrptthn02`; verify browser 2026-11-25: component render thật, submit không lỗi, **1 dòng header** (`#SMRpt_TC`)
- **API docs:** [api/455.md](../api/455.md) — READ-ONLY asINRptTHN02 (2026-12-28)
- **Route:** `in.rpt.inrptthn02`
- **Loai:** Báo cáo (Report)
- **DLL:** INRptTHN02.dll
- **Menu:** `14.20.18` — "Tổng hợp hàng nhập theo hai chỉ tiêu"

## Tham số — 29 (sau khi bỏ pSysMsg1)

`asINRptTHN02`:

`pMa_cty`, `pNgay1`, `pNgay2`, `pCtu1`, `pCtu2`, `pGroup`, `pDetail`,
`pMa_kh`, `pMa_NhKH`, `pMa_PLKH1`, `pMa_PLKH2`, `pMa_PLKH3`, `pLoai_pn`,
`pLoai_gd`, `pMa_Hd`, `pMa_vt`, `pMa_kho`, `pMa_vitri`, `pMa_bp`, `pMa_spct`,
`pTK_VT`, `pTk_Du`, `pNhom_VT`, `pPSDC`, `pMa_nx`, `pMa_lo`, `pMa_phi`,
`pMa_NT`, `pDVT`

### 🐛 Bug wrapper đã sửa

Wrapper cũ có **30 tham số**, thừa `pSysMsg1` (tham số thông báo .NET).
Đã bỏ → 29 tham số đúng.

## Portal implementation (2026-11-25)

- **Component:** `In\Rpt\Inrptthn02` (kế thừa `Rpt\AbstractReport`)
- **View:** `in/rpt/inrptthn02.blade.php` + filter tương ứng
- **Route:** `in.rpt.inrptthn02` — 1 menu, không suffix

### Filter có 2 combo nhóm chỉ tiêu

| Field | Options |
|---|---|
| `pGroup` | `''` (không nhóm), `TK`, `ma_kh`, `ma_vt`, `ma_kho` |
| `pDetail` | `''` (không), `TK`, `ma_kh`, `ma_vt` |

### Verify browser thật

| Kiểm chứng | Kết quả |
|---|---|
| Livewire component | `catalog::in.rpt.inrptthn02` render thật |
| Submit 2026/2024/2020/2015 | **1 dòng**, không `errorMessage` |
| Submit với `pGroup` = TK / ma_vt / ma_kh | **1 dòng** |
| Page error | **0** |

**10 cột:** `bold`, `has_sysmsg`, `ma_group`, `ten_group`, `ma_detail`, ...

### ⚠️ Chỉ 1 dòng header — cần điều tra thêm

SP trả **1 dòng có `ten_group = "#SMRpt_TC"`** (dòng tiêu đề báo cáo) với
mọi tổ hợp tham số đã thử. Không có dòng dữ liệu chi tiết.

**Có thể do:**
1. `pGroup`/`pDetail` cần giá trị đặc biệt mà em chưa thử đúng
2. Công ty 001 không có phát sinh nhập trong kỳ (nhưng THN01 có 556-1163 dòng)
3. SP cần thêm tham số khác (VD `pTk_List`) mà wrapper thiếu

**Không phải bug code:** component + wrapper đều không lỗi. Cần thêm dữ liệu
hoặc hướng dẫn từ người dùng quen SimbaERP để xác định đúng tham số.

---

## Rà soát ảnh SimbaERP + sửa bug (2026-12-26)

### Ảnh SimbaERP đối chiếu

Ảnh `inrptthn02-tong-hop-hang-nhap-hai-chi-tieu-loc.webp`: Mẫu báo cáo
`1. Tổng hợp hàng nhập kho theo hai chỉ tiêu`
| Tiêu đề `TỔNG HỢP HÀNG NHẬP KHO THEO HAI CHỈ TIÊU`
| Kỳ báo cáo (tháng 11 + 01/11–30/11/2026)
| **Nhóm theo** (`Nhà cung cấp`) | **Chi tiết theo** (`Mặt hàng`)
| **Loại phiếu nhập** (`Tất cả`) | **Loại giao dịch** (`Tất cả`)
| Chứng từ số → đến số | Mã kho | Mã vật tư | Mã nhóm vật tư | TK vật tư
| TK đối ứng | Mã nhà cung cấp | Mã hợp đồng | Mã bộ phận | Mã SPCT | Mã phí
| Mã lô | **Theo ĐVT** (`Chứng từ`) | ☐ **Tính các PS điều chuyển kho**.

### ⚠️ BUG: 28 property `?string = null` → SP trả **1 dòng rỗng**

| Payload | Số dòng (cty 001, kỳ 2026-11) |
|---|---:|
| `null` | **1** (header rỗng) |
| `''` | **45** |
| **form defaults** (`pGroup=MA_KH`, `pDetail=MA_VT`, `pLoai_gd='0'`, `pDVT='0'`) | **104** (10 cột) |

→ Doc cũ ghi **"1 dòng header (#SMRpt_TC)"** — đúng là bug `null` params.

**Đã sửa:** 28 property → `string = ''`; defaults `pGroup='MA_KH'`, `pDetail='MA_VT'`,
`pLoai_gd='0'`, `pDVT='0'`; thêm `pMau`, `pTieu_de`, `component.timer`.

### 🔑 Giá trị combo (form gốc `frmINRptTHN02.cs`)

| Param | Lựa chọn |
|---|---|
| **`@pGroup`** | `MA_KH` Nhà cung cấp · `MA_HD` Hợp đồng · `MA_SPCT` SPCT · `MA_NX` Dạng nhập xuất · `MA_VT` Mặt hàng |
| **`@pDetail`** | `MA_VT` Mặt hàng · `MA_KH` Nhà cung cấp · `MA_HD` Hợp đồng · `MA_NX` Dạng nhập xuất · `MA_SPCT` SPCT |
| **`@pDVT`** | `0` Chứng từ · `1` Kho · `2` Mua · `3` Bán |
| **`@pLoai_gd`** | `'0'` Tất cả (SP default) |

SP `CASE @pGroup WHEN 'MA_KH' THEN s.ma_kh WHEN 'MA_HD' THEN s.ma_hd
WHEN 'MA_SPCT' THEN s.ma_spct WHEN 'MA_NX' ... WHEN 'MA_VT' THEN s.ma_vt`.

### Tham số SP — 29/29

`@pMa_cty, @pNgay1, @pNgay2, @pCtu1, @pCtu2, @pGroup, @pDetail, @pMa_kh,
@pMa_NhKH, @pMa_PLKH1/2/3, @pLoai_pn, @pLoai_gd, @pMa_Hd, @pMa_vt, @pMa_kho,
@pMa_vitri, @pMa_bp, @pMa_spct, @pTK_VT, @pTk_Du, @pNhom_VT, @pPSDC, @pMa_nx,
@pMa_lo, @pMa_phi, @pMa_NT, @pDVT` = `LoadData()`.

### Giao diện theo ảnh (20 field)

Mẫu báo cáo · Tiêu đề `TỔNG HỢP HÀNG NHẬP KHO THEO HAI CHỈ TIÊU` · Kỳ báo cáo
(`component.timer`) · **Nhóm theo** (5) · **Chi tiết theo** (5) ·
**Loại phiếu nhập** · **Loại giao dịch** · **Chứng từ số → đến số** · Mã kho ·
Mã vật tư · Mã nhóm vật tư · **TK vật tư** · **TK đối ứng** · Mã nhà cung cấp ·
Mã hợp đồng · Mã bộ phận · Mã SPCT · Mã phí · Mã lô · **Theo ĐVT** (4) ·
☐ **Tính các PS điều chuyển kho**.

→ Trước đây filter chỉ 11 ô (thiếu Nhóm theo / Chi tiết theo / Loại phiếu nhập /
Loại giao dịch / Theo ĐVT / PS điều chuyển); 11 label thô.

### Bằng chứng verify browser thật (2026-12-26, cty 001)

```
/simba/in/rpt/inrptthn02 → 200
labels: Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Chọn thời gian | Nhóm theo
  | Chi tiết theo | Loại phiếu nhập | Loại giao dịch | Chứng từ số | Mã kho
  | Mã vật tư | Mã nhóm vật tư | TK vật tư | TK đối ứng | Mã nhà cung cấp
  | Mã hợp đồng | Mã bộ phận | Mã SPCT | Mã phí | Mã lô | Theo ĐVT
  | PS điều chuyển | Tính các PS điều chuyển kho
default: pGroup=MA_KH, pDetail=MA_VT, pLoai_gd=0, pDVT=0, kỳ 2026-11
submit kỳ 11/2026 → "104 dòng dữ liệu", errorMessage=null
```

### Ghi chú

- 3 menu cùng DLL: 14.20.18 · 16.20.11 (mẫu 02) · 18.20.18 — cùng SP `asINRptTHN02`.
- Các field ảnh chưa hiện (`pMa_NhKH`, `pMa_PLKH1/2/3`, `pMa_vitri`, `pMa_nx`,
  `pMa_NT`) giữ hidden để payload đủ 29 tham số.
