# Task 590: IN3 — Thêm màn hình **Mới / Sửa / Xoá** cho Phiếu xuất điều chuyển kho + fix 4 wrapper

## Nhóm: IN — phiếu xuất điều chuyển kho (menu 14.10.08)

## Mục tiêu
Task 466 mới xem được danh sách. Ảnh SimbaERP `in3-phieu-xuat-dieu-chuyen-kho.webp`
có **Mới · In · Sửa · Xoá** + form nhập đầy đủ → port create/edit/delete.

## Trạng thái

- **Status:** DONE (2026-12-28) — `In\Vch\Invchin3Edit` (create/edit/delete) +
- **API docs:** [api/466.md](../api/466.md) — Mới/Sửa/Xoá (asINInsPH3/asINUpdPH3/asINDelPH3 + asINInsCT3) (2026-12-28)
  nút Mới/In/Sửa/Xoá; verify browser thật **3 route** 200

## 🔑 Ảnh SimbaERP (`in3-phieu-xuat-dieu-chuyen-kho.webp`)

Header: Mã khách hàng (XE05605), Địa chỉ, Người giao dịch, Diễn giải
("xe 05605 bốc mới và hàng cũ lên lại"), Ngày phiếu xuất, Số phiếu xuất
(PXCK23575), Số phiếu nhập (PNK00001), Ngày lập, Tỷ giá (VND 1.00).
Lưới chi tiết: Mã hàng, Tên hàng, Đvt, **Kho xuất**, **Kho nhập**, Số lượng,
Giá VND, Thành tiền VND, **Tk nợ**, **Tk có** (dữ liệu ảnh 21 dòng, SL 194).
Checkbox **Phiếu xuất giá đích danh**; tổng Số lượng / Tiền xuất.
Nút: **Mới · In · Sửa · Xoá**; F4 Thêm dòng, F8 Xoá dòng.

## 🔑 SP (`sysDAOInfo` table `INPH3` + `INCT3`)

| SP | Param | Vai trò |
|---|---:|---|
| `asINGetPH3` | 4 (`pMa_cty, pStt_rec, pMa_ct, pStruct`) | đọc header |
| `asINFilt3` | 2 (`pKeyPh, pKeyCt`) | danh sách (**cty 001 = 22.935 dòng** — chậm 22-38s) |
| `asINInsPH3` | **25** (`pMa_cty, pStt_rec, pMa_ct, pMa_gd, pNgay_ct, pNgay_lct, pSo_ct, pso_pn, pMa_kh, pTen_kh, pDia_chi, pNguoi_gd, pDien_giai, pMa_nx, pMa_nt, pTy_gia, pT_tien_nt, pT_tien, pT_so_luong, pPX_GDD, pTrang_thai, pPost2gl, pPost2in, pLUser, pRet`) | thêm header |
| `asINUpdPH3` | **25** | sửa header |
| `asINDelPH3` | 4 (`pMa_cty, pStt_rec, pLUser, pRet`) | xoá header |
| `asINGetCT3` | 2 (`pMa_cty, pStt_rec`) | đọc chi tiết (**cty 001 = 715.065 dòng**) |
| `asINInsCT3` | **26** (`pMa_cty, pStt_rec, pStt_rec0, pMa_khon, pMa_khox, pMa_vitri, pMa_vitrin, pMa_vitrix, pMa_vt, pDvt, pSo_luong, pSo_luong_qd, pGia_nt, pGia, pTien_nt, pTien, pMa_nx, pTk_vt, pTk_no, pMa_lo, pMa_bp, pMa_hd, pMa_phi, pMa_spct, pTen_vt, pRet`) | thêm chi tiết |
| `asINDelCt3` | 3 (`pMa_cty, pStt_rec, pRet`) | xoá chi tiết |
| `asGetSttRec` / `asGetSoCt` | 3 | sinh stt_rec / số CT |

⚠️ **Tên class xoá chi tiết**: `AsINDelCt3` (chữ C hoa) — cũng có `AsInDelCt3`
(trùng lặp). Dùng `AsINDelCt3`.
⚠️ Tên class đọc: **`AsINGetPh3`**, **`AsINGetCt3`** (chữ `h`, `t` thường) —
`AsINGetPH3` / `AsINGetCT3` KHÔNG tồn tại trên Linux (case-sensitive).

