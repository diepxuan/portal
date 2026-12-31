**API docs:** [api/501.md](../api/501.md) — READ-ONLY asINRptF5CD01 (2026-12-28)

# Task 501: IN — F5 Thẻ kho/Sổ chi tiết vật tư in tất cả (INRptF5CD01)

## Nhóm: IN (Hàng tồn kho)

## Mục tiêu
Tạo màn hình Portal cho **2 menu** `14.80.08` + `14.80.09` "F5 - Thẻ kho/Sổ chi
tiết vật tư in tất cả" (cùng SP `asINRptF5CD01`) — menu active chưa có route /
chưa có task doc.

## Trạng thái

- **Status:** DONE (2026-12-27) — component `In\Rpt\Inrptf5cd01` + route
  `in.rpt.inrptf5cd01`, verify browser thật (**0 dòng** — đúng dữ liệu)
- **Menu:** `14.80.08` (Thẻ kho) + `14.80.09` (Số chi tiết vật tư), `type=''`
- **SP:** `asINRptF5CD01` — **10 tham số** (wrapper đã đúng)

## 🔑 Menu F5 `sysMenu.type = ''` → không tự sinh route

Và **2 menu share SP** → phải đặt `route_name` **riêng** cho 14.80.09 để tránh
`groupCount>=2` gây suffix menuid (xem task 499):

```php
'14.80.08' => ['route_name' => 'in.rpt.inrptf5cd01',        'url' => '/simba/in/rpt/inrptf5cd01'],
'14.80.09' => ['route_name' => 'in.rpt.inrptf5cd01_148009', 'url' => '/simba/in/rpt/inrptf5cd01148009'],
```

## 🔑 ĐẶC THÙ SP: `ma_vt = @pMa_vt` **EXACT MATCH** (không LIKE)

WHERE (từ `OBJECT_DEFINITION`):
```sql
WHERE ma_vt = @pMa_vt
  AND ma_kho LIKE @pMa_kho + '%'
  AND ma_vitri LIKE @pMa_vitri + '%'
  AND ma_lo LIKE @pMa_lo + '%'
  AND tk_vt LIKE @pTk_vt + '%'
```
→ **`@pMa_vt` rỗng ⇒ 0 dòng**; phải truyền đúng 1 mã vật tư. SP join `indmvt`
với `ton_kho='1'`.

Test `pMa_vt='ANHDD08'` + `pNgay2='2026-12-31'` → **0 dòng**: `afGetTonCuoiVt`
có 1 dòng (so_luong -36, tien_nt 6.160.000) nhưng `indmvt` cty 001 **không có**
`ANHDD08` → join hết.

## Tham số SP — 10/10 (wrapper đã đúng)

`@pMa_cty, @pMa_vt, @pMa_kho, @pMa_vitri, @pMa_lo, @pTk_vt, @pNgay1, @pNgay2,
@pNxt, @pPSDC`

## Giao diện (9 field)

Tiêu đề `THẺ KHO / SỔ CHI TIẾT VẬT TƯ` · Kỳ báo cáo (`component.timer` +
`syncTimer`) · **Mã vật tư** (`input-indmvt`) · Mã kho · Mã vị trí · Mã lô ·
TK vật tư · **Nhập / Xuất** (1/2) · PS điều chuyển

## Việc đã làm

1. `In\Rpt\Inrptf5cd01` (`extends AbstractReport`, 9 prop)
2. View `in/rpt/inrptf5cd01.blade.php` + filter `in/rpt/filters/inrptf5cd01.blade.php`
3. Route override `14.80.08` (bare) + `14.80.09` (route riêng)

## Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/in/rpt/inrptf5cd01 → 200
component catalog::in.rpt.inrptf5cd01, default pNgay1=2026-12-01, pNgay2=2026-12-31
labels: Tiêu đề | Kỳ báo cáo | Chọn thời gian | Mã vật tư | Mã kho | Mã vị trí
  | Mã lô | TK vật tư | Nhập / Xuất | PS điều chuyển
submit (mã VT trống) → 0 dòng, errorMessage=null
```
