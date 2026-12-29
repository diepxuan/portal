# Task 473: FA — Sổ tài sản cố định (FADMTS)

## Nhóm: FA

## Mục tiêu
Port màn hình **Sổ tài sản cố định** (menu `20.10.02`, DLL `FADMTS`) từ
SimbaERP .NET sang Portal.

## Trạng thái

- **Status:** DONE (2026-12-21) — component `Fa\Vch\Fadmts` (route `fa.vch.fadmts`)
- **API docs:** [api/473.md](../api/473.md) — READ-ONLY + Mới/Sửa/Xoá (POST/PUT/DELETE) (2026-12-28)
- **DLL:** `FADMTS.dll`
- **SP:** `asFaGetDMTS` (pMa_cty, pMa_ts, pStruct)

## Menu (1 menu active)

| Menu | Route | Tên |
|---|---|---|
| `20.10.02` | `fa.vch.fadmts` | Sổ tài sản cố định |

## Việc đã làm

1. `Fa\Vch\Fadmts` — Livewire component (thư mục `Fa\Vch` **tạo mới**)
2. View `fa/vch/fadmts.blade.php` — bảng 10 cột + filter mã TS

## Bằng chứng verify browser thật (2026-12-21, cty 002)

```
/hethong/company → selectCompany('002')
/simba/fa/vch/fadmts → HTTP 200
component catalog::fa.vch.fadmts
header "Sổ tài sản cố định" | 1 kết quả
dòng đầu: TS001 | mặt bằng showroom | cái | 1 | VietNam | 2020 | 2020-03-02
```

### SP

`asFaGetDMTS` (pMa_cty, pMa_ts, pStruct) → 60 cột

| cty | Số dòng |
|---|---:|
| 001 | **0** |
| 002 | **1** |

### Bảng dữ liệu

`FaDmTs`: cty 002 = **1 dòng** (TS001), cty 001 = 0 dòng.

Cột chính: ma_ts, ten_ts, dvt, so_luong, nha_cc, nuoc_sx, nam_sx, ngay_dvsd,
cong_suat, ma_bpsd, ma_spct, ma_phi, tk_ts, tk_kh, tk_cp, ...

## Ghi chú

- Chỉ cty 002 có dữ liệu → phải chuyển công ty qua `/hethong/company` khi verify.
- Task 244 (`FaDmTs` dictionary) đã DONE — bảng dùng chung.
- Menu 20.10.02 có `sysReportInfo` row → SP `asFaGetDMTS`.


---

## Cập nhật (2026-12-28 — task 591): thêm CRUD (Mới/Sửa/Xoá) + fix 3 wrapper

`Fa\Vch\FadmtsEdit` + nút Mới/Sửa/Xoá (task 591).
DLL `frmFADMTS : frmDMView` **ẩn** `cmdChgCode`, `cmdPrint` → KHÔNG Đổi mã,
KHÔNG In; `frmFADMTSEdit` bind 24 field (ma_ts, ten_ts, Dvt, nha_cc, nuoc_sx,
cong_suat, nam_sx, so_luong, ngay_dvsd, ngay_tang, ma_tg_ts, ngay_bdkh,
ngay_gt_cl, ngay_dc, ld_dc, So_ct, Ngay_ct, ma_nhts1/2/3, ma_phi, ma_spct,
Ma_bpsd, st_kh).
SP: `asFaInsDMTS` (**56**), `asFaUpdDMTS` (**56**, pLUser), `asFaDelDMTS` (3 —
xoá cả FaDmTs1/FaDmLk/FaDtSd).
🐛 **3 wrapper bug**: `AsFaInsDMTS`, `AsFaUpdDMTS`, `AsFaDelDMTS` thiếu `pRet`.
Dữ liệu thật cty 002: **FaDmTs = 1 dòng** (TS001 — mặt bằng showroom, 60 cột);
cty 001 = 0 dòng.
Verify 3 route: list 200 (1 row, btns Mới/Sửa/Xoá), create 200
(`Thêm tài sản cố định` 36 field), edit 200 (`Sửa tài sản cố định`,
TS001/mặt bằng showroom/VietNam/BPBH, btns Nhận/Xoá).
