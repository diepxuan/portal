# Task 562: FAGIAMTS — Port mới Khai báo giảm tài sản cố định + CRUD + fix 3 wrapper (SHELL_ONLY → DONE)

- **API docs:** [api/562.md](../api/562.md) — CRUD FaGiamTS (không có Ins; dùng asFAUpdGiamTS) (2026-12-28)

## Nhóm: FA — giảm tài sản cố định (menu 20.10.11)

## Mục tiêu
Task 134 để **SHELL_ONLY** — route `fa.vch.fagiamts` KHÔNG tồn tại, chưa có
component. Đối chiếu DLL + SP → port component + view + CRUD, fix wrapper thiếu
`pRet`.

## Trạng thái

- **Status:** DONE (2026-12-28) — `Fa\Vch\Fagiamts` mới + view; verify browser
  thật (200, 9 cột + Thao tác, 0 dòng, modal Mới 7 label)
- **Ảnh:** không có ảnh SimbaERP cho FAGiamTS → đối chiếu **DLL + SP + doc**

## 🔑 Bằng chứng DLL

`FAGiamTS.dll/.../frmFAGiamTS.cs`: `public class frmFAGiamTS : frmDMView` —
**KHÔNG ẩn nút nào** (cmdAdd/cmdEdit/cmdDel/cmdChgCode/cmdPrint/cmdSearch đều
visible) → **Mới/Sửa/Xoá/Đổi mã/In**.
`frmFAGiamTSEdit : frmDMEdit` bind `ma_ts, ten_ts, t_ng_gia, so_ct_giam,
ngay_ct_giam, ngay_giam, ma_giam_ts` (`so_luong` lấy từ TS gốc).

## 🔑 SP (từ DLL DAO + `OBJECT_DEFINITION`; **`sysDAOInfo` không có bảng FAGiamTS** — khai báo trên `FadmTs`)

| SP | Param | Vai trò |
|---|---:|---|
| `asFAGetGiamTS` | 2 (`@pMa_cty, @pMa_ts`) | đọc — `Select ... from FadmTs where ma_giam_ts <> ''` → **cty 001 = 0 dòng** (cty 002 có 1 TS nhưng `ma_giam_ts=''`) |
| `asFAUpdGiamTS` | 9 (`pMa_cty, pMa_ts, pMa_Giam_Ts, pNgay_Giam, pSo_Luong, pSo_ct_giam, pNgay_ct_giam, pUser, pRet`) | **upd-only** — DLL **không có SP Ins**; siết `FadmTs` + `FadmTs1` |
| `asFADelGiamTS` | 4 (`pMa_cty, pMa_ts, pUser, pRet`) | xoá |
| `asFAChkGiamTs` | 5 (`pMa_cty, pMa_ts, pMoi_Sua, pNgay_giam, pRet`) | kiểm tra nghiệp vụ |

`sidmma` `MA_TS` → `fadmlk.ma_ts`, `fadmts.ma_ts`, `fadmts1.ma_ts`.

## 🐛 3 wrapper bug đã fix (laravel-simba)

| Wrapper | Bug | Fix |
|---|---|---|
| `AsFAUpdGiamTS` | thiếu `pRet` output | thêm `pRet` output |
| `AsFADelGiamTS` | thiếu `pRet` output | thêm `pRet` output |
| `AsFAChkGiamTs` | thiếu `pRet` output | thêm `pRet` output |

## Đã làm

1. `Fa\Vch\Fagiamts` mới — `openCreate/openEdit/save/confirmDelete/deleteItem`
   (save dùng `asFAUpdGiamTS` vì DLL không có Ins)
2. View `fa/vch/fagiamts.blade.php` — 9 cột + Mới/In + modal 7 field + xác nhận Xoá
3. Fix 3 wrapper `AsFA*GiamTS` trong `laravel-simba`
4. Cập nhật task doc 134 (SHELL_ONLY→DONE) + task doc 562 mới

## Bằng chứng verify browser thật (2026-12-28, cty 001)

```
/simba/fa/vch/fagiamts → 200
  headers: Mã TS | Tên tài sản | Tổng NG giá | Số CT | Ngày CT | Ngày giảm |
           Mã lý do | Số lượng | Người sửa   (9 cột; chưa tính cột thao tác #)
  rows: 0 (empty: "Không có tài sản giảm nào (FadmTs.ma_giam_ts <> '' — cty 001 = 0 dòng).")
  btns: ["Mới","In"]
  bấm "Mới" → heading "Giảm tài sản [Mới]", labels: Mã tài sản, Tên tài sản,
    Số chứng từ, Ngày chứng từ, Ngày giảm, Lý do giảm, Số lượng
```

## Ghi chú

- Chỉ verify **mở modal** — không ghi thật DB production.
- **KHÔNG có SP Ins** — đúng DLL (chỉ Update).
