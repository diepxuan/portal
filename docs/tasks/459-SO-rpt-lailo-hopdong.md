# Task 459: SO — Báo cáo lãi lỗ theo hợp đồng (SORptLaiLo)

## Nhóm: SO (báo cáo)

## Mục tiêu
Port 2 báo cáo lãi lỗ theo hợp đồng (DLL `SORptLaiLo.dll`) từ SimbaERP .NET sang Portal.

## Trạng thái

- **Status:** DONE (2026-12-21) — component `So\Rpt\Sorptlailo` + 2 alias
- **API docs:** [api/459.md](../api/459.md) — READ-ONLY báo cáo (2026-12-12)
- **Nguồn phát hiện:** rà `sysMenu` active=1 có route metadata nhưng chưa có component
- **DLL:** `SORptLaiLo.dll`
- **SP:** `asSORptLaiLoHopDong` (chi tiết) + `asSORptLaiLoHopDong02` (tổng hợp)

## Menu (2 menu active)

| Menu | Route | Tên báo cáo | SP | rows |
|---|---|---|---:|---:|
| `06.20.47` | `so.rpt.sorptlailo062047` | Báo cáo lãi lỗ theo hợp đồng | `asSORptLaiLoHopDong` | **3** (18 cột) |
| `06.20.89` | `so.rpt.sorptlailo062089` | Báo cáo tổng hợp lãi lỗ theo hợp đồng | `asSORptLaiLoHopDong02` | **1** (14 cột) |

## Việc đã làm

1. `So\Rpt\Sorptlailo` — kế thừa `AbstractReport`, SP `asSORptLaiLoHopDong`
2. 2 alias mỏng: `Sorptlailo062047`, `Sorptlailo062089`
   - **Lưu ý:** 062089 dùng SP **tổng hợp** `asSORptLaiLoHopDong02` (đúng tên
     "Báo cáo **tổng hợp** lãi lỗ"), lấy từ `sysReportInfo` (ma_mau 02)
3. View `so/rpt/sorptlailo.blade.php` + filter view
4. **FIX BUG wrapper `AsSORptLaiLoHopDong::call()`** — trước đây chỉ truyền
   `pMa_cty` (thiếu 10 tham số) → luôn 0 dòng. Đã map đủ 11 tham số.

## Bằng chứng verify browser thật (2026-12-21)

| Route | HTTP | component | rows | cols |
|---|---|---:|---:|---:|
| `so.rpt.sorptlailo062047` | 200 | `catalog::so.rpt.sorptlailo062047` | **3** | 10 |
| `so.rpt.sorptlailo062089` | 200 | `catalog::so.rpt.sorptlailo062089` | **1** | 8 |

## Ghi chú

- `sysReportInfo` mapping: 06.20.47 → `asSORptLaiLoHopDong` (mau 01);
  06.20.89 → `asSORptLaiLoHopDong02` (mau 02).
- Cột SP chi tiết: Stt_rec, ma_ct, So_ct, Ngay_ct, Dien_giai, Tk, Tk_du, Tien_nt,
  Tien, Ma_hd, Ten_hd, Ma_kh_hd, Ten_kh_hd, Ma_kh, Ten_kh, bold, has_sysmsg, dt_cp
