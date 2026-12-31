# Task 570: SIDMHD — Port mới Danh mục hợp đồng + CRUD + Đổi mã (3 menu SO/PO/IN)

## Nhóm: SO/PO/IN — danh mục hợp đồng (06.90.32 SO, 10.90.08 PO, 14.90.26 IN)

## Mục tiêu
Task 098 để **BLOCKED** vì bảng `SiDmHd` 0 dòng cả 2 cty. Nhưng **3 menu active**
đều có route metadata mà **chưa có component** → thiếu code. Đối chiếu ảnh →
port component + view + CRUD + Đổi mã, + alias PO/IN.

## Trạng thái

- **Status:** DONE (2026-12-28) — `So\Dict\Sidmhd` + aliases PO/IN; verify browser
  thật **3 route** 200, 16 cột, 0 dòng, modal Mới 13 label
- **Kết thúc BLOCKED** của task 098
- **Ảnh đối chiếu:** `sidmhd-hop-dong.webp` + `...-moi.webp`

## 🔑 Ảnh SimbaERP vs Portal

| | SimbaERP (ảnh) | Portal cũ | Portal mới |
|---|---|---|---|
| Cột | **Loại HĐ, Mã HĐ, Số HĐ, Tên HĐ, Mã KH, Ngày HĐ, Ngày hết hạn, Nội dung, Giá trị...** | **không có component** | **16 cột** (khớp ảnh + Thao tác) |
| Nút | **Mới · Sửa · Xoá · Đổi mã · In** | — | **Mới · In** + Sửa/Xoá/Đổi mã mỗi dòng |
| Dữ liệu | 0 dòng | — | 0 dòng + thông báo rõ |

## 🔑 SP (`sysDAOInfo` table `SIDMHD`)

| SP | Param | Vai trò |
|---|---:|---|
| `asSIGetDMHD` | 3 (`@pMa_cty, @pMa_hd, @pStruct`) | đọc — `LEFT JOIN ardmkh kh` + `sidmnhhd nh`, `ten_loai = CASE loai 1='Bán' 2='Mua'` → **0 dòng cả 2 cty** |
| `asSIInsDMHD` | 16 | thêm |
| `asSIUpdDMHD` | 16 | sửa |
| `asSIDelDMHD` | 3 (`pMa_cty, pMa_hd, pRet`) | xoá |
| `asDoiMa` | 5 (`MA_HD` / `SIDMHD`) | **đổi mã** — `sidmma` MA_HD có `sidmhd.ma_hd`, `apct1/3/4.ma_hd` |

Khoá **`(ma_cty, ma_hd)`**.

## Đã làm

1. `So\Dict\Sidmhd` mới — `openCreate/openEdit/save/confirmDelete/deleteItem/openRename/renameItem`
2. Alias `Po\Dict\Sidmhd` + `In\Dict\Sidmhd` (cùng logic, view chung)
3. View `so/dict/sidmhd.blade.php` — 16 cột + Mới/In + 3 khối modal
4. Cập nhật task doc 098 (hết BLOCKED) + task doc 570 mới

## Bằng chứng verify browser thật (2026-12-28, cty 001)

```
/simba/so/dict/sidmhd → 200
/simba/po/dict/sidmhd → 200
/simba/in/dict/sidmhd → 200
  headers: Loại HĐ | Mã HĐ | Số HĐ | Tên HĐ | Mã KH | Ngày HĐ | Ngày hết hạn |
           Nội dung | Giá trị NT | Mã ntệ | Nhóm HĐ | KSD | Ngày tạo |
           Người tạo | Ngày sửa cuối | Người sửa cuối   (16 cột)
  rows: 0 (empty: "Không có hợp đồng nào (SIDMHD cty 001 = 0 dòng).")
  btns: ["Mới","In"]
  bấm "Mới" → heading "Hợp đồng [Mới]", labels 13 field
```

## Ghi chú

- Chỉ verify **mở modal** — không ghi thật DB production.
- Menu `90.10.17` (si.vch.sidmhd, type 1) **active=0** — chờ Sếp bật.
- `SIDMHD` là danh mục dùng chung 3 module (SO bán / PO mua / IN kho), lọc theo
  `loai` (1 Bán, 2 Mua).
