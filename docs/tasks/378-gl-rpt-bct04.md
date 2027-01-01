# Task 378: Tờ khai thuế TNDN tạm tính (GLRptBCT04)

- **API docs:** [api/319.md](../api/319.md) — READ-ONLY GL Rpt BCT04 Tờ khai thuế TNDN tạm tính (2026-12-28)

## Nhom: GL (General Ledger)

- **Status:** DONE — component `Gl\Rpt\Glrptbct04` + route `gl.rpt.glrptbct04`, verify browser 2026-11-25 (**28 dòng dữ liệu thật, 12 cột**)
- **Route:** `gl.rpt.glrptbct04`
- **Loai:** Báo cáo (Report)
- **DLL:** GLRptBCT04.dll
- **Menu:** `02.40.14` — "Tờ khai thuế thu nhập doanh nghiệp tạm tính"

## Tham số

`asGLRptBCT04` — **4 tham số**:

| Name | Type | Default | Ghi chú |
|---|---|---|---|
| `pMa_Cty` | NVARCHAR(3) | — | Mã công ty |
| `pNgay1` | SMALLDATETIME | — | Từ ngày |
| `pNgay2` | SMALLDATETIME | — | Đến ngày |
| `pMau` | **CHAR(3)** | **'01'** | Mẫu báo cáo — **KIỂU CHUỖI**, không phải số |

## 🐛 Bug tìm ra: `pMau` sai kiểu dữ liệu

Component ban đầu khai báo `public int $pMau = 0;` → gửi số `0` cho SP.

SP khai báo `pMau` là `CHAR(3)` với default `'01'`. Khi nhận `0`:

| Kỳ test | `pMau = 0` (int) | `pMau = '01'` (string) |
|---|---:|---:|
| 2026-01-01 → 2026-12-31 | 0 dòng | 0 dòng |
| **2024-01-01 → 2024-12-31** | **0 dòng** | **28 dòng** |
| **2020-01-01 → 2020-12-31** | **0 dòng** | **28 dòng** |
| **2015-01-01 → 2015-12-31** | **0 dòng** | **28 dòng** |

→ Sai kiểu làm SP **trả rỗng mà không báo lỗi** — rất khó phát hiện.

## Portal implementation (2026-11-25)

- **Component:** `Gl\Rpt\Glrptbct04` (kế thừa `Rpt\AbstractReport`)
- **View:** `gl/rpt/glrptbct04.blade.php` + filter `gl/rpt/filters/glrptbct04.blade.php`
- **Route:** `gl.rpt.glrptbct04` — 1 menu, không suffix

### Verify browser thật

| Kiểm chứng | Kết quả |
|---|---|
| Livewire component | `catalog::gl.rpt.glrptbct04` render thật |
| Submit 2024/2020/2015 | **28 dòng, 12 cột** |
| Tab + nút Thực hiện | có |
| Page error | **0** |

**12 cột:** `stt`, `chi_tieu`, `ma_so`, `tien`, `in_ck`, ...

### Bài học: kiểm tra KIỂU dữ liệu tham số, không chỉ tên

Khi SP trả 0 dòng mà **không lỗi**, nguyên nhân thường là:
1. Sai kiểu tham số (int vs char)
2. Sai giá trị default
3. Điều kiện lọc quá hẹp

Đối chiếu `Type` của tham số trong `procedures.md` — không chỉ đọc tên.

---

## Rà soát ảnh SimbaERP + sửa bug (2026-12-26)

### Ảnh SimbaERP đối chiếu

Ảnh `glrptbct04-to-khai-thue-tndn-tam-tinh-loc.webp`:
Mẫu báo cáo `1. Tờ khai thuế thu nhập doanh nghiệp tạm tính`
| Tiêu đề `TỜ KHAI THUẾ THU NHẬP DOANH NGHIỆP TẠM TÍNH`
| Kỳ báo cáo (tháng 12 + 01/12–31/12/2026) | nút `Thực hiện` + `KB Công thức`.

### ⚠️ BUG: `pNgay1`/`pNgay2` để `null` → SP **SQL ERROR**

Không phải "0 dòng" mà là **lỗi SQL**:

```
Cannot insert the value NULL into column 'ngay1',
table 'diepxuan.dbo....' ; column does not allow nulls
```

SP INSERT kết quả vào bảng tạm có cột `ngay1` **NOT NULL** → `null` gây lỗi.

| Payload | Kết quả |
|---|---|
| `pNgay1/2 = null` | **SQL ERROR** (NULL vào cột `ngay1`) |
| `pMau=''` | 0 dòng |
| **`pMau='01'`** + kỳ 2026-12 | **28 dòng / 12 cột** |

**Đã sửa:** `pNgay1`/`pNgay2` `?string = null` → `string = ''`; thêm
`pTieu_de`, `component.timer` + `syncTimer()`.

### Giao diện theo ảnh (3 field)

| # | Field | Portal |
|---|---|---|
| 1 | Mẫu báo cáo | ✅ `pMau` = `01` |
| 2 | Tiêu đề | ✅ `pTieu_de` = `TỜ KHAI THUẾ THU NHẬP DOANH NGHIỆP TẠM TÍNH` |
| 3 | Kỳ báo cáo | ✅ `component.timer` + `syncTimer()` |
| — | nút `KB Công thức` | ❌ chưa port (như BCTC02/03) |

→ Trước đây 3 label thô (`pMau`, `pNgay1`, `pNgay2`).

### Tham số SP — 4/4

`@pMa_Cty, @pNgay1, @pNgay2, @pMau` — khớp wrapper + component.

### Bằng chứng verify browser thật (2026-12-26, cty 001)

```
/simba/gl/rpt/glrptbct04 → 200
labels: Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Chọn thời gian
default: pMau=01, pNgay1/2 = 2026-12-01..2026-12-31
submit → "28 dòng dữ liệu", errorMessage=null, KHÔNG 500
```

### Ghi chú

- Task này có **2 doc trùng**: `319-gl-rpt-bct04.md` (mô tả LCTT — SAI) và
  `378-gl-rpt-bct04.md` (đúng — Tờ khai thuế TNDN tạm tính). File `319` mô tả
  nhầm sang BCTC04 (LCTT); nội dung đúng theo SP `asGLRptBCT04` là **Tờ khai
  thuế TNDN tạm tính** (menu 02.40.14).
- `pMau=''` → 0 dòng; `'01'` bắt buộc.
