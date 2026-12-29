# Task 597: GL1 — Thêm hộp **Tìm kiếm** nâng cao cho Phiếu kế toán

## Nhóm: GL — phiếu kế toán (menu 02.10.02)

## Mục tiêu
Ảnh SimbaERP `glvchgl1-tim-kiem.webp` có hộp **Tìm kiếm** (2 nhóm: Thông tin chung
+ Thông tin chi tiết). Portal trước đây chỉ có 1 ô tìm kiếm số CT → bổ sung
đủ **11 tiêu chí** theo `frmGlVchGL1Find : frmVoucherFind`.

## Trạng thái

- **Status:** DONE (2026-12-28) — `Gl\Vch\Glvchgl1` thêm panel filter 11 field +
- **API docs:** [api/467.md](../api/467.md) — Tìm kiếm nâng cao 11 tiêu chí (GET list params) (2026-12-28)
  `toggleFilter/applyFilter/clearFilter/hasFilter`; verify browser thật

## 🔑 Ảnh SimbaERP (`glvchgl1-tim-kiem.webp`)

**Thông tin chung**: Chứng từ ngày (01/01/2026 → 31/12/2026), Chứng từ số
(từ … đến số), Số tiền từ (`0` đến `0`).
**Thông tin chi tiết**: Mã khách hàng, Tài khoản, Mã bộ phận, Mã phí,
Mã hợp đồng, Mã SPCT, Mã lô, Diễn giải.
Nút: **Nhận · Quay ra** (Portal: Nhận / Xoá điều kiện / Đóng).

## 🔑 Bằng chứng DLL

`GLVchGL1.dll/AsiaErp.UserInterface/frmGlVchGL1Find.cs`:
`public class frmGlVchGL1Find : frmVoucherFind` — control: `txtMa_Kh`
("Mã khách hàng"), `txtTk` ("Tài khoản" / `LookupCodeName = "TK"`), `txtMa_Bp`
("Mã bộ phận"), `txtMa_Phi` ("Mã phí"), `txtMa_Hd` ("Mã hợp đồng"), `txtMa_Spct`
("Mã SPCT"), `txtma_lo` ("Mã lô"), `txtDien_giai` ("Diễn giải").
`Framework.dll/frmVoucherFind`: `and <field> like N'..%'`; `dien_giai` dùng `%..%`;
`txtSo_tien` mặc định `.Tag = "t_tt_nt"`.

## 🔑 SP (`sysDAOInfo` table `GLPH1` + `GLCT1`)

`asGLFilt1` (pKeyPh, pKeyCt):
`where stt_rec in (select stt_rec from GlCt1 where @pKeyct and stt_rec in
(select stt_rec from GlPh1 where @pKeyPh))` → **`pKeyCt` lọc trên GLCT1**,
`pKeyPh` lọc trên GLPH1. Điều kiện chi tiết (`ma_kh, tk, ma_bp, ma_phi, ma_hd,
ma_spct, ma_lo, dien_giai`) đưa vào `pKeyCt`; điều kiện ngày/số/số tiền vào
`pKeyPh` → **đúng semantics SP**.

## 🔑 Dữ liệu thật (cty 001)

**GLPH1 (GL1) = 29 dòng** (2016-10-08 → 2017-06-30); **GLCT1 = 58 dòng**.

## Đã làm

1. `Gl\Vch\Glvchgl1` — thêm 11 property + 4 method `toggleFilter/applyFilter/clearFilter/hasFilter`;
   `render()`: `$keyPh` thêm `ngay_ct` (từ/đến), `so_ct` (between/>=/<=), `t_tt_nt`
   (từ/đến); `$keyCt` thêm `ma_kh`, `tk`, `ma_bp`, `ma_phi`, `ma_hd`, `ma_spct`,
   `ma_lo` (like đầu chuỗi) + `dien_giai` (like `%..%`); helper `sqlStr()`/`sqlDate()`
2. View `gl/vch/glvchgl1.blade.php` — nút **Tìm kiếm** + panel 11 field chia 2 nhóm
   + **Nhận / Xoá điều kiện / Đóng**
3. Cập nhật task doc 467 + task doc 597 mới

## Bằng chứng verify browser thật (2026-12-28, cty 001)

```
/simba/gl/vch/glvchgl1 → 200
  before: rows 31, total "29", hasFilterBtn true
  click "Tìm kiếm" → panel mở
  labels: Chứng từ ngày, Chứng từ số, Số tiền từ, Mã khách hàng, Tài khoản,
          Mã bộ phận, Mã phí, Mã hợp đồng, Mã SPCT, Mã lô, Diễn giải
  buttons: ["Tìm kiếm","Đóng","Nhận","Xoá điều kiện"]
  nhập ngày từ 2017-06-01 → Nhận → total 29 → 5, panel đóng (panelClosed true)
```

## Ghi chú

- **Không ghi thật DB** — chỉ đọc/lọc danh sách.
- ⚠️ Lưu ý `asGLFilt1`: nếu đưa điều kiện chi tiết vào `pKeyPh` thì SP **không lỗi**
  nhưng sai semantics → đã đưa vào `pKeyCt`.
- Còn thiếu so với DLL: nút lookup danh mục (`LookupCodeName`).
