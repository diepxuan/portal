# Task 486: GL — F5 Bảng kê chứng từ tổng hợp phát sinh (F5GLRptTH01)

## Nhóm: GL

## Mục tiêu
Port màn hình **F5 Bảng kê chứng từ tổng hợp phát sinh** (menu `02.80.02`, DLL
`F5GLRptTH01`) từ SimbaERP .NET sang Portal.

## Trạng thái

- **Status:** DONE (2026-12-21) — component `Gl\Rpt\Glrptf5th01` (route `gl.rpt.glrptf5th01`)
- **API docs:** [api/486.md](../api/486.md) — READ-ONLY báo cáo (2026-12-12)
- **DLL:** `F5GLRptTH01.dll`
- **SP:** `asGLRptF5TH01` (20 tham số)

## Menu (1 menu active)

| Menu | Route | Tên |
|---|---|---|
| `02.80.02` | `gl.rpt.glrptf5th01` | F5 - Bảng kê chứng từ tổng hợp phát sinh |

## 🔑 Phát hiện: menu F5 có `type=''`

**22 menu F5** (`02.80.*`, `06.80.*`, `10.80.*`, `14.80.*`) có `sysMenu.type = ''`
→ `SimbaMenuRouteMetadata.sourceTypeFor()` trả `null` → **không tự sinh route**.

**Cách giải quyết:** thêm `MENU_ROUTE_OVERRIDES['02.80.02']`:

```php
'02.80.02' => [
    'route_name'  => 'gl.rpt.glrptf5th01',
    'url'         => '/simba/gl/rpt/glrptf5th01',
    'source_type' => self::TYPE_REPORT,
],
```

## Việc đã làm

1. `Gl\Rpt\Glrptf5th01` (`extends AbstractReport`, 20 props)
2. View `gl/rpt/glrptf5th01.blade.php` + filter `gl/rpt/filters/glrptf5th01.blade.php`
3. `MENU_ROUTE_OVERRIDES['02.80.02']` — map thủ công (menu type='')
4. **Override `submit()`**: cắt 300 dòng (SP trả 42.152 dòng)

## Bằng chứng verify browser thật (2026-12-21, cty 001)

```
/simba/gl/rpt/glrptf5th01 → HTTP 200
component catalog::gl.rpt.glrptf5th01
kỳ 2026-01-01..2026-12-31 → click "Thực hiện" → "300 dòng dữ liệu"
```

Dòng đầu: `CA1 | 2026-01-01 | PT0090 | 1111 | 5111 | 10,080,000`

### SP `asGLRptF5TH01` (20 tham số)

| | |
|---|---:|
| Số dòng (cty 001, kỳ 2026) | **42.152** |
| Cột | 28 |
| Thời gian | ~12,7s |

Cột: stt_rec, ma_ct, ngay_ct, so_ct, nguoi_gd, dien_giai, nhom_dk, tk, tk_du,
ps_no_nt, ps_co_nt, ma_nt, ty_gia, ps_no, ps_co, ma_kh, ten_kh, ma_bp, ten_bp,
ma_hd, ten_hd, ma_phi, ten_phi, ma_spct, ten_spct, ma_ku, ten_ku, bold

### ⚠️ 2 bug đã sửa khi verify

1. **`null` vs `''`**: SP trả **0 dòng** khi tham số là `NULL`; trả dòng khi `''`
   → đổi toàn bộ property `?string $x = null` → `string $x = ''`
2. **SP chậm + quá lớn** (42.152 dòng, 12,7s) → Livewire snapshot bị cắt (bảng
   rỗng) → override `submit()` cắt còn **300 dòng**

## Ghi chú

- `MENU_ROUTE_OVERRIDES` là cách map menu `type=''`/`type=3` sang route (xem
  task 363, 365, 366 cùng cơ chế).
- Còn **21 menu F5** khác cũng `type=''` — kế hoạch làm tiếp.
- SP khác nhóm F5 có dữ liệu: `asF5GLRptNKC07` (3 dòng), `asGLRptF5CTGS03` (42.128).
