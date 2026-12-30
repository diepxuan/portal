**API docs:** [api/496.md](../api/496.md) — READ-ONLY asSORptF5BCPT03 (2026-12-28)

# Task 496: SO — F5 Báo cáo chi tiết lãi lỗ theo mặt hàng (SORptF5BCPT03)

## Nhóm: SO (Bán hàng)

## Mục tiêu
Tạo màn hình Portal cho menu **06.80.17** "F5 - Báo cáo chi tiết lãi lỗ theo mặt
hàng" (SP `asSORptF5BCPT03`) — menu active chưa có route / chưa có task doc.

## Trạng thái

- **Status:** DONE (2026-12-27) — component `So\Rpt\Sorptf5bcpt03` + route
  `so.rpt.sorptf5bcpt03`, verify browser thật (**466 dòng / 34 cột** → cap 300)
- **Menu:** `06.80.17` — "F5 - Báo cáo chi tiết lãi lỗ theo mặt hàng" (`type=''`)
- **SP:** `asSORptF5BCPT03` — **23 tham số** (wrapper đã đúng)

## Liên quan

- Task **054** (`SORptBCPT03` — báo cáo gốc, `So\Rpt\Sorptbcpt04062023`-style alias)
  — task doc ghi: "Khi nhấn F4 → gọi menu SORptF5BCPT03" (drilldown). Menu F5 này
  là drilldown từ SORptBCPT03 → Portal dựng màn hình riêng.

## 🔑 Menu F5 `sysMenu.type = ''` → không tự sinh route

```php
'06.80.17' => [
    'route_name'  => 'so.rpt.sorptf5bcpt03',
    'url'         => '/simba/so/rpt/sorptf5bcpt03',
    'source_type' => self::TYPE_REPORT,
],
```

## Tham số SP — 23/23 (wrapper đã đúng, KHÔNG cần fix)

`@pMa_cty, @pNgay1, @pNgay2, @pMa_kh, @pMa_nhkh, @pMa_vt, @pMa_nhvt, @pMa_kho,
@pMa_bp, @pMa_nvkd, @pMa_hd, @pMa_nhhd, @pMa_plkh1, @pMa_plkh2, @pMa_plkh3,
@pMa_plvt1, @pMa_plvt2, @pMa_plvt3, @pkhuyen_mai, @pTra_ck, @pHang_ban,
@pTra_lai, @pMa_nt`

## Dữ liệu thật (cty 001, kỳ 2026-12)

| Bộ lọc | Số dòng / cột |
|---|---:|
| tất cả rỗng | **466 / 34** → cap 300 |

## Giao diện (22 field)

Tiêu đề `BÁO CÁO CHI TIẾT LÃI LỖ THEO MẶT HÀNG` · Kỳ báo cáo (`component.timer`
+ `syncTimer`) · Mã khách hàng · Nhóm khách hàng · Mã vật tư · Nhóm vật tư ·
Mã kho · Mã bộ phận · Mã nhân viên KD · Mã hợp đồng · Mã nhóm HĐ · P.loại KH
1/2/3 · P.loại VT 1/2/3 · Mã ngoại tệ · **Hàng bán / Khuyến mại / Trả chiết
khấu / Hàng trả lại**

## Việc đã làm

1. `So\Rpt\Sorptf5bcpt03` (`extends AbstractReport`, 22 prop) + cap 300
2. View `so/rpt/sorptf5bcpt03.blade.php` + filter `so/rpt/filters/sorptf5bcpt03.blade.php`
3. Route override `06.80.17` trong `SimbaMenuRouteMetadata`

## Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/so/rpt/sorptf5bcpt03 → 200
component catalog::so.rpt.sorptf5bcpt03, default pNgay1=2026-12-01, pNgay2=2026-12-31
labels: Tiêu đề | Kỳ báo cáo | Chọn thời gian | Mã khách hàng | Nhóm khách hàng
  | Mã vật tư | Nhóm vật tư | Mã kho | Mã bộ phận | Mã nhân viên KD | Mã hợp đồng
  | Mã nhóm HĐ | P.loại KH 1 | P.loại KH 2 …
submit → "300 dòng dữ liệu" (cap từ 466), errorMessage=null
```

## Ghi chú kỹ thuật

Lần verify đầu script JS dùng nhầm `pLoai_CT` (của SORptF5TH02) → Livewire
`PublicPropertyNotFoundException`. Đã sửa script (chỉ gọi `submit`), verify đúng.
