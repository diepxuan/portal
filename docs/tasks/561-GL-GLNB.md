# Task 561: GLNB — Port mới Chứng từ ngoại bảng (voucher NB1) + CRUD (hết BLOCKED)

- **API docs:** [api/561.md](../api/561.md) — CRUD GlNb chứng từ ngoại bảng NB1 (asGLIns/Upd/DelNB) (2026-12-28)

## Nhóm: GL — chứng từ ngoại bảng (menu 02.10.17)

## Mục tiêu
Task 284 để **BLOCKED** vì bảng `GlNb` 0 dòng. Nhưng metadata menu `02.10.17` đã
có route `gl.vch.glnb` mà **chưa có component** → thiếu code. Đối chiếu ảnh
SimbaERP → port UI + CRUD.

## Trạng thái

- **Status:** DONE (2026-12-28) — `Gl\Vch\Glnb` mới + view; verify browser thật
  (200, 14 cột, 0 dòng, modal Mới 10 label)
- **Kết thúc BLOCKED** của task 284
- **Ảnh đối chiếu:** `glnb-chung-tu-ngoai-bang.webp` + `...-moi.webp`

## 🔑 Ảnh SimbaERP vs Portal

| | SimbaERP (ảnh) | Portal cũ | Portal mới |
|---|---|---|---|
| Cột | **14 cột**: Số CT, Ngày CT, Tài khoản, Tỷ giá, Mã ntệ, PS nợ NT, PS có NT, PS nợ, PS có, Diễn giải, cdate, cuser, ldate, luser | không có component | **14 cột đúng ảnh** (+ Thao tác) |
| Nút | **Mới · Sửa · Xoá · In** (**KHÔNG Đổi mã** — DLL ẩn `cmdChgCode`) | — | **Mới · In** (+ Sửa/Xoá mỗi dòng) |
| Dữ liệu | 0 dòng | — | 0 dòng + thông báo rõ |
| Modal Mới | Số chứng từ, Ngày chứng từ, Tài khoản, Ngoại tệ, Phát sinh nợ NT, Phát sinh nợ, Phát sinh có NT, Phát sinh có, Diễn giải | — | **10 field khớp ảnh** |

## 🔑 Bằng chứng DLL

`GLNB.dll/.../frmGLNB.cs`: `public class frmGLNB : frmDMView`,
`cmdChgCode.Visible = false` → **KHÔNG Đổi mã**.

## 🔑 SP (`sysDAOInfo` table `GLNB`)

| SP | Param | Vai trò |
|---|---:|---|
| `asGLGetNB` | 3 (`@pMa_cty, @pStt_rec, @pStruct`) | đọc → **cty 001 = 0 dòng** |
| `asGLInsNB` | 15 (`pMa_cty, pMa_ct, pStt_rec, pSo_ct, pNgay_ct, pMa_nt, pTy_gia, pTk, pDien_giai, pPs_co, pPs_co_nt, pPs_no, pPs_no_nt, pLUser, pRet`) | thêm |
| `asGLUpdNB` | 15 | sửa |
| `asGLDelNB` | 3 (`pMa_cty, pStt_rec, pRet`) | xoá |

`sysVoucherInfo`: voucher_code **NB1**, `ph_table_name=GLNB`, `ct_table_name=GLNB`,
`menuid=02.10.17`. `SiDmCt.ma_ct=NB1` (ph/ct trống).

## Đã làm

1. `Gl\Vch\Glnb` mới — `openCreate/openEdit/save/confirmDelete/deleteItem`
2. View `gl/vch/glnb.blade.php` — 14 cột + Mới/In + modal 10 field + xác nhận Xoá
3. Cập nhật task doc 284 (hết BLOCKED) + task doc 561 mới

## Bằng chứng verify browser thật (2026-12-28, cty 001)

```
/simba/gl/vch/glnb → 200
  headers: Số CT | Ngày CT | Tài khoản | Tỷ giá | Mã ntệ | PS nợ NT | PS có NT |
           PS nợ | PS có | Diễn giải | cdate | cuser | ldate | luser  (14 cột)
  rows: 0 (empty: "Không có chứng từ ngoại bảng nào (GLNB cty 001 = 0 dòng).")
  btns: ["Mới","In"]
  bấm "Mới" → heading "Chứng từ ngoại bảng [Mới]",
    labels: Số chứng từ, Ngày chứng từ, Tài khoản, Ngoại tệ, Tỷ giá,
            Phát sinh nợ NT, Phát sinh nợ, Phát sinh có NT, Phát sinh có, Diễn giải
```

## Ghi chú

- Chỉ verify **mở modal** — không ghi thật DB production.
- Modal Mới **khớp ảnh 100%** (9 field ảnh + Tỷ giá).
