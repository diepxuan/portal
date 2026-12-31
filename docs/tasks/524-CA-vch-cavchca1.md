# Task 524: CA — Phiếu thu (CAVchCA1) — sửa SAI nghiệp vụ (báo cáo → voucher)

- **API docs:** [api/027.md](../api/027.md) — READ-ONLY CA1 phiếu thu voucher (2026-12-28)

## Nhóm: CA (Tiền mặt / Ngân hàng) — chứng từ

## Mục tiêu
Menu **04.10.02** "Phiếu thu" (`CAVchCA1`, type=1, active=1) là **VOUCHER**, nhưng
component `Ca\Vch\Cavchca1` trước đây gọi `GlCt::getGLRptNKC03` (**báo cáo** nhật
ký thu tiền = menu 04.20.08) → **sai nghiệp vụ**. Nay port đúng voucher list.

## Trạng thái

- **Status:** DONE (2026-12-27) — component `Ca\Vch\Cavchca1` viết lại thành
  voucher list + view 2 bảng, verify browser thật (200, **122 dòng** tháng 12/2026)
- **Menu:** `04.10.02` (type=1, active=1)
- **DLL:** `CAVchCA1`
- **Bảng:** `CaPh1` / `CaCt1` (`sysVoucherInfo` CA1: `CAPH1`/`CACT1`, menuid `04.10.02`)
- **SP danh sách:** `asCAFilt1` (**2 tham số** `@pKeyPh, @pKeyCt`)
- **SP chi tiết:** `asCAGetCT1` (**3 tham số** `@pMa_cty, @pStt_rec, @pStruct`)

## 🔑 RÀ SOÁT ẢNH (SimbaERP 14.2)

Ảnh `cavchca1-phieu-thu.webp`:
- Header: Mã khách hàng (4HAITHOI) · Địa chỉ · Người giao dịch · Diễn giải ·
  **Tài khoản nợ 1111** · Ngày chứng từ · Số chứng từ · Ngày lập · Tỷ giá
  (VND, 1.00) · **Tổng tiền** (1 300 000)
- Lưới "Chi tiết": Tk có (131) · Tên tài khoản có · Ps có VND · Mã KH ·
  Tên khách · Dư · Diễn giải · B. phận
- Nút: Mới / In / Sửa / Xoá / Copy

Ảnh `cavchca1-tim-kiem.webp` — dialog **Tìm kiếm** gồm: Chứng từ từ ngày → đến
ngày, Chứng từ số, Số tiền từ → đến, Tài khoản nợ, Mã khách hàng, Người giao
dịch (nhóm "Thông tin chung"); TK có, Mã bộ phận, Mã phí, Mã hợp đồng, Mã SPCT,
Diễn giải (nhóm "Thông tin chi tiết").

## Dữ liệu thật (cty 001)

| Phạm vi | Số dòng |
|---|---:|
| `CaPh1` `ma_ct='CA1'` (toàn bộ) | **78.819** |
| Tháng 12/2026 (timer mặc định) | **122** |
| Năm 2026 | **4.082** |

## Giao diện (8 cột danh sách + 8 cột chi tiết)

Danh sách: Số CT · Ngày CT · Mã KH · Tên khách hàng · Diễn giải · TK nợ ·
Tổng tiền (+ nút "Sửa" → `ca.vch.cavchca1.edit`)
Chi tiết: TK có · Tên tài khoản có · Mã KH · Tên khách hàng · B. phận ·
Diễn giải · Ps có VND

## Việc đã làm

1. Viết lại `Ca\Vch\Cavchca1` (asCAFilt1 + asCAGetCT1, filter pMa_kh/pSearch,
   phạm vi ngày theo timer `CatalogService::timerFrom()/timerTo()`)
2. Viết lại view `ca/vch/cavchca1.blade.php` (2 bảng + nút Tìm/Thêm mới/Sửa)
3. Task doc 524 mới

## Ghi chú

- **Không** thêm nút Xoá (SP `asCADelPH1` — chưa verify, và tránh thao tác ghi
  khi chưa có yêu cầu). `Cavchca1Edit` đã có sẵn (route create/edit).
- **CA2 (04.10.05) · CA4 (04.10.11)** cũng đang là báo cáo
  (`Cavchca2`/`Cavchca4` gọi `getGLRptNKC03`) → rà soát round sau.

## Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/ca/vch/cavchca1 → 200
component catalog::ca.vch.cavchca1
headers: # | Số CT | Ngày CT | Mã KH | Tên khách hàng | Diễn giải | TK nợ | Tổng tiền
rows: 124 (122 phiếu tháng 12/2026 + chi tiết), errorMessage=null
```
