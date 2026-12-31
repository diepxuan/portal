# Task 507: SO — Hoá đơn dịch vụ (SOVchSO5)

- **API docs:** [api/507.md](../api/507.md) — READ-ONLY SO5 (asSoFilt5/asSOGetCT5) (2026-12-28)

## Nhóm: SO (Bán hàng) — chứng từ

## Mục tiêu
Tạo màn hình Portal cho menu **06.10.14** "Hoá đơn dịch vụ" (`SOVchSO5`,
type=1, active=1) — menu active chưa có component/task doc.

## Trạng thái

- **Status:** DONE (2026-12-27) — component `So\Vch\Sovchso5` + route
  `so.vch.sovchso5`, verify browser thật (200, **0 dòng**)
- **Menu:** `06.10.14` (type=1, active=1)
- **DLL:** `SOVchSO5` / `frmSOVchSO5`
- **SP danh sách:** `asSoFilt5` (**2 tham số** `@pKeyPh, @pKeyCt`)
- **SP chi tiết:** `asSOGetCT5` (**3 tham số** `@pMa_cty, @pStt_rec, @pStruct`)

## Dữ liệu thật (cty 001)

| Bảng / SP | Số dòng |
|---|---:|
| `soct` `ma_ct='SO5'` | **0** |

`soct` (cty 001): **SO3=305890 · SO4=6184** → **SO5 chưa có chứng từ**.

## Pattern

Dùng pattern `Sovchso4` (task 465, menu 06.10.11): 2 bảng danh sách + chi tiết,
chọn dòng xem chi tiết.

## Giao diện (9 cột danh sách)

Số CT · Ngày CT · Mã KH · Tên khách hàng · Diễn giải · Tiền · Thuế · Tổng TT
(+ bảng chi tiết: stt_rec0, ma_vt, ten_vt, dvt, so_luong, gia, tien).

## Việc đã làm

1. `So\Vch\Sovchso5` (đọc `asSoFilt5` + `asSOGetCT5`)
2. View `so/vch/sovchso5.blade.php`
3. Task doc mới này

## Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/so/vch/sovchso5 → 200
component catalog::so.vch.sovchso5
headers: # | Số CT | Ngày CT | Mã KH | Tên khách hàng | Diễn giải | Tiền | Thuế
  | Tổng TT
rows: 0 (soct SO5 = 0 dòng), errorMessage=null
```
