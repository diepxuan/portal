# Task 201: SO - Bảng kê chứng từ bán hàng 01

- **API docs:** [api/201.md](../api/201.md) — READ-ONLY bảng kê CT bán hàng BK01 (2026-12-28)

## Nhóm: SO (Sales Order - Đơn hàng bán)

## Mục tiêu

Chuyển đổi chức năng bảng kê chứng từ bán hàng (BK01) từ .NET sang PHP Laravel, đạt kết quả tương đương `SORptBK01`.

## Chi tiết

- **DLL:** SORptBK01.dll
- **Chức năng:** Bảng kê chứng từ bán hàng (Sale Voucher Register)
- **Loại:** Report (RPT)
- **Assembly Title:** Asia Enterprise
- **Version:** 14.1.0.0
- **Namespace:** `AsiaErp.UserInterface`
- **Company:** Asia Software Development JSC
- **Mã CT:** SO (tất cả loại chứng từ SO)

## Tài liệu tham khảo

- `simba-docs/asia/so/reports/SORptBK01.md`
- `simba-docs/decompiled/asia/SORptBK01.dll/AsiaErp.UserInterface/frmSORptBK01.cs`

---

## Cấu trúc dữ liệu

### Dữ liệu master-detail (2 DataGridView)

#### Bảng PH (Phiếu - Master)

| Trường | Kiểu | Mô tả |
|--------|------|-------|
| `stt_rec` | varchar | Số thứ tự record |
| `ma_ct` | varchar | Loại chứng từ (SO1-SO5) — nguồn `asSIGetDmSo_ct` (MA_CT/TEN_CT) |
| `ngay_ct` | datetime | Ngày chứng từ |
| `so_ct` | varchar | Số chứng từ |
| `ma_kh` | varchar | Mã khách hàng |
| `ten_kh` | nvarchar | Tên khách hàng |
| `tien_nt2` | decimal | Tổng tiền NT |
| `tien2` | decimal | Tổng tiền VND |
| `thue_gtgt_nt` | decimal | Tổng thuế NT |
| `thue_gtgt` | decimal | Tổng thuế VND |
| `tt_nt` | decimal | Tổng thanh toán NT |
| `tt` | decimal | Tổng thanh toán VND |

#### Bảng CT (Chi tiết - Detail)

| Trường | Kiểu | Mô tả |
|--------|------|-------|
| `stt_rec` | varchar | Số thứ tự record (FK) |
| `stt_rec0` | varchar | Số thứ tự chi tiết |
| `ma_vt` | varchar | Mã vật tư |
| `ten_vt` | nvarchar | Tên vật tư |
| `dvt` | nvarchar | Đơn vị tính |
| `ma_kho` | varchar | Mã kho |
| `so_luong` | decimal | Số lượng |
| `gia_nt2` | decimal | Giá NT |
| `gia2` | decimal | Giá VND |
| `tien_nt2` | decimal | Tiền NT |
| `tien2` | decimal | Tiền VND |
| `thue_gtgt_nt` | decimal | Thuế NT |
| `thue_gtgt` | decimal | Thuế VND |
| `tt_nt` | decimal | Thanh toán NT |
| `tt` | decimal | Thanh toán VND |
| `ma_nvkd` | varchar | Mã nhân viên kinh doanh |

### Quan hệ bảng

| Bảng | Mô tả | Relationship |
|------|-------|---------------|
| `PH` (SO1-SO5) | Các phiếu bán hàng | PK `stt_rec` |
| `CT` (SO2-SO4) | Chi tiết bán hàng | FK `stt_rec` |
| `DMKH` | Khách hàng | FK `ma_kh` |
| `DMVT` | Vật tư | FK `ma_vt` |
| `DMKHO` | Kho | FK `ma_kho` |
| `DMNHKH` | Nhóm khách hàng | Lookup |
| `DMPLVT` | Phân loại vật tư | Lookup |

---

## Form classes

### frmSORptBK01 (Form báo cáo chính)

- **Kế thừa:** frmReport2DGV
- **Chức năng:** Hiển thị bảng kê 2 DataGridView: phiếu (`ph`) và chi tiết (`ct`)

#### TabFilter

