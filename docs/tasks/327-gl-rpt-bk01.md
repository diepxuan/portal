# Task 327: Bảng kê chứng từ ghi sổ (GLRptBK01)

## Nhom: GL (General Ledger)

- **Status:** DONE (component) — `Gl\Rpt\Glrptbk01` + route `gl.rpt.glrptbk01`; verify browser 2026-11-25: render thật, **1 dòng, 35 cột**
- **Route:** `gl.rpt.glrptbk01`
- **Loai:** Báo cáo (Report)
- **DLL:** GLRptBK01.dll

## Tham số — 19 (wrapper = docs, khớp hoàn toàn)

`pma_cty`, `pngay_ct1`, `pngay_ct2`, `pso_ct1`, `pso_ct2`, `ptk`, `pNo_co`,
`ptk_du`, `pma_kh`, `pMa_Nhkh`, `pma_bp`, `pma_phi`, `pma_hd`, `pma_ku`,
`pma_spct`, `pma_lo`, `pma_ct`, `pdien_giai`, `pma_nt`

Không cần sửa wrapper.

## Portal implementation (2026-11-25)

- **Component:** `Gl\Rpt\Glrptbk01` (kế thừa `Rpt\AbstractReport`)
- **View:** `gl/rpt/glrptbk01.blade.php` + filter tương ứng
- **Route:** `gl.rpt.glrptbk01`

### Verify browser thật

| Kỳ test | Số dòng | Số cột |
|---|---:|---:|
| 2026 (mặc định) | 1 | **35** |
| 2000-01-01 → 2030-12-31 | 1 | 35 |
| 2024 | 1 | 35 |
| 2020 | 1 | 35 |

**35 cột:** `stt_rec`, `ma_ct`, `ngay_ct`, `so_ct`, `nguoi_gd`, ...

| Kiểm chứng | Kết quả |
|---|---|
| Livewire component | `catalog::gl.rpt.glrptbk01` render thật |
| Page error | **0** |

### ⚠️ Luôn 1 dòng — cần điều tra

Dù mở rộng kỳ 30 năm vẫn chỉ 1 dòng. Có thể:
1. SP cần `pso_ct1`/`pso_ct2` (số chứng từ) mới trả dữ liệu thật
2. Công ty 001 không có chứng từ ghi sổ (nhất quán với `GLRptCTGS01` = 0 dòng,
   `GLRptNKC02` = 109 dòng → công ty dùng Nhật ký chung, không dùng CTGS)

**Giả thuyết mạnh:** cùng lý do với task 303 — công ty 001 **không dùng hình thức
Chứng từ ghi sổ**, nên mọi báo cáo CTGS đều rỗng.

**Không phải bug code.**

---

## Rà soát ảnh SimbaERP + sửa bug (2026-12-26)

### Ảnh SimbaERP đối chiếu

Ảnh `glrptbk01-bang-ke-chung-tu-loc.webp`: Mẫu báo cáo `1. Bảng kê chứng từ`
| Tiêu đề `BẢNG KÊ CHỨNG TỪ` | Kỳ báo cáo (tháng 12 + 01/12–31/12/2026)
| **Nhóm theo** (combo 8 lựa chọn) | **Chứng từ số → đến số** | **Tài khoản `331`**
| **Nợ có** (`0 - Tất cả`) | Tài khoản đ/ư | Mã khách hàng | Mã lô | Mã bộ phận
| Mã phí | Mã hợp đồng | Mã SPCT | **Mã Ct** | Diễn giải | Mã ngoại tệ
+ radio VND/Ngoại tệ.

### ⚠️ BUG: 18 property `?string = null` → SP trả **0 dòng**

| Payload | Số dòng (cty 001, kỳ 12/2026) |
|---|---:|
| tham số `null` | **0** |
| `''` (đã sửa) | **1375** (35 cột) |

**Đã sửa:** 18 property `?string = null` → `string = ''`; thêm **Mẫu báo cáo**,
**Tiêu đề**, `component.timer` + `syncTimer()`, cap 300 (1375→300).

### 🔑 `@pNo_co` — **combo 3 lựa chọn** (form gốc `cboNo_Co`)

SP `case when @pNo_co='1' then ps_no when @pNo_co='2' then ps_co else 1 end > 0`:

| `pNo_co` | Nhãn form gốc | Số dòng (tk 331, kỳ 12/2026) |
|---|---|---:|
| **`0`** | `0 - Tất cả` | **23** |
| `1` | `1 - Nợ` | **13** |
| `2` | `2 - Có` | (0) |

Form gốc gửi `cboNo_Co.Text.Substring(0,1)`.

### 🔑 `ptk` mặc định **`331`** (ảnh)

| `ptk` | Số dòng |
|---|---:|
| **`331`** (ảnh) | **23** |
| `''` (bỏ trống) | **1375 → cap 300** |

### 🔑 Nhóm theo — UI-only

Form gốc `cboNhom_Theo` **8 lựa chọn**: `""` (Không nhóm) · `MA_KH` Khách hàng ·
`TK` Tài khoản · `TK_DU` Tài khoản đối ứng · `MA_BP` Bộ phận · `MA_HD` Hợp đồng ·
`MA_PHI` Phí · `MA_SPCT` Sản phẩm.

⚠️ SP `asGLRptBK01` chỉ có **19 tham số** (`INFORMATION_SCHEMA.PARAMETERS`) và
**KHÔNG có tham số nhóm** → Portal hiển thị combo nhưng **không truyền** (UI-only).

### Giao diện theo ảnh (18 field)

Mẫu báo cáo · Tiêu đề `BẢNG KÊ CHỨNG TỪ` · Kỳ báo cáo (`component.timer`) ·
**Nhóm theo** (8) · **Chứng từ số → đến số** · **Tài khoản `331`**
(`input-taikhoan`) · **Nợ có** (3) · Tài khoản đ/ư · Mã khách hàng · Mã lô ·
Mã bộ phận · Mã phí · Mã hợp đồng · Mã SPCT · **Mã Ct** · Diễn giải ·
Mã ngoại tệ + radio VND/Ngoại tệ.

→ Trước đây 8 label thô (`pngay_ct1/2`, `pso_ct1/2`, `ptk`, `ptk_du`, `pma_kh`, `pma_nt`).

### Bằng chứng verify browser thật (2026-12-26, cty 001)

```
/simba/gl/rpt/glrptbk01 → 200
labels: Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Nhóm theo | Chứng từ số | Tài khoản
  | Nợ có | Tài khoản đ/ư | Mã khách hàng | Mã lô | Mã bộ phận | Mã phí
  | Mã hợp đồng | Mã SPCT | Mã Ct | Diễn giải | Mã ngoại tệ | VND | Ngoại tệ
default pTk=331, pNo_co=0, pGroupType=''
submit kỳ 2026-12 → "23 dòng dữ liệu", errorMessage=null
ptk='' → "300 dòng dữ liệu" (cap từ 1375)
```

### Ghi chú

- `pma_ku` (Mã khế ước) form gốc **Visible = false** → Portal giữ ẩn (hidden).
- `pMa_Nhkh` (Mã nhóm KH) ảnh chưa hiện → giữ hidden để payload đủ 19 tham số.
