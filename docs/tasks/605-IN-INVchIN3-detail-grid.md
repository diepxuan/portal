# Task 605: IN3 — Bổ sung lưới chi tiết đầy đủ theo ảnh SimbaERP

## Nhóm: IN — phiếu xuất điều chuyển kho (menu 14.10.08)

## Mục tiêu
Ảnh SimbaERP `in3-phieu-xuat-dieu-chuyen-kho.webp` có lưới chi tiết **10 cột**:
Mã hàng, Tên hàng, Đvt, **Kho xuất**, **Kho nhập**, Số lượng, **Giá VND**,
**Thành tiền VND**, **Tk nợ**, **Tk có**.
Portal (task 466) hiển thị 7 cột (`Mã VT / Tên vật tư / ĐVT / Số lượng / Đơn giá /
Thành tiền`) — thiếu Kho xuất, Kho nhập, Tk nợ, Tk có.

## Trạng thái

- **Status:** DONE (2026-12-28) — `Invchin3` map thêm 6 field, view lưới chi tiết
- **API docs:** [api/466.md](../api/466.md) — DetailResource bổ sung 6 field lưới 11 cột (2026-12-28)
  11 cột (10 ảnh + #); verify browser thật

## 🔑 Bằng chứng SP `asINGetCt3`

Output có đủ cột ảnh: `ma_vt, ten_vt, dvt, ma_khox, ten_khox, ma_khon, ten_khon,
so_luong, gia, tien, tk_no, tk_vt` + `ten_tk_no, ten_tk_vt, gia_ton` và các cột
`tonx, tonn, ton_all, ma_lo, ma_bp, ma_hd, ma_phi, ma_spct`.
Dòng thật (`001wIN30000000774977`, dòng `stt_rec0=001`): `ma_vt=CUNHN14,
ten_vt="Chiếu nhựa Hà Nội 140x190", dvt=Chiếc, ma_khon=KXE03166,
ten_khon="Kho xe 03166", ma_khox=KKCN, ten_khox="Kho khu công nghiệp",
so_luong=10, tk_no=1561, tk_vt=1561`.

## Dữ liệu thật (cty 001)

**INPH3 (IN3) = 22.940 dòng**, **INCT3 = 715.168 dòng**.
Dòng thật hiển thị: `CNHEM / "Chăn hè màu" / Cái / KXE03166 / K2 / 2.0000 /
300,000.00 / 600,000.00 / Tk nợ 1561 / Tk có 1561`.

## Đã làm

1. `In\Vch\Invchin3` — map chi tiết thêm `ma_khox, ten_khox, ma_khon, ten_khon,
   tk_no, tk_vt`
2. View `in/vch/invchin3.blade.php` — lưới chi tiết **7 → 11 cột** (10 cột ảnh + #),
   colspan empty 7 → 11
3. Cập nhật task doc 466 + task doc 605 mới

## Bằng chứng verify browser thật (2026-12-28, cty 001)

```
/simba/in/vch/invchin3 → 200 (tải 27s vì 22.940 dòng)
  detailHeaders (11): # | Mã hàng | Tên hàng | Đvt | Kho xuất | Kho nhập |
        Số lượng | Giá VND | Thành tiền VND | Tk nợ | Tk có
  detailRow: 1 | CNHEM | Chăn hè màu | Cái | KXE03166 | K2 | 2.0000 |
             300,000.00 | 600,000.00 | 1561 | 1561
```

## Ghi chú

- **Không ghi thật DB** — chỉ đọc.
- ⚠️ `asINGetCt3` trả **`tk_no`** và **`tk_vt`** (không phải `tk_co`); ảnh gọi cột
  "Tk có" → ta hiển thị `tk_vt` vào cột "Tk có" (đúng lớp TK vật tư/có).
  Đã đối chiếu `asINFilt3` CT set: có `tk_no` và `tk_vt`.
- ⚠️ Cột **Tồn** (ảnh) không có trên Portal: `asINGetCt3` trả `tonx/tonn/ton_all`
  = `CAST(0)`; `gia_ton` = 1 (không phải tồn). Ghi nhận, chưa port.
- Ảnh còn checkbox "Phiếu xuất giá đích danh", tổng SL/Tiền xuất, nút Mới/In/Sửa/Xoá
  (IN3 CRUD ở PR #783 task 590 chưa merge).
