# Task 548: INDMLO — Bổ sung CRUD (Mới/Sửa/Xoá/Đổi mã) + 9 cột theo ảnh SimbaERP

- **API docs:** [api/106.md](../api/106.md) — CRUD IN DmLô (task 548; API đã có từ task 580) (2026-12-28)

## Nhóm: IN — danh mục lô hàng (menu 14.90.20)

## Mục tiêu
Đối chiếu **ảnh SimbaERP** (`indmlo-danh-muc-lo.webp`, `indmlo-lo-hang-moi.webp`,
`indmlo-doi-ma.webp`) với UI Portal (task 106 chỉ read-only 6 cột) → port CRUD.

## Trạng thái

- **Status:** DONE (2026-12-27) — `In\Dict\Indmlo` CRUD đầy đủ; verify browser
  thật (200, 10 cột, **4 dòng**, modal Sửa + Đổi mã)
- **Ảnh đối chiếu:** `indmlo-danh-muc-lo.webp`, `indmlo-lo-hang-moi.webp`,
  `indmlo-doi-ma.webp`
- **Trước (task 106):** read-only 6 cột, không CRUD, không Đổi mã

## 🔑 Ảnh SimbaERP vs Portal UI

| | SimbaERP (ảnh) | Portal cũ | Portal mới |
|---|---|---|---|
| Cột lưới | **9 cột**: Mã lô, Tên lô, Hạn dùng, Trạng thái, KSD, Ngày tạo, Người tạo, Ngày sửa cuối, Người sửa cuối | 6 cột | **10 cột** (+ #) |
| Nút | **Mới · Sửa · Xoá · Đổi mã · In · Thoát** | — | **Mới · Sửa · Xoá · Đổi mã · In** |
| Modal | Mã lô, Tên lô, Hạn dùng, Trạng thái, KSD | — | **đúng 5 control** |
| Đổi mã | **"Doi ma"** (Mã cũ + Mã mới) | — | **có** (`asDoiMa`) |

## 🔑 SP (từ `sysDAOInfo` table `INDMLO`)

| SP | Param | Vai trò |
|---|---:|---|
| `asINGetDMLO` | 3 (`@pMa_cty, @pMa_lo, @pStruct`) | đọc — `SELECT ... FROM INDMLO ...` → **4 dòng cty 001 / 5 cty 002** |
| `asINInsDMLO` | 8 | thêm |
| `asINUpdDMLO` | 8 | sửa |
| `asINDelDMLO` | 3 (`pRet`) | xoá |
| `asDoiMa` | 5 (`code_name='MA_LO'`, `table_name='INDMLO'`) | đổi mã — `sidmma` có `ApCt1/3/4`, `ArCt1/3`... |

## Dữ liệu thật (cty 001) — khớp ảnh 100%

**4 dòng**: CCAY (chiếu cây), CDHCS (chiếu diều hòa), CDHT (chiếu diều hòa),
CHAT (chiếu hạt) — DUCTN 02/07/2022.

## Đã làm

1. `In\Dict\Indmlo` — thêm `openCreate/openEdit/save/confirmDelete/deleteItem/openRename/renameItem`
2. View `in/dict/indmlo.blade.php` — 10 cột + nút + 3 khối modal (Mới/Sửa, Đổi mã, xác nhận Xoá)
3. Task doc 548 mới

## Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/in/dict/indmlo → 200
  headers: # | Mã lô | Tên lô | Hạn dùng | Trạng thái | KSD | Ngày tạo |
           Người tạo | Ngày sửa cuối | Người sửa cuối
  rows: 4, btns: ["Mới","In","Sửa","Xoá","Đổi mã"]
  bấm "Sửa" → heading "Lô hàng [Sửa]",
    labels: Mã lô, Tên lô, Hạn dùng, Trạng thái, Không sử dụng
  bấm "Đổi mã" → heading "Đổi mã lô hàng"
```

## Ghi chú

- Chỉ verify **mở form/modal** — không ghi thật DB production.
- Ảnh khớp dữ liệu thật 100% (4 dòng CCAY/CDHCS/CDHT/CHAT).
