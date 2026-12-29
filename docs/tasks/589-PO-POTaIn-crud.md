# Task 589: POTaIn — Thêm màn hình **Mới / Xem-Xoá** cho Vào các hoá đơn GTGT đầu vào + fix 2 wrapper

## Nhóm: PO — vào các hoá đơn GTGT đầu vào (menu 10.10.53)

## Mục tiêu
Task 079 mới xem được danh sách (đọc trực tiếp bảng `Tain` vì `asGetTain` bắt buộc
`stt_rec`). DLL `POTAIN` cho phép **Mới · Sửa · Xoá** (ẩn Đổi mã + tìm kiếm) → port
**Mới + Xem/Xoá** (không có SP update trong DB).

## Trạng thái

- **Status:** DONE (2026-12-28) — `Po\Vch\PotainEdit` (create/delete) +
- **API docs:** [api/079.md](../api/079.md) — Mới (POST asInsTaIn) + Xoá (DELETE asDelTain) + show (2026-12-28)
  nút Mới/In + cột Xem/Xoá; verify browser thật **3 route** 200

## 🔑 Bằng chứng DLL

`POTAIN.dll/AsiaErp.UserInterface/frmPOTaIn.cs`:
`public class frmPOTaIn : frmDMComplexView`:
- `txtValue`, `cboFilter`, `lblTen`, `cmdSearch` `.Visible = false` → **KHÔNG tìm kiếm**
- `((Control)cmdChgCode).Visible = false;` → **KHÔNG Đổi mã**
- `cmdAdd`, `cmdEdit`, `cmdDel` **visible** → Mới/Sửa/Xoá

`frmPOTAINEdit` DataBinding: `ngay_ct, ngay_ct0, so_ct, so_ct0, so_seri0, mau_bc,
ma_kh, ten_kh, ma_so_thue, dia_chi, ma_vt, ten_vt, so_luong, ...`;
`chkKsd.Visible = false`.
`InitOtherAfterLoadData`: `ma_ct.DefaultValue = MyMenuInfo.par1` (PO3),
`stt_rec0.DefaultValue = ''`.

## 🔑 SP (`sysDAOInfo` table `Tain`)

| SP | Param | Vai trò |
|---|---:|---|
| `asGetTain` | 2 (`@pMa_cty, @pStt_rec`) | đọc — **bắt buộc `stt_rec`** (trống = 0 dòng) → form sửa dùng SP gốc |
| `asInsTaIn` | **42** (`pMa_cty, pStt_rec, pStt_rec0, pMa_ct, pMa_bp, pNgay_ct, pSo_seri_mhd, pNgay_ct0, pSo_ct, pSo_ct0, pSo_seri0, pMau_bc, pMa_kh, pTen_kh, pDia_chi, pMa_so_thue, pMa_vt, pTen_vt, pSo_luong, pGia_nt, pTien_hang_nt, pThue_nk_nt, pThue_ttdb_nt, pT_tien_nt, pThue_suat, pT_thue_nt, pMa_nt, pTy_gia, pGia, pTien_hang, pThue_nk, pThue_ttdb, pT_tien, pT_thue, pTk_thue_no, pTk_du, pGhi_chu, pMa_spct, pMa_lo, pVAT_NK, pStt_rec_pc, pRet`) | thêm |
| `asDelTain` | 3 (`pMa_cty, pStt_rec, pRet`) | xoá theo `stt_rec` |
| `asUpdTAin` | ❌ **KHÔNG có SP update** (DB chỉ có `asGetTain`/`asInsTaIn`/`asDelTain`/`asDelTAIN`) | → chỉ **Mới + Xem/Xoá** |

Bảng `Tain` 42 cột; **cty 001 = 79 dòng** (PO3 79).
Dòng mới nhất: `stt_rec=001wPO30000000708748, ma_ct=PO3, so_ct=HDMH00134,
so_ct0=26E737, ngay_ct0=2026-04-11, ma_kh=CCEVERON, ten_kh=Everon,
dia_chi="Da Nang", t_tien=7.755.919, thue_suat=8, t_thue=620.474,
tk_thue_no=1331, tk_du=331, ma_nt=VND, ty_gia=1`.

## 🐛 2 wrapper bug đã fix (laravel-simba) — `pRet` OUTPUT

| Wrapper | Bug | Fix |
|---|---|---|
| `AsInsTaIn` | `pRet` dạng input (`?? null`) | đổi thành output |
| `AsDelTain` | thiếu `pRet` output | thêm `pRet` output |

## Đã làm

1. `Po\Vch\PotainEdit` — component create/delete:
   - `mount(?string $id)`: create → mặc định ngày hiện tại; edit → `asGetTain`
     theo `stt_rec` (SP gốc)
   - `recalcTotals`: tiền hàng = SL × giá, quy đổi NT, tổng tiền + thuế
   - `submit`: `AsInsTaIn` (42 param)
   - `deleteRecord`: `AsDelTain` → quay lại list
   - 43 field header
2. View `po/vch/potain-edit.blade.php` — 43 field + Nhận/xoá
3. View `po/vch/potain.blade.php` — thêm **Mới** (link create) + **In** + cột
   Xem/Xoá; colspan 10→11
4. Cập nhật task doc 079 + task doc 589 mới

## Bằng chứng verify browser thật (2026-12-28, cty 001) — **3 route**

```
/simba/po/vch/potain                            → 200
  headers: # | Số CT | Số HĐ | Ngày CT | Mã KH | Tên khách hàng | Diễn giải |
           Thuế suất | Tổng tiền | Tổng thuế   (10 cột = 9 ảnh + #/Thao tác)
  rows: 79, btns: ["Mới","In","Xem/Xoá",...]
/simba/po/vch/potain/create                     → 200
  heading: "Thêm hoá đơn GTGT đầu vào"
  labels: Ngày CT, Ngày HĐ, Số CT, Số HĐ, Ký hiệu mẫu, Số seri HĐ, Mẫu báo cáo,
          Mã KH, Tên KH, Địa chỉ, Mã số thuế, Mã VT, Tên VT, Số lượng
/simba/po/vch/potain/001wPO30000000708748/edit  → 200
  heading: "Xem hoá đơn GTGT đầu vào"
  values: 2026-04-11 | 2026-04-11 | HDMH00134 | 26E737 | | | 1 | CCEVERON |
          Everon | Da Nang
  btns: ["Xoá","Huỷ bỏ"]
```

## Ghi chú

- **Không ghi thật DB production** — chỉ mở form create/edit, không bấm Nhận/Xoá.
- ⚠️ **Không có SP update** → màn "Sửa" của SimbaERP sửa DataTable rồi gọi
  Insert/Delete. Portal chỉ làm **Mới + Xem/Xoá**.
- `Tain` có 79 dòng cty 001 (PO3); task 079 ghi 79 dòng cùng.
