# Task 566: FAADJUSTKHTS — Port mới Điều chỉnh khấu hao tài sản (CHỈ nút Sửa) (SHELL_ONLY → DONE)

- **API docs:** [api/566.md](../api/566.md) — EDIT-ONLY: chỉ PUT (asFAUpdKHTS), không POST/DELETE (2026-12-28)

## Nhóm: FA — điều chỉnh khấu hao tài sản (menu 20.10.26)

## Mục tiêu
Task 240 để **SHELL_ONLY** — route `fa.vch.dieuchinhkh` không tồn tại. Nay tạo
mới `Fa\Vch\Faadjustkhts` + view (chỉ nút **Sửa** — theo DLL).

## Trạng thái

- **Status:** DONE (2026-12-28) — component mới + view; verify browser thật
  (200, 12 cột, 0 dòng, **không có nút nào ngoài Sửa mỗi dòng**)

## 🔑 Bằng chứng DLL

`FAAdjustKHTS.dll/.../frmFAAdjustKHTS.cs`: `public class frmFAAdjustKHTS : frmDMComplexView`
— **ẩn** `cmdChgCode`, `cmdAdd`, `cmdDel`, `cmdPrint`, `cmdSearch`, `cboFilter`,
`txtValue`, `lblTen` → **CHỈ nút Sửa** (đổi nhãn "**Điều &chỉnh**" —
`cmdEdit.Text = "Điều &chỉnh"`). KHÔNG Mới / Xoá / Đổi mã / In.
`frmFAAdjustKHTSEdit` bind `Ma_Ts, ma_ts_tgng, Ten_Ts, T_Ng_gia, T_Gt_Da_Kh,
T_gt_cl, sua_kh, Kh_N1..4, T_Kh_Th`.

## 🔑 SP (`sysDAOInfo` table **`FAKHTS`**; `sysDictionaryComplexInfo` menuid 20.10.26 code_name **MA_FADCKH**)

| SP | Param | Vai trò |
|---|---:|---|
| `asFAGetKhTs` | 4 (`@pMa_cty, @pNam, @pThang, @pMa_ts`) | đọc — `SELECT ... INTO #TmpDaKh FROM Fakhts` → **cty 001 = 0 dòng** (cty 002 = 1 dòng) |
| `asFAUpdKhTs` | 16 | sửa |
| `asFAInsKhTs` / `asFADelKhTs` | — | **không port** (DLL không mở Mới/Xoá) |

Khoá **`(ma_cty, nam, thang, ma_ts)`**.

## Đã làm

1. `Fa\Vch\Faadjustkhts` mới — `openEdit/save/cancelForm` (CHỈ Sửa theo DLL)
2. View `fa/vch/faadjustkhts.blade.php` — 12 cột + lọc năm/tháng + nút "Điều chỉnh" mỗi dòng
3. Cập nhật task doc 240 (SHELL_ONLY→DONE) + task doc 566 mới

## Bằng chứng verify browser thật (2026-12-28, cty 001)

```
/simba/fa/vch/faadjustkhts → 200
  headers: Mã TS | Mã đánh giá | KH nguồn 1 | KH nguồn 2 | KH nguồn 3 |
           KH nguồn 4 | Mã BPSD | Mã phi | Mã SPCT | TK khấu hao | TK chi phí |
           Sửa KH   (12 cột)
  rows: 0 (empty: "Không có khấu hao tài sản nào (FAKHTS cty 001 = 0 dòng).")
  btns: []   ← KHÔNG Mới / KHÔNG Xoá / KHÔNG Đổi mã / KHÔNG In (đúng DLL)
```

## Ghi chú

- Chỉ verify **mở màn hình** — không ghi thật DB production.
- Không có ảnh SimbaERP cho FAAdjustKHTS → đối chiếu **DLL + SP + `sysDictionaryComplexInfo`**.
