# Task 606: SO3 — Bổ sung lưới chi tiết đầy đủ theo ảnh SimbaERP

## Nhóm: SO — hoá đơn bán hàng (menu 06.10.05)

## Mục tiêu
Ảnh SimbaERP `so3-hoa-don-ban-hang.webp` có lưới chi tiết **15 cột**:
Mã hàng, Tên hàng, Đvt, Kho, **Tồn**, Số lượng, **Giá VND**, **Tiền bán VND**,
**% CK**, **CK VND**, **% VAT**, **VAT VND**, **Giá vốn VND**, **Tiền vốn VND**,
**NVKD**.
Portal trước hiển thị 10 cột NT (`Mã VT / Tên VT / DVT / Kho / Số lượng /
Giá NT / Thành tiền NT / Thuế NT / Tổng NT`).

## Trạng thái

- **Status:** DONE (2026-12-28) — `Sovchso3` dùng `AsSOGetCT3::normalizeDetail`
  (đã có đủ field) + view lưới chi tiết 16 cột (15 ảnh + #); verify browser thật

## 🔑 Bằng chứng DLL + SP

DLL `SOVchSO3.dll/.../frmSoVchSO3.cs` HeaderText/DataPropertyName (tab Chi tiết):
`ma_vt ("Mã hàng"), ten_vt ("Tên hàng"), dvt ("Đvt"), ma_kho ("Kho"), ton ("Tồn"),
so_luong ("Số lượng"), gia2 ("Giá VND"), tien2 ("T. bán VND"), tl_ck ("% CK"),
tien_ck ("CK VND"), ts_gtgt ("% VAT"), thue_gtgt ("VAT VND"), gia ("Giá vốn VND"),
tien ("T. vốn VND"), ma_nvkd ("NVKD")`.

`asSOGetCT3` (render SP) + `AsSOGetCT3::normalizeDetail` đã map đủ:
`ton_kho, gia2, tien2, tl_ck, tien_ck, ts_gtgt, thue_gtgt, gia, tien, ma_nvkd`.

## Dữ liệu thật (cty 001)

`SOPH3` (SO3): 1.155 dòng (toàn kỳ), `SOCT4`... `SOCT3` 1.500+ dòng.
Dòng thật (hoá đơn `001wSO30000000774024`, `so_ct=HDBH02176`):
`ma_vt=CUNHN2M, ten_vt="Chiếu nhựa Hà Nội 180x200", dvt=Chiếc, ma_kho=KXE03166,
ton_kho=1, so_luong=20, gia2=72.000, tien2=1.440.000, tl_ck=0, ts_gtgt=0,
thue_gtgt=0`.

## Đã làm

1. View `so/vch/sovchso3.blade.php` — lưới chi tiết **10 → 16 cột** (đúng thứ tự ảnh):
   `# / Mã hàng / Tên hàng / Đvt / Kho / Tồn / Số lượng / Giá VND / Tiền bán VND /
   %CK / CK VND / %VAT / VAT VND / Giá vốn VND / Tiền vốn VND / NVKD`
2. `AsSOGetCT3::normalizeDetail` đã đủ field (`ton_kho, gia2, tien2, tl_ck,
   tien_ck, ts_gtgt, thue_gtgt, gia, tien, ma_nvkd`) — không cần sửa component
3. Cập nhật task doc 197 + task doc 606 mới

## Bằng chứng verify browser thật (2026-12-28, cty 001)

```
/simba/so/vch/sovchso3 → 200
  click "Thực hiện" → danh sách hoá đơn
  chọn hoá đơn đầu → detailHeaders (16):
        # | Mã hàng | Tên hàng | Đvt | Kho | Tồn | Số lượng | Giá VND |
        Tiền bán VND | %CK | CK VND | %VAT | VAT VND | Giá vốn VND |
        Tiền vốn VND | NVKD
  detailRow: 1 | CN3KG | Chăn lông 3kg | Cái | KXE01593 | 1 | 3,00 |
             140.000,00 | 420.000,00 | 0,00 | 0,00 | 0,00 | 0,00 |
             152.084,00 | 456.252,00 |
```

## Ghi chú

- **Không ghi thật DB** — chỉ đọc.
- ⚠️ **Giá vốn VND/Tiền vốn VND có dữ liệu thật** (`gia`/`tien` từ SP) — khác SO4
  (PR #792 task 599) nơi SP không trả tiền vốn.
- ⚠️ Ảnh còn tab **Hạch toán**, checkbox "Giá vốn đích danh"/"Chiết khấu sau thuế",
  nút "Chọn đơn hàng" — chưa port (SO3 CRUD đã có `Sovchso3Edit` từ trước).