| Control | Type | Mô tả |
|---------|------|-------|
| `cboMau_bc` | ComboBox | Chọn mẫu báo cáo |
| `cboKyBc` | ComboBox | Chọn kỳ báo cáo |
| `txtNgay1` | AsMaskedTextBox | Ngày bắt đầu |
| `txtNgay2` | AsMaskedTextBox | Ngày kết thúc |
| `txtTieu_De` | TextBox | Tiêu đề báo cáo |
| `txtSo_ct1` | TextBox | Số chứng từ từ |
| `txtSo_ct2` | TextBox | Số chứng từ đến |
| `cboLoaiPhieu` | AsComboBox | Loại phiếu (SO1-SO5) |
| `cboTrang_Thai` | AsComboBox | Trạng thái |
| `txtMa_kh` | AsTextBox | Mã khách hàng |
| `txtMa_Nhkh` | AsTextBox | Nhóm khách hàng |
| `txtMa_Plkh1` | AsTextBox | Phân loại KH 1 |
| `txtMa_Plkh2` | AsTextBox | Phân loại KH 2 |
| `txtMa_Plkh3` | AsTextBox | Phân loại KH 3 |
| `txtMa_hd` | AsTextBox | Mã hợp đồng |
| `txtMa_nhhd` | AsTextBox | Nhóm hợp đồng |
| `txtMa_vt` | AsTextBox | Mã vật tư |
| `txtMa_nhvt` | AsTextBox | Nhóm vật tư |
| `txtMa_plvt1` | AsTextBox | Phân loại VT 1 |
| `txtMa_plvt2` | AsTextBox | Phân loại VT 2 |
| `txtMa_plvt3` | AsTextBox | Phân loại VT 3 |
| `txtMa_kho` | AsTextBox | Mã kho |
| `txtMa_bp` | AsTextBox | Mã bộ phận |
| `txtMa_nvkd` | AsTextBox | Mã nhân viên kinh doanh |
| `txtMA_HTTT` | AsTextBox | Hình thức thanh toán |
| `txtMA_DKTT` | AsTextBox | Điều khoản thanh toán |
| `txtMa_vitri` | AsTextBox | Mã vị trí |
| `txtMaLo` | AsTextBox | Mã lô |
| `txtMa_spct` | AsTextBox | Mã sản phẩm chi tiết |
| `txtMa_Nt` | AsTextBox | Mã ngoại tệ |
| `optVND` | RadioButton | Tiền VND |
| `optNt` | RadioButton | Tiền ngoại tệ |
| `crvReportViewer` | CrystalReportViewer | Viewer báo cáo |

#### Label hiển thị tên (AutoLookup)

| Label | Mô tả |
|-------|-------|
| `lblTen_KH` | Tên khách hàng |
| `lblTen_nhkh` | Tên nhóm khách hàng |
| `lblTen_lkh1-lkh3` | Tên phân loại KH |
| `lblTen_vt` | Tên vật tư |
| `lblTen_Nhvt` | Tên nhóm vật tư |
| `lblTen_plvt1-plvt3` | Tên phân loại VT |
| `lblTen_kho` | Tên kho |
| `lblTen_bp` | Tên bộ phận |
| `lblTen_nvkd` | Tên nhân viên KD |
| `lblTenHTTT` | Tên HTTT |
| `lblTen_TT` | Tên điều khoản TT |
| `lblTen_lo` | Tên lô |
| `lblTen_spct` | Tên sản phẩm CT |

#### DataGridViews

| Control | Mô tả |
|---------|-------|
| `dgvBCPh` | Grid hiển thị danh sách phiếu |
| `dgvBCCt` | Grid hiển thị chi tiết (lọc theo phiếu) |

### Layout Grid

```
SplitContainer (scGrid)
├── dgvBCPh (trên) - Danh sách phiếu
└── dgvBCCt (dưới) - Chi tiết phiếu được chọn
```

---

## Business Logic

### InitOtherComponents()

```csharp
ArrayList arrayList = new ArrayList();
arrayList.Add(CompanyInformations.CompanyID);
arrayList.Add(MyMenuInfo.moduleid);
arrayList.Add("0");  // Không lọc theo loại CT
arrayList.Add(SystemInformations.CurrentCultureName);

ArrayList arrayList2 = CBO<lstVoucherInfo>.FillCollection(
    Commons.GetDataReader("asSIGetDmSo_ct", arrayList.ToArray()));
arrayList2.Add(new lstVoucherInfo("", "Tất cả")); // Thêm option "Tất cả"
cboLoaiPhieu.DataSource = arrayList2;
```

### LoadData()

```csharp
DataSet dataSet = MyController.GetDataSet(arrayList.ToArray());

// Set nguồn cho 2 grid
set_MyDGVPhSource(isSet2Print: true, dataSet.Tables[1]);  // Phiếu
set_MyDGVCtSource(isSet2Print: true, dataSet.Tables[0]);  // Chi tiết
```

### dgvBCPh_RowEnter()

Lọc chi tiết theo phiếu được chọn:

