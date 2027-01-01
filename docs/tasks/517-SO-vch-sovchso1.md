# Task 517: SO — Đơn đặt hàng (SOVchSO1)

- **API docs:** [api/517.md](../api/517.md) — READ-ONLY SO1 (asSoFilt1/asSOGetCT1) (2026-12-28)

## Nhóm: SO (Bán hàng) — chứng từ

## Mục tiêu
Tạo màn hình Portal cho menu **06.10.02** "Đơn đặt hàng" (`SOVchSO1`,
type=1, active=1) — menu active đã có route metadata `so.vch.sovchso1` nhưng
component trước đây trỏ **SAI** (`Hoadonbanhang`) → task 383 đã comment →
shell SimbaPage. Nay port component đúng.

## Trạng thái

- **Status:** DONE (2026-12-27) — component `So\Vch\Sovchso1` + route
  `so.vch.sovchso1`, verify browser thật (200, **0 dòng**)
- **Menu:** `06.10.02` (type=1, active=1)
- **DLL:** `SOVchSO1`
- **SP danh sách:** `asSoFilt1` (**2 tham số** `@pKeyPh, @pKeyCt` — đoạn SQL WHERE)
- **SP chi tiết:** `asSOGetCT1` (**3 tham số** `@pMa_cty, @pStt_rec, @pStruct`)

## Dữ liệu thật (cty 001)

| Nguồn | Số dòng |
|---|---:|
| `SoPh1` | **0** |
| `asSoFilt1` (`ma_ct='SO1'`) | **0** |
| `soct` SO1 | **0** (`soct` chỉ có SO3=305890, SO4=6184) |

## Giao diện (9 cột danh sách)

Số CT · Ngày CT · Mã KH · Tên khách hàng · Diễn giải · Tiền · Thuế · Tổng TT
(+ bảng chi tiết: stt_rec0, ma_vt, ten_vt, dvt, so_luong, gia, tien).

## Việc đã làm

1. `So\Vch\Sovchso1` (đọc `asSoFilt1` + `asSoGetCt1`)
2. View `so/vch/sovchso1.blade.php`
3. Cập nhật task 383 + task doc 517 mới

## Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/so/vch/sovchso1 → 200
component catalog::so.vch.sovchso1
headers: # | Số CT | Ngày CT | Mã KH | Tên khách hàng | Diễn giải | Tiền | Thuế
  | Tổng TT
rows: 0 (SoPh1 = 0 dòng)
```
