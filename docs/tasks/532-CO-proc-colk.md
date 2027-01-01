# Task 532: CO — Nhập phát sinh lũy kế từ khi khởi công (COLK)

- **API docs:** [api/532.md](../api/532.md) — READ-ONLY COLK phát sinh lũy kế (asGetcolk) (2026-12-28)

## Nhóm: CO (Giá thành) — nhập liệu (type=6)

## Mục tiêu
Tạo màn hình Portal cho menu **18.10.14** "Nhập phát sinh lũy kế từ khi khởi
công" (`COLK`, type=6, active=1) — menu active đã có metadata `co.proc.colk`
nhưng chưa có component.

## Trạng thái

- **Status:** DONE (2026-12-27) — component `Co\Proc\Colk` + route
  `co.proc.colk`, verify browser thật (200, **0 dòng**)
- **Menu:** `18.10.14` (type=6, active=1)
- **DLL:** `COLK`
- **Bảng:** `CoLk` (ma_cty, thang, nam, ma_spct, tk, tk_du, ps_no, ps_no_nt,
  ps_co, ps_co_nt)
- **SP đọc:** `asGetcolk` (**6 tham số** `@pMa_cty, @pNam, @pThang, @pMa_spct,
  @pTk, @pTk_du`)

## Form gốc

`frmCoLk` (frmDMComplexView) + `frmCoLkEdit` (frmDMComplexEdit).
`GetData()` = (CompanyID, FinancialYear, **0**, "", "", "").

## Dữ liệu thật (cty 001 & 002)

| Nguồn | Số dòng |
|---|---:|
| `CoLk` | **0** |
| `asGetcolk` (2026 / tháng 12, cả 2 cty) | **0** |

## Giao diện (8 cột)

Mã SPCT · TK · TK đối ứng · PS Nợ · PS Nợ NT · PS Có · PS Có NT

## Việc đã làm

1. `Co\Proc\Colk` (đọc `asGetcolk`, filter Năm/Tháng/Mã SPCT/TK)
2. View `co/proc/colk.blade.php`
3. Cập nhật task doc 342 (SHELL_ONLY → DONE) + task doc 532 mới

## SP CRUD (sysDAOInfo COLK)

`asinscolk`, `asupdcolk`, `asdelcolk` — chưa port.

## Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/co/proc/colk → 200
component catalog::co.proc.colk
headers: # | Mã SPCT | TK | TK đối ứng | PS Nợ | PS Nợ NT | PS Có | PS Có NT
rows: 0 ("Không có phát sinh lũy kế nào."), errorMessage=null
```
