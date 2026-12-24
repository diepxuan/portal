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
