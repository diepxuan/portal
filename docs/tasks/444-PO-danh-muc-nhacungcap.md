# Task 444: ARDMKH

## Nhóm: PO

## Mục tiêu
Port màn hình `Nhà cung cấp` (menu `10.90.22`, moduleid `PO`) từ SimbaERP .NET sang Portal.

## Trạng thái

- **Status:** DONE (2026-12-21) — component `Po\Dict\Ardmkh` (route `po.dict.ardmkh`)
- **Nguồn phát hiện:** rà `sysMenu` active=1 có route metadata nhưng **chưa có task doc**
- **Menu:** `10.90.22` — Nhà cung cấp (type=2)
- **Route:** `po.dict.ardmkh`
- **DLL:** `ardmkh`
- **Component:** `Po\Dict\Ardmkh`

## Kết quả

Component **đã có sẵn** (port trong đợt trước). Task này ghi lại hồ sơ
+ verify browser thật.

## Bằng chứng verify (2026-12-21)

- Route `po.dict.ardmkh` → HTTP **200**
- Component `catalog::po.dict.ardmkh` render thật
- Số dòng: **96**
- Browser thật `http://portal.diepxuan.corp/simba/po/dict/ardmkh`

## Ghi chú

Menu này **đã có màn hình Portal** từ trước nhưng **thiếu task doc**. Task 443–452
bổ sung hồ sơ cho 10 menu như vậy (phần "menu chưa có task" của goal).
