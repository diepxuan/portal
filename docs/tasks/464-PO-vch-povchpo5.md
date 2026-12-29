# Task 464: PO — Phiếu xuất trả lại (POVchPO5)

## Nhóm: PO

## Mục tiêu
Port màn hình **Phiếu xuất trả lại** (menu `10.10.23`, DLL `POVchPO5`) từ
SimbaERP .NET sang Portal.

## Trạng thái

- **Status:** DONE (2026-12-21) — component `Po\Vch\Povchpo5` (route `po.vch.povchpo5`)
- **API docs:** [api/464.md](../api/464.md) — READ-ONLY + tìm kiếm nâng cao 15 tiêu chí (2026-12-28)
- **Nguồn phát hiện:** rà `sysMenu` active=1 có route metadata nhưng chưa có component
- **DLL:** `POVchPO5.dll`
- **SP:** `asPOFilt5` (danh sách) + `asPOGetCT5` (chi tiết)

## Menu (1 menu active)

| Menu | Route | Tên |
|---|---|---|
| `10.10.23` | `po.vch.povchpo5` | Phiếu xuất trả lại |

## Việc đã làm

1. `Po\Vch\Povchpo5` — Livewire master-detail
2. View `po/vch/povchpo5.blade.php` — header 9 cột + chi tiết 7 cột

## Bằng chứng verify browser thật (2026-12-21)

- HTTP **200**, component `catalog::po.vch.povchpo5`
- **26 kết quả** header (cty 001)
- dòng đầu: `00002 | 2017-01-01 | CCSOCHI | Sochi | lui hang`
- chi tiết: **7 dòng** (`BGGSC16 | Bộ ga gối phủ sochi cotton 16 | Bộ | 10.0000 | 564,820.00`)

### SP

| SP | Tham số | Kết quả |
|---|---|---|
| `asPOFilt5` | `pKeyPh`, `pKeyCt` (SQL WHERE) | **26 dòng** |
| `asPOGetCT5` | `pMa_cty`, `pStt_rec`, `pStruct` | **5–7 dòng** / 55 cột |

### Bảng dữ liệu

`PoPh5` = 26 dòng (cty 001), `PoCt5` = 106 dòng.

Cột chi tiết: ma_cty, stt_rec, stt_rec0, stt_rec_hd, so_hd, ma_vt, ten_vt, dvt,
gia_ton, tk_vt, so_luong, gia, tien, ts_gtgt, thue_gtgt, tt, ma_kho, ten_kho, ...

## Ghi chú

- Cùng pattern Filt SP với task 463 (PO4): `pKeyPh`/`pKeyCt` là đoạn SQL WHERE.


---

## Cập nhật (2026-12-28 — task 595): hộp **Tìm kiếm** nâng cao (15 tiêu chí)

Ảnh `po5-tim-kiem.webp` có dialog `frmPOVchPO5Find : frmVoucherFind`.
Thêm vào `Po\Vch\Povchpo5`: 15 property + `toggleFilter/applyFilter/clearFilter/hasFilter`.
`$keyPh`: `ngay_ct`, `so_ct`, `t_tt_nt`, `ma_httt`, `nguoi_gd` (%..%), `dien_giai` (%..%), `ma_kh`.
`$keyCt` (POCT5): `ma_kho, ma_vt, tk_vt, ma_lo` (Tag `MA_LO`), `ma_hd, ma_bp, ma_spct, ma_phi`.
Verify browser: panel 15 label + 4 button; `ngay_ct >= 2023-01-01` → Nhận →
total **26 → 9**, panel đóng.
