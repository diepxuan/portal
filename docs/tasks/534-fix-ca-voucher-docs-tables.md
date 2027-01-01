# Task 534: Sửa tên bảng/SP SAI trong task doc CA voucher (027, 028, 029)

## Nhóm: Docs (task documentation) — audit

## Mục tiêu
3 task doc CA voucher (027 CA1, 028 CA2, 029 CA3) ghi **tên bảng/SP bịa**
(`CA1PH`, `CA1CT`, `CA1PH_Get`...) **không tồn tại** trong DB Simba. Sửa theo
`sysVoucherInfo` + `sysDAOInfo` (nguồn sự thật).

## Trạng thái

- **Status:** DONE (2026-12-27) — 3 doc sửa bảng/SP + thêm section "SỬA TÊN
  BẢNG/SP SAI"
- **Loại:** Docs / audit
- **Nguồn phát hiện:** rà soát task 029 (nhóm PENDING/TODO/PARTIAL) + so
  `sysVoucherInfo`/`sysDAOInfo`

## 🔑 Tên thật (từ `sysVoucherInfo` + `sysDAOInfo`)

| Voucher | Bảng header | Bảng chi tiết | SP list | SP header | SP detail |
|---|---|---|---|---|---|
| CA1 (04.10.02) | **`CaPh1`** | **`CaCt1`** | `asCAFilt1` | `asCAGetPH1`, `asCAInsPH1`, `asCAUpdPH1`, `asCADelPH1` | `asCAGetCT1`, `asCAInsCT1`, `asCAUpdCT1`, `asCADelCT1` |
| CA2 (04.10.05) | **`CaPh2`** | **`CaCt2`** | `asCAFilt2` | `asCAGetPH2`, `asCAInsPH2`, `asCAUpdPH2`, `asCADelPH2` | `asCAGetCT2`, `asCAInsCT2`, `asCAUpdCT2`, `asCADelCT2` |
| CA3 (04.10.08) | **`CaPh1`** (dùng chung CA1!) | **`CaCt1`** | `asCAFilt1` | `asCAGetPH1`... | `asCAGetCT1`... |

⚠️ **CA3 dùng `CaPh1`/`CaCt1`** (không phải CaPh3/CaCt3) — `sysVoucherInfo` CA3
ghi `ph_table_name=CAPH1, ct_table_name=CACT1`; `CaPh3`/`CaCt3` **0 dòng** vì
không dùng.

Spec cũ (sai): `CA1PH`/`CA1CT`, `CA2PH`/`CA2CT`, `CA3PH`/`CA3CT`; SP
`CA1PH_Get`, `CA1PH_Insert`, `CA3PH_Update`, `CA3CT_Delete`... → **không tồn
tại**.

## Dữ liệu thật (cty 001)

| Bảng | Số dòng |
|---|---:|
| `CaPh1` | 78.819 (CA1) + 325 (CA3) |
| `CaCt1` | 99.516 (CA1) + (CA3) |
| `CaPh2` | 2.390 (CA2) + 2.181 (CA4) |
| `CaCt2` | 5.205 (CA2) + (CA4) |

## Đã sửa

- 3 doc (027, 028, 029): bảng `CAxPH`/`CAxCT` → `CaPh1/1`, `CaPh2/2`; SP
  `CAxPH_Get` → `asCAFilt1/2`; SP insert/update/delete → `asCA...PH1/2`, `...CT1/2`
- Thêm section **"🔑 SỬA TÊN BẢNG/SP SAI"** cuối mỗi doc (bảng đối chiếu cũ/mới)
- Sửa checklist task 029 (`Tao Model CA3PH, CA3CT` → ✓ `CaPh1/CaCt1`)

## Ghi chú

- Task 030 (CA4) đã ghi đúng `CaPh2`/`CaCt2` từ trước → không sửa.
- Component Portal: `Ca\Vch\Cavchca1/2/3` + `...Edit` (task 523–525, 530).
