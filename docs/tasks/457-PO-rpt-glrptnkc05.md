# Task 457: PO — Báo cáo GLRptNKC05 (sổ nhật ký mua hàng)

## Nhóm: PO

## Mục tiêu
Bổ sung route + component cho menu `10.20.32` — **Sổ nhật ký mua hàng**
(`GLRptNKC05`) dùng chung báo cáo với module GL.

## Trạng thái

- **Status:** DONE (2026-12-21) — alias component `Po\Rpt\Glrptnkc05`
- **API docs:** [api/457.md](../api/457.md) — READ-ONLY báo cáo (2026-12-12)
- **Nguồn phát hiện:** rà `sysMenu` active=1 có route metadata nhưng chưa có component
- **DLL:** `GLRptNKC05.dll`
- **SP:** `asGLRptNKC05`

## Menu (1 menu active)

| Menu | Route | Tên báo cáo | rows |
|---|---|---|---:|
| `10.20.32` | `po.rpt.glrptnkc05` | Sổ nhật ký mua hàng | 1 (dòng tổng) |

## Việc đã làm

Tạo alias `Po\Rpt\Glrptnkc05 extends Gl\Rpt\Glrptnkc05`
(dùng chung SP + view `catalog::gl.rpt.glrptnkc05`).

## Bằng chứng verify browser thật (2026-12-21)

- HTTP **200**, component `catalog::po.rpt.glrptnkc05`
- bấm "Thực hiện" → 1 dòng tổng (`Tổng phát sinh`)

## Ghi chú

- Không tạo SP/component gốc mới.
