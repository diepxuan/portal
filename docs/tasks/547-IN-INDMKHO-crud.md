# Task 547: INDMKHO — Bổ sung CRUD (Mới/Sửa/Xoá/Đổi mã) + 15 cột theo ảnh SimbaERP

- **API docs:** [api/100.md](../api/100.md) — CRUD IN DmKho (task 547; API đã có từ task 579) (2026-12-28)

## Nhóm: IN — danh mục kho hàng (menu 14.90.14)

## Mục tiêu
Đối chiếu **ảnh SimbaERP** (`indmkho-danh-muc-kho.webp`, `indmkho-kho-hang-moi.webp`,
`indmkho-doi-ma.webp`) với UI Portal (task 100 chỉ read-only 15 cột) → port CRUD.

## Trạng thái

- **Status:** DONE (2026-12-27) — `In\Dict\Indmkho` CRUD đầy đủ (không còn
  dùng `IndmkhoQuery` cho view — giữ nguyên Query cho API), verify browser thật
  (200, 17 cột, **19 dòng**, modal Sửa + Đổi mã)
- **Ảnh đối chiếu:** `indmkho-danh-muc-kho.webp`, `indmkho-kho-hang-moi.webp`,
  `indmkho-doi-ma.webp`
- **Trước (task 100):** read-only 15 cột (bảng thô, không CRUD, không Đổi mã)

## 🔑 Ảnh SimbaERP vs Portal UI

| | SimbaERP (ảnh) | Portal cũ | Portal mới |
|---|---|---|---|
| Cột lưới | **15 cột**: Mã kho, Tên kho, Kho Đại lý, TK đại lý, Địa chỉ, Người liên hệ, ĐT, Fax, Email, STT NTXT, KSD, Ngày tạo, Người tạo, Ngày sửa cuối, Người sửa cuối | 15 cột (bảng thô) | **17 cột** (+ #, Thao tác) |
| Nút | **Mới · Sửa · Xoá · Đổi mã · In · Thoát** | — | **Mới · Sửa · Xoá · Đổi mã · In** |
| Lọc | "Tên chứa" | Mã kho | Mã/tên kho |
| Modal | Mới: Mã kho, Tên kho, Kho Đại lý, TK đại lý, STT NTXT, Địa chỉ, Người liên hệ, ĐT, Fax, Email, KSD | — | **đủ các field** |
| Đổi mã | **"Doi ma / Change code"** (Mã cũ + Mã mới) | — | **có** (`asDoiMa`) |

## 🔑 SP (từ `sysDAOInfo` table `INDMKHO`)

| SP | Param | Vai trò |
|---|---:|---|
| `asINGetDMKHO` | 3 (`@pMa_cty, @pMa_kho, @pStruct`) | đọc — `SELECT ... FROM INDMKHO a WHERE a.Ma_cty LIKE ... AND a.Ma_kho LIKE ... AND @pStruct='0'` → **19 dòng cty 001 / 2 cty 002** |
| `asINInsDMKHO` | 14 | thêm |
| `asINUpdDMKHO` | 14 | sửa |
| `asINDelDMKHO` | 3 (`pRet`) | xoá |
| `asDoiMa` | 5 (`code_name='MA_KHO'`, `table_name='INDMKHO'`) | **đổi mã** — `sidmma` có `incdfifo`, `incdvt`, `InCdVt13`... |

## Dữ liệu thật (cty 001) — khớp ảnh 100%

**19 dòng**: CH01593 (Cân hang 01593), CH03166, CH05605, CH12827, K1 (Kho 1),
K2 (Kho cửa hàng), K3, KCC (Kho nhập hàng), KCT1 (Kho Đồng Hới), KCHO (Kho chờ
hàng), KKCN (Kho khu công nghiệp), KKH (Kho kiểm hàng), KLTK (Cửa hàng 110 Lý
Thường Kiệt), KSX (Kho sản xuất thành phẩm), KWIN (Cửa hàng Vincom), KXE01593,
KXE03166, KXE05605, KXE12827.

## Đã làm

1. `In\Dict\Indmkho` — thêm `openCreate/openEdit/save/confirmDelete/deleteItem/openRename/renameItem`
   (gọi thẳng `AsINGetDMKHO` + `ProcedureCaller` cho write; `IndmkhoQuery` vẫn
   dùng cho API `api.v1.in.dict.indmkho`)
2. View `in/dict/indmkho.blade.php` — 17 cột + nút + 3 khối modal (Mới/Sửa, Đổi mã, xác nhận Xoá)
3. Task doc 547 mới

## Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/in/dict/indmkho → 200
  headers: # | Mã kho | Tên kho | Kho Đại lý | TK đại lý | Địa chỉ |
           Người liên hệ | ĐT | Fax | Email | STT NTXT | KSD | Ngày tạo |
           Người tạo | Ngày sửa cuối | Người sửa cuối | (Thao tác)
  rows: 19, btns: ["Mới","In","Sửa","Xoá","Đổi mã",...]
  bấm "Sửa" → heading "Kho hàng [Sửa]",
    labels: Mã kho, Tên kho, TK đại lý, Số thứ tự NTXT, Địa chỉ,
            Người liên hệ, Số điện thoại, Số fax, Email, Kho Đại lý
  bấm "Đổi mã" → heading "Đổi mã kho hàng",
    Mã cũ (disabled)=CH01593, Mã mới=CH01593
```

## Ghi chú

- Chỉ verify **mở form/modal** — không ghi thật DB production.
- Ảnh khớp dữ liệu thật 100% (19 dòng, cùng thứ tự CH01593...KXE12827).
- Lần đầu HTTP 500 do **Vite manifest** (`view:clear` + rebuild) — retry → 200.
