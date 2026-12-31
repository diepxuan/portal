# Task 515: FA — Sổ công cụ dụng cụ (FADMCC)

- **API docs:** [api/567.md](../api/567.md) — CRUD FaDmcc sổ CCDC (asFAIns/Upd/DelDMCC) (2026-12-28)

## Nhóm: FA (Tài sản cố định) — công cụ dụng cụ

## Mục tiêu
Tạo màn hình Portal cho menu **20.15.02** "Sổ công cụ dụng cụ" (`FADMCC`,
type=1, active=1) — menu active chưa có component/task doc.

## Trạng thái

- **Status:** DONE (2026-12-27) — component `Fa\Vch\Fadmcc` + route
  `fa.vch.fadmcc`, verify browser thật (200, **0 dòng** cty 001)
- **Menu:** `20.15.02` (type=1, active=1)
- **DLL:** `FADMCC`
- **SP đọc:** `asFaGetDMCC` (**2 tham số** `@pMa_cty, @pMa_cc`)
- **Nguồn binding:** `sysDictionaryComplexInfo` code_name `MA_CC` → table `FADMCC`

## Dữ liệu thật

| Nguồn | Số dòng |
|---|---:|
| `FaDmCc` cty 001 | **0** |
| `FaDmCc` cty 002 | **0** |

## Giao diện (9 cột)

Mã CC · Số CT · Ngày CT · Tên công cụ · ĐVT · Số lượng · Nguyên giá · GT còn lại

## Việc đã làm

1. `Fa\Vch\Fadmcc` (đọc `asFaGetDMCC`, filter `pMa_cc`)
2. View `fa/vch/fadmcc.blade.php`
3. Task doc 241 (BLOCKED → DONE) + task doc 515 mới

## SP CRUD chưa port

`asfaInsdmcc`, `asfaUpddmcc`, `asfaDeldmcc` (chờ dữ liệu để verify).

## Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/fa/vch/fadmcc → 200
component catalog::fa.vch.fadmcc
headers: # | Mã CC | Số CT | Ngày CT | Tên công cụ | ĐVT | Số lượng
  | Nguyên giá | GT còn lại
rows: 0 ("Không có công cụ dụng cụ nào."), errorMessage=null
```
