# Task 471: GL — Số dư đầu kỳ các tài khoản (GLCDTK)

## Nhóm: GL

## Mục tiêu
Port màn hình **Số dư đầu kỳ các tài khoản** (menu `02.10.14`, DLL `GLCDTK`)
từ SimbaERP .NET sang Portal.

## Trạng thái

- **Status:** DONE (2026-12-21) — component `Gl\Proc\Glcdtk` (route `gl.proc.glcdtk`)
- **API docs:** [api/471.md](../api/471.md) — READ-ONLY 2 endpoint, lọc năm (2026-12-12)
- **DLL:** `GLCDTK.dll`
- **SP:** `asGLGetCdTk` (pMa_cty, pNam)

## Menu (1 menu active)

| Menu | Route | Tên |
|---|---|---|
| `02.10.14` | `gl.proc.glcdtk` | Số dư đầu kỳ các tài khoản |

## Việc đã làm

1. `Gl\Proc\Glcdtk` — Livewire component (thư mục `Gl\Proc` **tạo mới**)
2. View `gl/proc/glcdtk.blade.php` — bảng 8 cột + filter năm

## Bằng chứng verify browser thật (2026-12-21, cty 001, năm 2026)

- HTTP **200**, component `catalog::gl.proc.glcdtk`
- **112 kết quả**
- dòng đầu: `1111 | Tiền Việt Nam | VND | 9,905,867,829.00 | 0.00 | 0.00`

### SP

`asGLGetCdTk` (pMa_cty, pNam):

| pNam | cty 001 | cty 002 |
|---|---:|---:|
| 2026 | **112** | 96 |
| 2016 | 98 | 96 |
| 0 | 98 | 96 |

Cột: tk, ma_nt, du_no00, du_co00, du_no_nt00, du_co_nt00, du_no, du_co,
du_no_nt, du_co_nt, ten_tk, ... (16 cột)

### Bảng dữ liệu

`GlCdTk`: cty 001 = 740, cty 002 = 96.

## Ghi chú

- Task 147 (`GLCDTK`) cùng DLL — task 147 ghi menu 02.10.14 map sang
  `system.balance.account-opening`; task 471 là port riêng cho `gl.proc.glcdtk`.
- Số dư có giá trị thật (tk 1111 = 9,9 tỷ) — chứng tỏ dữ liệu kỳ 2026 có.
