# Task 610: CA4 — Bổ sung cột lưới chi tiết + header theo ảnh SimbaERP

## Nhóm: CA — báo nợ (số nhật ký chi tiền, menu 04.10.07)

## Mục tiêu
Ảnh SimbaERP `cavchca4-bao-no.webp`:
- Header: **Mã khách hàng** (CCVINA Vina), Địa chỉ, Người giao dịch, Diễn giải
  (tra 16/11), **Tài khoản có 11211** (Tiền VND gửi ngân hàng - Vietinbank Phan
  Thị Xu), Ngày ct (16/11/2026), Số ct (BN00017), Ngày lập, Tỷ giá VND.
- Lưới chi tiết theo DLL `frmCaVchCA4` (dòng 1271-1286): `TK, Tên tài khoản,
  Ps nợ, Ps nợ VNĐ, Mã KH, Tên khách, Dư, Diễn giải, B.phận, Phí, H.đồng,
  Khế ước, SPCT` (`ma_ku` `Visible = false`).
Portal (task 029/030, DONE) chỉ có 4 cột (`TK Nợ / Diễn giải / Số dư / Số tiền`)
và header không hiện tên khách hàng.

## Trạng thái

- **Status:** DONE (2026-12-28) — `Cavchca4Edit` render thêm `$pKh`/`$pTkCo`;
- **API docs:** [api/030.md](../api/030.md) — sub-resource details CACT2 + 9 cột (2026-12-28)
  view `cavchca4-edit.blade.php` lưới chi tiết **4 → 9 cột** + header "Tài khoản
  có" + "Tên khách hàng"; verify browser thật

## 🔑 Bằng chứng DLL + bảng

DLL `CAVchCA4.dll/AsiaErp.UserInterface/frmCaVchCA4.cs` dòng 1271-1286
(`Columns.AddRange` 13 cột):
```
dgvcTk ("TK"), dgvcTen_tk ("Tên tài khoản"), dgvcPs_no_nt ("Ps nợ"),
dgvcPs_no ("Ps nợ VNĐ"), dgvcMa_kh ("Mã KH"), dgvcTen_kh ("Tên khách"),
dgvcDu13 ("Dư"), dgvcDien_giai ("Diễn giải"), dgvcMa_bp ("B. phận"),
dgvcMa_phi ("Phí"), dgvcMa_hd ("H. đồng"), dgvcMa_ku ("Khế ước", Visible=false),
dgvcMa_spct ("SPCT")
```
HeaderText `ps_no` = **"Ps nợ VNĐ"** (CA4 dùng cột nợ, không phải có như CA1).

Bảng thật: CA4 lưu ở **`CaPh2`/`CaCt2`** với `ma_ct='CA4'` (KHÔNG có `CAPH4`).
`CaPh1`: CA1 = 78.807 dòng, CA3 = 325. `CaPh2`: CA2 = 2.324, **CA4 = 2.180**.

## Dữ liệu thật (cty 001)

`CaPh2` CA4 mới nhất: `001wCA40000000774929 / BN00023 / 2026-12-23 / CCKS /
tk_co 11211 / t_tien 20.000.000`.
`CaCt2` 1 dòng: `tk=331, ps_no=20.000.000, ps_co=0, ps_no_nt=20.000.000,
dien_giai="tra 23/12", ma_kh=CCKS`.

## Đã làm

1. `Ca\Vch\Cavchca4Edit::render()` — truyền thêm `$pKh` + `$pTkCo`
2. View `ca/vch/cavchca4-edit.blade.php`:
   - Header: "TK có" → **"Tài khoản có"** (nhãn DLL; mặc định 11211) + thêm dòng
     **"Tên khách hàng"** (`{{ $pKh->ten_kh }} ({{ $pKh->ma_kh }})`)
   - Lưới chi tiết **4 → 9 cột**: `TK, Diễn giải, Số dư, Số tiền, Mã KH,
     B. phận, Phí, H. đồng, SPCT` (+ nút xóa); tfoot `colspan`
3. Cập nhật task doc 029 + task doc 610 mới

## Bằng chứng verify browser thật (2026-12-28, cty 001)

```
/simba/ca/vch/cavchca4/001wCA40000000774929/edit → 200
  labels: Mã KH | Diễn giải | Địa chỉ | Người GD | Tài khoản có | Tên khách hàng |
          Số CT | Ngày CT | Ngày lập
  th (9): TK | Diễn giải | Số dư | Số tiền | Mã KH | B. phận | Phí | H. đồng | SPCT
  row0: 1331 | 29.177.000 | | CCKS | | | | |
```

## Ghi chú

- **Không ghi thật DB** — chỉ mở form (không bấm Lưu/Xóa).
- ⚠️ CA4 lưu ở **`CaPh2`/`CaCt2`** (không phải bảng riêng) — khác CA1 (`CaPh1`).
- ⚠️ Cột `Khế ước` (`ma_ku`) DLL đặt `Visible = false` → không hiển thị.
- ⚠️ Ảnh còn cột `Tên tài khoản`/`Ps nợ`/`Ps nợ VNĐ`/`Tên khách`/`Dư`
  (`asCAGetCT2` có `ten_tk, ten_kh, du13`) — chưa port.
- ⚠️ Ảnh còn tab **Thuế**, nút **VAT NK**, tổng **Tổng tiền / Thuế GTGT /
  Thanh toán** — chưa port.
- ⚠️ Ảnh có tab **"Số chi tiết công nợ mặt hàng cùng cấp"** (bảng tra ngày ghi sổ)
  — chưa port (form chi tiết chỉ có Chi tiết + Thuế).
