# Task 445: ARDMPLKH

## Nhóm: PO

## Mục tiêu
Màn hình **Phân loại nhà cung cấp** (menu `10.90.25`, moduleid PO).

## Trạng thái

- **Status:** DONE (2026-12-21) — component `Po\Dict\Ardmplkh` (route `po.dict.ardmplkh`)
- **API docs:** [api/445.md](../api/445.md) — CRUD alias PO (2026-12-12)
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


---

## Ghi chú phát hiện (2026-12-21)

Đợt rà này ban đầu tạo 10 task doc (443–452) cho 10 menu chưa có doc.
Kiểm tra lại phát hiện **9/10 đã có doc cũ** (bị bỏ sót vì scan cũ không đọc
`| **DLL** |` dạng bảng và không quét thư mục `phase 1/`):

| Task mới | DLL | Doc cũ đã có |
|---|---|---|
| 443 | podmcp | `phase 1/063-PO-danhmuc-chuongtrinh-muahang.md` |
| 444 | ardmkh | `phase 1/001-ar-danh-muc-khach-hang.md`, `phase 1/373-po-ardmkh-nha-cung-cap.md` |
| 446 | indmvt | `phase 1/114-IN-danhmuc-vattu.md` |
| 447 | indmnhvt | `phase 1/225-in-danh-muc-nhom-vat-tu.md` |
| 448 | indmkho | `100-IN-danhmuc-kho.md` |
| 449 | corptgt01 | `344-co-rpt-gt01.md` |
| 450 | corptgt02 | `345-co-rpt-gt02.md` |
| 451 | codmbom | `039-co-dinh-muc-bom.md`, `166-co-dmbom-dinh-muc-nguyen-vat-lieu.md` |
| 452 | smks | `phase 1/360-si-smks-khoa-so-lieu-ky.md` |

→ **Đã xoá 9 doc trùng khỏi PR**; giữ lại **duy nhất 445** (`po.dict.ardmplkh`,
menu `10.90.25` PO) vì doc cũ `phase 1/003` chỉ phủ route `so.dict.ardmplkh`.
