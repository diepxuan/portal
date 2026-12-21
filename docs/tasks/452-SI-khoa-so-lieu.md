# Task 452: SMKS

## Nhóm: SI

## Mục tiêu
Port màn hình `Khoá số liệu` (menu `90.30.05`, moduleid `SI`) từ SimbaERP .NET sang Portal.

## Trạng thái

- **Status:** DONE (2026-12-21) — component `Si\Vch\Smks` (route `si.vch.smks`)
- **Nguồn phát hiện:** rà `sysMenu` active=1 có route metadata nhưng **chưa có task doc**
- **Menu:** `90.30.05` — Khoá số liệu (type=1)
- **Route:** `si.vch.smks`
- **DLL:** `smks`
- **Component:** `Si\Vch\Smks`

## Kết quả

Component **đã có sẵn** (port trong đợt trước). Task này ghi lại hồ sơ
+ verify browser thật.

## Bằng chứng verify (2026-12-21)

- Route `si.vch.smks` → HTTP **200**
- Component `catalog::si.vch.smks` render thật
- Số dòng: **?**
- Browser thật `http://portal.diepxuan.corp/simba/si/vch/smks`

## Ghi chú

Menu này **đã có màn hình Portal** từ trước nhưng **thiếu task doc**. Task 443–452
bổ sung hồ sơ cho 10 menu như vậy (phần "menu chưa có task" của goal).
