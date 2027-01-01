**API docs:** [api/489.md](../api/489.md) — READ-ONLY asF5GLRptNKC06 (2026-12-28)

# Task 489: GL — F5 Sổ chi tiết một tài khoản (F5GLRptNKC06)

## Nhóm: GL (Sổ cái tổng hợp)

## Mục tiêu
Tạo màn hình Portal cho menu **02.80.05** "F5 - Sổ chi tiết một tài khoản"
(DLL `Framework` / `F5GLRptNKC06`, SP `asF5GLRptNKC06`) — menu active chưa có
route / chưa có task doc.

## Trạng thái

- **Status:** DONE (2026-12-27) — component `Gl\Rpt\Glrptf5nkc06` + route
  `gl.rpt.glrptf5nkc06`, verify browser thật (**300 dòng**, cap từ 448)
- **Menu:** `02.80.05` — "F5 - Sổ chi tiết một tài khoản" (`sysMenu.type = ''`,
  `dllName = Framework`)
- **SP:** `asF5GLRptNKC06` — `sysReportInfo`: `ma_mau=01`, `spname=asF5GLRptNKC06`

## 🔑 Phát hiện: nhiều menu F5 KHÔNG có SP trong DB

| Menu | `sysReportInfo.spname` | SP trong DB |
|---|---|---|
| `02.80.11` | `''` (rỗng) | — |
| `02.80.26` | `''` | `asGLRptF5BCTC03` **không tồn tại** |
| `02.80.29` | `''` | `asGLRptF5BCTC04` **không tồn tại** |
| `02.80.20` | — | `asGLRptF5BCPT04TC` **không tồn tại** |

→ 3 SP F5 GL (`asGLRptF5BCPT04TC`, `asGLRptF5BCTC03`, `asGLRptF5BCTC04`) **không
có trong `sys.objects`** → không thể port bằng SP; chỉ port được menu có SP thật.

## 🔑 Menu F5 có `sysMenu.type = ''` → không tự sinh route

```php
'02.80.05' => [
    'route_name'  => 'gl.rpt.glrptf5nkc06',
    'url'         => '/simba/gl/rpt/glrptf5nkc06',
    'source_type' => self::TYPE_REPORT,
],
```

## Tham số SP — 6/6 (wrapper đã đủ)

`@pMa_cty, @pTk, @pTk_du, @pNgay_ct1, @pNgay_ct2, @pMa_Nt`

⚠️ So với `asF5GLRptNKC07` (task 487, 5 tham số) — NKC06 **có thêm `@pTk_du`**.

## Dữ liệu thật (cty 001)

| `pTk` | Kỳ | Số dòng / cột |
|---|---|---:|
| **131** | **2026-12-01..2026-12-31** | **448 / 21** → cap 300 |
| 131 | 2026-01-01..2026-12-31 | **13.816** → cap 300 |
| `''` | 2026-12-01..2026-12-31 | 1379 |
| 131 | 2026-12 (pMa_Nt='VND') | 448 |

## Giao diện (5 field)

Tiêu đề `SỔ CHI TIẾT MỘT TÀI KHOẢN` · Kỳ báo cáo (`component.timer` + `syncTimer`) ·
Tài khoản (`input-taikhoan`) · Tài khoản đ/ư (`input-taikhoan`) · Mã ngoại tệ

## Việc đã làm

1. `Gl\Rpt\Glrptf5nkc06` (`extends AbstractReport`, 6 prop) + cap 300
2. View `gl/rpt/glrptf5nkc06.blade.php` + filter `gl/rpt/filters/glrptf5nkc06.blade.php`
3. Route override `02.80.05` trong `SimbaMenuRouteMetadata`

## Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/gl/rpt/glrptf5nkc06 → 200
labels: Tiêu đề | Kỳ báo cáo | Chọn thời gian | Tài khoản | Tài khoản đ/ư | Mã ngoại tệ
default: Ngay_ct1=2026-12-01, Ngay_ct2=2026-12-31
submit pTk='131' kỳ 2026-12 → "300 dòng dữ liệu" (cap từ 448), errorMessage=null
```
