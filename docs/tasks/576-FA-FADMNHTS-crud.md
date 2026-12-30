# Task 576: FADMNHTS — Bổ sung CRUD (Mới/Sửa/Xoá) + 9 cột theo DLL

- **API docs:** [api/132.md](../api/132.md) — CRUD FA DmNhomTS (asFAIns/Upd/DelDMNHTS) (2026-12-28)

## Nhóm: FA — nhóm tài sản (menu 20.90.11)

## Mục tiêu
Task 132 đã DONE nhưng component chỉ **read-only** 4 cột. DLL `frmFADMNHTS`
cho phép **Mới · Sửa · Xoá** (ẩn Đổi mã/In/tìm kiếm) → bổ sung CRUD.

## Trạng thái

- **Status:** DONE (2026-12-28) — `Fa\Dict\Fadmnhts` CRUD; verify browser thật
  (200, 9 cột, cty 001 = 0 dòng → empty message, modal `Nhóm tài sản [Mới]`)

## 🔑 Bằng chứng DLL (`FADMNHTS.dll/AsiaErp.UserInterface/frmFADMNHTS.cs`)

`public class frmFADMNHTS : frmDMComplexView`:
- `cmdChgCode.Visible = false` → **KHÔNG Đổi mã**
- `txtValue`, `cboFilter`, `cmdSearch`, `lblTen` `.Visible = false` → **KHÔNG
  tìm kiếm**
- `cmdPrint.Visible = false` → **KHÔNG In**
- `cmdAdd`, `cmdEdit`, `cmdDel` **visible** → **Mới · Sửa · Xoá**

`frmFADMNHTSEdit` bind `ma_nhts`, `ten_nhts`, `loai_nh` (SelectedValue — combobox),
`ksd` (Checked).
`DisableFields()`: `ma_nhts.ReadOnly = true`, `cboLoai_nh.Enabled = false` → khi
**Sửa** khoá cả `ma_nhts` + `loai_nh` (khoá 3 cột), chỉ sửa `ten_nhts` + `ksd`.

## 🔑 SP (`sysDAOInfo` table `FADMNHTS`)

| SP | Param | Vai trò |
|---|---:|---|
| `asFAGetDMNHTS` | 4 (`@pMa_cty, @pMa_nhts, @pStruct, @pLoai_nh`) | đọc → **cty 002 = 7 dòng** (loai_nh=1 → 5, loai_nh=2 → 2); cty 001 = 0 |
| `asFAInsDMNHTS` | 7 (`pMa_cty, pMa_nhts, pLoai_nh, pTen_nhts, pKsd, pLUser, pRet`) | thêm |
| `asFAUpdDMNHTS` | 7 | sửa |
| `asFADelDMNHTS` | 4 (`pMa_cty, pMa_nhts, pLoai_nh, pRet`) | xoá |

**Khoá `(ma_cty, ma_nhts, loai_nh)`** — 3 cột, `loai_nh` thuộc khoá.
`sysDictionaryComplexInfo`: `FADMNHTS` code_name `MA_NHTS`.

## Dữ liệu thật

- **cty 001 = 0 dòng** (empty message "Không tìm thấy nhóm tài sản nào.")
- **cty 002 = 7 dòng**: `2111 Nhà cửa, vật kiến trúc`, `2112 Máy móc thiết bị`,
  `2113 Phương tiện vận tải truyền dẫn`, … (loai_nh 1 = 5, loai_nh 2 = 2)

## 🐛 3 wrapper bug đã fix (laravel-simba)

| Wrapper | Bug | Fix |
|---|---|---|
| `AsFAInsDMNHTS` | thiếu `pRet` output | thêm `pRet` output |
| `AsFAUpdDMNHTS` | thiếu `pRet` output | thêm `pRet` output |
| `AsFADelDMNHTS` | thiếu `pRet` output | thêm `pRet` output |

## Đã làm

1. `Fa\Dict\Fadmnhts` — thêm `openCreate/openEdit/save/confirmDelete/deleteItem`
   (nhận đủ 2 phần khoá `ma_nhts` + `loai_nh`) + 4 cột `cdate/cuser/ldate/luser`;
   **KHÔNG** Đổi mã/In theo DLL
2. View `fa/dict/fadmnhts.blade.php` — 9 cột + Mới + Sửa/Xoá mỗi dòng + 2 khối modal
3. Fix 3 wrapper `AsFA*DMNHTS`
4. Cập nhật task doc 132 + task doc 576 mới

## Bằng chứng verify browser thật (2026-12-28, cty 001)

```
/simba/fa/dict/fadmnhts → 200
  headers: # | Mã nhóm TS | Tên nhóm tài sản | Loại nhóm | KSD | Ngày tạo |
           Người tạo | Ngày sửa cuối | Người sửa cuối   (9 cột)
  rows: 0 (empty: "Không tìm thấy nhóm tài sản nào.")  ← cty 001 = 0 dòng
  btns: ["Mới"]  (+ Sửa/Xoá mỗi dòng khi có dữ liệu)
  bấm "Mới" → heading "Nhóm tài sản [Mới]",
    labels: Mã nhóm TS, Loại nhóm, Tên nhóm tài sản, Không sử dụng
```

## Ghi chú

- Chỉ verify **mở form** — không ghi thật DB production.
- `FADMNHTS.dll` không có ảnh SimbaERP → đối chiếu DLL + SP.
- cty 001 = 0 dòng → modal Mới verify đủ; dữ liệu thật 7 dòng nằm ở cty 002.
