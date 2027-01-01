# Task 586: PO5 — Thêm màn hình **Mới / Sửa / Xoá** cho Phiếu xuất trả lại NCC + fix 5 wrapper

- **API docs:** [api/464.md](../api/464.md) — CRUD PO5 header+chi tiết (asPOIns/Upd/DelPH5/CT5) (2026-12-28)

## Nhóm: PO — phiếu xuất trả lại nhà cung cấp (menu 10.10.23)

## Mục tiêu
Task 464 mới xem được danh sách. Ảnh SimbaERP `po5-phieu-xuat-tra-lai-ncc.webp`
có **Mới · In · Sửa · Xoá** + form nhập đầy đủ → port create/edit/delete.

## Trạng thái

- **Status:** DONE (2026-12-28) — `Po\Vch\Povchpo5Edit` (create/edit/delete) +
  nút Mới/In/Sửa/Xoá; verify browser thật **3 route** 200

## 🔑 Ảnh SimbaERP (`po5-phieu-xuat-tra-lai-ncc.webp`)

Header: Mã NCC (CCEVERON/Everon), Địa chỉ (Da Nang), Người giao dịch (Hoa),
Mã số thuế, Diễn giải ("lui hàng 01/11/2024"), Mã thanh toán (331), Ký hiệu mẫu,
Số seri, Ngày ctừ/hóa đơn (01/11/2024), Số ctừ/hóa đơn (00014), Ngày lập, Tỷ giá.
Tab: **Chi tiết · Hạch toán**.
Lưới chi tiết: Mã hàng, Tên hàng, Đvt, Kho, Tồn, Số lượng, Đơn giá VND,
Thành tiền VND, %VAT, VAT VND, Lô, Hợp đồng, Bộ phận, Phí, SPCT, Số HĐ.
Checkbox **Phiếu xuất giá đích danh**; tổng Số lượng / Tiền hàng / Thuế GTGT /
Tổng cộng; nút **Mới · In · Sửa · Xoá**; F4 Thêm dòng, F8 Xoá dòng.

## 🔑 SP (`sysDAOInfo` table `POPH5` + `POCT5`)

| SP | Param | Vai trò |
|---|---:|---|
| `asPOGetPH5` | 4 (`pMa_cty, pStt_rec, pMa_ct, pStruct`) | đọc header (cty 001 = **26 dòng**) |
| `asPOFilt5` | 2 (`pKeyPh, pKeyCt`) | danh sách |
| `asPOInsPH5` | **34** (`pMa_cty, pStt_rec, pMa_ct, pSo_seri_mhd, pSo_seri, pSo_ct, pNgay_ct, pNgay_lct, pMa_kh, pNguoi_gd, pTen_kh_vat, pDia_chi_vat, pMa_so_thue, pMa_httt, pHttt, pTk_pt, pTk_thue, pDien_giai, pMa_nt, pTy_gia, pT_tien, pT_tien_nt, pT_thue, pT_thue_nt, pT_tt, pT_tt_nt, pT_so_luong, pGia_dd, pTrang_thai, pPost2gl, pPost2in, pMa_gd, pLUser, pRet`) | thêm header |
| `asPOUpdPH5` | **33** | sửa header |
| `asPODelPH5` | 4 (`pMa_cty, pStt_rec, pLUser, pRet`) | xoá header |
| `asPOGetCT5` | 3 (`pMa_cty, pStt_rec, pStruct`) | đọc chi tiết (cty 001 = **106 dòng**) |
| `asPOInsCT5` | **40** | thêm chi tiết |
| `asPODelCT5` | 3 (`pMa_cty, pStt_rec, pRet`) | xoá chi tiết |
| `asGetSttRec` / `asGetSoCt` | 3 | sinh stt_rec / số CT |

⚠️ Tên class PHP xoá là **`AsPoDelPh5`** (mixed case) — không phải `AsPODelPH5`.

## Dữ liệu thật (cty 001)

**POPH5 = 26 dòng**, **POCT5 = 106 dòng**.
Mới nhất: `stt_rec=001wPO50000000516648`, `so_ct=00014`, `ma_kh=CCEVERON`,
`ngay_ct=2024-11-01`, `dien_giai="lui hàng 01/11/2024"`, `ma_httt=331`,
`tk_pt=331`, `tk_thue=33311`, `ma_nt=VND`, `ty_gia=1`.

## 🐛 5 wrapper bug đã fix (laravel-simba) — `pRet` OUTPUT

| Wrapper | Bug | Fix |
|---|---|---|
| `AsPOInsPH5` | truyền thẳng `$params` (không có `pRet` output) | chèn `pRet` output |
| `AsPOUpdPH5` | `pRet` dạng input | đổi thành output |
| `AsPOInsCT5` | `pRet` dạng input | đổi thành output |
| `AsPODelCT5` | `pRet` dạng input | đổi thành output |
| `AsPoDelPh5` | `pRet` dạng input | đổi thành output |

## Đã làm

1. `Po\Vch\Povchpo5Edit` — component create/edit/delete:
   - `mount(?string $id)`: create → `asGetSoCt`; edit → `asPOGetPH5` + `asPOGetCT5`
   - `addRow/removeRow/recalcTotals` (SL, tiền hàng, thuế, tổng)
   - `submit`: `asGetSttRec` → `AsPOInsPH5`/`AsPOUpdPH5` → `AsPODelCT5` → loop `AsPOInsCT5` (transaction, kiểm `pRet`)
   - `deleteVoucher`: `AsPoDelPh5`
   - 16 cột chi tiết + 14 field header + checkbox `pGia_dd`
2. View `po/vch/povchpo5-edit.blade.php` — header 14 field + lưới 16 cột + checkbox
   "Phiếu xuất giá đích danh" + tổng 4 dòng + Nhận/Xoá/Huỷ bỏ
3. View `po/vch/povchpo5.blade.php` — thêm **Mới** (link create) + **In** + cột
   thao tác Sửa/Xoá; colspan 9→10
4. Cập nhật task doc 464 + task doc 586 mới

## Bằng chứng verify browser thật (2026-12-28, cty 001) — **3 route**

```
/simba/po/vch/povchpo5                            → 200
  headers: # | Số CT | Ngày CT | Mã NCC | Tên NCC | Diễn giải | Tiền | Thuế | Tổng TT
  rows: 26, btns: ["Mới","In","Sửa","Xoá",...]
/simba/po/vch/povchpo5/create                     → 200
  heading: "Thêm phiếu xuất trả lại nhà cung cấp"
  labels: Mã NCC, Địa chỉ, Người giao dịch, Mã số thuế, Ký hiệu mẫu, Số seri,
          Số ctừ/hóa đơn, Ngày ctừ/hóa đơn, Ngày lập, Mã thanh toán, TK phải trả,
          TK thuế, Ngoại tệ, Tỷ giá, Diễn giải, Phiếu xuất giá đích danh
  btns: "+ Thêm dòng", "Tính lại", "Nhận", "Huỷ bỏ"
/simba/po/vch/povchpo5/001wPO50000000516648/edit  → 200
  heading: "Sửa phiếu xuất trả lại nhà cung cấp"
  values: CCEVERON | Da Nang | Hoa | | | | 00014 | 2024-11-01 | 2024-11-01 |
          331 | 331 | 33311 | VND | 1
  detailRows: 1
```

## Ghi chú

- **Không ghi thật DB production** — chỉ mở form create/edit, không bấm Nhận/Xoá.
- PO5 dùng **2 SP header + detail riêng** (giống PO1/PO4).
- Còn thiếu so với ảnh: tab **Hạch toán** + hộp tìm kiếm nâng cao.
