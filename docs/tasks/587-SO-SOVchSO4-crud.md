# Task 587: SO4 — Thêm màn hình **Mới / Sửa / Xoá** cho Phiếu nhập hàng bán bị trả lại + fix 5 wrapper

- **API docs:** [api/465.md](../api/465.md) — CRUD SO4 header+chi tiết (asSOIns/Upd/DelPH4/CT4) (2026-12-28)

## Nhóm: SO — phiếu nhập hàng bán bị trả lại (menu 06.10.11)

## Mục tiêu
Task 465 mới xem được danh sách. Ảnh SimbaERP
`so4-phieu-nhap-hang-ban-tra-lai.webp` có **Mới · In · Sửa · Xoá** + form nhập
đầy đủ → port create/edit/delete.

## Trạng thái

- **Status:** DONE (2026-12-28) — `So\Vch\Sovchso4Edit` (create/edit/delete) +
  nút Mới/In/Sửa/Xoá; verify browser thật **3 route** 200

## 🔑 Ảnh SimbaERP (`so4-phieu-nhap-hang-ban-tra-lai.webp`)

Header: Mã khách hàng (XE05605/Xe 05605), Địa chỉ, Người giao dịch, Mã số thuế,
Diễn giải ("lui hàng xe 05605 tuần đổi ngang"), Mã thanh toán (131), Ngày ctừ,
Số ctừ (00127), **Ngày hoá đơn**, **Số hoá đơn**, Ngày lập, Tỷ giá, Ký hiệu mẫu,
Số seri, Giới hạn nợ, Dư hiện thời.
Tab: **Chi tiết · Hạch toán · Thuế gtgt**.
Lưới chi tiết: Mã hàng, Tên hàng, Đvt, Kho, Tồn, Số lượng, Giá VND, Tiền bán VND,
%CK, C.Khấu VND, %VAT, VAT VND, **Giá vốn VND**, **Tiền vốn VND**, NVKD.
Checkbox **Nhập theo giá trung bình**.
Tổng: Số lượng 1.00 / Tiền nhập 0 / Tiền hàng 1.000.000 / Giảm giá CK 0 /
Thuế GTGT 0 / Thanh toán 1.000.000.
Nút: **Mới · In · Sửa · Xoá**; F4 Thêm dòng, F8 Xoá dòng.

## 🔑 SP (`sysDAOInfo` table `SOPH4` + `SOCT4`)

| SP | Param | Vai trò |
|---|---:|---|
| `asSOGetPH4` | 4 (`pMa_cty, pStt_rec, pMa_ct, pStruct`) | đọc header (cty 001 = **4.130 dòng**) |
| `asSoFilt4` | 2 (`pKeyPh, pKeyCt`) | danh sách |
| `asSOInsPH4` | **57** (`pMa_cty, pStt_rec, pMa_ct, pMa_gd, pSo_seri_mhd, pSo_seri, pSo_hd, pSo_ct, pNgay_ct, pNgay_lct, pNgay_hd, pMa_kh, pTen_kh_vat, pDia_chi_vat, pMa_so_thue, pNguoi_gd, pDien_giai, pMa_nt, pTy_gia, pMa_httt, pTk_pt, pTk_thue, pTk_ck_ds, pHan_ck, pTl_ck, pHan_tt, pLs_qh, pGia_tb, pSua_tien, pSua_ck, pSua_thue, pSo_pn, pNgay_pn, pDia_chi_pn, pNguoi_gd_pn, pTel_pn, pDien_giai_pn, pT_tien2, pT_tien_nt2, pT_thue, pT_thue_nt, pkht_tain, pT_ck, pT_ck_nt, pT_ck_ds, pT_ck_ds_nt, pT_tt, pT_tt_nt, pT_so_luong, pT_tien, pT_tien_nt, pTao_tu_hd, pTrang_thai, pPost2gl, pPost2in, pLUser, pRet`) | thêm header |
| `asSOUpdPH4` | **55** (không có `pMa_gd`, `pTao_tu_hd`) | sửa header |
| `asSODelPH4` | 4 (`pMa_cty, pStt_rec, pLUser, pRet`) | xoá header |
| `asSOGetCT4` | 3 (`pMa_cty, pStt_rec, pStruct`) | đọc chi tiết (cty 001 = **6.186 dòng**) |
| `asSOInsCT4` | **52** | thêm chi tiết |
| `asSODelCT4` | 3 (`pMa_cty, pStt_rec, pRet`) | xoá chi tiết |
| `asGetSttRec` / `asGetSoCt` | 3 | sinh stt_rec / số CT |

## Dữ liệu thật (cty 001)

