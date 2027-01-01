# Task 459: SO — Báo cáo lãi lỗ theo hợp đồng (SORptLaiLo)

## Nhóm: SO (báo cáo)

## Mục tiêu
Port 2 báo cáo lãi lỗ theo hợp đồng (DLL `SORptLaiLo.dll`) từ SimbaERP .NET sang Portal.

## Trạng thái

- **Status:** DONE (2026-12-21) — component `So\Rpt\Sorptlailo` + 2 alias
- **API docs:** [api/459.md](../api/459.md) — READ-ONLY báo cáo (2026-12-12)
- **Nguồn phát hiện:** rà `sysMenu` active=1 có route metadata nhưng chưa có component
- **DLL:** `SORptLaiLo.dll`
- **SP:** `asSORptLaiLoHopDong` (chi tiết) + `asSORptLaiLoHopDong02` (tổng hợp)

## Menu (2 menu active)

| Menu | Route | Tên báo cáo | SP | rows |
|---|---|---|---:|---:|
| `06.20.47` | `so.rpt.sorptlailo062047` | Báo cáo lãi lỗ theo hợp đồng | `asSORptLaiLoHopDong` | **3** (18 cột) |
| `06.20.89` | `so.rpt.sorptlailo062089` | Báo cáo tổng hợp lãi lỗ theo hợp đồng | `asSORptLaiLoHopDong02` | **1** (14 cột) |

## Việc đã làm

1. `So\Rpt\Sorptlailo` — kế thừa `AbstractReport`, SP `asSORptLaiLoHopDong`
2. 2 alias mỏng: `Sorptlailo062047`, `Sorptlailo062089`
   - **Lưu ý:** 062089 dùng SP **tổng hợp** `asSORptLaiLoHopDong02` (đúng tên
     "Báo cáo **tổng hợp** lãi lỗ"), lấy từ `sysReportInfo` (ma_mau 02)
3. View `so/rpt/sorptlailo.blade.php` + filter view
4. **FIX BUG wrapper `AsSORptLaiLoHopDong::call()`** — trước đây chỉ truyền
   `pMa_cty` (thiếu 10 tham số) → luôn 0 dòng. Đã map đủ 11 tham số.

## Bằng chứng verify browser thật (2026-12-21)

| Route | HTTP | component | rows | cols |
|---|---|---:|---:|---:|
| `so.rpt.sorptlailo062047` | 200 | `catalog::so.rpt.sorptlailo062047` | **3** | 10 |
| `so.rpt.sorptlailo062089` | 200 | `catalog::so.rpt.sorptlailo062089` | **1** | 8 |

## Ghi chú

- `sysReportInfo` mapping: 06.20.47 → `asSORptLaiLoHopDong` (mau 01);
  06.20.89 → `asSORptLaiLoHopDong02` (mau 02).
- Cột SP chi tiết: Stt_rec, ma_ct, So_ct, Ngay_ct, Dien_giai, Tk, Tk_du, Tien_nt,
  Tien, Ma_hd, Ten_hd, Ma_kh_hd, Ten_kh_hd, Ma_kh, Ten_kh, bold, has_sysmsg, dt_cp

---

## Rà soát ảnh SimbaERP + sửa 4 bug mặc định (2026-12-26)

### Ảnh SimbaERP đối chiếu

