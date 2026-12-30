**API docs:** [api/100.md](../api/100.md) — CRUD IN DmKho (asINIns/Upd/DelDMKHO) (2026-12-28)

# Task 579: INDMKHO — Bổ sung CRUD + Đổi mã + 16 cột theo ảnh SimbaERP

## Nhóm: IN — danh mục kho hàng (menu 14.90.14)

## Mục tiêu
Task 100 ghi DONE nhưng component `In\Dict\Indmkho` chỉ **read-only** (đọc qua
`mount()` + `IndmkhoQuery`). Ảnh SimbaERP `indmkho-danh-muc-kho.webp` cho thấy
**Mới · Sửa · Xoá · Đổi mã · In** + 14 cột.

## Trạng thái

- **Status:** DONE (2026-12-28) — `In\Dict\Indmkho` CRUD + Đổi mã + 16 cột;
  verify browser thật (200, **19 dòng thật**, modal `Kho hàng [Mới]` 11 field)

## 🔑 Ảnh SimbaERP (`indmkho-danh-muc-kho.webp`, menu IN 14.90.14)

Cột: Mã kho, Tên kho, **Kho đại lý** (checkbox), **TK đại lý**, Địa chỉ, Người
liên hệ, **ĐT**, Fax, Email, **STT NTXT**, KSD, Ngày tạo, Người tạo, Ngày sửa
cuối, Người sửa cuối.
Nút: **Mới · Sửa · Xoá · Đổi mã · In**. Dữ liệu ảnh: 19 dòng (CH01593, CH03166,
CH05605, CH12827, K1, K2, K3, KCC, KCT1, KCHO, KKCN, KKH, KLTK, KSX, KVN,
KXE01593, KXE03166, KXE05605, KXE12827).

## 🔑 Bằng chứng DLL

`INDMKHO.dll/AsiaErp.UserInterface/frmINDMKHO.cs`:
`public class frmINDMKHO : frmDMView` — **KHÔNG có `.Visible = false` nào** →
Mới/Sửa/Xoá/Đổi mã/In.
`frmINDMKHOEdit.DisableFields()`: `txtMa_Kho.Enabled = false` khi Sửa.
DataBinding: `Ma_Kho, Ten_Kho, Kho_dl` (Checked), `Tk_Dl, Stt_Ntxt` (Value),
`Dia_Chi, Nguoi_Lh, Tel, Fax, Email, Ksd`.

## 🔑 SP (`sysDAOInfo` table `INDMKHO`)

| SP | Param | Vai trò |
|---|---:|---|
| `asINGetDMKHO` | 3 (`@pMa_cty, @pMa_kho, @pStruct`) | đọc → **cty 001 = 19 dòng** |
| `asINInsDMKHO` | 14 (`pMa_cty, pMa_kho, pTen_kho, pKho_dl, pTk_dl, pStt_ntxt, pDia_chi, pNguoi_lh, pTel, pFax, pEmail, pKsd, pLUser, pRet`) | thêm |
| `asINUpdDMKHO` | 14 | sửa |
| `asINDelDMKHO` | 3 (`pMa_cty, pMa_kho, pRet`) | xoá |
| `asDoiMa` | 5 (`MA_KHO` / `INDMKHO`) | **đổi mã** — `sidmma` MA_KHO có `incdfifo/incdvt/InCdVt13/inct/indmkho.ma_kho` |

Bảng `INDMKHO` 16 cột: `ma_cty, ma_kho, ten_kho, kho_dl, tk_dl, stt_ntxt,
dia_chi, nguoi_lh, tel, fax, email, ksd, cdate, cuser, ldate, luser`.

## Dữ liệu thật (cty 001) — **19 dòng**

`CH01593 / Cân hang 01593`, `CH03166 / Cân hàng 03166`, `CH05605 / Cân hàng 05605`,
`K1 / Kho 1`, `K2 / Kho của hàng`, … (ksd 0; `K2`/`KCHO`/`KKCN`/`KLK` có KSD).

## 🐛 3 wrapper bug đã fix (laravel-simba)

| Wrapper | Bug | Fix |
|---|---|---|
| `AsINInsDMKHO` | truyền **`pRet` dạng input** (`?? null`) | đổi thành `['type'=>'INT','output'=>true]` |
| `AsINUpdDMKHO` | truyền `pRet` dạng input | đổi thành output |
| `AsINDelDMKHO` | truyền `pRet` dạng input | đổi thành output |

## Đã làm

1. `In\Dict\Indmkho` — chuyển `mount()` read-only → `render()` + CRUD đầy đủ + Đổi mã;
   đọc danh sách qua **`IndmkhoQuery`** (dùng chung tầng API)
2. View `in/dict/indmkho.blade.php` — **16 cột** + Mới/In + Sửa/Xoá/Đổi mã +
   3 khối modal (form 11 field / đổi mã / xác nhận xoá)
3. Fix 3 wrapper `AsIN*DMKHO`
4. Cập nhật task doc 100 + task doc 579 mới

## Bằng chứng verify browser thật (2026-12-28, cty 001)

```
/simba/in/dict/indmkho → 200
  headers: # | Mã kho | Tên kho | Kho đại lý | TK đại lý | Địa chỉ | Người liên hệ |
           ĐT | Fax | Email | STT NTXT | KSD | Ngày tạo | Người tạo | Ngày sửa cuối |
           Người sửa cuối   (16 cột)
  rows: 19 (firstRow: 1 | CH01593 | Cân hang 01593 | | | )
  btns: ["Mới","In","Sửa","Xoá"]
  bấm "Mới" → heading "Kho hàng [Mới]",
    labels: Mã kho, Tên kho, TK đại lý, STT NTXT, Địa chỉ, Người liên hệ, ĐT,
    Fax, Email, Kho đại lý, Không sử dụng
```

## Ghi chú

- Chỉ verify **mở form** — không ghi thật DB production.
- `indmkho-doi-ma.webp` + `indmkho-kho-hang-moi.webp` xác nhận có Đổi mã + form Mới.
- Danh sách vẫn dùng `IndmkhoQuery` (tầng dùng chung web + API).
