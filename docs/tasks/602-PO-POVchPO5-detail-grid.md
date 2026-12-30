# Task 602: PO5 — Bổ sung lưới chi tiết đầy đủ theo ảnh SimbaERP

## Nhóm: PO — phiếu xuất trả lại nhà cung cấp (menu 10.10.23)

## Mục tiêu
Ảnh SimbaERP `po5-phieu-xuat-tra-lai-ncc.webp` có lưới chi tiết **16 cột**:
Mã hàng, Tên hàng, Đvt, **Kho**, **Tồn**, Số lượng, **Đơn giá VND**,
**Thành tiền VND**, **%VAT**, **VAT VND**, **Lô**, **Hợp đồng**, **Bộ phận**,
**Phí**, **SPCT**, **Số PN**.
Portal (task 464) mới hiển thị 7 cột → bổ sung 9 cột.

## Trạng thái

- **Status:** DONE (2026-12-28) — `Povchpo5` map thêm 9 field (ton_kho bổ sung từ
- **API docs:** [api/464.md](../api/464.md) — detail ton_kho Indmvt + 17 cột (2026-12-28)
  `Indmvt`), view lưới chi tiết 17 cột (16 ảnh + #); verify browser thật

## 🔑 Bằng chứng SP `asPOGetCT5` + DLL

`asPOGetCt5` trả: `ma_vt, ten_vt, dvt, gia_ton, so_luong, gia, tien, ts_gtgt,
thue_gtgt, ma_lo, ma_hd, ma_bp, ma_phi, ma_spct, so_pn, so_hd, so_dh, ma_kho,
ten_kho, ma_vitri, ten_vitri, tk_vt, tk_thue`.
⚠️ SP **không trả `ton_kho`** (chỉ `ton` / `ton_all` = `CAST(0)` và `gia_ton`) →
đã bổ sung `ton_kho` từ bảng `Indmvt` (đúng nguồn PO1/PO4 dùng).

DLL `POVchPO5.dll/.../frmPOVchPO5.cs` DataPropertyName + HeaderText:
`ma_vt ("Mã hàng"), ten_vt ("Tên hàng"), dvt ("Đvt"), ma_kho ("Kho"),
ton ("Tồn"), so_luong ("Số lượng"), gia_nt ("Đơn giá"), tien_nt ("Thành tiền"),
ma_thue ("%VAT"), thue_gtgt_nt ("VAT"), gia ("Đơn giá VNĐ"), tien ("Tiền VNĐ"),
thue_gtgt ("VAT VND"), so_hd ("Số HĐ")`.

## Dữ liệu thật (cty 001)

**POPH5 = 26 dòng** (2017-01-01 → 2024-11-01); **POCT5 = 106 dòng**.
Dòng thật: `ma_vt=BGGSC16, ten_vt="Bộ ga gối phủ sochi cotton 16", dvt=Bộ,
ma_kho=K1, so_luong=10, gia=564820, tien=5648200, ts_gtgt=0, thue_gtgt=0`.
Bản ghi `001wPO50000000094000` có 5 dòng chi tiết (`ma_vt=CUNTB3M` 30.0000).

## Đã làm

1. `Po\Vch\Povchpo5` — map chi tiết thêm `ma_kho, ts_gtgt, ma_lo, ma_hd, ma_bp,
   ma_phi, ma_spct, so_pn`, `ton_kho` (bổ sung bằng `Indmvt` theo `ma_vt`)
2. View `po/vch/povchpo5.blade.php` — lưới chi tiết **7 → 17 cột** (16 cột ảnh + #),
   colspan empty 7 → 17
3. Cập nhật task doc 464 + task doc 602 mới

## Bằng chứng verify browser thật (2026-12-28, cty 001)

```
/simba/po/vch/povchpo5 → 200
  detailHeaders (17): # | Mã hàng | Tên hàng | Đvt | Kho | Tồn | Số lượng |
               Đơn giá VND | Thành tiền VND | %VAT | VAT VND | Lô | Hợp đồng |
               Bộ phận | Phí | SPCT | Số PN
  detailRow: 1 | BGGSC16 | Bộ ga gối phủ sochi cotton 16 | Bộ | K1 | 1 |
             10.0000 | 564,820.00 | 5,648,200.00 | .0000 | 0.00 | | | | | |
```

## Ghi chú

- **Không ghi thật DB** — chỉ đọc.
- ⚠️ `asPOGetCT5` **không có `ton_kho`** → đã join `Indmvt` (giống PO1/PO4).
- Ảnh còn tab **Hạch toán**, checkbox "Phiếu xuất giá đích danh", nút "Chọn HĐ" —
  chưa port (PO5 CRUD ở PR #779 task 586 chưa merge).
