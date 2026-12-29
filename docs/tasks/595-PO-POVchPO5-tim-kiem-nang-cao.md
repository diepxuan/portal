# Task 595: PO5 — Thêm hộp **Tìm kiếm** nâng cao cho Phiếu xuất trả lại

## Nhóm: PO — phiếu xuất trả lại (menu 10.10.23)

## Mục tiêu
Ảnh SimbaERP `po5-tim-kiem.webp` có hộp **Tìm kiếm** (2 nhóm: Thông tin chung +
Thông tin chi tiết). Portal trước đây chỉ có ô "Mã NCC" + ô tìm kiếm cơ bản →
bổ sung đủ **15 tiêu chí** theo `frmPOVchPO5Find : frmVoucherFind`.

## Trạng thái

- **Status:** DONE (2026-12-28) — `Povchpo5` thêm panel filter 15 field +
- **API docs:** [api/464.md](../api/464.md) — Tìm kiếm nâng cao 15 tiêu chí (GET list params) (2026-12-28)
  `toggleFilter/applyFilter/clearFilter/hasFilter`; verify browser thật

## 🔑 Bằng chứng DLL

`POVchPO5.dll/AsiaErp.UserInterface/frmPOVchPO5Find.cs`:
`public class frmPOVchPO5Find : frmVoucherFind` — 2 group:
- **`gbPh`** (Thông tin chung): `txtMa_Httt`, `txtNguoi_Gd`, `txtMa_Kh`,
  `txtDien_giai` (+ `Ngay_Ct1/2`, `So_Ct1/2`, `So_tien1/2`)
- **`gbCt`** (Thông tin chi tiết): `txtMa_Lo`, `txtMa_Bp`, `txtMa_SPCT`,
  `txtMa_Phi`, `txtMa_Hd`, `txtMa_vt`, `txtMa_Kho`, `txtTk_vt`
- `txtMa_Lo` có `.Tag = "MA_LO"` (dòng 1273).
- `Framework.dll/frmVoucherFind`: `and <field> like N'..%'`; `dien_giai`/`nguoi_gd`
  dùng `%..%`; `txtSo_tien` mặc định `.Tag = "t_tt_nt"`.

## 🔑 Dữ liệu thật (cty 001)

**POPH5 = 26 dòng** (2017-01-01 → 2024-11-01); **POCT5 = 106 dòng**;
`POPH5` 36 cột, `POCT5` 47 cột.

## Đã làm

1. `Po\Vch\Povchpo5` — thêm 15 property + 4 method `toggleFilter/applyFilter/clearFilter/hasFilter`;
   `render()`: thêm điều kiện vào `$keyPh` (`ngay_ct`, `so_ct`, `t_tt_nt`,
   `ma_httt`, `nguoi_gd`, `dien_giai`, `ma_kh`) và vào `$keyCt` (POCT5: `ma_kho`,
   `ma_vt`, `tk_vt`, `ma_lo`, `ma_hd`, `ma_bp`, `ma_spct`, `ma_phi`); helper
   `sqlStr()`/`sqlDate()`
2. View `po/vch/povchpo5.blade.php` — nút **Tìm kiếm** + panel 15 field chia 2 nhóm
   + **Nhận / Xoá điều kiện / Đóng**
3. Cập nhật task doc 464 + task doc 595 mới

## Bằng chứng verify browser thật (2026-12-28, cty 001)

```
/simba/po/vch/povchpo5 → 200
  before: rows 33, total "26", hasFilterBtn true
  click "Tìm kiếm" → panel mở
  labels: Chứng từ ngày, Chứng từ số, Số tiền từ, Mã khách hàng, Người giao dịch,
          Mã thanh toán, Diễn giải, Mã kho, Mã hàng, Tk vật tư, Mã lô, Hợp đồng,
          Bộ phận, Mã SPCT, Mã phí
  buttons: ["Tìm kiếm","Đóng","Nhận","Xoá điều kiện"]
  nhập ngày từ 2023-01-01 → Nhận → total 26 → 9, panel đóng (panelClosed true)
```

## Ghi chú

- **Không ghi thật DB** — chỉ đọc/lọc danh sách.
- PO5 không có tiêu chí "Số phiếu nhập" (khác PO4) — đúng theo DLL.
- Còn thiếu so với DLL: nút lookup danh mục (`LookupCodeName`).
