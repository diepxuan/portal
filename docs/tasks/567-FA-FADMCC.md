# Task 567: FADMCC — Port mới Sổ công cụ dụng cụ + CRUD + fix 3 wrapper (hết BLOCKED)

- **API docs:** [api/567.md](../api/567.md) — CRUD FaDmcc sổ CCDC (asFaIns/Upd/DelDMCC) (2026-12-28)

## Nhóm: FA — sổ công cụ dụng cụ (menu 20.15.02)

## Mục tiêu
Task 241 để **BLOCKED** vì bảng `FaDmCc` 0 dòng (cả 2 cty). Nhưng metadata menu
đã có route `fa.vch.fadmcc` mà **chưa có component** → thiếu code. Đối chiếu DLL +
SP → port UI + CRUD.

## Trạng thái

- **Status:** DONE (2026-12-28) — `Fa\Vch\Fadmcc` mới + view; verify browser thật
  (200, 16 cột, 0 dòng, **chỉ nút Mới**, modal Mới 21 label)
- **Kết thúc BLOCKED** của task 241

## 🔑 Bằng chứng DLL

`FADMCC.dll/.../frmFADMCC.cs`: `public class frmFADMCC : frmDMComplexView` —
**ẩn** `cmdChgCode` + `cmdPrint` → **Mới · Sửa · Xoá** (KHÔNG Đổi mã, KHÔNG In).
`frmFADMCCEdit` bind 20 field: `ma_cc, so_ct, ngay_ct, ten_cc, dvt, so_luong,
don_gia, ng_gia, gt_da_kh, gt_cl, so_ky, kh_ky, ngay_bdkh, ngay_gt_cl, tk_cc,
tk_cp, ma_bpsd, ma_spct, ma_phi, sua_kh`.

## 🔑 SP (`sysDAOInfo` table **`FADMCC`**; `sysDictionaryComplexInfo` 20.15.02 code_name **MA_CC**)

| SP | Param | Vai trò |
|---|---:|---|
| `asFaGetDMCC` | 2 (`@pMa_cty, @pMa_cc`) | đọc → **0 dòng cả 2 cty** |
| `asFaInsDMCC` | 26 | thêm |
| `asFaUpdDMCC` | 29 (`+ pStt_rec0, pModuleid, pID`) | sửa |
| `asFaDelDMCC` | 4 (`pMa_cty, pMa_cc, pStt_rec, pRet`) | xoá |

DLL xoá còn gọi `asFaCheckMaCcExists(stt_rec, ma_cc, 1)` trước.

## 🐛 3 wrapper bug đã fix (laravel-simba)

| Wrapper | Bug | Fix |
|---|---|---|
| `AsFaInsDMCC` | thiếu `pRet` output | thêm `pRet` output |
| `AsFaUpdDMCC` | thiếu `pRet` output | thêm `pRet` output |
| `AsFaDelDMCC` | thiếu `pRet` output | thêm `pRet` output |

## Đã làm

1. `Fa\Vch\Fadmcc` mới — `openCreate/openEdit/save/confirmDelete/deleteItem`
2. View `fa/vch/fadmcc.blade.php` — 16 cột + Mới + modal 21 field + xác nhận Xoá
3. Fix 3 wrapper `AsFa*DMCC`
4. Cập nhật task doc 241 (hết BLOCKED) + task doc 567 mới

## Bằng chứng verify browser thật (2026-12-28, cty 001)

```
/simba/fa/vch/fadmcc → 200
  headers: Mã CCDC | Tên CCDC | Số CT | Ngày CT | ĐVT | Số lượng | Đơn giá |
           Nguyên giá | GT đã KH | GT còn lại | Ngày BĐKH | Ngày GTCL |
           TK CCDC | TK chi phí | Mã BPSD | Sửa KH   (16 cột)
  rows: 0 (empty: "Không có sổ công cụ dụng cụ nào (FADMCC cty 001 = 0 dòng).")
  btns: ["Mới"]   ← KHÔNG In / KHÔNG Đổi mã (đúng DLL)
  bấm "Mới" → heading "Sổ CCDC [Mới]", 21 labels
```

## Ghi chú

- Chỉ verify **mở modal** — không ghi thật DB production.
- Không có ảnh SimbaERP cho FADMCC → đối chiếu **DLL + SP + `sysDictionaryComplexInfo`**.
