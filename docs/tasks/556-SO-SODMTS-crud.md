# Task 556: SODMTS — Bổ sung CRUD (Mới/Sửa/Xoá) + 10 cột theo ảnh SimbaERP

- **API docs:** [api/211.md](../api/211.md) — CRUD SoDmTs thuế suất (asSOIns/Upd/DelDMTS) (2026-12-28)

## Nhóm: SO — thuế suất (menu 06.90.50)

## Mục tiêu
Đối chiếu **ảnh SimbaERP** (`sodmts-thue-suat.webp` + `...-moi.webp`) với UI
Portal (task 211 read-only 6 cột) → port CRUD.

## Trạng thái

- **Status:** DONE (2026-12-27) — `So\Dict\Sodmts` CRUD đầy đủ; verify browser
  thật (200, 11 cột, **5 dòng**, modal Sửa)
- **Ảnh đối chiếu:** `sodmts-thue-suat.webp` + `sodmts-thue-suat-moi.webp`
- **Trước (task 211):** read-only 6 cột, không CRUD

## 🔑 Ảnh SimbaERP vs Portal UI

| | SimbaERP (ảnh) | Portal cũ | Portal mới |
|---|---|---|---|
| Cột lưới | **10 cột**: Mã, Diễn giải, Thuế suất, Thuế suất GTGT, KCT, ksd, cdate, cuser, ldate, luser | 6 cột | **11 cột** (+ #, Thao tác) |
| Nút | **Mới · Sửa · Xoá · In** (KHÔNG Đổi mã) | — | **Mới · Sửa · Xoá · In** |
| Dữ liệu | **5 dòng** (00 Thuế GTGT đầu ra 0%, 05 5%, 10 10%, KT Không chịu thuế, xx) | 5 dòng | 5 dòng — khớp ảnh |

## 🔑 SP (từ `sysDAOInfo` table `SODMTS`)

| SP | Param | Vai trò |
|---|---:|---|
| `asSOGetDMTS` | 3 (`@pMa_cty, @pMa_thue, @pStruct`) | đọc → **5 dòng cty 001 & 002** |
| `asSOInsDMTS` | 9 (`pKct, pTs_gtgt, pTk_thue_co, pKsd, pLUser, pRet`) | thêm |
| `asSOUpdDMTS` | 9 | sửa |
| `asSODelDMTS` | 3 (`pRet`) | xoá |

`sidmma` code_name **`MA_THUE`** có `indmvt.ma_thue`, `poct5.ma_thue`,
`soct1/2/3.ma_thue` (không có nút Đổi mã trong ảnh → không port).

## Dữ liệu thật (cty 001) — khớp ảnh 100%

**5 dòng**: `00` (Thuế GTGT đầu ra 0%, tk_thue_co 33311), `05` (Thuế GTGT đầu ra
5%), `10` (Thuế GTGT đầu ra 10%), `KT` (Không chịu thuế, kct=1), `xx` (Thuế GTGT
đầu ...).

## Đã làm

1. `So\Dict\Sodmts` — thêm `openCreate/openEdit/save/confirmDelete/deleteItem`
   + `cdate/cuser/ldate/luser`
2. View `so/dict/sodmts.blade.php` — 11 cột + nút + 2 khối modal (Mới/Sửa, xác nhận Xoá)
3. Task doc 556 mới

## Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/so/dict/sodmts → 200
  headers: # | Mã | Diễn giải | Thuế suất | Thuế suất GTGT | KCT | ksd |
           cdate | cuser | ldate | luser
  rows: 5, btns: ["Mới","In","Sửa","Xoá"]
  bấm "Sửa" → heading "Thuế suất [Sửa]",
    labels: Mã thuế, Thuế suất, Diễn giải, TK thuế có, Không chịu thuế,
            Không sử dụng
```

## Ghi chú

- Chỉ verify **mở form** — không ghi thật DB production.
- Ảnh xác nhận **KHÔNG có Đổi mã** → không port Đổi mã.
