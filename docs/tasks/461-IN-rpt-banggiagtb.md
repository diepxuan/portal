# Task 461: IN — Bảng giá trung bình (DynamicReport / INRptBangGiaTB)

## Nhóm: IN (báo cáo)

## Mục tiêu
Port báo cáo **Bảng giá trung bình** (menu `14.20.56`, DLL `DynamicReport`)
từ SimbaERP .NET sang Portal.

## Trạng thái

- **Status:** DONE (2026-12-21) — component `In\Rpt\Dynamicreport`
- **API docs:** [api/461.md](../api/461.md) — READ-ONLY báo cáo, phân trang (2026-12-12)
- **Nguồn phát hiện:** rà `sysMenu` active=1 có route metadata nhưng chưa có component
- **DLL:** `DynamicReport.dll`
- **SP:** `asINRptBangGiaTB` (theo `sysReportInfo`: 14.20.56 → `asINRptBangGiaTB`, rpt `BangGiaTB01.rpt`)

## Menu (1 menu active)

| Menu | Route | Tên báo cáo |
|---|---|---|
| `14.20.56` | `in.rpt.dynamicreport` | Bảng giá trung bình |

## Việc đã làm

1. `In\Rpt\Dynamicreport` — kế thừa `AbstractReport`, SP `asINRptBangGiaTB`
2. View `in/rpt/dynamicreport.blade.php` + filter view
3. Route `in.rpt.dynamicreport` (tự sinh theo convention — tên class `Dynamicreport`)

## Bằng chứng verify browser thật (2026-12-21)

- HTTP **200**, component `catalog::in.rpt.dynamicreport`
- bấm "Thực hiện" → **16.855 dòng / 5 cột**
- dòng đầu: `EHDGM1509 | Nệm everhome gấm 15 19 | 1 550 000`

### SP

`asINRptBangGiaTB` (pMa_cty, pNgay1, pNgay2, pMa_kho, pMa_vt)
→ **16.855 dòng** (cty 001, kỳ 2026), cột: ma_kho, ma_vt, ten_vt, gia, gia_nt

## Ghi chú

- Menu dùng DLL `DynamicReport` (form báo cáo động) nhưng `sysReportInfo` map
  menuid 14.20.56 → SP `asINRptBangGiaTB` + rpt `BangGiaTB01.rpt`.
- Bộ lọc: kỳ báo cáo, mã kho, mã vật tư.
