**API docs:** [api/492.md](../api/492.md) — READ-ONLY asINRptF5THN02 (2026-12-28)

# Task 492: IN — F5 Tổng hợp hàng nhập kho hai chỉ tiêu (INRptF5THN02)

## Nhóm: IN (Hàng tồn kho)

## Mục tiêu
Tạo màn hình Portal cho menu **14.80.14** "F5 - Tổng hợp hàng nhập kho hai chỉ
tiêu" (DLL `INRptF5THN02`, SP `asINRptF5THN02`) — menu active chưa có route /
chưa có task doc.

## Trạng thái

- **Status:** DONE (2026-12-27) — component `In\Rpt\Inrptf5thn02` + route
  `in.rpt.inrptf5thn02`, verify browser thật (**56 dòng / 32 cột**)
- **Menu:** `14.80.14` — "F5 - Tổng hợp hàng nhập kho hai chỉ tiêu" (`type = ''`)
- **SP:** `asINRptF5THN02` — **27 tham số** (wrapper đã đủ)

## Ghi chú nguồn

`simba-docs/decompiled/asia/` **KHÔNG có DLL `INRptF5THN02`** (SP do Duongvm tạo
05/2012). Menu F5 là **drilldown** → không có form lọc riêng; Portal dựng filter
từ 27 tham số SP.

## 🔑 Menu F5 `sysMenu.type = ''` → không tự sinh route

```php
'14.80.14' => [
    'route_name'  => 'in.rpt.inrptf5thn02',
    'url'         => '/simba/in/rpt/inrptf5thn02',
    'source_type' => self::TYPE_REPORT,
],
```

## Tham số SP — 27/27 (wrapper đã đủ)

`@pMa_cty, @pNgay1, @pNgay2, @pGroup, @pDetail, @pMa_kh, @pMa_NhKH, @pMa_PLKH1,
@pMa_PLKH2, @pMa_PLKH3, @pLoai_pn, @pMa_Hd, @pMa_vt, @pMa_kho, @pMa_vitri,
@pMa_bp, @pMa_spct, @pTK_VT, @pTk_Du, @pNhom_VT, @pPSDC, @pMa_dangnx, @pMa_NT,
@pDVT, @pLoai_gd, @pGroup_Value, @pDetail_Value`

**Default trong SP**: `@pGroup = 'MA_KH'`, `@pDetail = 'MA_VT'`.

## Dữ liệu thật (cty 001, kỳ 2026-12)

| `pGroup`/`pDetail` | Số dòng / cột |
|---|---:|
| `MA_KH` / `MA_VT` (default) | **56 / 32** |
| `''` / `''` | **56 / 32** |

→ SP vẫn trả 56 dòng kể cả khi 2 tham số nhóm để rỗng.

## Giao diện

Tiêu đề `TỔNG HỢP HÀNG NHẬP KHO HAI CHỈ TIÊU` · Kỳ báo cáo (`component.timer` +
`syncTimer`) · **Nhóm theo** (combo 7 option) · **Chi tiết theo** (combo 7 option) ·
Mã khách hàng · Nhóm khách hàng · P.loại KH 1/2/3 · Loại phiếu nhập · Mã hợp
đồng · Mã vật tư · Mã kho · Mã vị trí · Mã bộ phận · Sản phẩm/công trình ·
TK vật tư · TK đối ứng · Nhóm vật tư · PSDC · Dạng nhập xuất · Mã ngoại tệ ·
Theo ĐVT · Loại giao dịch · Nhóm theo (value) · Chi tiết theo (value)

## Việc đã làm

1. `In\Rpt\Inrptf5thn02` (`extends AbstractReport`, 26 prop)
2. View `in/rpt/inrptf5thn02.blade.php` + filter `in/rpt/filters/inrptf5thn02.blade.php`
3. Route override `14.80.14` trong `SimbaMenuRouteMetadata`

## Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/in/rpt/inrptf5thn02 → 200
labels: Tiêu đề | Kỳ báo cáo | Chọn thời gian | Nhóm theo | Chi tiết theo
  | Mã khách hàng | Nhóm khách hàng | P.loại KH 1..3 | Loại phiếu nhập | Mã hợp đồng …
default: pGroup=MA_KH, pDetail=MA_VT, pNgay1=2026-12-01, pNgay2=2026-12-31
submit → "56 dòng dữ liệu", errorMessage=null, KHÔNG 500
```

## Ghi chú kỹ thuật

Sau `php artisan optimize:clear` lần đầu page báo `Vite manifest not found`
(manifest bị xóa) — lần load sau bình thường (200). Không phải lỗi code.
