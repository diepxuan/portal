# Task 455: CO — Báo cáo INRpt* (alias báo cáo kho)

## Nhóm: CO

## Mục tiêu
Bổ sung route + component cho **6 menu CO** dùng chung báo cáo
`Inrptbkn04` (cùng DLL/SP với module IN — đã có component `In\Rpt\Inrptbkn04`).

## Trạng thái

- **Status:** DONE (2026-12-21) — alias component `CO\Rpt\... extends In\Rpt\Inrptbkn04`
- **API docs:** [api/455.md](../api/455.md) — READ-ONLY báo cáo (2026-12-12)
- **Nguồn phát hiện:** rà `sysMenu` active=1 có route metadata nhưng **chưa có component**
- **DLL:** `Inrptbkn04.dll`
- **SP:** `asInrptbkn04` (dùng chung với IN)

## Menu (6 menu active)

| Menu | Route | Tên báo cáo | rows |
|---|---|---|---:|
| `18.20.14` | `co.rpt.inrptbkn04` | Bảng kê phiếu nhập | 1804 |
| `18.20.17` | `co.rpt.inrptthn01` | Tổng hợp hàng nhập | 34 |
| `18.20.18` | `co.rpt.inrptthn02` | Tổng hợp hàng nhập theo hai chỉ tiêu | 1 (dòng tổng) |
| `18.20.20` | `co.rpt.inrptbkx04` | Bảng kê phiếu xuất | 1 (#SMRpt_TC) |
| `18.20.23` | `co.rpt.inrptthx01` | Tổng hợp hàng xuất | 137 |
| `18.20.26` | `co.rpt.inrptthx02` | Tổng hợp hàng xuất theo hai chỉ tiêu | 1 (#SMRpt_TC) |

## Việc đã làm

Tạo **alias mỏng** `CO\Rpt\Inrptbkn04 extends In\Rpt\Inrptbkn04` cho từng route —
dùng chung logic + view `catalog::in.rpt.Inrptbkn04` với module IN.

## Bằng chứng verify browser thật (2026-12-21)

- HTTP **200** cả 6 route
- component `catalog::co.rpt.inrptbkn04`
- bấm "Thực hiện" → bảng báo cáo có dữ liệu (rows như bảng trên)

## Ghi chú

- Không tạo mới SP/component gốc — chỉ là alias theo module.
- Cột/bảng dữ liệu giống hệt module IN.
