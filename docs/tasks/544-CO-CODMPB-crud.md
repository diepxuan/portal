# Task 544: CODMPB — Bổ sung CRUD master-detail (Mới/Sửa/Xoá) + 8 cột theo ảnh SimbaERP

- **API docs:** [api/462.md](../api/462.md) — CRUD CO DmPB master-detail (task 544; API đã có từ task 581) (2026-12-28)

## Nhóm: CO — bút toán phân bổ tự động (menu 18.90.20)

## Mục tiêu
Đối chiếu **ảnh SimbaERP** (`codmpb-but-toan-phan-bo-tu-dong.webp`,
`codmpb-but-toan-phan-bo-tu-dong-moi.webp`) với UI Portal (task 462 chỉ đọc) →
port CRUD master-detail.

## Trạng thái

- **Status:** DONE (2026-12-27) — `Co\Dict\Codmpb` CRUD master-detail, verify
  browser thật (200, 8 cột, modal 2 section)
- **Ảnh đối chiếu:** `codmpb-but-toan-phan-bo-tu-dong.webp` + `...-moi.webp`
- **Trước (task 462):** read-only, 10 cột, **không CRUD**, không lưới detail

## 🔑 Ảnh SimbaERP vs Portal UI

| | SimbaERP (ảnh) | Portal cũ | Portal mới |
|---|---|---|---|
| Lưới master | **8 cột**: STT, Tên bút toán, TK phân bổ, Số ctừ, Theo SPCT, KSD, Người tạo, Người sửa cuối | 10 cột (read-only) | **8 cột + Thao tác** |
| Lưới detail | **TK nhận phân bổ** (TK nhận PB, Tên tài khoản) | **không có** | **có** (dòng detail dưới mỗi master) |
| Nút | **Mới · Sửa · Xoá** (KHÔNG Đổi mã) | — | **Mới · Sửa · Xoá** |
| Modal Mới | **"Thông tin tài khoản phân bổ"** (Tên bút toán, TK phân bổ, Số thứ tự, Số chứng từ, "Theo sản phẩm công trình", "Không sử dụng") + **"Thông tin tài khoản nhận phân bổ"** (TK nhận + Thêm/Xóa) | — | **đúng 2 section** |

## 🔑 SP (từ `sysDAOInfo` `CODMPB` / `CODMPB1`)

| SP | Param | Vai trò |
|---|---:|---|
| `asCOGetDMPB` | 2 (`pMa_cty, pModuleId`) | đọc master → **0 dòng cty 001 / 2 dòng cty 002** |
| `asCOGetDMPB1` | 2 | đọc detail (TK nhận PB) |
| `asCOInsDMPB` | 12 | thêm master — ⚠️ `@pRet` = **id mới**, 0 = trùng TK phân bổ |
| `asCOUpdDMPB` | 13 | sửa master |
| `asCODelDMPB` | 5 (`pMa_cty, pId, pTk_pb, pMa_ct, pRet`) | xoá master — `pMa_ct` = **`CO2`** từ `sysMenu.par1` (menu 18.90.20) |
| `asCOInsDMPB1` | 5 | thêm detail |
| `asCODelDMPB1` | 5 | xoá detail |

`asCODelDMPB` kiểm `glct` theo `stt_rec = ma_cty + ws_id + ma_ct + id` →
`pRet` > 0 = bị chặn (đã phát sinh chứng từ GLCT).

## Dữ liệu thật

| cty | Số dòng `CODMPB` | Số dòng `CODMPB1` |
|---|---:|---:|
| 001 | **0** | **0** |
| 002 | **2** (id 1: "Bút toán phân bổ nhân công trực tiếp " tk_pb 622 so_ct 01; id 2: "... chi phí sản xuất chung" tk_pb 627 so_ct 02; moduleid CO; TheoSPCT=1, TheoBP=0, TheoTKDU=0) | **2** (id 1 → 154; id 2 → 154) |

## Đã làm

1. `Co\Dict\Codmpb` — thêm `openCreate/openEdit/save/addDetailRow/removeDetailRow/confirmDelete/deleteItem`
2. View `co/dict/codmpb.blade.php` — 8 cột + 3 nút + dòng detail + modal 2 section
   + xác nhận Xoá
3. Task doc 544 mới

## Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/co/dict/codmpb → 200
  headers: STT | Tên bút toán | TK phân bổ | Số ctừ | Theo SPCT | KSD |
           Người tạo | Người sửa cuối
  rows: 1 (dòng "Không có bút toán phân bổ nào." — cty 001 = 0 dòng)
  bấm "Mới" → heading "Bút toán phân bổ tự động [Mới]"
    sections: "Thông tin tài khoản phân bổ", "Thông tin tài khoản nhận phân bổ"
    labels: Tên bút toán, TK phân bổ, Số thứ tự, Số chứng từ,
            "Theo sản phẩm công trình", "Không sử dụng"
```

## Ghi chú

- `CODMPB`/`CODMPB1` **chỉ có dữ liệu cty 002** (2 dòng) — cty 001 = 0 dòng.
- Đã phát hiện thêm 2 wrapper **BUG** (task 533-style): `AsCOGetDMPB1`,
  `AsCOInsDMPB`, `AsCOUpdDMPB`, `AsCOInsDMPB1` gửi `[]` rỗng → đã dùng
  `ProcedureCaller::call` trực tiếp để truyền tham số đúng.
