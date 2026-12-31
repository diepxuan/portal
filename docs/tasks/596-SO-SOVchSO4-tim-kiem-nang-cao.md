# Task 596: SO4 — Thêm hộp **Tìm kiếm** nâng cao cho Phiếu nhập hàng bán bị trả lại

## Nhóm: SO — phiếu nhập hàng bán bị trả lại (menu 06.10.11)

## Mục tiêu
Ảnh SimbaERP `so4-tim-kiem.webp` có hộp **Tìm kiếm** (2 nhóm: Thông tin chung +
Thông tin chi tiết). Portal trước đây chỉ có ô "Mã KH" + ô tìm kiếm cơ bản →
bổ sung đủ **16 tiêu chí** theo `frmSoVchSO4Find : frmVoucherFind`.

## Trạng thái

- **Status:** DONE (2026-12-28) — `Sovchso4` thêm panel filter 16 field +
- **API docs:** [api/465.md](../api/465.md) — Tìm kiếm nâng cao 16 tiêu chí (GET list params) (2026-12-28)
  `toggleFilter/applyFilter/clearFilter/hasFilter`; verify browser thật

## 🔑 Bằng chứng DLL

`SOVchSO4.dll/AsiaErp.UserInterface/frmSoVchSO4Find.cs`:
`public class frmSoVchSO4Find : frmVoucherFind` — 2 group:
- **`gbPh`** (Thông tin chung): `txtMa_Httt`, `txtNguoi_Gd`, `txtMa_Kh`,
  `txtDien_giai` (+ `Ngay_Ct1/2`, `So_Ct1/2`, `So_tien1/2`)
- **`gbCt`** (Thông tin chi tiết): `txtMa_Lo` (`.Tag = "MA_LO"`, dòng 1449),
  `txtTk_tl`, `txtTk_gv`, `txtMa_Nvkd`, `txtMa_vt`, `txtMa_Hd`, `txtMa_Kho`,
  `txtTk_vt`, `txtMa_Bp`
- `Framework.dll/frmVoucherFind`: `and <field> like N'..%'`; `dien_giai`/`nguoi_gd`
  dùng `%..%`; `txtSo_tien` mặc định `.Tag = "t_tt_nt"`.

## 🔑 Dữ liệu thật (cty 001)

**SOPH4 (SO4) = 4.130 dòng** (2016-10-01 → 2026-12-13); **SOCT4 = 6.186 dòng**;
`SOPH4` 60 cột, `SOCT4` 46 cột (có `tk_tl, tk_gv, ma_nvkd, tk_vt, ma_lo, ma_bp`).

## Đã làm

1. `So\Vch\Sovchso4` — thêm 16 property + 4 method `toggleFilter/applyFilter/clearFilter/hasFilter`;
   `render()`: thêm điều kiện vào `$keyPh` (`ngay_ct`, `so_ct`, `t_tt_nt`,
   `ma_httt`, `nguoi_gd`, `dien_giai`, `ma_kh`) và vào `$keyCt` (SOCT4: `ma_lo`,
   `tk_tl`, `tk_gv`, `ma_nvkd`, `ma_vt`, `ma_hd`, `ma_kho`, `tk_vt`, `ma_bp`);
   helper `sqlStr()`/`sqlDate()`
2. View `so/vch/sovchso4.blade.php` — nút **Tìm kiếm** + panel 16 field chia 2 nhóm
   + **Nhận / Xoá điều kiện / Đóng**
3. Cập nhật task doc 465 + task doc 596 mới

## Bằng chứng verify browser thật (2026-12-28, cty 001)

```
/simba/so/vch/sovchso4 → 200
  before: total "4130", hasFilterBtn true
  click "Tìm kiếm" → panel mở
  labels: Chứng từ ngày, Chứng từ số, Số tiền từ, Mã khách hàng, Người giao dịch,
          Mã thanh toán, Diễn giải, Mã lô, Tk tỷ lệ, Tk giá vốn, Mã NVKD, Mã hàng,
          Hợp đồng, Mã kho, Tk vật tư, Bộ phận
  buttons: ["Tìm kiếm","Đóng","Nhận","Xoá điều kiện"]
  nhập ngày từ 2026-12-01 → Nhận → total 4130 → 6, panel đóng (panelClosed true)
```

## Ghi chú

- **Không ghi thật DB** — chỉ đọc/lọc danh sách.
- ⚠️ Trên `main` hiện list SO4 **chưa cap 300 dòng** (cap nằm ở PR #780 task 587 chưa
  merge) → browser thấy 4131 rows. PR này không đụng phần cap để tránh xung đột.
- Còn thiếu so với DLL: nút lookup danh mục (`LookupCodeName`).
