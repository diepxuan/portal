# Task 465: SO — Phiếu nhập hàng bán bị trả lại (SOVchSO4)

## Nhóm: SO

## Mục tiêu
Port màn hình **Phiếu nhập hàng bán bị trả lại** (menu `06.10.11`, DLL
`SOVchSO4`) từ SimbaERP .NET sang Portal.

## Trạng thái

- **Status:** DONE (2026-12-21) — component `So\Vch\Sovchso4` (route `so.vch.sovchso4`)
- **API docs:** [api/465.md](../api/465.md) — READ-ONLY 3 endpoint, phân trang (2026-12-12)
- **Nguồn phát hiện:** rà `sysMenu` active=1 có route metadata nhưng chưa có component
- **DLL:** `SOVchSO4.dll`
- **SP:** `asSoFilt4` (danh sách) + `asSOGetCT4` (chi tiết)

## Menu (1 menu active)

| Menu | Route | Tên |
|---|---|---|
| `06.10.11` | `so.vch.sovchso4` | Phiếu nhập hàng bán bị trả lại |

## Việc đã làm

1. `So\Vch\Sovchso4` — Livewire master-detail
2. View `so/vch/sovchso4.blade.php` — header 9 cột + chi tiết 7 cột

## Bằng chứng verify browser thật (2026-12-21)

- HTTP **200**, component `catalog::so.vch.sovchso4`
- **4.127 kết quả** header (cty 001)
- dòng đầu: `00014 | 2016-10-01 | 3HIENMUNG | Hiền Mừng | lui xe 01593`
- chi tiết (1 dòng): `CTD14 | Chiếu trúc đen 14 | Chiếc | 1.0000`

### SP

| SP | Tham số | Kết quả |
|---|---|---|
| `asSoFilt4` | `pKeyPh`, `pKeyCt` (SQL WHERE) | **4.127 dòng** / 64 cột |
| `asSOGetCT4` | `pMa_cty`, `pStt_rec`, `pStruct` | 2 dòng / 76 cột |

### Bảng dữ liệu

`SoPh4` = 4.127 dòng (cty 001), `SoCt4` = 6.183 dòng.

Cột chi tiết đúng: ma_cty, stt_rec, stt_rec0, ma_vt, ten_vt, dvt, so_luong,
**gia**, **tien** (không có `gia_nt0`/`tien0` như PO4).

## Ghi chú

- Cùng pattern Filt SP với PO4 (task 463) / PO5 (task 464):
  `pKeyPh`/`pKeyCt` là **đoạn SQL WHERE**.
- `asSOGetCT4` trả cột `gia` + `tien` (khác PO4 dùng `tien0`).


---

## Cập nhật (2026-12-28 — task 587): thêm CRUD (Mới/Sửa/Xoá) + cap 300 dòng

`So\Vch\Sovchso4Edit` + nút Mới/In/Sửa/Xoá (task 587).
SP: `asSOInsPH4` (**57**), `asSOUpdPH4` (**55**), `asSODelPH4` (4),
`asSOInsCT4` (**52**), `asSODelCT4` (3), `asSOGetPH4` (4), `asSOGetCT4` (3).
🐛 **5 wrapper bug**: `AsSOInsPH4` (thiếu `pRet` output), `AsSOUpdPH4`,
`AsSODelPH4`, `AsSOInsCT4`, `AsSODelCT4` (pRet dạng input) → output.
⚠️ 2 lỗi runtime: `AsGetSoCt::call()` trả **string** (không phải Collection);
list cty 001 = **4.130 dòng** → 30s timeout → **cap 300 dòng** hiển thị.
Dữ liệu thật: SOPH4 = **4.130 dòng**, SOCT4 = **6.186 dòng**; mới nhất
`so_ct=00126 / 3LUHN / 2026-12-13 / "lui hàng xe 05605" / t_tt=350.000`.
Verify 3 route: list 200 (300 rows, Mới/In/Sửa/Xoá), create 200 (18 label),
edit 200 (3LUHN/00126/2026-12-13, 1 detail row).
Còn thiếu: tab Hạch toán/Thuế gtgt + hộp tìm kiếm nâng cao.
