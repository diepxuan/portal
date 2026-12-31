**API docs:** [api/106.md](../api/106.md) — CRUD IN DmLo (asINIns/Upd/DelDMLO) (2026-12-28)

# Task 580: INDMLO — Bổ sung CRUD + Đổi mã + 10 cột theo ảnh SimbaERP

## Nhóm: IN — danh mục lô hàng (menu 14.90.20)

## Mục tiêu
Task 106 ghi DONE nhưng component `In\Dict\Indmlo` chỉ **read-only** 5 cột.
Ảnh SimbaERP `indmlo-danh-muc-lo.webp` cho thấy **Mới · Sửa · Xoá · Đổi mã · In**
+ 9 cột.

## Trạng thái

- **Status:** DONE (2026-12-28) — `In\Dict\Indmlo` CRUD + Đổi mã + 10 cột;
  verify browser thật (200, **4 dòng thật**, modal `Lô hàng [Mới]` 5 field +
  modal `Đổi mã lô hàng`)

## 🔑 Ảnh SimbaERP (`indmlo-danh-muc-lo.webp`, menu IN 14.90.20)

Cột: Mã lô, Tên lô, **Hạn dùng**, **Trạng thái**, **KSD**, **Ngày tạo**,
**Người tạo**, **Ngày sửa cuối**, **Người sửa cuối**.
Nút: **Mới · Sửa · Xoá · Đổi mã · In**.
Dữ liệu ảnh: 4 dòng `CCAY / chiếu cây`, `CDHCS / chiếu diều hòa`,
`CDHT / chiếu diều hòa`, `CHAT / chiếu hạt`; cột Ngày tạo 02/07/2022 DUCTN;
cột Hạn dùng hiển thị `/ /` (rỗng).

## 🔑 Bằng chứng DLL

`INDMLO.dll/AsiaErp.UserInterface/frmINDMLO.cs`:
`public class frmINDMLO : frmDMView` — **KHÔNG có `.Visible = false` nào** →
Mới/Sửa/Xoá/Đổi mã/In.
`frmINDMLOEdit` bind `Ma_Lo, Ten_Lo, Ksd` (Checked), `han_dung` (Value),
`trang_thai`. `DisableFields()` khoá `Ma_Lo` khi Sửa.

## 🔑 SP (`sysDAOInfo` table `INDMLO`)

| SP | Param | Vai trò |
|---|---:|---|
| `asINGetDMLO` | 3 (`@pMa_cty, @pMa_lo, @pStruct`) | đọc → **cty 001 = 4 dòng** |
| `asINInsDMLO` | 8 (`pMa_cty, pMa_lo, pTen_lo, pHan_dung, pTrang_thai, pKsd, pLUser, pRet`) | thêm |
| `asINUpdDMLO` | 8 | sửa |
| `asINDelDMLO` | 3 (`pMa_cty, pMa_lo, pRet`) | xoá |
| `asDoiMa` | 5 (`MA_LO` / `INDMLO`) | **đổi mã** — `sidmma` MA_LO có `ApCt1.ma_lo`, `ApCt3.ma_lo`, `ApCt4.ma_lo` |

Bảng `INDMLO` 10 cột: `ma_cty, ma_lo, ten_lo, han_dung, trang_thai, ksd, cdate,
cuser, ldate, luser`.

## Dữ liệu thật (cty 001) — **4 dòng**

`CCAY / chiếu cây`, `CDHCS / chiếu diều hòa`, `CDHT / chiếu diều hòa`,
`CHAT / chiếu hạt` — `han_dung = 1900-01-01` (rỗng trên UI), `trang_thai = ''`,
`ksd = 0`.

## 🐛 3 wrapper bug đã fix (laravel-simba)

| Wrapper | Bug | Fix |
|---|---|---|
| `AsINInsDMLO` | `call()` truyền thẳng `$params` **không có `pRet` output** | chèn `$params['pRet'] = ['type'=>'INT','output'=>true]` |
| `AsINUpdDMLO` | `pRet` truyền dạng input (`?? null`) | đổi thành output |
| `AsINDelDMLO` | `pRet` truyền dạng input | đổi thành output |

## Đã làm

1. `In\Dict\Indmlo` — thêm `openCreate/openEdit/save/confirmDelete/deleteItem/openRename/renameItem`
   + 4 cột `cdate/cuser/ldate/luser`
2. View `in/dict/indmlo.blade.php` — **10 cột** + Mới/In + Sửa/Xoá/Đổi mã +
   3 khối modal; `han_dung` `1900-01-01` hiển thị trống (như ảnh `/ /`)
3. Fix 3 wrapper `AsIN*DMLO`
4. Cập nhật task doc 106 + task doc 580 mới

## Bằng chứng verify browser thật (2026-12-28, cty 001)

```
/simba/in/dict/indmlo → 200
  headers: # | Mã lô | Tên lô | Hạn dùng | Trạng thái | KSD | Ngày tạo |
           Người tạo | Ngày sửa cuối | Người sửa cuối   (10 cột)
  rows: 4 (firstRow: 1 | CCAY | chiếu cây | | | )
  btns: ["Mới","In","Sửa","Xoá"]
  bấm "Mới" → heading "Lô hàng [Mới]", labels: Mã lô, Tên lô, Hạn dùng,
    Trạng thái, Không sử dụng
  bấm "Đổi mã" → heading "Đổi mã lô hàng"
```

## Ghi chú

- Chỉ verify **mở form/modal** — không ghi thật DB production.
- `indmlo-doi-ma.webp` + `indmlo-lo-hang-moi.webp` xác nhận có Đổi mã + form Mới.
