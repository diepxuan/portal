# Task 467: GL — Phiếu kế toán (GLVchGL1)

## Nhóm: GL

## Mục tiêu
Port màn hình **Phiếu kế toán** (menu `02.10.02`, DLL `GLVchGL1`) từ SimbaERP
.NET sang Portal.

## Trạng thái

- **Status:** DONE (2026-12-21) — component `Gl\Vch\Glvchgl1` (route `gl.vch.glvchgl1`)
- **API docs:** [api/467.md](../api/467.md) — READ-ONLY + CRUD + tìm kiếm nâng cao 11 tiêu chí (2026-12-28)
- **Nguồn phát hiện:** rà `sysMenu` active=1 có route metadata nhưng chưa có component
- **DLL:** `GLVchGL1.dll`
- **SP:** `asGLFilt1` (danh sách) + `asGLGetCt1` (chi tiết)

## Menu (1 menu active)

| Menu | Route | Tên |
|---|---|---|
| `02.10.02` | `gl.vch.glvchgl1` | Phiếu kế toán |

## Việc đã làm

1. `Gl\Vch\Glvchgl1` — Livewire master-detail (thư mục `Gl\Vch` **tạo mới**)
2. View `gl/vch/glvchgl1.blade.php` — header 8 cột + chi tiết 6 cột

## Bằng chứng verify browser thật (2026-12-21)

- HTTP **200**, component `catalog::gl.vch.glvchgl1`
- **29 kết quả** header (cty 001)
- dòng đầu: `000020 | 2016-10-08 | VND | 3,140,000.00 | 0.00`
- chi tiết: **2 dòng**
  - `331 | 1 | công ty hỗ trợ cước xe | 3,140,000.00 | 0.00`
  - `5114 | 0 | công ty hỗ trợ cước xe | 0.00 | 3,140,000.00`

### SP

| SP | Tham số | Kết quả |
|---|---|---|
| `asGLFilt1` | `pKeyPh`, `pKeyCt` (SQL WHERE) | **29 dòng** / 27 cột |
| `asGLGetCt1` | `pMa_cty`, `pStt_rec`, `pStruct` | 2 dòng / 30 cột |

### Bảng dữ liệu

`GlPh1` = 29 dòng (cty 001), `GlCt1` = 58 dòng.
(`GlCt` = 811.576 dòng tổng — nhiều loại chứng từ khác)

### Cột chi tiết

`ma_cty, stt_rec, stt_rec0, ma_nt, ty_gia, tk, ten_tk, tk_cn, ma_kh, ten_kh,
dien_giai, ps_co, ps_co_nt, ps_no, ps_no_nt, nh_dk, ma_ku, ten_ku, ma_lo, ...`

## Ghi chú

- Cột đúng là `tk` + `tk_cn` (không phải `tk_du` như nhiều module khác).
- `AsGLGetCt1` wrapper có `RequiredCompany::from()` (per PR #474).


---

## Cập nhật (2026-12-28 — task 604): lưới chi tiết 8 cột theo ảnh

Ảnh `glvchgl1-phieu-ke-toan.webp` có 7 cột chi tiết: `TK / Mã KH / Tên khách /
Ps nợ VND / Ps có VND / Diễn giải / ĐK`. Portal trước hiển thị 6 cột cũ
(`TK / TK công nợ / Diễn giải / PS nợ / PS có`).
`asGLGetCT1` trả đủ `ma_kh, ten_kh, nh_dk` → đã map + hiển thị lưới 8 cột
(colspan empty 6 → 8); bỏ cột `TK công nợ` (không có trong ảnh).
Verify browser: detailRow `331 / CCGHOME / Ghome / 3,140,000.00 / 0.00 /
công ty hỗ trợ cước xe / 1`.
Còn thiếu: tab Thuế vào/Thuế ra, checkbox Ngoại tệ chung.

## Cập nhật (2026-12-28 — task 597): hộp **Tìm kiếm** nâng cao (11 tiêu chí)

Ảnh `glvchgl1-tim-kiem.webp` có dialog `frmGlVchGL1Find : frmVoucherFind`.
Thêm vào `Gl\Vch\Glvchgl1`: 11 property + `toggleFilter/applyFilter/clearFilter/hasFilter`.
`$keyPh`: `ngay_ct`, `so_ct`, `t_tt_nt`.
`$keyCt` (GLCT1 — đúng semantics `asGLFilt1`): `ma_kh, tk, ma_bp, ma_phi, ma_hd,
ma_spct, ma_lo` (like đầu chuỗi) + `dien_giai` (`%..%`).
Verify browser: panel 11 label + 4 button; `ngay_ct >= 2017-06-01` → Nhận →
total **29 → 5**, panel đóng.

## Cập nhật (2026-12-28 — task 592): thêm CRUD (Mới/Sửa/Xoá) + fix 1 wrapper

`Gl\Vch\Glvchgl1Edit` + nút Mới/In/Sửa/Xoá (task 592).
DLL `frmGlVchGL1 : frmVoucher` — cmdAdd/cmdEdit/cmdDelete/cmdCopy/cmdPrint
visible; KHÔNG có cmdChgCode.
SP: `asGLInsPH1`(**22**), `asGLUpdPH1`(**22**, pLUser), `asGLDelPh1`(4),
`asGLInsCT1`(**20**), `asGLDelCT1`(3), `asGLGetPH1`(4), `asGLGetCT1`(3).
🐛 **1 wrapper bug**: `AsGLDelPh1` (thiếu `pRet` output).
Dữ liệu thật cty 001: **GLPH1 = 29 dòng**, **GLCT1 = 58 dòng**; mới nhất
`stt_rec=001wGL10000013799197 / so_ct=00007 / 2017-06-30 / t_tien=1.660.000 /
post2gl=1`.
Verify 3 route: list 200 (29 rows, Mới/In/Sửa/Xoá), create 200 (14 field),
edit 200 (00007/2017-06-30/VND/1/1660000, **2 detail rows**).
Còn thiếu: tab Thuế vào/Thuế ra, checkbox Ngoại tệ chung, nút Copy.
