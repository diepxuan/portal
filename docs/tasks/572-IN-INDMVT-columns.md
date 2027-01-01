# Task 572: INDMVT — Bổ sung 4 cột theo ảnh SimbaERP (TK DTNB, TK TL, TK CK, Tên loại)

- **API docs:** [api/355.md](../api/355.md) — CRUD IN DmVT (asINIns/Upd/DelDMVT), đã có trên main (2026-12-28)

## Nhóm: IN — danh mục vật tư (menu 14.90.02)

## Mục tiêu
Đối chiếu **ảnh SimbaERP** `indmvt-danh-muc-vat-tu.webp` với UI Portal
(`In\Dict\Indmvt` — đã có CRUD qua bộ 3 component `indmvt-list` / `indmvt-form` /
`indmvt-rename`, task trước) → bổ sung các cột còn thiếu.

## Trạng thái

- **Status:** DONE (2026-12-28) — bổ sung 4 cột vào `indmvt-list.blade.php`;
  verify browser thật (200, **3663 dòng**, headers 19 cột)
- **Ảnh đối chiếu:** `indmvt-danh-muc-vat-tu.webp`

## 🔑 Ảnh SimbaERP vs Portal

Ảnh (menu IN 14.90.02, "Hàng hóa, vật tư", F3-Sửa/F4-Mới):
`Mã vật tư | Tên vật tư | ĐVT | Mã nhóm | Mã kho | Mã vị trí | TK VT | TK DT |
TK DTNB | TK GV | TK TL | TK CK | Tính tồn kho | Loại | Tên loại`

| Cột ảnh | Portal trước | Portal sau |
|---|---|---|
| TK DTNB | ❌ thiếu | ✅ `tk_dtnb` |
| TK TL | ❌ thiếu | ✅ `tk_tl` |
| TK CK | ❌ thiếu | ✅ `tk_ck` |
| Tên loại | ❌ thiếu | ✅ `ten_loai` |
| Tính tồn kho | ✅ (cột "Tồn" = `ton_kho`) | giữ nguyên |

## 🔑 Dữ liệu thật (cty 001, `asINGetDMVT`)

**3663 dòng** — cột mới có dữ liệu thật:
- `tk_dtnb` (TK DTNB) — rỗng ở nhiều dòng
- `tk_tl` = **5213** (dòng ANHDD081905)
- `tk_ck` = **5211**
- `ten_loai` = **Hàng hoá**

SP `asINGetDMVT` (4 param: `@pMa_cty, @pMa_vt, @pStruct, @pLanguage`) đã trả sẵn
4 field trên (SELECT `a.tk_dtnb ... a.tk_tl ... a.tk_ck ... isnull(loaivt.mo_ta,'')
AS ten_loai`) — chỉ view chưa render.

## Đã làm

1. `indmvt-list.blade.php` — thêm **4 cột** header + cell (`tk_dtnb` sau `tk_dt`;
   `tk_tl`, `tk_ck` sau `tk_gv`; `ten_loai` sau `loai`), cập nhật `colspan` 15→19
2. Bổ sung 4 field vào Alpine `detail` mapping + bảng nhãn cột
3. Task doc 572 mới

## Bằng chứng verify browser thật (2026-12-28, cty 001)

```
/simba/in/dict/indmvt → 200
  headers: # | Mã VT | Tên vật tư | ĐVT | Nhóm | Kho | Vị trí | TK VT | TK DT |
           TK DTNB | TK GV | TK TL | TK CK | Tồn | Loại | Tên loại | Giá tồn |
           KSD | Thao tác
  rows: 3663
  firstRow: 1 | ANHDD081905 | Áo handada 80x190x05 | Cái | AONEM | | | 1561 |
            5111 | | 632 | 5213 | 5211 | Có | 1 | Hàng hoá | 1 | | Sửa/Đổi mã/Xóa
```

## Ghi chú

- Chỉ verify **danh sách** — không ghi thật DB production.
- `Tính tồn kho` trong ảnh = field `ton_kho` (DLL bind `ton_kho`, "Checked") → cột
  "Tồn" đã có sẵn từ trước.
- Lần đầu HTTP 500 do **Vite manifest** (sau `artisan view:clear`) — retry → 200.
