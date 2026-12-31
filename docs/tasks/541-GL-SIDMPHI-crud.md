# Task 541: SIDMPHI — Bổ sung CRUD (Mới/Sửa/Xoá/Đổi mã) + 7 cột theo ảnh SimbaERP

- **API docs:** [api/478.md](../api/478.md) — CRUD SIDMPHI khoản mục phí (asSIIns/Upd/DelDMPHI) (2026-12-28)

## Nhóm: SI/GL — khoản mục phí (2 menu: 17.90.04 / 90.10.20)

## Mục tiêu
Đối chiếu **ảnh SimbaERP** với UI Portal (task 478 chỉ read-only 4 cột) → port CRUD.

## Trạng thái

- **Status:** DONE (2026-12-27) — `Gl\Dict\Sidmphi` CRUD đầy đủ, 2 alias
  (`Sidmphi901020`, `Sidmphi179004`) kế thừa; verify browser thật 2 route 200
- **Ảnh đối chiếu:** `sidmphi-khoan-muc-phi.webp` (+ `...-moi.webp`, `...-sua.webp`)
- **Trước (task 478):** read-only 4 cột (`ma_phi, ten_phi, ksd` + #)

## 🔑 Ảnh SimbaERP vs Portal UI

| | SimbaERP (ảnh) | Portal cũ | Portal mới |
|---|---|---|---|
| Cột lưới | **7 cột**: Mã phí, Tên phí, KSD, Ngày tạo, Người tạo, Ngày sửa cuối, Người sửa cuối | 4 cột | **8 cột** (+ #) |
| Nút | **Mới · Sửa · Xoá · Đổi mã · Thoát** | — | **Mới · Sửa · Xoá · Đổi mã · In** |
| Lọc | "Tên chứa" | Mã/tên | Mã/tên |
| Modal | Mã phí + Tên phí + KSD ("Không sử dụng") | — | đúng 3 control |

## 🔑 SP (từ `sysDAOInfo` table `SIDMPHI`)

| SP | Param | Vai trò |
|---|---:|---|
| `asSIGetDMPHI` | 3 (`@pMa_cty, @pMa_phi, @pStruct`) | đọc — `where a.Ma_cty like ... and a.Ma_phi like ... and @pStruct='0'` → **7 dòng cty 001 / 4 dòng cty 002** |
| `asSIInsDMPHI` | 6 | thêm |
| `asSIUpdDMPHI` | 6 | sửa |
| `asSIDelDMPHI` | 3 | xoá |
| `asDoiMa` | 5 (`code_name='MA_PHI'`, `table_name='SIDMPHI'`) | đổi mã |

## Dữ liệu thật (cty 001)

7 dòng — khớp ảnh: `AN` (Ăn uống), `CA` (Công An), `CHO` (Chợ), `DAU` (Xăng dầu),
`SXE` (Sửa xe), `TT` (Thị Trường), `XEOM` (Xe ôm) — tất cả `ksd=0`, người tạo
DUCTN, 22–23/06/2022.

## Đã làm

1. `Gl\Dict\Sidmphi` — thêm `openCreate/openEdit/save/confirmDelete/deleteItem/openRename/renameItem`
2. View `gl/dict/sidmphi.blade.php` — 8 cột + nút + 3 khối modal (Mới/Sửa, Đổi mã, xác nhận Xoá)
3. `Sidmphi901020` / `Sidmphi179004` alias kế thừa (không cần sửa)
4. Task doc 541 mới

## Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/gl/dict/sidmphi901020 → 200
  headers: # | Mã phí | Tên phí | KSD | Ngày tạo | Người tạo | Ngày sửa cuối | Người sửa cuối
  rows: 7
  bấm "Mới" → heading "Khoản mục phí [Mới]"
/simba/gl/dict/sidmphi179004 → 200 (same, heading "Khoản mục phí [Mới]")
```

## Ghi chú

- Chỉ verify **mở form** — không ghi thật vào DB production.
- Dữ liệu khớp ảnh 100% (7 dòng, 7 mã AN/CA/CHO/DAU/SXE/TT/XEOM).
