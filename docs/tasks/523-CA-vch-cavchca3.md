# Task 523: CA — Báo có (CAVchCA3) — sửa SAI nghiệp vụ (báo cáo → voucher)

- **API docs:** [api/029.md](../api/029.md) — READ-ONLY CA3 báo có (asCAFilt1/asCAGetCT1) (2026-12-28)

## Nhóm: CA (Tiền mặt / Ngân hàng) — chứng từ

## Mục tiêu
Menu **04.10.08** "Báo có" (`CAVchCA3`, type=1, active=1) là **VOUCHER**, nhưng
component `Ca\Vch\Cavchca3` trước đây gọi `GlCt::getGLRptNKC03` (**báo cáo** nhật
ký thu tiền = menu 04.20.08) → **sai nghiệp vụ**. Nay port đúng voucher.

## Trạng thái

- **Status:** DONE (2026-12-27) — component `Ca\Vch\Cavchca3` viết lại thành
  voucher list + view 2 bảng, verify browser thật (200, **325 dòng** thật)
- **Menu:** `04.10.08` (type=1, active=1)
- **DLL:** `CAVchCA3`
- **Bảng:** `CaPh1` / `CaCt1` (`sysVoucherInfo`: CA3 `ph_table_name=CAPH1`,
  `ct_table_name=CACT1`, menuid `04.10.08` — dùng chung với CA1, phân biệt `ma_ct`)
- **SP danh sách:** `asCAFilt1` (**2 tham số** `@pKeyPh, @pKeyCt`)
- **SP chi tiết:** `asCAGetCT1` (**3 tham số** `@pMa_cty, @pStt_rec, @pStruct`)

## 🔑 SAI NGHIỆP VỤ trước đây

Ảnh `simba-docs/images/asia/ca/vouchers/cavchca3-bao-co.webp` (SimbaERP 14.2)
cho thấy form gốc là **voucher "Báo có"**:
- Header: Mã khách hàng, Địa chỉ, Người giao dịch, Diễn giải, **Tài khoản nợ
  11211**, Ngày chứng từ, Số chứng từ, Ngày lập, Tỷ giá, Tiền VND
- Lưới "Chi tiết": TK, Tên tài khoản, Ps có VND, Mã KH, Tên khách, Dư, Diễn giải
- Nút: Mới / In / Sửa / Xoá, tổng tiền

Component cũ gọi `GlCt::getGLRptNKC03` (báo cáo NKC03, menu 04.20.08) — **không
phải voucher**, và cùng lỗi với `Cavchca1`/`Cavchca2` (đều gọi báo cáo).

## Dữ liệu thật (cty 001)

| Nguồn | Số dòng |
|---|---:|
| `CaPh1` `ma_ct='CA3'` | **325** |
| `CaCt1` (CA3 dùng CaCt1, không phải CaCt3) | 1 dòng cho 1 stt_rec mẫu |
| `asCAFilt1` (`ma_cty='001' and ma_ct='CA3'`) | **325** (25 cột) |
| `asCAGetCT1` (`pMa_cty, pStt_rec, pStruct='0'`) | 1 / stt_rec (26 cột) |

(`CaPh1`: CA1=78819 · CA3=325; `CaPh2`: CA2=2390 · CA4=2181.)

## Giao diện (8 cột danh sách + 7 cột chi tiết)

Danh sách: Số CT · Ngày CT · Mã KH · Tên khách hàng · Diễn giải · TK nợ · Tiền
Chi tiết: TK · Tên tài khoản · Mã KH · Tên khách hàng · Diễn giải · Ps có VND

## Việc đã làm

1. Viết lại `Ca\Vch\Cavchca3` (asCAFilt1 + asCAGetCT1, filter pMa_kh/pSearch)
2. Viết lại view `ca/vch/cavchca3.blade.php` (2 bảng: danh sách + chi tiết)
3. Task doc 523 mới (và ghi chú vào 029 "Báo nợ", 027/028 CA1/CA2 cùng lỗi)

## Việc còn lại

- **CA3 chưa có create/edit** (route `ca.vch.cavchca3.create/edit` chưa tồn tại
  — auto-registration cần `Cavchca3Edit`).
- **CA1/CA2/CA4 cũng đang là báo cáo** (`Cavchca1/2/4` gọi `getGLRptNKC03`) —
  cần rà soát tương tự ở round sau (có `Cavchca1Edit/2Edit/4Edit` đã port rồi).

## Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/ca/vch/cavchca3 → 200
component catalog::ca.vch.cavchca3
headers: # | Số CT | Ngày CT | Mã KH | Tên khách hàng | Diễn giải | TK nợ | Tiền
rows: 325 (CaPh1 ma_ct='CA3'), errorMessage=null
```
