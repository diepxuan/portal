# Task 124: FADGTS

- **API docs:** [api/563.md](../api/563.md) — CRUD FaDgts thay đổi nguyên giá (asFAIns/Upd/DelDMTS1) (2026-12-28)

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

- **Status:** SHELL_ONLY — route `fa.vch.dgts` KHONG ton tai trong `route:list`. Chua co man hinh CRUD; can port Livewire component.
- **Route:** `fa.vch.dgts`
- **Note:** Calculation/transfer/voucher shell chưa execute side-effect khi chưa audit payload.


---

## Cập nhật (2026-12-28 — task 563): SHELL_ONLY → DONE (component mới + CRUD + fix 2 wrapper)

Trước: **SHELL_ONLY** — route `fa.vch.dgts` không tồn tại, chưa có component.
Nay tạo mới `Fa\Vch\Fadgts` + view (route tự sinh `fa.vch.fadgts` theo slug).

🔑 DLL `FADGTS.dll/.../frmFADGTS.cs`: `frmFADGTS : frmDMComplexView` — **ẩn**
`cmdChgCode`, `cmdPrint`, `cmdSearch`, `cboFilter`, `txtValue`, `lblTen`
→ chỉ còn **Mới · Sửa · Xoá** (KHÔNG Đổi mã / KHÔNG In / KHÔNG tìm kiếm).
`frmFADGTSEdit : frmDMComplexEdit` bind 25+ field (ma_ts, ten_ts, ma_ts_tgng,
dien_giai, tang_giam, so_ct, ngay_ct, ngay_tg, ma_ldtg, so_luong, ngay_bdkh,
ngay_gt_cl, st_kh, tl_kh, sua_kh, ng_gia_n1..4, t_ng_gia, kh_th_n1..4, t_kh_th).

🔑 SP (`sysDAOInfo` table **`fadmts1`**, `sysDictionaryComplexInfo` menuid 20.10.05
code_name **MA_TS1**):
- `asFaGetDMTS1` (1 `@pMa_cty`) → `FaDmTs1 f INNER JOIN fadmts f2` → **cty 001 = 0 dòng**
- `asFaInsDmTs1` (63 param), `asFaUpdDmTs1` (63), `asFaDelDMTS1` (4)
- khoá phức hợp **`(ma_cty, ma_ts, ma_ts_tgng)`**

🐛 **2 wrapper bug đã fix**: `AsFaInsDmTs1` + `AsFaDelDMTS1` thiếu `pRet` output.

Verify `/simba/fa/vch/fadgts` → 200, 15 cột, 0 dòng, **chỉ nút Mới**, modal
`Thay đổi nguyên giá [Mới]` 28 label.
