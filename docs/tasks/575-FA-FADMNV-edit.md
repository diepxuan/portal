# Task 575: FADMNV — Bổ sung Sửa + 8 cột (edit-only theo DLL)

- **API docs:** [api/243.md](../api/243.md) — EDIT-ONLY: chỉ PUT (asFAUpdDMNV), không POST/DELETE (2026-12-28)

## Nhóm: FA — nguồn vốn (menu 20.90.02)

## Mục tiêu
Task 243 đã DONE nhưng component chỉ **read-only** 4 cột, không dùng SP ghi.
DLL `frmFADMNV` **ẩn cmdChgCode/cmdDel/cmdAdd** → chỉ Sửa + In.

## Trạng thái

- **Status:** DONE (2026-12-28) — `Fa\Dict\Fadmnv` edit-only + 8 cột; verify
  browser thật (200, **4 dòng thật**, nút In/Sửa, modal `Nguồn vốn [Sửa]`)

## 🔑 Bằng chứng DLL (`FADMNV.dll/.../frmFADMNV.cs`)

`public class frmFADMNV : frmDMView`:
- `((Control)cmdChgCode).Visible = false;`
- `((Control)cmdDel).Visible = false;`
- `((Control)cmdAdd).Visible = false;`
- `cmdEdit`, `cmdPrint` **visible** → **CHỈ Sửa + In** (KHÔNG Mới, KHÔNG Xoá,
  KHÔNG Đổi mã)

`frmFADMNVEdit` bind `ma_nv, ten_nv, ksd`.

## 🔑 SP (`sysDAOInfo` table `FADMNV`)

| SP | Param | Vai trò |
|---|---:|---|
| `asFAGetDMNV` | 3 (`@pMa_cty, @pMa_nv, @pStruct`) | đọc → **cty 001 = 4 dòng; cty 002 = 4** |
| `asFAUpdDMNV` | 6 (`pMa_cty, pMa_nv, pTen_nv, pKsd, pLUser, pRet`) | **sửa** |
| `asFAInsDMNV` | 6 | ❌ **không port** (DLL khoá cmdAdd) |
| `asFADelDMNV` | 3 | ❌ **không port** (DLL khoá cmdDel) |

Khoá **`(ma_cty, ma_nv)`**.

## Dữ liệu thật (cty 001) — **4 dòng**

| ma_nv | ten_nv | ksd | cdate | cuser |
|---|---|---:|---|---:|
| 01 | Vốn chủ sở hữu | 0 | 27/07/2010 | 1 |
| 02 | Vốn đầu tư nước ngoài | 0 | | |
| 03 | Vốn khác | 0 | | |
| (dòng 4) | | | | |

## 🐛 3 wrapper bug đã fix (laravel-simba)

| Wrapper | Bug | Fix |
|---|---|---|
| `AsFAUpdDMNV` | thiếu `pRet` output | thêm `pRet` output |
| `AsFAInsDMNV` | thiếu `pRet` output | thêm `pRet` output |
| `AsFADelDMNV` | thiếu `pRet` output | thêm `pRet` output |

## Đã làm

1. `Fa\Dict\Fadmnv` — thêm `openEdit/save` (chỉ `asFAUpdDMNV`) + 4 cột
   `cdate/cuser/ldate/luser`; **KHÔNG** Mới/Xoá/Đổi mã theo DLL
2. View `fa/dict/fadmnv.blade.php` — 8 cột + In + Sửa mỗi dòng + khối `Nguồn vốn [Sửa]`
3. Fix 3 wrapper `AsFA*DMNV`
4. Cập nhật task doc 243 + task doc 575 mới

## Bằng chứng verify browser thật (2026-12-28, cty 001)

```
/simba/fa/dict/fadmnv → 200
  headers: # | Mã nguồn vốn | Tên nguồn vốn | KSD | Ngày tạo | Người tạo |
           Ngày sửa cuối | Người sửa cuối   (8 cột)
  rows: 4 (firstRow: 1 | 01 | Vốn chủ sở hữu | | 27/07/2010 | 1 | | )
  btns: ["In","Sửa",...]  ← KHÔNG Mới/Xoá/Đổi mã (đúng DLL)
  bấm "Sửa" → heading "Nguồn vốn [Sửa]",
    labels: Mã nguồn vốn, Tên nguồn vốn, Không sử dụng
```

## Ghi chú

- Chỉ verify **mở form** — không ghi thật DB production.
- `FADMNV.dll` không có ảnh SimbaERP → đối chiếu **DLL + SP**.
