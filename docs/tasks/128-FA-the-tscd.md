# Task 128: FARptBCTS01

- **API docs:** [api/128.md](../api/128.md) — READ-ONLY BCTS01 (asFARptBCTS01) (2026-12-28)

## Nhom: FA (Fixed Assets - Tai san co dinh)

## Muc tieu
Chuyen doi chuc nang the tai san (bao cao bien dong) tu .NET sang PHP Laravel.

## Chi tiet
- **DLL:** FARptBCTS01.dll
- **Chuc nang:** The tai san (Bao cao bien dong TSCD)
- **Loai:** Report (Bao cao)
- **Assembly Title:** The tai san
- **Version:** 1.0.0.0
- **Namespace:** `AsiaERP.UserInterface`
- **Company:** ASIASOFT
- **Ma_ct:** FA (report)

## Tai lieu tham khao
`/root/.openclaw/workspace/projects/SimbaSql/docs/decompiled/asia/FARptBCTS01.dll/README.md`

---

## Form classes

### frmFARptBCTS01 (Form bao cao)
- **Ke thua:** frmReport2DGV (2 DataGridView: Master + Detail)

### Controls chinh

| Control | Type | Mo ta |
|---------|------|-------|
| txtMa_ts | AsTextBox | Ma tai san |
| dgvMaster | DataGridView | Luoi master (header) |
| dgvDetail | DataGridView | Luoi detail (chi tiet) |

---

## Business Logic

### Business Rules

1. **2 grid**: Master (thong tin TS) va Detail (chi tiet bien dong)
2. **Click chon**: Click vao dong master de xem chi tiet
3. **Checkbox**: Cot TAG de chon TS in

---

## Cấu trúc dữ liệu

| Bảng | Mô tả | Loại |
|------|--------|------|
| FATSO | Tai san co dinh | Master |
| FAMHTS | Hao mon tai san | Transaction |

## Stored Procedures

| SP Name | Mô tả |
|---------|-------|
| `FA_BCTS01_GET` | Lay du lieu the TSCD |

## Dependencies

| Package | Module | Mô tả |
|---------|--------|--------|
| diepxuan/catalog | FA | Module TSCĐ |
| diepxuan/reporting | CrystalReport | Xem bao cao |

## Progress Checklist

- [ ] Phan tich yeu cau & review task nay
- [ ] Tao Stored Procedure SP_FA_BCTS01_GET
- [ ] Tao Livewire Thetaisan
- [ ] Tao View the-tai-san.blade.php (2 grid)
- [ ] Them Routes
---
## Audit Status
- **Ngày audit:** 2026-05-10
- **Kết quả:** PENDING — spec đầy đủ, chưa implement

## Portal implementation status

- **Status:** DONE (component) — `Fa\Rpt\Farptbcts01` + route `fa.rpt.farptbcts01`, verify browser 2026-11-25: **0 dòng**
- **Source:** `docs/project/simba-router-menu-matrix.md`, `SimbaRouteRegistry` / registry tương ứng.
- **Note:** Không code lại route đã có; execute SP/write vẫn chỉ mở khi metadata payload đã audit đủ.


## Portal implementation (2026-11-25)

- **Component:** `Fa\Rpt\Farptbcts01` (kế thừa `Rpt\AbstractReport`)
- **Route:** `fa.rpt.farptbcts01`
- **SP:** `asFARptBCTS01` — 4 tham số
- **Hạng B2:** SP không có trong `procedures.md`

### Verify browser thật

| Kiểm chứng | Kết quả |
|---|---|
| Livewire component | `catalog::fa.rpt.farptbcts01` render thật |
| Dữ liệu | **0 dòng** |
| Page error | **0** |

---

## Rà soát form gốc + sửa bug Master-Detail (2026-12-26)

FA module **chưa có ảnh** trong `simba-docs/images/` → đối chiếu **form gốc**
`simba-docs/decompiled/asia/FARptBCTS01.dll/AsiaERp.UserInterface/frmFARptBCTS01.cs`.

