# Task 558: GLBUDGET — Port mới UI + CRUD (12 tháng) theo ảnh SimbaERP (hết BLOCKED)

- **API docs:** [api/558.md](../api/558.md) — CRUD GlBudget 12 tháng (asGLIns/Upd/DelBudget) (2026-12-28)

## Nhóm: GL — khai báo kế hoạch ngân sách (menu 02.10.24)

## Mục tiêu
Task 254 trước đây để **BLOCKED** vì bảng `GlBudget` 0 dòng. Nhưng menu metadata
đã có route `gl.vch.glbudget` mà **chưa có component** → thực chất thiếu code.
Đối chiếu ảnh SimbaERP → port UI + CRUD.

## Trạng thái

- **Status:** DONE (2026-12-28) — `Gl\Vch\Glbudget` mới + view; verify browser
  thật (200, **18 cột**, 0 dòng, modal Mới 19 label)
- **Kết thúc BLOCKED** của task 254
- **Ảnh đối chiếu:** `glbudget-khai-bao-ke-hoach-ngan-sach.webp`,
  `glbudget-khai-bao-ke-hoach-ngan-sach-moi.webp`

## 🔑 Ảnh SimbaERP vs Portal

| | SimbaERP (ảnh) | Portal cũ | Portal mới |
|---|---|---|---|
| Cột | **TK, Tên TK, TK đ/ư, Mã BP, Mã phi, Mã SPCT, Tháng 01 ... Tháng 12** | **không có component** | **18 cột đúng ảnh** |
| Nút | **Mới · Sửa · Xoá · In** (**KHÔNG Đổi mã** — DLL ẩn `cmdChgCode`) | — | **Mới · In** (+ Sửa/Xoá mỗi dòng) |
| Dữ liệu | 0 dòng (bảng rỗng) | — | 0 dòng + thông báo rõ |

## 🔑 Bằng chứng DLL

`GLBudget.dll/AsiaERP.UserInterface/frmGLBudget.cs`:
```csharp
public class frmGLBudget : frmDMView
cmdChgCode.Visible = false;   // KHÔNG Đổi mã
```
`frmGLBudgetEdit : frmDMEdit` bind 12 tháng (grid `Tháng` / `Dự Toán` / `Số liệu mẫu`).

## 🔑 SP (`sysDAOInfo` table `GLBUDGET`)

| SP | Param | Vai trò |
|---|---:|---|
| `asGLGetBudget` | 9 (`@pMa_cty, @pNam, @pStt_rec, @pMa_tk, @pMa_tk_du, @pMa_bp, @pMa_phi, @pMa_spct, @pTtps_no_co`) | đọc — `LEFT JOIN gldmtk` (tk, tk_du) `sidmbp` `sidmphi` `sidmspct` → **cty 001 = 0 dòng** |
| `asGLInsBudget` | 23 (`pStt_rec, pMa_cty, pNam, pTk, pTk_du, pTtps_no_co, pMa_bp, pMa_phi, pMa_spct, pUser, pT1..pT12, pRet`) | thêm |
| `asGLUpdBudget` | 23 | sửa |
| `asGLDelBudget` | 2 (`pStt_rec, pMa_cty`) | xoá |

## Đã làm

1. `Gl\Vch\Glbudget` mới — `openCreate/openEdit/save/confirmDelete/deleteItem`,
   payload đủ 12 tháng `pT1..pT12`, filter năm/tài khoản
2. View `gl/vch/glbudget.blade.php` — 18 cột + Mới/In + modal 12 tháng + xác nhận Xoá
3. Cập nhật task doc 254 + task doc 558 mới

## Bằng chứng verify browser thật (2026-12-28, cty 001)

```
/simba/gl/vch/glbudget → 200
  headers: TK | Tên TK | TK đ/ư | Mã BP | Mã phi | Mã SPCT |
           Tháng 01 ... Tháng 12  (18 cột)
  rows: 0 (empty: "Không có kế hoạch ngân sách nào (GLBUDGET cty 001 = 0 dòng).")
  btns: ["Mới","In"]
  bấm "Mới" → heading "Kế hoạch ngân sách [Mới]",
    labels: Năm, Tài khoản, TK đ/ư, Mã BP, Mã phi, Mã SPCT, Ttps nợ/có,
            Tháng 01 ... Tháng 12
```

## Ghi chú

- Chỉ verify **mở modal** — không ghi thật DB production.
- Bảng 0 dòng vẫn verify được **cột + nút + modal** (không bị chặn như trước).
