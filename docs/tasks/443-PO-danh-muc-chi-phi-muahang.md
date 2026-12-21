# Task 443: PODMCP

## Nhóm: PO

## Mục tiêu
Port màn hình `Chi phí mua hàng` (menu `10.90.14`, moduleid `PO`) từ SimbaERP .NET sang Portal.

## Trạng thái

- **Status:** DONE (2026-12-21) — component `Po\Dict\Podmcp` (route `po.dict.podmcp`)
- **Nguồn phát hiện:** rà `sysMenu` active=1 có route metadata nhưng **chưa có task doc**
- **Menu:** `10.90.14` — Chi phí mua hàng (type=2)
- **Route:** `po.dict.podmcp`
- **DLL:** `podmcp`
- **Component:** `Po\Dict\Podmcp`

## Kết quả

Component **đã có sẵn** (port trong đợt trước). Task này ghi lại hồ sơ
+ verify browser thật.

## Bằng chứng verify (2026-12-21)

- Route `po.dict.podmcp` → HTTP **200**
- Component `catalog::po.dict.podmcp` render thật
- Số dòng: **3**
- Browser thật `http://portal.diepxuan.corp/simba/po/dict/podmcp`

## Ghi chú

Menu này **đã có màn hình Portal** từ trước nhưng **thiếu task doc**. Task 443–452
bổ sung hồ sơ cho 10 menu như vậy (phần "menu chưa có task" của goal).
