# Task 563: FADGTS — Port mới Thay đổi nguyên giá TSCĐ + CRUD + fix 2 wrapper (SHELL_ONLY → DONE)

- **API docs:** [api/563.md](../api/563.md) — CRUD FaDgts (asFaIns/Upd/DelDMTS1), khoá :: (2026-12-28)

## Nhóm: FA — thay đổi nguyên giá TSCĐ (menu 20.10.05)

## Mục tiêu
Task 124 để **SHELL_ONLY** — route `fa.vch.dgts` KHÔNG tồn tại, chưa có component.
Đối chiếu DLL + SP (`sysDAOInfo` table `fadmts1`) → port component + view + CRUD,
fix wrapper thiếu `pRet`.

## Trạng thái

- **Status:** DONE (2026-12-28) — `Fa\Vch\Fadgts` mới + view; verify browser thật
  (200, 15 cột, 0 dòng, **chỉ nút Mới**, modal Mới 28 label)

## 🔑 Bằng chứng DLL

`FADGTS.dll/.../frmFADGTS.cs`: `public class frmFADGTS : frmDMComplexView` —
**ẩn** `cmdChgCode`, `cmdPrint`, `cmdSearch`, `cboFilter`, `txtValue`, `lblTen`
→ chỉ **Mới · Sửa · Xoá** (KHÔNG Đổi mã / KHÔNG In / KHÔNG tìm kiếm).
`frmFADGTSEdit : frmDMComplexEdit` bind 25+ field: `ma_ts, ten_ts, ma_ts_tgng,
dien_giai, tang_giam, so_ct, ngay_ct, ngay_tg, ma_ldtg, so_luong, ngay_bdkh,
ngay_gt_cl, st_kh, tl_kh, sua_kh, ng_gia_n1..4, t_ng_gia, kh_th_n1..4, t_kh_th`.

## 🔑 Ảnh/dữ liệu vs Portal

| | Portal cũ | Portal mới |
|---|---|---|
| Component | **không có** | `Fa\Vch\Fadgts` |
| Cột | — | **15 cột** (Mã TS, Tên tài sản, Mã đánh giá, Diễn giải, Tăng/Giảm, Lý do, Số CT, Ngày CT, Ngày TG, Số lượng, Tổng NG giá, cdate, cuser, ldate, luser) |
| Nút | — | **Mới** (+ Sửa/Xoá mỗi dòng) — **KHÔNG In** (DLL ẩn `cmdPrint`) |
| Dữ liệu | — | 0 dòng + thông báo rõ |

## 🔑 SP (`sysDAOInfo` table **`fadmts1`**; `sysDictionaryComplexInfo` menuid 20.10.05 code_name **MA_TS1**)

| SP | Param | Vai trò |
|---|---:|---|
| `asFaGetDMTS1` | 1 (`@pMa_cty`) | đọc — `FaDmTs1 f INNER JOIN fadmts f2` → **cty 001 = 0 dòng** |
| `asFaInsDmTs1` | 63 | thêm |
| `asFaUpdDmTs1` | 63 | sửa |
| `asFaDelDMTS1` | 4 (`pMa_cty, pMa_ts, pMa_ts_tgng, pRet`) | xoá |

Khoá phức hợp **`(ma_cty, ma_ts, ma_ts_tgng)`**.
`asFaCheckDgtsSauGiamTS` = chỉ SP Check duy nhất của DLL.

## 🐛 2 wrapper bug đã fix (laravel-simba)

| Wrapper | Bug | Fix |
|---|---|---|
| `AsFaInsDmTs1` | thiếu `pRet` output | thêm `pRet` output |
| `AsFaDelDMTS1` | thiếu `pRet` output | thêm `pRet` output |

## Đã làm

1. `Fa\Vch\Fadgts` mới — `openCreate/openEdit/save/confirmDelete/deleteItem`
2. View `fa/vch/fadgts.blade.php` — 15 cột + Mới + modal 28 field + xác nhận Xoá
3. Fix 2 wrapper `AsFaInsDmTs1`/`AsFaDelDMTS1`
4. Cập nhật task doc 124 (SHELL_ONLY→DONE) + task doc 563 mới

## Bằng chứng verify browser thật (2026-12-28, cty 001)

```
/simba/fa/vch/fadgts → 200
  headers: Mã TS | Tên tài sản | Mã đánh giá | Diễn giải | Tăng/Giảm | Lý do |
           Số CT | Ngày CT | Ngày TG | Số lượng | Tổng NG giá | cdate | cuser |
           ldate | luser   (15 cột)
  rows: 0 (empty: "Không có thay đổi nguyên giá nào (FaDmTs1 cty 001 = 0 dòng).")
  btns: ["Mới"]   ← KHÔNG In / KHÔNG Đổi mã / KHÔNG tìm kiếm (đúng DLL)
  bấm "Mới" → heading "Thay đổi nguyên giá [Mới]", 28 labels
```

## Ghi chú

- Chỉ verify **mở modal** — không ghi thật DB production.
- Ảnh: không có ảnh SimbaERP cho FADGTS → đối chiếu **DLL + SP + `sysDictionaryComplexInfo`**.
