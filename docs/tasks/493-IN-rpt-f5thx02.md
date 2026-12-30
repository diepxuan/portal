**API docs:** [api/493.md](../api/493.md) — READ-ONLY asINRptF5THX02 (2026-12-28)

# Task 493: IN — F5 Tổng hợp hàng xuất kho hai chỉ tiêu (INRptF5THX02)

## Nhóm: IN (Hàng tồn kho)

## Mục tiêu
Tạo màn hình Portal cho menu **14.80.20** "F5 - Tổng hợp hàng xuất kho hai chỉ
tiêu" (SP `asINRptF5THX02`) — menu active chưa có route / chưa có task doc.

## Trạng thái

- **Status:** DONE (2026-12-27) — component `In\Rpt\Inrptf5thx02` + route
  `in.rpt.inrptf5thx02`, verify browser thật (**300 dòng**, cap từ 2802)
- **Menu:** `14.80.20` — "F5 - Tổng hợp hàng xuất kho hai chỉ tiêu" (`type = ''`)
- **SP:** `asINRptF5THX02` — **25 tham số** (wrapper đã đủ)

## Ghi chú nguồn

`simba-docs/decompiled/asia/` **KHÔNG có DLL `INRptF5THX02`** (SP do TRANGNT tạo
17/12/2009). Menu F5 là **drilldown** → filter dựng từ 25 tham số SP.

## 🔑 Menu F5 `sysMenu.type = ''` → không tự sinh route

```php
'14.80.20' => [
    'route_name'  => 'in.rpt.inrptf5thx02',
    'url'         => '/simba/in/rpt/inrptf5thx02',
    'source_type' => self::TYPE_REPORT,
],
```

## 🔑 BUG TIỀM ẨN `@pLoai_gd` — **`''` ⇒ 0 DÒNG**

```sql
IF @pLoai_gd = '0' SET @pLoai_gd = '%'
WHERE s.ma_gd LIKE @pLoai_gd
```

| `pLoai_gd` | Kết quả |
|---|---|
| `'0'` (default SP) | SP đổi thành `'%'` → **2802 dòng / 33 cột** |
| `'%'` | **2802 dòng** |
| `''` | LIKE `''` → **0 dòng** ❌ |

→ Portal đặt `pLoai_gd = '0'` mặc định.

## Tham số SP — 25/25 (wrapper đã đủ)

`@pMa_cty, @pNgay1, @pNgay2, @pCtu1, @pCtu2, @pLoai_px, @pGroup, @pDetail,
@pMa_kh, @pMa_nhkh, @pMa_Hd, @pMa_dangnx, @pMa_kho, @pMa_khon, @pMa_vitri,
@pMa_vt, @pNhom_VT, @pTK_VT, @pMa_spct, @pMa_bp, @pPSDC, @pMa_NT, @pTk_Du,
@pNgoai_te, @pLoai_gd`

**Comment SP**: `@pPSDC` — 0: không tính PS điều chuyển / 1: có tính;
`@pNgoai_te` — 0: đồng tiền hạch toán / 1: ngoại tệ.

## Dữ liệu thật (cty 001)

| `pLoai_gd` | `pNgay1..pNgay2` | Số dòng / cột |
|---|---|---:|
| **`'0'`** | **2026-12-01..2026-12-31** | **2802 / 33** → cap 300 |
| `'0'` | 2026-01-01..2026-12-31 | **52.271** → cap 300 |
| `''` | 2026-12-01..2026-12-31 | **0** |

## Giao diện (22 field)

Tiêu đề `TỔNG HỢP HÀNG XUẤT KHO HAI CHỈ TIÊU` · Kỳ báo cáo (`component.timer` +
`syncTimer`) · Chứng từ từ số / đến số · **Loại phiếu xuất** (combo 6 loại:
IN2, IN3, IN5, PO5, SO2, SO3) · **Nhóm theo** (5 option) · **Chi tiết theo** (5
option) · Mã khách hàng · Nhóm khách hàng · Mã hợp đồng · Mã dạng nhập xuất ·
Mã kho · Mã kho nhập · Mã vị trí · Mã vật tư · Nhóm vật tư · TK vật tư ·
Sản phẩm/công trình · Mã bộ phận · **PS điều chuyển** · Mã ngoại tệ · TK đối
ứng · **Ngoại tệ** · **Loại giao dịch**

## Việc đã làm

1. `In\Rpt\Inrptf5thx02` (`extends AbstractReport`, 25 prop) + cap 300
2. View `in/rpt/inrptf5thx02.blade.php` + filter `in/rpt/filters/inrptf5thx02.blade.php`
3. Route override `14.80.20` trong `SimbaMenuRouteMetadata`

## Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/in/rpt/inrptf5thx02 → 200
labels: Tiêu đề | Kỳ báo cáo | Chọn thời gian | Chứng từ từ số | đến số
  | Loại phiếu xuất | Nhóm theo | Chi tiết theo | Mã khách hàng
  | Nhóm khách hàng | Mã hợp đồng | Mã dạng nhập xuất …
default: pGroup=MA_KH, pDetail=MA_VT, pLoai_gd=0, pNgay1=2026-12-01,
  pNgay2=2026-12-31
submit → "300 dòng dữ liệu" (cap từ 2802), errorMessage=null, KHÔNG 500
```

## Ghi chú kỹ thuật

`php artisan optimize:clear` làm mất `public/build/manifest.json` tạm thời →
page đầu báo `Vite manifest not found`; load lại bình thường. Không phải lỗi code.
