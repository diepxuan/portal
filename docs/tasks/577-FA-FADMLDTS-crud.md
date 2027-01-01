# Task 577: FADMLDTS — Bổ sung CRUD + Đổi mã + 9 cột theo DLL

- **API docs:** [api/242.md](../api/242.md) — CRUD FA DmLyDoTangGiam (asFaIns/Upd/DelDMLDTG) (2026-12-28)

## Nhóm: FA — lý do tăng giảm tài sản (menu 20.90.05)

## Mục tiêu
Task 242 đã DONE nhưng component chỉ **read-only** 5 cột. DLL `frmFADMLDTS`
**không ẩn nút nào** → **Mới · Sửa · Xoá · Đổi mã · In** → bổ sung CRUD + Đổi mã.

## Trạng thái

- **Status:** DONE (2026-12-28) — `Fa\Dict\Fadmldts` CRUD + Đổi mã; verify browser
  thật (200, 9 cột, cty 001 = 0 dòng → empty message, modal `Lý do tăng giảm [Mới]`)

## 🔑 Bằng chứng DLL (`FADMLDTS.dll/AsiaErp.UserInterface/frmFADMLDTS.cs`)

`public class frmFADMLDTS : frmDMView` — **KHÔNG ẩn nút nào**:
`cmdChgCode`, `cmdAdd`, `cmdEdit`, `cmdDel`, `cmdSearch`, `cmdPrint` đều có
Location và **không** có `.Visible = false` → **Mới · Sửa · Xoá · Đổi mã · In**.

`frmFADMLDTGEdit` bind `ma_ldtg`, `ten_ldtg`, `tg` (SelectedValue — combobox),
`ksd` (checked). `DisableFields()`: `txtMa_lydo.ReadOnly = true` khi Sửa.
`ValidData()`: bắt buộc `ma_ldtg` + `ten_ldtg` khác rỗng.

## 🔑 SP (`sysDAOInfo` table `FADMLDTG`)

| SP | Param | Vai trò |
|---|---:|---|
| `asFAGetDMLDTG` | 3 (`@pMa_cty, @pMa_ldtg, @pStruct`) | đọc → **cty 001 = 0 dòng / cty 002 = 7 dòng** |
| `asFAInsDMLDTG` | 7 (`pMa_cty, pMa_ldtg, pTg, pTen_ldtg, pKsd, pLUser, pRet`) | thêm |
| `asFAUpdDMLDTG` | 7 | sửa |
| `asFADelDMLDTG` | 3 (`pMa_cty, pMa_ldtg, pRet`) | xoá |
| `asDoiMa` | 5 (`MA_LDTG` / `FADMLDTG`) | **đổi mã** — `sidmma` MA_LDTG có `fadmldtg.ma_ldtg`, `fadmts.ma_giam_ts`, `fadmts.ma_tg_ts`, `fadmts1.ma_ldtg` |

**`tg` = T (tăng) / G (giảm)** — dữ liệu thật cty 002: `GDG/GNB/GTL` = **G**;
`NCTS/SCL/TMM/TXD` = **T**.

## Dữ liệu thật (cty 002) — **7 dòng**

| ma_ldtg | tg | ten_ldtg |
|---|---|---|
| GDG | G | Giảm giá do đánh giá |
| GNB | G | Giảm giá do nhượng bán |
| GTL | G | Giảm giá do thanh lý |
| NCTS | T | Tăng do nâng cấp tài sản |
| SCL | T | Tăng do sửa chữa lớn |
| TMM | T | Mua mới |
| TXD | T | Tăng do đầu tư xây dựng |

## 🐛 3 wrapper bug đã fix (laravel-simba)

| Wrapper | Bug | Fix |
|---|---|---|
| `AsFaInsDMLDTG` | thiếu `pRet` output | thêm `pRet` output |
| `AsFaUpdDMLDTG` | thiếu `pRet` output | thêm `pRet` output |
| `AsFaDelDMLDTG` | thiếu `pRet` output | thêm `pRet` output |

## Đã làm

1. `Fa\Dict\Fadmldts` — thêm `openCreate/openEdit/save/confirmDelete/deleteItem/openRename/renameItem`
   + 4 cột `cdate/cuser/ldate/luser`
2. View `fa/dict/fadmldts.blade.php` — 9 cột + Mới/In + Sửa/Xoá/Đổi mã mỗi dòng
   + 3 khối modal (form/đổi mã/xác nhận xoá)
3. Fix 3 wrapper `AsFa*DMLDTG`
4. Cập nhật task doc 242 + task doc 577 mới

## Bằng chứng verify browser thật (2026-12-28, cty 001)

```
/simba/fa/dict/fadmldts → 200
  headers: # | Mã lý do | Tên lý do | T/G | KSD | Ngày tạo | Người tạo |
           Ngày sửa cuối | Người sửa cuối   (9 cột)
  rows: 0 (empty: "Không tìm thấy lý do tăng giảm nào.")  ← cty 001 = 0 dòng
  btns: ["Mới","In"]  (+ Sửa/Xoá/Đổi mã mỗi dòng khi có dữ liệu)
  bấm "Mới" → heading "Lý do tăng giảm [Mới]",
    labels: Mã lý do, Tăng/Giảm, Tên lý do, Không sử dụng
    select options: ["T — Tăng","G — Giảm"]
```

## Ghi chú

- Chỉ verify **mở form** — không ghi thật DB production.
- `FADMLDTS.dll` không có ảnh SimbaERP → đối chiếu DLL + SP.
- cty 001 = 0 dòng → empty message; dữ liệu thật 7 dòng nằm ở cty 002.
