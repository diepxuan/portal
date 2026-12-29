# Task 588: SOTaOut — Thêm màn hình **Mới / Xem-Xoá** cho Vào các hoá đơn GTGT đầu ra + fix 2 wrapper

## Nhóm: SO — vào các hoá đơn GTGT đầu ra (menu 06.10.35)

## Mục tiêu
Task 061 mới xem được danh sách (đọc trực tiếp `EXEC asGetTAOUT` bằng DB facade).
Ảnh SimbaERP `sotaout-vao-hoa-don-gtgt-dau-ra.webp` có **Mới · Sửa · Xoá · In**
+ form nhập → port **Mới + Xoá** (không có SP update trong DB).

## Trạng thái

- **Status:** DONE (2026-12-28) — `So\Vch\SotaoutEdit` (create/delete) +
- **API docs:** [api/061.md](../api/061.md) — Mới (POST asInsTAOUT) + Xoá (DELETE asDelTAOUT) + show (2026-12-28)
  nút Mới/In + cột Xem/Xoá; verify browser thật **3 route** 200

## 🔑 Ảnh SimbaERP (`sotaout-vao-hoa-don-gtgt-dau-ra.webp`)

Lưới: Ngày ct, Số ct, Số Serial, Tên KH, Địa chỉ, Mã số thuế, Tên hàng,
Tổng tiền NT, Tổng thuế NT, Mã nte, Tỷ giá, Tổng tiền.
Nút: **Mới · Sửa · Xoá · In** (dòng 42-72 hiển thị: 01/10/2022, HDBH0…,
Hạnh Hồ Xá / Hồ Xá, mua hàng xe 01593, 950.000, VND 1.00).

## 🔑 Bằng chứng DLL

`SOTaOut.dll/AsiaErp.UserInterface/frmSOTaOut.cs`:
`public class frmSOTaOut : frmDMView`:
- `lblTen`, `cboFilter`, `txtValue`, `cmdSearch` `.Visible = false` → **KHÔNG tìm kiếm**
- `((Control)base.cmdChgCode).Visible = false;` → **KHÔNG Đổi mã**
- `cmdAdd`, `cmdEdit`, `cmdDel`, `cmdPrint` **visible** → Mới/Sửa/Xoá/In

`frmSOTAOutEdit.cs` DataBinding: `ngay_ct, ngay_lct, so_ct, so_seri, ma_kh,
ten_kh, ma_so_thue, dia_chi, ma_vt, ten_vt, ma_nt, so_luong, gia, ty_gia, ma_thue,
thue_suat, t_tien_nt, t_tien, t_thue_nt, t_thue, tk_thue, tk_du, ma_bp, ma_hd,
ma_spct, ghi_chu, so_seri_mhd`. Label form: Ngày CT, Ngày lập CT, Số CT, Số Sêri,
Ký hiệu mẫu, Mã KH, Tên KH, Địa chỉ, Mã số thuế, Mã VT, Tên hàng, Ngoại tệ,
Tỷ giá, Mã thuế, Thuế suất (%), Tổng tiền NT, Tổng tiền, Tổng thuế, Tổng thuế NT,
TK thuế, TK đối ứng, Mã HĐ, Mã BP, Mã SPCT, Ghi chú, Đơn giá, Số lượng.
⚠️ `ValidData()`: Ngày CT > ngay_ks, năm = financial year, **TK đu & TK thuế
bắt buộc**.
`chkKsd.Visible = false` (ẩn checkbox KSD).

## 🔑 SP (`sysDAOInfo` table `TaOut`)

| SP | Param | Vai trò |
|---|---:|---|
| `asGetTAOUT` | 4 (`pMa_cty, pStt_rec, pStt_rec0, pStruct`) | đọc → **cty 001 = 84.955 dòng**, 81.032 `stt_rec` (84.929 SO3 + 26 PO5) |
| `asInsTAOUT` | **37** (`pMa_cty, pStt_rec, pStt_rec0, pMa_ct, pNgay_ct, pThang, pNam, pNgay_lct, pSo_ct, pSo_seri, pSo_seri_mhd, pMa_kh, pTen_kh, pDia_chi, pMa_so_thue, pMa_vt, pTen_vt, pSo_luong, pGia, pGia_nt, pMa_nt, pTy_gia, pT_tien, pT_tien_nt, pMa_thue, pThue_suat, pT_thue, pT_thue_nt, pTk_thue, pTk_du, pMa_spct, pMa_lo, pMa_bp, pMa_hd, pGhi_chu, pLUser, pRet`) | thêm |
| `asDelTAOUT` | 3 (`pMa_cty, pStt_rec, pRet`) | xoá **theo `stt_rec`** (`Delete TAOUT where Ma_cty=.. and Stt_rec=..`) |
| `asUpdTAOUT` | ❌ **KHÔNG TỒN TẠI** trong DB | → Portal chỉ hỗ trợ **Mới + Xoá** |

