# Task 516: FA — Điều chuyển tài sản (FAChuyenTS)

- **API docs:** [api/565.md](../api/565.md) — CRUD FaChuyenTS điều chuyển TS (asFAIns/Upd/DelDTSD) (2026-12-28)

## Nhóm: FA (Tài sản cố định) — chứng từ

## Mục tiêu
Tạo màn hình Portal cho menu **20.10.17** "Điều chuyển tài sản" (`FAChuyenTS`,
type=1, active=1) — menu active chưa có component/task doc.

## Trạng thái

- **Status:** DONE (2026-12-27) — component `Fa\Vch\Fachuyents201017` + route
  `fa.vch.fachuyents201017`, verify browser thật (200, **0 dòng** cty 001)
- **Menu:** `20.10.17` (type=1, active=1)
- **DLL:** `FAChuyenTS` (2 menu: 20.10.08 active=0 "Chuyển tài sản cố định" +
  20.10.17 active=1 "Điều chuyển tài sản")
- **SP đọc:** `asFAGetDTSD` (**1 tham số** `@pMa_cty`)
- **Nguồn binding:** `sysDictionaryComplexInfo` code_name `FAChuyenTS` →
  table `FADTSD`

## 🔑 Route name có suffix menuid

Vì 2 menu cùng DLL `FAChuyenTS` → metadata gắn suffix:
`fa.vch.fachuyents201008` (20.10.08) và `fa.vch.fachuyents201017` (20.10.17).
→ Class phải đặt **`Fachuyents201017`** (không phải bare `Fachuyents`).

## Dữ liệu thật (cty 001)

| Nguồn | Số dòng |
|---|---:|
| `asFAGetDTSD` | **0** |

**Lý do 0**: `FaDtsd` 6 dòng toàn cty 002 + `is_dmts=1`.

## Giao diện (10 cột)

Mã TS · Ngày chuyển · Loại chuyển · Mã BPSD · Mã SPCT · Mã phi · TK TS ·
TK KH · TK CP

## Việc đã làm

1. `Fa\Vch\Fachuyents201017` (đọc `asFAGetDTSD`, filter `pMa_ts`)
2. View `fa/vch/fachuyents201017.blade.php`
3. Cập nhật task doc 238 (SHELL_ONLY → DONE) + task doc 516 mới

## Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/fa/vch/fachuyents201017 → 200
component catalog::fa.vch.fachuyents201017
headers: # | Mã TS | Ngày chuyển | Loại chuyển | Mã BPSD | Mã SPCT | Mã phi
  | TK TS | TK KH | TK CP
rows: 0 ("Không có chuyển tài sản nào."), errorMessage=null
```
