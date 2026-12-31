# Task 568: FABHCC — Port mới Báo hỏng công cụ dụng cụ + CRUD + fix 2 wrapper (SHELL_ONLY → DONE)

- **API docs:** [api/568.md](../api/568.md) — CRUD FaBhcc báo hỏng CCDC (asFaIns/Upd/DelBHCC) (2026-12-28)

## Nhóm: FA — báo hỏng công cụ dụng cụ (menu 20.15.05)

## Mục tiêu
Task 131 để **SHELL_ONLY** — route `fa.vch.dgts-old` không tồn tại (route cũ ghi
sai). Nay tạo mới `Fa\Vch\Fabhcc` + view (route đúng = `fa.vch.fabhcc` theo
metadata menuid 20.15.05).

## Trạng thái

- **Status:** DONE (2026-12-28) — `Fa\Vch\Fabhcc` mới + view; verify browser thật
  (200, 16 cột, 0 dòng, **chỉ nút Mới**, modal Mới 12 label)

## 🔑 Bằng chứng DLL

`FABHCC.dll/.../frmFABHCC.cs`: `public class frmFABHCC : frmDMView` — **ẩn**
`cmdChgCode` + `cmdPrint` → **Mới · Sửa · Xoá** (KHÔNG Đổi mã, KHÔNG In).
`frmFABHCCEdit` bind `ma_cc, so_ct, ngay_ct, ten_cc, dvt, so_luong, don_gia,
ngay_giam, tk_cp, tk_cc, ma_bpsd, gt_da_kh, stt_rec`.

## 🔑 SP (DLL DAO + `OBJECT_DEFINITION`; bảng **`FADMCC`** lọc `tg=0`)

| SP | Param | Vai trò |
|---|---:|---|
| `asFaGetBHCC` | 1 (`@pMa_cty`) | đọc — `from Fadmcc where Ma_cty=@pMa_cty and tg=0` → **cty 001 = 0 dòng** |
| `asFaGetBHCCInfo` | 5 (`pMa_cty, pMa_cc, pID, pIsEdit, pStt_rec`) | số lượng còn lại |
| `asFaInsBHCC` | 18 | thêm |
| `asFaUpdBHCC` | 10 | sửa |
| `asFaDelBHCC` | 4 (`pMa_cty, pMa_cc, pID, pRet`) | xoá |

Khoá **`(ma_cty, ma_cc, id)`** (`id` của dòng FADMCC).

## 🐛 2 wrapper bug đã fix (laravel-simba)

| Wrapper | Bug | Fix |
|---|---|---|
| `AsFaInsBHCC` | thiếu `pRet` output | thêm `pRet` output |
| `AsFaDelBHCC` | thiếu `pRet` output | thêm `pRet` output |

## Đã làm

1. `Fa\Vch\Fabhcc` mới — `openCreate/openEdit/save/confirmDelete/deleteItem`
2. View `fa/vch/fabhcc.blade.php` — 16 cột + Mới + modal 12 field + xác nhận Xoá
3. Fix 2 wrapper `AsFaInsBHCC`/`AsFaDelBHCC`
4. Cập nhật task doc 131 (SHELL_ONLY→DONE) + task doc 568 mới

## Bằng chứng verify browser thật (2026-12-28, cty 001)

```
/simba/fa/vch/fabhcc → 200
  headers: Mã CCDC | Tên CCDC | Số CT | Ngày CT | ĐVT | Số lượng | Đơn giá |
           Ngày giảm | GT đã KH | TK CCDC | TK chi phí | Mã BPSD | cdate |
           cuser | ldate | luser   (16 cột)
  rows: 0 (empty: "Không có báo hỏng CCDC nào (FADMCC tg=0 — cty 001 = 0 dòng).")
  btns: ["Mới"]   ← KHÔNG In / KHÔNG Đổi mã (đúng DLL)
  bấm "Mới" → heading "Báo hỏng CCDC [Mới]", labels 12 field
```

## Ghi chú

- Chỉ verify **mở modal** — không ghi thật DB production.
- Không có ảnh SimbaERP cho FABHCC → đối chiếu **DLL + SP**.
- `sysMenu.par1` của menu 20.15.05 = `FA3`.
