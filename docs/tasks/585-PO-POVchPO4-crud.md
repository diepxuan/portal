# Task 585: PO4 — Thêm màn hình **Mới / Sửa / Xoá** cho Phiếu chi phí mua hàng + fix 3 wrapper

- **API docs:** [api/463.md](../api/463.md) — CRUD PO4 header+chi tiết+chi phí (asPOIns/Upd/DelPH4/CT4) (2026-12-28)

## Nhóm: PO — phiếu chi phí mua hàng (menu 10.10.20)

## Mục tiêu
Task 463 mới xem được danh sách. Ảnh SimbaERP `po4-phieu-chi-phi-mua-hang.webp`
có **Mới · In · Chị tiền · Sửa · Xoá** + form nhập đầy đủ → port create/edit/delete.

## Trạng thái

- **Status:** DONE (2026-12-28) — `Po\Vch\Povchpo4Edit` (create/edit/delete) +
  nút Mới/In/Sửa/Xoá; verify browser thật **3 route** 200

## 🔑 Ảnh SimbaERP (`po4-phieu-chi-phi-mua-hang.webp`)

Header: Mã NCC (CPVANCHUYEN), Địa chỉ, Người bán, Mã số thuế, Diễn giải,
Mã thanh toán (331), Ngày PN, Số PN, Ngày lập, Tỷ giá (VND 1.00).
Tab: **Chi tiết · Chi phí · Hạch toán · Thuế gtgt**.
Lưới chi tiết: Mã hàng, Tên hàng, Đvt, Kho, Số lượng, Mã NT, Thành tiền,
Chi phí VND, Lô, Hợp đồng, Bộ phận, Phí, SPCT, Số PN.
Tổng: **Chi phí 6.475.000 / Thuế 0 / Tổng cộng 6.475.000**.
Nút: **Mới · In · Chị tiền · Sửa · Xoá**; F4 Thêm dòng, F8 Xoá dòng.

## 🔑 SP (`sysDAOInfo` table `POPH4` + `POCT4`)

| SP | Param | Vai trò |
|---|---:|---|
| `asPOGetPH4` | 4 (`pMa_cty, pStt_rec, pMa_ct, pStruct`) | đọc header (cty 001 = 40 dòng) |
| `asPOFilt4` | 2 (`pKeyPh, pKeyCt`) | danh sách (WHERE clause thô) |
| `asPOInsPH4` | **35** (`pMa_cty, pStt_rec, pMa_ct, pMa_kh, pDia_chi, pNguoi_gd, pMa_httt, pTk_pt, pDien_giai, pSo_seri, pSo_ct, pNgay_ct, pNgay_lct, pSua_tt, pMa_tt_po, pHan_ck, pTl_ck, pHan_tt, pLs_qh, pMa_nt, pTy_gia, pT_tien_nt0, pT_tien0, pT_cp_nt, pT_cp, pT_thue_nt, pT_thue, pT_tt, pT_tt_nt, pT_so_luong, pPost2gl, pTrang_thai, pKht_tain, pLUser, pRet`) | thêm header |
| `asPOUpdPH4` | 35 | sửa header |
| `asPODelPH4` | 4 (`pMa_cty, pStt_rec, pLUser, pRet`) | xoá header + chi tiết |
| `asPOGetCT4` | 3 (`pMa_cty, pStt_rec, pStruct`) | đọc chi tiết (cty 001 = 238 dòng) |
| `asPOInsCT4` | **40** (`pMa_cty, pStt_rec, pStt_rec0, pStt_rec_hd, pStt_rec0_hd, pStt_rec_pn, pStt_rec0_pn, pStt_rec_dh, pStt_rec0_dh, pStt_rec_pdn, pStt_rec0_pdn, pSo_hd, pSo_pn, pSo_dh, pSo_pdn, pMa_vt, pTen_vt, pTk_vt, pTk_thue, pSo_luong, pDvt, pSo_luong_qd, pMa_nt, pTien_nt0, pTien0, pCp_nt, pCp, pTs_gtgt, pThue_gtgt_nt, pThue_gtgt, pTt_nt, pTt, pMa_kho, pMa_vitri, pMa_lo, pMa_bp, pMa_hd, pMa_phi, pMa_spct, pRet`) | thêm chi tiết |
| `asPODelCT4` | 3 (`pMa_cty, pStt_rec, pRet`) | xoá chi tiết |
| `asGetSttRec` / `asGetSoCt` | 3 | sinh stt_rec / số CT |

