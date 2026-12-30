# Task 604: GL1 — Bổ sung lưới chi tiết đầy đủ theo ảnh SimbaERP

## Nhóm: GL — phiếu kế toán (menu 02.10.02)

## Mục tiêu
Ảnh SimbaERP `glvchgl1-phieu-ke-toan.webp` có lưới chi tiết **7 cột**:
**TK, Mã KH, Tên khách, Ps nợ VND, Ps có VND, Diễn giải, ĐK**.
Portal (task 467) hiển thị 6 cột cũ (`TK / TK công nợ / Diễn giải / PS nợ / PS có`)
— thiếu Mã KH, Tên khách, ĐK, và cột `TK công nợ` không có trong ảnh.

## Trạng thái

- **Status:** DONE (2026-12-28) — `Glvchgl1` map thêm `ma_kh, ten_kh, nh_dk`;
- **API docs:** [api/467.md](../api/467.md) — DetailResource bổ sung ma_kh/ten_kh/nh_dk lưới 8 cột (2026-12-28)
  view lưới chi tiết 8 cột (7 ảnh + #); verify browser thật

## 🔑 Bằng chứng SP `asGLGetCT1`

Output có đủ cột ảnh: `tk, ten_tk, ma_kh, ten_kh, dien_giai, ps_no, ps_co,
ps_no_nt, ps_co_nt, nh_dk, nh_dk` — và `tk_cn` (TK công nợ) cũng có, nhưng ảnh
SimbaERP **không** hiển thị cột này.
Dòng thật (`001wGL10000013799197`): `tk=131, ten_tk="Phải thu của khách hàng",
ma_kh=1HUONGGA, ten_kh="Hương chợ Ga", dien_giai="ăn rồi", ps_co=1.660.000,
ps_no=0, nh_dk=1`.

## Dữ liệu thật (cty 001)

**GLPH1 (GL1) = 29 dòng**, **GLCT1 = 58 dòng**.
Dòng chi tiết thật: `tk=331, ma_kh=CCGHOME, ten_kh="Ghome", ps_no=3.140.000,
ps_co=0, dien_giai="công ty hỗ trợ cước xe", nh_dk=1`.

## Đã làm

1. `Gl\Vch\Glvchgl1` — map chi tiết thêm `ma_kh, ten_kh, nh_dk` (bỏ hiển thị
   `tk_cn` khỏi lưới)
2. View `gl/vch/glvchgl1.blade.php` — lưới chi tiết **6 → 8 cột** (7 cột ảnh + #):
   `# / TK / Mã KH / Tên khách / Ps nợ VND / Ps có VND / Diễn giải / ĐK`;
   colspan empty 6 → 8
3. Cập nhật task doc 467 + task doc 604 mới

## Bằng chứng verify browser thật (2026-12-28, cty 001)

```
/simba/gl/vch/glvchgl1 → 200
  detailHeaders (8): # | TK | Mã KH | Tên khách | Ps nợ VND | Ps có VND |
        Diễn giải | ĐK
  detailRow: 1 | 331 | CCGHOME | Ghome | 3,140,000.00 | 0.00 |
             công ty hỗ trợ cước xe | 1
```

## Ghi chú

- **Không ghi thật DB** — chỉ đọc.
- ⚠️ Ảnh còn tab **Thuế vào / Thuế ra**, checkbox **Ngoại tệ chung** — chưa port
  (GL1 CRUD ở PR #785 task 592 chưa merge).
- ⚠️ `tk_cn` (TK công nợ) không hiển thị vì ảnh không có; dữ liệu SP vẫn trả
  (giữ để dùng nếu cần).
