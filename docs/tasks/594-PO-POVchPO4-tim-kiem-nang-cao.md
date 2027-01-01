# Task 594: PO4 — Thêm hộp **Tìm kiếm** nâng cao cho Phiếu chi phí mua hàng

## Nhóm: PO — phiếu chi phí mua hàng (menu 10.10.20)

## Mục tiêu
Ảnh SimbaERP `po4-tim-kiem.webp` có hộp **Tìm kiếm** (2 nhóm: Thông tin chung +
Thông tin chi tiết). Portal trước đây chỉ có ô "Mã NCC" + ô tìm kiếm cơ bản →
bổ sung đủ **16 tiêu chí** theo `frmPOVchPO4Find : frmVoucherFind`.

## Trạng thái

- **Status:** DONE (2026-12-28) — `Povchpo4` thêm panel filter 16 field +
- **API docs:** [api/463.md](../api/463.md) — Tìm kiếm nâng cao 16 tiêu chí (GET list params) (2026-12-28)
  `toggleFilter/applyFilter/clearFilter/hasFilter`; verify browser thật

## 🔑 Bằng chứng DLL

`POVchPO4.dll/AsiaErp.UserInterface/frmPOVchPO4Find.cs`:
`public class frmPOVchPO4Find : frmVoucherFind` — 2 group:
- **`gbPh`** (Thông tin chung): `txtMa_Httt`, `txtNguoi_Gd`, `txtMa_Kh`,
  `txtDien_giai` (+ `Ngay_Ct1/2`, `So_Ct1/2`, `So_tien1/2`, `t_tt_nt`)
- **`gbCt`** (Thông tin chi tiết): `txtMa_Kho`, `txtMa_vt`, `txtTk_vt`,
  `txtMa_Lo` (`.Tag = "MA_LO"`), `txtMa_Hd`, `txtSo_pn`, `txtMa_Bp`,
  `txtMa_SPCT`, `txtMa_Phi`
- `Framework.dll/frmVoucherFind`: `and <field> like N'..%'`; 2 field `dien_giai`/
  `nguoi_gd` dùng `%..%`; `txtSo_tien` mặc định `.Tag = "t_tt_nt"`
  (dòng 79625 Framework.decompiled.cs).

## 🔑 Dữ liệu thật (cty 001)

**POPH4 = 40 dòng** (2016-10-01 → 2022-08-07). `POCT4` 44 cột
(`ma_kho, ma_vt, tk_vt, ma_lo, ma_hd, so_pn, ma_bp, ma_spct, ma_phi` + `ma_kh`).
`asPOFilt4` lọc bằng `a.stt_rec in (select stt_rec from POCT4 where @pKeyCt
and a.stt_rec in (select stt_rec from POPH4 where @pKeyPh))` → `pKeyCt` là điều
kiện trên **POCT4**, `pKeyPh` trên **POPH4**.

## Đã làm

1. `Po\Vch\Povchpo4` — thêm 16 property + 4 method:
   - `toggleFilter()`, `applyFilter()`, `clearFilter()`, `hasFilter()`
   - `render()`: thêm điều kiện vào `$keyPh` (`ngay_ct`, `so_ct`, `t_tt_nt`,
     `ma_httt`, `nguoi_gd`, `dien_giai`) và vào `$keyCt` (POCT4: `ma_kho`,
     `ma_vt`, `tk_vt`, `ma_lo`, `ma_hd`, `so_pn`, `ma_bp`, `ma_spct`, `ma_phi`)
   - thêm `sqlStr()` / `sqlDate()` helper chống injection
2. View `po/vch/povchpo4.blade.php` — nút **Tìm kiếm** + panel 16 field chia 2 nhóm
   + **Nhận / Xoá điều kiện / Đóng**
3. Cập nhật task doc 463 + task doc 594 mới

## Bằng chứng verify browser thật (2026-12-28, cty 001)

```
/simba/po/vch/povchpo4 → 200
  before: rows 44, total "40", hasFilterBtn true
  click "Tìm kiếm" → panel mở
  labels: Chứng từ ngày, Chứng từ số, Số tiền từ, Mã khách hàng, Người giao dịch,
          Mã thanh toán, Diễn giải, Mã kho, Mã hàng, Tk vật tư, Mã lô, Hợp đồng,
          Số phiếu nhập, Bộ phận, Mã SPCT, Mã phí
  buttons: ["Tìm kiếm","Đóng","Nhận","Xoá điều kiện"]
  nhập ngày từ 2022-01-01 → Nhận → total 40 → 17, panel đóng (panelClosed true)
```

## Ghi chú

- **Không ghi thật DB** — chỉ đọc/lọc danh sách.
- `POPH4` chỉ có dữ liệu 2016→2022 nên lọc `>= 2026` cho 0 dòng (kiểm chứng: 0).
- Còn thiếu so với DLL: nút lookup chọn nhanh danh mục (`AsTextBox`)
  (`LookupCodeName`) + nhóm đối tượng `frmPOVchPO4FindPO2PO3PO7`.