⚠️ Tên class PHP là **`AsPOGetCt4`** (chữ `t` thường) không phải `AsPOGetCT4`.

## Dữ liệu thật (cty 001)

**POPH4 = 40 dòng**, **POCT4 = 238 dòng**.
Header mới nhất: `stt_rec=001wPO40000014194604`, `so_ct=00031`, `ma_kh=CPVANCHUYEN`,
`ngay_ct=2022-08-07`, `dien_giai="nhập kho 07/08/2022"`, `t_cp=6.475.000`,
`t_tt=6.475.000`, `post2gl=1`, `cuser=DUCTN`.
Chi tiết (8 dòng): `001 RNK9F18 / Ruột nệm korea 9F 18 / Cái / KCC / 40 / 23.040.000 / cp 1.400.000`,
`002 RNK9F1619 / Ruột nệm korea 9F 16 19 / 50 / 22.400.000 / 1.750.000`, …

## 🐛 3 wrapper bug đã fix (laravel-simba) — `pRet` OUTPUT

| Wrapper | Bug | Fix |
|---|---|---|
| `AsPOUpdPH4` | `pRet` dạng input (`?? null`) | đổi thành output |
| `AsPODelPH4` | `pRet` dạng input | đổi thành output |
| `AsPOInsCT4` | `pRet` dạng input | đổi thành output |

## Đã làm

1. `Po\Vch\Povchpo4Edit` — component create/edit/delete:
   - `mount(?string $id)`: create → `asGetSoCt`; edit → `asPOGetPH4` + `asPOGetCt4`
   - `addRow/removeRow/recalcTotals` (SL, chi phí, thuế, tổng)
   - `submit`: `asGetSttRec` → `AsPOInsPH4`/`AsPOUpdPH4` → `AsPODelCT4` → loop `AsPOInsCT4`
     (transaction, kiểm `pRet`)
   - `deleteVoucher`: `AsPODelPH4`
   - 16 cột chi tiết + 11 field header
2. View `po/vch/povchpo4-edit.blade.php` — header 11 field + lưới 16 cột + tổng
   3 dòng + Nhận/Xoá/Huỷ bỏ
3. View `po/vch/povchpo4.blade.php` — thêm **Mới** (link create) + **In** + cột
   thao tác Sửa/Xoá; colspan 9→10
4. Cập nhật task doc 463 + task doc 585 mới

## Bằng chứng verify browser thật (2026-12-28, cty 001) — **3 route**

```
/simba/po/vch/povchpo4                            → 200
  headers: # | Số CT | Ngày CT | Mã NCC | Tên NCC | Diễn giải | Tiền | Thuế | Tổng TT
  rows: 40, det: 4, btns: ["Mới","In","Sửa","Xoá",...]
/simba/po/vch/povchpo4/create                     → 200
  heading: "Thêm phiếu chi phí mua hàng"
  labels: Mã NCC, Địa chỉ, Người bán / giao dịch, Số PN, Ngày PN, Ngày lập,
          Mã thanh toán, TK phải trả, Ngoại tệ, Tỷ giá, Diễn giải
  btns: "+ Thêm dòng", "Tính lại", "Nhận", "Huỷ bỏ"
/simba/po/vch/povchpo4/001wPO40000014194604/edit  → 200
  heading: "Sửa phiếu chi phí mua hàng"
  values: CPVANCHUYEN | (địa chỉ) | (người gd) | 00031 | 2022-08-07 | 2022-08-07 |
          331 | 331 | VND | 1 | nhập kho 07/08/2022
  detailRows: 8
```

## Ghi chú

- **Không ghi thật DB production** — chỉ mở form create/edit, không bấm Nhận/Xoá.
- PO4 dùng **2 SP header + detail riêng** (giống PO1).
- Còn thiếu so với ảnh: tab **Chi phí / Hạch toán / Thuế gtgt** + nút **Chị tiền**
  + hộp tìm kiếm nâng cao.
