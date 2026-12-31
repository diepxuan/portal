# Task 607: PO7 — Bổ sung lưới chi tiết theo ảnh SimbaERP (bộ cột CNY + NK/TTĐB)

## Nhóm: PO — hoá đơn mua hàng nhập khẩu (menu 10.10.17)

## Mục tiêu
Ảnh SimbaERP `po7-hoa-don-mua-hang-nhap-khau.webp` (tỷ giá **CNY 3.645**) có lưới
chi tiết **21 cột**: Mã hàng, Tên hàng, Đvt, Kho, **Tồn**, Số lượng,
**Đơn giá CNY**, **Thành tiền CNY**, **Chi phí CNY**, **%NK**, **Thuế NK CNY**,
**%TTĐB**, **Thuế TTĐB CNY**, **%VAT**, **VAT CNY**, **Đơn giá VND**, **Tiền VND**,
**CP VND**, **Thuế NK VND**, **Thuế TTĐB VND**, **VAT VND**.
Portal (task 484, alias PO3) hiển thị 10 cột NT → bổ sung đủ bộ cột ảnh cho PO7.

## Trạng thái

- **Status:** DONE (2026-12-28) — `Povchpo3` render thêm `$maCt`; view shared
- **API docs:** [api/484.md](../api/484.md) — PO7 detail đủ bộ cột CNY + NK/TTĐB (pass-through POCT3) (2026-12-28)
  `povchpo3.blade.php` dùng `@if (($maCt ?? 'PO3') === 'PO7')` để render 23 cột
  (22 ảnh + #) cho PO7 và giữ nguyên 10 cột cho PO3; verify browser thật

## 🔑 Bằng chứng DLL + SP

DLL `POVchPO7.dll/.../frmPOVchPO7.cs` HeaderText cho tab Chi tiết:
`Mã hàng, Tên hàng, Đvt, Kho, Tồn, Số lượng, Đơn giá, Thành tiền, Chi phí, %NK,
Thuế NK, %TTĐB, Thuế TTĐB, %VAT, VAT, Đơn giá VND, Tiền VND, CP VND, Thuế NK VND,
Thuế TTĐB VND` + tab **Chi phí nhập khẩu** và tab **Thuế gtgt**.

`asPOFilt3` CT set (PO7) trả đủ: `ton_kho, gia_nt0, tien_nt0, cp_nt, cp, ts_nk,
thue_nk_nt, thue_nk, ts_ttdb, thue_ttdb_nt, thue_ttdb, ts_gtgt, thue_gtgt_nt,
thue_gtgt, gia0, tien0` + `tk_thue_nk=3333, tk_thue_ttdb=3332`.

## Dữ liệu thật (cty 001)

`POPH3` có 2 hoá đơn PO7: `2021-11-03` (1) và `2022-06-30` (1) → **không có chứng
từ PO7 trong kỳ 12/2026** (kỳ mặc định của timer) — verify phải chọn
**năm làm việc 2022** + **Cả năm**.
Hoá đơn thật: `001wPO70000014183768 / so_ct=HDMH00105 / ngay_ct=30/06/2022 /
ma_kh=CCALIEU / t_tt=1.357.959.330`.
Dòng chi tiết thật: `CTQL212 / Chiếu trúc quế lâm loại 2 12 / Chiếc / KCC /
ton_kho=1 / so_luong=128 / gia_nt0=90 / tien_nt0=11.520 / gia0=328.050 /
tien0=41.990.400`.

## Đã làm

1. `Po\Vch\Povchpo3` — `normalizePoDetail` thêm 14 field (`ton_kho, ma_nt,
   gia0, tien0, cp, cp_nt, ts_nk, thue_nk_nt, thue_nk, ts_ttdb, thue_ttdb_nt,
   thue_ttdb, ts_gtgt, thue_gtgt`) và render truyền `$maCt = static::MA_CT`
2. View `po/vch/povchpo3.blade.php` — lưới chi tiết dùng `@if ($maCt === 'PO7')`:
   - **PO7**: 23 cột (22 ảnh + #), đúng thứ tự ảnh
   - **PO3**: giữ nguyên 10 cột NT như trước (không ảnh hưởng)
3. `Povchpo7` (alias `MA_CT='PO7'`) tự hưởng qua `static::MA_CT`
4. Cập nhật task doc 484 + task doc 607 mới

## Bằng chứng verify browser thật (2026-12-28, cty 001)

```
/simba/po/vch/povchpo7 → 200
  chọn năm làm việc 2022 + "Cả năm" → bấm "Thực hiện" → 1 hoá đơn
  invRow: 1 | HDMH00105 | 30/06/2022 | | 02/07/2022 | CCALIEU |
          nhập kho 30/06/2022 | 1.357.959.330
  chọn hoá đơn → detailHeaders (23): # | Mã VT | Tên VT | DVT | Kho | Tồn |
        Số lượng | Đơn giá CNY | Thành tiền CNY | Chi phí CNY | %NK |
        Thuế NK CNY | %TTĐB | Thuế TTĐB CNY | %VAT | VAT CNY | Đơn giá VND |
        Tiền VND | CP VND | Thuế NK VND | Thuế TTĐB VND | VAT VND
  detailRow: 1 | CTQL212 | Chiếu trúc quế lâm loại 2 12 | Chiếc | KCC | 1 |
             128,00 | 90,00 | 11.520,00 | 0,00 | 0,00 | 0,00 | 0,00 | 0,00 |
             0,00 | 0,00 | 328.050,00 | 41.990.400,00 | 0,00 | 0,00 | 0,00 | 0,00
```

## Ghi chú

- **Không ghi thật DB** — chỉ đọc.
- ⚠️ **PO7 không có dữ liệu kỳ 12/2026** — verify phải chọn năm 2022 + Cả năm.
- ⚠️ `asPOFilt3` trả `tk_thue_nk=3333` / `tk_thue_ttdb=3332` (TK thuế NK/TTĐB) —
  hiển thị cột `%NK`/`Thuế NK CNY` từ `ts_nk`/`thue_nk_nt`.
- Ảnh còn tab **Chi phí nhập khẩu**, tab **Thuế gtgt**, tổng **Số lượng/Tiền hàng/
  Chi phí/Tiền vốn/Thuế NK/Thuế TTĐB/Thuế GTGT/Tổng cộng** — chưa port.
- ⚠️ `Povchpo3.php`/`povchpo3.blade.php` dùng chung PO3 + PO7 → PR này và PR #796
  (task 603, cột PO3) cùng sửa view ở vùng khác nhau (PO3 giữ nguyên, PO7 thêm if).
