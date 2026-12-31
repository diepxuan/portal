# Task 537: SIDMNT — Bổ sung CRUD (Mới/Sửa/Xoá/Đổi mã) + 8 cột theo ảnh SimbaERP

- **API docs:** [api/479.md](../api/479.md) — CRUD SIDMNT ngoại tệ (asSIIns/Upd/DelDMNT) (2026-12-28)

## Nhóm: SI/CA — danh mục ngoại tệ (menu 90.10.26)

## Mục tiêu
Đối chiếu **ảnh SimbaERP** với UI Portal (task 479/087 chỉ read-only 4 cột) → port
đầy đủ CRUD và bổ sung cột hiển thị như SimbaERP.

## Trạng thái

- **Status:** DONE (2026-12-27) — `Ca\Dict\Sidmnt` CRUD đầy đủ, verify browser
  thật (200, 9 cột, modal Mới)
- **Ảnh đối chiếu:** `simba-docs/images/asia/si/sidmnt-danh-muc-ngoai-te.webp`
- **Trước (task 479/087):** chỉ 4 cột (`ma_nt, ten_nt, ksd` + #), không CRUD

## 🔑 Ảnh SimbaERP vs Portal UI

| | SimbaERP (ảnh) | Portal cũ | Portal mới |
|---|---|---|---|
| Cột lưới | **8 cột**: Mã ntệ, Tên ngoại tệ, KSD, Ngày tạo, Người tạo, Ngày sửa cuối, Người sửa cuối, ma_cty | 4 cột | **9 cột** (+ #) |
| Nút | **Mới · Sửa · Xoá · In · Thoát** | — | **Mới · Sửa · Xoá · Đổi mã · In** |
| Lọc | "Tên chứa" | Mã/tên | Mã/tên |
| Modal | Mã ntệ + Tên ngoại tệ + KSD | — | đúng 3 control |

## 🔑 SP (từ `sysDAOInfo` table `SIDMNT`)

| SP | Param | Vai trò |
|---|---:|---|
| `asSIGetDMNT` | 3 (`@pMa_cty, @pMa_nt, @pStruct`) | đọc — `where a.Ma_cty like @pMa_cty + '%' and a.Ma_nt like @pMa_nt + '%' and @pStruct = '0'` → **7 dòng cty 001** |
| `asSIInsDMNT` | 6 (`+ pTen_nt, pKsd, pLUser, pRet`) | thêm |
| `asSIUpdDMNT` | 6 | sửa |
| `asSIDelDMNT` | 3 (`pRet`) | xoá |
| `asDoiMa` | 5 (`code_name='MA_NT'`, `table_name='SIDMNT'`) | đổi mã |

## Dữ liệu thật (cty 001)

7 dòng: CAD (Dollar Canada, KSD=1), CNY (Nhân dân tệ, KSD=0), EUR (đồng Euro),
JPN (Yên nhật), KVN (Nghìn Đồng), USD (Đô La Mỹ), VND (đồng).

## Đã làm

1. `Ca\Dict\Sidmnt` — thêm `openCreate/openEdit/save/confirmDelete/deleteItem/openRename/renameItem`
2. View `ca/dict/sidmnt.blade.php` — 9 cột + nút + 3 khối modal (Mới/Sửa, Đổi mã, xác nhận Xoá)
3. Task doc 537 mới

## Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/ca/dict/sidmnt → 200
headers: # | Mã ntệ | Tên ngoại tệ | KSD | Ngày tạo | Người tạo | Ngày sửa cuối |
         Người sửa cuối | ma_cty
rows: 7
bấm "Mới" → heading "Ngoại tệ [Mới]" (showForm=true, err=null)
```

## Ghi chú

- Chỉ verify **mở form** — không ghi thật vào DB production (giữ nguyên dữ liệu Sếp).
- "Thoát" ở SimbaERP: Portal dùng điều hướng sidebar.
