# Task 578: INDMNHVT — Bổ sung CRUD + Đổi mã + 13 cột theo ảnh SimbaERP

- **API docs:** [api/225.md](../api/225.md) — CRUD InDmNhomVT (asINIns/Upd/DelDMNHVT), đã có từ PR #560 (2026-12-28)

## Nhóm: IN — nhóm hàng hóa, vật tư (menu 14.90.05)

## Mục tiêu
Task 225 ghi DONE nhưng component `In\Dict\Indmnhvt` chỉ **read-only** (đọc qua
`mount()`), không có Mới/Sửa/Xoá/Đổi mã. Ảnh SimbaERP `indmnhvt-nhom-vat-tu.webp`
+ `...-moi.webp` cho thấy **Mới · Sửa · Xoá · Đổi mã · In** + popup 12 field.

## Trạng thái

- **Status:** DONE (2026-12-28) — `In\Dict\Indmnhvt` CRUD + Đổi mã + 17 cột;
  verify browser thật (200, **106 dòng thật**, modal `Nhóm hàng hóa, vật tư [Mới]`
  12 field)

## 🔑 Ảnh SimbaERP (`indmnhvt-nhom-vat-tu.webp`, menu IN 14.90.05)

Cột (13 + 4 audit): Mã nhóm VT, Tên nhóm VT, **Cấp**, **Nhóm mẹ**, **Cộng SL**,
TK VT, TK DT, **TK DTNB**, TK GV, TK HBLTL, TK CK, KSD, Ngày tạo, Người tạo,
Ngày sửa cuối, Người sửa cuối.

Nút: **Mới · Sửa · Xoá · Đổi mã · In**.
Popup Mới (`indmnhvt-nhom-vat-tu-moi.webp`): Mã nhóm, Tên nhóm, Nhóm mẹ, TK vật tư,
TK doanh thu, TK DT nội bộ, TK giá vốn, TK trả lại, TK chiết khấu, checkbox
**Cộng số lượng** + **Cấp** (number), checkbox **Không sử dụng**; nút **Nhận /
Huỷ bỏ**.

## 🔑 Bằng chứng DLL

`INDMNHVT.dll/AsiaErp.UserInterface/frmINDMNHVT.cs`:
`public class frmINDMNHVT : frmDMView` — **KHÔNG ẩn nút nào** (không có
`.Visible = false` nào trong file) → Mới/Sửa/Xoá/Đổi mã/In.
`frmINDMNHVTEdit.DisableFields()`: `txtMa_NhVt.Enabled = false` khi Sửa.
DataBinding: `Ma_NhVt`, `Ten_NhVt`, `Nhom_Me`, `Tk_Ck`, `Tk_Dt`, `Tk_DtNb`,
`Tk_Gv`, `Tk_Tl`, `Tk_Vt`, `Cong_Sl` (Checked), `cap`, `Ksd` (Checked).

## 🔑 SP (`sysDAOInfo` table `inDMNHVT`)

| SP | Param | Vai trò |
|---|---:|---|
| `asINGetDMNHVT` | 3 (`@pMa_cty, @pMa_nhvt, @pStruct`) | đọc → **cty 001 = 106 dòng** |
| `asINInsDMNHVT` | **16** (`pMa_cty, pMa_nhvt, pTen_nhvt, pCap, pStt_nhom, pNhom_me, pCong_sl, pTk_vt, pTk_dt, pTk_dtnb, pTk_gv, pTk_tl, pTk_ck, pKsd, pLUser, pRet`) | thêm |
| `asINUpdDMNHVT` | 16 | sửa |
| `asINDelDMNHVT` | 3 (`pMa_cty, pMa_nhvt, pRet`) | xoá |
| `asDoiMa` | 5 (`MA_NHVT` / `INDMNHVT`) | **đổi mã** — `sidmma` MA_NHVT có `indmnhvt.ma_nhvt`, `indmnhvt.nhom_me`, `indmvt.ma_nhvt` |

Bảng `inDMNHVT` — 18 cột: `ma_cty, ma_nhvt, ten_nhvt, cap, stt_nhom, nhom_me,
cong_sl, tk_vt, tk_dt, tk_dtnb, tk_gv, tk_tl, tk_ck, ksd, cdate, cuser, ldate,
luser`.

## Dữ liệu thật (cty 001) — **106 dòng**

| ma_nhvt | ten_nhvt | cap | nhom_me | cong_sl | tk_vt | tk_dt | tk_gv | tk_tl | tk_ck |
|---|---|---:|---|---:|---|---|---|---|---|
| PRODUCT | Hang Hoa | 1 | | 1 | 1561 | 5111 | 632 | 5213 | 5211 |
| ABC | ABC | 2 | PRODUCT | 1 | 1561 | 5111 | 632 | 5213 | 5211 |
| AONEM | Áo nệm | 4 | NBE | 1 | 1561 | 5111 | 632 | 5213 | 5211 |

## 🐛 3 wrapper bug đã fix (laravel-simba)

| Wrapper | Bug | Fix |
|---|---|---|
| `AsINInsDMNHVT` | truyền **`pRet` dạng input** (`?? null`) | đổi thành `['type'=>'INT','output'=>true]` |
| `AsINUpdDMNHVT` | truyền `pRet` dạng input | đổi thành output |
| `AsINDelDMNHVT` | truyền `pRet` dạng input | đổi thành output |

## Đã làm

1. `In\Dict\Indmnhvt` — chuyển `mount()` read-only → `render()` + CRUD đầy đủ
   (`openCreate/openEdit/save/confirmDelete/deleteItem/openRename/renameItem`),
   `pStt_nhom` gửi `''` (SP gốc tự sinh), form 12 field
2. View `in/dict/indmnhvt.blade.php` — **17 cột** + Mới/In + Sửa/Xoá/Đổi mã mỗi
   dòng + 3 khối modal
3. Fix 3 wrapper `AsIN*DMNHVT`
4. Cập nhật task doc 225 + task doc 578 mới

## Bằng chứng verify browser thật (2026-12-28, cty 001)

```
/simba/in/dict/indmnhvt → 200
  headers: # | Mã nhóm VT | Tên nhóm VT | Cấp | Nhóm mẹ | Cộng SL | TK VT |
           TK DT | TK DTNB | TK GV | TK TL | TK CK | KSD | Ngày tạo |
           Người tạo | Ngày sửa cuối | Người sửa cuối   (17 cột)
  rows: 106
  firstRow: 1 | PRODUCT | Hang Hoa | 1 | | x | 1561 | 5111 | ...
  btns: ["Mới","In","Sửa","Xoá",...]
  bấm "Mới" → heading "Nhóm hàng hóa, vật tư [Mới]",
    labels: Mã nhóm, Tên nhóm, Nhóm mẹ, TK vật tư, TK doanh thu,
    TK doanh thu nội bộ, TK giá vốn, TK trả lại, TK chiết khấu, Cấp,
    Cộng số lượng, Không sử dụng
```

## Ghi chú

- Chỉ verify **mở form** — không ghi thật DB production.
- `pStt_nhom` (mã thứ tự nhóm phân cấp, vd `001001`) do SP gốc sinh; Portal gửi
  `''` — nếu Sếp muốn nhập tay thì mở field.
- Ảnh còn có cột `TK HBLTL` — DB không có field tương ứng (chỉ `tk_tl` = TK trả
  lại) → giữ tên "TK TL".
