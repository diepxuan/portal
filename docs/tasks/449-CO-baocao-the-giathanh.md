# Task 449: CORptGT01

## Nhóm: CO

## Mục tiêu
Port màn hình `Thẻ giá thành` (menu `18.20.02`, moduleid `CO`) từ SimbaERP .NET sang Portal.

## Trạng thái

- **Status:** DONE (2026-12-21) — component `Co\Rpt\Corptgt01` (route `co.rpt.corptgt01`)
- **Nguồn phát hiện:** rà `sysMenu` active=1 có route metadata nhưng **chưa có task doc**
- **Menu:** `18.20.02` — Thẻ giá thành (type=4)
- **Route:** `co.rpt.corptgt01`
- **DLL:** `corptgt01`
- **Component:** `Co\Rpt\Corptgt01`

## Kết quả

Component **đã có sẵn** (port trong đợt trước). Task này ghi lại hồ sơ
+ verify browser thật.

## Bằng chứng verify (2026-12-21)

- Route `co.rpt.corptgt01` → HTTP **200**
- Component `catalog::co.rpt.corptgt01` render thật
- Số dòng: **1**
- Browser thật `http://portal.diepxuan.corp/simba/co/rpt/corptgt01`

## Ghi chú

Menu này **đã có màn hình Portal** từ trước nhưng **thiếu task doc**. Task 443–452
bổ sung hồ sơ cho 10 menu như vậy (phần "menu chưa có task" của goal).