## Dữ liệu thật (cty 001)

**INPH3 = 22.935 dòng**, **INCT3 = 715.065 dòng** (task 466 ghi 22.898 / chi tiết).
Mới nhất: `stt_rec=001wIN30000000774977`, `ma_ct=IN3`, `ma_gd=3`, `so_ct=PXCK23576`,
`so_pn=PNK00001`, `ma_kh=XE03166`, `ten_kh="Xe 03166"`, `nguoi_gd=hai`,
`dien_giai="xe 03166 bốc mới "`, `ngay_ct=2026-12-28`, `t_so_luong=59`,
`ma_nt=VND`, `ty_gia=1`, `px_gdd=0`, `post2gl=0`, `cuser=THUKHOTHUY`.

## 🐛 4 wrapper bug đã fix (laravel-simba) — `pRet` OUTPUT

| Wrapper | Bug | Fix |
|---|---|---|
| `AsINInsPH3` | truyền `$params` (không có `pRet` output) | chèn `pRet` output |
| `AsINUpdPH3` | `pRet` dạng input | đổi thành output |
| `AsINDelPH3` | `pRet` dạng input | đổi thành output |
| `AsINInsCT3` | `pRet` dạng input | đổi thành output |

## Đã làm

1. `In\Vch\Invchin3Edit` — component create/edit/delete:
   - `mount(?string $id)`: create → `asGetSoCt` (string); edit → `asINGetPh3` + `asINGetCT3`
   - `addRow/removeRow/recalcTotals` (SL, tiền xuất, quy đổi NT)
   - `submit`: `asGetSttRec` → `AsINInsPH3`/`AsINUpdPH3` → `AsINDelCt3` → loop `AsINInsCT3`
     (transaction, kiểm `pRet`)
   - `deleteVoucher`: `AsINDelPH3`
   - 17 cột chi tiết + 11 field header + checkbox `pPX_GDD`
2. View `in/vch/invchin3-edit.blade.php` — header 11 field + lưới 17 cột + checkbox
   "Phiếu xuất giá đích danh" + tổng SL/Tiền xuất + Nhận/Xoá/Huỷ bỏ
3. View `in/vch/invchin3.blade.php` — thêm **Mới** (link create) + **In** + cột
   thao tác Sửa/Xoá; colspan 8→9
4. Cập nhật task doc 466 + task doc 590 mới

## Bằng chứng verify browser thật (2026-12-28, cty 001) — **3 route**

```
/simba/in/vch/invchin3                            → 200 (tải 22-38s vì 22.935 dòng)
  headers: # | Số CT | Ngày CT | Mã KH | Tên | Diễn giải | Số lượng | Tổng tiền
  rows: 300 (cap), btns: ["Mới","In","Sửa","Xoá",...]
/simba/in/vch/invchin3/create                     → 200
  heading: "Thêm phiếu xuất điều chuyển kho"
  labels: Mã khách hàng, Tên khách hàng, Địa chỉ, Người giao dịch,
          Ngày phiếu xuất, Ngày lập, Số phiếu xuất, Số phiếu nhập,
          Mã ngoại tệ, Tỷ giá, Diễn giải, Phiếu xuất giá đích danh
/simba/in/vch/invchin3/001wIN30000000774977/edit  → 200
  heading: "Sửa phiếu xuất điều chuyển kho"
  values: XE03166 | Xe 03166 | | hai | 2026-12-28 | 2026-12-28 | PXCK23576 |
          PNK00001 | VND | 1
  detailRows: 15
```

## Ghi chú

- **Không ghi thật DB production** — chỉ mở form create/edit, không bấm Nhận/Xoá.
- ⚠️ **List vẫn chậm** (~22-38s) vì `asINFilt3` trả **22.935 dòng** không phân trang
  (task 466 đã cap 300 dòng hiển thị nhưng SP vẫn trả hết). Đề nghị task tối ưu SP
  sau (keyword filter server-side).
- Còn thiếu so với ảnh: nút **In** thật (window.print), layout 2 cột header như
  SimbaERP, lưới chi tiết có cột Tồn (cache tồn).
