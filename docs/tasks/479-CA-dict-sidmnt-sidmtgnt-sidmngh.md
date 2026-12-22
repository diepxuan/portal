# Task 479: CA — Danh mục ngoại tệ / tỷ giá / ngân hàng (3 menu)

## Nhóm: CA

## Mục tiêu
Port 3 danh mục CA từ SimbaERP .NET sang Portal:

| Menu | DLL | Bảng | Route |
|---|---|---|---|
| `04.90.08` | SIDMNGH | SiDmNgh | `ca.dict.sidmngh` |
| `90.10.26` | SIDMNT | SiDmNt | `ca.dict.sidmnt` |
| `90.10.29` | SIDMTGNT | SiDmTgNt | `ca.dict.sidmtgnt` |

## Trạng thái

- **Status:** DONE (2026-12-21) — 3 component `Ca\Dict\Sidmngh`, `Ca\Dict\Sidmnt`, `Ca\Dict\Sidmtgnt`
- **API docs:** [api/479.md](../api/479.md) — READ-ONLY 6 endpoint (2026-12-12)
- **Nguồn phát hiện:** rà `sysMenu` active=1 có route metadata nhưng chưa có component

## Việc đã làm

1. `Ca\Dict\Sidmnt` + view `ca/dict/sidmnt.blade.php` (4 cột)
2. `Ca\Dict\Sidmtgnt` + view `ca/dict/sidmtgnt.blade.php` (4 cột)
3. `Ca\Dict\Sidmngh` + view `ca/dict/sidmngh.blade.php` (5 cột)

## Bằng chứng verify browser thật (2026-12-21, cty 001)

| Route | component | kết quả | dòng đầu |
|---|---|---:|---|
| `/simba/ca/dict/sidmnt` | `catalog::ca.dict.sidmnt` | **7** | `CAD \| Dollar Canada` |
| `/simba/ca/dict/sidmtgnt` | `catalog::ca.dict.sidmtgnt` | **29** | `CNY \| 2018-10-24 \| 3,350.00` |
| `/simba/ca/dict/sidmngh` | `catalog::ca.dict.sidmngh` | **47** | `ABB \| Ngân hàng TMCP An Bình` |

Header: "Ngoại tệ" / "Tỷ giá ngoại tệ" / "Ngân hàng"

### SP + Bảng

| SP | Params | cty 001 | cty 002 |
|---|---|---:|---:|
| `asSIGetDMNT` | pMa_cty, pMa_nt, pStruct | **7** | 5 |
| `asSIGetDMTGNT` | pMa_cty | **29** | 0 |
| `asSIGetDMNGH` | pMa_cty, pMa_ngh, pStruct | **47** | 47 |

Cột:
- SiDmNt: ma_cty, ma_nt, ten_nt, ksd, cdate, cuser, ldate, luser
- SiDmTgNt: ma_cty, ma_nt, ngay_tg, ty_gia, cdate, cuser, ldate, luser
- SiDmNgh: ma_cty, ma_ngh, ten_ngh, ghi_chu, ksd, ldate, cdate, luser, cuser

## Ghi chú

- Thư mục `Ca/Dict` đã có (Ardmkh, Cadmku, Sidmngh từ trước); task 479 thêm 3 file mới.
- 3 menu này trước đây chưa có task doc nào.
- `SiDmTgNt` không có dữ liệu cty 002.
