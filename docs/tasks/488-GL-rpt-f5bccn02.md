**API docs:** [api/488.md](../api/488.md) — READ-ONLY asF5ARRptBCCN02 (2026-12-28)

# Task 488: GL — F5 Bảng cân đối phát sinh công nợ (F5ARRptBCCN02)

## Nhóm: GL (Sổ cái tổng hợp)

## Mục tiêu
Tạo màn hình Portal cho menu **02.80.17** "F5 - Bảng cân đối phát sinh công nợ"
(DLL `F5ARRptBCCN02`, SP `asF5ARRptBCCN02`) — menu active chưa có route / chưa
có task doc (mục (3) của objective).

## Trạng thái

- **Status:** DONE (2026-12-27) — component `Gl\Rpt\Glrptf5bccn02` + route
  `gl.rpt.glrptf5bccn02`, verify browser thật (**368 dòng / 18 cột**)
- **Menu:** `02.80.17` — "F5 - Bảng cân đối phát sinh công nợ" (`type = ''`)
- **DLL:** `F5ARRptBCCN02` (`command = AsiaErp.UserInterface.frmF5ARRptBCCN02`)
- **SP:** `asF5ARRptBCCN02` — `sysReportInfo`: `ma_mau=01`, `spname=asF5ARRptBCCN02`

## Form gốc

Menu `02.80.17` trỏ `AsiaErp.UserInterface.frmF5ARRptBCCN02` — **không có DLL
`F5ARRptBCCN02` riêng** trong `simba-docs/decompiled`; DLL gốc có sẵn là
`ARRptBCCN02.dll` + `frmARRptBCCN02.cs`. Menu F5 là **drilldown** (frmDrilldownReport)
→ **không có form lọc riêng**, filter được dựng từ tham số SP.

## 🔑 Menu F5 có `sysMenu.type = ''` → không tự sinh route

`SimbaMenuRouteMetadata.sourceTypeFor()` trả `null` khi `type` rỗng → phải thêm
override thủ công:

```php
'02.80.17' => [
    'route_name'  => 'gl.rpt.glrptf5bccn02',
    'url'         => '/simba/gl/rpt/glrptf5bccn02',
    'source_type' => self::TYPE_REPORT,
],
```

## Tham số SP — 4/4 (wrapper đã đủ)

`@ma_cty, @Tk, @Ngay1, @Ngay2`

⚠️ **Tên tham số KHÁC `asARRptBCCN02`** (`pMa_cty`, `pTk`, `pNgay1`, `pNgay2`) —
`asF5ARRptBCCN02` dùng **không tiền tố `p`** (`ma_cty`, `Tk`, `Ngay1`, `Ngay2`).
Payload Portal gửi đúng tên này.

## Dữ liệu thật (cty 001)

| Kỳ | `Tk` | Số dòng / cột |
|---|---|---:|
| **2026-12-01..2026-12-31** | `''` | **368 / 18** |
| 2026-12-01..2026-12-31 | `131` | 309 |
| 2026-01-01..2026-12-31 | `''` | 440 |

## Giao diện (4 field)

Tiêu đề `BẢNG CÂN ĐỐI PHÁT SINH CÔNG NỢ` · Kỳ báo cáo (`component.timer` +
`syncTimer`) · Tài khoản (`input-taikhoan`)

## Việc đã làm

1. `Gl\Rpt\Glrptf5bccn02` (`extends AbstractReport`, 3 prop)
2. View `gl/rpt/glrptf5bccn02.blade.php` (report-shell) + filter
   `gl/rpt/filters/glrptf5bccn02.blade.php`
3. Route override `02.80.17` trong `SimbaMenuRouteMetadata`

## Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/gl/rpt/glrptf5bccn02 → 200
labels: Tiêu đề | Kỳ báo cáo | Chọn thời gian | Tài khoản
default: pNgay1=2026-12-01, pNgay2=2026-12-31
submit → "368 dòng dữ liệu", errorMessage=null, KHÔNG 500
```

## Ghi chú

- Cùng nhóm dữ liệu với `ARRptBCCN02` (menu 06.30.20 / 10.30.20 — công nợ) nhưng
  **SP khác** (`asF5ARRptBCCN02`, 4 tham số, không có ma_kh/plkh/ma_nt).
- Còn **16 menu F5** chưa có màn hình Portal.
