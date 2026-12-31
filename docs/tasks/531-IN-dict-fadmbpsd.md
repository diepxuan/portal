# Task 531: IN — Bộ phận sử dụng công cụ (FADMBPSD), menu 14.90.29

- **API docs:** [api/129.md](../api/129.md) — alias IN kế thừa CRUD FaDmBpsd (2026-12-28)

## Nhóm: IN (Tồn kho) — danh mục (type=2)

## Mục tiêu
Menu **14.90.29** "Bộ phận sử dụng công cụ" (`FADMBPSD`, type=2, active=1) có
metadata route `in.dict.fadmbpsd` nhưng **thiếu Livewire class** → trang render
shell SimbaPage không có component. Tạo alias `In\Dict\Fadmbpsd`.

## Trạng thái

- **Status:** DONE (2026-12-27) — component `In\Dict\Fadmbpsd` (alias của
  `Fa\Dict\Fadmbpsd`), verify browser thật (200 + component)
- **Menu:** `14.90.29` (type=2, active=1)
- **DLL:** `FADMBPSD` / `frmFADMBPSD`
- **SP:** `asFAGetDMBPSD` (**3 tham số** `@pMa_cty, @pMa_bpsd, @pStruct`)
- **Bảng:** `FaDmBpsd` (3 dòng cty 002, **0 dòng cty 001**)

## Cùng danh mục với menu 20.90.08

`20.90.08` (FA) đã có `Fa\Dict\Fadmbpsd` (task 129). Menu `14.90.29` (IN) là
**cùng danh mục** `FADMBPSD` — nay thêm alias:

```php
namespace Diepxuan\Catalog\Http\Livewire\In\Dict;
use Diepxuan\Catalog\Http\Livewire\Fa\Dict\Fadmbpsd as BaseFadmbpsd;
class Fadmbpsd extends BaseFadmbpsd {}
```

## Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/in/dict/fadmbpsd → 200
  components: catalog::in.dict.fadmbpsd
/simba/fa/dict/fadmbpsd → 200
  components: catalog::fa.dict.fadmbpsd
```

(cả 2 đều 200 — trước đây `in.dict.fadmbpsd` chỉ có shell SimbaPage, không có
component `in.dict.fadmbpsd`)

## Ghi chú

- `FaDmBpsd` = 3 dòng (cty 002) → cty 001 hiển thị 0 dòng (đúng dữ liệu).
- View dùng chung `catalog::fa.dict.fadmbpsd` (qua base class).
