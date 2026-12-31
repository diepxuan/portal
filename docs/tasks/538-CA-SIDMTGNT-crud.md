# Task 538: SIDMTGNT — Bổ sung CRUD (Mới/Sửa/Xoá) + 8 cột theo ảnh SimbaERP

- **API docs:** [api/479.md](../api/479.md) — CRUD SIDMTGNT tỷ giá (asSIIns/Upd/DelDMTGNT), khoá :: (2026-12-28)

## Nhóm: SI/CA — tỷ giá ngoại tệ (menu 90.10.29)

## Mục tiêu
Đối chiếu **ảnh SimbaERP** với UI Portal (task 479 chỉ read-only 3 cột) → port
đầy đủ CRUD + bổ sung cột hiển thị.

## Trạng thái

- **Status:** DONE (2026-12-27) — `Ca\Dict\Sidmtgnt` CRUD đầy đủ, verify browser
  thật (200, 8 cột, 29 dòng, modal Mới + dropdown mã NT)
- **Ảnh đối chiếu:** `sidmtgnt-ty-gia-ngoai-te.webp`,
  `sidmtgnt-ty-gia-ngoai-te-moi.webp`
- **Trước (task 479):** 3 cột (`ma_nt, ngay_tg, ty_gia` + #), không CRUD

## 🔑 Ảnh SimbaERP vs Portal UI

| | SimbaERP (ảnh) | Portal cũ | Portal mới |
|---|---|---|---|
| Cột lưới | **8 cột**: Mã ntệ, Ngày tỷ giá, Tỷ giá, Ngày tạo, Người tạo, Ngày sửa, Người sửa | 3 cột | **8 cột** (+ #) |
| Nút | **Mới · Sửa · Xoá · Thoát** | — | **Mới · Sửa · Xoá** |
| Modal Mới | **Mã NT (dropdown) + Ngày tỷ giá + Tỷ giá** | — | đúng 3 control, dropdown lấy từ `asSIGetDMNT` |

## 🔑 SP (từ `sysDAOInfo` table `SIDMTGNT`)

| SP | Param | Vai trò |
|---|---:|---|
| `asSIGetDMTGNT` | 1 (`@pMa_cty`) | đọc — `Select ... from SIDMTGNT a where a.Ma_cty = @pMa_cty` → **29 dòng cty 001** |
| `asSIInsDMTGNT` | 6 (`@pMa_cty, @pMa_nt, @pNgay_tg, @pTy_gia, @pLUser, @pRet`) | thêm |
| `asSIUpdDMTGNT` | 6 | sửa |
| `asSIDelDMTGNT` | 4 (`+ @pNgay_tg`) | xoá |

`sysDictionaryComplexInfo`: code_name **`MA_TGNT`**, table `SIDMTGNT`, menuid 90.10.29.

## Dữ liệu thật (cty 001)

29 dòng — `CNY` (nhiều ngày, tỷ giá 3.565–3.795), `KVN` (04/07/2022, 1.000).

## Đã làm

1. `Ca\Dict\Sidmtgnt` — `openCreate/openEdit/save/confirmDelete/deleteItem`,
   dropdown `maNtOptions` từ `asSIGetDMNT`
2. View `ca/dict/sidmtgnt.blade.php` — 8 cột + nút + modal Mới/Sửa + xác nhận Xoá
3. Task doc 538 mới

## Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/ca/dict/sidmtgnt → 200
headers: # | Mã ntệ | Ngày tỷ giá | Tỷ giá | Ngày tạo | Người tạo | Ngày sửa | Người sửa
rows: 29
bấm "Mới" → heading "Tỷ giá ngoại tệ [Mới]",
  dropdown: "— Chọn ngoại tệ —", "CAD — Dollar Canada", "CNY — Nhân dân tệ", ...
```

## Ghi chú

- Chỉ verify **mở form** — không ghi thật vào DB production.
- Khoá của bảng là `(ma_cty, ma_nt, ngay_tg)` — sửa/xoá cần cả `ma_nt` +
  `ngay_tg` (khớp tham số `asSIDelDMTGNT`).
