# Task 600: PO1 — Bổ sung lưới chi tiết đầy đủ theo ảnh SimbaERP

## Nhóm: PO — đơn đặt hàng mua (menu 10.10.05)

## Mục tiêu
Ảnh SimbaERP `po1-don-hang-mua.webp` có lưới chi tiết **16 cột**: Mã hàng, Tên hàng,
Đvt, **Kho**, **Vị trí**, **Tồn**, Số lượng, **Đơn giá VND**, **Thành tiền VND**,
**%VAT**, **VAT VND**, **Bộ phận**, **Phí**, **SPCT**, **Lô**, **Hợp đồng**.
Portal (task 065) mới hiển thị 7 cột → bổ sung 9 cột.

## Trạng thái

- **Status:** DONE (2026-12-28) — `Povchpo1` map thêm 11 field, view lưới chi tiết
- **API docs:** [api/065.md](../api/065.md) — detail join Indmvt `ton_kho` + 17 cột (2026-12-28)
  17 cột (16 ảnh + #); verify browser thật

## 🔑 Bằng chứng SP `asPOGetCT1`

Output: `ma_cty, stt_rec, stt_rec0, stt_rec_pdn, stt_rec0_pdn, so_pdn, ma_vt,
ten_vt, ton_kho (từ Indmvt), tk_vt, tk_thue, so_luong, dvt, so_luong_qd,
gia_nt0, gia0, tien_nt0, tien0, ts_gtgt, thue_gtgt_nt, thue_gtgt, tt_nt, tt,
sl_nhap, sl_nhap_qd, ton, ton_all, ton_mua, ton_mua_all, ton_ban, ton_ban_all,
ma_kho, ten_kho, dia_chi, ma_vitri, ten_vitri, ma_lo, ten_lo, ma_bp, ten_bp,
ma_hd, ten_hd, ma_phi, ten_phi, ma_spct, ten_spct`.
→ **đủ 16 cột ảnh**.

⚠️ Wrapper `AsPOGetCt1::call()` **vẫn lỗi** `$paramObj` chưa khởi tạo trong
`call()` (bug task 584, đã fix ở PR #777 chưa merge). Vì vậy component đọc bảng
`POCT1` + `LEFT JOIN Indmvt` (lấy `ton_kho`) bằng DB facade — đúng nguồn SP target.

## Dữ liệu thật (cty 001)

`POPH1` 1 đơn (`001wPO10000013868210`, 3 dòng list); `POCT1` 2 dòng chi tiết:
dòng 1 `ma_vt=EBM2022EST20035, ten_vt="Chăn bốn mùa EST20035 200x220", dvt=Cái,
ma_kho=KCC, ma_vitri="", so_luong=2, gia0=0, tien0=0, ts_gtgt=0, thue_gtgt=0`,
`ton_kho` từ `Indmvt` = 1 (theo ảnh cột Tồn).

## Đã làm

1. `Po\Vch\Povchpo1` — map chi tiết thêm `ma_kho, ma_vitri, ton_kho` (join `Indmvt`),
   `gia0, ts_gtgt, thue_gtgt, ma_bp, ma_phi, ma_spct, ma_lo, ma_hd`
2. View `po/vch/povchpo1.blade.php` — lưới chi tiết **7 → 17 cột** (16 cột ảnh + #),
   colspan empty 7 → 17
3. Cập nhật task doc 080 + task doc 600 mới

## Bằng chứng verify browser thật (2026-12-28, cty 001)

```
/simba/po/vch/povchpo1 → 200
  mainHeaders: # | Số CT | Ngày CT | Mã NCC | Người GD | Diễn giải | Tổng tiền |
               Tổng thuế | TT
  detailHeaders (17): # | Mã hàng | Tên hàng | Đvt | Kho | Vị trí | Tồn | Số lượng |
               Đơn giá VND | Thành tiền VND | %VAT | VAT VND | Bộ phận | Phí |
               SPCT | Lô | Hợp đồng
  detailRow: 1 | EBM2022EST20035 | Chăn bốn mùa EST20035 200x220 | Cái | KCC |
             | 1 | 2.0000 | 0.00 | 0.00 | .0000 | 0.00 | | | | |
```

## Ghi chú

- **Không ghi thật DB** — chỉ đọc.
- `nikov`/`ton_kho` lấy từ `Indmvt` (đúng như SP `asPOGetCT1` join).
- ⚠️ `AsPOGetCt1` wrapper (bug `$paramObj`, PR #777 task 584) chưa merge nên chưa
  gọi SP được → dùng DB facade như task 065; khi PR #777 merge chuyển sang wrapper.
- `ton`/`ton_all`/`ton_mua` của SP là `CAST(0 AS DECIMAL)` (không dùng).