Ảnh `sorptlailo-lai-lo-hop-dong-loc.webp` (menu 06.20.47):
Mẫu báo cáo `1. Báo cáo lãi lỗ theo hợp đồng` | Tiêu đề `BÁO CÁO LÃI LỖ THEO HỢP ĐỒNG`
| Kỳ báo cáo (tháng 12 + 01/12–31/12/2026) | **Mã HĐ** | **Mã KH**
| **DS TK doanh thu `511`** + **Phát sinh** radio Nợ/**Có** (chọn Có)
| **DS TK đối ứng** | **DS TK chi phí `632`** + **Phát sinh** radio **Nợ**(chọn)/Có
| **DS TK đối ứng** | **Mã ngoại tệ** + radio VND/Ngoại tệ.

### 🔑 4 BUG MẶC ĐỊNH ĐÃ SỬA

| # | Property | Trước | Phải | Nguồn |
|---:|---|---|---|---|
| 1 | `pTk_DT` | `''` | **`'511'`** | ảnh + SP `@pTk_DT NVARCHAR(255)='511'` |
| 2 | `pTk_CP` | `''` | **`'632'`** | ảnh + SP `@pTk_CP NVARCHAR(255)='632'` |
| 3 | `pPsNc_DT` | `''` → `(int) 0` (**Nợ**) | **`'1'`** (**Có**) | ảnh `(•) Có` + form gốc `rbDS_Co.Checked = true` (SP `--0 No, 1 Co`) |
| 4 | `pPsNc_CP` | `''` → `0` (Nợ — may mắn đúng) | **`'0'`** (Nợ) | ảnh `(•) Nợ` + form gốc `rbCP_No.Checked = true` |

→ Trước đây `pPsNc_DT = ''` bị `(int)` cast thành **0 = Nợ** trong khi ảnh/form gốc
chọn **Có = 1**.

**Đã sửa:** 4 defaults trên; `pNgay1/2` `?string = null` → `string = ''`;
thêm `pMau`, `pTieu_de` = `BÁO CÁO LÃI LỖ THEO HỢP ĐỒNG`, `component.timer` +
`syncTimer()`.

### Tham số SP — 11/11

`@pMa_cty, @pNgay1, @pNgay2, @pMa_hd, @pMa_kh, @pTk_DT, @pTkDu_DT, @pPsNc_DT BIT,
@pTk_CP, @pTkDu_CP, @pPsNc_CP BIT` = `LoadData()` (CompanyID, `txtNgay1`,
`txtNgay2`, `txtMa_HD`, `txtMa_KH`, `txtTk_DT`, `txtTkDu_DT`, `chkNC_DT.Checked`,
`txtTk_Cp`, `txtTkDu_CP`, `chkNc_CP.Checked`).

_Chú ý_: `chkNC_DT.Checked = !rbDT_No.Checked` (dòng 1067) → radio **Có** = `1`.

### Giao diện theo ảnh (8 field)

Mẫu báo cáo · Tiêu đề · Kỳ báo cáo (`component.timer`) · **Mã HĐ** · **Mã KH** ·
**DS TK doanh thu `511`** + radio Phát sinh Nợ/Có · **DS TK đối ứng** ·
**DS TK chi phí `632`** + radio Phát sinh Nợ/Có · **DS TK đối ứng**

→ Trước đây 5 field (`Kỳ báo cáo`, `Mã hợp đồng`, `Mã khách hàng`, `TK doanh thu`,
`TK chi phí`) + 4 field khác; thiếu Mẫu báo cáo / Tiêu đề / radio Nợ-Có.

### Dữ liệu thật (cty 001, kỳ 2026-12)

| Payload | Số dòng |
|---|---:|
| `pTk_DT='511'`, `pPsNc_DT=1`, `pTk_CP='632'`, `pPsNc_CP=0` | **3 dòng / 18 cột** |
| `pTk_DT=''`, `pTk_CP=''` | 3 dòng |
| đảo cờ (`0`/`1`) | 3 dòng |

### ⚠️ Ghi chú `Mã ngoại tệ`

Ảnh **có** ô `Mã ngoại tệ` + radio VND/Ngoại tệ, nhưng SP `asSORptLaiLoHopDong`
**KHÔNG có tham số ngoại tệ** và `frmSORptLaiLo.LoadData()` cũng **không gửi** (chỉ
11 tham số) → Portal **không** đưa vào filter (không bịa tham số).

### Bằng chứng verify browser thật (2026-12-26, cty 001)

```
/simba/so/rpt/sorptlailo → 200 (alias sorptlailo062047)
labels: Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Chọn thời gian | Mã HĐ | Mã KH
  | DS TK doanh thu | Nợ | Có | DS TK đối ứng | DS TK chi phí | Nợ | Có | DS TK đối ứng
default: pTk_DT=511, pTk_CP=632, pPsNc_DT=1, pPsNc_CP=0, kỳ 2026-12-01..2026-12-31
submit → "3 dòng dữ liệu", errorMessage=null
```
