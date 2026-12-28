# Task 463: PO — Phiếu chi phí mua hàng (POVchPO4)

## Nhóm: PO

## Mục tiêu
Port màn hình **Phiếu chi phí mua hàng** (menu `10.10.20`, DLL `POVchPO4`) từ
SimbaERP .NET sang Portal.

## Trạng thái

- **Status:** DONE (2026-12-21) — component `Po\Vch\Povchpo4` (route `po.vch.povchpo4`)
- **API docs:** [api/463.md](../api/463.md) — READ-ONLY 3 endpoint master-detail (2026-12-12)
- **Nguồn phát hiện:** rà `sysMenu` active=1 có route metadata nhưng chưa có component
- **DLL:** `POVchPO4.dll`
- **SP:** `asPOFilt4` (danh sách) + `asPOGetCt4` (chi tiết)

## Menu (1 menu active)

| Menu | Route | Tên |
|---|---|---|
| `10.10.20` | `po.vch.povchpo4` | Phiếu chi phí mua hàng |

## Việc đã làm

1. `Po\Vch\Povchpo4` — Livewire master-detail
2. View `po/vch/povchpo4.blade.php` — bảng header 9 cột + chi tiết 7 cột
3. **Phát hiện cách gọi Filt SP:** `pKeyPh` / `pKeyCt` là **đoạn SQL WHERE**
   (không phải giá trị) — wrapper `AsPOFilt3` có helper `keyPh()`/`keyCt()`,
   `AsPOFilt4` chưa có `callWithDataSets` → dùng `call()`.
4. **Wrapper class đúng:** `AsPOGetCt4` (không phải `AsPOGetCT4`).

## Bằng chứng verify browser thật (2026-12-21)

- HTTP **200**, component `catalog::po.vch.povchpo4`
- **40 kết quả** header (cty 001)
- dòng đầu: `00011 | 2016-10-01 | CPVANCHUYEN | Chi phí cước xe bốc vác | Cước xe handada`
- chi tiết: **4 dòng** (theo chứng từ đang chọn)

### SP

| SP | Tham số | Kết quả |
|---|---|---|
| `asPOFilt4` | `pKeyPh`, `pKeyCt` (SQL WHERE) | **40 dòng** / 44 cột |
| `asPOGetCt4` | `pMa_cty`, `pStt_rec`, `pStruct` | **3–4 dòng** / 47 cột |

### Bảng dữ liệu

- `PoPh4` — 40 dòng (cty 001), cột: ma_cty, stt_rec, ma_ct, ma_kh, dia_chi,
  nguoi_gd, ma_httt, tk_pt, dien_giai, so_ct, ngay_ct, t_tien0, t_cp, t_thue, t_tt, ...
- `PoCt4` — 238 dòng

## Ghi chú

- Filt SP dùng dynamic SQL: `pKeyPh` phải là đoạn điều kiện như
  `ma_cty = '001' and ma_ct = 'PO4'` (escape single quote bằng `''`).
- `asPOGetCt4` trả cột `tien0` (không phải `gia`) + `cp` (chi phí).


---

## Cập nhật (2026-12-28 — task 585): thêm CRUD (Mới/Sửa/Xoá)

`Po\Vch\Povchpo4Edit` + nút Mới/In/Sửa/Xoá (task 585).
SP: `asPOInsPH4`/`asPOUpdPH4` (**35**), `asPODelPH4` (4), `asPOInsCT4` (**40**),
`asPODelCT4` (3), `asPOGetPH4` (4), `asPOGetCT4` (3 — class PHP `AsPOGetCt4`).
🐛 **3 wrapper bug**: `AsPOUpdPH4`/`AsPODelPH4`/`AsPOInsCT4` truyền `pRet` dạng
input → đổi thành output.
Dữ liệu thật cty 001: POPH4 = **40 dòng**, POCT4 = **238 dòng**; bản ghi mới nhất
`so_ct=00031 / CPVANCHUYEN / 2022-08-07 / t_cp=6.475.000` (8 dòng chi tiết).
Verify 3 route: list 200 (40 rows, 4 det, btns Mới/In/Sửa/Xoá), create 200
(`Thêm phiếu chi phí mua hàng` 11 label), edit 200 (CPVANCHUYEN/00031/2022-08-07,
**8 detail rows**).
Còn thiếu: tab Chi phí/Hạch toán/Thuế gtgt + nút Chị tiền + hộp tìm kiếm nâng cao.
