# Task 472: GL — Khai báo cách đánh chứng từ ghi sổ (GLDMCTGS)

## Nhóm: GL

## Mục tiêu
Port màn hình **Khai báo cách đánh chứng từ ghi sổ** (menu `02.20.02`, DLL
`GLDMCTGS`) từ SimbaERP .NET sang Portal.

## Trạng thái

- **Status:** DONE (2026-12-21) — component `Gl\Rpt\Gldmctgs` (route `gl.rpt.gldmctgs`)
- **API docs:** [api/472.md](../api/472.md) — READ-ONLY 2 endpoint, cột động (2026-12-12)
- **DLL:** `GLDMCTGS.dll`
- **SP:** `asGLGetDMCTGS` (pMa_cty, pMa_ct)

## Menu (1 menu active)

| Menu | Route | Tên |
|---|---|---|
| `02.20.02` | `gl.rpt.gldmctgs` | Khai báo cách đánh chứng từ ghi sổ |

## Việc đã làm

1. `Gl\Rpt\Gldmctgs` — `extends AbstractReport`
2. View `gl/rpt/gldmctgs.blade.php` + filter `gl/rpt/filters/gldmctgs.blade.php`
3. **Override `validateReport()`** — SP không có tham số ngày nên bỏ validation ngày
4. Filter `pMa_ct`

## Bằng chứng verify browser thật (2026-12-21, cty 001)

```
/simba/gl/rpt/gldmctgs → HTTP 200
component catalog::gl.rpt.gldmctgs
click "Thực hiện" → 26 dòng / 15 cột
dòng đầu: 0 | 001 | AP4 | ... (lọc theo ma_ct)
```

### SP

`asGLGetDMCTGS` (pMa_cty, pMa_ct) → **26 dòng** (cả cty 001 + cty 002)

Cột: tag, ma_cty, ma_ct, tk, ten_tk, ten_ctgs, so_hieu, ngay, stt, ksd,
cuser, cdate, luser, ldate

### Bảng dữ liệu

`GldmCtgs` = 26 dòng (cả 2 cty).

## Ghi chú

- `asGLGetDMCTGS` chỉ 2 tham số (không có ngày) → component override
  `validateReport()` (rỗng) để không bị bắt buộc nhập ngày.
- Filter `pMa_ct` (vd `AP4`).
