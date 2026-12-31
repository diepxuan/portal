# Task 539: SIDMNGH — Bổ sung CRUD (Mới/Sửa/Xoá/Đổi mã) + 7 cột theo ảnh SimbaERP

- **API docs:** [api/479.md](../api/479.md) — CRUD SIDMNGH ngân hàng (asSIIns/Upd/DelDMNGH) (2026-12-28)

## Nhóm: SI/CA — danh mục ngân hàng (menu 04.90.08)

## Mục tiêu
Đối chiếu **ảnh SimbaERP** với UI Portal (task 479 chỉ read-only 5 cột) → port
đầy đủ CRUD + cột ngày/người tạo/sửa.

## Trạng thái

- **Status:** DONE (2026-12-27) — `Ca\Dict\Sidmngh` CRUD đầy đủ, verify browser
  thật (200, 8 cột, **47 dòng**, modal Mới)
- **Ảnh đối chiếu:** `sidmngh-danh-muc-ngan-hang.webp`
- **Trước (task 479):** 5 cột read-only (`ma_ngh, ten_ngh, ghi_chu, ksd` + #)

## 🔑 Ảnh SimbaERP vs Portal UI

| | SimbaERP (ảnh) | Portal cũ | Portal mới |
|---|---|---|---|
| Cột lưới | **7 cột**: Mã NH, Tên NH, Ghi chú, Ngày tạo, Người tạo, Ngày sửa cuối, Người sửa cuối | 5 cột | **8 cột** (+ #) |
| Nút | **Mới · Sửa · Xoá · Thoát** | — | **Mới · Sửa · Xoá · Đổi mã · In** |
| Lọc | "Tên chứa" | Mã/tên | Mã/tên |
| Modal | Mã NH + Tên NH + Ghi chú + KSD | — | đúng 4 control |

## 🔑 SP (từ `sysDAOInfo` table `SIDMNGH`)

| SP | Param | Vai trò |
|---|---:|---|
| `asSIGetDMNGH` | 3 (`@pMa_cty, @pMa_ngh, @pStruct`) | đọc — `where a.Ma_cty like ... and a.Ma_ngh like ... and @pStruct='0'` → **47 dòng cty 001** |
| `asSIInsdmngh` | 7 (`pMa_cty, pMa_ngh, pTen_ngh, pGhi_chu, pKsd, pLUser, pRet`) | thêm |
| `asSIUpddmngh` | 7 — ⚠️ wrapper dùng key **`pkSd`** (không phải `pKsd`) | sửa |
| `assiDeldmngh` | 3 (`pMa_cty, pMa_ngh, pRet`) | xoá |
| `asDoiMa` | 5 (`code_name='MA_NGH'`, `table_name='SIDMNGH'`) | đổi mã — `sidmma` có `ArDmKh`, `ardmkhngh`, `gldmtk`, `sidmngh`... |

⚠️ **Wrapper `AsSIInsdmngh::call($params)`** — nhận raw array `$params`, khác hẳn
các wrapper khác (dùng `ParamHelper`). Key phải là `pMa_cty, pMa_ngh, pTen_ngh,
pGhi_chu, pKsd, pLUser`.
⚠️ **`AsSIUpddmngh` dùng key `pkSd`** (chữ d thường) — tôi đã truyền đúng key này.

## Dữ liệu thật (cty 001)

47 dòng: ABB (Ngân hàng TMCP An Bình), ACB (Á Châu), AGRIBANK, BAOVIETBANK, BIDV,
DAIABANK, DONGABANK, EXIMBANK, FCB, GPBANK, GIADINHBANK, HBB, HDBANK,
INDOVINABANK, KIENLONGBANK, LIENVIETPOST, MARITIMEBANK, MB, MDBANK, MHB, ...

## Đã làm

1. `Ca\Dict\Sidmngh` — `openCreate/openEdit/save/confirmDelete/deleteItem/openRename/renameItem`
2. View `ca/dict/sidmngh.blade.php` — 8 cột + nút + 3 khối modal (Mới/Sửa, Đổi mã, xác nhận Xoá)
3. Task doc 539 mới

## Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/ca/dict/sidmngh → 200
headers: # | Mã ngân hàng | Tên ngân hàng | Ghi chú | Ngày tạo | Người tạo |
         Ngày sửa cuối | Người sửa cuối
rows: 47
bấm "Mới" → heading "Ngân hàng [Mới]",
  labels: Mã ngân hàng, Tên ngân hàng, Ghi chú, Không sử dụng
```

## Ghi chú

- Lỗi 500 lần đầu do **Vite manifest not found** (do `php artisan optimize:clear`) —
  retry → 200. Không phải lỗi component.
- Chỉ verify **mở form** — không ghi thật vào DB production.
