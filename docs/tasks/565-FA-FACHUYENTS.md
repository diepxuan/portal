# Task 565: FACHUYENTS — Port mới Điều chuyển tài sản + CRUD + fix 3 wrapper (SHELL_ONLY → DONE)

- **API docs:** [api/565.md](../api/565.md) — CRUD FaChuyenTS (asFAIns/Upd/DelDTSD), khoá :: (2026-12-28)

## Nhóm: FA — điều chuyển tài sản (menu 20.10.17; DLL dùng chung với 20.10.08)

## Mục tiêu
Task 238 để **SHELL_ONLY** — route `fa.vch.chuyents` không tồn tại. Nay tạo mới
`Fa\Vch\Fachuyents201017` + view + CRUD.

## Trạng thái

- **Status:** DONE (2026-12-28) — component mới + view; verify browser thật
  (200, 13 cột, 0 dòng, nút Mới/In, modal Mới 9 label)

## 🔑 Route name có suffix menuid
2 menu cùng DLL FAChuyenTS (`20.10.08` **active=0** "Chuyển tài sản cố định" và
`20.10.17` "Điều chuyển tài sản") → metadata sinh route **`fa.vch.fachuyents201017`**
(class `Fachuyents201017` khớp suffix). Menu 20.10.08 hiện active=0.

## 🔑 Bằng chứng DLL

`FAChuyenTS.dll/.../frmFAChuyenTS.cs`: `public class frmFAChuyenTS : frmDMComplexView`
— **ẩn** `cmdChgCode`, `txtValue`, `cboFilter`, `cmdSearch`, `lblTen`
(**KHÔNG ẩn `cmdPrint`**) → **Mới · Sửa · Xoá · In** (KHÔNG Đổi mã, KHÔNG tìm kiếm).
`frmFAChuyenTSEdit : frmDMComplexEdit` bind `ma_ts, ngay, loai_dt, ma_bpsd,
ma_spct, ma_phi, tk_ts, tk_kh, tk_cp`.

## 🔑 SP (`sysDAOInfo` table **`FADTSD`**; `sysDictionaryComplexInfo` 20.10.08 code_name **FAChuyenTS**)

| SP | Param | Vai trò |
|---|---:|---|
| `asFAGetDTSD` | 1 (`@pMa_cty`) | đọc — `WHERE ma_cty=@pMa_cty AND is_dmts = 0` → **cty 001 = 0 dòng** (cty 002 có 6 dòng `is_dmts=1` → lọc còn 0) |
| `asFAInsDTSD` | 15 | thêm |
| `asFAUpdDTSD` | 13 (**không có `pCdate/pCuser`**) | sửa |
| `asFADelDTSD` | 5 (`pMa_cty, pMa_ts, pNgay, pLoai_dt, pRet`) | xoá |

Khoá phức hợp **`(ma_cty, ma_ts, ngay, loai_dt)`**; `loai_dt` ∈
`MA_BPSD` / `MA_SPCT` / `MA_PHI` (3 đối tượng được điều chuyển).

## 🐛 3 wrapper bug đã fix (laravel-simba)

| Wrapper | Bug | Fix |
|---|---|---|
| `AsFAInsDTSD` | thiếu `pRet` output | thêm `pRet` output |
| `AsFAUpdDTSD` | thiếu `pRet` output | thêm `pRet` output |
| `AsFADelDTSD` | thiếu `pRet` output | thêm `pRet` output |

## Đã làm

1. `Fa\Vch\Fachuyents201017` mới — `openCreate/openEdit/save/confirmDelete/deleteItem`
2. View `fa/vch/fachuyents201017.blade.php` — 13 cột + Mới/In + modal 9 field
3. Fix 3 wrapper `AsFA*DTSD`
4. Cập nhật task doc 238 (SHELL_ONLY→DONE) + task doc 565 mới

## Bằng chứng verify browser thật (2026-12-28, cty 001)

```
/simba/fa/vch/fachuyents201017 → 200
  headers: Mã TS | Ngày | Loại đối tượng | Mã BPSD | Mã SPCT | Mã phí |
           TK tài sản | TK khấu hao | TK chi phí | cdate | cuser | ldate | luser
  rows: 0 (empty: "Không có điều chuyển tài sản nào (FADTSD is_dmts=0 — cty 001 = 0 dòng).")
  btns: ["Mới","In"]
  bấm "Mới" → heading "Điều chuyển tài sản [Mới]", labels: Mã tài sản, Ngày,
    Loại đối tượng, Mã BPSD, Mã SPCT, Mã phí, TK tài sản, TK khấu hao, TK chi phí
```

## Ghi chú

- Chỉ verify **mở modal** — không ghi thật DB production.
- Không có ảnh SimbaERP cho FAChuyenTS → đối chiếu **DLL + SP + `sysDictionaryComplexInfo`**.
