# Task 545: CODMSPCT — Bổ sung 4 cột (Ngày tạo/Người tạo/Sửa cuối) + nút In theo ảnh SimbaERP

- **API docs:** [api/469.md](../api/469.md) — bổ sung 4 cột audit (cdate/cuser/ldate/luser) + nút In (2026-12-28)

## Nhóm: CO/IN — danh mục sản phẩm/công trình (menu 18.90.02, 18.90.05, 14.90.23)

## Mục tiêu
Đối chiếu **ảnh SimbaERP** (`codmspct-san-pham-danh-sach.webp`) với UI Portal
(task 167 chỉ 7 cột, không nút In) → bổ sung cột + nút In.

## Trạng thái

- **Status:** DONE (2026-12-27) — bổ sung 4 cột + nút `In`; verify browser thật
  3 route 200 (18.90.02 = 19 dòng sản phẩm)
- **Ảnh đối chiếu:** `codmspct-san-pham-danh-sach.webp`
- **Lưu ý:** ảnh xác nhận **KHÔNG có Mới/Sửa/Xoá** (chỉ In/Thoát) → Portal giữ
  chỉ đọc, không port CRUD

## 🔑 Ảnh SimbaERP vs Portal UI

| | SimbaERP (ảnh) | Portal cũ | Portal mới |
|---|---|---|---|
| Cột lưới | **8 cột**: Mã SPCT, Tên SPCT, ĐVT, Ngày tạo, Người tạo, Ngày sửa cuối, Người sửa cuối | 7 cột (thiếu 4 cột ngày/người) | **11 cột** (+ #, Mã nhóm, Tên nhóm, SP) |
| Nút | **In · Thoát** (KHÔNG Mới/Sửa/Xoá) | — | **In** |
| Dữ liệu | 19 dòng (EBBM1820EST24035, KSVCT2501820...) | 19 dòng | 19 dòng — khớp ảnh |

## 🔑 SP (từ `sysDAOInfo` table `CODMSPCT`)

`asCOGetDMSPCT` (4: `pMa_cty, pMa_spct, pStruct, pIsSP`) — `SELECT ... cdate,
cuser, ldate, luser ...`; `pIsSP='1'` sản phẩm (`san_pham=1`), `'0'` công trình.

## Dữ liệu thật (cty 001)

| Loại | Số dòng |
|---|---:|
| `san_pham=1` (18.90.02 Sản phẩm) | **19** — EBBM1820EST24035 (Bộ chăn bốn mùa, ĐVT Bộ), KSVCT2501820, NW16, NHDD141909... |
| `san_pham=0` (18.90.05 Công trình) | **0** |
| cty 002 `san_pham=1` | 5 |

## Đã làm

1. `Co\Dict\Codmspct` — `map` thêm `cdate, cuser, ldate, luser`
2. View `co/dict/codmspct.blade.php` — thêm 4 cột + nút `In`; `colspan` 7 → 11
3. `Co\Dict\Codmspct189002`, `Codmspct189005`, `In\Dict\Codmspct` kế thừa (không sửa)
4. Cập nhật task doc 167 + task doc 545 mới

## Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/co/dict/codmspct189002 → 200
  headers: # | Mã SPCT | Tên SPCT | ĐVT | Mã nhóm | Tên nhóm | SP |
           Ngày tạo | Người tạo | Ngày sửa cuối | Người sửa cuối
  rows: 19, btns: ["In"]
/simba/co/dict/codmspct189005 → 200, rows 1 (dòng trống — công trình = 0 dòng)
/simba/in/dict/codmspct → 200, rows 19, btns: ["In"]
```

## Ghi chú

- **Không port CRUD** — ảnh SimbaERP xác nhận chỉ có In/Thoát (menu này là danh
  sách tra cứu, sửa qua form khác — ảnh không có Mới/Sửa/Xoá).
- Cột Mã nhóm/Tên nhóm/SP ở Portal là thêm của task 167 (không mâu thuẫn ảnh).
