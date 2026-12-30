# Task 465: SO — Phiếu nhập hàng bán bị trả lại (SOVchSO4)

## Nhóm: SO

## Mục tiêu
Port màn hình **Phiếu nhập hàng bán bị trả lại** (menu `06.10.11`, DLL
`SOVchSO4`) từ SimbaERP .NET sang Portal.

## Trạng thái

- **Status:** DONE (2026-12-21) — component `So\Vch\Sovchso4` (route `so.vch.sovchso4`)
- **API docs:** [api/465.md](../api/465.md) — READ-ONLY + tìm kiếm nâng cao 16 tiêu chí (2026-12-28)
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

## Cập nhật (2026-12-28 — task 599): lưới chi tiết đầy đủ 15 cột theo ảnh

Ảnh `so4-phieu-nhap-hang-ban-tra-lai.webp` có 15 cột chi tiết; Portal trước chỉ 7.
`asSOGetCT4` trả đủ `ma_kho, ton_kho, gia2, tien2, tl_ck, tien_ck, ts_gtgt,
thue_gtgt, tk_gv, ten_tk_gv, ma_nvkd, ten_nvkd`.
⚠️ **Giá/Tiền bán nằm ở `gia2`/`tien2`** (không phải `gia`/`tien` = 0).
Đã map + hiển thị lưới 15 cột
(`# / Mã hàng / Tên hàng / Đvt / Kho / Tồn / Số lượng / Giá VND / Tiền bán VND /
%CK / C.Khấu VND / %VAT / VAT VND / TK giá vốn / NVKD`).
Verify browser: detailRow `CTD14 / Chiếu trúc đen 14 / Chiếc / KXE01593 / 1 /
1.0000 / 460,000.00 / 460,000.00 / 632`.
Còn thiếu: 2 cột `Giá vốn VND`/`Tiền vốn VND` (SP không trả tiền vốn).

## Cập nhật (2026-12-28 — task 596): hộp **Tìm kiếm** nâng cao (16 tiêu chí)

Ảnh `so4-tim-kiem.webp` có dialog `frmSoVchSO4Find : frmVoucherFind`.
Thêm vào `So\Vch\Sovchso4`: 16 property + `toggleFilter/applyFilter/clearFilter/hasFilter`.
`$keyPh`: `ngay_ct`, `so_ct`, `t_tt_nt`, `ma_httt`, `nguoi_gd` (%..%), `dien_giai` (%..%), `ma_kh`.
`$keyCt` (SOCT4): `ma_lo` (Tag `MA_LO`), `tk_tl`, `tk_gv`, `ma_nvkd`, `ma_vt`, `ma_hd`,
`ma_kho`, `tk_vt`, `ma_bp`.
Verify browser: panel 16 label + 4 button; `ngay_ct >= 2026-12-01` → Nhận →
total **4130 → 6**, panel đóng.
⚠️ `main` chưa có cap 300 dòng (cap nằm ở PR #780 task 587).
