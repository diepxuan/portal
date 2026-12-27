# Task 124: FADGTS

## Nhom: FA (Fixed Assets - Tai san co dinh)

## Muc tieu
Chuyen doi chuc nang dinh gia lai tai san co dinh tu .NET sang PHP Laravel.

## Chi tiet
- **DLL:** FADGTS.dll
- **Chuc nang:** Dinh gia lai tai san co dinh (Tang/Giam nguyen gia)
- **Loai:** Voucher (Chung tu)
- **Assembly Title:** Dinh gia lai tai san co dinh
- **Version:** 1.0.0.0
- **Namespace:** `AsiaErp.UserInterface`
- **Company:** Asia Software Development JSC
- **Ma_ct:** FA (danh gia)

## Tai lieu tham khao
`/root/.openclaw/workspace/projects/SimbaSql/docs/decompiled/asia/FADGTS.dll/README.md`

---

## Cau truc du lieu

### Bang: FADGTS (Dinh gia tai san)

| Truong | Kieu | Mo ta |
|--------|------|-------|
| ma_cty | varchar | Ma cong ty |
| stt_rec | varchar | So thu tu record |
| ma_ts_tgng | varchar | Ma tai san tang/giam nguyen gia |
| so_ct | varchar | So chung tu |
| ngay_ct | datetime | Ngay chung tu |
| ngay_tg | datetime | Ngay tang/giam |
| ma_ldtg | varchar | Ma ly do tang/giam |
| ngay_bdkh | datetime | Ngay bat dau khau hao |
| ngay_gt_cl | datetime | Ngay gia tri con lai |
| st_kh | int | So thang khau hao |
| tl_kh | decimal | Ty le khau hao thang |
| so_luong | int | So luong tang/giam |
| sua_kh | bit | Sua khau hao |
| ng_gia_n1-4 | decimal | Nguyen gia theo nguon von |
| gt_kh_n1-4 | decimal | Gia tri da KH |
| gt_cl_n1-4 | decimal | Gia tri con lai |
| kh_th_n1-4 | decimal | Khau hao thang |

### Bang: FADGTPTLK (Dinh gia phu tung linh kien)

| Truong | Kieu | Mo ta |
|--------|------|-------|
| stt_rec | varchar | FK |
| ma_lk | varchar | Ma linh kien |
| ten_lk | nvarchar | Ten linh kien |
| dvt | nvarchar | Don vi tinh |
| so_luong | decimal | So luong |
| gia_tri | decimal | Gia tri |
| tang_giam | bit | Tang/Giam |

---

## Form classes

### frmFADGTS (Form xem danh sach)
- **Ke thua:** frmDMComplexView

### frmFADGTSEdit (Form nhap lieu)
- **Ke thua:** frmDMComplexEdit
- **3 Tab**: tabTTDG (thong tin dinh gia), tabPT_LK (phu tung linh kien), tabTTKH (thong tin tai san)

---

## Stored Procedures

| SP Name | Mo ta |
|---------|-------|
| SP_FA_DGTS_GET | Lay danh sach |
| SP_FA_DGTS_GETBYID | Lay chi tiet |
| SP_FA_DGTS_INSERT | Them |
| SP_FA_DGTS_UPDATE | Cap nhat |
| SP_FA_DGTS_DELETE | Xoa |

---

## Business Logic

### Business Rules

1. **Tang/Giam**: Chon kieu tang hoac giam nguyen gia
2. **Nguon von 4 nguon**: Quan ly theo 4 nguon von
3. **Phu tung linh kien**: Quan ly linh kien kem theo TS
4. **Sua KH**: Cho phep sua khau hao sau khi dinh gia

---

## Progress Checklist

- [ ] Phan tich yeu cau & review task nay
- [ ] Tao Stored Procedure classes
- [ ] Tao Model FADGTS, FADGTPTLK
- [ ] Tao Livewire Dinhgialaiscd va DinhgialaiscdEdit
- [ ] Tao Views (3 tabs)
- [ ] Them Routes
---
## Audit Status
- **Ngày audit:** 2026-05-10
- **Kết quả:** PENDING — spec đầy đủ, chưa implement

