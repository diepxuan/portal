# Task 484: PO — Hoá đơn mua hàng nhập khẩu (POVchPO7)

## Nhóm: PO

## Mục tiêu
Port màn hình **Hoá đơn mua hàng nhập khẩu** (menu `10.10.17`, DLL `POVchPO7`)
từ SimbaERP .NET sang Portal.

## Trạng thái

- **Status:** DONE (2026-12-21) — component `Po\Vch\Povchpo7` (route `po.vch.povchpo7`)
- **API docs:** [api/484.md](../api/484.md) — READ-ONLY master-detail (2026-12-12)
- **DLL:** `POVchPO7.dll`
- **SP:** `asPOFilt3` (danh sách + chi tiết) — dùng chung bảng `POPH3`/`POCT3`

## Menu (1 menu active)

| Menu | Route | Tên |
|---|---|---|
| `10.10.17` | `po.vch.povchpo7` | Hoá đơn mua hàng nhập khẩu |

## Việc đã làm

1. `Po\Vch\Povchpo7` — alias `extends Po\Vch\Povchpo3` với `MA_CT = 'PO7'`
2. **Sửa `Povchpo3`**: `self::MA_CT` → `static::MA_CT` (để alias dùng MA_CT riêng)
3. Route `po.vch.povchpo7` (auto-register)

## Bằng chứng verify browser thật (2026-12-21, cty 001)

```
timer: đặt custom 2021-01-01 .. 2022-12-31
/simba/po/vch/povchpo7 → HTTP 200
component catalog::po.vch.povchpo7
header "Hoá đơn mua hàng nhập khẩu"
click "Thực hiện" → tab "Kết quả" → 2 dòng dữ liệu
```

| # | Số HĐ | Ngày CT | Mã NCC | Diễn giải |
|---:|---|---|---|---|
| 1 | `HDMH0009511` | 03/11/2021 | `CCABAO` | |
| 2 | `HDMH00105` | 30/06/2022 | `CCALIEU` | nhập kho 30/06/2022 |

### SP `asPOFilt3` (pKeyPh, pKeyCt — SQL WHERE)

| ma_ct | Số dòng (cty 001) |
|---|---:|
| `PO3` | 4.298 |
| **`PO7`** | **2** |

### Bảng dữ liệu

`PoPh3` (dùng chung PO3 + PO7) = 4.302 dòng cty 001 / 3 cty 002.
`PoPh7` **không tồn tại** — PO7 dùng chung `POPH3` (qua `sysVoucherInfo`:
`PO7 → ph_table_name=POPH3`, `ct_table_name=POPH3`).

## 🔑 Phát hiện: `sysVoucherInfo` map menu → bảng

| menuid | voucher_code | ph_table_name | dữ liệu |
|---|---|---|---|
| `10.10.14` | PO3 | POPH3 | 001=4.302 |
| `10.10.17` | PO7 | POPH3 | (dùng chung) |
| `10.10.26` | PO6 | POPH6 | rỗng |
| `14.10.08` | IN3 | INPH3 | 001=22.904 |
| `14.10.08` | IN4 | INPH3 | (dùng chung) |

→ Kiểm tra `sysVoucherInfo` để biết menu nào dùng chung bảng voucher nào.

## Ghi chú

- PO7 **chỉ có 2 dòng** (2021–2022) → timer mặc định (2026-12) không thấy;
  phải đặt timer custom 2021–2022.
- `sysMenu.par1/par2` = `04.10.05` / `04.10.11` (không dùng cho PO7).
- Task 80 (`PO-don-dat-hang-mua`) và 217 (`PO-hoa-don-mua-dich-vu`) cùng nhóm.


---

## Cập nhật (2026-12-28 — task 607): lưới chi tiết 23 cột theo ảnh

Ảnh `po7-hoa-don-mua-hang-nhap-khau.webp` có 21 cột chi tiết (bộ cột CNY +
NK/TTĐB): `Mã hàng, Tên hàng, Đvt, Kho, Tồn, Số lượng, Đơn giá CNY, Thành tiền CNY,
Chi phí CNY, %NK, Thuế NK CNY, %TTĐB, Thuế TTĐB CNY, %VAT, VAT CNY, Đơn giá VND,
Tiền VND, CP VND, Thuế NK VND, Thuế TTĐB VND, VAT VND`.
Portal trước dùng view PO3 (10 cột NT).
`Povchpo3` render thêm `$maCt`; view shared dùng `@if ($maCt === 'PO7')` →
PO7 có 23 cột, PO3 giữ nguyên 10 cột.
`normalizePoDetail` thêm 14 field (`ton_kho, gia0, tien0, cp, cp_nt, ts_nk,
thue_nk_nt, thue_nk, ts_ttdb, thue_ttdb_nt, thue_ttdb, ts_gtgt, thue_gtgt, ma_nt`).
Verify browser (năm 2022 + Cả năm): detailRow `CTQL212 / Chiếu trúc quế lâm loại
2 12 / Chiếc / KCC / tồn 1 / 128,00 / 90,00 / 11.520,00 / ... / 328.050,00 /
41.990.400,00`.
⚠️ PO7 **không có chứng từ kỳ 12/2026** (chỉ 2021-11-03 và 2022-06-30).
