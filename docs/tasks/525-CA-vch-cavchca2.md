# Task 525: CA — Phiếu chi (CAVchCA2) — sửa SAI nghiệp vụ (báo cáo → voucher)

- **API docs:** [api/028.md](../api/028.md) — READ-ONLY CA2 phiếu chi voucher (2026-12-28)

## Nhóm: CA (Tiền mặt / Ngân hàng) — chứng từ

## Mục tiêu
Menu **04.10.05** "Phiếu chi" (`CAVchCA2`, type=1, active=1) là **VOUCHER**, nhưng
component `Ca\Vch\Cavchca2` trước đây gọi `GlCt::getGLRptNKC03` (**báo cáo** nhật
ký thu tiền = menu 04.20.08) → **sai nghiệp vụ** (cùng lỗi CA1/CA3 đã sửa).
Nay port đúng voucher list.

## Trạng thái

- **Status:** DONE (2026-12-27) — component `Ca\Vch\Cavchca2` viết lại thành
  voucher list + view 2 bảng, verify browser thật (200, **1 dòng** tháng 12/2026)
- **Menu:** `04.10.05` (type=1, active=1)
- **DLL:** `CAVchCA2`
- **Bảng:** `CaPh2` / `CaCt2` (`sysVoucherInfo` CA2: `CAPH2`/`CACT2`, menuid `04.10.05`)
- **SP danh sách:** `asCAFilt2` (**2 tham số** `@pKeyPh, @pKeyCt`)
- **SP chi tiết:** `asCAGetCT2` (**3 tham số** `@pMa_cty, @pStt_rec, @pStruct`)

## 🔑 RÀ SOÁT ẢNH (SimbaERP 14.2)

Ảnh `cavchca2-phieu-chi.webp`:
- Header: Mã khách hàng (CCVINA) · Địa chỉ · Người giao dịch · Diễn giải
  ("mua 1/12") · **Tài khoản có (1111 = Tiền Việt Nam)** · Ngày chứng từ
  (01/12/2026) · Số chứng từ (PC00020) · Ngày lập · Tỷ giá (VND, 1.00)
- Tab **Chi tiết**: TK (331) · Tên tài khoản (Phải trả cho người bán) ·
  **Ps nợ VND** (66 300 000) · Mã KH · Tên khách · Dư · Diễn giải ·
  B. phận · Phí · H. đồng · SPCT
- Tab **Thuế**; Tổng tiền 66 300 000 · Thuế GTGT 0 · Thanh toán 66 300 000
- Nút: Mới / In / **VAT NK** / Sửa / Xoá / Copy

## Dữ liệu thật (cty 001)

| Phạm vi | Số dòng |
|---|---:|
| `CaPh2` `ma_ct='CA2'` (toàn bộ) | **2.390** |
| Tháng 12/2026 (timer mặc định) | **1** |
| Năm 2026 | **46** |

## Giao diện (8 cột danh sách + 11 cột chi tiết)

Danh sách: Số CT · Ngày CT · Mã KH · Tên khách hàng · Diễn giải · TK có ·
Tổng tiền (+ nút "Sửa" → `ca.vch.cavchca2.edit`)
Chi tiết: TK · Tên tài khoản · Mã KH · Tên khách hàng · Diễn giải · B. phận ·
Phí · H. đồng · SPCT · Ps nợ VND

## Việc đã làm

1. Viết lại `Ca\Vch\Cavchca2` (asCAFilt2 + asCAGetCT2, filter pMa_kh/pSearch,
   phạm vi ngày theo timer)
2. Viết lại view `ca/vch/cavchca2.blade.php` (2 bảng + nút Tìm/Thêm mới/Sửa)
3. Task doc 525 mới

## Còn lại

- **CA4 (04.10.11 "Báo nợ")** cũng đang là báo cáo (`Cavchca4` gọi
  `getGLRptNKC03`) → rà soát round sau. Ảnh `cavchca4-bao-no.webp`,
  `cavchca4-bao-no-form.webp`.
- CA2 dùng cùng `asCAFilt2` với CA4 (`CaPh2` CA4=2181; `asCAFilt2` CA4=2174).

## Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/ca/vch/cavchca2 → 200
component catalog::ca.vch.cavchca2
headers: # | Số CT | Ngày CT | Mã KH | Tên khách hàng | Diễn giải | TK có | Tổng tiền
rows: 3 (1 phiếu tháng 12/2026 + 1 dòng chi tiết + empty row), errorMessage=null
```
