# Task 583: PO1 — Thêm màn hình **Mới / Sửa / Xoá** cho Đơn đặt hàng mua + fix 5 wrapper

- **API docs:** [api/065.md](../api/065.md) — CRUD PO1 header+chi tiết (asPOIns/Upd/DelPH1/CT1) (2026-12-28)

## Nhóm: PO — đơn đặt hàng mua (menu 10.10.05)

## Mục tiêu
Task 065/582 mới xem được danh sách (SP gốc). Ảnh SimbaERP
`po1-don-hang-mua.webp` có **Mới · In · Sửa · Xoá** + form nhập đầy đủ.
Nay port **create/edit/delete** cho PO1.

## Trạng thái

- **Status:** DONE (2026-12-28) — `Po\Vch\Povchpo1Edit` (create/edit/delete) +
  nút Mới/In/Sửa/Xoá trên list; verify browser thật **3 route** 200

## 🔑 Ảnh SimbaERP (`po1-don-hang-mua.webp` + `po1-tim-kiem.webp`)

Header: Mã NCC, Địa chỉ, Người bán, Ngày đơn hàng, Số đơn hàng, Mã số thuế,
Tỷ giá, Diễn giải, Trạng thái, Mã thanh toán.
Lưới chi tiết: Mã hàng, Tên hàng, Đvt, Kho, Vị trí, Tồn, Số lượng, Đơn giá VND,
Thành tiền VND, %VAT, VAT VND, Bộ phận, Phí, SPCT, Lô.
Nút: **Mới · In · Sửa · Xoá**; F4 Thêm dòng, F8 Xoá dòng; tổng Số lượng /
Tiền hàng / Chiết khấu / Thuế GTGT / Thanh toán.

## 🔑 SP (`sysDAOInfo` table `POPH1` + `POCT1`)

| SP | Param | Vai trò |
|---|---:|---|
| `asPOInsPH1` | **29** (`pMa_cty, pStt_rec, pMa_ct, pMa_kh, pNguoi_gd, pDien_giai, pSo_ct, pNgay_ct, pNgay_lct, pMa_tt_po, pHan_ck, pTl_ck, pHan_tt, pLs_qh, pMa_nt, pTy_gia, pT_tien_nt0, pT_tien0, pT_thue, pT_thue_nt, pT_tt, pT_tt_nt, pT_so_luong, pSua_tien, pSua_tt, pPost2gl, pTrang_thai, pLUser, pRet`) | thêm header |
| `asPOUpdPH1` | 29 | sửa header |
| `asPODelPH1` | 4 (`pMa_cty, pStt_rec, pLUser, pRet`) | xoá header + chi tiết |
| `asPOInsCT1` | **30** (`pMa_cty, pStt_rec, pStt_rec0, pStt_rec_pdn, pStt_rec0_pdn, pSo_pdn, pMa_vt, pTen_vt, pTk_vt, pTk_thue, pMa_kho, pMa_vitri, pSo_luong, pDvt, pSo_luong_qd, pGia_nt0, pGia0, pTien_nt0, pTien0, pTs_gtgt, pThue_gtgt_nt, pThue_gtgt, pTt_nt, pTt, pMa_lo, pMa_bp, pMa_hd, pMa_phi, pMa_spct, pRet`) | thêm dòng chi tiết |
| `asPODelCT1` | 3 (`pMa_cty, pStt_rec, pRet`) | xoá chi tiết |
| `asGetSttRec` | 3 (`pMa_cty, pMa_ct, **pStt_rec OUTPUT**`) | sinh stt_rec |
| `asGetSoCt` | 3 (`pMa_ct, pMa_Cty, pNgay_Ct`) | sinh số CT |
| `asPOGetPH1` | 4 | đọc header — ⚠️ **`select top 1`** → chỉ chứng từ mới nhất; truyền `pStt_rec` để lấy đúng bản ghi |
| `asPOGetCT1` | 4 | đọc chi tiết (2 dòng cty 001) |

## 🐛 5 wrapper bug đã fix (laravel-simba) — `pRet` OUTPUT

