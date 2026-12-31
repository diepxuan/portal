# Task 592: GL1 — Thêm màn hình **Mới / Sửa / Xoá** cho Phiếu kế toán + fix 1 wrapper

## Nhóm: GL — phiếu kế toán (menu 02.10.02)

## Mục tiêu
Task 467 mới xem được danh sách + chi tiết. Ảnh SimbaERP
`glvchgl1-phieu-ke-toan.webp` có **Mới · In · Sửa · Xoá · Copy** + form nhập →
port create/edit/delete.

## Trạng thái

- **Status:** DONE (2026-12-28) — `Gl\Vch\Glvchgl1Edit` (create/edit/delete) +
- **API docs:** [api/467.md](../api/467.md) — Mới/Sửa/Xoá (asGLInsPH1/asGLUpdPH1/asGLDelPh1 + asGLInsCt1) (2026-12-28)
  nút Mới/In/Sửa/Xoá; verify browser thật **3 route** 200

## 🔑 Ảnh SimbaERP (`glvchgl1-phieu-ke-toan.webp`)

Header: Ngày chứng từ (30/06/2017), Số chứng từ (00012), Ngày lập, checkbox
**Ngoại tệ chung** + mã NT (VND) + tỷ giá (1.00).
Tab: **Chi tiết · Thuế vào · Thuế ra**.
Lưới chi tiết: TK, Mã KH, Tên khách, **Ps nợ VND**, **Ps có VND**, Diễn giải,
**ĐK**.
Tổng: Phát sinh N/C (100.000 / 100.000), VAT vào/ra (0 / 0), Tổng (100.000).
Nút: **Mới · In · Sửa · Xoá · Copy**; F4 Thêm dòng, F8 Xoá dòng.

## 🔑 Bằng chứng DLL

`GLVchGL1.dll/AsiaErp.UserInterface/frmGlVchGL1.cs`:
`public class frmGlVchGL1 : frmVoucher` — `cmdAdd`, `cmdPrint`, `cmdCopy`,
`cmdDelete`, `cmdEdit` **visible**; **KHÔNG có `cmdChgCode`** (không Đổi mã).
`dgvcTen_tk.Visible = false`, `dgvcMa_nt.Visible = false` (ẩn cột).

## 🔑 SP (`sysDAOInfo` table `GLPH1` + `GLCT1`)

| SP | Param | Vai trò |
|---|---:|---|
| `asGLGetPH1` | 4 (`pMa_cty, pStt_rec, pMa_ct, pStruct`) | đọc header |
| `asGLGetCT1` | 3 (`pMa_cty, pStt_rec, pStruct`) | đọc chi tiết |
| `asGLFilt1` | 2 (`pKeyPh, pKeyCt`) | danh sách |
| `asGLInsPH1` | **22** (`pMa_cty, pMa_ct, pStt_rec, pSo_ct, pNgay_ct, pNgay_lct, pNt_ph, pKht_thue_vao, pKht_thue_ra, pMa_nt, pTy_gia, pT_tien, pT_tien_nt, pT_thue_vao, pT_thue_ra, pT_thue_vao_nt, pT_thue_ra_nt, pT_tt, pT_tt_nt, pTrang_thai, pUser, pRet`) | thêm header |
| `asGLUpdPH1` | **22** (`pLUser` thay `pUser`) | sửa header |
| `asGLDelPh1` | 4 (`pMa_cty, pStt_rec, pLUser, pRet`) | xoá header |
| `asGLInsCT1` | **20** (`pMa_cty, pStt_rec, pStt_rec0, pTk, pMa_nt, pTy_gia, pMa_kh, pDien_giai, pPs_co, pPs_co_nt, pPs_no, pPs_no_nt, pNh_dk, pMa_ku, pMa_lo, pMa_bp, pMa_hd, pMa_phi, pMa_spct, pRet`) | thêm chi tiết |
| `asGLDelCT1` | 3 (`pMa_cty, pStt_rec, pRet`) | xoá chi tiết |
| `asGetSttRec` / `asGetSoCt` | 3 | sinh stt_rec / số CT |