Bảng `TaOut` 36 cột: `ma_cty, stt_rec, stt_rec0, ma_ct, ngay_ct, thang, nam,
ma_thue, so_seri_mhd, ngay_lct, so_ct, so_seri, ma_kh, ten_kh, dia_chi,
ma_so_thue, ma_vt, ten_vt, so_luong, gia, gia_nt, ma_nt, ty_gia, t_tien,
t_tien_nt, thue_suat, t_thue, t_thue_nt, tk_thue, tk_du, ma_spct, ma_lo, ma_bp,
ma_hd, ghi_chu, tong_hop, cdate, cuser, ldate, luser`.

## Dữ liệu thật (cty 001)

**84.955 dòng**: `SO3 = 84.929`, `PO5 = 26`. Dòng đầu:
`stt_rec=001wPO50000000094000, ma_ct=PO5, ngay_ct=2022-12-25, thang=12, nam=2022,
so_ct=00005, ten_kh="Mai TB", ten_vt="tra lai", ma_nt=VND, ty_gia=1,
tk_thue=33311, tk_du=331, tong_hop=1`.

## 🐛 2 wrapper bug đã fix (laravel-simba) — `pRet` OUTPUT

| Wrapper | Bug | Fix |
|---|---|---|
| `AsInsTAOUT` | `pRet` dạng input (`?? null`) | đổi thành output |
| `AsDelTAOUT` | thiếu `pRet` output | thêm `pRet` output |

## Đã làm

1. `So\Vch\SotaoutEdit` — component create/delete:
   - `mount(?string $id)`: create → mặc định ngày/tháng/năm hiện tại; edit →
     `asGetTAOUT` nạp bản ghi theo `stt_rec`
   - `recalcTotals`: tiền = SL × giá, thuế = tiền × thuế suất / 100, quy đổi NT
     theo tỷ giá
   - `submit`: `AsInsTAOUT` (37 param)
   - `deleteRecord`: `AsDelTAOUT` theo `stt_rec` → quay lại list
   - 30 field header
2. View `so/vch/sotaout-edit.blade.php` — 30 field + Nhận (create) / Xoá (edit)
3. View `so/vch/sotaout.blade.php` — thêm **Mới** (link create) + **In** + cột
   `Xem/Xoá`; colspan 8→9
4. Cập nhật task doc 061 + task doc 588 mới

## Bằng chứng verify browser thật (2026-12-28, cty 001) — **3 route**

```
/simba/so/vch/sotaout                            → 200
  headers: # | Số CT | Ngày CT | Số seri | Mã KH | Tên khách hàng | Tổng tiền | Tổng thuế
  rows: 500 (cap), btns: ["Mới","In","Xem/Xoá",...]
/simba/so/vch/sotaout/create                     → 200
  heading: "Thêm hoá đơn GTGT đầu ra"
  labels: Ngày CT, Ngày lập CT, Số CT, Số Sêri, Ký hiệu mẫu, Mã KH, Tên KH,
          Địa chỉ, Mã số thuế, Mã VT, Tên hàng, Mã nte
/simba/so/vch/sotaout/001wPO50000000094000/edit  → 200
  heading: "Xem hoá đơn GTGT đầu ra"
  values: 2022-12-25 | 2022-12-25 | 00005 | | | | Mai TB | | | 
  btns: ["Xoá","Huỷ bỏ"]
```

## Ghi chú

- **Không ghi thật DB production** — chỉ mở form create/edit, không bấm Nhận/Xoá.
- ⚠️ **`asUpdTAOUT` không tồn tại** → màn hình "Sửa" của SimbaERP sửa DataTable rồi
  gọi Insert/Delete. Portal chỉ làm **Mới + Xoá**; chức năng "Sửa" (nếu Sếp cần)
  phải làm bằng pattern delete+insert (ghi nhận task sau).
- Còn thiếu so với ảnh: lưới riêng dạng bảng phẳng (ảnh là bảng nhiều dòng KH với
  cột "Số Serial / Tên KH / Địa chỉ / Mã số thuế / Tên hàng / Tổng tiền NT /
  Tổng thuế NT / Mã nte / Tỷ giá / Tổng tiền") — Portal hiện có 8 cột.
- `TaOut` có 84.955 dòng → list cap 500 dòng (task 061).
