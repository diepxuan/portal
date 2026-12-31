# Task 551: GLDMKC — Bổ sung CRUD (Mới/Sửa/Xoá) + 11 cột theo ảnh SimbaERP

- **API docs:** [api/470.md](../api/470.md) — CRUD GLDMKC bút toán kết chuyển (asGLIns/Upd/DelDMKC) (2026-12-28)

## Nhóm: GL/CO — bút toán kết chuyển tự động (2 menu: 02.90.05 GL / 18.90.17 CO)

## Mục tiêu
Đối chiếu **ảnh SimbaERP** (`gldmkc-khai-bao-but-toan-ket-chuyen.webp`,
`...-moi.webp`) với UI Portal (task 470 read-only 8 cột) → port CRUD.

## Trạng thái

- **Status:** DONE (2026-12-27) — `Gl\Dict\Gldmkc` CRUD đầy đủ (alias
  `Co\Dict\Gldmkc` module **CO**); verify browser thật 2 route 200
- **Ảnh đối chiếu:** `gldmkc-khai-bao-but-toan-ket-chuyen.webp` + `...-moi.webp`
- **Trước (task 470):** read-only 8 cột; `GldmkcQuery` ghi chú "chỉ đọc"

## 🔑 Ảnh SimbaERP vs Portal UI

| | SimbaERP (ảnh) | Portal cũ | Portal mới |
|---|---|---|---|
| Cột lưới | **11 cột**: STT, Tên bút toán, Loại KC, Tài khoản, TK đ/ư, KC bộ, KC hợp, KC, KC phí, KSD, Số CT | 8 cột | **11 cột + Thao tác** |
| Nút | **Mới · Sửa · Xoá · In · Thoát** — **KHÔNG Đổi mã** (`frmGLDMKC` ẩn `cmdChgCode`) | — | **Mới · Sửa · Xoá · In** |
| Dữ liệu | 13 dòng (STT 1..14, Kết chuyển giảm trừ doanh thu 521/5111 ... kết chuyển chi phí 611/911) | 13 dòng | 13 dòng — khớp ảnh |

## 🔑 SP (từ `sysDAOInfo` table `GLDMKC`)

| SP | Param | Vai trò |
|---|---:|---|
| `asGLGetDMKC` | 3 (`@pMa_cty, @pModuleid, @pStruct`) | đọc → module GL **13 dòng cty 001 / 15 cty 002**; module CO 0 / 1 |
| `asGLInsDMKC` | 18 | thêm |
| `asGLUpdDMKC` | 20 (`+ pOld_Tk, pOld_Tk_du`; key `pso_ct`, `pkSd`) | sửa |
| `asGLDelDMKC` | 7 (`pMa_cty, pModuleID, pTk, pTk_du, pMa_ct, pSTT, pRet`) | xoá — **`pMa_ct='GL3'`** (`afChkExistsCodeDMKC` kiểm `glct`; SP `asGLCrtKC` header ví dụ 'GL3', `glct` cty 001 có 282 dòng GL3) |

Bảng khoá chính **6 cột** (`ma_cty, moduleid, tk, tk_du, id, stt`) → sửa/xoá
phải truyền đủ `tk`, `tk_du`, `stt`.

## Dữ liệu thật (cty 001, module GL)

**13 dòng** — STT 1 Kết chuyển giảm trừ doanh thu (loai_kc 2, 521/5111),
STT 3 Kết chuyển doanh thu (511/911), STT 4 Kết chuyển doanh thu tài chính
(515/911), STT 5 Kết chuyển giá vốn hàng bán (632/911), STT 6 Kết chuyển chi
phí tài chính (635/911), STT 7 Kết chuyển chi phí bán hàng (6421/911), STT 8
Kết chuyển chi phí quản lý doanh nghiệp (6422/911), STT 9 Kết chuyển thu nhập
khác (711/911), STT 10 Kết chuyển chi phí khác (811/911), STT 11 kết chuyển lãi
lỗ (911/4212), STT 12 Kết chuyển lương (334/911), STT 13 Kết chuyển chi phí
bán hàng (911/911, so_ct KC), STT 14 Kết chuyển chi phí (611/911).

## Đã làm

1. `Gl\Dict\Gldmkc` — thêm `openCreate/openEdit/save/confirmDelete/deleteItem`
   + map 11 cột ảnh; `Co\Dict\Gldmkc` đặt **`pModuleid='CO'`** (đúng `sysMenu.par1`
   menu 18.90.17)
2. View `gl/dict/gldmkc.blade.php` — 11 cột + Mới/Sửa/Xoá/In + modal + xác nhận Xoá
   (**không** có Đổi mã — đúng ảnh)
3. Cập nhật task doc 470 + task doc 551 mới

## Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/gl/dict/gldmkc → 200
  headers: STT | Tên bút toán | Loại KC | Tài khoản | TK đ/ư | KC bộ | KC hợp |
           KC | KC phí | KSD | Số CT
  rows: 13, btns: ["Mới","In","Sửa","Xoá"]
  bấm "Sửa" → heading "Bút toán kết chuyển [Sửa]",
    labels: STT, Loại KC, Tên bút toán, Tài khoản, TK đối ứng, Số CT,
            KC theo bộ phận, KC theo hợp đồng, KC theo SPCT, KC theo phí
/simba/co/dict/gldmkc → 200, rows 1 (dòng trống — module CO cty 001 = 0 dòng)
```

## Ghi chú

- Chỉ verify **mở modal** — không ghi thật DB production.
- **KHÔNG Đổi mã** vì `frmGLDMKC` ẩn `cmdChgCode` (khác các dict khác).
- Lần đầu HTTP 500 do **Vite manifest** — retry → 200.
