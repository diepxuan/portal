# Task 549: FADMBPSD — Bổ sung CRUD (Mới/Sửa/Xoá/Đổi mã) + 7 cột theo ảnh SimbaERP

- **API docs:** [api/129.md](../api/129.md) — CRUD FA/IN DmBPSD (task 549; API đã có từ task 571) (2026-12-28)

## Nhóm: FA/IN — bộ phận sử dụng công cụ (2 menu: 20.90.08, 14.90.29)

## Mục tiêu
Đối chiếu **ảnh SimbaERP** (`fadmpsd-bo-phan-su-dung.webp`, `...-moi.webp`) với
UI Portal (task 129 chỉ read-only 4 cột) → port CRUD.

## Trạng thái

- **Status:** DONE (2026-12-27) — `Fa\Dict\Fadmbpsd` CRUD đầy đủ; verify browser
  thật (200, 7 cột + #, modal Mới)
- **Ảnh đối chiếu:** `fadmpsd-bo-phan-su-dung.webp` +
  `fadmpsd-bo-phan-su-dung-moi.webp`
- **Trước (task 129):** read-only 4 cột (`ma_bpsd, ten_bpsd, ksd` + #)

## 🔑 Ảnh SimbaERP vs Portal UI

| | SimbaERP (ảnh) | Portal cũ | Portal mới |
|---|---|---|---|
| Cột lưới | **7 cột**: Mã BPSD, Tên BPSD, KSD, Ngày tạo, Người tạo, Ngày sửa cuối, Người sửa cuối | 4 cột | **8 cột** (+ #) |
| Nút | **Mới · Sửa · Xoá · Đổi mã · In · Thoát** | — | **Mới · Sửa · Xoá · Đổi mã · In** |
| Modal | Mã BPSD + Tên BPSD + KSD | — | đúng 3 control |

## 🔑 SP (từ `sysDAOInfo` table `FADMBPSD`)

| SP | Param | Vai trò |
|---|---:|---|
| `asFAGetDMBPSD` | 3 (`@pMa_cty, @pMa_bpsd, @pStruct`) | đọc — `Select ... from FADMBPSD where ... and @pStruct='0'` → **0 dòng cty 001 / 3 dòng cty 002** |
| `asFAInsDMBPSD` | 6 | thêm |
| `asFAUpdDMBPSD` | 6 | sửa |
| `asFADelDMBPSD` | 3 | xoá |
| `asDoiMa` | 5 (`code_name='MA_BPSD'`, `table_name='FADMBPSD'`) | đổi mã — `sidmma` có `codmcptt`, `cokhcptt`, `fadmcc`, `fadmts`, `fadmbpsd` |

## Dữ liệu thật

| cty | Số dòng |
|---|---:|
| 001 | **0** |
| 002 | **3** — BPBH (Bộ phận bán hàng), BPQLDN (Bộ phận quản lý doanh nghiệp), BPSX (Bộ phận sản xuất) |

## Đã làm

1. `Fa\Dict\Fadmbpsd` — thêm `openCreate/openEdit/save/confirmDelete/deleteItem/openRename/renameItem`
   + `cdate/cuser/ldate/luser`
2. View `fa/dict/fadmbpsd.blade.php` — 8 cột + nút + 3 khối modal
3. `In\Dict\Fadmbpsd` (alias PR #724/task 531) thừa hưởng CRUD (sau khi merge)
4. Task doc 549 mới

## Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/fa/dict/fadmbpsd → 200
  headers: # | Mã BPSD | Tên BPSD | KSD | Ngày tạo | Người tạo |
           Ngày sửa cuối | Người sửa cuối
  rows: 1 ("Không tìm thấy bộ phận sử dụng nào." — cty 001 = 0 dòng),
        btns: ["Mới","In"]
  bấm "Mới" → heading "Bộ phận sử dụng [Mới]"
```

## Ghi chú

- Chỉ verify **mở form** — không ghi thật DB production.
- `FADMBPSD` cty 001 = 0 dòng; cty 002 = 3 dòng.
- Route `in.dict.fadmbpsd` nằm ở PR #724 (task 531) — chưa merge vào main; sẽ
  tự có CRUD sau khi cả 2 merge.
