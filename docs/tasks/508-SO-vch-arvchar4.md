# Task 508: SO — Phiếu bù trừ công nợ (ARVchAR4)

- **API docs:** [api/508.md](../api/508.md) — READ-ONLY AR4 bù trừ công nợ (asARFilt4/asARGetPH4) (2026-12-28)

## Nhóm: SO (Bán hàng) — chứng từ (AR)

## Mục tiêu
Tạo màn hình Portal cho menu **06.10.29** "Phiếu bù trừ công nợ" (`ARVchAR4`,
type=1, active=1) — menu active chưa có component/task doc.

## Trạng thái

- **Status:** DONE (2026-12-27) — component `So\Vch\Arvchar4` + route
  `so.vch.arvchar4`, verify browser thật (200, **0 dòng**)
- **Menu:** `06.10.29` (type=1, active=1)
- **DLL:** `ARVchAR4` / `frmArVchAR4` (form nhập `frmArVchAR4`, find `frmArVchAR4Find`)
- **SP danh sách:** `asARFilt4` (**2 tham số** `@pKeyPh, @pKeyCt` — đoạn SQL WHERE)
- **SP chi tiết:** `asARGetPH4` (**4 tham số** `@pMa_cty, @pStt_rec, @pMa_ct, @pStruct`)

## Dữ liệu thật (cty 001)

| Bảng / SP | Số dòng |
|---|---:|
| `ArPh4` (21 cột) | **0** |
| `ArCt4` (19 cột) | **0** |
| `asARFilt4` (`ma_ct='AR4'`) | **0** |

## 🔑 Điểm phát hiện

- SP `asARFilt4` **có tồn tại** (tên khớp pattern `asARFilt4`) — trước tìm
  `asARFilt` (không có) → dễ tưởng AR4 không có SP list
- `asARGetPH4` trả `top 1` theo `stt_rec + '%'`, `pMa_ct` phải = `'AR4'`

## Giao diện (8 cột danh sách)

Số CT · Ngày CT · Loại CT · Mã NT · Tiền · Thuế vào · Thuế ra
(+ bảng chi tiết: TK, Mã KH, Diễn giải, PS Nợ, PS Có)

## Việc đã làm

1. `So\Vch\Arvchar4` (đọc `asARFilt4` + `asARGetPH4`)
2. View `so/vch/arvchar4.blade.php`
3. Task doc mới này

## Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/so/vch/arvchar4 → 200
component catalog::so.vch.arvchar4
headers: # | Số CT | Ngày CT | Loại CT | Mã NT | Tiền | Thuế vào | Thuế ra
rows: 0 (ArPh4 = 0 dòng), errorMessage=null
```