Bảng `GLPH1` 26 cột: `ma_cty, ma_ct, stt_rec, so_ct, ngay_ct, ngay_lct, nt_ph,
kht_thue_vao, kht_thue_ra, ma_nt, ty_gia, t_tien, t_tien_nt, t_thue_vao,
t_thue_vao_nt, t_thue_ra, t_thue_ra_nt, t_tt, t_tt_nt, trang_thai, post2gl,
luser, ldate, cuser, cdate`.
`GLCT1` 20 cột: `ma_cty, stt_rec, stt_rec0, tk, ma_kh, dien_giai, ma_nt, ty_gia,
ps_co, ps_co_nt, ps_no, ps_no_nt, nh_dk, ma_bp, ma_phi, ma_hd, ma_spct, ma_lo,
ma_ku`.

## Dữ liệu thật (cty 001)

**GLPH1 = 29 dòng**, **GLCT1 = 58 dòng** (task 467 cùng).
Mới nhất: `stt_rec=001wGL10000013799197, so_ct=00007, ngay_ct=2017-06-30,
t_tien=1.660.000, t_tien_nt=1.660.000, t_tt=1.660.000, post2gl=1, ma_nt=VND,
ty_gia=1`.

## 🐛 1 wrapper bug đã fix (laravel-simba) — `pRet` OUTPUT

| Wrapper | Bug | Fix |
|---|---|---|
| `AsGLDelPh1` | thiếu `pRet` output | thêm `pRet` output |

(`AsGLInsPh1`, `AsGLUpdPh1`, `AsGLInsCt1`, `AsGLDelCt1` đã có pRet sẵn.)

## Đã làm

1. `Gl\Vch\Glvchgl1Edit` — component create/edit/delete:
   - `mount(?string $id)`: create → `asGetSoCt` (string); edit → `asGLGetPH1` + `asGLGetCT1`
   - `addRow/removeRow/recalcTotals` (nợ, có, quy đổi NT, tổng TT)
   - `submit`: `asGetSttRec` → `AsGLInsPh1`/`AsGLUpdPh1` → `AsGLDelCt1` →
     loop `AsGLInsCt1` (transaction, kiểm `pRet`)
   - `deleteVoucher`: `AsGLDelPh1`
   - 18 cột chi tiết + 14 field header
2. View `gl/vch/glvchgl1-edit.blade.php` — header 14 field + lưới 18 cột +
   tổng PS Nợ / Thuế vào-ra / Tổng + Nhận/Xoá/Huỷ bỏ
3. View `gl/vch/glvchgl1.blade.php` — thêm **Mới** (link create) + **In** + cột
   Sửa/Xoá; colspan 8→9
4. Cập nhật task doc 467 + task doc 592 mới

## Bằng chứng verify browser thật (2026-12-28, cty 001) — **3 route**

```
/simba/gl/vch/glvchgl1                            → 200
  headers: # | Số CT | Ngày CT | Mã NT | Tổng tiền | Thuế vào | Thuế ra | Tổng TT
  rows: 29, btns: ["Mới","In","Sửa","Xoá",...]
/simba/gl/vch/glvchgl1/create                     → 200
  heading: "Thêm phiếu kế toán"
  labels: Ngày chứng từ, Số chứng từ, Ngày lập, Mã ngoại tệ, Tỷ giá, Trạng thái,
          Tổng tiền, Tổng tiền NT, Thuế vào, Thuế ra, Thuế vào NT, Thuế ra NT
/simba/gl/vch/glvchgl1/001wGL10000013799197/edit   → 200
  heading: "Sửa phiếu kế toán"
  values: 2017-06-30 | 00007 | 2017-06-30 | VND | 1 | | 1660000 | 1660000 | 0
  detailRows: 2
  btns: ["+ Thêm dòng","Tính lại","Xoá",...]
```

## Ghi chú

- **Không ghi thật DB production** — chỉ mở form create/edit, không bấm Nhận/Xoá.
- Còn thiếu so với ảnh: tab **Thuế vào / Thuế ra**, checkbox **Ngoại tệ chung**,
  nút **Copy**. `T_tien` (phát sinh nợ/có) recalc theo `max(ps_no, ps_co)`.
- `AsGLDelCt1`/`AsGLInsCt1` gọi trong transaction — không có rollback từ SP
  (SP tự xử lý).
