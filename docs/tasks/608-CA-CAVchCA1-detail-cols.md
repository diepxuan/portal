# Task 608: CA1 — Bổ sung cột lưới chi tiết + header theo ảnh SimbaERP

## Nhóm: CA — phiếu thu tiền (menu 04.10.01)

## Mục tiêu
Ảnh SimbaERP `cavchca1-phieu-thu.webp`:
- Header: **Mã khách hàng** (4HAITHOI Hải Thới), Địa chỉ (chợ Đại Trạch), Người
  giao dịch (Thới), Diễn giải, **Tài khoản nợ 1111** (Tiền Việt Nam), Ngày ct,
  Số ct (PT0554), Ngày lập, Tỷ giá VND.
- Lưới chi tiết **9 cột** theo DLL `frmCaVchCA1`: `Tk có, Tên tài khoản có,
  Ps có, Ps có VNĐ, Mã KH, Tên khách, Dư, Diễn giải, B.phận, Phí, H.đồng, SPCT`
  (`Tỷ giá gs` và `Khế ước` `Visible = false`).
Portal (task 027, DONE 2026-12-21) chỉ có 4 cột (`TK Nợ / Diễn giải / Số dư /
Số tiền`) và header không hiện tên khách hàng.

## Trạng thái

- **Status:** DONE (2026-12-28) — `Cavchca1Edit` render thêm `$pKh`/`$pTkCo`;
- **API docs:** [api/027.md](../api/027.md) — sub-resource details CACT1 + 10 cột (2026-12-28)
  view `cavchca1-edit.blade.php` lưới chi tiết **4 → 10 cột** (9 DLL + nút xóa);
  verify browser thật

## 🔑 Bằng chứng DLL + SP + bảng

DLL `CAVchCA1.dll/AsiaErp.UserInterface/frmCaVchCA1.cs` dòng 1029-1043
(`Columns.AddRange`):
```
dgvcTk ("Tk có"), dgvcTen_tk ("Tên tài khoản có"), dgvcPs_co_nt ("Ps có"),
dgvcPs_co ("Ps có VNĐ"), dgvcTy_gia_gs ("Tỷ giá gs", Visible=false),
dgvcMa_kh ("Mã KH"), dgvcTen_kh ("Tên khách"), dgvcDu13 ("Dư"),
dgvcDien_giai ("Diễn giải"), dgvcMa_bp ("B. phận"), dgvcMa_phi ("Phí"),
dgvcMa_hd ("H. đồng"), dgvcMa_ku ("Khế ước", Visible=false), dgvcMa_spct ("SPCT")
```

`asCAInsCT1` (sys.parameters, **không có `asCAUpdCT1`** — sửa dùng
`AsProcessCT mode=2` + `asCADelCT1` + `asCAInsCT1`):
`@pMa_cty,@pStt_rec,@pStt_rec0,@pTk,@pPs_no,@pPs_co,@pPs_no_nt,@pPs_co_nt,
@pDien_giai,@pMa_kh,@pMa_hd,@pMa_bp,@pMa_phi,@pMa_ku,@pMa_spct,@pMa_lo,@pRet`
→ **16 field chi tiết đã đủ trong `pCts`** (chỉ thiếu cột hiển thị).

`CACT1` columns: `ma_cty, stt_rec, stt_rec0, tk, ps_no, ps_co, ps_no_nt,
ps_co_nt, ty_gia_gs, dien_giai, ma_kh, ma_hd, ma_bp, ma_phi, ma_ku, ma_lo,
ma_spct` → **`ma_bp` đã có dữ liệu** (`XE03166`).

`asCAGetCT1` trả `ten_kh, ten_bp, ten_hd, ten_phi, ten_spct, du13, tk_cn`
(đối chiếu khi cần hiển thị tên).

## Dữ liệu thật (cty 001)

`CAPH1` CA1 mới nhất: `001wCA10000000774916 / PT0554 / 2026-12-15 / 4HAITHOI /
tk_no 1111 / t_tien 1.300.000`.
`CACT1` 1 dòng: `tk=131, ps_co=1.300.000, ps_co_nt=1.300.000,
dien_giai="mua hàng xe 03166", ma_kh=4HAITHOI, ma_bp=XE03166`.
`ArDmKh`: `4HAITHOI / "Hải Thới" / "chợ Đại Trạch"`.

## Đã làm

1. `Ca\Vch\Cavchca1Edit::render()` — truyền thêm `$pKh` (ArDmKh đã load) +
   `$pTkCo`
2. View `ca/vch/cavchca1-edit.blade.php`:
   - Header: đổi "TK nợ" → **"Tài khoản có"** (nhãn DLL; mặc định 1111) +
     thêm dòng **"Tên khách hàng"** (`{{ $pKh->ten_kh }} ({{ $pKh->ma_kh }})`)
   - Lưới chi tiết **4 → 10 cột** theo thứ tự DLL: `Tk có, Diễn giải, Số dư,
     Ps có, Ps có VNĐ, Mã KH, B. phận, Phí, H. đồng, SPCT` (+ nút xóa);
     tfoot `colspan` cập nhật
3. Cập nhật task doc 027 + task doc 608 mới

## Bằng chứng verify browser thật (2026-12-28, cty 001)

```
/simba/ca/vch/cavchca1/001wCA10000000774916/edit → 200
  labels: Mã KH | Diễn giải | Địa chỉ | Người GD | Tài khoản có | Tên khách hàng |
          Số CT | Ngày CT | Ngày lập
  Tên khách hàng: "Hải Thới (4HAITHOI)"
  th (10): Tk có | Diễn giải | Số dư | Ps có | Ps có VNĐ | Mã KH | B. phận |
          Phí | H. đồng | SPCT
  row0: 131 | (tk) | 12.704.995 | | 1.300.000 | 1.300.000 | 4HAITHOI | XE03166 | | |
```

## Ghi chú

- **Không ghi thật DB** — chỉ mở form (không bấm Lưu/Xóa).
- ⚠️ Ảnh dùng **Ps có** (CA1 là phiếu thu → phát sinh **có**); component dùng
  `pCts[].ps_no` cho ô nhập (giữ nguyên logic đã DONE task 027) nhưng hiển thị
  `ps_co` + `ps_co VNĐ` ở 2 cột mới.
- ⚠️ Cột `Tỷ giá gs` và `Khế ước` DLL đặt `Visible = false` → **không hiển thị**.
- ⚠️ Ảnh còn nút **Copy** và tổng **Tổng tiền / Thuế GTGT / Thanh toán** — chưa port.
- ⚠️ CA2 (`cavchca2-phieu-chi.webp`, 11 cột: thêm `PS có NT, Tồn, ...`) và
  CA4 (báo nợ) cần task riêng tương tự.
