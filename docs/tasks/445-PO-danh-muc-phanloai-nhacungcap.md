# Task 445: ARDMPLKH

## Nhóm: PO

## Mục tiêu
Màn hình **Phân loại nhà cung cấp** (menu `10.90.25`, moduleid PO).

## Trạng thái

- **Status:** DONE (2026-12-21) — component `Po\Dict\Ardmplkh` (route `po.dict.ardmplkh`)
- **Nguồn phát hiện:** rà `sysMenu` active=1 có route metadata nhưng chưa có task doc
- **Menu:** `10.90.25` — Phân loại nhà cung cấp (type=2)
- **Route:** `po.dict.ardmplkh`
- **Component:** `Po\Dict\Ardmplkh` (**alias** của `So\Dict\Ardmplkh`)

## Việc đã làm

Route `po.dict.ardmplkh` trước đây chỉ render **shell metadata** (không có
component). Đã tạo alias `Po\Dict\Ardmplkh extends So\Dict\Ardmplkh`:

- Cùng bảng `DMPlKH`, cùng SP `asARGetDMPLKH`
- Dùng chung view `catalog::so.dict.ardmplkh`

## Bằng chứng verify (2026-12-21)

- Route `po.dict.ardmplkh` → HTTP **200**
- Component `catalog::po.dict.ardmplkh` render thật
- **20 kết quả** (21 row gồm header)
- header: "Danh sách phân loại khách hàng"