```csharp
((DataTable)dgvBCCt.DataSource).DefaultView.RowFilter =
    "stt_rec='" + ((DataTable)dgvBCPh.DataSource).DefaultView[e.RowIndex]["stt_rec"].ToString() + "'";
```

### GetFilterTitle()

Xây dựng chuỗi tiêu đề lọc từ các điều kiện đã chọn.

### Lọc theo loại phiếu

- Tất cả chứng từ SO1, SO2, SO3, SO4, SO5
- Hoặc chỉ một loại cụ thể

---

## Mapping PHP (path theo route /simba/so/rpt/sorptbk01)

### 1. Stored Procedure

- File: `diepxuan/laravel-simba/src/StoredProcedures/AsSORptBK01.php`
- SP: `asSORptBK01` (sysReportInfo spname, report `SOBK013.rpt` / `SOBK014.rpt` / `SOBK011.rpt`)
- `callWithDataSets()` đọc và trả về 2 result sets: `ct` (Tables[0]) và `ph` (Tables[1]).
- 28 tham số lấy từ `frmSORptBK01.LoadData()` trong simba-docs/decompiled.

### 2. Livewire Component

- File: `diepxuan/laravel-catalog/src/Http/Livewire/So/Rpt/Sorptbk01.php`
- Namespace: `Diepxuan\Catalog\Http\Livewire\So\Rpt`
- Component hiển thị master-detail: `phieuRows`, `chiTietRows`, `chiTietFiltered`.
- Filter controls: ngày, loại phiếu (`asSIGetDmSo_ct`), trạng thái, số CT, KH, nhóm/phân loại KH, HD, nhóm HD, VT, nhóm/phân loại VT, kho, vị trí, lô, HTTT, DKTT, bộ phận, NVKD, SPCT, ngoại tệ.

### 3. View

- File: `diepxuan/laravel-catalog/resources/views/so/rpt/sorptbk01.blade.php`
- Blade path: `catalog::so.rpt.sorptbk01`
- Layout theo DESIGN.md và pattern task 008/359/370: `x-nav-tabs`, table wrapper `rounded-lg border border-gray-200 bg-white shadow-sm`.

### 4. Routes

```php
// diepxuan/laravel-catalog/routes/web.php
['uri' => 'so/rpt/sorptbk01', 'name' => 'so.rpt.sorptbk01', 'module' => 'so', 'kind' => 'rpt', 'slug' => 'sorptbk01', 'component' => Sorptbk01::class],
['uri' => 'so/rpt/sorptbk01062002', 'name' => 'so.rpt.sorptbk01062002', 'module' => 'so', 'kind' => 'rpt', 'slug' => 'sorptbk01062002', 'component' => Sorptbk01::class],
```

URL thực tế:
- `http://portal.diepxuan.corp/simba/so/rpt/sorptbk01`
- `http://portal.diepxuan.corp/simba/so/rpt/sorptbk01062002`

## Dependencies

| Loại | Package | File | Ghi chú |
|------|---------|------|---------|
| SP | laravel-simba | AsSORptBK01.php | asSORptBK01, 2 result sets ct/ph |
| Component | laravel-catalog | Http/Livewire/So/Rpt/Sorptbk01.php | Master-detail report |
| View | laravel-catalog | resources/views/so/rpt/sorptbk01.blade.php | Filter + phiếu/chi tiết grids |
| Lookup | laravel-simba | AsSIGetDmSo_ct.php | Danh mục loại chứng từ SO |

---

## Progress Checklist

