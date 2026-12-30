**API docs:** [api/494.md](../api/494.md) — READ-ONLY asSORptF5TH02 (2026-12-28)

# Task 494: SO — F5 Tổng hợp bán hàng theo kỳ (SORptF5TH02)

## Nhóm: SO (Bán hàng)

## Mục tiêu
Tạo màn hình Portal cho menu **06.80.02** "F5 - Tổng hợp bán hàng theo kỳ"
(SP `asSORptF5TH02`) — menu active chưa có route / chưa có task doc.

## Trạng thái

- **Status:** DONE (2026-12-27) — component `So\Rpt\Sorptf5th02` + route
  `so.rpt.sorptf5th02`, verify browser thật (**466 dòng / 15 cột**)
- **Menu:** `06.80.02` — "F5 - Tổng hợp bán hàng theo kỳ" (`type = ''`)
- **SP:** `asSORptF5TH02` — **8 tham số** (wrapper **đã fix** trong PR #662)

## 🔑 BUG WRAPPER ĐÃ SỬA (PR #662)

`AsSORptF5TH02::call()` gửi **9 key**, SP chỉ có **8 param** → thừa **`pKy`** →
SQL Server error **"Procedure or function asSORptF5TH02 has too many arguments
specified"**. Đã bỏ `pKy` (cả `call()` và `callWithParams()`).

⚠️ PR #662 **chưa merge** → PR này **cherry-pick** commit fix vào branch để
verify được (khi merge sẽ tự động gộp).

## Tham số SP — 8/8

`@pma_cty, @pThang, @pNam, @pSo_ky, @pLoai, @pLoai_CT, @pMa_nt, @pMa_vt`

⚠️ **`pma_cty` chữ thường** (không phải `pMa_cty`).
**Comment SP**: `@pLoai` — `'THANG'` theo tháng / `'QUY'` theo quý / `'NAM'`
theo năm.

## 🔑 Menu F5 `sysMenu.type = ''` → không tự sinh route

```php
'06.80.02' => [
    'route_name'  => 'so.rpt.sorptf5th02',
    'url'         => '/simba/so/rpt/sorptf5th02',
    'source_type' => self::TYPE_REPORT,
],
```

## Dữ liệu thật (cty 001)

| Tham số | Số dòng / cột |
|---|---:|
| `pThang=12, pNam=2026, pSo_ky=1, pLoai='THANG', pLoai_CT='SO3'` | **466 / 15** |

## Giao diện (8 field)

Tiêu đề `TỔNG HỢP BÁN HÀNG THEO KỲ` · Tháng · Năm · Số kỳ · **Loại kỳ**
(combo THANG/QUY/NAM) · Loại chứng từ · Mã ngoại tệ · Mã vật tư

## Việc đã làm

1. Cherry-pick fix wrapper `AsSORptF5TH02` (từ PR #662)
2. `So\Rpt\Sorptf5th02` (`extends AbstractReport`, 7 prop)
3. View `so/rpt/sorptf5th02.blade.php` + filter `so/rpt/filters/sorptf5th02.blade.php`
4. Route override `06.80.02` trong `SimbaMenuRouteMetadata`

## Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/so/rpt/sorptf5th02 → 200
component catalog::so.rpt.sorptf5th02, default pThang=12, pNam=2026
labels: Tiêu đề | Tháng | Năm | Số kỳ | Loại kỳ | Loại chứng từ | Mã ngoại tệ | Mã vật tư
submit pLoai_CT='SO3' → "466 dòng dữ liệu", errorMessage=null
```

## Ghi chú

Cùng nhóm 12 menu F5 "Framework" mới phát hiện có SP thật (đợt 113):
`14.80.08/09` (asINRptF5CD01), `14.80.10/12` (asINRptF5CT01), `14.80.23`
(asINRptF5CD05_kho), `10.80.02` (asPORptF5Bcpt03), `10.80.08` (asPORptF5TH02),
`06.80.02` (asSORptF5TH02 — task này), `06.80.17` (asSORptF5BCPT03), `06.80.20`
(asSORptLaiLoHopDong), `06.80.23` (asARRptF5BCCN04), `06.80.26` (asARRptF5BCCN).
