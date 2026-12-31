# Task 506: PO — Hoá đơn mua dịch vụ (POVchPO6)

- **API docs:** [api/506.md](../api/506.md) — READ-ONLY PO6 (asPOFilt6/asPOGetCT6) (2026-12-28)

## Nhóm: PO (Mua hàng) — chứng từ

## Mục tiêu
Tạo màn hình Portal cho menu **10.10.26** "Hoá đơn mua dịch vụ" (`POVchPO6`,
type=1, active=1) — menu active chưa có component/task doc.

## Trạng thái

- **Status:** DONE (2026-12-27) — component `Po\Vch\Povchpo6` + route
  `po.vch.povchpo6`, verify browser thật (200, **0 dòng**)
- **Menu:** `10.10.26` (type=1, active=1)
- **DLL:** `PoVchPO6` / `frmPoVchPO6`
- **SP danh sách:** `asPOFilt6` (**2 tham số** `@pKeyPh, @pKeyCt`)
- **SP chi tiết:** `asPOGetCT6` (**3 tham số** `@pMa_cty, @pStt_rec, @pStruct`)

## Dữ liệu thật (cty 001)

| Bảng / SP | Số dòng |
|---|---:|
| `poct` `ma_ct='PO6'` | **0** |
| `asPOFilt6` (`ma_ct='PO6'`) | **0** |

`poct` (cty 001) có các loại: **PO3=20167, PO5=106, PO4=238, PO7=25, PO1=2** → PO6 **chưa có chứng từ**.

## Pattern

Dùng pattern `Po\Vch\Povchpo5` (task 464, menu 10.10.23): danh sách + chi tiết
2 bảng, chọn dòng để xem chi tiết. `AsPOFilt6` (**2 tham số**, khác `asPOFilt5`
và các Filt khác) — wrapper đã đúng.

## Giao diện (9 cột danh sách)

Số CT · Ngày CT · Mã NCC · Tên NCC · Diễn giải · Tiền · Thuế · Tổng TT
(+ bảng chi tiết bên dưới khi có dòng: stt_rec0, ma_vt, ten_vt, dvt, so_luong,
gia, tien, thue_gtgt).

## Việc đã làm

1. `Po\Vch\Povchpo6` (đọc `asPOFilt6` + `asPOGetCT6`)
2. View `po/vch/povchpo6.blade.php`
3. Task doc mới này

## Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/po/vch/povchpo6 → 200
component catalog::po.vch.povchpo6
headers: # | Số CT | Ngày CT | Mã NCC | Tên NCC | Diễn giải | Tiền | Thuế | Tổng TT
rows: 0 (poct PO6 = 0 dòng)
```
