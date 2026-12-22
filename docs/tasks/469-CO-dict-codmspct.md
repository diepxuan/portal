# Task 469: CO — Danh mục sản phẩm / công trình (CODMSPCT)

## Nhóm: CO

## Mục tiêu
Port 2 menu dùng chung bảng `CODMSPCT` (DLL `CODMSPCT.dll`) từ SimbaERP .NET
sang Portal:
- menu `18.90.02` — **Sản phẩm** (`san_pham = 1`)
- menu `18.90.05` — **Công trình** (`san_pham = 0`)

## Trạng thái

- **Status:** DONE (2026-12-21) — component `Co\Dict\Codmspct` +
- **API docs:** [api/469.md](../api/469.md) — READ-ONLY 6 endpoint (2026-12-12)
  `Co\Dict\Codmspct189002` + `Co\Dict\Codmspct189005`
- **Nguồn phát hiện:** rà `sysMenu` active=1 có route metadata nhưng chưa có component
- **DLL:** `CODMSPCT.dll`
- **SP:** `asCOGetDMSPCT` (pMa_cty, pMa_spct, pStruct, pIsSP)

## Menu (2 menu active)

| Menu | Route | Tên | Lọc |
|---|---|---|---|
| `18.90.02` | `co.dict.codmspct189002` | Sản phẩm | `san_pham = 1` |
| `18.90.05` | `co.dict.codmspct189005` | Công trình | `san_pham = 0` |

## Việc đã làm

1. `Co\Dict\Codmspct` — component gốc (thư mục `Co\Dict` **tạo mới**)
2. `Co\Dict\Codmspct189002` — alias `pIsSP = 1` (Sản phẩm)
3. `Co\Dict\Codmspct189005` — alias `pIsSP = 0` (Công trình)
4. View `co/dict/codmspct.blade.php` — bảng 7 cột
5. **FIX BUG wrapper `AsCOGetDMSPCT::call()`** — truyền `[]` rỗng (**bug thứ 6**)
   → luôn 0 dòng. Đã map 4 tham số.

## 🐛 Bug wrapper thứ 6

`AsCOGetDMSPCT::call()` truyền `[]` rỗng → luôn 0 dòng.
Danh sách bug loại này: `AsCOGetDMSPCT` (167), `AsARRptBCCN03` (453),
`AsSORptLaiLoHopDong` (459), `AsCOGetDMPB` (462), `AsCOGetDMPB12` (468),
`AsCOGetDMSPCT` (469).

## 🔑 Phát hiện tham số `pIsSP`

SP `asCOGetDMSPCT` lọc `a.san_pham = @pIsSP` (dấu **`=`**, KHÔNG phải LIKE)
và `@pStruct = '0'` (nếu khác '0' → WHERE sai, 0 dòng).

| pIsSP | Ý nghĩa | cty 001 | cty 002 |
|---|---|---:|---:|
| `'1'` | Sản phẩm | **19** | 5 |
| `'0'` | Công trình | **0** | 0 |
| `''` | (rỗng) | 0 | 0 |

Bảng `CoDmSpct`: tất cả 19 dòng cty 001 (và 5 dòng cty 002) đều `san_pham='1'`
→ menu 18.90.05 (Công trình) hiển thị đúng trạng thái rỗng.

## Bằng chứng verify browser thật (2026-12-21)

| Route | kết quả | dòng đầu |
|---|---:|---|
| `/simba/co/dict/codmspct189002` | **19** | `EBBM1820EST24035 \| Bộ chăn bốn mùa EST24035 180x200 \| Bộ` |
| `/simba/co/dict/codmspct189005` | **0** | "Không tìm thấy sản phẩm / công trình nào." |

Component: `catalog::co.dict.codmspct189002` / `catalog::co.dict.codmspct189005`
Header: "Danh mục sản phẩm / công trình"

### SP

`asCOGetDMSPCT` (pMa_cty, pMa_spct, pStruct, pIsSP) → 19 dòng / 18 cột

Cột: ma_cty, ma_spct, ten_spct, dvt, ma_nhspct, ten_nhspct, san_pham, ksd,
cdate, cuser, ldate, luser, ngay_kc, ngay_kt, du_toan, du_toan_nt, dv_tc, ghi_chu

### Metadata

`18.90.02 → co.dict.codmspct189002` (title "Sản phẩm", table CODMSPCT)
`18.90.05 → co.dict.codmspct189005` (title "Công trình", table CODMSPCT)

## Ghi chú

- `CODMSPCT.ma_nhspct` LEFT JOIN `codmnhspct` — bảng `codmnhspct` rỗng nên
  `ten_nhspct` = NULL (task 091 vẫn BLOCKED vì lý do này).
- Task doc cũ 167 (`co-dmspct-danh-muc-san-pham-cong-trinh`) — SHELL_ONLY;
  task 469 là bản port thực tế.
