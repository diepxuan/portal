# Task 528: Sửa trạng thái SHELL_ONLY lỗi thời — 3 task doc PO (070, 074, 080)

## Nhóm: Docs (task documentation) — audit

## Mục tiêu
Tiếp tục audit `SHELL_ONLY` docs đợt 172 — phát hiện thêm 3 task doc PO vẫn ghi
SHELL_ONLY dù component đã có.

## Trạng thái

- **Status:** DONE (2026-12-27) — 3 doc cập nhật SHELL_ONLY → DONE, verify
  browser thật **3 route** đều **200** + component render
- **Loại:** Docs / audit
- **Nguồn phát hiện:** audit `SHELL_ONLY` × `sysMenu active=1` × route component

## 3 task doc SHELL_ONLY nhưng component ĐÃ CÓ

| Task doc | Menu | Route | Component | Browser |
|---|---|---|---|---|
| 070-PO-chungtu-nhan-hang-mua | 10.10.20 | `po.vch.povchpo4` | `Povchpo4` | 200 |
| 074-PO-phieu-thanhtoan-muahang | 10.10.23 | `po.vch.povchpo5` | `Povchpo5` | 200 |
| 080-PO-don-dat-hang-mua | 10.10.17 | `po.vch.povchpo7` | `Povchpo7` | 200 |

(Dòng cũ: `route muahang.po4/po5/po7 KHONG ton tai trong route:list`.)

## Đã sửa

- Dòng `- **Status:** SHELL_ONLY — route ... KHONG ton tai ...` → `DONE (component)`
- Thêm section **"2026-12-27 — cập nhật trạng thái"** cuối mỗi doc

## Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/po/vch/povchpo4 → 200, catalog::po.vch.povchpo4
/simba/po/vch/povchpo5 → 200, catalog::po.vch.povchpo5
/simba/po/vch/povchpo7 → 200, catalog::po.vch.povchpo7 + timer + input-khachhang
```

## Còn lại sau đợt audit

177 → 177 SHELL_ONLY docs (không đổi) nhưng **3** doc vừa sửa. Tổng số doc có
component tồn tại đã sửa trong 2 đợt (172+173): **13**.

Còn lại chủ yếu:
- `NO_ACTIVE_MENU` (136 case): DLL không khớp menu active=1
- `type=''` (F5 folder) → không có route
- `comp=KHONG` — component chưa có (23 task doc: 020, 338, 200, 217, 226, 228,
  238, 240, 255, 308–312, 328–329 + F5)
