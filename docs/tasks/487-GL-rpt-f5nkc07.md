# Task 487: GL — F5 Sổ chữ T một tài khoản (F5GLRptNKC07)

## Nhóm: GL

## Mục tiêu
Port màn hình **F5 Sổ chữ T một tài khoản** (menu `02.80.08`, DLL
`F5GLRptNKC07`) từ SimbaERP .NET sang Portal.

## Trạng thái

- **Status:** DONE (2026-12-21) — component `Gl\Rpt\Glrptf5nkc07` (route `gl.rpt.glrptf5nkc07`)
- **API docs:** [api/487.md](../api/487.md) — READ-ONLY báo cáo (2026-12-12)
- **DLL:** `F5GLRptNKC07.dll`
- **SP:** `asF5GLRptNKC07` (5 tham số)

## Menu (1 menu active)

| Menu | Route | Tên |
|---|---|---|
| `02.80.08` | `gl.rpt.glrptf5nkc07` | F5 - Sổ chữ T một tài khoản |

## Việc đã làm

1. `Gl\Rpt\Glrptf5nkc07` (`extends AbstractReport`, 4 props)
2. View `gl/rpt/glrptf5nkc07.blade.php` + filter `gl/rpt/filters/glrptf5nkc07.blade.php`
3. `MENU_ROUTE_OVERRIDES['02.80.08']` — map thủ công (menu `type=''`, như task 486)

## Bằng chứng verify browser thật (2026-12-21, cty 001)

```
/simba/gl/rpt/glrptf5nkc07 → HTTP 200
component catalog::gl.rpt.glrptf5nkc07
kỳ 2026-01-01..2026-12-31 → click "Thực hiện" → "24 dòng dữ liệu"
```

| # | tk_du | ten_tk_du | ps_no | ps_co |
|---:|---|---|---:|---:|
| 1 | (tổng) | `#GLRpt_DD` | 3.319.741.441 | 11.544.886.097 |
| 2 | `111` | Tiền mặt | 7.278.372.639 | 19.509.039.738 |
| 3 | `1111` | Tiền Việt Nam | 7.278.372.639 | 19.509.039.738 |
| 4 | `112` | Tiền gửi ngân hàng | 12.733.047.816 | 160.270.627 |
| 5 | `1121` | Tiền Việt Nam | 12.733.047.816 | 160.270.627 |
| 6 | `11211` | Tiền VND gửi NH - Vietinbank PTX | 12.185.838.816 | 160.270.627 |
| 7 | `11217` | Tiền VND gửi NH - Tran Ngoc Duc | 547.209.000 | 0 |

### SP `asF5GLRptNKC07` (5 tham số)

| Tham số | Ghi chú |
|---|---|
| `pMa_Cty` | cty |
| `pTk` | tài khoản (`''` = tất cả, dạng cây) |
| `Ngay_ct1` | **KHÔNG có tiền tố `p`** |
| `Ngay_ct2` | **KHÔNG có tiền tố `p`** |
| `pMa_nt` | ngoại tệ |

| | cty 001 | cty 002 |
|---|---:|---:|
| Số dòng (kỳ 2026) | **24** | **7** |
| Cột | 14 | 14 |

Cột: tk_du, ps_no_nt, ps_co_nt, ps_no, ps_co, ten_tk_du, bac_tk, tk_me,
chi_tiet, ma_nt, fSort, _Type, bold, has_sysmsg

## Ghi chú

- SP trả dạng **cây tài khoản** (`bac_tk`, `tk_me`, `chi_tiet`) — `tk_du=''` là
  dòng tổng (`#GLRpt_DD`), các dòng sau là tài khoản con.
- Wrapper `AsF5GLRptNKC07` map đúng tên tham số `Ngay_ct1`/`Ngay_ct2`.
- Dùng `''` (không dùng `null`) cho tham số lọc — như bài học task 486.
