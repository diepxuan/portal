# Task 453: ARRptBCCN03 — Tổng hợp số dư công nợ một tài khoản

## Nhóm: AR / SO / PO (Công nợ)

## Mục tiêu
Port báo cáo **Tổng hợp số dư công nợ một tài khoản** (DLL `ARRptBCCN03.dll`)
từ SimbaERP .NET sang Portal.

## Trạng thái

- **Status:** DONE (2026-12-21) — component `So\Rpt\Arrptbccn03` + alias theo module
- **API docs:** [api/453.md](../api/453.md) — READ-ONLY báo cáo (2026-12-12)
- **Nguồn phát hiện:** rà `sysMenu` active=1 có route metadata nhưng **chưa có component**
- **DLL:** `ARRptBCCN03.dll`
- **SP:** `asARRptBCCN03` (9 tham số)

## Menu (6 menu active, cùng 1 DLL)

| Menu | Module | Route | Tên |
|---|---|---|---|
| `06.30.23` | SO | `so.rpt.arrptbccn03063023` | Tổng hợp số dư công nợ một tài khoản |
| `06.30.44` | SO | `so.rpt.arrptbccn03063044` | ... dư đầu |
| `06.30.47` | SO | `so.rpt.arrptbccn03063047` | ... dư cuối |
| `10.30.20` | PO | `po.rpt.arrptbccn03103020` | Tổng hợp số dư công nợ một tài khoản |
| `10.30.44` | PO | `po.rpt.arrptbccn03103044` | ... dư đầu |
| `10.30.47` | PO | `po.rpt.arrptbccn03103047` | ... dư cuối |

## Việc đã làm

1. `So\Rpt\Arrptbccn03` — kế thừa `AbstractReport`, SP `asARRptBCCN03`
2. 6 alias mỏng (`Arrptbccn03063023`, `...044`, `...047`; `Po\Rpt\Arrptbccn03103020`, `...044`, `...047`)
3. View `so/rpt/arrptbccn03.blade.php` + filter `so/rpt/filters/arrptbccn03.blade.php`
4. **FIX BUG wrapper `AsARRptBCCN03::call()`** — trước đây truyền `[]` rỗng
   (giống `AsCOGetDMSPCT` task 167) → luôn 0 dòng. Đã map 9 tham số.

## Bằng chứng verify browser thật (2026-12-21)

| Route | HTTP | component | rows | cols |
|---|---|---:|---:|---:|
| `so.rpt.arrptbccn03063023` | 200 | `catalog::so.rpt.arrptbccn03063023` | **352** | 7 |
| `so.rpt.arrptbccn03063044` | 200 | `catalog::so.rpt.arrptbccn03063044` | **352** | 5 |
| `so.rpt.arrptbccn03063047` | 200 | `catalog::so.rpt.arrptbccn03063047` | **352** | 5 |
| `po.rpt.arrptbccn03103020` | 200 | `catalog::po.rpt.arrptbccn03103020` | **352** | 7 |
| `po.rpt.arrptbccn03103044` | 200 | `catalog::po.rpt.arrptbccn03103044` | **352** | 5 |
| `po.rpt.arrptbccn03103047` | 200 | `catalog::po.rpt.arrptbccn03103047` | **352** | 5 |

Dòng đầu: `ma_kh="" | ten_kh="#SMRpt_TC" | du_no1=3 031 723 434 | du_co1=11 211 756 090`

## Ghi chú

- SP trả **434 dòng** khi gọi trực tiếp (đã kiểm chứng), hiển thị **352** sau khi
  lọc dòng tổng (bold/has_sysmsg).
- Cột thật: ma_kh, ten_kh, du_no1, du_co1, du_no_nt1, du_co_nt1, ps_no, ps_co,
  ps_no_nt, ps_co_nt, du_no_ck, du_co_ck, du_no_ck_nt, du_co_ck_nt, bold, has_sysmsg

---

## Rà soát ảnh SimbaERP + sửa bug (2026-12-27)

### Ảnh SimbaERP đối chiếu

Ảnh `arrptbccn03-tong-hop-so-du-cong-no-mot-tai-khoan-du-cuoi-loc.webp`:
Mẫu báo cáo `1. Tổng hợp số dư công nợ một tài khoản - dư cuối`
| Tiêu đề `TỔNG HỢP SỐ DƯ CÔNG NỢ MỘT TÀI KHOẢN`
| Kỳ báo cáo (tháng 12 + 01/12–31/12/2026)
| **Tài khoản `131`** (`Phải thu của khách hàng`) | **Mã khách hàng** (`2CUCHX`)
| **P.Loại KH 1/2/3** | **Mã ngoại tệ** + radio VND/Ngoại tệ.

