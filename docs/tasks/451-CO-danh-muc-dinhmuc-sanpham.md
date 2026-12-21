# Task 451: CODMBOM

## Nhóm: CO

## Mục tiêu
Port màn hình `Định mức sản phẩm` (menu `18.90.11`, moduleid `CO`) từ SimbaERP .NET sang Portal.

## Trạng thái

- **Status:** DONE (2026-12-21) — component `Co\Dict\Codmbom` (route `co.dict.codmbom`)
- **Nguồn phát hiện:** rà `sysMenu` active=1 có route metadata nhưng **chưa có task doc**
- **Menu:** `18.90.11` — Định mức sản phẩm (type=2)
- **Route:** `co.dict.codmbom`
- **DLL:** `codmbom`
- **Component:** `Co\Dict\Codmbom`

## Kết quả

Component **đã có sẵn** (port trong đợt trước). Task này ghi lại hồ sơ
+ verify browser thật.

## Bằng chứng verify (2026-12-21)

- Route `co.dict.codmbom` → HTTP **200**
- Component `catalog::co.dict.codmbom` render thật
- Số dòng: **9**
- Browser thật `http://portal.diepxuan.corp/simba/co/dict/codmbom`

## Ghi chú

Menu này **đã có màn hình Portal** từ trước nhưng **thiếu task doc**. Task 443–452
bổ sung hồ sơ cho 10 menu như vậy (phần "menu chưa có task" của goal).
