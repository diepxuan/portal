# Task 491: SO — F5 Báo cáo doanh số bán hàng theo nhân viên/bộ phận (SORptF5BCPT04)

## Nhóm: SO (Bán hàng)

## Mục tiêu
Tạo màn hình Portal cho menu **06.80.11** "F5 - Báo cáo doanh số bán hàng theo
nhân viên/bộ phận" (DLL `SORptF5BCPT04`, SP `asSORptF5BCPT04`) — menu active
chưa có route / chưa có task doc.

## Trạng thái

- **Status:** DONE (2026-12-27) — component `So\Rpt\Sorptf5bcpt04` + route
  `so.rpt.sorptf5bcpt04`, verify browser thật (**300 dòng**, cap từ 466)
- **Menu:** `06.80.11` — "F5 - Báo cáo doanh số bán hàng theo nhân viên/bộ phận"
  (`type = ''`), `dllName = SORptF5BCPT04`
- **SP:** `asSORptF5BCPT04` — **15 tham số** (wrapper đã đủ)

## Form gốc

`frmSORptF5BCPT04 : frmDrilldownReport` — **drilldown** từ `SORptBCPT04`
(task 057). Không có form lọc riêng → Portal dựng filter từ 15 tham số SP.

## 🔑 Menu F5 `sysMenu.type = ''` → không tự sinh route

```php
'06.80.11' => [
    'route_name'  => 'so.rpt.sorptf5bcpt04',
    'url'         => '/simba/so/rpt/sorptf5bcpt04',
    'source_type' => self::TYPE_REPORT,
],
```

## 🔑 Tham số SP — 15/15 (wrapper đã đủ)

`@pMa_cty, @pMa_kh, @pMa_nhkh, @pMa_vt, @pMa_nhvt, @pMa_kho, @pMa_Bp,
@pMa_Nvkd, @pMa_Hd, @pkhuyen_mai, @pTra_ck, @pHang_ban, @pTra_lai, @pNgay1,
@pNgay2`

⚠️ **`@pNgay1`/`@pNgay2` nằm CUỐI** danh sách tham số (khác hầu hết SP khác —
thường ở đầu) — payload phải đúng tên.

## 🔑 KHÔNG có logic checkbox `'-1'` (khác `asSORptF5BCPT06` task 202)

| Combos | `asSORptF5BCPT04` | `asSORptF5BCPT06` |
|---|---:|---:|
| base (checkbox `''`) | **466 dòng / 29 cột** | 0 dòng |
| 3 checkbox `'1'` + `pTra_lai='0'` | 466 | 466 |

→ SP này KHÔNG set `'-1'` khi checkbox rỗng.

## Giao diện (14 field)

Tiêu đề `BÁO CÁO DOANH SỐ BÁN HÀNG THEO NHÂN VIÊN/BỘ PHẬN` · Kỳ báo cáo
(`component.timer` + `syncTimer`) · Mã khách hàng · Nhóm khách hàng · Mã vật tư ·
Nhóm vật tư · Mã kho · Mã bộ phận · Mã nhân viên KD · Mã hợp đồng · Hàng bán ·
Khuyến mại · Trả chiết khấu · Hàng trả lại

## Việc đã làm

1. `So\Rpt\Sorptf5bcpt04` (`extends AbstractReport`, 14 prop) + cap 300 dòng
2. View `so/rpt/sorptf5bcpt04.blade.php` + filter `so/rpt/filters/sorptf5bcpt04.blade.php`
3. Route override `06.80.11` trong `SimbaMenuRouteMetadata`

## Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/so/rpt/sorptf5bcpt04 → 200
labels: Tiêu đề | Kỳ báo cáo | Chọn thời gian | Mã khách hàng | Nhóm khách hàng
  | Mã vật tư | Nhóm vật tư | Mã kho | Mã bộ phận | Mã nhân viên KD
  | Mã hợp đồng | Hàng bán …
default: pNgay1=2026-12-01, pNgay2=2026-12-31
submit → "300 dòng dữ liệu" (cap từ 466), errorMessage=null, KHÔNG 500
```
