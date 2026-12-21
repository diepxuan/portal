# Task 450: CORptGT02

## Nhóm: CO

## Mục tiêu
Port màn hình `Bảng tính giá thành sản phẩm` (menu `18.20.05`, moduleid `CO`) từ SimbaERP .NET sang Portal.

## Trạng thái

- **Status:** DONE (2026-12-21) — component `Co\Rpt\Corptgt02` (route `co.rpt.corptgt02`)
- **Nguồn phát hiện:** rà `sysMenu` active=1 có route metadata nhưng **chưa có task doc**
- **Menu:** `18.20.05` — Bảng tính giá thành sản phẩm (type=4)
- **Route:** `co.rpt.corptgt02`
- **DLL:** `corptgt02`
- **Component:** `Co\Rpt\Corptgt02`

## Kết quả

Component **đã có sẵn** (port trong đợt trước). Task này ghi lại hồ sơ
+ verify browser thật.

## Bằng chứng verify (2026-12-21)

- Route `co.rpt.corptgt02` → HTTP **200**
- Component `catalog::co.rpt.corptgt02` render thật
- Số dòng: **1**
- Browser thật `http://portal.diepxuan.corp/simba/co/rpt/corptgt02`

## Ghi chú

Menu này **đã có màn hình Portal** từ trước nhưng **thiếu task doc**. Task 443–452
bổ sung hồ sơ cho 10 menu như vậy (phần "menu chưa có task" của goal).
