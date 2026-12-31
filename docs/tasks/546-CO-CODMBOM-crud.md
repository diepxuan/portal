# Task 546: CODMBOM — Bổ sung CRUD master-detail (Mới/Sửa/Xoá) theo ảnh SimbaERP

- **API docs:** [api/166.md](../api/166.md) — CRUD CO DmBOM (task 546) (2026-12-28)

## Nhóm: CO — định mức sản phẩm (BOM), menu 18.90.11

## Mục tiêu
Đối chiếu **ảnh SimbaERP** (`codmbom-dinh-muc-san-pham.webp`) với UI Portal
(task 039 chỉ đọc) → port CRUD master-detail.

## Trạng thái

- **Status:** DONE (2026-12-27) — `Co\Dict\Codmbom` CRUD master-detail, verify
  browser thật (200, 7 master rows, detail 2 rows, modal Sửa)
- **Ảnh đối chiếu:** `codmbom-dinh-muc-san-pham.webp` (+ `...-moi.webp`)
- **Trước (task 039):** read-only (master 3 cột + detail 4 cột), **không CRUD**,
  không "Thông tin chung"

## 🔑 Ảnh SimbaERP vs Portal UI

| | SimbaERP (ảnh) | Portal cũ | Portal mới |
|---|---|---|---|
| Trái | "Danh mục sản phẩm": Mã SP, Tên SP | Mã SPCT, Tên, ĐG lương | **Mã SP, Tên sản phẩm** |
| Phải | "Thông tin chung": Mã SP, Tên SP, Ngày bắt đầu, Ngày kết thúc, Đơn giá lương, Ghi chú | — | **đủ 6 field** |
| Chi tiết | Mã VT, Tên VT, Số lượng, **VT chính** + Thêm/Xóa + lưới | lưới 4 cột | **lưới + Thêm/Xóa** |
| Nút | **Mới · Sửa · Xoá · Thoát** | — | **Mới · Sửa · Xoá** |

## 🔑 SP (từ `sysDAOInfo` `CoDmBomPh` / `CoDmBomCt`)

| SP | Param | Vai trò |
|---|---:|---|
| `asCOGetDMCoBomPH` | 2 (`pMa_cty, pma_spct`) | đọc master → **8 dòng cty 001** (1 dòng cty 002) |
| `asCOGetDMCoBomCT` | 3 (`+ pMa_vt`) | đọc detail → **22 dòng cty 001** (3 cty 002) |
| `asCOInsDMCoBomPH` | 8 | thêm master |
| `asCOUpdDMCoBomPH` | 8 | sửa master |
| `asCODelDMCoBomPH` | 3 (`pRet`) | xoá master |
| `asCOInsDMCoBomCT` | 7 (`+ pvt_chinh, pSo_luong, pUser, pRet`) | thêm detail |
| `asCODelDMCoBomCT` | 4 | xoá detail |

## Dữ liệu thật (cty 001)

- `CoDmBomPh` **8 dòng** (cty 002: 1) — EBBM1820EST24035 (Bộ chăn bốn mùa
  EST24035 180x200, ngày 01/01/2015 → 31/12/2050, đơn giá lương 10.000),
  APIBOM01 (2026, 5.000), NHDD142009, WDM3101909, WDM3121909, WDM3141909,
  WDM3151909, WDM3162009
- `CoDmBomCt` **22 dòng** (cty 002: 3) — vd EBBM1820EST24035 → EBGP1820EST24035
  (Bộ ga phủ EST24035 180x200, sl 1, vt_chinh=1), ECBM2022EST24035
  (Chăn bốn mùa EST24035 200x220, sl 1, vt_chinh=1)

## Đã làm

1. `Co\Dict\Codmbom` — thêm `openCreate/openEdit/save/addDetailRow/removeDetailRow/confirmDelete/deleteItem`
   + "Thông tin chung" (6 field) + detail Thêm/Xóa
2. View `co/dict/codmbom.blade.php` — master 2 cột + "Thông tin chung" 6 field
   + chi tiết có Thêm/Xóa + modal Mới/Sửa 2 section + xác nhận Xoá
3. Task doc 546 mới

## 🐛 Bug đã fix trong lúc verify

`getDetails()` trả **array** nhưng view đọc `$row->ma_vt` → detail hiện `0,00` và
trống tên. Fix: map array → object. Verify lại: detail hiển thị đúng
`EBGP1820EST24035 / Bộ ga phủ EST24035 180x200`.

## Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/co/dict/codmbom → 200
  master rows: 7 (trang 1/2), btns: ["Mới"]
  click dòng đầu (EBBM1820EST24035):
    detail rows: 2 — EBGP1820EST24035 "Bộ ga phủ EST24035 180x200"
    btns: ["Mới","Sửa","Xoá"]
  bấm "Sửa" → modal "Định mức sản phẩm [Sửa]",
    labels: Mã sản phẩm, Tên sản phẩm, Ngày bắt đầu, Ngày kết thúc,
            Đơn giá lương, Ghi chú, Mã vật tư, Số lượng
```

## Ghi chú

- Chỉ verify **mở modal** — không ghi thật DB production.
- Ảnh khớp dữ liệu thật (EBBM1820EST24035, EBGP1820EST24035, ECBM2022EST24035).
