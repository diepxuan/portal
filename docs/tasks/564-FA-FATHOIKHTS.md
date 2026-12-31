# Task 564: FATHOIKHTS — Port mới Tạm ngừng khấu hao tài sản + CRUD + fix 2 wrapper (SHELL_ONLY → DONE)

- **API docs:** [api/564.md](../api/564.md) — CRUD FaThoiKHTS (asFaIns/Upd/DelDungKH), khoá :: (2026-12-28)

## Nhóm: FA — tạm ngừng khấu hao tài sản (menu 20.10.14)

## Mục tiêu
Task 133 để **SHELL_ONLY** — route `fa.config.thoikh` KHÔNG tồn tại, chưa có
component. Nay tạo mới `Fa\Vch\Fathoikhts` + view + CRUD.

## Trạng thái

- **Status:** DONE (2026-12-28) — `Fa\Vch\Fathoikhts` mới + view; verify browser
  thật (200, 9 cột, 0 dòng, **chỉ nút Mới**, modal Mới 4 label)

## 🔑 Bằng chứng DLL

`FAThoiKHTS.dll/.../frmFAThoiKHTS.cs`: `public class frmFAThoiKHTS : frmDMComplexView`
— **ẩn** `cmdChgCode`, `cmdPrint`, `cmdSearch`, `cboFilter`, `txtValue`, `lblTen`
→ chỉ **Mới · Sửa · Xoá** (KHÔNG Đổi mã / KHÔNG In / KHÔNG tìm kiếm).
`frmFAThoiKHTSEdit` bind `ma_ts, ten_ts, ngay_dung_kh, Ngay_kh_lai, Dien_giai`.

## 🔑 Ảnh/dữ liệu vs Portal

| | Portal cũ | Portal mới |
|---|---|---|
| Component | **không có** | `Fa\Vch\Fathoikhts` |
| Cột | — | **9 cột** (Mã TS, Tên tài sản, Ngày dụng KH, Ngày KH lại, Diễn giải, cdate, cuser, ldate, luser) |
| Nút | — | **Mới** (+ Sửa/Xoá mỗi dòng) — **KHÔNG In** (DLL ẩn `cmdPrint`) |
| Dữ liệu | — | 0 dòng + thông báo rõ |

## 🔑 SP (`sysDAOInfo` table **`FADUNGKH`**; `sysDictionaryComplexInfo` menuid 20.10.14 code_name **MA_THOIKHTS**)

| SP | Param | Vai trò |
|---|---:|---|
| `asFaGetDungKH` | 1 (`@pMa_cty`) | đọc — `fadungkh LEFT JOIN fadmts` → **cty 001 = 0 dòng** |
| `asFaInsDungKH` | 7 | thêm |
| `asFaUpdDungKH` | 7 (`pLUser`) | sửa |
| `asFaDelDungKH` | 4 (`pMa_cty, pMa_Ts, pNgay_dung_kh, pRet`) | xoá |
| `asFAUpdThoiKHTS` | 5 | SP khác (DLL DAO có `asFAChkThoiKHTS`) |

Khoá phức hợp **`(ma_cty, ma_ts, ngay_dung_kh)`**.

## 🐛 2 wrapper bug đã fix (laravel-simba)

| Wrapper | Bug | Fix |
|---|---|---|
| `AsFaGetDungKH` | truyền `pStruct` (SP chỉ có `@pMa_cty`) → SQL lỗi | bỏ `pStruct` |
| `AsFaDelDungKH` | `pRet` dạng input | đổi thành `['output'=>true]` |

## Đã làm

1. `Fa\Vch\Fathoikhts` mới — `openCreate/openEdit/save/confirmDelete/deleteItem`
2. View `fa/vch/fathoikhts.blade.php` — 9 cột + Mới + modal 4 field + xác nhận Xoá
3. Fix 2 wrapper `AsFaGetDungKH`/`AsFaDelDungKH`
4. Cập nhật task doc 133 (SHELL_ONLY→DONE) + task doc 564 mới

## Bằng chứng verify browser thật (2026-12-28, cty 001)

```
/simba/fa/vch/fathoikhts → 200
  headers: Mã TS | Tên tài sản | Ngày dụng KH | Ngày KH lại | Diễn giải |
           cdate | cuser | ldate | luser   (9 cột)
  rows: 0 (empty: "Không có tạm ngừng khấu hao nào (FADUNGKH cty 001 = 0 dòng).")
  btns: ["Mới"]   ← KHÔNG In / KHÔNG Đổi mã / KHÔNG tìm kiếm (đúng DLL)
  bấm "Mới" → heading "Tạm ngừng KH [Mới]", labels: Mã tài sản, Ngày dụng KH,
    Ngày KH lại, Diễn giải
```

## Ghi chú

- Chỉ verify **mở modal** — không ghi thật DB production.
- Ảnh: không có ảnh SimbaERP cho FAThoiKHTS → đối chiếu **DLL + SP + `sysDictionaryComplexInfo`**.