### 🔑 BUG LỚN: SP trả **2 result set** — wrapper chỉ đọc rowset đầu → MẤT DANH SÁCH TÀI SẢN

SP `asFARptBCTS01` trả **2 resultset**:

| Rowset | Nội dung | Cột | Số dòng (cty 002) |
|---|---|---:|---:|
| **0** | **Biến động** tài sản (`CtSource` = `Tables[0]`) | 37 | **2** |
| **1** | **Danh sách tài sản** (có cột `tag` — `PhSource` = `Tables[1]`) | 27 | **1** |

Form gốc `LoadData()`:
```csharp
set_MyDGVPhSource(false, dataSet.Tables[1]);   // master = rowset 1
set_MyDGVCtSource(true,  dataSet.Tables[0]);   // detail = rowset 0
```

`ProcedureCaller::call()` dùng `DB::select()` → **chỉ đọc rowset 0** → UI chỉ có biến
động, **không có danh sách tài sản** (mà form gốc dùng chính master để chọn TS in).

**Đã sửa:**
- Wrapper `AsFARptBCTS01` thêm `callWithDataSets()` (PDO rowset loop, giống pattern
  `AsFARptBCTS06`, `AsPORptBK01`, `AsSORptBK01`)
- Component bật `usesDataSets() = true`, `detailKey = 'ma_ts'`
- Rowset 1 → `ph` (master), rowset 0 → `ct` (detail) — đúng form gốc

### Giao diện theo form gốc (4 field + radio)

| # | Field | Portal |
|---|---|---|
| 1 | Mẫu báo cáo | ✅ `pMau` = `01` |
| 2 | Tiêu đề | ✅ `pTieu_de` = `THẺ TÀI SẢN` |
| 3 | **Đến ngày** (`txtNgay2`, bắt buộc — ảnh form gốc `txtNgay1` ẩn) | ✅ `pNgay`, mặc định cuối kỳ từ timer |
| 4 | **Mã TS** (lookup `MA_TS`) | ✅ `pMa_ts` |
| — | radio VND/Ngoại tệ (`optVND`/`optNt`, `txtMa_Nt` ẩn) | ✅ `pLoaiNt` (chỉ UI) |
| — | ~~pMa_ts_all~~ | ✅ ẩn (form gốc luôn gửi `""`) |

→ Trước đây 3 label thô (`pNgay`, `pMa_ts`, `pMa_ts_all`).

### Dữ liệu thật (2026-12-31)

| Cty | Master (ph) | Detail (ct) | Ghi chú |
|---|---:|---:|---|
| **001** | **0** | **0** | không có TSCĐ (dữ liệu cũ ghi 0 dòng) |
| **002** | **1** | **2** | TS `TS001` "mặt bằng showroom" (tài sản thật, `fadmts` 1 dòng) |

Master-detail khớp: `ph[0].ma_ts = TS001` → 2 dòng detail cùng `ma_ts`.

### Bằng chứng verify browser thật (2026-12-26, cty 001)

```
/simba/fa/rpt/farptbcts01 → HTTP 200
labels: Mẫu báo cáo | Tiêu đề | Đến ngày | Mã TS | Loại tiền | VND | Ngoại tệ
mặc định pNgay=cuối kỳ, submit → 0 dòng + "Chưa có dữ liệu", errorMessage=null
(cty 001 không có TSCĐ; dữ liệu thật ở cty 002: 1 master + 2 detail)
```

### Ghi chú

- Trước đây doc ghi "SP 4 tham số (Hạng B2 — không có trong procedures.md)" → SP
  thật **4 tham số**, đúng wrapper.
- `pMa_ts_all` còn dùng cho chế độ "chọn nhiều TS để in" (`@pMa_ts_all LIKE '%,'+ma_ts+',%'`
  trong SP) — form gốc luôn gửi rỗng nên Portal giữ ẩn.
- Bug **Master-Detail bị mất rowset** — cùng loại `AsFARptBCTS06` (task 127) và
  `AsGLRptNKC01` (task 330).
