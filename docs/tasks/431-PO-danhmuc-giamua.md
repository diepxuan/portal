# Task 431: PODMGIAMUA — Danh mục giá mua

## Nhóm: PO (Purchase Order)

## Trạng thái

- **Status:** DONE (2026-12-21) — component `Po\Dict\Podmgiamua` (route `po.dict.podmgiamua`)
- **API docs:** [api/431.md](../api/431.md) — CRUD 5 endpoint (2026-12-11)
- **DLL:** `PODMGIAMUA.dll` (không có decompiled — suy từ bảng + SP)
- **Bảng:** `PODmGiaMua`
- **Route:** `po.dict.podmgiamua` → menu `10.90.12`
- **Component dự kiến:** `Po\Dict\Podmgiamua`
- **View:** `po/dict/podmgiamua.blade.php`

---

## Checklist DONE (9 mục — PROJECT_CONVENTIONS §2.7)

| # | Mục | Kết quả |
|---|---|---|
| 1 | Component render thật | ⬜ |
| 2 | Route 200 | ⬜ |
| 3 | Hiển thị đúng **13.849** dòng | ⬜ |
| 4 | Không `errorMessage` | ⬜ |
| 5 | Bộ chọn kỳ | — **nhưng nên có filter ngày áp dụng** (`ngay_ad`) |
| 6 | Label tiếng Việt | ⬜ |
| 7 | Dropdown Mã VT | ⬜ → `input-indmvt` |
| 8 | Dropdown Mã NT | ⬜ → `input-ngoaite` |
| 9 | Tham số rỗng = `''` | ⬜ (kiểm theo bảng) |

---

## Cấu trúc bảng `PODmGiaMua` (9 cột)

Nguồn: `simba-docs/tables/PODmGiaMua.md`

| # | Cột | Kiểu | Nullable | Default | Ý nghĩa |
|---|---|---|---|---|---|
| 1 | `ma_cty` **PK** | NVARCHAR(3) | NO | `''` | Mã công ty |
| 2 | `ma_vt` **PK** | NVARCHAR(20) | NO | `''` | Mã vật tư |
| 3 | `ngay_ad` **PK** | SMALLDATETIME | NO | `''` | Ngày áp dụng |
| 4 | `ma_nt` **PK** | NVARCHAR(3) | NO | `''` | Mã ngoại tệ |
| 5 | `gia_nt0` | DECIMAL(19,4) | NO | `0` | Giá ngoại tệ 0 |

**Khoá chính phức hợp 4 cột:** `(ma_cty, ma_vt, ngay_ad, ma_nt)`

> ⚠️ Bảng này **13.849 dòng** — bắt buộc phân trang + filter. Không load hết 1 lần.

---

## Stored Procedures — `INFORMATION_SCHEMA.PARAMETERS`

| SP | Tham số | Ghi chú |
|---|---|---|
| `asPOGetDmGiaMua` | `pMa_cty` (1) | trả **toàn bộ** — cần filter client-side hoặc phân trang |
| `asPOInsDmGiaMua` | `pMa_cty, pMa_vt, pNgay_ad, pMa_nt, pGia_nt0, pLUser, pRet` (7) | `pRet` OUTPUT |
| `asPOUpdDmGiaMua` | `pMa_cty, pMa_vt, pNgay_ad, pMa_nt, pGia_nt0, pLUser, pRet` (7) | `pRet` OUTPUT |
| `asPODelDmGiaMua` | `pMa_cty, pMa_vt, pNgay_ad, pMa_nt, pRet` (5) | `pRet` OUTPUT |

> ⚠️ **SP Get không có tham số filter** (chỉ `pMa_cty`). Với 13.849 dòng phải:
> - Phân trang server-side bằng `LengthAwarePaginator` trên collection (như `Podmcp`)
> - Hoặc filter client-side sau khi load
>
> Đo thời gian load thực tế — nếu > 2s cần cache hoặc task riêng tối ưu SP.

### Kiểm tra NULL vs `''`

Chưa test. Phải chạy cho từng tham số trước khi implement.

---

## Dữ liệu thật (cty 001 — 13.849 dòng)

| ma_vt | ngay_ad | ma_nt | gia_nt0 |
|---|---|---|---|
| CUNHN12 | 2026-11-24 | VND | 49000.0000 |
| CUNHN14 | 2026-11-24 | VND | 51000.0000 |
| CUNHN15 | 2026-11-24 | VND | 53000.0000 |
| CUNHN16 | 2026-11-24 | VND | 54000.0000 |

---

## Label tiếng Việt

Không có decompiled. Lấy từ bảng + `sysMenu.bar`.

