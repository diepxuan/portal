# Task 574: PODMGIAMUA — Bổ sung CRUD (Mới/Sửa/Xoá) cho danh mục giá mua

- **API docs:** [api/431.md](../api/431.md) — CRUD P O DmGiaMua (asPOIns/Upd/DelDMGIA) (2026-12-28)

## Nhóm: PO — giá mua (menu 10.90.12)

## Mục tiêu
Task 431 đã DONE nhưng component **read-only** (7 cột + phân trang 50/trang).
`PodmgiamuaQuery` (tầng API) đã có `create/update/delete` qua SP gốc → UI chưa
dùng. Nay port CRUD.

## Trạng thái

- **Status:** DONE (2026-12-28) — `Po\Dict\Podmgiamua` CRUD (dùng `PodmgiamuaQuery`);
  verify browser thật (200, 7 cột, **13.881 kết quả**, modal `Giá mua [Sửa]` 4 label)

## 🔑 SP (`sysDAOInfo` table `PODMGIAMUA`; wrapper `PodmgiamuaQuery` gọi)

| SP | Param | Vai trò |
|---|---:|---|
| `asPOGetDmGiaMua` | 1 (`@pMa_cty`) | đọc — trả TOÀN BỘ → **13.881 dòng cty 001** / 12 cty 002 → lọc client + phân trang |
| `asPOInsDmGiaMua` | 7 (`pMa_cty, pMa_vt, pNgay_ad, pMa_nt, pGia_nt0, pLUser, pRet`) | thêm |
| `asPOUpdDmGiaMua` | 7 | sửa |
| `asPODelDmGiaMua` | 5 (`pMa_cty, pMa_vt, pNgay_ad, pMa_nt, pRet`) | xoá |

DB còn bộ tên `asPOGetDMGIAMUA / asPOInsDMGIAMUA / asPOUpdDMGIAMUA /
asPODelDMGIAMUA` cùng chữ ký (sysDAOInfo trỏ về bộ này) — wrapper Portal dùng bộ
`...DmGiaMua`.

**PK phức hợp 4 cột** `(ma_cty, ma_vt, ngay_ad, ma_nt)` → sửa/xoá cần đủ 3 thành
phần `ma_vt`, `ngay_ad`, `ma_nt`.

## ⚠️ Bằng chứng DLL

`PODMGIAMUA.dll` **KHÔNG có decompiled** (không nằm trong `simba-docs/decompiled/`) →
không có bằng chứng nút nào ẩn/hiện → port **Mới · Sửa · Xoá** (không Đổi mã,
không In), ghi rõ trong task doc + PR.

## Dữ liệu thật (cty 001)

**13.881 dòng** (đo lại 2026-12-28; task 431 ghi 13.858/13.849 — dữ liệu tăng).
Dòng đầu: `ANHDD14 / 2026-12-22 / VND / 49000.0000`.

## Đã làm

1. `Po\Dict\Podmgiamua` — thêm `openCreate/openEdit/save/confirmDelete/deleteItem`
   gọi **`PodmgiamuaQuery`** (không tự viết payload), giữ phân trang 50/trang
   + filter `search`/`maNt`
2. View `po/dict/podmgiamua.blade.php` — 7 cột + Mới + modal 4 field + xác nhận Xoá
3. Cập nhật task doc 431 + task doc 574 mới

## Bằng chứng verify browser thật (2026-12-28, cty 001)

```
/simba/po/dict/podmgiamua → 200
  headers: # | Mã VT | Tên vật tư | ĐVT | Ngày áp dụng | Ngoại tệ | Giá ngoại tệ
  rows: 50 (trang 1), tổng **13881 kết quả**
  btns: ["Mới","Sửa","Xoá",...]
  bấm "Sửa" (chờ ~6s vì list 13.881 dòng) → heading "Giá mua [Sửa]",
    labels: Mã vật tư, Ngày áp dụng, Ngoại tệ, Giá ngoại tệ
```

## 🐛 Lưu ý khi verify
- Livewire mất ~6s để mở modal do component chứa list 13.881 dòng đã lọc — chờ
  đủ thời gian mới thấy modal (lần chờ 3s đầu tưởng không mở).
- Lần đầu HTTP 500 do **Vite manifest** — retry → 200.

## Ghi chú

- Không ghi thật DB production.
- Filter `search`/`maNt` giữ nguyên như task 431 (client-side trên collection).
