# Task 613: CARptTMNH01 — đối chiếu cột Sổ quỹ tiền mặt theo ảnh + SP thật

## Nhóm: CA — báo cáo sổ quỹ tiền mặt (menu 04.20.02 / 04.20.32)

## Nguồn

- Ảnh SimbaERP `carpttmnh01-so-quy-tien-mat-ket-qua.webp`: tab **Kết quả**,
  tiêu đề "Sổ quỹ tiền mặt. F5 - Chi tiết, F...", lưới 8 cột + #:
  `Ngày ghi sổ | Ngày lập CT | Số CT | Diễn giải | Thu | Chi | Tồn | Mã CT`.
  Dòng đầu `/ / | / / | | Dư đầu | ... | 10 305 551 ...` (số dư đầu kỳ, in đậm).
- SP `asCARptTMNH01` (gọi thật kỳ 12/2026, pTk=1111): 126 dòng; cột
  `ma_cty, stt_rec, ma_ct, So_ct, Ngay_ct, Ngay_lct, Dien_giai, ma_kh, Tk,
  Ps_no_nt, Ps_co_nt, Ma_nt, Ty_gia, Ps_no, Ps_co, so_du_nt, so_du, stt_nkc,
  fSort, bold, has_sysmsg, stt`.
  - Dòng Dư đầu: `Ngay_ct=Ngay_lct=1900-01-01`, `Dien_giai=#CARptTMNH_DDK`,
    `bold=1`, `so_du=21.762.771.904`.
  - Dòng phát sinh: `So_ct=PT0437, Ngay_ct=Ngay_lct=01/12/2026, ma_ct=CA1,
    Ps_no=420.000, Dien_giai="mua hàng xe 01593"`.
  - **SP KHÔNG trả `ten_kh`** (chỉ `ma_kh`) — cột Khách hàng Portal luôn rỗng.

## Sai lệch trước khi sửa

View `ca/rpt/carpttmnh01.blade.php` có 9 cột: `# | Ngày chứng từ | Số chứng từ |
Diễn giải | Khách hàng | Thu | Chi | Tồn | Mã CT`.

1. **Thiếu cột Ngày lập CT** (`Ngay_lct`) — ảnh và SP đều có.
2. **Thừa cột Khách hàng** — SP không trả `ten_kh`, ảnh Simba không có cột này.
3. Accessor `ngayLct` trong `Models/Simba/GlCt` chưa xử lý `1900-01-01` → dòng
   Dư đầu sẽ hiện `01/01/1900` thay vì ` / / ` như `ngayCt`.

## Trạng thái

- **Status:** DONE (2026-12-28) — sửa accessor `ngayLct` + view 9 → 9 cột
- **API docs:** [api/032.md](../api/032.md) — API thêm `ngay_lct_dmy` sentinel 1900-01-01 -> ' / / ' (2026-12-28)
  (bỏ Khách hàng, thêm Ngày lập CT, đổi nhãn Ngày ghi sổ/Số CT); verify CLI +
  browser thật.

## Đã làm

1. `Diepxuan\Catalog\Models\Simba\GlCt::ngayLct()` — parse `ngay_lct`/`Ngay_lct`,
   trả ` / / ` khi là `1900-01-01` (giống `ngayCt`), `d/m/Y` cho ngày thường,
   `null` khi rỗng.
2. View `ca/rpt/carpttmnh01.blade.php`:
   - Header: `# | Ngày ghi sổ | Ngày lập CT | Số CT | Diễn giải | Thu | Chi |
     Tồn | Mã CT` (đúng thứ tự ảnh; Thu/Chi/Tồn căn phải số).
   - Body: thêm `$glCt->ngay_lct`, bỏ `$glCt->ten_kh`, `whitespace-nowrap` cho
     cột ngày/số CT, `whitespace-pre-wrap` cho diễn giải.

## Bằng chứng

CLI sau sửa (kỳ 12/2026, pTk=1111):

```
rows=126
Dư đầu: ngay_ct=' / / ' ngay_lct=' / / ' so= ps_no=.0000 so_du=21762771904.0000
PT0437: ngay_ct='01/12/2026' ngay_lct='01/12/2026' ps_no=420000.0000 so_du=21763191904.0000
PT0438: ... 1250002.0000 ...
```

Browser: `/simba/ca/rpt/carpttmnh01` → 200; bảng kết quả có cột
`Ngày lập CT`, dòng Dư đầu hiển thị ` / / `.

## Ghi chú

- **Không ghi thật DB** — chỉ gọi SP báo cáo (đọc).
- Component cũ `Carpttmnh01` không dùng `AbstractReport`/report-shell (tự render
  bảng riêng); `Carpttmnh02`/`Carpttmnh06` đã theo report-shell. Đưa 01 về
  shell là refactor lớn, không làm trong task này.
- Route alias `ca.rpt.carpttmnh01042002` (menu 04.20.02) kế thừa cùng component
  nên tự hưởng bản sửa.