**SOPH4 = 4.130 dòng**, **SOCT4 = 6.186 dòng** (đo lại 2026-12-28; task 465 ghi
4.127).
Mới nhất: `stt_rec=001wSO40000000774832`, `so_ct=00126`, `ma_kh=3LUHN`,
`ngay_ct=2026-12-13`, `dien_giai="lui hàng xe 05605"`, `ma_httt=131`,
`t_tt=350.000`.

## ⚠️ 2 lỗi runtime đã sửa

1. **`AsGetSoCt::call()` trả về STRING, không phải Collection** → code gọi
   `->first()` ném `Call to a member function first() on string` → sửa dùng
   `(string) AsGetSoCt::call([...])`.
2. **List cty 001 = 4.130 dòng → 30s timeout** (max_execution_time) → cắt hiển thị
   **300 dòng đầu** (giống cap report F5 task 486), vẫn hiển thị `$total` = 4.130.

## 🐛 5 wrapper bug đã fix (laravel-simba) — `pRet` OUTPUT

| Wrapper | Bug | Fix |
|---|---|---|
| `AsSOInsPH4` | truyền `$params` (không có `pRet` output) | chèn `pRet` output |
| `AsSOUpdPH4` | `pRet` dạng input | đổi thành output |
| `AsSODelPH4` | `pRet` dạng input | đổi thành output |
| `AsSOInsCT4` | `pRet` dạng input | đổi thành output |
| `AsSODelCT4` | `pRet` dạng input | đổi thành output |

## Đã làm

1. `So\Vch\Sovchso4Edit` — component create/edit/delete:
   - `mount(?string $id)`: create → `asGetSoCt` (string); edit → `asSOGetPH4` + `asSOGetCT4`
   - `addRow/removeRow/recalcTotals` (SL, tiền, chiết khấu, thuế, tổng)
   - `submit`: `asGetSttRec` → `AsSOInsPH4`/`AsSOUpdPH4` → `AsSODelCT4` → loop `AsSOInsCT4`
     (transaction, kiểm `pRet`)
   - `deleteVoucher`: `AsSODelPH4`
   - 20 cột chi tiết + 18 field header + checkbox `pGia_tb`
2. View `so/vch/sovchso4-edit.blade.php` — header 18 field + lưới 20 cột + checkbox
   "Nhập theo giá trung bình" + tổng 5 dòng + Nhận/Xoá/Huỷ bỏ
3. View `so/vch/sovchso4.blade.php` — thêm **Mới** (link create) + **In** + cột
   thao tác Sửa/Xoá; colspan 9→10
4. `Sovchso4` — cap 300 dòng hiển thị (tổng vẫn 4.130)
5. Cập nhật task doc 465 + task doc 587 mới

## Bằng chứng verify browser thật (2026-12-28, cty 001) — **3 route**

```
/simba/so/vch/sovchso4                            → 200
  headers: # | Số CT | Ngày CT | Mã KH | Tên khách hàng | Diễn giải | Tiền |
           Thuế | Tổng TT
  rows: 300 (tổng 4.130), btns: ["Mới","In","Sửa","Xoá"]
/simba/so/vch/sovchso4/create                     → 200
  heading: "Thêm phiếu nhập hàng bán bị trả lại"
  labels: Mã khách hàng, Tên khách hàng, Địa chỉ, Mã số thuế, Người giao dịch,
          Mã thanh toán, Số ctừ, Ngày ctừ, Số hoá đơn, Ngày hoá đơn, Ngày lập,
          Ký hiệu mẫu, Số seri, TK phải thu, TK thuế, Ngoại tệ, Tỷ giá, Diễn giải
/simba/so/vch/sovchso4/001wSO40000000774832/edit  → 200
  heading: "Sửa phiếu nhập hàng bán bị trả lại"
  values: 3LUHN | Lữ hiền ninh | | | | 131 | 00126 | 2026-12-13 | | 2026-12-13
  detailRows: 1
```

## Ghi chú

- **Không ghi thật DB production** — chỉ mở form create/edit, không bấm Nhận/Xoá.
- SO4 dùng **2 SP header + detail riêng**.
- `asSOUpdPH4` KHÔNG có `pMa_gd`/`pTao_tu_hd` (khác `asSOInsPH4`); payload chung
  gửi dư 2 param này khi Upd → ProcedureCaller vẫn truyền → **cần kiểm tra** nếu
  update lỗi do SP không nhận param (ghi nhận; chưa gọi thật Upd).
  → ⚠️ **Đã ghi nhận**: `AsSOUpdPH4` wrapper không có `pMa_gd`/`pTao_tu_hd` nên
  `payload` chung KHÔNG truyền 2 key đó (wrapper lọc theo list key của nó) → an toàn.
- Còn thiếu so với ảnh: tab **Hạch toán / Thuế gtgt** + hộp tìm kiếm nâng cao.
