# Task 559: SODMGIABAN — Port mới UI + CRUD Giá bán (hết BLOCKED)

- **API docs:** [api/559.md](../api/559.md) — CRUD SoDmGiaBan, khoá composite :: (2026-12-28)

## Nhóm: SO — giá bán (menu 06.90.29)

## Mục tiêu
Task 053 để **BLOCKED** vì bảng `SODMGIABAN` 0 dòng. Nhưng menu metadata đã có
route `so.dict.sodmgiaban` mà **chưa có component** → thiếu code. Đối chiếu ảnh
SimbaERP → port UI + CRUD.

## Trạng thái

- **Status:** DONE (2026-12-28) — `So\Dict\Sodmgiaban` mới + view; verify browser
  thật (200, 8 cột, 0 dòng, nút Đổi mã disabled theo DLL, modal Mới)
- **Kết thúc BLOCKED** của task 053
- **Ảnh đối chiếu:** `sodmgiaban-gia-ban.webp`

## 🔑 Ảnh SimbaERP vs Portal

| | SimbaERP (ảnh) | Portal cũ | Portal mới |
|---|---|---|---|
| Cột | **8 cột**: Ngày áp dụng, Mã hàng, Tên hàng, Giá, Ngày tạo, Người tạo, Ngày sửa cuối, Người sửa cuối | **không có component** | **8 cột đúng ảnh** |
| Nút | **Mới · Sửa · Xoá · Đổi mã(disabled) · In** (`cmdChgCode.Enabled=false`) | — | **Mới · Đổi mã(disabled) · In** + Sửa/Xoá mỗi dòng |
| Dữ liệu | 0 dòng | — | 0 dòng + thông báo rõ |

## 🔑 Bằng chứng DLL

`SODMGIABAN.dll/AsiaErp.UserInterface/frmSODMGIABAN.cs`:
```csharp
public class frmSODMGIABAN : frmDMComplexView
cmdChgCode.Enabled = false;   // nút Đổi mã bị disable
```
`frmSODMGIABANEdit : frmDMComplexEdit` bind `ma_nt`, `ngay_ad` (default
`DateTime.Now`), `gia_nt2`, `ma_vt`, `ten_vt`.

## 🔑 SP (`sysDAOInfo` table `SODMGIABAN`)

| SP | Param | Vai trò |
|---|---:|---|
| `asSOGetdmgiaban` | 1 (`@pMa_cty`) | đọc — `LEFT JOIN InDmVt` → **cty 001 = 0 dòng** |
| `asSOInsDMgiaban` | 7 (`pMa_cty, pMa_vt, pNgay_ad, pMa_nt, pGia_nt2, pLUser, pRet`) | thêm |
| `asSOUpddmgiaban` | 7 | sửa |
| `asSODeldmgiaban` | 5 (`pMa_cty, pMa_vt, pNgay_ad, pMa_nt, pRet`) | xoá |

Khoá phức hợp **`(ma_cty, ma_vt, ngay_ad, ma_nt)`**.
`sidmma` `MA_VT` có `sodmgiaban.ma_vt`, `PODmGiaMua.ma_vt`.

## Đã làm

1. `So\Dict\Sodmgiaban` mới — `openCreate/openEdit/save/confirmDelete/deleteItem`
2. View `so/dict/sodmgiaban.blade.php` — 8 cột + nút Mới/Đổi mã(disabled)/In
   + modal 4 field + xác nhận Xoá
3. Cập nhật task doc 053 (hết BLOCKED) + task doc 559 mới

## Bằng chứng verify browser thật (2026-12-28, cty 001)

```
/simba/so/dict/sodmgiaban → 200
  headers: Ngày áp dụng | Mã hàng | Tên hàng | Giá | Ngày tạo | Người tạo |
           Ngày sửa cuối | Người sửa cuối   (8 cột)
  rows: 0 (empty: "Không có giá bán nào (SODMGIABAN cty 001 = 0 dòng).")
  btns: [{Mới,enabled}, {Đổi mã,disabled=true}, {In,enabled}]
  bấm "Mới" → heading "Giá bán [Mới]", labels: Ngày áp dụng, Mã hàng,
    Mã ngoại tệ, Giá
```

## Ghi chú

- Chỉ verify **mở modal** — không ghi thật DB production.
- Nút **Đổi mã disabled** đúng DLL (`cmdChgCode.Enabled=false`) — đúng ảnh (icon xám).
