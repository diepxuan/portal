# Task 522: Sửa lỗi ký tự `\n` literal trong 13 task doc (CA/AR/AP)

## Nhóm: Docs (task documentation) — bug fix

## Mục tiêu
Sửa **lỗi định dạng** trong 13 task doc bị một script trước ghi "gộp dòng" thành
ký tự `\n` literal (escape), làm section **Portal implementation status** hiển
thị trên **một dòng duy nhất** thay vì heading + bullet.

## Trạng thái

- **Status:** DONE (2026-12-27) — sửa 13 file, kiểm `grep -cP '\\n'` = **0**
- **Loại:** Bug fix (docs)
- **Nguồn phát hiện:** rà soát task 029 (task PENDING/TODO/PARTIAL của Sếp)

## Lỗi

Dòng bị lỗi (dạng literal):

```
\n## Portal implementation status\n\n- **Status:** DONE (route/component exists)\n- **Source:** ...
```

→ Markdown **không** hiểu `\n`, nên cả section hiện trên 1 dòng, mất heading và
bullet.

## Đã sửa (13 file)

| File | Nhóm |
|---|---|
| `004-ar-bao-cao-cong-no-khach-hang.md` | AR report |
| `009-ar-bao-cao-cong-no-phan-loai.md` | AR report |
| `010-ar-bao-cao-cong-no-nhom-chi-tiet.md` | AR report |
| `011-ar-bao-cao-doi-chieu-cong-no.md` | AR report |
| `012-ar-bao-cao-cong-no-han-ky.md` | AR report |
| `013-ar-bang-ke-chung-tu-ban-hang.md` | AR report |
| `014-ar-bang-ke-cong-no-han.md` | AR report |
| `015-ar-bang-ke-chung-tu-thanh-toan.md` | AR report |
| `019-ap-bang-ke-hoa-don-phai-tra.md` | AP report |
| `020-ap-bu-tru-cong-no-phai-tra.md` | AP report |
| `027-ca-voucher-thu-tien.md` | CA voucher |
| `028-ca-voucher-chi-tien.md` | CA voucher |
| `029-ca-voucher-bao-no-ngan-hang.md` | CA voucher |

Cách sửa: thay `\n` literal trong dòng lỗi bằng newline thật.

## Bằng chứng

```
$ grep -cP '\\n' docs/tasks/*.md | awk -F: '$2>0' | wc -l
0
```

Và `docs/tasks/029-ca-voucher-bao-no-ngan-hang.md` giờ hiển thị đúng:

```
## Portal implementation status

- **Status:** DONE (route/component exists)
- **Source:** SimbaRouteRegistry voucher mapping CA1/CA2/CA4 and existing Cash Livewire screens.
```

## ⚠️ Ghi chú: CA "Báo có" (04.10.08) — component hiện là BÁO CÁO

Rà soát ảnh `cavchca3-bao-co.webp` (SimbaERP 14.2): menu 04.10.08 là **voucher
"Báo có"** (header: Mã KH, Địa chỉ, Người giao dịch, Diễn giải, Tài khoản nợ
11211, Ngày chứng từ, Số chứng từ, Ngày lập, Tỷ giá, Tiền VND; lưới chi tiết
TK/Tên TK/Ps có VND/Mã KH/Tên khách/Dư/Diễn giải).

Component `Ca\Vch\Cavchca3` hiện đang gọi `GlCt::getGLRptNKC03` (báo cáo nhật ký
thu tiền) — **không phải** voucher CA3 (`CaPh3`/`CaCt3`).

- `CaPh3` = **0 dòng**; `CaCt3` = **0 dòng** (cty 001)
- SP: `asCAGetPH3` (4 tham số: `pMa_cty, pStt_rec, pMa_ct, pStruct`),
  `asCAGetCT3` (3), `asCAInsPH3` (23), `asCAUpdPH3` (23), `asCADelPH3` (4)
- Task doc 029 vẫn đánh dấu "DONE (route/component exists)" — **cần rà soát lại**
  component đúng nghiệp vụ voucher (làm ở round sau).