### 🔑 BUG ĐÃ SỬA

| # | Bug | Chi tiết |
|---:|---|---|
| 1 | **`Tk` mặc định `''`** | ảnh `Tài khoản 131` → **`'131'`** |
| 2 | **`pNgay1`/`pNgay2` = `null`** | → `string ''` + `component.timer` + `syncTimer()` |
| 3 | **thiếu Mẫu báo cáo / Tiêu đề / timer / radio VND-Ngoại tệ** | ảnh có đủ |
| 4 | **6 alias không có `pMau`** | khớp `sysReportInfo.ma_mau`: 06.30.23 = 01 · **06.30.44 = 02 (dư đầu)** · **06.30.47 = 03 (dư cuối)** · 10.30.20 = 01 · 10.30.44 = 02 · 10.30.47 = 03 |
| 5 | **2 label thô + `Phân loại 1/2/3`** | ảnh dùng `P.Loại KH 1/2/3`; `Tài khoản` → `input-taikhoan`, `Mã khách hàng` → `input-khachhang` |

**Đã sửa:** `Tk='131'`, `pMau='01'` (base) + per-alias, `pTieu_de` =
`TỔNG HỢP SỐ DƯ CÔNG NỢ MỘT TÀI KHOẢN`, `pLoaiNt` radio + `updatedPLoaiNt`,
`component.timer` + `syncTimer()`, filter 6 field → **9 field**.

### 🔑 3 mẫu báo cáo (sysReportInfo.ma_mau)

| Menu | Tên | `ma_mau` |
|---|---|---:|
| 06.30.23 / 10.30.20 | Tổng hợp số dư công nợ một tài khoản | **01** |
| 06.30.44 / 10.30.44 | ... **dư đầu** | **02** (`du_no1`/`du_co1`) |
| 06.30.47 / 10.30.47 | ... **dư cuối** | **03** (`du_no_ck`/`du_co_ck`) |

`sysReportResx` xác nhận: mau 02 → cột `du_no1/du_co1`; mau 03 → `du_no_ck/du_co_ck`.

⚠️ `pMau` là **UI-only** — SP `asARRptBCCN03` chỉ có 9 tham số (không có `@pMau`);
cột hiển thị do **metadata route `ma_mau`** quyết định (`ReportColumnLabels::for`).

### Tham số SP — 9/9

`@ma_cty, @Ngay1, @Ngay2, @Tk, @ma_kh, @ma_plkh1, @ma_plkh2, @ma_plkh3, @ma_nt`
= `LoadData()` (CompanyID, `txtNgay1`, `txtNgay2`, `txtMa_Tk`, `txtMa_Kh`,
`txtMa_plkh1/2/3`, `txtMa_Nt`).

### Dữ liệu thật (cty 001)

| `Tk` | `ma_kh` | Kỳ | Số dòng |
|---|---|---|---:|
| **131** | **2CUCHX** | 2026-12 | **2** |
| 131 | `''` | 2026-12 | 310 |
| `''` | `''` | 2026-01..12 | 434 |

(16 cột: `ma_kh, ten_kh, du_no1, du_co1, du_no_nt1, du_co_nt1, ps_no, ps_co,
ps_no_nt, ps_co_nt, du_no_ck, du_co_ck, du_no_ck_nt, du_co_ck_nt, bold, has_sysmsg`)

### Giao diện theo ảnh (9 field)

Mẫu báo cáo · Tiêu đề `TỔNG HỢP SỐ DƯ CÔNG NỢ MỘT TÀI KHOẢN` · Kỳ báo cáo
(`component.timer`) · **Tài khoản `131`** (`input-taikhoan`) · **Mã khách hàng**
(`input-khachhang`) · **P.Loại KH 1/2/3** · **Mã ngoại tệ** + radio VND/Ngoại tệ

### Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/so/rpt/arrptbccn03063047 → 200
labels: Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Chọn thời gian | Tài khoản
  | Mã khách hàng | P.Loại KH 1 | P.Loại KH 2 | P.Loại KH 3 | Mã ngoại tệ
  | VND | Ngoại tệ
default: Tk=131, pMau=01, ma_nt=VND
submit Tk=131, ma_kh=2CUCHX, kỳ 2026-12 → "2 dòng dữ liệu", errorMessage=null
alias 06.30.44 pMau=02 · po.rpt.arrptbccn03103044 pMau=02 · po.rpt.arrptbccn03103047 pMau=03 — tất cả 200
```

### Ghi chú

- SP dùng chung SQL động — vẫn truyền đủ 9 tham số (kể cả rỗng `''`).
- 6 alias (SO 3 + PO 3) cùng dùng view `so/rpt/arrptbccn03`.
