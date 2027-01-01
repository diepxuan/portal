# Task 526: CA — Báo nợ (CAVchCA4) — sửa SAI nghiệp vụ (báo cáo → voucher)

- **API docs:** [api/030.md](../api/030.md) — READ-ONLY CA4 báo nợ voucher (2026-12-28)

## Nhóm: CA (Tiền mặt / Ngân hàng) — chứng từ

## Mục tiêu
Menu **04.10.11** "Báo nợ" (`CAVchCA4`, type=1, active=1) là **VOUCHER**, nhưng
component `Ca\Vch\Cavchca4` trước đây gọi `GlCt::getGLRptNKC03` (**báo cáo** nhật
ký thu tiền = menu 04.20.08) → **sai nghiệp vụ** (cùng lỗi CA1/CA2/CA3 đã sửa).
Nay port đúng voucher list.

## Trạng thái

- **Status:** DONE (2026-12-27) — component `Ca\Vch\Cavchca4` viết lại thành
  voucher list + view 2 bảng, verify browser thật (200, **11 dòng** tháng 12/2026)
- **Menu:** `04.10.11` (type=1, active=1)
- **DLL:** `CAVchCA4`
- **Bảng:** `CaPh2` / `CaCt2` (`sysVoucherInfo` CA4: `CAPH2`/`CACT2`, menuid `04.10.11`
  — dùng chung CA2, phân biệt `ma_ct`)
- **SP danh sách:** `asCAFilt2` (**2 tham số** `@pKeyPh, @pKeyCt`)
- **SP chi tiết:** `asCAGetCT2` (**3 tham số** `@pMa_cty, @pStt_rec, @pStruct`)

## 🔑 RÀ SOÁT ẢNH (SimbaERP 14.2)

Ảnh `cavchca4-bao-no-form.webp`:
- Header: Mã khách hàng (CCKS) · Địa chỉ · Người giao dịch · Diễn giải ("trả 23/12") ·
  **Tài khoản có (11211 = Tiền VND gửi ngân hàng - Vietinbank Phan Thị Xuân)** ·
  Ngày CT (23/12/2026) · Số CT (BN00023) · Ngày lập · Tỷ giá (VND, 1.00)
- Tab **Chi tiết**: TK (331 = Phải trả cho người bán) · Tên TK ·
  **Ps nợ VND** (20 000 000) · Mã KH · Tên khách · Dư · Diễn giải ("trả 23/12")
- Tab **Thuế**; Tổng tiền 20 000 000 · Thuế GTGT 0 · Thanh toán 20 000 000
- Nút: Mới / In / VAT NK / Sửa / Xoá

## Dữ liệu thật (cty 001)

| Phạm vi | Số dòng |
|---|---:|
| `CaPh2` `ma_ct='CA4'` | **2.181** |
| Tháng 12/2026 (timer mặc định) | **11** |
| Năm 2026 | **194** |

## Giao diện (8 cột danh sách + 11 cột chi tiết)

Danh sách: Số CT · Ngày CT · Mã KH · Tên khách hàng · Diễn giải · TK có ·
Tổng tiền (+ nút "Sửa" → `ca.vch.cavchca4.edit`)
Chi tiết: TK · Tên TK · Mã KH · Tên khách hàng · Diễn giải · B. phận · Phí ·
H. đồng · SPCT · Ps nợ VND

## Việc đã làm

1. Viết lại `Ca\Vch\Cavchca4` (asCAFilt2 + asCAGetCT2, filter pMa_kh/pSearch,
   phạm vi ngày theo timer)
2. Viết lại view `ca/vch/cavchca4.blade.php` (2 bảng + nút Tìm/Thêm mới/Sửa)
3. Task doc 526 mới

## Ghi chú

- Trước đây `Cavchca4` đã có `editingSttRec` (chế độ sửa cũ) + gọi
  `AsCADelPH2` — **đã bỏ** để tránh thao tác ghi chưa verify; `Cavchca4Edit`
  đã có sẵn route create/edit.

## Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/ca/vch/cavchca4 → 200
component catalog::ca.vch.cavchca4
headers: # | Số CT | Ngày CT | Mã KH | Tên khách hàng | Diễn giải | TK có | Tổng tiền
rows: 13 (11 phiếu tháng 12/2026 + chi tiết), errorMessage=null
```
