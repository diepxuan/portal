# Task 448: INDMKHO

## Nhóm: IN

## Mục tiêu
Port màn hình `Kho hàng` (menu `14.90.14`, moduleid `IN`) từ SimbaERP .NET sang Portal.

## Trạng thái

- **Status:** DONE (2026-12-21) — component `In\Dict\Indmkho` (route `in.dict.indmkho`)
- **Nguồn phát hiện:** rà `sysMenu` active=1 có route metadata nhưng **chưa có task doc**
- **Menu:** `14.90.14` — Kho hàng (type=2)
- **Route:** `in.dict.indmkho`
- **DLL:** `indmkho`
- **Component:** `In\Dict\Indmkho`

## Kết quả

Component **đã có sẵn** (port trong đợt trước). Task này ghi lại hồ sơ
+ verify browser thật.

## Bằng chứng verify (2026-12-21)

- Route `in.dict.indmkho` → HTTP **200**
- Component `catalog::in.dict.indmkho` render thật
- Số dòng: **20**
- Browser thật `http://portal.diepxuan.corp/simba/in/dict/indmkho`

## Ghi chú

Menu này **đã có màn hình Portal** từ trước nhưng **thiếu task doc**. Task 443–452
bổ sung hồ sơ cho 10 menu như vậy (phần "menu chưa có task" của goal).