| Cột | Label | Nguồn |
|---|---|---|
| `ma_vt` | Mã vật tư | `PODmGiaMua.md` |
| `ten_vt` | Tên vật tư | join `InDmVt` |
| `ngay_ad` | Ngày áp dụng | `PODmGiaMua.md` |
| `ma_nt` | Mã ngoại tệ | `PODmGiaMua.md` |
| `gia_nt0` | Giá ngoại tệ | `PODmGiaMua.md` |

Format số: `gia_nt0` dùng `FA`/`OP` (xem §2.9.10) — **`### ### ### ##0.#0`**.

---

## Verify browser (khi implement)

| Kiểm chứng | Cách |
|---|---|
| Route | 200 |
| Component | `catalog::po.dict.podmgiamua` |
| Số dòng | **13.849** (kiểm qua `total()`) |
| Thời gian load | ghi lại số ms |
| Phân trang | chuyển trang 2, 3 hoạt động |
| Filter | lọc theo mã VT, ngày, ngoại tệ |


---

## Hoàn thiện 2026-12-21 — DONE

- **Component:** `Po\Dict\Podmgiamua`, route `po.dict.podmgiamua`, menu `10.90.12`
- **SP:** `asPOGetDmGiaMua` (chỉ 1 tham số `pMa_cty`) → **13.858 dòng (cty 001)**,
  12 dòng (cty 002), ~0,2s
- **View:** `po/dict/podmgiamua.blade.php` — bảng 7 cột + phân trang 50/trang

### Bằng chứng verify browser thật (2026-12-21)

```
/simba/po/dict/podmgiamua → HTTP 200
component catalog::po.dict.podmgiamua
header "Danh mục giá mua" | 13.858 kết quả
trang 1: 51 dòng (50 dữ liệu + 1) | dòng đầu: BO CNHEEVERON | 2018-01-19 | VND
trang 2 (setPage(2)): dòng 51: ANHDD14 | Áo Handada 140x190x09 | Cái | 2019-03-26 | VND
phân trang: 12 link, page=2 hoạt động
```

### ⚠️ Số dòng khác doc

Doc cũ ghi **13.849 dòng**; **thực tế 13.858 dòng** (cty 001).

### SP

`asPOGetDmGiaMua` (pMa_cty) → 13.858 dòng / 11 cột
`ma_cty, ma_vt, ten_vt, dvt, ngay_ad, ma_nt, gia_nt0, cdate, cuser, ldate, luser`

- SP **không có tham số lọc** → lọc client-side theo `ma_vt`/`ten_vt` + `ma_nt`.
- Phân trang server-side bằng `LengthAwarePaginator` (50 dòng/trang).
- PK phức hợp `(ma_cty, ma_vt, ngay_ad, ma_nt)`.

### Ghi chú

- `ten_vt`/`dvt` có giá trị NULL với dữ liệu cũ (2018) — do LEFT JOIN `InDmVt`,
  hiển thị rỗng là đúng.
- Component có `WithPagination` + `resetPage()` khi đổi filter.


---

## Cập nhật (2026-12-28 — task 574): bổ sung CRUD (Mới/Sửa/Xoá)

Task 431 trước đã DONE nhưng component **read-only** (7 cột + phân trang 50/trang).
`PodmgiamuaQuery` (tầng API) đã có `create/update/delete` qua SP gốc → UI chưa dùng.

🔑 SP (`sysDAOInfo` table `PODMGIAMUA`):
- `asPOGetDmGiaMua` (1) → **13.881 dòng cty 001** (đo lại 2026-12-28) / 12 dòng cty 002
- `asPOInsDmGiaMua` (7), `asPOUpdDmGiaMua` (7), `asPODelDmGiaMua` (5) — wrapper
  `PodmgiamuaQuery` gọi bộ này; DB còn bộ tên `asPO*DMGIAMUA` cùng chữ ký
- **PK phức hợp 4 cột**: `(ma_cty, ma_vt, ngay_ad, ma_nt)` → sửa/xoá cần đủ
  3 thành phần `ma_vt`, `ngay_ad`, `ma_nt` (route/URL kiểu `{ma_vt}::{ngay}::{ma_nt}`)
- ⚠️ `PODMGIAMUA.dll` **KHÔNG có decompiled** → không có bằng chứng nút ẩn/hiện
  → port **Mới · Sửa · Xoá** (không Đổi mã, không In) — ghi rõ.

Nay `Po\Dict\Podmgiamua` CRUD (dùng `PodmgiamuaQuery`) + view modal.
Verify `/simba/po/dict/podmgiamua` → 200, 7 cột, **13.881 kết quả** (50 dòng/trang),
nút Mới/Sửa/Xoá, modal `Giá mua [Sửa]` 4 label.
