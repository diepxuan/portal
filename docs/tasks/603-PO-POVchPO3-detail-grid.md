# Task 603: PO3 — Bổ sung lưới chi tiết đầy đủ theo ảnh SimbaERP

## Nhóm: PO — hoá đơn mua hàng trong nước (menu 10.10.14)

## Mục tiêu
Ảnh SimbaERP `po3-hoa-don-mua-hang-trong-nuoc.webp` có lưới chi tiết **11 cột**:
Mã hàng, Tên hàng, Đvt, Kho, **Tồn**, Số lượng, **Đơn giá VND**, **Thành tiền VND**,
**Chi phí VND**, **%VAT**, **VAT VND**.
Portal (trước) hiển thị 10 cột dạng NT (`Mã VT / Tên VT / DVT / Kho / Số lượng /
Giá NT / Thành tiền NT / Thuế NT / Tổng NT`) → port lại đúng 11 cột ảnh.

## Trạng thái

- **Status:** DONE (2026-12-28) — `Povchpo3::normalizePoDetail` map thêm 5 field;
- **API docs:** [api/069.md](../api/069.md) — API PO3 mới (list/show/details) + detail 12 cột (2026-12-28)
  view lưới chi tiết 12 cột (11 ảnh + #); verify browser thật

## 🔑 Bằng chứng DLL + SP

DLL `POVchPO3.dll/.../frmPOVchPO3.cs` DataPropertyName/HeaderText cho tab Chi tiết:
`ma_vt ("Mã hàng"), ten_vt ("Tên hàng"), dvt ("Đvt"), ma_kho ("Kho"),
ton ("Tồn"), so_luong ("Số lượng"), gia0 ("Đơn giá VNĐ"), tien0 ("Tiền VNĐ"),
cp ("Chi phí"), ts_gtgt ("%VAT"), thue_gtgt ("VAT VND")` (nhóm VND), và nhóm NT
(`gia_nt0, tien_nt0, cp_nt, thue_gtgt_nt, tt_nt`).

`asPOFilt3` CT set trả đủ: `ton_kho` (từ `Indmvt`), `gia0, tien0, cp, ts_gtgt,
thue_gtgt, tt` + `gia_nt0, tien_nt0, ...`.

## Dữ liệu thật (cty 001)

`POPH3` (PO3) 10 hoá đơn trong kỳ 2026; `POCT3` 48 dòng (toàn bộ).
Dòng thật: `ma_vt=RNW5F12, ten_vt="Ruột nệm warmdream 5F 12", dvt=Cái, ma_kho=KCC,
ton_kho=1, so_luong=20, gia0=200.000, tien0=4.000.000, cp=0, ts_gtgt=0,
thue_gtgt=0`.

## Đã làm

1. `Po\Vch\Povchpo3::normalizePoDetail()` — thêm `ton_kho, gia0, tien0, cp,
   ts_gtgt, thue_gtgt`
2. View `po/vch/povchpo3.blade.php` — lưới chi tiết **10 → 12 cột** (11 cột ảnh + #)
3. Cập nhật task doc PO3 + task doc 603 mới

## Bằng chứng verify browser thật (2026-12-28, cty 001)

```
/simba/po/vch/povchpo3 → 200
  click "Thực hiện" → danh sách 10 hoá đơn
  invHeaders: # | Số CT | Ngày CT | Số HĐ | Ngày HĐ | Mã NCC | Diễn giải | Tổng tiền
  chọn hoá đơn đầu → detailHeaders (12): # | Mã hàng | Tên hàng | Đvt | Kho | Tồn |
        Số lượng | Đơn giá VND | Thành tiền VND | Chi phí VND | %VAT | VAT VND
  detailRow: 1 | RNW5F12 | Ruột nệm warmdream 5F 12 | Cái | KCC | 1 |
             20,00 | 200.000,00 | 4.000.000,00 | 0,00 | 0,00 | 0,00
```

## Ghi chú

- **Không ghi thật DB** — chỉ đọc.
- ⚠️ Tab **Chi phí mua hàng / Hạch toán / Thuế gtgt** + checkbox "Chiết khấu sau
  thuế" + nút "Chọn đơn hàng" chưa port.
- ⚠️ `asPOFilt3` trả `ton_kho` thật (đã hiển thị cột Tồn) — KHÔNG cần join thêm.
- ⚠️ Số liệu hiển thị dùng định dạng `,` nghìn (theo view PO3 hiện có) chứ không
  phải `.` nghìn như ảnh — khác biệt định dạng, chưa sửa.
