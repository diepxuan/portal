# Task 540: SIDMNHHD — Bổ sung CRUD (Mới/Sửa/Xoá/Đổi mã) + 7 cột theo ảnh SimbaERP

- **API docs:** [api/084.md](../api/084.md) — CRUD SIDMNHHD 3 module SO/PO/IN (asSIIns/Upd/DelDMNHHD) (2026-12-28)

## Nhóm: SI/PO/IN — nhóm hợp đồng (3 menu: 06.90.31 / 10.90.07 / 14.90.25)

## Mục tiêu
Đối chiếu **ảnh SimbaERP** với UI Portal (task 084 chỉ read-only 5 cột) → port CRUD.

## Trạng thái

- **Status:** DONE (2026-12-27) — `So\Dict\Sidmnhhd` CRUD đầy đủ, `Po`/`In`
  kế thừa; verify browser thật 3 route 200 + modal Mới
- **Ảnh đối chiếu:** `sidmnhhd-nhom-hop-dong.webp`
- **Trước (task 084):** read-only 5 cột, 0 CRUD

## 🔑 Ảnh SimbaERP vs Portal UI

| | SimbaERP (ảnh) | Portal cũ | Portal mới |
|---|---|---|---|
| Cột lưới | **7 cột**: Mã nhóm HĐ, Tên nhóm HĐ, KSD, Ngày tạo, Người tạo, Ngày sửa cuối, Người sửa cuối | 5 cột | **8 cột** (+ #) |
| Nút | **Mới · Sửa · Xoá · Đổi mã · Thoát** | — | **Mới · Sửa · Xoá · Đổi mã · In** |
| Lọc | "Tên chứa" | Mã/tên | Mã/tên |
| Modal | Mã nhóm HĐ + Tên nhóm HĐ + KSD | — | đúng 3 control |

## 🔑 SP (từ `sysDAOInfo` table `SIDMNHHD`)

| SP | Param | Vai trò |
|---|---:|---|
| `asSIGetDMNHHD` | 3 (`@pMa_cty, @pMa_nhhd, @pStruct`) | đọc — `where a.Ma_cty=@pMa_cty AND a.ma_nhhd LIKE @pMa_nhhd +'%' AND @pStruct='0'` → **0 dòng cty 001 / 4 dòng cty 002** |
| `asSIInsDMNHHD` | 6 | thêm |
| `asSIUpdDMNHHD` | 6 | sửa |
| `asSIDelDMNHHD` | 3 | xoá |
| `asDoiMa` | 5 (`code_name='MA_NHHD'`, `table_name='SIDMNHHD'`) | đổi mã |

## Dữ liệu thật

| cty | Số dòng |
|---|---:|
| 001 | **0** |
| 002 | **4** — B001 (Bán hàng trong nước), B002 (Xuất khẩu), M001 (Mua hàng trong nước), M002 (Mua hàng nhập khẩu) |

## Đã làm

1. `So\Dict\Sidmnhhd` — thêm `openCreate/openEdit/save/confirmDelete/deleteItem/openRename/renameItem`
2. View `so/dict/sidmnhhd.blade.php` — 8 cột + nút + 3 khối modal
3. `Po\Dict\Sidmnhhd` + `In\Dict\Sidmnhhd` — kế thừa base (bỏ `render()` trùng lặp, chỉ giữ `moduleTitle()`)
4. Cập nhật task doc 084 + task doc 540 mới

## Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/so/dict/sidmnhhd → 200
  headers: # | Mã nhóm HĐ | Tên nhóm HĐ | KSD | Ngày tạo | Người tạo |
           Ngày sửa cuối | Người sửa cuối
  rows: 1 (dòng "Không tìm thấy nhóm hợp đồng nào." — cty 001 = 0 dòng)
  bấm "Mới" → heading "Nhóm hợp đồng [Mới]"
/simba/po/dict/sidmnhhd → 200 (same, heading "Nhóm hợp đồng [Mới]")
/simba/in/dict/sidmnhhd → 200 (same)
```

## Ghi chú

- `SIDMNHHD` cty 001 = 0 dòng → bảng trống đúng dữ liệu; cty 002 = 4 dòng.
- Chỉ verify **mở form** — không ghi thật DB production.
