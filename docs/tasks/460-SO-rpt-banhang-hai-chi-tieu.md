# Task 460: SO — Báo cáo bán hàng theo hai chỉ tiêu (SORptBCPT06)

## Nhóm: SO (báo cáo)

## Mục tiêu
Port báo cáo **Báo cáo bán hàng theo hai chỉ tiêu** (DLL `SORptBCPT06.dll`).

## Trạng thái

- **Status:** DONE (2026-12-21) — component `So\Rpt\Sorptbcpt06`
- **API docs:** [api/460.md](../api/460.md) — READ-ONLY báo cáo (2026-12-12)
- **Nguồn phát hiện:** rà `sysMenu` active=1 có route metadata nhưng chưa có component
- **DLL:** `SORptBCPT06.dll`
- **SP:** `asSORptBCPT06` (25 params)

## Menu (1 menu active)

| Menu | Route | Tên báo cáo |
|---|---|---|
| `06.20.26` | `so.rpt.sorptbcpt06` | Báo cáo bán hàng theo hai chỉ tiêu |

## Bằng chứng verify browser thật (2026-12-21)

- HTTP **200**, component `catalog::so.rpt.sorptbcpt06`
- bấm "Thực hiện" → **505 dòng / 10 cột**
- dòng đầu: `1HIENNT | Hiền chợ NT | 17 | 10 484 629 | 2 615 000`

### SP

`asSORptBCPT06` (25 tham số) — trả **7.205 dòng** khi gọi trực tiếp (đã kiểm chứng),
component hiển thị **505 dòng** (đã nhóm/lọc theo group/detail).

### Cột

`ma_cty, bold, has_sysmsg, ma_group, ten_group, ma_detail, ten_detail, dvt,
so_luong, tien_nt2, tien2, tien_ck, tien_ck_nt, ck_ds, ck_ds_nt, tien_sck,
tien_sck_nt, tien_von_nt, tien_von`

## Ghi chú

- Bộ lọc: kỳ báo cáo, mã KH, nhóm KH, mã VT, nhóm VT, mã kho, mã HĐ, mã NT,
  group/detail.
- `sysReportInfo`: 06.20.26 → `asSORptBCPT06` (mau 01, rpt SOBCPT061.rpt).

---

## Rà soát ảnh SimbaERP + sửa bug (2026-12-27)

### Ảnh SimbaERP đối chiếu

Ảnh `sorptbcpt06-ban-hang-hai-chi-tieu-loc.webp`:
Mẫu báo cáo `1. Báo cáo bán hàng theo hai chỉ tiêu`
| Tiêu đề `BÁO CÁO BÁN HÀNG THEO HAI CHỈ TIÊU`
| Kỳ báo cáo (tháng 12 + 01/12–31/12/2026)
| **Nhóm theo** (`Khách hàng`) + **Chi tiết theo** (`Vật tư`)
| **Mã khách hàng** | **P.loại KH 1/2/3** | **Mã hợp đồng** | **Nhóm hợp đồng**
| **Mã HTTT** | **Mã kho** | **Mã bộ phận** | **Mã NVKD** | **Mã vật tư** | **Nhóm vật tư**
| **Trừ** ☑ **Hàng bán trả lại** | **Mã ngoại tệ** + radio VND/Ngoại tệ.

### 🔑 5 BUG ĐÃ SỬA

| # | Bug | Chi tiết |
|---:|---|---|
| 1 | **4 checkbox đều `''`** | form gốc **cả 4 đều `Checked = true`** (`ChkHang_ban`, `ChkKhuyen_mai`, `ChkTra_ck`, `ChkTra_lai`) → phải **`'1'`**; 3 cái `Visible=false` (chỉ `ChkTra_lai` hiện trên ảnh) |
| 2 | **`pGroup = ''`** | phải **`'Ma_KH'`** (ảnh `Khách hàng`, form gốc `cboNhom_Theo.SelectedIndex = 0`) |
| 3 | **`pDetail = ''`** | phải **`'Ma_VT'`** (ảnh `Vật tư`, form gốc `cboChi_Tiet_Theo.SelectedIndex = 0`) |
| 4 | **`pNgay1/2 = null`** → SP **0 dòng** | → `string = ''` + `component.timer` + `syncTimer()` |
| 5 | **thiếu Mẫu báo cáo / Tiêu đề (chữ HOA) / radio / checkbox Trừ / 6 field** | xem bảng UI bên dưới |

