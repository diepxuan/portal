# Task 519: GL — Khai báo kế hoạch ngân sách (GLBudget)

- **API docs:** [api/558.md](../api/558.md) — CRUD GlBudget ngân sách 12 tháng (asGLIns/Upd/DelBudget) (2026-12-28)

## Nhóm: GL (Sổ cái tổng hợp) — ngân sách

## Mục tiêu
Tạo màn hình Portal cho menu **02.10.24** "Khai báo kế hoạch ngân sách"
(`GLBudget`, type=1, active=1) — menu active chưa có component/task doc.

## Trạng thái

- **Status:** DONE (2026-12-27) — component `Gl\Vch\Glbudget` + route
  `gl.vch.glbudget`, verify browser thật (200, **0 dòng** cty 001)
- **Menu:** `02.10.24` (type=1, active=1)
- **DLL:** `GLBudget`
- **SP đọc:** `asGLGetBudget` (**9 tham số**)
- **Nguồn binding:** `sysDAOInfo` table `GLBUDGET`

## Dữ liệu thật (cty 001)

| Tham số | Số dòng |
|---|---:|
| cty 001, 2026 | **0** |

## Giao diện (8 cột)

TK · Tên TK · TK đối ứng · Bộ phận · Mã phí · SPCT · Tổng năm

## Việc đã làm

1. `Gl\Vch\Glbudget` (đọc `asGLGetBudget`, Năm + filter TK)
2. View `gl/vch/glbudget.blade.php`
3. Task doc 254 (BLOCKED → DONE) + task doc 519 mới

## SP CRUD chưa port

`asGLInsBudget`, `asGLUpdBudget`, `asGLDelBudget`.

## Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/gl/vch/glbudget → 200
component catalog::gl.vch.glbudget
headers: # | TK | Tên TK | TK đối ứng | Bộ phận | Mã phí | SPCT | Tổng năm
rows: 0 ("Không có kế hoạch ngân sách nào."), errorMessage=null
```
