# Task 446: INDMVT

## Nhóm: IN

## Mục tiêu
Port màn hình `Hàng hóa, vật tư` (menu `14.90.02`, moduleid `IN`) từ SimbaERP .NET sang Portal.

## Trạng thái

- **Status:** DONE (2026-12-21) — component `In\Dict\Indmvt` (route `in.dict.indmvt`)
- **Nguồn phát hiện:** rà `sysMenu` active=1 có route metadata nhưng **chưa có task doc**
- **Menu:** `14.90.02` — Hàng hóa, vật tư (type=2)
- **Route:** `in.dict.indmvt`
- **DLL:** `indmvt`
- **Component:** `In\Dict\Indmvt`

## Kết quả

Component **đã có sẵn** (port trong đợt trước). Task này ghi lại hồ sơ
+ verify browser thật.

## Bằng chứng verify (2026-12-21)

- Route `in.dict.indmvt` → HTTP **200**
- Component `catalog::in.dict.indmvt` render thật
- Số dòng: **3663**
- Browser thật `http://portal.diepxuan.corp/simba/in/dict/indmvt`

## Ghi chú

Menu này **đã có màn hình Portal** từ trước nhưng **thiếu task doc**. Task 443–452
bổ sung hồ sơ cho 10 menu như vậy (phần "menu chưa có task" của goal).
