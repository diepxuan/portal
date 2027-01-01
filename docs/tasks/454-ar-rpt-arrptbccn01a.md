# Task 454: ARRptBCCN01a — Sổ chi tiết công nợ nhiều khách hàng / NCC

## Nhóm: AR / SO / PO (Công nợ)

## Mục tiêu
Port báo cáo **Sổ chi tiết công nợ nhiều khách hàng / nhiều nhà cung cấp**
(DLL `ARRptBCCN01a.dll`) từ SimbaERP .NET sang Portal.

## Trạng thái

- **Status:** DONE (2026-12-21) — component `So\Rpt\Arrptbccn01a` + alias theo module
- **API docs:** [api/454.md](../api/454.md) — READ-ONLY báo cáo (2026-12-12)
- **Nguồn phát hiện:** rà `sysMenu` active=1 có route metadata nhưng **chưa có component**
- **DLL:** `ARRptBCCN01a.dll`
- **SP:** `asARRptBCCN01a` (6 tham số)

## Menu (4 menu active, cùng 1 DLL)

| Menu | Module | Route | Tên |
|---|---|---|---|
| `06.30.17` | SO | `so.rpt.arrptbccn01a063017` | Sổ chi tiết công nợ nhiều khách hàng |
| `06.30.41` | SO | `so.rpt.arrptbccn01a063041` | ... in liên tục |
| `10.30.14` | PO | `po.rpt.arrptbccn01a103014` | Sổ chi tiết công nợ nhiều nhà cung cấp |
| `10.30.27` | PO | `po.rpt.arrptbccn01a103027` | ... in liên tục |

## Việc đã làm

1. `So\Rpt\Arrptbccn01a` — kế thừa `AbstractReport`, SP `asARRptBCCN01a`
2. 4 alias mỏng (`Arrptbccn01a063017`, `...041`; `Po\Rpt\Arrptbccn01a103014`, `...027`)
3. View + filter view

## Bằng chứng verify browser thật (2026-12-21)

| Route | HTTP | component | rows | cols |
|---|---|---:|---:|---:|
| `so.rpt.arrptbccn01a063017` | 200 | `catalog::so.rpt.arrptbccn01a063017` | **360** | 10 |
| `so.rpt.arrptbccn01a063041` | 200 | `catalog::so.rpt.arrptbccn01a063041` | **360** | 10 |
| `po.rpt.arrptbccn01a103014` | 200 | `catalog::po.rpt.arrptbccn01a103014` | **360** | 10 |
| `po.rpt.arrptbccn01a103027` | 200 | `catalog::po.rpt.arrptbccn01a103027` | **360** | 10 |

## Ghi chú

- Cột thật: ma_kh, ten_kh, dn_dk, dn_dk_nt, dc_dk, dc_dk_nt, ps_no, ps_co,
  ps_no_nt, ps_co_nt, dn_ck, dn_ck_nt, dc_ck, dc_ck_nt, tag, bold, has_sysmsg
- **Phát hiện quan trọng:** SP báo `The active result for the query contains no fields`
  khi gọi bằng raw `EXEC` → nguyên nhân là **thiếu `SET NOCOUNT ON`**, KHÔNG phải SP bug.
  Wrapper `ProcedureCaller::call()` tự thêm `SET NOCOUNT ON` → chạy bình thường.

---

## Rà soát ảnh SimbaERP + sửa bug (2026-12-27)

### Ảnh SimbaERP đối chiếu

Ảnh `arrptbccn01a-so-chi-tiet-cong-no-nhieu-khach-hang-loc.webp` (menu 06.30.17):
Mẫu báo cáo `1. Sổ chi tiết công nợ nhiều khách hàng (in liên tục)`
| Tiêu đề `SỔ CHI TIẾT CÔNG NỢ NHIỀU KHÁCH HÀNG`
| Kỳ báo cáo (tháng 12 + 01/12–31/12/2026)
| **Tài khoản `131`** | **Mã ngoại tệ** + radio VND/Ngoại tệ | nút `Thực hiện`.

### 🔑 BUG ĐÃ SỬA

| # | Bug | Chi tiết |
|---:|---|---|
| 1 | **`Tk` mặc định `''`** | ảnh `Tài khoản 131` → **`'131'`**. Form gốc `ValidData()`: `txtTk.Text.Trim().Length == 0` → `return false` → **bắt buộc nhập Tài khoản** |
| 2 | **`pNgay1`/`pNgay2` = `null`** → SP **0 dòng** | → `string ''` + `component.timer` + `syncTimer()` |
| 3 | **filter có ô `Mã khách hàng / NCC`** | form gốc `LoadData()` gửi **`""` cố định** cho `ma_kh` (không có ô nhập) → **ẩn** (hidden), payload đủ 6 tham số |
| 4 | **4 alias thiếu `pMau`** | theo `sysReportInfo.ma_mau`: **06.30.17 = 01** · **06.30.41 = 02 (in liên tục)** · **10.30.14 = 01** · **10.30.27 = 02 (in liên tục)** |
| 5 | **thiếu Mẫu báo cáo / Tiêu đề / timer / radio VND-Ngoại tệ** | ảnh có đủ |

**Đã sửa:** `Tk='131'`, `pMau='01'` (base) + per-alias, `pTieu_de` =
`SỔ CHI TIẾT CÔNG NỢ NHIỀU KHÁCH HÀNG`, `pLoaiNt` radio + `updatedPLoaiNt`,
`component.timer` + `syncTimer()`, `Tài khoản` → `input-taikhoan`, filter 4 ô
→ **5 field**.

### Tham số SP — 6/6

`@ma_cty, @Ngay1, @Ngay2, @Tk, @ma_kh, @ma_nt` = `LoadData()` (CompanyID,
`txtNgay1`, `txtNgay2`, `txtTk`, **`""`**, `txtMa_Nt`).

### 🔑 2 mẫu báo cáo (`ma_mau`)

| Menu | Tên | `ma_mau` |
|---|---|---:|
| 06.30.17 / 10.30.14 | Sổ chi tiết công nợ nhiều khách hàng/NCC | **01** |
| 06.30.41 / 10.30.27 | ... **(in liên tục)** | **02** |

`pMau` **UI-only** — SP `asARRptBCCN01a` chỉ 6 tham số (không có `@pMau`).

### Dữ liệu thật (cty 001)

| `Tk` | Kỳ | Số dòng |
|---|---|---:|
| **131** | 2026-12 | **310 / 17 cột** |
| 131 | 2026-01..12 | 373 |
| `''` | 2026-12 | 360 |
| 131 | `null` | **0** |

### Giao diện theo ảnh (5 field)

Mẫu báo cáo · Tiêu đề `SỔ CHI TIẾT CÔNG NỢ NHIỀU KHÁCH HÀNG` · Kỳ báo cáo
(`component.timer`) · **Tài khoản `131`** (`input-taikhoan`) · **Mã ngoại tệ** +
radio VND/Ngoại tệ

### Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/so/rpt/arrptbccn01a063017 → 200
labels: Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Chọn thời gian | Tài khoản
  | Mã ngoại tệ | VND | Ngoại tệ
default: Tk=131, pMau=01, kỳ 2026-12-01..2026-12-31
submit → "310 dòng dữ liệu", errorMessage=null
alias 06.30.41 pMau=02 · po.10.30.14 pMau=01 · po.10.30.27 pMau=02 — tất cả 200
```

### Ghi chú

- `Tài khoản` **bắt buộc** (form gốc `ValidData` return false nếu trống).
- `ma_nt` mặc định `''` (radio VND) — SP trả 310 dòng với cả `'VND'` và `''`.
