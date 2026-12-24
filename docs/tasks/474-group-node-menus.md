# Task 474: 13 menu node nhóm báo cáo (không route, không cần màn hình)

## Nhóm: nhiều module (GL / CA / SO / PO / IN / CO)

## Mục tiêu
Ghi nhận 13 menu `active=1` **không có route metadata** và **chưa có task doc** —
tất cả đều là **node nhóm báo cáo** (thư mục cha trong cây menu SimbaERP).

## Trạng thái

- **Status:** DONE (2026-12-21) — xác nhận node nhóm, không cần component
- **Phát hiện:** rà `sysMenu` active=1 type 1/2/4/6 không có route metadata

## 13 menu node nhóm

| Menu | Module | Tên | DLL | Route |
|---|---|---|---|---|
| `02.40.00` | GL | Báo cáo Thuế | (trống) | không có |
| `02.50.00` | GL | Báo cáo Tài chính - Doanh nghiệp | (trống) | không có |
| `02.55.00` | GL | Báo cáo Tài chính - Chủ đầu tư | (trống) | không có |
| `02.60.00` | GL | Báo cáo Phân tích | (trống) | không có |
| `04.20.00` | CA | Báo cáo Tiền mặt, ngân hàng | (trống) | không có |
| `06.20.00` | SO | Báo cáo Bán hàng | (trống) | không có |
| `06.30.00` | SO | Báo cáo Công nợ phải thu | (trống) | không có |
| `10.20.00` | PO | Báo cáo Mua hàng | (trống) | không có |
| `10.30.00` | PO | Báo cáo Công nợ phải trả | (trống) | không có |
| `14.20.00` | IN | Báo cáo Tồn kho | (trống) | không có |
| `17.60.00` | CO | Báo cáo Chi phí | (trống) | không có |
| `18.20.00` | CO | Báo cáo Giá thành sản phẩm | (trống) | không có |
| `18.25.00` | CO | Báo cáo Giá thành công trình | (trống) | không có |

**4 menu node khác đã có task doc:** `02.20.00` (Chứng từ ghi sổ), `02.25.00`
(Nhật ký chung), `20.20.00` (Tài sản), `20.30.00` (Công cụ).

## Vì sao không cần màn hình

| Dấu hiệu | Giá trị |
|---|---|
| `dllName` | **rỗng** (không có DLL nghiệp vụ) |
| `par1/par2/par3` | rỗng |
| `type` | `4` (báo cáo) — nhưng không có `sysReportInfo` row |
| `menuid` | dạng `XX.XX.00` (kết thúc `.00`) |
| Route metadata | **không có** (`SimbaMenuRouteMetadata` bỏ qua vì `hasSourceSlugMetadata()` = false) |

→ Node này chỉ là **thư mục cha** để expand trong cây menu `SimbaERP Menus`;
các báo cáo con (vd `02.20.05`, `02.50.20`) mới là màn hình thật.

## Đối chiếu với cây menu

`sysMenu` có 348 menu `active=1`; 17 menu type 4 không có route → 4 đã có doc,
13 còn lại (bảng trên) → task doc này ghi nhận đầy đủ.

## Kết luận

**Không cần** tạo component/view/route cho 13 menu này — chúng là node nhóm
thuần. Menu con của chúng đã được port trong các task 470–473 và trước đó.

## Ghi chú

- Không tạo route cho node nhóm (route generic `/{module}/{kind}/{slug}` sẽ
  không resolve được vì không có metadata).
- Menu con của `02.50.00` (báo cáo tài chính) — `02.50.20` `glrpttmbctc` vẫn
  SHELL_ONLY vì SP `asGLRptBCTCTM*` là **stub** (chỉ trả tham số).
