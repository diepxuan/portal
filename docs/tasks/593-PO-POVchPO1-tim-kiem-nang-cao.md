# Task 593: PO1 — Thêm hộp **Tìm kiếm** nâng cao cho Đơn đặt hàng mua

## Nhóm: PO — đơn đặt hàng mua (menu 10.10.05)

## Mục tiêu
Ảnh SimbaERP `po1-tim-kiem.webp` có hộp **Tìm kiếm** (dialog) với 2 nhóm
"Thông tin chung" + "Thông tin chi tiết". Portal trước đây chỉ có 1 ô tìm kiếm
cơ bản → bổ sung đủ 13 tiêu chí theo `frmPOVchPO1Find : frmVoucherFind`.

## Trạng thái

- **Status:** DONE (2026-12-28) — `Povchpo1` thêm panel filter 13 field +
- **API docs:** [api/065.md](../api/065.md) — Tìm kiếm nâng cao 13 tiêu chí (GET list params) (2026-12-28)
  actions `toggleFilter/applyFilter/clearFilter`; verify browser thật

## 🔑 Ảnh SimbaERP (`po1-tim-kiem.webp`)

**Thông tin chung**: Chứng từ ngày (từ 01/12/2026 đến 31/12/2026), Chứng từ số
(từ … đến số), Số tiền từ (`0` đến `0`), Mã khách hàng, Người giao dịch, Diễn giải.
**Thông tin chi tiết**: Mã kho, Mã hàng, Hợp đồng, Bộ phận, Mã phí, Mã SPCT,
Số phiếu ĐN.
Nút: **Nhận · Quay ra** (Portal: Nhận / Xoá điều kiện / Đóng).

## 🔑 Bằng chứng DLL

`POVchPO1.dll/.../frmPOVchPO1Find.cs`:
`public class frmPOVchPO1Find : frmVoucherFind` — field `txtMa_Kh`, `txtNguoi_Gd`,
`txtMa_vt`, `txtMa_Hd`, `txtMa_Kho`, `txtDien_giai`, `txtSo_Pdn`, `txtMa_Bp`,
`txtMa_SPCT`, `txtMa_Phi` (mỗi `txt<Field>` → cột `<field>`).
`Framework.dll/frmVoucherFind` (thông tin chung):
- `Ngay_Ct` >= / <=  (txtNgay_Ct1/2)
- `So_Ct` between / >= / <=  (txtSo_Ct1/2)
- `{Tag}` between / >= / <= (txtSo_tien1/2) — mặc định **`t_tt_nt`** (Framework.dll: `txtSo_tien1.Tag = "t_tt_nt"`), PO1 không override
- generic: `and <field> like N'%..%'` nếu tên chứa `dien_giai`/`nguoi_gd`, còn lại
  `like N'..%'` (lọc đầu chuỗi) → **ĐÚNG như code Portal**
- `Thông tin chi tiết`: `<field> like N'..%'` trên bảng chi tiết → Portal dùng
  `exists (select 1 from POCT1 where ...)`.

## 🔑 Dữ liệu thật (cty 001)

`POPH1` **1-3 dòng** (PO1 3 đơn). `POCT1` 2+ dòng/đơn. `POPH1` 33 cột;
`POCT1` 31 cột (`ma_kho, ma_vt, ma_hd, ma_bp, ma_phi, ma_spct, so_pdn` — đủ cho
7 tiêu chí "Thông tin chi tiết").

## Đã làm

1. `Po\Vch\Povchpo1` — thêm 16 property filter + 3 method:
   - `toggleFilter()`, `applyFilter()`, `clearFilter()`, `hasFilter()`
   - `render()` dựng query: `ngay_ct`, `so_ct`, `t_tt_nt` (between/>=/<=),
     `ma_kh`/`nguoi_gd`/`dien_giai` (like), 7 tiêu chí chi tiết bằng `whereExists`
     trên `POCT1`
2. View `po/vch/povchpo1.blade.php` — nút **Tìm kiếm** (mở/đóng panel) + panel
   13 field chia 2 nhóm + nút **Nhận / Xoá điều kiện / Đóng**
3. Cập nhật task doc 080 + task doc 593 mới

## Bằng chứng verify browser thật (2026-12-28, cty 001)

```
/simba/po/vch/povchpo1 → 200
  before: rows 3, hasFilterBtn true, hasPanel false
  click "Tìm kiếm" → panel mở
  labels: Chứng từ ngày, Chứng từ số, Số tiền từ, Mã khách hàng,
          Người giao dịch, Diễn giải, Mã kho, Mã hàng, Hợp đồng, Bộ phận,
          Mã phí, Mã SPCT, Số phiếu ĐN
  buttons: ["Tìm kiếm","Đóng","Nhận","Xoá điều kiện"]
  nhập Mã hàng = EBM → Nhận → total 3 → 1
```

## Ghi chú

- **Không ghi thật DB** — chỉ đọc/lọc danh sách.
- Cùng pattern `frmVoucherFind` sẽ áp cho PO4/PO5/SO4/GL1/IN3 (`<X>-tim-kiem.webp`
  đã có ảnh) ở các task sau.
- Cột lọc số tiền là `t_tt_nt` (tag mặc định `txtSo_tien1` trong Framework.dll); `POPH1` có cột `t_tt_nt`.
