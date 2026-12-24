# Task 481: FA/CO — Tính toán & phân bổ (8 menu từ sysCalcInfo)

## Nhóm: FA / CO

## Mục tiêu
Port 8 màn hình **Tính toán / phân bổ** (SP ghi — display-only) từ bảng
`sysCalcInfo` sang Portal.

## Trạng thái

- **Status:** DONE (2026-12-21) — component `Fa\Vch\Facalcgia` +
- **API docs:** [api/481.md](../api/481.md) — READ-ONLY 8 menu (2026-12-12)
  `Co\Vch\Cocalcgia` + 8 alias
- **Nguồn phát hiện:** `sysCalcInfo` (bảng map menuid → SP tính toán)

## 8 menu

| Menu | Route | SP | Mô tả |
|---|---|---|---|
| `20.10.23` | `fa.vch.facalkhts` | `asFaCalDepreciation` | Tính khấu hao TSCĐ |
| `20.10.29` | `fa.vch.fadelkhts` | `asFaDelDepreciation` | Xoá khấu hao TSCĐ |
| `20.10.35` | `fa.vch.fapostts2gl` | `asFAPost2GlCt` | Phân bổ khấu hao TSCĐ |
| `20.10.38` | `fa.vch.fadelts2gl` | `asFADelPostGlCt` | Xoá phân bổ khấu hao TSCĐ |
| `20.15.08` | `fa.vch.fapostcc2gl` | `asFaCcCalDepreciation` | Phân bổ CCDC |
| `20.15.11` | `fa.vch.fadelcc2gl` | `asFADelPostCc2GlCt` | Xoá phân bổ CCDC |
| `17.15.05` | `co.vch.copostcptt2gl171505` | `asCoCpCalDepreciation` | Phân bổ chi phí trả trước |
| `17.15.11` | `co.vch.codelpostcp2gl171511` | `asCODelPostCp2GlCt` | Xoá phân bổ chi phí trả trước |

## Bằng chứng verify browser thật (2026-12-21)

| Route | component | dòng (menu \| SP \| mô tả) |
|---|---|---|
| `/simba/fa/vch/facalkhts` | `catalog::fa.vch.facalkhts` | `20.10.23 \| dbo.asFaCalDepreciation \| Tính khấu hao tài sản cố định` |
| `/simba/fa/vch/fadelkhts` | `catalog::fa.vch.fadelkhts` | `20.10.29 \| dbo.asFaDelDepreciation \| Xoá khấu hao tài sản cố định` |
| `/simba/fa/vch/fapostts2gl` | `catalog::fa.vch.fapostts2gl` | `20.10.35 \| dbo.asFAPost2GlCt \| Phân bổ khấu hao TSCĐ` |
| `/simba/fa/vch/fadelts2gl` | `catalog::fa.vch.fadelts2gl` | `20.10.38 \| dbo.asFADelPostGlCt \| Xoá phân bổ khấu hao TSCĐ` |
| `/simba/fa/vch/fapostcc2gl` | `catalog::fa.vch.fapostcc2gl` | `20.15.08 \| dbo.asFaCcCalDepreciation \| Phân bổ CCDC` |
| `/simba/fa/vch/fadelcc2gl` | `catalog::fa.vch.fadelcc2gl` | `20.15.11 \| dbo.asFADelPostCc2GlCt \| Xoá phân bổ CCDC` |
| `/simba/co/vch/copostcptt2gl171505` | `catalog::co.vch.copostcptt2gl171505` | `17.15.05 \| dbo.asCoCpCalDepreciation \| Phân bổ chi phí trả trước` |
| `/simba/co/vch/codelpostcp2gl171511` | `catalog::co.vch.codelpostcp2gl171511` | `17.15.11 \| dbo.asCODelPostCp2GlCt \| Xoá phân bổ chi phí trả trước` |

Header: "Tính toán & phân bổ"

## ⚠️ SP GHI — không gọi

Tất cả 8 SP đều **INSERT/UPDATE** (tính khấu hao / phân bổ ghi vào sổ cái) →
màn hình chỉ hiển thị metadata `sysCalcInfo`, **chưa gắn nút gọi**.

## Kỹ thuật

- Base chung: `Fa\Vch\Facalcgia` + `Co\Vch\Cocalcgia` — dùng
  `static::MENU_ID` (không dùng `self::` — bug đã gặp ở task 480).
- View chung `fa/vch/facalcgia.blade.php` — bảng thông tin + cảnh báo.

## Ghi chú

- `asGetCalcInfo(pMenuID)` → 1 dòng metadata (menuid, spname, description, par0..9).
- 3 menu IN tính giá đã làm ở task 480 (PR #549).
- `sysCalcInfo` còn 2 menu `active=0` (`04.10.29`, `06.10.46`, `10.10.50`).
