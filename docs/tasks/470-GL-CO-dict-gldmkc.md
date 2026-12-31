# Task 470: GLDMKC — Danh mục bút toán kết chuyển tự động (2 menu)

## Nhóm: GL / CO

## Mục tiêu
Port màn hình **Bút toán kết chuyển tự động** (DLL `GLDMKC`, bảng `GLDMKC`)
từ SimbaERP .NET sang Portal — 2 menu dùng chung:

- menu `02.90.05` → route `gl.dict.gldmkc`
- menu `18.90.17` → route `co.dict.gldmkc`

## Trạng thái

- **Status:** DONE (2026-12-21) — component `Gl\Dict\Gldmkc` + alias `Co\Dict\Gldmkc`
- **API docs:** [api/470.md](../api/470.md) — READ-ONLY 4 endpoint (2026-12-12)
- **Nguồn phát hiện:** rà `sysMenu` active=1 có route metadata nhưng chưa có component
- **DLL:** `GLDMKC.dll`
- **SP:** `asGLGetDMKC` (pMa_cty, pModuleid, pStruct)

## Menu (2 menu active)

| Menu | Route | Tên |
|---|---|---|
| `02.90.05` | `gl.dict.gldmkc` | Bút toán kết chuyển tự động |
| `18.90.17` | `co.dict.gldmkc` | Bút toán kết chuyển tự động |

## Việc đã làm

1. `Gl\Dict\Gldmkc` — component gốc (đọc `asGLGetDMKC`)
2. `Co\Dict\Gldmkc` — alias `extends Gl\Dict\Gldmkc`
3. View `gl/dict/gldmkc.blade.php` — bảng 8 cột (dùng chung)
4. Filter `pModuleid` (mặc định `GL`)

## 🔑 Phát hiện: `pModuleid` quyết định dữ liệu

SP `asGLGetDMKC` **có tham số `pModuleid`** (không phải `pMa_kc`):

| pModuleid | cty 001 | cty 002 |
|---|---:|---:|
| `GL` (mặc định) | **13** | 15 |
| `CO` | 0 | 1 |
| khác | 0 | 0 |

→ Màn hình mặc định `pModuleid='GL'` → **13 dòng** (cty 001).

## Bằng chứng verify browser thật (2026-12-21, cty 001)

| Route | component | kết quả | dòng đầu |
|---|---|---:|---|
| `/simba/gl/dict/gldmkc` | `catalog::gl.dict.gldmkc` | **13** | `GL \| Kết chuyển giảm trừ doanh thu \| 521 \| 5111 \| 2` |
| `/simba/co/dict/gldmkc` | `catalog::co.dict.gldmkc` | **13** | (giống) |

Header: "Bút toán kết chuyển tự động"

### SP

`asGLGetDMKC` (pMa_cty, pModuleid, pStruct) → 13 dòng / 24 cột (module GL)

Cột: ma_cty, moduleid, tk, tk_du, id, stt, tag, ten_bt, kc_bp, kc_hd,
kc_spct, kc_phi, kc_lo, loai_kc, ten_loai, kc_dt_ps, so_ct, stt_seq,
ksd, cdate, ldate, cuser, luser, SttMax

### Bảng dữ liệu

`GlDmKc`: cty 001 = **13**, cty 002 = **16**

### Khác với task 258

Task 258 (`gl-danh-muc-ket-chuyen-tu-dong`) dùng bảng `GLDMKC` cùng tên — task
470 là bản port đã verify browser thật. Task doc 258 vẫn SHELL_ONLY (cũ).

## Ghi chú

- Cột `loai_kc` kiểu số (vd `2`), `ten_loai` có thể rỗng.
- Filter module mặc định `GL`; xem thêm module CO (cty 002 = 1 dòng).


---

## Cập nhật (2026-12-27 — task 551): bổ sung CRUD + 11 cột theo ảnh SimbaERP

Đối chiếu ảnh `gldmkc-khai-bao-but-toan-ket-chuyen.webp` +
`gldmkc-khai-bao-but-toan-ket-chuyen-moi.webp`:
- Lưới **11 cột** (STT, Tên bút toán, Loại KC, Tài khoản, TK đ/ư, KC bộ, KC hợp,
  KC, KC phí, KSD, Số CT) + **Mới/Sửa/Xoá/In**
- **KHÔNG có Đổi mã** — `frmGLDMKC` ẩn `cmdChgCode`
- Portal trước (task 470): read-only 8 cột, `GldmkcQuery` ghi chú "chỉ đọc"

SP: `asGLGetDMKC`(3) → **13 dòng cty 001 (module GL) / 0 (module CO)**;
`asGLInsDMKC`(18), `asGLUpdDMKC`(20, wrapper key `pso_ct`/`pkSd`),
`asGLDelDMKC`(7, **pMa_ct='GL3'** — `afChkExistsCodeDMKC` kiểm `glct`).
Bảng khoá chính **6 cột** (`ma_cty, moduleid, tk, tk_du, id, stt`).
`Co\Dict\Gldmkc` đặt `pModuleid='CO'` (menu 18.90.17).

Verify browser: `/simba/gl/dict/gldmkc` → 200, 11 cột, **13 dòng**,
modal `Bút toán kết chuyển [Sửa]` 10 label; `co/dict/gldmkc` → 200, 0 dòng.
