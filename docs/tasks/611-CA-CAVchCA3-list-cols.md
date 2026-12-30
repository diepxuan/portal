# Task 611: CA3 — Sửa lưới danh sách báo có theo DLL/ảnh SimbaERP

## Nhóm: CA — báo có (số nhật ký chi tiền, menu 04.10.06)

## Mục tiêu
Ảnh SimbaERP `cavchca3-bao-co.webp` (tab **"Số chi tiết công nợ mặt hàng"** của
Báo nợ, và tab **"Báo có"**):
- Danh sách báo có (Báo có): cột `Ngày chứng từ, Số chứng từ, Diễn giải, Khách
  hàng, TK, Số phát sinh, Mã CT` — **không có "TK ghi nợ"/"TK ghi có"**.
- Form chi tiết (DLL `frmCaVchCA3` dòng 995-1010): 13 cột — `TK, Tên tài khoản,
  Ps có, Ps có VNĐ, Mã KH, Tên khách, Dư, Diễn giải, B.phận, Phí, H.đồng,
  Khế ước, SPCT` (`ma_ku` `Visible = false`).

Portal (task 030) có lưới 8 cột với 2 cột sai (`TK ghi nợ`, `TK ghi có`) và
không có form chi tiết CA3.

## Trạng thái

- **Status:** DONE (2026-12-28, phần danh sách) — view `cavchca3.blade.php`
- **API docs:** [api/030.md](../api/030.md) — API CA3 mới list + details CACT1 (2026-12-28)
  đổi 2 cột `TK ghi nợ`/`TK ghi có` thành `TK` (bỏ `tk_du`); verify browser thật.
  **Form chi tiết CA3 chưa có** (chỉ có `Cavchca3` danh sách) → task riêng.

## 🔑 Bằng chứng DLL + bảng

DLL `CAVchCA3.dll/AsiaErp.UserInterface/frmCaVchCA3.cs` dòng 995-1010
(`Columns.AddRange` 13 cột):
```
dgvcTk ("TK"), dgvcTen_tk ("Tên tài khoản"), dgvcPs_co_nt ("Ps có"),
dgvcPs_co ("Ps có VNĐ"), dgvcMa_kh ("Mã KH"), dgvcTen_kh ("Tên khách"),
dgvcDu13 ("Dư"), dgvcDien_giai ("Diễn giải"), dgvcMa_bp ("B. phận"),
dgvcMa_phi ("Phí"), dgvcMa_hd ("H. đồng"), dgvcMa_ku ("Khế ước", Visible=false),
dgvcMa_spct ("SPCT")
```

`asGLRptNKC03` trả: `has_sysmsg, bold, ngay_ct, ngay_lct, so_ct, stt_rec, ma_ct,
dien_giai, tk_no, tk_co, ps_no, Tien, Tien_nt, ma_nt, ...` — **KHÔNG có `tk_du`**
→ cột `TK ghi có` của Portal luôn rỗng.

Bảng thật: CA3 lưu ở **`CaPh1`** (325 dòng) + chi tiết ở **`CaCt1`**.
`CaCt1` CA3 mẫu `001wCA30000000721536`: `tk=131, ps_co=8.456.000, ps_co_nt=8.456.000,
dien_giai="ong ngo", ma_kh=2LUONDH`.
`asCAGetCT1` trả thêm `ten_kh="Lươn Đông Hà", ten_tk="Phải thu của khách hàng",
du13`.

## Dữ liệu thật (cty 001)

`CaPh1` CA3: 325 dòng. Kỳ 2026 (TK 112): 4 dòng — `BC00057 2026-03-31 CCEVERON
tk_no 11211 t_tien 129.863.627`, `BC00055 2026-07-16 2THUONGHUE 21.951.000`,
`BC00056 2026-07-17 2LUONDH 8.456.000` (khớp ảnh `BC00056 / 2LUONDH / 17/07/2026
/ 8.456.000`).

## Đã làm

1. View `ca/vch/cavchca3.blade.php` — lưới danh sách: `TK ghi nợ` + `TK ghi có`
   → **`TK`** (1 cột); bỏ cột `tk_du` (SP không trả); thứ tự: `Ngày chứng từ,
   Số chứng từ, Diễn giải, Khách hàng, TK, Số phát sinh, Mã CT`
2. Cập nhật task doc 030 + task doc 611 mới

## Bằng chứng verify browser thật (2026-12-28, cty 001)

```
/simba/ca/vch/cavchca3 → 200
  click "Thực hiện" → th (7): Ngày chứng từ | Số chứng từ | Diễn giải |
        Khách hàng | TK | Số phát sinh | Mã CT
  rows: 3 (1 tổng phát sinh + 2 chứng từ kỳ 12/2026)
```

## Ghi chú

- **Không ghi thật DB** — chỉ đọc.
- ⚠️ `asGLRptNKC03` **không có `tk_du`** → trước đây cột `TK ghi có` luôn rỗng;
  đã bỏ.
- ⚠️ **Form chi tiết CA3 chưa port** (chỉ có danh sách `Cavchca3`). Ảnh cho thấy
  form cần 13 cột chi tiết (`tk, ten_tk, ps_co_nt, ps_co, ma_kh, ten_kh, du13,
  dien_giai, ma_bp, ma_phi, ma_hd, ma_spct`) — cần task riêng dùng `Cavchca3Edit`
  tương tự CA1/CA2/CA4 (SP `asCAInsCT3`/`asCAUpdPH3` có sẵn trong
  `diepxuan/laravel-simba/src/StoredProcedures/`).
- ⚠️ Ảnh còn tab **"Số chi tiết công nợ mặt hàng"** (bảng tra ngày ghi sổ) và
  tổng **Tổng tiền** — chưa port.
