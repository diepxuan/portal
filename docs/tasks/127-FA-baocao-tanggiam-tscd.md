# Task 127: FARptBCTS06

## Nhom: FA (Fixed Assets - Tai san co dinh)

## Muc tieu
Chuyen doi chuc nang bao cao tang giam tai san co dinh tu .NET sang PHP Laravel.

## Chi tiet
- **DLL:** FARptBCTS06.dll
- **Chuc nang:** Bao cao tang giam tai san co dinh
- **Loai:** Report (Bao cao)
- **Assembly Title:** Bao cao tang giam tai san co dinh
- **Version:** 1.0.0.0
- **Namespace:** `AsiaErp.UserInterface`
- **Company:** Asia Software Development JSC
- **Ma_ct:** FA (report)

## Tai lieu tham khao
`/root/.openclaw/workspace/projects/SimbaSql/docs/decompiled/asia/FARptBCTS06.dll/README.md`

---

## Form classes

### frmFARptBCTS06 (Form bao cao)
- **Ke thua:** frmReport

### Controls chinh

| Control | Type | Mo ta |
|---------|------|-------|
| txtMa_Bp | AsTextBox | Ma bo phan (MA_BPSD) |
| txtMa_Phi | AsTextBox | Ma phi (MA_PHI) |
| txtMa_Spct | AsTextBox | Ma SPCT (MA_SPCT) |

---

## Cấu trúc dữ liệu

| Bảng | Mô tả | Loại |
|------|--------|------|
| FATSO | Tai san co dinh | Master |
| FAMHTS | Hao mon tai san | Transaction |

## Stored Procedures

| SP Name | Mô tả |
|---------|-------|
| `FA_BCTS06_GET` | Lay du lieu tang giam TSCD |

## Dependencies

| Package | Module | Mô tả |
|---------|--------|--------|
| diepxuan/catalog | FA | Module TSCĐ |
| diepxuan/reporting | CrystalReport | Xem bao cao |

## Progress Checklist

- [ ] Phan tich yeu cau & review task nay
- [ ] Tao Stored Procedure SP_FA_BCTS06_GET
- [ ] Tao Livewire Baocaotanggiam
- [ ] Tao View baocao-tang-giam.blade.php
- [ ] Them Routes
---
## Audit Status
- **Ngày audit:** 2026-05-10
- **Kết quả:** PENDING — spec đầy đủ, chưa implement

## Portal implementation status

- **Status:** DONE (2026-12-21) — component `Fa\Rpt\Farptbcts06` (route `fa.rpt.farptbcts06`)
- **API docs:** [api/127.md](../api/127.md) — READ-ONLY báo cáo, 6 tham số lọc (2026-12-12)
- **Source:** `docs/project/simba-router-menu-matrix.md`, `SimbaRouteRegistry` / registry tương ứng.
- **Note:** Không code lại route đã có; execute SP/write vẫn chỉ mở khi metadata payload đã audit đủ.


---

## Hoàn thiện 2026-12-21 — DONE

- **Component:** `Fa\Rpt\Farptbcts06`, route `fa.rpt.farptbcts06`, menu `20.20.17`
- **DLL:** `FARptBCTS06.dll`
- **SP:** `asFARptBCTS06` (6 params)
- **Bảng:** `FaDmTs` / `Fadmts1` (join khấu hao)

### 🔑 Nguyên nhân lỗi "no fields" (đã sửa)

SP `asFARptBCTS06` trả **2 result set** — rowset đầu **columnCount = 0**
(từ `INSERT ... INTO #Kq`) → gọi `DB::select()` báo:

```
The active result for the query contains no fields
```

**Cách sửa:** thêm `callWithDataSets()` vào wrapper `AsFARptBCTS06` — dùng PDO
rowset loop (`do { ... } while ($stmt->nextRowset())`) đọc hết các rowset rồi
gộp các rowset **có cột** thành `ph` (trả về `['ph' => Collection, 'ct' => Collection]`
đúng contract của `AbstractReport`).

Component khai báo `protected function usesDataSets(): bool { return true; }`.

### Bằng chứng verify browser thật (2026-12-21, cty 002)

| Kỳ | Kết quả |
|---|---:|
| 2026 (mặc định) | 0 dòng |
| **2020** (`pNgay1=2020-01-01, pNgay2=2020-12-31`) | **2 dòng / 11 cột** |

- HTTP **200**, component `catalog::fa.rpt.farptbcts06`
- dòng đầu (kỳ 2020): `#FARpt_TST | 01/01/1900 | 0 | ...`

### SP

`asFARptBCTS06` (pMa_Cty, pNgay_Dk, pNgay_Ck, pMa_bpsd, pMa_phi, pMa_spct)

Cột: ma_ts, ma_ts_tgng, ten_ts, ma_ldtg, tang_giam, ngay_tg, st_kh, t_ng_gia,
gt_kh_lk, gt_kh_tk, gt_cl_ck, bold, has_sysmsg

### Ghi chú

- Cty 001 = **0 dòng** (không có dữ liệu tăng giảm TSCĐ); cty 002 kỳ 2020 = 2 dòng.
- Task này trước đây đánh BLOCKED vì lỗi "no fields" — **thực chất chỉ cần
  rowset loop**, không phải SP hỏng.