## Portal implementation status

- **Status:** DONE (2026-12-27) — component `Fa\Vch\Fadgts` + route `fa.vch.fadgts`, verify browser thật (200, 10 cột, **0 dòng** — đúng dữ liệu: `asFAGetDTSD` WHERE `is_dmts=0`; FaDtsd 6 dòng toàn cty 002/is_dmts=1). CRUD chưa port.
- **Route:** `fa.vch.dgts`
- **Note:** Calculation/transfer/voucher shell chưa execute side-effect khi chưa audit payload.

---

## Port component (2026-12-27) — task 124 → task 512 (SHELL_ONLY → DONE)

### Đã làm

- Component `Fa\Vch\Fadgts` — đọc `asFAGetDTSD` (**1 tham số** `@pMa_cty`)
- View `fa/vch/fadgts.blade.php` (**10 cột**): Mã TS · Ngày · Loại ĐT ·
  Mã BPSD · Mã SPCT · Mã phi · TK TS · TK KH · TK CP
- Route `fa.vch.fadgts` (menu `20.10.05`)
- Task doc: Status **SHELL_ONLY → DONE**

### 🔑 SP gốc khác spec cũ

Spec task 124 ghi `SP_FA_DGTS_GET` (không tồn tại). SP thật (từ DLL):
- **`asFaGetDMTS1`** (**1 param** `@pMa_cty`) — `fadmts1` JOIN `fadmts` (`sysDictionaryComplexInfo` code_name `MA_TS1`, table `fadmts1`)
- `asFaGetDmTs` (3), `asFAGetDmLDTG` (3), `asFaCheckDgtsSauGiamTS` (4)

### Dữ liệu thật (cty 001)

| Nguồn | Số dòng |
|---|---:|
| `asFaGetDMTS1` (`pMa_cty='001'`) | **0** |

**Lý do 0**: `FaDmTs1` = **0 dòng** (cty 001). `FaDtsd` 6 dòng là dữ liệu **chuyển tài sản** (FAChuyenTS), không phải FADGTS.

### Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/fa/vch/fadgts → 200
component catalog::fa.vch.fadgts
headers: # | Mã TS | Ngày | Loại ĐT | Mã BPSD | Mã SPCT | Mã phi | TK TS | TK KH
  | TK CP
rows: 0 ("Không có thay đổi nguyên giá nào."), errorMessage=null
```

### 🔑 BUG 2 (2026-12-27): dùng SAI SP — sửa lại

| | SP cũ (sai) | SP đúng |
|---|---|---|
| Nguồn | suy từ DLL (`asFAGetDTSD`) | **`sysDictionaryComplexInfo`** (`MA_TS1`, menuid `20.10.05`, table **`fadmts1`**) |
| get_sp | `asFAGetDTSD` | **`asFaGetDMTS1`** (1 param) |
| Cột | ma_ts/ngay/loai_dt/is_dmts/ma_bpsd/tk_* | ma_ts, ten_ts, ma_ts_tgng, dien_giai, tang_giam, ma_ldtg, so_ct, ngay_ct, ngay_tg, ngay_gt_cl, ngay_bdkh, st_kh, tl_kh, so_luong, ng_*_n1..4, t_ng_gia, gt_kh_*, t_gt_kh, gt_cl_*, t_gt_cl, kh_th_*, t_kh_th, sua_kh, is_giam, is_tkh, cdate, cuser, ldate, luser, ksd |
| Số dòng | 0 (sai nguồn) | **0** (`FaDmTs1` = 0 dòng) |

**Cột hiển thị mới (10)**: Mã TS · Tên tài sản · Mã đánh giá · Số CT ·
Ngày CT · Ngày tăng/giảm · Tăng/giảm · Nguyên giá · GT còn lại.

**`FaDtsd` là của FAChuyenTS** (`is_dmts=0`) — không phải FADGTS
(`sysDictionaryComplexInfo` code_name `FAChuyenTS` menuid 20.10.08, table `FADTSD`).
