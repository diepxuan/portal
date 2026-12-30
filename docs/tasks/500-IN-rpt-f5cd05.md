**API docs:** [api/500.md](../api/500.md) — READ-ONLY asINRptF5CD05_kho (2026-12-28)

# Task 500: IN — F5 Báo cáo tồn kho cuối kỳ theo chỉ tiêu (INRptF5CD05_kho)

## Nhóm: IN (Hàng tồn kho)

## Mục tiêu
Tạo màn hình Portal cho menu **14.80.23** "F5 - Báo cáo tồn kho cuối kỳ theo chỉ
tiêu" (SP `asINRptF5CD05_kho`) — menu active chưa có route / chưa có task doc.

## Trạng thái

- **Status:** DONE (2026-12-27) — component `In\Rpt\Inrptf5cd05` + route
  `in.rpt.inrptf5cd05`, verify browser thật (**0 dòng** — đúng dữ liệu)
- **Menu:** `14.80.23` — "F5 - Báo cáo tồn kho cuối kỳ theo chỉ tiêu" (`type=''`)
- **SP:** `asINRptF5CD05_kho` — **10 tham số** (wrapper **đã fix** PR #662)

## 🔑 BUG WRAPPER ĐÃ SỬA (PR #662, cherry-pick)

`AsINRptF5CD05_kho::call()` gửi **13 key**, SP chỉ có **10 param** → thừa
**`pNxt`, `pNgay1`, `pNgay2`** → SQL "has too many arguments specified". Đã bỏ
cả 3 (cả `call()` + `callWithParams()`, kèm bỏ các param `$Nxt/$Ngay1/$Ngay2/$SysMsg*`
khỏi signature `callWithParams`).

## Tham số SP — 10/10

`@pMa_cty, @pMa_vt, @pMa_kho, @pMa_vitri, @pTk_vt, @pMa_nhvt, @pNgay, @pMa_nt,
@pdvt, @pMa_lo`

**Comment SP**: `@pMa_nt` mặc định `'VND'`; `@pdvt` — `0: kho, 1: mua, 2: bán`.

## 🔑 Menu F5 `sysMenu.type = ''` → không tự sinh route

```php
'14.80.23' => [
    'route_name'  => 'in.rpt.inrptf5cd05',
    'url'         => '/simba/in/rpt/inrptf5cd05',
    'source_type' => self::TYPE_REPORT,
],
```

## Dữ liệu thật (cty 001)

| Tham số | Số dòng |
|---|---:|
| `pNgay='2026-12-31'`, các lọc khác rỗng | **0** |

## Giao diện (9 field)

Tiêu đề `BÁO CÁO TỒN KHO CUỐI KỲ THEO CHỈ TIÊU` · Ngày · Mã vật tư · Mã kho ·
Mã vị trí · TK vật tư · Nhóm vật tư · Mã ngoại tệ · **Theo ĐVT** (0/1/2) ·
Mã lô

## Việc đã làm

1. Cherry-pick fix wrapper `AsINRptF5CD05_kho` (từ PR #662)
2. `In\Rpt\Inrptf5cd05` (`extends AbstractReport`, 9 prop)
3. View `in/rpt/inrptf5cd05.blade.php` + filter `in/rpt/filters/inrptf5cd05.blade.php`
4. Route override `14.80.23` trong `SimbaMenuRouteMetadata`

## Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/in/rpt/inrptf5cd05 → 200
component catalog::in.rpt.inrptf5cd05
labels: Tiêu đề | Ngày | Mã vật tư | Mã kho | Mã vị trí | TK vật tư | Nhóm vật tư
  | Mã ngoại tệ | Theo ĐVT | Mã lô
submit → 0 dòng, errorMessage=null (KHÔNG còn "too many arguments")
```
