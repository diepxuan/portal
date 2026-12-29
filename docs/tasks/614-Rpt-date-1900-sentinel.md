# Task 614: Report SimbaERP — hiển thị `/ /` cho ngày sentinel 1900-01-01 (dòng Dư đầu)

## Nhóm: Hạ tầng report-shell (dùng chung mọi báo cáo SP Simba)

## Vấn đề

Ảnh kết quả `carpttmnh02-so-tien-gui-ngan-hang-ket-qua.webp` (Sổ tiền gửi ngân
hàng) có dòng đầu "Dư đầu" với 2 ô ngày `/ /`. Khi verify browser report 02
(`/simba/ca/rpt/carpttmnh02`, bấm Thực hiện), dòng Dư đầu đang hiển thị
`01/01/1900` cho cả `Ngày ghi sổ` lẫn `Ngày CT`.

Nguyên nhân: các SP report SimbaERP (xác nhận trực tiếp `asCARptTMNH01`,
`asCARptTMNH02`) trả ngày **`1900-01-01 00:00:00`** cho dòng số dư đầu kỳ
(`Dien_giai = #CARptTMNH_DDK`, `bold=1`). Tầng format chung
`SimbaNumberFormat::formatDate()` (dùng bởi `AbstractReport::displayValue()`
cho mọi report-shell) format thẳng sentinel này thành `01/01/1900`.

Task 613 đã xử lý sentinel này ở accessor `GlCt::ngayLct()` cho màn hình
CARptTMNH01 (component tự render, không qua report-shell). Task 614 xử lý
**chung** cho toàn bộ report-shell.

## Bằng chứng SP thật

`asCARptTMNH02` (cty 001, pTk=112, kỳ 12/2026): 16 dòng; dòng đầu:

```
So_ct="" fSort=1 bold=1 Ngay_ct=1900-01-01 ngay_lct=1900-01-01
Dien_giai="#CARptTMNH_DDK" Tk="01_DUDAU" so_du=-11.075.672.486
```

Cột SP trả: `So_ct, fSort, bold, has_sysmsg, Ngay_ct, ngay_lct, stt_rec,
ma_cty, nhom_dk, Dien_giai, Tk, Tk_du, Ps_no_nt, Ps_co_nt, Ma_nt, Ty_gia,
Ps_no, Ps_co, Ma_kh, Ma_hd, ma_ct, ten_kh, so_du, so_du_nt, stt`.

Browser trước khi sửa (report 02, pTk=331, kỳ 12/2026):

```
th: # | Ngày ghi sổ | Số CT | Ngày CT | Diễn giải | TK Đ/Ư | Thu (gửi vào) |
    Chi (rút ra) | Tồn | Mã KH | Tên KH | Mã CT
row0: 1 | 01/01/1900 | | 01/01/1900 | Dư đầu kỳ | | 0 | 0 | -2 459 995 951 | | |
```

## Trạng thái

- **Status:** DONE (2026-12-28) — xử lý sentinel trong `SimbaNumberFormat::
- **API docs:** [api/032.md](../api/032.md) — API TMNH02 thêm ngay_ct_dmy/ngay_lct_dmy sentinel (2026-12-28)
  formatDate()`; verify CLI + browser thật report 02.

## Đã làm

`diepxuan/laravel-catalog/src/Services/SimbaNumberFormat.php` — sau khi parse
ngày thành công, nếu `$date->format('Y-m-d') === '1900-01-01'` thì trả về
`' / / '` (đúng hiển thị SimbaERP cho ô ngày trống của dòng Dư đầu), thay vì
`01/01/1900`. Ngày thường và giá trị rỗng giữ nguyên hành vi cũ.

Đây là chỗ dùng chung: mọi báo cáo qua `AbstractReport`/report-shell có cột
ngày gặp sentinel 1900 đều hết lỗi, không cần sửa từng view.

## Bằng chứng

CLI:

```
formatDate('1900-01-01 00:00:00') -> " / / "
formatDate('2026-12-05 00:00:00') -> "05/12/2026"
formatDate('')                    -> ""
```

Browser: `/simba/ca/rpt/carpttmnh02` → 200; bấm Thực hiện; dòng Dư đầu hiển
thị `/ /` cho Ngày ghi sổ + Ngày CT (sau khi view:clear + render lại).

## Ghi chú / việc để lại

- **Không ghi thật DB** — chỉ gọi SP báo cáo (đọc).
- Report 02 đang dùng `pTk` mặc định `'331'` trong component `Carpttmnh02`,
  trong khi docblock SP `asCARptTMNH02` ghi default `'112'` (tiền gửi ngân hàng)
  và ảnh filter Simba ghi tài khoản `111`. Ba nguồn không nhất quán
  (`331` vs `112` vs `111`); SP vẫn trả dữ liệu với pTk=331 (lọc theo TK đối
  ứng?) nên **không đổi default** trong task này — cần Sếp xác nhận nghiệp vụ
  hoặc đối chiếu thêm `sysReportInfo`/DLL trước khi sửa.
- Report 02 đã có đủ 12 cột khớp ảnh kết quả (`Ngày ghi sổ, Số CT, Ngày CT,
  Diễn giải, TK Đ/Ư, Thu, Chi, Tồn, Mã KH, Tên KH, Mã CT` + #) nhờ
  report-shell + `sysReportResx`; không cần sửa view.
