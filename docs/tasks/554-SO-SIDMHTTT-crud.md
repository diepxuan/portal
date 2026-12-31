# Task 554: SODMHTTT/PODMHTTT — Bổ sung CRUD (Mới/Sửa/Xoá) + 15 cột theo ảnh SimbaERP

- **API docs:** [api/208.md](../api/208.md) (SO) / [api/068.md](../api/068.md) (PO) — CRUD HTTT dual-module (task 554) (2026-12-28)

## Nhóm: SO/PO — hình thức thanh toán (2 menu: 06.90.05 SO / 10.90.02 PO)

## Mục tiêu
Đối chiếu **ảnh SimbaERP** (`sodmhttt-thanh-toan.webp` + `...-moi.webp`) với UI
Portal (task 208 read-only 7 cột) → port CRUD + đủ cột.

## Trạng thái

- **Status:** DONE (2026-12-27) — `So\Dict\Sodmhttt` (+ `Po\Dict\Podmhttt` kế thừa)
  CRUD đầy đủ; verify browser thật 2 route 200 (SO 7 dòng / PO 6 dòng)
- **Ảnh đối chiếu:** `sodmhttt-thanh-toan.webp` + `sodmhttt-thanh-toan-moi.webp`
- **Trước (task 208):** 7 cột read-only, có pagination, không CRUD

## 🔑 Ảnh SimbaERP vs Portal UI

| | SimbaERP (ảnh) | Portal cũ | Portal mới |
|---|---|---|---|
| Cột lưới | **15 cột**: Mã HTTT, Tên HTTT, TK, TK thuế GTGT bán, TK thuế GTGT mua, TK thuế XK, TK thuế GTGT XK, TK thuế TTĐB, TK chiết khấu, Người sửa, Người tạo, Ngày tạo | 7 cột | **16 cột** (+ #, Thao tác) |
| Nút | **Mới · Sửa · Xoá** (KHÔNG Đổi mã, KHÔNG In) | — | **Mới · Sửa · Xoá** |
| Dữ liệu | **7 dòng** SO (111 Tiền mặt, 112 Tiền gửi NH, 11212 ... 331, 334) | 7 dòng | 7 dòng SO / 6 dòng PO — khớp ảnh |

## 🔑 SP (từ `sysDAOInfo` table `SIDMHTTT`)

| SP | Param | Vai trò |
|---|---:|---|
| `asSIGetDMHTTT` | 4 (`@pMa_cty, @pMa_httt, @pModuleid, @pStruct`) | đọc → **SO 7 / PO 6 / IN 18 dòng cty 001** |
| `asSIInsDMHTTT` | 17 | thêm |
| `asSIUpdDMHTTT` | 17 | sửa |
| `asSIDelDMHTTT` | 4 (`pRet`) | xoá |

Khoá phức hợp **`(ma_cty, ma_httt, moduleid)`** — SP nhận `pModuleid` để tách
SO/PO/IN.

## Dữ liệu thật (cty 001)

| module | Số dòng |
|---|---:|
| SO (06.90.05) | **7** — 111, 112, 11212, 11213, 131, 331, 334 |
| PO (10.90.02) | **6** |
| IN (14.90.32, menu active=0) | 18 |

## Đã làm

1. `So\Dict\Sodmhttt` — thêm `openCreate/openEdit/save/confirmDelete/deleteItem`
   + 15 cột ảnh; `protected string $moduleId` giữ nguyên cho `Po\Dict\Podmhttt`
2. View `so/dict/sodmhttt.blade.php` — 16 cột + Mới/Sửa/Xoá + modal + xác nhận Xoá
3. Task doc 554 mới

## Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/so/dict/sodmhttt → 200
  headers: # | Mã HTTT | Tên HTTT | TK | TK thuế GTGT bán | TK thuế GTGT mua |
           TK thuế XK | TK thuế GTGT XK | TK thuế TTĐB | TK chiết khấu | KSD |
           Người tạo | Ngày tạo | Người sửa | Ngày sửa | (Thao tác)
  rows: 7, btns: ["Mới","Sửa","Xoá"]
  bấm "Mới" → heading "Hình thức thanh toán [Mới]", labels 13 field
/simba/po/dict/podmhttt → 200, rows 6 (same headers, modal "Hình thức thanh toán [Mới]")
```

## Ghi chú

- Chỉ verify **mở modal** — không ghi thật DB production.
- Ảnh khớp dữ liệu thật 100% (7 dòng SO, same thứ tự 111/112/11212/11213/131/331/334).
- Menu IN `14.90.32` (active=0) dùng chung DLL — chờ Sếp bật.
