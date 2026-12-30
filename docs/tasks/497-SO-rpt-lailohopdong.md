**API docs:** [api/497.md](../api/497.md) — READ-ONLY asSORptLaiLoHopDong (2026-12-28)

# Task 497: SO — F5 Báo cáo chi tiết lãi lỗ theo hợp đồng (SORptLaiLoHopDong)

## Nhóm: SO (Bán hàng)

## Mục tiêu
Tạo màn hình Portal cho menu **06.80.20** "F5 - Báo cáo chi tiết lãi lỗ theo
hợp đồng" (SP `asSORptLaiLoHopDong`) — menu active chưa có route / chưa có task doc.

## Trạng thái

- **Status:** DONE (2026-12-27) — component `So\Rpt\Sorptlailohopdong` + route
  `so.rpt.sorptlailohopdong`, verify browser thật (**3 dòng / 18 cột**)
- **Menu:** `06.80.20` — "F5 - Báo cáo chi tiết lãi lỗ theo hợp đồng" (`type=''`)
- **SP:** `asSORptLaiLoHopDong` — **11 tham số** (wrapper đã đúng)

## 🔑 Menu F5 `sysMenu.type = ''` → không tự sinh route

```php
'06.80.20' => [
    'route_name'  => 'so.rpt.sorptlailohopdong',
    'url'         => '/simba/so/rpt/sorptlailohopdong',
    'source_type' => self::TYPE_REPORT,
],
```

## Tham số SP — 11/11 (wrapper đã đúng)

`@pMa_cty, @pNgay1, @pNgay2, @pMa_hd, @pMa_kh, @pTk_DT, @pTkDu_DT, @pPsNc_DT,
@pTk_CP, @pTkDu_CP, @pPsNc_CP`

Gồm 2 nhóm đối xứng: **DT** (doanh thu) và **CP** (chi phí) — mỗi nhóm có
`TK` + `TK đối ứng` + `PS nợ/có`.

## Dữ liệu thật (cty 001, kỳ 2026-12)

| Bộ lọc | Số dòng / cột |
|---|---:|
| tất cả rỗng | **3 / 18** |

## Giao diện (10 field)

Tiêu đề `BÁO CÁO CHI TIẾT LÃI LỖ THEO HỢP ĐỒNG` · Kỳ báo cáo (`component.timer`
+ `syncTimer`) · Mã hợp đồng · Mã khách hàng · **TK doanh thu / TK đối ứng DT /
PS nợ/có DT** · **TK chi phí / TK đối ứng CP / PS nợ/có CP**

## Việc đã làm

1. `So\Rpt\Sorptlailohopdong` (`extends AbstractReport`, 10 prop)
2. View `so/rpt/sorptlailohopdong.blade.php` + filter `so/rpt/filters/sorptlailohopdong.blade.php`
3. Route override `06.80.20` trong `SimbaMenuRouteMetadata`

## Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/so/rpt/sorptlailohopdong → 200
component catalog::so.rpt.sorptlailohopdong, default pNgay1=2026-12-01, pNgay2=2026-12-31
labels: Tiêu đề | Kỳ báo cáo | Chọn thời gian | Mã hợp đồng | Mã khách hàng
  | TK doanh thu | TK đối ứng DT | PS nợ/có DT | TK chi phí | TK đối ứng CP
  | PS nợ/có CP
submit → "3 dòng dữ liệu", errorMessage=null
```
