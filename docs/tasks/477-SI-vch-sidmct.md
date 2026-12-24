# Task 477: SI — Khai báo các màn hình nhập chứng từ (SIDMCT)

## Nhóm: SI

## Mục tiêu
Port màn hình **Khai báo các màn hình nhập chứng từ** (menu `90.10.02`, DLL
`SIDMCT`) từ SimbaERP .NET sang Portal.

## Trạng thái

- **Status:** DONE (2026-12-21) — component `Si\Vch\Sidmct` (route `si.vch.sidmct`)
- **API docs:** [api/477.md](../api/477.md) — READ-ONLY 2 endpoint (2026-12-12)
- **DLL:** `SIDMCT.dll`
- **SP:** `asSIGetDMCT` (pMa_cty, pMa_ct, pPhan_he, pLanguage, pStruct)

## Menu (1 menu active)

| Menu | Route | Tên |
|---|---|---|
| `90.10.02` | `si.vch.sidmct` | Khai báo các màn hình nhập chứng từ |

## Việc đã làm

1. `Si\Vch\Sidmct` — Livewire component
2. View `si/vch/sidmct.blade.php` — bảng 9 cột + filter phân hệ/mã CT

## Bằng chứng verify browser thật (2026-12-21, cty 001)

```
/simba/si/vch/sidmct → HTTP 200
component catalog::si.vch.sidmct
header "Khai báo các màn hình nhập chứng từ" | 31 kết quả
dòng đầu: AP4 | AP | Phiếu bù trừ công nợ phải trả | GL1
```

### SP

`asSIGetDMCT` (pMa_cty, pMa_ct, pPhan_he, pLanguage, pStruct) → **31 dòng** /
31 cột (cả 2 cty).

| SP khác | Params | Kết quả |
|---|---|---|
| `asSIGetDMCTByMa_Ct` | pMa_cty, pMa_ct, pLanguage | 1 dòng (khi biết `ma_ct`) |
| `asSiGetDmCt4ReOrderVN` | pMa_cty, pNgay1, pNgay2, pLanguage | — |

### Bảng dữ liệu

`SiDmCt` = **51 dòng** (cty 001 và cty 002).

Cột: ma_cty, ma_ct, phan_he, ma_ct_me, ten_ct, tk_no, tk_co, ma_nt, so_lien,
stt_nkc, stt_ntxt, ct_dc, loc_nsd, vv, spct, phi, bp, lo, sp_post, sp_process,
ph, ct, sd, nxt, menuid, vn_prefix, vn_postfix, vn_sequence, vn_pattern, ...

## Ghi chú

- Task 094 (SIDMCT) cùng DLL — đã DONE cùng ngày, cùng component/route.
- `SiDmCt` 51 dòng → SP chỉ trả 31 dòng (lọc `pLanguage`/`pStruct='0'`).
- 4 menu con khác (`04.90.14`, `06.90.53`, `10.90.83`, `14.90.41`) đều
  `active=0` → thuộc 13 task menu-dang-tat (384–394).
