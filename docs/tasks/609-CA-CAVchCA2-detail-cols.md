# Task 609: CA2 — Bổ sung cột lưới chi tiết + header theo ảnh SimbaERP

## Nhóm: CA — phiếu chi tiền (menu 04.10.02)

## Mục tiêu
Ảnh SimbaERP `cavchca2-phieu-chi.webp`:
- Header: **Mã khách hàng** (CCVINA Vina), Địa chỉ, Người giao dịch, Diễn giải
  (mua 1/12), **Tài khoản có 1111** (Tiền Việt Nam), Ngày ct (01/12/2026),
  Số ct (PC00020), Ngày lập, Tỷ giá VND.
- Lưới chi tiết theo DLL `frmCaVchCA2` (dòng 1312-1328): `TK, Tên tài khoản,
  Ps nợ, Ps nợ VNĐ, Mã KH, Tên khách, Dư, Diễn giải, Hạn HƯ, B.phận, Phí,
  H.đồng, Khế ước, SPCT` (`sn_hn`, `ma_ku` `Visible = false`).
Portal (task 028, DONE 2026-12-21) chỉ có 4 cột (`TK Nợ / Diễn giải / Số dư /
Số tiền`) và header không hiện tên khách hàng.

## Trạng thái

- **Status:** DONE (2026-12-28) — `Cavchca2Edit` render thêm `$pKh`/`$pTkCo`;
- **API docs:** [api/028.md](../api/028.md) — sub-resource details CACT1 + 10 cột (2026-12-28)
  view `cavchca2-edit.blade.php` lưới chi tiết **4 → 9 cột** + header "Tài khoản
  có" + "Tên khách hàng"; verify browser thật

## 🔑 Bằng chứng DLL + SP + bảng

DLL `CAVchCA2.dll/AsiaErp.UserInterface/frmCaVchCA2.cs` dòng 1312-1328
(`Columns.AddRange` 14 cột):
```
dgvcTk ("TK"), dgvcTen_tk ("Tên tài khoản"), dgvcPs_no_nt ("Ps nợ"),
dgvcPs_no ("Ps nợ VNĐ"), dgvcMa_kh ("Mã KH"), dgvcTen_kh ("Tên khách"),
dgvcDu13 ("Dư"), dgvcDien_giai ("Diễn giải"), dgvcSn_hu ("Hạn HƯ", Visible=false),
dgvcMa_bp ("B. phận"), dgvcMa_phi ("Phí"), dgvcMa_hd ("H. đồng"),
dgvcMa_ku ("Khế ước", Visible=false), dgvcMa_spct ("SPCT")
```
(`asCAInsCT2`/`asCAUpdCT2` không đổi — `pCts` đã có đủ field.)

`CACT2` cột: `ma_cty, stt_rec, stt_rec0, tk, ps_no, ps_co, ps_no_nt, ps_co_nt,
ty_gia_gs, dien_giai, ma_kh, ma_hd, ma_bp, ma_phi, ma_ku, ma_lo, ma_spct`.

## Dữ liệu thật (cty 001)

`CAPH2` CA2 mới nhất: `001wCA20000000773950 / PC00020 / 2026-12-01 / CCVINA /
tk_co 1111 / t_tien 66.300.000`.
`CACT2` 1 dòng: `tk=331, ps_no=66.300.000, ps_co=0, ps_no_nt=66.300.000,
ma_kh=CCVINA`.

## Đã làm

1. `Ca\Vch\Cavchca2Edit::render()` — truyền thêm `$pKh` + `$pTkCo`
2. View `ca/vch/cavchca2-edit.blade.php`:
   - Header: "TK có" → **"Tài khoản có"** (nhãn DLL) + thêm dòng **"Tên khách
     hàng"** (`{{ $pKh->ten_kh }} ({{ $pKh->ma_kh }})`)
   - Lưới chi tiết **4 → 9 cột**: `TK, Diễn giải, Số dư, Số tiền, Mã KH,
     B. phận, Phí, H. đồng, SPCT` (+ nút xóa); tfoot `colspan`
3. Cập nhật task doc 028 + task doc 609 mới

## Bằng chứng verify browser thật (2026-12-28, cty 001)

```
/simba/ca/vch/cavchca2/001wCA20000000773950/edit → 200
  labels: Mã KH | Diễn giải | Địa chỉ | Người GD | Tài khoản có | Tên khách hàng |
          Số CT | Ngày CT | Ngày lập
  th (9): TK | Diễn giải | Số dư | Số tiền | Mã KH | B. phận | Phí | H. đồng | SPCT
  row0: 1331 | 0 | 0 | CCVINA | | | | |
```

## Ghi chú

- **Không ghi thật DB** — chỉ mở form (không bấm Lưu/Xóa).
- ⚠️ Cột `Hạn HƯ` (`sn_hn`) và `Khế ước` (`ma_ku`) DLL đặt `Visible = false` →
  không hiển thị.
- ⚠️ Ảnh còn cột `Tên tài khoản`, `Ps nợ`, `Ps nợ VNĐ`, `Tên khách`, `Dư`
  (`asCAGetCT2` có `ten_tk, ten_kh, du13`) — chưa port.
- ⚠️ Ảnh còn tab **Thuế**, nút **VAT NK**, **Copy**, tổng **Tổng tiền / Thuế GTGT /
  Thanh toán** — chưa port.
- CA4 (báo nợ) cần task tương tự.
