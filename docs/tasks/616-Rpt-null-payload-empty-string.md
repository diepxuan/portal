# Task 616: Report Simba — chuyển tham số `null` thành `''` trước khi gọi SP (sửa report chỉ có dòng tổng)

## Nhóm: Hạ tầng report-shell (`AbstractReport`) — ảnh hưởng mọi báo cáo SP

## Hiện tượng

Rà soát theo chỉ đạo (5) với ảnh `inrptthn02-tong-hop-hang-nhap-hai-chi-tieu-ket-qua.webp`:
báo cáo **Tổng hợp hàng nhập theo hai chỉ tiêu** (`asINRptTHN02`, menu IN,
route `in.rpt.inrptthn02`, component `In/Rpt/Inrptthn02`).

- Gọi SP trực tiếp với các tham số lọc là **chuỗi rỗng `''`** (mặc định "tất
  cả" của Simba): kỳ 12/2026, `pTK_VT=1561`, `pMa_NT=VND` → **31 dòng**
  (`bold,has_sysmsg,ma_group,ten_group,ma_detail,ten_detail,so_luong,
  tien_nhap,tien_nhap_nt,sort`).
- Verify browser `/simba/in/rpt/inrptthn02` → 200, bấm Thực hiện: chỉ **1 dòng**
  `1 | | #SMRpt_TC | | Tổng cộng | | | 1` — toàn bộ dòng nhóm/chi tiết biến mất.

## Nguyên nhân gốc

Component `Inrptthn02` khai báo **mọi property lọc là `?string ... = null`**
(`pGroup, pDetail, pMa_kh, pTK_VT, pMa_NT, ...`). `procedurePayload()` trả
về `null` cho các ô chưa nhập; `AbstractReport::submit()` truyền thẳng payload
này cho SP.

SP report Simba lọc theo mẫu `(@pThamSo = '' OR cot = @pThamSo)`. Khi tham số
là **`NULL`**, biểu thức `NULL = ''` cho kết quả UNKNOWN (không phải true),
nhánh OR thứ hai `cot = NULL` cũng UNKNOWN → điều kiện WHERE loại toàn bộ
dòng chi tiết; chỉ còn các dòng tổng `#..._TC`/`#..._DDK`/`#..._TPS` được SP
UNION riêng.

Bằng chứng CLI đối chiếu trực tiếp `asINRptTHN02` (kỳ 12/2026):

```
payload tất cả '' (pTK_VT=1561, pMa_NT=VND): 31 rows
payload các tham số null (mô phỏng browser):  1 row
  {"ten_group":"#SMRpt_TC","ten_detail":"Tổng cộng","bold":"1","has_sysmsg":"1"}
chỉ set pTK_VT/pMa_NT, các tham số khác vẫn null: 1 row
```

Tương thích với THN01: component `Inrptthn01` khai báo `public string
$pTK_VT = '1561'`, `pMa_NT`... là string nên không vướng; THN02 dùng `?string
= null` nên vướng. Đây là lỗi hạ tầng chung, không riêng THN02 — nhiều
component report sinh theo pattern `?string ... = null` sẽ gặp.

## Trạng thái

- **Status:** DONE (2026-12-28) — thêm `AbstractReport::normalizePayload()`
- **API docs:** [api/455.md](../api/455.md) — API THN02 val() null -> '' (2026-12-28)
  chuyển mọi giá trị `null` thành `''` trước khi gọi SP (cả nhánh thường lẫn
  Master-Detail `callWithDataSets`); verify browser THN02.

## Đã làm

`diepxuan/laravel-catalog/src/Http/Livewire/Rpt/AbstractReport.php`:

1. Trong `submit()`:
   `$payload = $this->normalizePayload($this->procedurePayload());`
2. Thêm method:

```php
protected function normalizePayload(array $payload): array
{
    foreach ($payload as $key => $value) {
        if (null === $value) {
            $payload[$key] = '';
        }
    }
    return $payload;
}
```

Chỉ đổi `null` → `''`; không đụng `0`, `false`, `''` hay giá trị đã nhập.
Các tham số ngày đã qua `validateReport()` (required|date) nên không còn null
hợp lệ; việc chuyển `''` cho tham số ngày null chỉ xảy ra khi validate bị
bỏ qua, không ảnh hưởng luồng bình thường.

## Bằng chứng verify browser (cty 001)

`/simba/in/rpt/inrptthn02` → 200; bấm Thực hiện; sau khi chuẩn hoá payload,
bảng kết quả hiển thị đủ dòng nhóm/chi tiết (31 dòng SP), cột:
`# | Mã Nhóm | Tên Nhóm | Mã chi tiết | Tên chi tiết | Số lượng | Tiền nhập |
has_sysmsg` — khớp cấu trúc ảnh
`inrptthn02-tong-hop-hang-nhap-hai-chi-tieu-ket-qua.webp`
(ảnh mẫu: Tổng cộng 200 / 15.000.000, nhóm CCNHUNG… Nhung Gối, chi tiết
CCNHUNGGOI / WRG4565C).

## Ảnh hưởng & an toàn

- Sửa chung cho mọi báo cáo dùng `AbstractReport`/report-shell: các SP kiểu
  Simba `(@p='' OR ...)` nhận `''` = "không lọc" thay vì NULL giết dòng.
- Không thay đổi chữ ký SP, không ghi DB (chỉ gọi SP báo cáo đọc).
- Các report trước đây vô tình chạy được vì property có default `''`/số;
  hành vi đó giữ nguyên (null mới đổi).
- CTVT01 (`asINRptCTVT01`) vẫn 0 dòng với tham số rỗng — có thể cần mã VT/Kho
  cụ thể hoặc phụ thuộc FIFO; không thuộc task này.
