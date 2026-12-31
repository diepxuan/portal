# Task 552: GLDMTK — Bổ sung CRUD (Mới/Sửa/Xoá/Đổi mã) + 15 cột theo ảnh SimbaERP

- **API docs:** [api/146.md](../api/146.md) — CRUD GLDMTK (Mới/Sửa/Xoá + 15 cột, task 552) (2026-12-28)

## Nhóm: GL — danh mục tài khoản kế toán (menu 02.90.02)

## Mục tiêu
Đối chiếu **ảnh SimbaERP** (`gldmtk-danh-muc-tai-khoan.webp`, `...-tai-khoan-moi.webp`)
với UI Portal (task 146 chỉ đọc bằng Eloquent model) → chuyển sang **dùng SP**
(`GldmtkQuery`) + port CRUD + Đổi mã.

## Trạng thái

- **Status:** DONE (2026-12-27) — `Gl\Dict\Gldmtk` dùng `GldmtkQuery` (SP); verify
  browser thật (200, 17 cột, **154 dòng**, modal Mới 14 label)
- **Ảnh đối chiếu:** `gldmtk-danh-muc-tai-khoan.webp`, `gldmtk-tai-khoan-moi.webp`
- **Trước (task 146):** đọc `GlDmTkModel` (Eloquent), 15 cột, **không CRUD**,
  không Đổi mã, không dùng SP

## 🔑 Ảnh SimbaERP vs Portal UI

| | SimbaERP (ảnh) | Portal cũ | Portal mới |
|---|---|---|---|
| Cột lưới | **15 cột**: TK, Tên tài khoản, Mã ntệ, TK mẹ, TK công nợ, Kiểu SD, TK chi tiết, TK sổ cái, PP tính TGGS nợ, PP tính TGGS có, KSD, Ngày tạo, Người tạo, Ngày sửa cuối, Người sửa cuối (+ Bậc TK) | 15 cột | **17 cột** (+ #, Thao tác, Bậc TK) |
| Nút | **Mới · Sửa · Xoá · Đổi mã · In · Thoát** | — | **Mới · Sửa · Xoá · Đổi mã · In** |
| Dữ liệu | **154 dòng** (111 Tiền mặt, 1111 Tiền Việt Nam, 1112 Ngoại tệ, 112, 11211...) | 154 dòng | 154 dòng — khớp ảnh |

## 🔑 SP (từ `sysDAOInfo` table `GLDMTK`)

| SP | Param | Vai trò |
|---|---:|---|
| `asGLGetDMTK` | 3 (`@pMa_cty, @pTk, @pStruct`) | đọc → `space((bac_tk-1)*3)+ten_tk` (thụt lề cấp) + `bold=1-chi_tiet` → **154 dòng cty 001** |
| `asGLInsDMTK` | 19 | thêm — `pMa_cty, pTk, pTen_tk, pMa_nt, pChi_tiet, pTk_me, pBac_tk, pTk_sc, pTk_cn, pPp_tinh_tggs_no, pPp_tinh_tggs_co, pKieu_sd, pKsd, pLUser, pMa_ngh, pSo_tk, pTen_ngh, pTinh_tp, pRet` |
| `asGLUpdDMTK` | 19 | sửa |
| `asGLDelDMTK` | 3 (`pRet`) | xoá |
| `asDoiMa` | 5 (`code_name='TK'`, `table_name='GLDMTK'`) | **đổi mã** — `sidmma` code_name **`TK`** có `gldmtk.tk`, `apct1.tk`, `arct1.tk`... |

## Dữ liệu thật (cty 001) — khớp ảnh 100%

**154 dòng**: 111 (Tiền mặt, cấp 1, bold), 1111 (Tiền Việt Nam), 1112 (Ngoại tệ),
1113 (Vàng, bạc...), 1114, 1115, 112, 1121, 11211 ... (154 tài khoản).

## Đã làm

1. `Gl\Dict\Gldmtk` — chuyển từ Eloquent `GlDmTkModel` sang **`GldmtkQuery`**
   (dùng chung với API `api.v1.gl.dict.gldmtk`) + thêm
   `openCreate/openEdit/save/confirmDelete/deleteItem/openRename/renameItem`
2. View `gl/dict/gldmtk.blade.php` — 17 cột + nút + 3 khối modal
3. Task doc 552 mới

## Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/gl/dict/gldmtk → 200
  headers: # | TK | Tên tài khoản | Mã ntệ | TK mẹ | TK công nợ | Kiểu SD |
           TK chi tiết | TK sổ cái | PP tính TGGS nợ | PP tính TGGS có | KSD |
           Ngày tạo | Người tạo | Ngày sửa cuối | Người sửa cuối | Bậc TK
  rows: 154, btns: ["Mới","In","Sửa","Xoá","Đổi mã"]
  bấm "Mới" → heading "Tài khoản [Mới]",
    labels: Số tài khoản, Tên tài khoản, Mã ngoại tệ, TK mẹ, Bậc TK, Kiểu SD,
            PP tính TGGS nợ, PP tính TGGS có, Số tài khoản NH, Mã ngân hàng,
            TK chi tiết, TK sổ cái, TK công nợ, Không sử dụng
```

## Ghi chú

- Chỉ verify **mở modal** — không ghi thật DB production.
- `GldmtkQuery` đã hỗ trợ `create/update/delete` kèm validate đủ 16 cột NOT NULL —
  UI dùng lại nguyên vẹn (không tự viết lai payload).
