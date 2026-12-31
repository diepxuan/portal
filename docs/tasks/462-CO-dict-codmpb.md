# Task 462: CO — Bút toán phân bổ tự động (CODMPB)

## Nhóm: CO

## Mục tiêu
Port danh mục **Bút toán phân bổ tự động** (menu `18.90.20`, DLL `CODMPB`) từ
SimbaERP .NET sang Portal.

## Trạng thái

- **Status:** DONE (2026-12-21) — component `Co\Dict\Codmpb` (route `co.dict.codmpb`)
- **API docs:** [api/462.md](../api/462.md) — READ-ONLY 2 endpoint (2026-12-12)
- **Nguồn phát hiện:** rà `sysMenu` active=1 có route metadata nhưng chưa có component
- **DLL:** `CODMPB.dll`
- **SP:** `asCOGetDMPB` (pMa_cty, pModuleId)

## Menu (1 menu active)

| Menu | Route | Tên |
|---|---|---|
| `18.90.20` | `co.dict.codmpb` | Bút toán phân bổ tự động |

## Việc đã làm

1. `Co\Dict\Codmpb` — Livewire component, gọi `AsCOGetDMPB`
2. View `co/dict/codmpb.blade.php` — bảng 10 cột
3. **FIX BUG wrapper `AsCOGetDMPB::call()`** — trước đây truyền `[]` rỗng
   (giống `AsCOGetDMSPCT` task 167, `AsARRptBCCN03` task 453) → luôn 0 dòng.
   Đã map 2 tham số (`pMa_cty`, `pModuleId`).

## Bằng chứng verify browser thật (2026-12-21, cty 002)

- HTTP **200**, component `catalog::co.dict.codmpb`
- **2 kết quả** (cty 002, module CO)
- header "Bút toán phân bổ tự động"
- dòng đầu: `1 | Bút toán phân bổ nhân công trực tiếp | 622 | 01`

### Bộ lọc

- `pModuleId` (mặc định `CO`), `search` (tên bút toán, TK, số CT)

## Ghi chú

- SP `asCOGetDMPB` lọc `Ma_cty = @pMa_cty AND moduleid = @pModuleId`.
  Cty 001 (mặc định portal) = **0 dòng**; chỉ **cty 002** có 2 dòng.
- Bảng `CoDmPb` cũng chỉ có dữ liệu cty 002 (2 dòng).
- Cột: ma_cty, id, stt, ten_bt, tk_pb, so_ct, ksd, theospct, TheoBP, TheoTKDU,
  tien_pb, tien_pb_nt, cuser, luser


---

## Cập nhật (2026-12-28 — task 581): CRUD + fix 3 wrapper

Ảnh `codmpb-but-toan-phan-bo-tu-dong.webp`: lưới chính 8 cột + lưới con
`TK nhận phân bổ/Tên TK nhận phân bổ` + **Mới · Sửa · Xoá**.
DLL `frmCODMPB : frmDMComplexView` **ẩn** `cmdChgCode`, `cmdPrint` → KHÔNG Đổi mã,
KHÔNG In.
SP: `asCOGetDMPB`(2) → **cty 002 = 2 dòng** / cty 001 = 0;
`asCOInsDMPB`(12), `asCOUpdDMPB`(13, có `pID`), `asCODelDMPB`(5, `pMa_ct` = module).
🐛 **3 wrapper bug**: `AsCOInsDMPB` + `AsCOUpdDMPB` **payload RỖNG**;
`AsCODelDMPB` thiếu `pRet` output.
`CODMPB1` (lưới con) **chưa port**.

Verify `/simba/co/dict/codmpb` → 200, 9 cột, 0 rows (cty 001), modal
`Bút toán phân bổ [Mới]` 8 label.