- [x] Phân tích yêu cầu và review task này
- [x] Tạo Stored Procedure class `AsSORptBK01` (`callWithDataSets`)
- [x] Tạo Livewire `Sorptbk01` component
- [x] Tạo View với 2 grid (phiếu + chi tiết)
- [x] Implement `selectPhieu` để lọc chi tiết
- [x] Thêm filter controls (ngày, loại phiếu, KH, VT, kho...)
- [x] Thêm routes (`so/rpt/sorptbk01` + compact suffix)
- [x] Test export Excel (CSV)
- [x] Bổ sung cột `Loại phiếu` (map `ma_ct` → `ten_ct` qua `asSIGetDmSo_ct`) để phân biệt phiếu bán hàng SO3 với phiếu nhập hàng bán bị trả lại SO4
- [x] Đánh dấu phiếu trả lại (SO4) theo `ma_ct == 'SO4'` (SoPh4 lưu tiền dương, âm chỉ khi post GL) + cell âm, màu đỏ nhạt `text-red-500`; ô tiền trống (SO1 đơn đặt hàng không phát sinh tiền) hiển thị `—`, CSV vẫn xuất `''`
- [x] Bảng hiển thị đầy đủ cột của SP theo SimbaERP: `appendDynamicColumns()` tự bổ sung mọi cột còn lại mà `asSORptBK01` trả về (dien_giai, ma_nt, ty_gia, so_seri, so_hd, ngay_lct, ma_httt, t_ck, ts_gtgt…) với nhãn tiếng Việt (`extraColumnLabel()`), canh lề theo loại cột (`extraColumnClass()`), định dạng cell theo loại (`dynamicCellValue()`: tiền/ngày/số lượng); bỏ qua `stt_rec` và biến thể tiền tệ không được chọn (`isCurrencyVariantToSkip()`); CSV export kèm đủ cột động
- [x] Map đúng tên cột result set thật của `asSORptBK01` (SQL definition + data kiểm tra): PH/CT dùng `tien2`/`tien_nt2`, `thue_gtgt`/`thue_gtgt_nt`, `tt`/`tt_nt`; CT thêm `gia2`/`gia_nt2`. Bỏ cột raw không có nhãn hiển thị (vd `ma_cty`, `stt_rec0`, `ma_lo`, `ma_vitri`, `tk_pt`, `tk_thue`, `tk_ck_ds`) để bảng không còn hiện tên cột `tien2`, `tt_nt`, `tt` phía sau `Mã NT`/`Tỷ giá`
- [x] Đổi nhãn chiết khấu sang dạng đầy đủ: `ck_ds`/`t_ck_ds` hiển thị `Chiết khấu doanh số`, `tien_ck` hiển thị `Tiền chiết khấu`, `tk_ck_ds` hiển thị `TK chiết khấu doanh số`; không dùng `CK ĐS`/`Tiền CK`
- [ ] Test filter và lọc chi tiết với dữ liệu thực

---

## Audit Status

- **Ngày audit:** 2026-05-10
- **Kết quả:** IN PROGRESS — implementation xong, chờ E2E với SQL Server

## Portal implementation status

- **Status:** DONE (2026-11-17 — verify bằng browser thật)
- **Route:** `so.rpt.sorptbk01` (+ `so.rpt.sorptbk01062002`) — component `So\Rpt\Sorptbk01`, đã verify browser 2026-11-23
- **Verify 2026-11-17** (`http://portal.diepxuan.corp/simba/so/rpt/sorptbk01`, Playwright + Chromium):
  + HTTP **200**, title `Bảng kê bán hàng [SimbaERP]`, 9 Livewire component, có table, **0 console error**.
  + Route name `so.rpt.sorptbk01`; component `So\Rpt\Sorptbk01`; SP `asSORptBK01` (wrapper `AsSORptBK01`).
  + **Lưu ý:** `asSORptBK01` **không có định nghĩa trong `simba-docs/procedures/`** — đã grep toàn bộ
    thư mục, không thấy section `### asSORptBK01`. Wrapper PHP và call-site vẫn tồn tại và chạy được
    (đã xác nhận qua browser). Đây là **khoảng trống tài liệu**, không phải lỗi code; cần bổ sung
    `simba-docs` khi có nguồn SQL gốc.
- **Source:** `simba-docs/data/sysReportInfo.md` (asSORptBK01), `simba-docs/decompiled/asia/SORptBK01.dll` (frmSORptBK01.cs), `simba-docs/procedures/SO/procedures.md` (asSIGetDmSo_ct).
- **Note:** Chưa verify với dữ liệu thực trên SQL Server; cần chạy E2E sau khi có session/login và database Simba.

---

## Rà soát ảnh SimbaERP + sửa bug (2026-12-27)

### Ảnh SimbaERP đối chiếu

Ảnh `sorptbk01-bang-ke-ban-hang-loc.webp` (menu 06.20.02):
Mẫu báo cáo `1. Bảng kê hóa đơn bán hàng`
| Tiêu đề `BẢNG KÊ HÓA ĐƠN BÁN HÀNG`
| Kỳ báo cáo (tháng 1 + 01/01–31/01/2026)
| **Chứng từ số → đến số** | **Loại phiếu** (`Hóa đơn bán hàng`)
| **Mã khách hàng** | **P.loại KH1/2/3** | **Mã hợp đồng** | **Nhóm hợp đồng**
| **Mã vật tư** | **Nhóm vật tư** | **Mã bộ phận** | **Mã NVKD**
| **Hình thức TT** | **Mã SPCT** | **Mã kho** | **Mã lô**
| **Mã ngoại tệ** + radio VND/Ngoại tệ | nút `Thực hiện`.

### 🔑 BUG ĐÃ SỬA

