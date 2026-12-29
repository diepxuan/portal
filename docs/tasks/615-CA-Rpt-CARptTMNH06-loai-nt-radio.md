# Task 615: CARptTMNH06 — bổ sung radio VND/Ngoại tệ cho bộ lọc Sổ chi tiết tiền vay

## Nhóm: CA — báo cáo sổ chi tiết tiền vay (menu 04.20.??, DLL CARptTMNH06)

## Nguồn

- Ảnh filter `carpttmnh06-so-chi-tiet-tien-vay-loc.webp`: trường cuối
  **`Mã ngoại tệ`** gồm ô nhập + chữ "Mẫu báo cáo" + 2 radio **`VND`** (chọn
  sẵn) / **`Ngoại tệ`**.
- Ảnh kết quả `carpttmnh06-so-chi-tiet-tien-vay-ket-qua.webp`: lưới 11 cột + #
  (`Ngày ghi sổ, Số CT, Ngày CT, Diễn giải, TK Đ/Ư, PS nợ, PS có, Tên KH,
  Mã KH, Tài khoản, Mã CT`), dòng Dư đầu `/ /`, các dòng cộng phát sinh/dư
  cuối tháng.
- SP `asCARptTMNH06` thật có 6 tham số: `@pMa_cty, @pNgay_ct1, @pNgay_ct2,
  @pTk, @pMa_Ku, @pMa_Nt`. Wrapper `AsCARptTMNH06::call` đọc đúng các key
  `pMa_cty/pNgay_ct1/pNgay_ct2/pTk/pMa_Ku/pMa_Nt` — **không lệch tham số**
  (khác CA02 từng nghi ngờ nhưng component CA02 đã dùng đúng key pNgay1/
  pNgay2/pMaNt).

## Sai lệch trước khi sửa

Filter Portal `ca/rpt/filters/carpttmnh06.blade.php` chỉ có ô nhập `Mã ngoại
tệ` (input `pMa_Nt`), **thiếu cặp radio VND/Ngoại tệ** và thiếu hành vi khoá/
mở ô nhập theo lựa chọn — trong khi CA02 (`carpttmnh02.blade.php` filter +
component `Carpttmnh02::updatedPLoaiNt`) đã có sẵn pattern này.

## Trạng thái

- **Status:** DONE (2026-12-28) — clone pattern CA02 sang CA06; verify browser.
- **API docs:** [api/032.md](../api/032.md) — API TMNH06 mới: list + lọc VND/Ngoại tệ + sentinel ngày (2026-12-28)

## Đã làm

1. `src/Http/Livewire/Ca/Rpt/Carpttmnh06.php`:
   - Thêm property `public string $pLoaiNt = 'VND';`
   - Thêm `updatedPLoaiNt(string $value)`: chọn `VND` → khoá ô và đặt
     `pMa_Nt='VND'`; chọn `Ngoại tệ` → mở ô, nếu đang là VND thì xoá để nhập mã.
2. `resources/views/ca/rpt/filters/carpttmnh06.blade.php`:
   - Trường Mã ngoại tệ thêm `:disabled="$wire.pLoaiNt === 'VND'"`, style ô
     khoá nền xám; thêm 2 radio `wire:model.live="pLoaiNt"` giá trị `VND` /
     `NT` (Ngoại tệ), nhãn giống ảnh Simba.

Payload SP không đổi: vẫn gửi `pMa_Nt` (VND hoặc mã ngoại tệ người dùng nhập).

## Bằng chứng

- Browser `/simba/ca/rpt/carpttmnh06` → 200; bấm Thực hiện: lưới 12 cột
  `# | Ngày ghi sổ | Số CT | Ngày CT | Diễn giải | TK Đ/Ư | PS nợ | PS có |
  Tên KH | Mã KH | Tài khoản | Mã CT`, 1.379 dòng; dòng Dư đầu (sau PR #807)
  hiển thị `/ /` thay vì `01/01/1900`; phát sinh `PT0437 | 131 | 420 000 |
  Bình Vang | 3BINHVANG | 1111 | CA1`.
- Radio: mặc định VND checked + ô mã bị khoá giá trị VND; chọn Ngoại tệ →
  radio NT checked, ô mở khoá và xoá giá trị VND để nhập.

## Ghi chú

- **Không ghi thật DB** — chỉ gọi SP báo cáo (đọc).
- Dòng Dư đầu `01/01/1900` trên report-shell đã được xử lý chung tại PR #807
  (task 614, `SimbaNumberFormat::formatDate`); task này chỉ lo bộ lọc.
- Filter CA06 Portal dùng `pNgay1/pNgay2` (date picker) + `pMa_Ku` (khế ước)
  + TK + ngoại tệ; ảnh Simba filter chỉ thấy Tài khoản + ngoại tệ + kỳ, nhưng
  các trường ngày/khế ước là tham số SP hợp lệ, giữ lại.