**Đã sửa:** `pMau`=`01`, `pTieu_de`=`BÁO CÁO BÁN HÀNG THEO HAI CHỈ TIÊU` (chữ HOA),
`pLoaiNt` radio, filter 9 ô → **21 field**.

### 🔑 `@pGroup` — 6 lựa chọn (form gốc `cboNhom_Theo`)

| Key | Nhãn ảnh |
|---|---|
| **`Ma_KH`** | Khách hàng (mặc định) |
| `MA_BP` | Bộ phận |
| `Ma_HD` | Hợp đồng |
| `Ma_HTTT` | Hình thức thanh toán |
| `MA_NVKD` | Nhân viên kinh doanh |
| `MA_VT` | Vật tư |

### 🔑 `@pDetail` — 6 lựa chọn (form gốc `cboChi_Tiet_Theo`)

| Key | Nhãn |
|---|---|
| **`Ma_VT`** | Vật tư (mặc định) |
| `Ma_KH` | Khách hàng |
| `MA_BP` | Bộ phận |
| `MA_HD` | Hợp đồng |
| `MA_HTTT` | HTTT |
| `MA_NVKD` | NVKD |

_Chú ý_: thứ tự Items khác nhau giữa 2 combo (Nhóm: KH→BP→HĐ→HTTT→NVKD→VT;
Chi tiết: VT→KH→BP→HĐ→HTTT→NVKD) — giữ đúng bản gốc.

### Tham số SP — 26/26

`@pMa_cty, @pNgay1, @pNgay2, @pMa_kh, @pMa_nhkh, @pMa_plkh1/2/3, @pMa_Bp,
@pMa_nvkd, @pMa_hd, @pMa_nhhd, @pMa_plvt1/2/3, @pMa_HTTT, @pMa_kho, @pMa_vt,
@pMa_nhvt, @pHang_ban, @pkhuyen_mai, @pTra_ck, @pTra_lai, @pMa_NT, @pGroup,
@pDetail` = `LoadData()`.

### Dữ liệu thật (cty 001, kỳ 2026-12)

| Payload | Số dòng / cột |
|---|---:|
| `pGroup='' pDetail=''` | 519 / 19 |
| **`pGroup='Ma_KH' pDetail='Ma_VT'`** | **519 / 19** |
| 4 checkbox = 1 | 519 |
| `pTra_lai=1` only | 519 |
| `pNgay = null` | **0** |

### Giao diện theo ảnh (21 field)

Mẫu báo cáo · Tiêu đề `BÁO CÁO BÁN HÀNG THEO HAI CHỈ TIÊU` · Kỳ báo cáo
(`component.timer`) · **Nhóm theo** (6) + **Chi tiết theo** (6) ·
**Mã khách hàng** · **P.loại KH 1/2/3** · **Mã hợp đồng** · **Nhóm hợp đồng** ·
**Mã HTTT** · **Mã kho** · **Mã bộ phận** · **Mã NVKD** · **Mã vật tư** ·
**Nhóm vật tư** · **Trừ** ☑ **Hàng bán trả lại** · **Mã ngoại tệ** + radio
VND/Ngoại tệ

→ Trước đây 9 ô; thiếu Mẫu báo cáo / Tiêu đề / timer / Nhóm theo / Chi tiết theo /
6 field; `Nhóm / Chi tiết` là 2 textinput thay vì combo.

### Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/so/rpt/sorptbcpt06 → 200
labels: 22 label khớp ảnh
default: pGroup=Ma_KH, pDetail=Ma_VT, pTra_lai=1, pHang_ban=1, pMa_NT=''
submit kỳ 2026-12 → "519 dòng dữ liệu", errorMessage=null, KHÔNG 500
```

### Ghi chú

- `pMa_NT` mặc định `''` — SP trả 519 dòng ngay cả khi trống.
- 3 checkbox ẩn (`pHang_ban`, `pkhuyen_mai`, `pTra_ck`) vẫn gửi payload = `1`
  (form gốc `Checked = true`).
