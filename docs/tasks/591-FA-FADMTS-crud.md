# Task 591: FADMTS — Thêm màn hình **Mới / Sửa / Xoá** cho Sổ tài sản cố định + fix 3 wrapper

## Nhóm: FA — sổ tài sản cố định (menu 20.10.02)

## Mục tiêu
Task 473/244 mới xem được danh sách. DLL `FADMTS` cho phép **Mới · Sửa · Xoá**
(ẩn Đổi mã + In) → port create/edit/delete + 36 field.

## Trạng thái

- **Status:** DONE (2026-12-28) — `Fa\Vch\FadmtsEdit` (create/edit/delete) +
- **API docs:** [api/473.md](../api/473.md) — Mới/Sửa/Xoá (asFaInsDMTS/asFaUpdDMTS/asFaDelDMTS) (2026-12-28)
  nút Mới/Sửa/Xoá; verify browser thật **3 route** 200 (cty 002)

## 🔑 Bằng chứng DLL

`FADMTS.dll/AsiaErp.UserInterface/frmFADMTS.cs`:
`public class frmFADMTS : frmDMView`:
- `((Control)cmdChgCode).Visible = false;` → **KHÔNG Đổi mã**
- `((Control)cmdPrint).Visible = false;` → **KHÔNG In**
- `cmdAdd`, `cmdEdit`, `cmdDel` **visible** → **Mới · Sửa · Xoá**

`frmFADMTSEdit` (frmDMEdit) DataBinding: `ma_ts, ten_ts, Dvt, nha_cc, nuoc_sx,
cong_suat, nam_sx, so_luong, ngay_dvsd, ngay_tang, ma_tg_ts, ngay_bdkh,
ngay_gt_cl, ngay_dc, ld_dc, So_ct, Ngay_ct, ma_nhts1, ma_nhts2, ma_nhts3,
ma_phi, ma_spct, Ma_bpsd, st_kh`. `gbLine.Visible = false`;
cột `Ma_cty`/`ma_ts` ẩn trong grid.

## 🔑 SP (`sysDAOInfo` table `FaDmTs`)

| SP | Param | Vai trò |
|---|---:|---|
| `asFaGetDMTS` | 3 (`@pMa_cty, @pMa_ts, @pStruct`) | đọc → **cty 001 = 0 dòng, cty 002 = 1 dòng** (TS001, 60 cột) |
| `asFaInsDMTS` | **56** (`pMa_cty, pMa_ts, pTen_ts, pDvt, pSo_luong, pNha_cc, pNuoc_sx, pNam_sx, pNgay_dvsd, pCong_suat, pMa_bpsd, pma_spct, pma_phi, pTk_ts, pTk_kh, pTk_cp, pma_nhts1, pma_nhts2, pma_nhts3, pMa_tg_ts, pSo_ct, pNgay_ct, pNgay_tang, pMa_giam_ts, pNgay_giam, pNgay_gt_cl, pNgay_bdkh, pNgay_tkh, pNgay_Dc, pLd_Dc, pTinh_kh, pSt_kh, pTl_kh, pNg_gia_n1..n4, pT_ng_gia, pGt_kh_n1..n4, pT_gt_kh, pGt_cl_n1..n4, pT_gt_cl, pKh_th_n1..n4, pT_kh_th, pSua_kh, pCUser, pRet`) | thêm |
| `asFaUpdDMTS` | 56 (dùng `pLUser` thay `pCUser`) | sửa |
| `asFaDelDMTS` | 3 (`pMa_cty, pMa_ts, pRet`) | xoá — SP xoá cả `FaDmTs1`, `FaDmLk`, `FaDtSd` (is_dmts=1) |

## Dữ liệu thật (cty 002) — **1 dòng**