| # | Bug | Chi tiết |
|---:|---|---|
| 1 | **`pMa_ct` mặc định `''`** | Form gốc `cboLoaiPhieu.SelectedValue = MyReportInfo.par0` → menu 06.20.02 `par0 = SO3` (**Hóa đơn bán hàng**) → đặt **`'SO3'`** (alias 06.20.53 = SO4, 06.20.56 = SO5 — đã có sẵn) |
| 2 | **`pTieu_de` chữ thường** | `'Bảng kê chứng từ bán hàng'` → ảnh dùng **`'BẢNG KÊ HÓA ĐƠN BÁN HÀNG'`** |
| 3 | **thiếu Mẫu báo cáo** | thêm `pMau` = `'03'` (mau 03 của 06.20.02; alias 06.20.53 = 04, 06.20.56 = 05) |
| 4 | **thiếu radio VND/Ngoại tệ** | thêm `pLoaiNt` + `updatedPLoaiNt` |
| 5 | **7 field thừa trên UI** | Trong form gốc các field sau **`Visible = false`**: **Trạng thái**, **Nhóm KH**, **P.loại VT1/2/3**, **Mã vị trí**, **Điều khoản TT** → chuyển sang hidden (payload vẫn đủ 28 tham số) |
| 6 | **nhãn sai + 2 field tách rời** | "Số chứng từ từ/đến" (2 dòng) → **1 dòng "Chứng từ số → đến số"**; "Phân loại 1/2/3" → **P.loại KH1/2/3**; "Kho" → **Mã kho**; "Vị trí" ẩn; "Hình thức thanh toán" → **Hình thức TT**; "Nhân viên kinh doanh" → **Mã NVKD**; "Sản phẩm chi tiết" → **Mã SPCT**; "Mã khách hàng" dùng `input-khachhang`; "Điều khoản thanh toán" ẩn |

**Đã sửa:** bổ sung section Mẫu báo cáo / Tiêu đề / Kỳ báo cáo first, đúng thứ tự ảnh
(22 field hiển thị + 7 hidden).

### Tham số SP — 28/28 (đúng thứ tự form gốc)

`@pMa_cty, @pNgay1, @pNgay2, @pMa_ct, @pTrang_thai, @pMa_kh, @pMa_nhkh, @pMa_vt,
@pMa_nhvt, @pMa_kho, @pMa_lo, @pMa_vitri, @pMa_httt, @pMa_TT, @pMa_bp, @pMa_nvkd,
@pMa_spct, @pMa_hd, @pMa_nhhd, @pMa_nt, @pSoct1, @pSoct2, @pMa_plkh1, @pMa_plkh2,
@pMa_plkh3, @pMa_plvt1, @pMa_plvt2, @pMa_plvt3`.

⚠️ Thứ tự `LoadData()` của form gốc khác thứ tự tham số SP (vd `pMa_ct` thứ 4 trong
SP nhưng 3 trong LoadData) — payload Portal dùng **tên** nên không lỗi; đã giữ đúng
tên tham số SP.

⚠️ Form gốc gửi `""` cố định cho **`pTrang_thai`** (không có ô nhập — `txtTrang_thai`
không tồn tại). Portal vẫn giữ property hidden.

### Dữ liệu thật (cty 001)

```
/simba/so/rpt/sorptbk01 → 200 (alias sorptbk01062002)
pMa_ct=SO3, pMau=03, pTieu_de='BẢNG KÊ HÓA ĐƠN BÁN HÀNG'
kỳ 2026-01 → hasData=true, errorMessage=null (Master-Detail 2 dataset)
```

### Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/so/rpt/sorptbk01 → 200
default: pMa_ct=SO3, pMau=03, pLoaiNt=VND
labels: Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Chọn thời gian | Chứng từ số
  | Loại phiếu | Mã khách hàng | P.loại KH1 | P.loại KH2 | P.loại KH3
  | Mã hợp đồng | Nhóm hợp đồng | Mã vật tư | Nhóm vật tư | Mã bộ phận
  | Mã NVKD | Hình thức TT | Mã SPCT | Mã kho | Mã lô | Mã ngoại tệ
  | VND | Ngoại tệ
submit kỳ 2026-01 → hasData=true, errorMessage=null, KHÔNG 500
```

### Ghi chú

- 3 menu cùng DLL: 06.20.02 (mau 03 = SO3) · 06.20.53 (mau 04 = SO4) ·
  06.20.56 (mau 05 = SO5) — `pMa_ct` per-alias đã đúng.
- `pMau` **UI-only** (SP `asSORptBK01` không có `@pMau`).
