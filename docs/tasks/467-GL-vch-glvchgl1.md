# Task 467: GL — Phiếu kế toán (GLVchGL1)

## Nhóm: GL

## Mục tiêu
Port màn hình **Phiếu kế toán** (menu `02.10.02`, DLL `GLVchGL1`) từ SimbaERP
.NET sang Portal.

## Trạng thái

- **Status:** DONE (2026-12-21) — component `Gl\Vch\Glvchgl1` (route `gl.vch.glvchgl1`)
- **API docs:** [api/467.md](../api/467.md) — READ-ONLY 3 endpoint master-detail (2026-12-12)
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

## Cập nhật (2026-12-28 — task 597): hộp **Tìm kiếm** nâng cao (11 tiêu chí)

Ảnh `glvchgl1-tim-kiem.webp` có dialog `frmGlVchGL1Find : frmVoucherFind`.
Thêm vào `Gl\Vch\Glvchgl1`: 11 property + `toggleFilter/applyFilter/clearFilter/hasFilter`.
`$keyPh`: `ngay_ct`, `so_ct`, `t_tt_nt`.
`$keyCt` (GLCT1 — đúng semantics `asGLFilt1`): `ma_kh, tk, ma_bp, ma_phi, ma_hd,
ma_spct, ma_lo` (like đầu chuỗi) + `dien_giai` (`%..%`).
Verify browser: panel 11 label + 4 button; `ngay_ct >= 2017-06-01` → Nhận →
total **29 → 5**, panel đóng.
