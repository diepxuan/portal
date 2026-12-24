# Task 456: FA — Báo cáo INRpt* (alias báo cáo kho)

## Nhóm: FA

## Mục tiêu
Bổ sung route + component cho **4 menu FA** dùng chung báo cáo
`Inrptbkn04` (cùng DLL/SP với module IN — đã có component `In\Rpt\Inrptbkn04`).

## Trạng thái

- **Status:** DONE (2026-12-21) — alias component `FA\Rpt\... extends In\Rpt\Inrptbkn04`
- **API docs:** [api/456.md](../api/456.md) — READ-ONLY báo cáo (2026-12-12)
- **Nguồn phát hiện:** rà `sysMenu` active=1 có route metadata nhưng **chưa có component**
- **DLL:** `Inrptbkn04.dll`
- **SP:** `asInrptbkn04` (dùng chung với IN)

## Menu (4 menu active)

| Menu | Route | Tên báo cáo | rows |
|---|---|---|---:|
| `20.30.08` | `fa.rpt.inrptbkn04` | Bảng kê phiếu nhập | 1804 |
| `20.30.11` | `fa.rpt.inrptthn01` | Tổng hợp hàng nhập | 34 |
| `20.30.14` | `fa.rpt.inrptbkx04` | Bảng kê phiếu xuất | 1 (#SMRpt_TC) |
| `20.30.17` | `fa.rpt.inrptthx01` | Tổng hợp hàng xuất | 137 |

## Việc đã làm

Tạo **alias mỏng** `FA\Rpt\Inrptbkn04 extends In\Rpt\Inrptbkn04` cho từng route —
dùng chung logic + view `catalog::in.rpt.Inrptbkn04` với module IN.

## Bằng chứng verify browser thật (2026-12-21)

- HTTP **200** cả 4 route
- component `catalog::fa.rpt.inrptbkn04`
- bấm "Thực hiện" → bảng báo cáo có dữ liệu (rows như bảng trên)

## Ghi chú

- Không tạo mới SP/component gốc — chỉ là alias theo module.
- Cột/bảng dữ liệu giống hệt module IN.
