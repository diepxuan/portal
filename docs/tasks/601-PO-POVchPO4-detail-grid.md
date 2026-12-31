# Task 601: PO4 — Bổ sung lưới chi tiết đầy đủ theo ảnh SimbaERP

## Nhóm: PO — phiếu chi phí mua hàng (menu 10.10.20)

## Mục tiêu
Ảnh SimbaERP `po4-phieu-chi-phi-mua-hang.webp` có lưới chi tiết **14 cột**:
Mã hàng, Tên hàng, Đvt, **Kho**, Số lượng, **Mã NT**, Thành tiền, Chi phí VND,
**Lô**, **Hợp đồng**, **Bộ phận**, **Phí**, **SPCT**, **Số PN**.
Portal (task 463) mới hiển thị 7 cột → bổ sung 7 cột.

## Trạng thái

- **Status:** DONE (2026-12-28) — `Povchpo4` map thêm 7 field, view lưới chi tiết
- **API docs:** [api/463.md](../api/463.md) — DetailResource bổ sung 9 field lưới 15 cột (2026-12-28)
  15 cột (14 ảnh + #); verify browser thật

## 🔑 Bằng chứng SP `asPOGetCT4` + DLL

Output `asPOGetCt4`: `ma_vt, ten_vt, dvt, ma_kho, ten_kho, ma_vitri, ten_vitri,
ma_lo, ten_lo, ma_bp, ten_bp, ma_hd, ten_hd, ma_phi, ten_phi, ma_spct, ten_spct,
so_luong, ma_nt, tien_nt0, tien0, cp_nt, cp, ts_gtgt, thue_gtgt, tt, so_pn,
so_dh, so_pdn`, và `ton_kho` (từ `Indmvt`).

DLL `POVchPO4.dll/.../frmPOVchPO4.cs` DataPropertyName: `ma_vt, ten_vt, dvt,
ma_kho, so_luong, ma_nt, tien_nt0, cp_nt, tien0, cp, so_pn` + tab Chi phí
(`ma_cp, ten_cp, tien_cp_nt, ts_gtgt, thue_gtgt, tt, ma_bp, ma_phi, ma_spct,
ma_lo`).

## Dữ liệu thật (cty 001)

**POPH4 = 40 dòng**; `POCT4` 44 cột. Dòng chi tiết thật (đơn
`001wPO40000013779663`): `ma_vt=CN8KGHQ, ten_vt="Chăn 8 kg HQ", dvt=Cái, ma_kho=K3,
so_luong=10, ma_nt=VND, tien0=5.900.000, cp=60.344, so_pn=HDMH00031`.

## Đã làm

1. `Po\Vch\Povchpo4` — map chi tiết thêm `ma_kho, ma_nt, ma_lo, ma_hd, ma_bp,
   ma_phi, ma_spct, so_pn`
2. View `po/vch/povchpo4.blade.php` — lưới chi tiết **7 → 15 cột** (14 cột ảnh + #),
   colspan empty 7 → 15
3. Cập nhật task doc 463 + task doc 601 mới

## Bằng chứng verify browser thật (2026-12-28, cty 001)

```
/simba/po/vch/povchpo4 → 200
  detailHeaders (15): # | Mã hàng | Tên hàng | Đvt | Kho | Số lượng | Mã NT |
               Thành tiền | Chi phí VND | Lô | Hợp đồng | Bộ phận | Phí | SPCT | Số PN
  detailRow: 1 | CN8KGHQ | Chăn 8 kg HQ | Cái | K3 | 10.0000 | VND |
             5,900,000.00 | 60,344.00 | | | | | | HDMH00031
```

## Ghi chú

- **Không ghi thật DB** — chỉ đọc.
- Ảnh còn tab **Chi phí / Hạch toán / Thuế gtgt** + checkbox "Chọn HĐ" — chưa port
  (PO4 chưa có CRUD trên `main`; CRUD ở PR #778 task 585 chưa merge).
- Cột **Số PN** hiển thị `so_pn` (đúng như ảnh `HDMH00031`).
