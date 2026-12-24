# Task 460: SO — Báo cáo bán hàng theo hai chỉ tiêu (SORptBCPT06)

## Nhóm: SO (báo cáo)

## Mục tiêu
Port báo cáo **Báo cáo bán hàng theo hai chỉ tiêu** (DLL `SORptBCPT06.dll`).

## Trạng thái

- **Status:** DONE (2026-12-21) — component `So\Rpt\Sorptbcpt06`
- **API docs:** [api/460.md](../api/460.md) — READ-ONLY báo cáo (2026-12-12)
- **Nguồn phát hiện:** rà `sysMenu` active=1 có route metadata nhưng chưa có component
- **DLL:** `SORptBCPT06.dll`
- **SP:** `asSORptBCPT06` (25 params)

## Menu (1 menu active)

| Menu | Route | Tên báo cáo |
|---|---|---|
| `06.20.26` | `so.rpt.sorptbcpt06` | Báo cáo bán hàng theo hai chỉ tiêu |

## Bằng chứng verify browser thật (2026-12-21)

- HTTP **200**, component `catalog::so.rpt.sorptbcpt06`
- bấm "Thực hiện" → **505 dòng / 10 cột**
- dòng đầu: `1HIENNT | Hiền chợ NT | 17 | 10 484 629 | 2 615 000`

### SP

`asSORptBCPT06` (25 tham số) — trả **7.205 dòng** khi gọi trực tiếp (đã kiểm chứng),
component hiển thị **505 dòng** (đã nhóm/lọc theo group/detail).

### Cột

`ma_cty, bold, has_sysmsg, ma_group, ten_group, ma_detail, ten_detail, dvt,
so_luong, tien_nt2, tien2, tien_ck, tien_ck_nt, ck_ds, ck_ds_nt, tien_sck,
tien_sck_nt, tien_von_nt, tien_von`

## Ghi chú

- Bộ lọc: kỳ báo cáo, mã KH, nhóm KH, mã VT, nhóm VT, mã kho, mã HĐ, mã NT,
  group/detail.
- `sysReportInfo`: 06.20.26 → `asSORptBCPT06` (mau 01, rpt SOBCPT061.rpt).
