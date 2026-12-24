# Task 454: ARRptBCCN01a — Sổ chi tiết công nợ nhiều khách hàng / NCC

## Nhóm: AR / SO / PO (Công nợ)

## Mục tiêu
Port báo cáo **Sổ chi tiết công nợ nhiều khách hàng / nhiều nhà cung cấp**
(DLL `ARRptBCCN01a.dll`) từ SimbaERP .NET sang Portal.

## Trạng thái

- **Status:** DONE (2026-12-21) — component `So\Rpt\Arrptbccn01a` + alias theo module
- **API docs:** [api/454.md](../api/454.md) — READ-ONLY báo cáo (2026-12-12)
- **Nguồn phát hiện:** rà `sysMenu` active=1 có route metadata nhưng **chưa có component**
- **DLL:** `ARRptBCCN01a.dll`
- **SP:** `asARRptBCCN01a` (6 tham số)

## Menu (4 menu active, cùng 1 DLL)

| Menu | Module | Route | Tên |
|---|---|---|---|
| `06.30.17` | SO | `so.rpt.arrptbccn01a063017` | Sổ chi tiết công nợ nhiều khách hàng |
| `06.30.41` | SO | `so.rpt.arrptbccn01a063041` | ... in liên tục |
| `10.30.14` | PO | `po.rpt.arrptbccn01a103014` | Sổ chi tiết công nợ nhiều nhà cung cấp |
| `10.30.27` | PO | `po.rpt.arrptbccn01a103027` | ... in liên tục |

## Việc đã làm

1. `So\Rpt\Arrptbccn01a` — kế thừa `AbstractReport`, SP `asARRptBCCN01a`
2. 4 alias mỏng (`Arrptbccn01a063017`, `...041`; `Po\Rpt\Arrptbccn01a103014`, `...027`)
3. View + filter view

## Bằng chứng verify browser thật (2026-12-21)

| Route | HTTP | component | rows | cols |
|---|---|---:|---:|---:|
| `so.rpt.arrptbccn01a063017` | 200 | `catalog::so.rpt.arrptbccn01a063017` | **360** | 10 |
| `so.rpt.arrptbccn01a063041` | 200 | `catalog::so.rpt.arrptbccn01a063041` | **360** | 10 |
| `po.rpt.arrptbccn01a103014` | 200 | `catalog::po.rpt.arrptbccn01a103014` | **360** | 10 |
| `po.rpt.arrptbccn01a103027` | 200 | `catalog::po.rpt.arrptbccn01a103027` | **360** | 10 |

## Ghi chú

- Cột thật: ma_kh, ten_kh, dn_dk, dn_dk_nt, dc_dk, dc_dk_nt, ps_no, ps_co,
  ps_no_nt, ps_co_nt, dn_ck, dn_ck_nt, dc_ck, dc_ck_nt, tag, bold, has_sysmsg
- **Phát hiện quan trọng:** SP báo `The active result for the query contains no fields`
  khi gọi bằng raw `EXEC` → nguyên nhân là **thiếu `SET NOCOUNT ON`**, KHÔNG phải SP bug.
  Wrapper `ProcedureCaller::call()` tự thêm `SET NOCOUNT ON` → chạy bình thường.
