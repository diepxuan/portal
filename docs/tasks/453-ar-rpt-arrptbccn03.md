# Task 453: ARRptBCCN03 — Tổng hợp số dư công nợ một tài khoản

## Nhóm: AR / SO / PO (Công nợ)

## Mục tiêu
Port báo cáo **Tổng hợp số dư công nợ một tài khoản** (DLL `ARRptBCCN03.dll`)
từ SimbaERP .NET sang Portal.

## Trạng thái

- **Status:** DONE (2026-12-21) — component `So\Rpt\Arrptbccn03` + alias theo module
- **API docs:** [api/453.md](../api/453.md) — READ-ONLY báo cáo (2026-12-12)
- **Nguồn phát hiện:** rà `sysMenu` active=1 có route metadata nhưng **chưa có component**
- **DLL:** `ARRptBCCN03.dll`
- **SP:** `asARRptBCCN03` (9 tham số)

## Menu (6 menu active, cùng 1 DLL)

| Menu | Module | Route | Tên |
|---|---|---|---|
| `06.30.23` | SO | `so.rpt.arrptbccn03063023` | Tổng hợp số dư công nợ một tài khoản |
| `06.30.44` | SO | `so.rpt.arrptbccn03063044` | ... dư đầu |
| `06.30.47` | SO | `so.rpt.arrptbccn03063047` | ... dư cuối |
| `10.30.20` | PO | `po.rpt.arrptbccn03103020` | Tổng hợp số dư công nợ một tài khoản |
| `10.30.44` | PO | `po.rpt.arrptbccn03103044` | ... dư đầu |
| `10.30.47` | PO | `po.rpt.arrptbccn03103047` | ... dư cuối |

## Việc đã làm

1. `So\Rpt\Arrptbccn03` — kế thừa `AbstractReport`, SP `asARRptBCCN03`
2. 6 alias mỏng (`Arrptbccn03063023`, `...044`, `...047`; `Po\Rpt\Arrptbccn03103020`, `...044`, `...047`)
3. View `so/rpt/arrptbccn03.blade.php` + filter `so/rpt/filters/arrptbccn03.blade.php`
4. **FIX BUG wrapper `AsARRptBCCN03::call()`** — trước đây truyền `[]` rỗng
   (giống `AsCOGetDMSPCT` task 167) → luôn 0 dòng. Đã map 9 tham số.

## Bằng chứng verify browser thật (2026-12-21)

| Route | HTTP | component | rows | cols |
|---|---|---:|---:|---:|
| `so.rpt.arrptbccn03063023` | 200 | `catalog::so.rpt.arrptbccn03063023` | **352** | 7 |
| `so.rpt.arrptbccn03063044` | 200 | `catalog::so.rpt.arrptbccn03063044` | **352** | 5 |
| `so.rpt.arrptbccn03063047` | 200 | `catalog::so.rpt.arrptbccn03063047` | **352** | 5 |
| `po.rpt.arrptbccn03103020` | 200 | `catalog::po.rpt.arrptbccn03103020` | **352** | 7 |
| `po.rpt.arrptbccn03103044` | 200 | `catalog::po.rpt.arrptbccn03103044` | **352** | 5 |
| `po.rpt.arrptbccn03103047` | 200 | `catalog::po.rpt.arrptbccn03103047` | **352** | 5 |

Dòng đầu: `ma_kh="" | ten_kh="#SMRpt_TC" | du_no1=3 031 723 434 | du_co1=11 211 756 090`

## Ghi chú

- SP trả **434 dòng** khi gọi trực tiếp (đã kiểm chứng), hiển thị **352** sau khi
  lọc dòng tổng (bold/has_sysmsg).
- Cột thật: ma_kh, ten_kh, du_no1, du_co1, du_no_nt1, du_co_nt1, ps_no, ps_co,
  ps_no_nt, ps_co_nt, du_no_ck, du_co_ck, du_no_ck_nt, du_co_ck_nt, bold, has_sysmsg
