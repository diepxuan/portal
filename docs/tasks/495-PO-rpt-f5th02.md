**API docs:** [api/495.md](../api/495.md) — READ-ONLY asPORptF5TH02 (2026-12-28)

# Task 495: PO — F5 Tổng hợp mua hàng theo kỳ (PORptF5TH02)

## Nhóm: PO (Mua hàng)

## Mục tiêu
Tạo màn hình Portal cho menu **10.80.08** "F5 - Tổng hợp mua hàng theo kỳ"
(SP `asPORptF5TH02`) — menu active chưa có route / chưa có task doc.

## Trạng thái

- **Status:** DONE (2026-12-27) — component `Po\Rpt\Porptf5th02` + route
  `po.rpt.porptf5th02`, verify browser thật (**0 dòng** với PO2 kỳ 12/2026)
- **Menu:** `10.80.08` — "F5 - Tổng hợp mua hàng theo kỳ" (`type = ''`)
- **SP:** `asPORptF5TH02` — **8 tham số** (wrapper **đã fix** trong PR #662)

## 🔑 BUG WRAPPER ĐÃ SỬA (PR #662, cherry-pick)

`AsPORptF5TH02::call()` gửi **9 key**, SP chỉ có **8 param** → thừa **`pKy`** →
SQL error **"Procedure or function asPORptF5TH02 has too many arguments
specified"**. Đã bỏ `pKy` (cả `call()` và `callWithParams()`).

## Tham số SP — 8/8

`@pma_cty, @pLoai, @pMa_ct, @pThang, @pNam, @pSo_ky, @pMa_nt, @pMa_vt`

⚠️ **`pma_cty` chữ thường**. **Comment SP**: `@pLoai` — `'THANG'` theo tháng /
`'QUY'` theo quý / `'NAM'` theo năm; `@pMa_ct` mẫu `'PO2'`.

## 🔑 Menu F5 `sysMenu.type = ''` → không tự sinh route

```php
'10.80.08' => [
    'route_name'  => 'po.rpt.porptf5th02',
    'url'         => '/simba/po/rpt/porptf5th02',
    'source_type' => self::TYPE_REPORT,
],
```

## Dữ liệu thật (cty 001)

| Tham số | Số dòng |
|---|---:|
| `pMa_ct='PO2'`, `pThang=12`, `pNam=2026`, `pSo_ky=1`, `pLoai='THANG'` | **0** |

→ 0 dòng là **đúng dữ liệu** (PO chỉ có PO2/PO6 ít dòng; `soct` cty 001 chỉ
SO3/SO4 có data — xem đợt 108).

## Giao diện (8 field)

Tiêu đề · **Loại kỳ** (combo THANG/QUY/NAM) · Mã chứng từ · Tháng · Năm ·
Số kỳ · Mã ngoại tệ · Mã vật tư

## Việc đã làm

1. Cherry-pick fix wrapper `AsPORptF5TH02` (từ PR #662)
2. `Po\Rpt\Porptf5th02` (`extends AbstractReport`, 7 prop)
3. View `po/rpt/porptf5th02.blade.php` + filter `po/rpt/filters/porptf5th02.blade.php`
4. Route override `10.80.08` trong `SimbaMenuRouteMetadata`

## Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/po/rpt/porptf5th02 → 200
component catalog::po.rpt.porptf5th02, default pThang=12, pNam=2026
labels: Tiêu đề | Loại kỳ | Mã chứng từ | Tháng | Năm | Số kỳ | Mã ngoại tệ | Mã vật tư
submit pMa_ct='PO2' → 0 dòng, errorMessage=null (KHÔNG còn "too many arguments")
```
