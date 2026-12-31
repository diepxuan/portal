# Task 466: IN — Phiếu xuất điều chuyển (INVchIN3)

## Nhóm: IN

## Mục tiêu
Port màn hình **Phiếu xuất điều chuyển** (menu `14.10.08`, DLL `INVchIN3`) từ
SimbaERP .NET sang Portal.

## Trạng thái

- **Status:** DONE (2026-12-21) — component `In\Vch\Invchin3` (route `in.vch.invchin3`)
- **API docs:** [api/466.md](../api/466.md) — READ-ONLY + Mới/Sửa/Xoá + tìm kiếm nâng cao 17 tiêu chí (2026-12-28)
- **Nguồn phát hiện:** rà `sysMenu` active=1 có route metadata nhưng chưa có component
- **DLL:** `INVchIN3.dll`
- **SP:** `asINFilt3` (danh sách) + `asINGetCt3` (chi tiết)

## Menu (1 menu active)

| Menu | Route | Tên |
|---|---|---|
| `14.10.08` | `in.vch.invchin3` | Phiếu xuất điều chuyển |

## Việc đã làm

1. `In\Vch\Invchin3` — Livewire master-detail (thư mục `In\Vch` **tạo mới**)
2. View `in/vch/invchin3.blade.php` — header 8 cột + chi tiết 7 cột
3. **Giới hạn 300 dòng** cho cả header lẫn chi tiết (22.898 dòng gây tải chậm)

## Bằng chứng verify browser thật (2026-12-21)

- HTTP **200**, component `catalog::in.vch.invchin3`
- **22.898 kết quả** header (hiển thị **300**)
- dòng đầu: `PXCK00438 | 2016-09-30 | XE03166 | Xe 03166 | kiem`
- chi tiết: **29 dòng** (`CNHEM | Chăn hè màu | Cái | 2.0000 | 300,000.00 | 600,000.00`)

### SP

| SP | Tham số | Kết quả | Thời gian |
|---|---|---|---|
| `asINFilt3` | `pKeyPh`, `pKeyCt` (SQL WHERE) | **22.898 dòng** / 29 cột | **22,6s** |
| `asINGetCt3` | `pMa_cty`, `pStt_rec` (2 tham số, **không có pStruct**) | 43 dòng | 0,02s |

### Bảng dữ liệu

`InPh3` = 22.904 dòng (cty 001), `InCt3` = 714.435 dòng (cty 001).

Cột header: chon, ma_cty, stt_rec, ma_ct, ma_gd, ngay_ct, so_ct, so_pn, PX_GDD,
ma_kh, ten_kh, dia_chi, ma_so_thue, gh_no, nguoi_gd, dien_giai, ma_nx,
t_so_luong, ma_nt, ty_gia, t_tien_nt, t_tien, post2gl, post2in, ...

Cột chi tiết: ma_khon, ten_khon, ma_khox, ten_khox, ma_vitrin, ma_vitrix, ma_nx,
tk_no, tk_vt, ma_vt, ten_vt, dvt, gia_ton, so_luong, gia, tien, ...

## Ghi chú

- `asINGetCt3` chỉ nhận **2 tham số** (`pMa_cty`, `pStt_rec`) — khác PO/SO
  (3 tham số có `pStruct`).
- **Hiệu năng:** `asINFilt3` mất ~22,6s cho 22.898 dòng → đã cắt hiển thị 300
  dòng, nhưng SP gốc vẫn chậm. Cần tối ưu SP nếu dùng thường xuyên.


---

## Cập nhật (2026-12-28 — task 605): lưới chi tiết 11 cột theo ảnh

Ảnh `in3-phieu-xuat-dieu-chuyen-kho.webp` có 10 cột chi tiết: `Mã hàng, Tên hàng,
Đvt, Kho xuất, Kho nhập, Số lượng, Giá VND, Thành tiền VND, Tk nợ, Tk có`.
Portal trước 7 cột (`Mã VT / Tên vật tư / ĐVT / Số lượng / Đơn giá / Thành tiền`).
`asINGetCt3` trả đủ `ma_khox, ten_khox, ma_khon, ten_khon, tk_no, tk_vt`.
Đã map thêm 6 field; view lưới chi tiết 7 → 11 cột (colspan empty 7 → 11).
Verify browser: detailRow `CNHEM / Chăn hè màu / Cái / KXE03166 / K2 / 2.0000 /
300,000.00 / 600,000.00 / 1561 / 1561`.
⚠️ SP trả `tk_no` + `tk_vt` (ảnh ghi "Tk có" → hiển thị `tk_vt`).
⚠️ Cột "Tồn" của ảnh không có (`tonx/tonn/ton_all` = CAST(0)).

## Cập nhật (2026-12-28 — task 598): hộp **Tìm kiếm** nâng cao (17 tiêu chí)

Ảnh `in3-tim-kiem.webp` có dialog `frmInVchIN3Find : frmVoucherFind`.
Thêm vào `In\Vch\Invchin3`: 19 property + `toggleFilter/applyFilter/clearFilter/hasFilter`.
`$keyPh` (INPH3): `ngay_ct`, `so_ct`, **`t_tien_nt`** (Tag riêng theo DLL dòng 989),
`ma_gd` (Loại phiếu xuất — `cboMa_gd`), `nguoi_gd`, `dien_giai`, `ma_kh`.
`$keyCt` (INCT3): `ma_khox, ma_khon, ma_lo, ma_vt, tk_no, tk_vt, ma_hd, ma_bp,
ma_phi, ma_spct`.
⚠️ `txtTk_co` → label "TK có" → `tk_vt`; `txtTk_vt` → label "TK nợ" → `tk_no`.
Dữ liệu thật: INPH3 (IN3) = 22.940 dòng, INCT3 = 715.168 dòng; lọc `>= 2026-12-01`
→ 136 dòng.
Verify browser: panel 17 label + 4 button; `ngay_ct >= 2026-12-01` → Nhận →
total **22934 → 136**, panel đóng.

## Cập nhật (2026-12-28 — task 590): thêm CRUD (Mới/Sửa/Xoá)

`In\Vch\Invchin3Edit` + nút Mới/In/Sửa/Xoá (task 590).
SP: `asINInsPH3` (**25**), `asINUpdPH3` (**25**), `asINDelPH3` (4),
`asINInsCT3` (**26**), `asINDelCt3` (3), `asINGetPh3` (4), `asINGetCT3` (2).
⚠️ Tên class: **`AsINGetPh3`** + **`AsINGetCt3`** (chữ `h`/`t` thường — Linux
case-sensitive); xoá chi tiết **`AsINDelCt3`**.
🐛 **4 wrapper bug**: `AsINInsPH3` (thiếu `pRet` output), `AsINUpdPH3`,
`AsINDelPH3`, `AsINInsCT3`.
Dữ liệu thật: **INPH3 = 22.935 dòng**, **INCT3 = 715.065 dòng**; mới nhất
`so_ct=PXCK23576 / so_pn=PNK00001 / XE03166 / Xe 03166 / 2026-12-28 / t_so_luong=59`.
Verify 3 route: list 200 (300 rows, Mới/In/Sửa/Xoá, 22-38s), create 200 (12 label),
edit 200 (XE03166/PXCK23576, **15 detail rows**).
⚠️ List vẫn chậm vì `asINFilt3` trả 22.935 dòng không phân trang.
