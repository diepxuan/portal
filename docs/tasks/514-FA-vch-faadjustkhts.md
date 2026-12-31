# Task 514: FA — Điều chỉnh khấu hao tài sản (FAAdjustKHTS)

- **API docs:** [api/566.md](../api/566.md) — EDIT-ONLY FaAdjustKHTS điều chỉnh KH (asFAUpdKHTS) (2026-12-28)

## Nhóm: FA (Tài sản cố định) — chứng từ

## Mục tiêu
Tạo màn hình Portal cho menu **20.10.26** "Điều chỉnh khấu hao tài sản"
(`FAAdjustKHTS`, type=1, active=1) — menu active chưa có component/task doc.

## Trạng thái

- **Status:** DONE (2026-12-27) — component `Fa\Vch\Faadjustkhts` + route
  `fa.vch.faadjustkhts`, verify browser thật (200, **0 dòng** cty 001)
- **Menu:** `20.10.26` (type=1, active=1)
- **DLL:** `FAAdjustKHTS`
- **SP đọc:** `asFAGetKHTS` (**4 tham số** `@pMa_cty, @pNam, @pThang, @pMa_ts`)
- **Nguồn binding:** `sysDictionaryComplexInfo` code_name `MA_FADCKH` → table
  `FAKHTS`

## Dữ liệu thật

| Tham số | Số dòng |
|---|---:|
| cty 001, 2020/3 | **0** |
| cty 002, 2020/3 | **1** (30 cột) |
| cty 001, 2026/12 (mặc định) | **0** |

## Giao diện (9 cột)

Mã TS · Tên tài sản · Mã đánh giá · Nguyên giá · KH tháng · GT đã KH ·
GT còn lại · Sửa KH

## Việc đã làm

1. `Fa\Vch\Faadjustkhts` (đọc `asFAGetKHTS`, filter `pMa_ts`, chọn Năm/Tháng)
2. View `fa/vch/faadjustkhts.blade.php`
3. Cập nhật task doc 240 (SHELL_ONLY → DONE) + task doc 514 mới

## SP sửa/xoá chưa port

`asFAUpdKHTS`, `asFAChkThoiKHTS`, `asFaDelDungKH` …

## Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/fa/vch/faadjustkhts → 200
component catalog::fa.vch.faadjustkhts
headers: # | Mã TS | Tên tài sản | Mã đánh giá | Nguyên giá | KH tháng
  | GT đã KH | GT còn lại | Sửa KH
rows: 0, pNam=2026 pThang=12, errorMessage=null
```
