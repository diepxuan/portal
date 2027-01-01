**API docs:** [api/499.md](../api/499.md) — READ-ONLY asINRptF5CT01 (2026-12-28)

# Task 499: IN — F5 Tổng hợp nhập/xuất - Sổ chi tiết vật tư (INRptF5CT01)

## Nhóm: IN (Hàng tồn kho)

## Mục tiêu
Tạo màn hình Portal cho **2 menu** `14.80.10` và `14.80.12` "F5 - Tổng hợp
nhập/xuất - Sổ chi tiết vật tư" (cùng SP `asINRptF5CT01`) — menu active chưa có
route / chưa có task doc.

## Trạng thái

- **Status:** DONE (2026-12-27) — component `In\Rpt\Inrptf5ct01` + route
  `in.rpt.inrptf5ct01`, verify browser thật (**466 dòng / 25 cột** → cap 300)
- **Menu:** `14.80.10` và `14.80.12` (cả hai dùng `asINRptF5CT01`), `type=''`
- **SP:** `asINRptF5CT01` — **20 tham số** (wrapper đã đúng)

## 🔑 BUG ROUTE ĐÃ SỬA: 2 menu share `route_name` → `groupCount=2` → suffix

`MENU_ROUTE_OVERRIDES` ban đầu dùng **cùng** `route_name` `in.rpt.inrptf5ct01`
cho 2 menu (`14.80.10` + `14.80.12`). `SimbaMenuRouteMetadata` dò
`$groupCounts[$base] >= 2` → gắn suffix menuid → thực tế thành
`in.rpt.inrptf5ct01148010` / `...148012` → URL `/simba/in/rpt/inrptf5ct01` ra
trang **không có component Livewire**.

**Fix**: đặt `route_name` **riêng** cho 14.80.12:

```php
'14.80.10' => ['route_name' => 'in.rpt.inrptf5ct01',        'url' => '/simba/in/rpt/inrptf5ct01'],
'14.80.12' => ['route_name' => 'in.rpt.inrptf5ct01_148012', 'url' => '/simba/in/rpt/inrptf5ct01148012'],
```

## Tham số SP — 20/20 (wrapper đã đúng)

`@pMa_cty, @pNgay1, @pNgay2, @pMa_vt, @pMa_kho, @pMa_khon, @pMa_vitri, @pMa_kh,
@pMa_bp, @pMa_hd, @pTk_du, @pMa_ct, @pNxt, @pPSDC, @pMa_nhkh, @pMa_dangnx,
@pMa_nhvt, @pTk_vt, @pMa_spct, @pLoai_gd`

## Dữ liệu thật (cty 001, kỳ 2026-12)

| Tham số | Số dòng / cột |
|---|---:|
| `pLoai_gd='0'`, `pNxt='2'` | **466 / 25** → cap 300 |

## Giao diện (19 field)

Tiêu đề · Kỳ báo cáo (`component.timer` + `syncTimer`) · Mã vật tư · Mã kho ·
Mã kho nhập · Mã vị trí · Mã khách hàng · Mã bộ phận · Mã hợp đồng · TK đối
ứng · Mã chứng từ · **Nhập / Xuất** (`pNxt`: 1 = Nhập, 2 = Xuất) · PS điều
chuyển · Nhóm khách hàng · Dạng nhập xuất · Nhóm vật tư · TK vật tư ·
Sản phẩm/công trình · Loại giao dịch

## Việc đã làm

1. `In\Rpt\Inrptf5ct01` (`extends AbstractReport`, 19 prop) + cap 300
2. View `in/rpt/inrptf5ct01.blade.php` + filter `in/rpt/filters/inrptf5ct01.blade.php`
3. Route override `14.80.10` (bare) + `14.80.12` (route riêng)

## Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/in/rpt/inrptf5ct01 → 200
component catalog::in.rpt.inrptf5ct01, default pNgay1=2026-12-01, pNgay2=2026-12-31
labels: Tiêu đề | Kỳ báo cáo | Chọn thời gian | Mã vật tư | Mã kho | Mã kho nhập
  | Mã vị trí | Mã khách hàng | Mã bộ phận | Mã hợp đồng …
submit → "300 dòng dữ liệu" (cap từ 466), errorMessage=null
```