`TS001 / mặt bằng showroom / cái / 1 / VietNam / 2020 / ngay_dvsd=2020-03-02 /
ma_bpsd=BPBH / tk_ts=2112 / tk_kh=2141 / tk_cp=6414 / ma_nhts1=2111 /
ma_nhts2=TSTN / ma_tg_ts=TMM / tinh_kh=1 / st_kh=60 / tl_kh=0.016 /
ng_gia_n1=1.100.000.000 / t_ng_gia=1.100.000.000 / gt_cl_n1=1.100.000.000 /
kh_th_n1=18.333.333 / cuser=TRANTHIOANH`.
cty 001 = **0 dòng**.

## 🐛 3 wrapper bug đã fix (laravel-simba) — `pRet` OUTPUT

| Wrapper | Bug | Fix |
|---|---|---|
| `AsFaInsDMTS` | thiếu `pRet` output | thêm `pRet` output |
| `AsFaUpdDMTS` | thiếu `pRet` output | thêm `pRet` output |
| `AsFaDelDMTS` | thiếu `pRet` output | thêm `pRet` output |

## Đã làm

1. `Fa\Vch\FadmtsEdit` — component create/edit/delete:
   - `mount(?string $id)` — edit: `asFaGetDMTS` theo `ma_ts` (36 field nạp)
   - `submit` — `AsFaInsDMTS` (create, `pCUser`) / `AsFaUpdDMTS` (edit, `pLUser`)
   - `deleteRecord` — `AsFaDelDMTS`
   - 36 field form (Mã TS, Tên TS, ĐVT, SL, NCC, Nước SX, Năm SX, Ngày SD,
     Công suất, BPSD, SPCT, Phí, TK TS/KH/CP, nhóm TS 1/2/3, mã TGTS, số CT,
     ngày CT/tăng/BĐKH/GTCL/ĐC, lý do ĐC, tính KH, số tháng KH, tỷ lệ KH,
     nguyên giá, tổng NG, GTCL, tổng GTCL, KH tháng, sửa KH)
2. View `fa/vch/fadmts-edit.blade.php` — 36 field + Nhận/Xoá/Huỷ bỏ
3. View `fa/vch/fadmts.blade.php` — thêm **Mới** (link create) + cột Sửa/Xoá; colspan 10→11
4. Cập nhật task doc 473 + task doc 591 mới

## Bằng chứng verify browser thật (2026-12-28, **cty 002**) — **3 route**

```
/hethong/company → Chọn đơn vị → 002 (DUCTN)
/simba/fa/vch/fadmts                            → 200
  headers: # | Mã TS | Tên tài sản | ĐVT | Số lượng | Nước SX | Năm SX | Ngày SD |
           Bộ phận SD | TK TS   (10 cột)
  rows: 1 (first: 1 | TS001 | mặt bằng showroom | cái | 1)
  btns: ["Mới","Sửa","Xoá"]
/simba/fa/vch/fadmts/create                     → 200
  heading: "Thêm tài sản cố định"
  labels: Mã tài sản, Tên tài sản, ĐVT, Số lượng, Nhà cung cấp, Nước sản xuất,
          Năm sản xuất, Ngày đưa vào sử dụng, Công suất, Bộ phận sử dụng, Mã SPCT,
          Mã phí
/simba/fa/vch/fadmts/TS001/edit                 → 200
  heading: "Sửa tài sản cố định"
  values: TS001 | mặt bằng showroom | cái | 1 | | VietNam | 2020 | 2020-03-02 |
          | BPBH
  err: null, btns: ["Nhận","Xoá","Huỷ bỏ"]
```

## Ghi chú

- **Không ghi thật DB production** — chỉ mở form create/edit, không bấm Nhận/Xoá.
- cty 001 = 0 dòng → dòng "Không có tài sản cố định nào."; dữ liệu thật ở cty 002.
- Đây là **danh mục tài sản cố định (FaDmTs)** — KHÔNG phải "Sổ tài sản cố định"
  theo nghĩa báo cáo; SP `asFaDelDMTS` xoá lan `FaDmTs1`/`FaDmLk`/`FaDtSd`.
- Còn thiếu so với DLL: các ô `pMa_giam_ts`, `pNgay_giam`, `pNgay_tkh` (chưa bind
  vì form gốc có nút giảm TS riêng).
