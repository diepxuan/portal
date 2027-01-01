# Task 130: FARptBCTS08

- **API docs:** [api/130.md](../api/130.md) — READ-ONLY tình hình TSCĐ 08 (2026-12-28)

## Nhom: FA (Fixed Assets - Tai san co dinh)

## Muc tieu
Chuyen doi chuc nang bao cao bien dong tai san 08 tu .NET sang PHP Laravel.

## Chi tiet
- **DLL:** FARptBCTS08.dll
- **Chuc nang:** Bao cao bien dong tai san 08
- **Loai:** Report (Bao cao)
- **Assembly Title:** FARptBCTS08
- **Version:** 1.0.0.0
- **Namespace:** `AsiaErp.UserInterface`
- **Company:** Asia Software Development JSC
- **Ma_ct:** FA (report)

## Tai lieu tham khao
`/root/.openclaw/workspace/projects/SimbaSql/docs/decompiled/asia/FARptBCTS08.dll/README.md`

---

## Form classes

### frmFARptBCTS08 (Form bao cao)
- **Ke thua:** frmReport

### Controls chinh

| Control | Type | Mo ta |
|---------|------|-------|
| txtMa_ts | AsTextBox | Ma tai san (MA_TS) |
| txtMa_nhts | AsTextBox | Ma nhom tai san (MA_NHTS) |
| txtMa_bpsd | AsTextBox | Ma bo phan su dung (MA_BPSD) |
| txtNgay1 | AsMaskedTextBox | Tu ngay |
| txtNgay2 | AsMaskedTextBox | Den ngay |
| cboKyBc | ComboBox | Ky bao cao |
| cboMau_bc | ComboBox | Mau bao cao |
| txtTieu_De | TextBox | Tieu de bao cao |

---

## Cấu trúc dữ liệu

| Bảng | Mô tả | Loại |
|------|--------|------|
| FATSO | Tai san co dinh | Master |
| FAMHTS | Hao mon tai san | Transaction |

## Stored Procedures

| SP Name | Mô tả |
|---------|-------|
| `FA_BCTS08_GET` | Lay du lieu bien dong TSCD 08 |

## Dependencies

| Package | Module | Mô tả |
|---------|--------|--------|
| diepxuan/catalog | FA | Module TSCĐ |
| diepxuan/reporting | CrystalReport | Xem bao cao |

## Progress Checklist

- [ ] Phan tich yeu cau & review task nay
- [ ] Tao Stored Procedure SP_FA_BCTS08_GET
- [ ] Tao Livewire Baocaobiendo ng08
- [ ] Tao View baocao-bien-dong-08.blade.php
- [ ] Them Routes
---
## Audit Status
- **Ngày audit:** 2026-05-10
- **Kết quả:** PENDING — spec đầy đủ, chưa implement

## Portal implementation status

- **Status:** DONE (component) — `Fa\Rpt\Farptbcts08` + route `fa.rpt.farptbcts08`, verify browser 2026-11-25: **0 dòng**
- **Source:** `docs/project/simba-router-menu-matrix.md`, `SimbaRouteRegistry` / registry tương ứng.
- **Note:** Không code lại route đã có; execute SP/write vẫn chỉ mở khi metadata payload đã audit đủ.


## Portal implementation (2026-11-25)

- **Component:** `Fa\Rpt\Farptbcts08` (kế thừa `Rpt\AbstractReport`)
- **Route:** `fa.rpt.farptbcts08`
- **SP:** `asFARptBCTS08` — 6 tham số
- **Hạng B2:** SP không có trong `procedures.md`

### Verify browser thật

| Kiểm chứng | Kết quả |
|---|---|
| Livewire component | `catalog::fa.rpt.farptbcts08` render thật |
| Dữ liệu | **0 dòng** |
| Page error | **0** |

---

## Rà soát form gốc + nâng cấp UI (2026-12-26)

FA module **chưa có ảnh** → đối chiếu **form gốc** `frmFARptBCTS08.cs`
(decompiled).

### Tham số SP — khớp 6/6 (7 kể cả OUTPUT)

| SP `asFARptBCTS08` | Form gốc `LoadData()` |
|---|---|
| `@pMa_cty` | CompanyID |
| `@pNgay1` | `txtNgay1` |
| `@pNgay2` | `txtNgay2` |
| `@pMa_tscd` | `txtMa_ts` |
| `@pMa_nhts` | `txtMa_nhts` |
| `@pMa_bpsd` | `txtMa_bpsd` |
| `@pRet INT = 0 OUTPUT` | (không có trong form — OUTPUT, có default) |

→ Wrapper 6 tham số là đủ: `pRet` có default `0` (OUTPUT trả mã lỗi),
không phải tham số bắt buộc.

### Giao diện theo form gốc (6 field + radio)

| # | Field | Portal |
|---|---|---|
| 1 | **Báo cáo** (form gốc `cboMau_bc` — label "Báo cáo") | ✅ `pMau` = `01` |
| 2 | Tiêu đề | ✅ `pTieu_de` = `TÌNH HÌNH TÀI SẢN CỐ ĐỊNH` |
| 3 | Kỳ báo cáo (từ ngày → đến ngày) | ✅ `pNgay1` / `pNgay2` + `syncTimer()` |
| 4 | **Mã tài sản** | ✅ `pMa_tscd` |
| 5 | **Mã nhóm tài sản** | ✅ `pMa_nhts` |
| 6 | **Mã bộ phận sử dụng** | ✅ `pMa_bpsd` |
| — | radio VND/Ngoại tệ | ✅ `pLoaiNt` (chỉ UI) |

→ Trước đây 5 label thô (`pNgay1`, `pNgay2`, `pMa_bpsd`, `pMa_tscd`, `pMa_nhts`)
và component để `null` hết.

### Dữ liệu thật

| Cty | Kỳ | Số dòng |
|---|---|---:|
| **001** | 2026 (mặc định) | **0** (không có TSCĐ) |
| **002** | 2026 | **1** (15 cột) |
| 001 | 2020–2026 | 0 |

### Bằng chứng verify browser thật (2026-12-26, cty 001)

```
/simba/fa/rpt/farptbcts08 → HTTP 200
labels: Báo cáo | Tiêu đề | Kỳ báo cáo | Mã tài sản | Mã nhóm tài sản
  | Mã bộ phận sử dụng | Loại tiền | VND | Ngoại tệ
default pNgay1/2 = 2026-12-01..2026-12-31 (timer)
submit → 0 dòng, "Chưa có dữ liệu", errorMessage=null
```

### Ghi chú

- Output param `@pRet` không gửi — wrapper `ProcedureCaller` chỉ nhận INPUT;
  SP có `INT = 0` default nên gọi 6 tham số chạy bình thường (không lỗi).
- Doc cũ ghi **"6 tham số"** — SP thật 7 (6 input + 1 OUTPUT).
