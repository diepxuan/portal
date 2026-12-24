# Task 473: FA — Sổ tài sản cố định (FADMTS)

## Nhóm: FA

## Mục tiêu
Port màn hình **Sổ tài sản cố định** (menu `20.10.02`, DLL `FADMTS`) từ
SimbaERP .NET sang Portal.

## Trạng thái

- **Status:** DONE (2026-12-21) — component `Fa\Vch\Fadmts` (route `fa.vch.fadmts`)
- **API docs:** [api/473.md](../api/473.md) — READ-ONLY 2 endpoint (2026-12-12)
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