| Wrapper | Bug | Fix |
|---|---|---|
| `AsPOInsPH1` | truyền thẳng `$params` (không có `pRet` output) | chèn `pRet` output |
| `AsPOUpdPH1` | `pRet` dạng input (`?? null`) | đổi thành output |
| `AsPODelPH1` | `pRet` dạng input | đổi thành output |
| `AsPOInsCT1` | `pRet` dạng input | đổi thành output |
| `AsPODelCT1` | `pRet` dạng input | đổi thành output |

(một số đã có trong `callWithParams`, patch vào `call()` dùng thật)

## Đã làm

1. `Po\Vch\Povchpo1Edit` — component create/edit/delete:
   - `mount(?string $id)` — create: `asGetSoCt` sinh số CT; edit: `asPOGetPH1` +
     `asPOGetCT1` (2 dòng)
   - `addRow/removeRow/recalcTotals` — lưới chi tiết và tổng (SL/tiền/thuế/TT)
   - `submit` — `asGetSttRec` (nếu chưa có) → `AsPOInsPH1`/`AsPOUpdPH1` → `AsPODelCT1`
     → loop `AsPOInsCT1`, trong transaction; kiểm `pRet`
   - `deleteVoucher` — `AsPODelPH1` rồi quay lại list
   - 14 cột chi tiết (mã hàng, tên hàng, ĐVT, kho, vị trí, SL, đơn giá, thành tiền,
     %VAT, VAT, bộ phận, phí, SPCT, lô)
2. View `po/vch/povchpo1-edit.blade.php` — header 9 field + lưới 15 cột
   (form inputs cho từng dòng) + tổng 4 dòng + Nhận/Xoá/Huỷ bỏ
3. `po/vch/povchpo1.blade.php` — thêm **Mới** (link create) + **In** + cột thao tác
   Sửa/Xoá (link `povchpo1.edit` với `id=stt_rec`), colspan 9→10
4. Cập nhật task doc 065/582/583

## Bằng chứng verify browser thật (2026-12-28, cty 001) — **3 route**

```
/simba/po/vch/povchpo1                           → 200
  headers: # | Số CT | Ngày CT | Mã NCC | Người GD | Diễn giải | Tổng tiền | Tổng thuế | TT
  rows: 1, detRows: 2, btns: ["Mới","In","Sửa","Xoá"]
/simba/po/vch/povchpo1/create                    → 200
  heading: "Thêm đơn đặt hàng mua"
  labels: Mã NCC, Số đơn hàng, Ngày đơn hàng, Ngày lập, Người bán / giao dịch,
          Mã thanh toán, Ngoại tệ, Tỷ giá, Diễn giải
  inputs: 9, btns: "+ Thêm dòng", "Tính lại", "Nhận", "Huỷ bỏ"
/simba/po/vch/povchpo1/001wPO10000013868210/edit → 200
  heading: "Sửa đơn đặt hàng mua"
  values: CCEVERON | 00001 | 2020-04-22 | 2020-04-22 | Hoa | (tt) | VND | 1 |
          "dat hang 22/04/2020" | EBM2022EST20035 | Chăn bốn mùa EST20035 200x220 | Cái
  detailRows: 2
```

## Ghi chú

- **Không ghi thật DB production** — chỉ mở form create/edit, không bấm Nhận/Xoá.
- `asPOInsPH1`/`asPOUpdPH1` KHÔNG có `pDia_chi`/`Ma_so_thue`/`Ma_httt` (khác PO3
  — `asPOSavePO3` gộp 1 SP). PO1 phải gọi 2 SP header + detail riêng.
- `asPODelPH1` SP ghi log xoá (`asInsLogCT4Delete`) + reset số lượng POCT1 liên
  quan + gọi `asReCalPO14Relate`.
- Còn thiếu so với ảnh: hộp **Tìm kiếm** nâng cao (ngày CT/số CT/số tiền/mã KH/
  người GD + 7 điều kiện chi tiết) — Portal mới có 1 ô lọc text.
