# Task 447: INDMNHVT

## Nhóm: IN

## Mục tiêu
Port màn hình `Nhóm hàng hóa, vật tư` (menu `14.90.05`, moduleid `IN`) từ SimbaERP .NET sang Portal.

## Trạng thái

- **Status:** DONE (2026-12-21) — component `In\Dict\Indmnhvt` (route `in.dict.indmnhvt`)
- **Nguồn phát hiện:** rà `sysMenu` active=1 có route metadata nhưng **chưa có task doc**
- **Menu:** `14.90.05` — Nhóm hàng hóa, vật tư (type=2)
- **Route:** `in.dict.indmnhvt`
- **DLL:** `indmnhvt`
- **Component:** `In\Dict\Indmnhvt`

## Kết quả

Component **đã có sẵn** (port trong đợt trước). Task này ghi lại hồ sơ
+ verify browser thật.

## Bằng chứng verify (2026-12-21)

- Route `in.dict.indmnhvt` → HTTP **200**
- Component `catalog::in.dict.indmnhvt` render thật
- Số dòng: **107**
- Browser thật `http://portal.diepxuan.corp/simba/in/dict/indmnhvt`

## Ghi chú

Menu này **đã có màn hình Portal** từ trước nhưng **thiếu task doc**. Task 443–452
bổ sung hồ sơ cho 10 menu như vậy (phần "menu chưa có task" của goal).
