**API docs:** [api/490.md](../api/490.md) — READ-ONLY asGLRptF5BCPT04CT (2026-12-28)

# Task 490: GL — F5 Báo cáo KQHĐ SXKD theo kỳ - chi tiết (GLRptF5BCPT04CT)

## Nhóm: GL (Sổ cái tổng hợp)

## Mục tiêu
Tạo màn hình Portal cho menu **02.80.23** "F5 - Báo cáo kết quả hoạt động sản
xuất kinh doanh theo kỳ - chi tiết" (DLL `GLRptF5BCPT04CT`, SP
`asGLRptF5BCPT04CT`) — menu active chưa có route / chưa có task doc.

## Trạng thái

- **Status:** DONE (2026-12-27) — component `Gl\Rpt\Glrptf5bcpt04ct` + route
  `gl.rpt.glrptf5bcpt04ct`, verify browser thật (**2 dòng / 15 cột**)
- **Menu:** `02.80.23` — "F5 - Báo cáo kết quả hoạt động sản xuất kinh doanh theo
  kỳ - chi tiết" (`type = ''`), `dllName = GLRptF5BCPT04CT`
- **SP:** `asGLRptF5BCPT04CT` — **7 tham số** (wrapper đã đủ)

## Ghi chú nguồn

`simba-docs/decompiled/asia/` **KHÔNG có `frmGLRptF5BCPT04CT.cs`** (chỉ có
`GLRptBCPT04.dll` với `frmGLRptBCPT04.cs` — báo cáo BCPT04 không có F5). Menu F5
là **drilldown**, không có form lọc riêng → Portal dựng filter từ tham số SP.

## 🔑 Menu F5 có `sysMenu.type = ''` → không tự sinh route

```php
'02.80.23' => [
    'route_name'  => 'gl.rpt.glrptf5bcpt04ct',
    'url'         => '/simba/gl/rpt/glrptf5bcpt04ct',
    'source_type' => self::TYPE_REPORT,
],
```

## 🔑 ĐẶC THÙ SP: `dbo.Fn_InList` — **`pTk`/`pTk_du` rỗng ⇒ 0 dòng**

WHERE:
```sql
where g.ma_cty = @pMa_cty
  and dbo.Fn_InList(g.tk, @pTk) = 1
  and dbo.Fn_InList(g.tk_du, @pTk_du) = 1
  and thang between @pThang1 and @pThang2
  and nam = @pNam
  and ((case @pNo_co when '1' then g.ps_no else g.ps_co end) <> 0 ...)
```

→ `@pTk` / `@pTk_du` là **DANH SÁCH tài khoản**; rỗng ⇒ **0 dòng**.

### Dữ liệu thật (cty 001, năm 2026)

| `pTk` | `pTk_du` | `pNo_co` | Tháng | Số dòng / cột |
|---|---|---|---|---:|
| `''` | `''` | `0` | 1..12 | **0** |
| `'1111'` | `''` | `0` | 1..12 | **0** |
| `'1111'` | `'131'` | **`0`** | 1..12 | **2 / 15** |
| `'1111'` | `'131'` | **`1`** | 1..12 | **3.893** → cap 300 |
| `'1111'` | `'131'` | `''` | 1..12 | 2 |
| `'1111'` | `'131'` | `0` | 12..12 | **0** |

→ `pNo_co='1'` (PS Nợ) nhiều dòng hơn `'0'`/'' (PS Có).

## Tham số SP — 7/7 (wrapper đã đủ)

`@pMa_cty, @pNam, @pThang1, @pThang2, @pTk, @pTk_du, @pNo_co`.

## Giao diện (6 field)

Tiêu đề · Năm · **Tháng từ** · **Tháng đến** · **Danh sách tài khoản** ·
**Danh sách TK đối ứng** · **Nợ / Có** (`0 - PS Có` / `1 - PS Nợ`)

## Việc đã làm

1. `Gl\Rpt\Glrptf5bcpt04ct` (`extends AbstractReport`, 6 prop) + `submit()` cap 300
2. View `gl/rpt/glrptf5bcpt04ct.blade.php` + filter `gl/rpt/filters/glrptf5bcpt04ct.blade.php`
3. Route override `02.80.23` trong `SimbaMenuRouteMetadata`

## Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/gl/rpt/glrptf5bcpt04ct → 200
labels: Tiêu đề | Năm | Tháng từ | Tháng đến | Danh sách tài khoản
  | Danh sách TK đối ứng | Nợ / Có
default: pNam=2026, pThang1=1, pThang2=12
submit pTk='1111', pTk_du='131', pNo_co=0 → "2 dòng dữ liệu", errorMessage=null
```
