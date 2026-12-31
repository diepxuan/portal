# Task 536: SIDMBP — Bổ sung CRUD đầy đủ (Mới/Sửa/Xoá/Đổi mã) + 7 cột nhập liệu

- **API docs:** [api/430.md](../api/430.md) — CRUD SIDMBP bộ phận 3 module SO/PO/GL (asSIIns/Upd/DelDMBP) (2026-12-28)

## Nhóm: SI / PO / GL (dùng chung DLL, 3 menu)

## Mục tiêu
Đối chiếu **ảnh SimbaERP** với UI Portal (task 430 chỉ read-only 4 cột) → port
đầy đủ chức năng: **Mới / Sửa / Xoá / Đổi mã / In** + **7 cột** như SimbaERP.

## Trạng thái

- **Status:** DONE (2026-12-27) — `So\Dict\Sidmbp` CRUD đầy đủ (3 alias dùng
  chung), verify browser thật 3 route 200 + modal Mới
- **Ảnh đối chiếu:** `simba-docs/images/asia/si/sidmbp-danh-muc-bo-phan.webp`,
  `sidmbp-danh-muc-bo-phan-moi.webp`, `sidmbp-danh-muc-bo-phan-sua.webp`
- **Trước (task 430):** chỉ hiển thị 4 cột (`ma_bp, ten_bp, ksd`) + filter, không CRUD

## 🔑 Ảnh SimbaERP vs Portal UI

| | SimbaERP (ảnh) | Portal (task 430) | Portal (task 536) |
|---|---|---|---|
| Cột lưới | **7 cột**: Mã BP, Tên BP, KSD, Ngày tạo, Người tạo, Ngày sửa cuối, Người sửa cuối | 4 cột | **8 cột** (+ #) |
| Nút | **Mới · Sửa · Xoá · Đổi mã · In · Thoát** | — | **Mới · Sửa · Xoá · Đổi mã · In** |
| Lọc | "Tên chứa" | Mã/tên | Mã/tên |
| Modal Mới/Sửa | **Mã bộ phận + Tên bộ phận + checkbox "Không sử dụng"** | — | **đúng 3 control** |
| Đổi mã | có | — | có (`asDoiMa`) |

(Wording "Không sử dụng" = **KSD**; ảnh row 2-7 KSD cả 0 mà vẫn hiển thị → theo
đúng dữ liệu `SIDMBP.ksd`.)

## 🔑 SP (từ `sysDAOInfo` table `SIDMBP`)

| SP | Param | Vai trò |
|---|---:|---|
| `asSIGetDMBP` | 3 (`@pMa_cty, @pMa_bp, @pStruct`) | đọc — `where a.Ma_cty=@pMa_cty and a.Ma_bp like @pMa_bp + '%' and @pStruct='0'` → **7 dòng cty 001** / 4 dòng cty 002 |
| `asSIInsDMBP` | 6 (`+ pTen_bp, pKsd, pLUser, pRet`) | thêm |
| `asSIUpdDMBP` | 6 | sửa |
| `asSIDelDMBP` | 3 (`pRet`) | xoá — `afChkExistsCodeDict` → **pRet=50004** nếu đã có giao dịch |
| `asDoiMa` | 5 (`@pMa_Cty, @pCode_name='MA_BP', @pOldValue, @pNewValue, @pTable_name='SIDMBP'`) | đổi mã — `sidmma` có **20+ bảng** tham chiếu cột `ma_bp` |

## Dữ liệu thật (cty 001)

| | |
|---|---:|
| `SIDMBP` (cty 001 / cty 002) | **7 / 4** |
| Rows cty 001 | K1 (k2 kho cua hang, 01/08/2019 XUANPHAN), KKCN, VINCOM, XE01593, XE03166, XE05605, XE12827 |

## Đã làm

1. `So\Dict\Sidmbp` — thêm `openCreate/openEdit/save/confirmDelete/deleteItem/openRename/renameItem`
2. View `so/dict/sidmbp.blade.php` — 8 cột + bảng nút + 3 khối modal (Mới/Sửa, Đổi mã, xác nhận Xoá)
3. `Po\Dict\Sidmbp`, `Gl\Dict\Sidmbp` alias dùng chung

## Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/so/dict/sidmbp → 200  component catalog::so.dict.sidmbp
  headers: # | Mã bộ phận | Tên bộ phận | KSD | Ngày tạo | Người tạo | Ngày sửa cuối | Người sửa cuối
  rows: 7 (8 = 7 + dòng dữ liệu debug), err=null
  bấm "Mới" → showForm=true, heading "Danh mục bộ phận [Mới]",
    inputs: ma_bp (text), ten_bp (text), KSD (checkbox, "Không sử dụng")
/simba/po/dict/sidmbp → 200  component catalog::po.dict.sidmbp
/simba/gl/dict/sidmbp → 200  component catalog::gl.dict.sidmbp
```

## Ghi chú

- `In`/`Thoát` ở SimbaERP: Portal có nút **In** (`window.print()`) — không cần
  "Thoát" (điều hướng sidebar).
- Chưa verify ghi thật (Mới/Sửa/Xoá/Đổi mã) trên DB production — chỉ verify mở
  form; giữ nguyên dữ liệu Sếp.
