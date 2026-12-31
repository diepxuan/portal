**API docs:** [api/498.md](../api/498.md) — READ-ONLY asARRptF5BCCN (2026-12-28)

# Task 498: SO/AR — F5 Bảng cân đối phát sinh/Tổng hợp số dư công nợ (ARRptF5BCCN)

## Nhóm: SO (Bán hàng — công nợ phải thu)

## Mục tiêu
Tạo màn hình Portal cho menu **06.80.26** "F5 - Bảng cân đối phát sinh/Tổng hợp
số dư công nợ - Sổ chi tiết công nợ" (SP `asARRptF5BCCN`) — menu active chưa có
route / chưa có task doc.

## Trạng thái

- **Status:** DONE (2026-12-27) — component `So\Rpt\Arrptf5bccn` + route
  `so.rpt.arrptf5bccn`, verify browser thật (**3 dòng / 23 cột**)
- **Menu:** `06.80.26` — "F5 - Bảng cân đối phát sinh/Tổng hợp số dư công nợ"
  (`type=''`)
- **SP:** `asARRptF5BCCN` — **6 tham số** (wrapper đã đúng)

## 🔑 Tên tham số SP đặc biệt (KHÔNG có tiền tố `p`)

`@ma_cty, @Tk, @ma_kh, @Ngay1, @Ngay2, @ma_nt`

Đây là nhóm SP `ARRptF5*` của AR (không dùng tiền tố `p` như các SP khác).

## 🔑 Menu F5 `sysMenu.type = ''` → không tự sinh route

```php
'06.80.26' => [
    'route_name'  => 'so.rpt.arrptf5bccn',
    'url'         => '/simba/so/rpt/arrptf5bccn',
    'source_type' => self::TYPE_REPORT,
],
```

## Dữ liệu thật (cty 001, kỳ 2026-12)

| Bộ lọc | Số dòng / cột |
|---|---:|
| tất cả rỗng | **3 / 23** |

## ⚠️ Menu `06.80.23` (`asARRptF5BCCN04`) KHÔNG dùng được

Menu kế cận `06.80.23` dùng SP `asARRptF5BCCN04` (10 tham số) — SP dùng
`PRINT @str` + `EXEC sp_executesql @Str, @ParamDefines, ...` nhưng
**`@ParamDefines` là biến chưa gán** → driver báo:

```
SQLSTATE[IMSSP]: The active result for the query contains no fields.
```

→ **Không port được** qua PDO ở thời điểm này (lỗi ở SP gốc, không phải wrapper).

## Giao diện (5 field)

Tiêu đề `BẢNG CÂN ĐỐI PHÁT SINH CÔNG NỢ` · Kỳ báo cáo (`component.timer` +
`syncTimer`) · Tài khoản (`input-taikhoan`) · Mã khách hàng · Mã ngoại tệ

## Việc đã làm

1. `So\Rpt\Arrptf5bccn` (`extends AbstractReport`, 5 prop)
2. View `so/rpt/arrptf5bccn.blade.php` + filter `so/rpt/filters/arrptf5bccn.blade.php`
3. Route override `06.80.26` trong `SimbaMenuRouteMetadata`

## Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/so/rpt/arrptf5bccn → 200
component catalog::so.rpt.arrptf5bccn, default pNgay1=2026-12-01, pNgay2=2026-12-31
labels: Tiêu đề | Kỳ báo cáo | Chọn thời gian | Tài khoản | Mã khách hàng | Mã ngoại tệ
submit → "3 dòng dữ liệu", errorMessage=null
```
