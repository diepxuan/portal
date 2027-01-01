# Task 503: CO — Bảng tính phân bổ chi phí trả trước (CoRptCTPBCPTT)

- **API docs:** [api/503.md](../api/503.md) — READ-ONLY bảng tính phân bổ CP trả trước (2026-12-28)

## Nhóm: CO (Giá thành)

## Mục tiêu
Tạo màn hình Portal cho menu **17.60.08** "Bảng tính phân bổ chi phí trả trước"
(`CoRptCTPBCPTT`) — menu active chưa có component/route/task doc.

## Trạng thái

- **Status:** DONE (2026-12-27) — component `Co\Rpt\Corptctpbcptt176008` +
  route `co.rpt.corptctpbcptt176008`, verify browser thật (200, **0 dòng**)
- **Menu:** `17.60.08` — "Bảng tính phân bổ chi phí trả trước" (type=4, active=1)
- **DLL:** `CoRptCTPBCPTT` / `frmCoRptCTPBCPTT` (trong `CoRptKHCPTT.dll`)
- **SP:** `asCoRptKHCPTT` (sysReportInfo `ma_mau=01`) — **9 tham số**

## 🔑 PHÁT HIỆN: menu active cuối cùng thiếu component báo cáo

Audit **98 report route** thiếu Livewire class → chỉ **2 active=1**:

| Route | Menu | DLL |
|---|---|---|
| `gl.rpt.gldkctgs` | 02.20.05 | GLDKCTGS (đã có PR #661, task 255) |
| `co.rpt.corptctpbcptt176008` | 17.60.08 | CoRptCTPBCPTT ← **đã port** |

→ **100% menu active report đã có component** (sau task này).

## 🔑 Route name phải có suffix menuid

2 menu cùng DLL `CoRptCTPBCPTT` (`17.60.08` + `18.60.08` chỉ có trong metadata) →
base route name `co.rpt.corptctpbcptt` bị `groupCount>=2` → metadata gắn suffix
**`co.rpt.corptctpbcptt176008`**. Auto-register chỉ sinh class name bare
`Corptctpbcptt` → **route bare, không có component**.

**Fix**: đặt class **`Corptctpbcptt176008`** (suffix menuid) → route
`co.rpt.corptctpbcptt176008` có component (`resolver` → component đúng).

## 🔑 SP `asCoRptKHCPTT` 9 tham số, form gốc chỉ 4

`@pMa_Cty, @pNgay1, @pNgay2, @pMa_bpsd, @pMa_cp, @pTk_pb, @pTk_cp, @pMa_phi,
@pMa_spct`.

- Form gốc `LoadData()` = (CompanyID, `txtNgay1`, `txtNgay2`, **`txtMa_bpsd`**) —
  **4 giá trị**
- 5 tham số còn lại dùng **default SP** (`pMa_cp='CP03'`, các tham số '' → `'%'`)
- Portal có filter cho cả 9 tham số (Mã BPSD · Mã CP · TK PB · TK CP · Mã phi ·
  Mã SPCT) + Báo cáo + Kỳ báo cáo; **default `pMa_cp='CP03'`** đúng SP

## Dữ liệu thật (cty 001)

| Tham số | Số dòng |
|---|---:|
| `pNgay1=2026-12-01, pNgay2=2026-12-31, pMa_bpsd='', pMa_cp='CP03'` | **0** |

## Giao diện (8 field — theo form gốc, không có ảnh simba-docs)

Báo cáo (`pTieu_de`) · Kỳ báo cáo · **Mã BPSD** · Mã CP · TK PB · TK CP ·
Mã phi · Mã SPCT

## Việc đã làm

1. `Co\Rpt\Corptctpbcptt176008` (`extends AbstractReport`, cap 300)
2. View `co/rpt/corptctpbcptt176008.blade.php` + filter
   `co/rpt/filters/corptctpbcptt176008.blade.php`
3. Task doc mới này

## Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/co/rpt/corptctpbcptt176008 → 200
component catalog::co.rpt.corptctpbcptt176008
labels: Báo cáo | Kỳ báo cáo | Mã BPSD | Mã CP | TK PB | TK CP | Mã phi | Mã SPCT
default: pNgay1=2026-12-01, pMa_cp=CP03
submit → 0 dòng, errorMessage=null
```
