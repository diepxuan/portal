# Task 598: IN3 — Thêm hộp **Tìm kiếm** nâng cao cho Phiếu xuất điều chuyển kho

## Nhóm: IN — phiếu xuất điều chuyển kho (menu 14.10.08)

## Mục tiêu
Ảnh SimbaERP `in3-tim-kiem.webp` có hộp **Tìm kiếm** (2 nhóm: Thông tin chung +
Thông tin chi tiết). Portal trước đây chỉ có ô "Mã đối tượng" + ô tìm kiếm cơ bản
→ bổ sung đủ **17 tiêu chí** theo `frmInVchIN3Find : frmVoucherFind`.

## Trạng thái

- **Status:** DONE (2026-12-28) — `Invchin3` thêm panel filter 17 field +
- **API docs:** [api/466.md](../api/466.md) — Tìm kiếm nâng cao 17 tiêu chí (GET list params) (2026-12-28)
  `toggleFilter/applyFilter/clearFilter/hasFilter`; verify browser thật

## 🔑 Ảnh SimbaERP (`in3-tim-kiem.webp`)

**Thông tin chung**: Chứng từ ngày (01/01/2026 → 31/01/2026), Chứng từ số,
Số tiền từ/đến, **Loại phiếu xuất** (combo), Mã khách hàng, Người giao dịch,
Diễn giải.
**Thông tin chi tiết**: Mã kho xuất, Mã kho nhập, Mã lô, Mã vật tư, **TK nợ**,
**TK có**, Mã hợp đồng, Mã bộ phận, Mã phí, Mã SPCT.
Nút: **Nhận · Quay ra** (Portal: Nhận / Xoá điều kiện / Đóng).

## 🔑 Bằng chứng DLL

`INVchIN3.dll/.../frmInVchIN3Find.cs`:
`public class frmInVchIN3Find : frmVoucherFind`:
- `gbPh`: `cboMa_gd` (**Loại phiếu xuất** — datasource `GetDmMagd(voucher_code)`,
  `ValueMember=ma_gd`), `txtNguoi_Gd`, `txtMa_Kh`, `txtDien_giai` (+ ngày/số/số tiền)
- `gbCt`: `txtMa_KhoX` (Mã kho xuất), `txtMa_KhoN` (Mã kho nhập), `txtMaLo`
  (Mã lô, `.Tag = "MA_LO"` dòng 1190), `txtMa_vt` (Mã vật tư), `txtTk_co`
  (**TK có** → `tk_vt`), `txtTk_vt` (**TK nợ** → `tk_no` — chú ý label DLL bị
  đổi tên: `txtTk_co` có label "TK có", `txtTk_vt` label "TK nợ"), `txtMa_Hd`,
  `txtMa_Bp`, `txtMa_Phi`, `txtMa_Spct`
- ⚠️ **Tag khác các màn khác**: `((Control)txtSo_tien1).Tag = "t_tien_nt"`
  (dòng 989) — không phải `t_tt_nt`.
- `Framework.dll/frmVoucherFind`: `and <field> like N'..%'`; `dien_giai`/`nguoi_gd`
  dùng `%..%`.

## 🔑 SP `asINFilt3` — semantics

`where stt_rec in (select stt_rec from InCT3 where @pKeyct and stt_rec in
(select stt_rec from InPH3 where @pKeyPh))` → **`pKeyCt` lọc trên INCT3**,
`pKeyPh` lọc trên **INPH3**.
INCT3 có: `ma_khon, ma_khox, ma_lo, ma_vt, tk_no, tk_vt, ma_hd, ma_bp, ma_phi,
ma_spct` (đủ 10 tiêu chí chi tiết).

## Dữ liệu thật (cty 001)

**INPH3 (IN3) = 22.940 dòng** (2016-09-30 → 2026-12-28); **INCT3 = 715.168 dòng**;
lọc `ngay_ct >= 2026-12-01` → **136 dòng**.

## Đã làm

1. `In\Vch\Invchin3` — thêm 19 property + 4 method `toggleFilter/applyFilter/clearFilter/hasFilter`;
   `render()`: `$keyPh` thêm `ngay_ct`, `so_ct`, `t_tien_nt` (theo Tag DLL),
   `ma_gd` (Loại phiếu xuất), `nguoi_gd`, `dien_giai`, `ma_kh`; `$keyCt` thêm
   `ma_khox`, `ma_khon`, `ma_lo`, `ma_vt`, `tk_no`, `tk_vt`, `ma_hd`, `ma_bp`,
   `ma_phi`, `ma_spct`; helper `sqlStr()`/`sqlDate()`
2. View `in/vch/invchin3.blade.php` — nút **Tìm kiếm** + panel 17 field chia 2 nhóm
   + **Nhận / Xoá điều kiện / Đóng**
3. Cập nhật task doc 466 + task doc 598 mới

## Bằng chứng verify browser thật (2026-12-28, cty 001)

```
/simba/in/vch/invchin3 → 200 (tải 22-38s vì 22.940 dòng)
  before: rows 329 (cap), total "22934", hasFilterBtn true
  click "Tìm kiếm" → panel mở (poll tới 90s vì Livewire round-trip nặng)
  labels: Chứng từ ngày, Chứng từ số, Số tiền từ, Loại phiếu xuất, Mã khách hàng,
          Người giao dịch, Diễn giải, Mã kho xuất, Mã kho nhập, Mã lô, Mã vật tư,
          TK nợ, TK có, Mã hợp đồng, Mã bộ phận, Mã phí, Mã SPCT
  buttons: ["Tìm kiếm","Đóng","Nhận","Xoá điều kiện"]
  nhập ngày từ 2026-12-01 → Nhận → total 22934 → 136, panel đóng (panelClosed true)
```

## Ghi chú

- **Không ghi thật DB** — chỉ đọc/lọc danh sách.
- ⚠️ **Tag số tiền = `t_tien_nt`** (khác PO4/PO5/SO4/GL1 dùng `t_tt_nt`) — theo
  DLL dòng 989.
- ⚠️ **Tên control DLL bị đổi**: `txtTk_co` mang label "TK có" → map `tk_vt`;
  `txtTk_vt` mang label "TK nợ" → map `tk_no` (đã đối chiếu ảnh + DLL).
- ⚠️ Màn IN3 rất chậm (22.940 dòng) → panel filter cần poll lâu; task 590 (PR #783)
  đang cap 300 dòng nhưng chưa merge.
