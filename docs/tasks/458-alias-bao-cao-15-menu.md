# Task 458: Alias báo cáo dùng chung (15 menu CA/CO/SO/PO/IN)

## Nhóm: CA / CO / SO / PO / IN (báo cáo)

## Mục tiêu
Bổ sung component + route cho **15 menu active** có route metadata nhưng **chưa có
component**, tất cả đều **dùng chung DLL/SP** với menu đã có component ở module khác.

## Trạng thái

- **Status:** DONE (2026-12-21) — alias component mỏng (extends parent)
- **API docs:** [api/458.md](../api/458.md) — 25 route API Rpt (15 alias + 10 gốc) (2026-12-12)
- **Nguồn phát hiện:** rà `sysMenu` active=1 có route metadata nhưng chưa có component
- **Cách làm:** alias mỏng `{Module}\Rpt\{Class} extends {ParentModule}\Rpt\{Parent}`,
  dùng chung SP wrapper + view của parent.

## 15 menu

| Menu | Route | Module | Component (alias) | Tên | Kết quả |
|---|---|---|---|---|---|
| `04.20.29` | `ca.rpt.glrptbk01` | CA | `Ca\Rpt\Glrptbk01` | Bảng kê chứng từ | 1 dòng / 15 cột |
| `17.60.02` | `co.rpt.glrptbk01176002` | CO | `Co\Rpt\Glrptbk01176002` | Bảng kê chứng từ | 1 dòng / 17 cột |
| `17.60.05` | `co.rpt.glrptth01176005` | CO | `Co\Rpt\Glrptth01176005` | Tổng hợp phát sinh nhóm | 1 dòng / 5 cột |
| `06.20.50` | `so.rpt.glrptnkc04` | SO | `So\Rpt\Glrptnkc04` | Sổ nhật ký bán hàng | 1 dòng / 17 cột |
| `06.20.83` | `so.rpt.sorptbcpt03062083` | SO | `So\Rpt\Sorptbcpt03062083` | Báo cáo chi tiết lãi lỗ | 0 dòng (giống parent) |
| `06.20.86` | `so.rpt.sorptbcpt04062086` | SO | `So\Rpt\Sorptbcpt04062086` | Báo cáo doanh số theo nhóm | 0 dòng (giống parent) |
| `06.30.50` | `so.rpt.arrptbccn05063050` | SO | `So\Rpt\Arrptbccn05063050` | Biên bản đối chiếu công nợ | 1 dòng / 10 cột |
| `10.30.26` | `po.rpt.arrptbccn05103026` | PO | `Po\Rpt\Arrptbccn05103026` | Biên bản đối chiếu công nợ | 1 dòng / 10 cột |
| `10.30.50` | `po.rpt.arrptbccn05103050` | PO | `Po\Rpt\Arrptbccn05103050` | Biên bản đối chiếu công nợ | 1 dòng / 10 cột |
| `10.30.17` | `po.rpt.arrptbccn02` | PO | `Po\Rpt\Arrptbccn02` | Bảng cân đối phát sinh | 1 dòng / 9 cột |
| `10.30.35` | `po.rpt.arrptbccn04` | PO | `Po\Rpt\Arrptbccn04` | Bảng cân đối phát sinh | 0 dòng (giống parent) |
| `18.25.14` | `co.rpt.arrptbccn04` | CO | `Co\Rpt\Arrptbccn04` | Bảng cân đối phát sinh | 0 dòng (giống parent) |
| `14.20.05` | `in.rpt.inrptctvt02142005` | IN | `In\Rpt\Inrptctvt02142005` | Thẻ kho (in tất cả) | 3.379 dòng |
| `18.25.08` | `co.rpt.corptgt03182508` | CO | `Co\Rpt\Corptgt03182508` | Bảng giá thành công trình | 0 dòng (giống parent) |
| `18.25.11` | `co.rpt.corptgt03182511` | CO | `Co\Rpt\Corptgt03182511` | Báo cáo lãi lỗ theo công trình | 0 dòng (giống parent) |


## Bằng chứng verify browser thật (2026-12-21)

- Cả **15 route**: HTTP **200**
- component đúng `catalog::{module}.rpt.{slug}`
- bấm "Thực hiện" → bảng báo cáo render (rows như cột "Kết quả" ở trên)

### Ghi chú về các báo cáo 0 dòng

Các báo cáo `sorptbcpt03`, `sorptbcpt04`, `arrptbccn04`, `corptgt03` trả **0 dòng**
khi gọi SP với kỳ báo cáo — **parent component cũng vậy** (đã verify parent).
Không phải lỗi alias; dữ liệu kỳ 2026 không có phát sinh cho các báo cáo này.

## Ghi chú

- Không tạo SP/component gốc mới — chỉ kế thừa.
- Task doc này gộp 15 menu cùng cách xử lý (alias).
