# Task 478: GL — Khoản mục phí (SiDmPhi)

## Nhóm: GL

## Mục tiêu
Port màn hình **Khoản mục phí** (DLL `SIDMPHI`, bảng `SiDmPhi`) — 2 menu:
- `17.90.04` → `gl.dict.sidmphi179004`
- `90.10.20` → `gl.dict.sidmphi901020`

## Trạng thái

- **Status:** DONE (2026-12-21) — component `Gl\Dict\Sidmphi` + 2 alias
- **API docs:** [api/478.md](../api/478.md) — READ-ONLY 6 endpoint (2026-12-12)
- **DLL:** `SIDMPHI.dll`
- **SP:** `asSIGetDMPHI` (pMa_cty, pMa_phi, pStruct)

## Menu (2 menu active)

| Menu | Route | Tên |
|---|---|---|
| `17.90.04` | `gl.dict.sidmphi179004` | Khoản mục phí |
| `90.10.20` | `gl.dict.sidmphi901020` | Khoản mục phí |

## Việc đã làm

1. `Gl\Dict\Sidmphi` — component gốc
2. `Gl\Dict\Sidmphi179004` + `Gl\Dict\Sidmphi901020` — 2 alias
3. View `gl/dict/sidmphi.blade.php` — bảng 4 cột + filter mã/tên

## Bằng chứng verify browser thật (2026-12-21, cty 001)

| Route | component | kết quả | dòng đầu |
|---|---|---:|---|
| `/simba/gl/dict/sidmphi179004` | `catalog::gl.dict.sidmphi179004` | **7** | `AN \| Ăn uống` |
| `/simba/gl/dict/sidmphi901020` | `catalog::gl.dict.sidmphi901020` | **7** | `AN \| Ăn uống` |
| `/simba/gl/dict/sidmphi` | (trùng 179004) | **7** | (giống) |

Header: "Khoản mục phí"

### SP

`asSIGetDMPHI` (pMa_cty, pMa_phi, pStruct) → **7 dòng** (cty 001), 4 dòng (cty 002)

Cột: ma_cty, ma_phi, ten_phi, ksd, cdate, cuser, ldate, luser

### Bảng dữ liệu

`SiDmPhi`: cty 001 = **7**, cty 002 = **4**.

## Ghi chú

- Task 093 (SIDMPHI) cùng DLL — trước đây SHELL_ONLY.
- Route gốc `gl.dict.sidmphi` (không hậu tố) hoạt động nhưng trỏ tới
  component của 179004 (do route generic + slug trùng).
- 2 alias là cần thiết vì `SimbaMenuRouteMetadata` sinh 2 route có suffix menuid
  (17.90.04 → `179004`, 90.10.20 → `901020`).
