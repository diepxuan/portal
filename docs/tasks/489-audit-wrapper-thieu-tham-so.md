# Task 489: Audit wrapper `As*` thiếu tham số SP (không có default)

## Nhóm: SI (System Integration)

## Mục tiêu
Rà **toàn bộ** wrapper `diepxuan/laravel-simba/src/StoredProcedures/As*.php` đối
chiếu danh sách tham số SP thật (`sys.parameters` + `OBJECT_DEFINITION`), tìm
wrapper **thiếu tham số bắt buộc** (SP không có default) — như bug đã gặp ở
`AsGLRptTH01` (gửi 19/23 → không chọn được "Nhóm theo").

## Trạng thái

- **Status:** PENDING — chờ Sếp xác nhận phạm vi xử lý
- **Phát hiện:** 2026-12-26 (round 29)

## Kết quả audit

Quét **1.717 wrapper** khớp SP (bỏ qua wrapper không có SP):

| | |
|---|---:|
| Wrapper khớp SP | **1.717** |
| **Thiếu tham số KHÔNG có default** | **154** |
| Thiếu `pRet` (tham số OUTPUT) | ~90 |

### Phân loại 154 wrapper thiếu tham số

| Nhóm | Số wrapper | Ví dụ | Rủi ro |
|---|---:|---|---|
| **SP Delete/Ins (ghi)** | ~90 | `AsARDelCT1` thiếu `pRet`, `AsAPDelTT` thiếu `pRet` | ⚠️ INPUT `pRet` nhưng SP định nghĩa OUTPUT → caller không nhận return code (nhưng SP vẫn chạy) |
| **Báo cáo thiếu filter** | ~25 | `AsPORptTH01` thiếu 12/25 (`pMa_kh`, `pMa_phi`, `pMa_lo`…); `AsSORptBCPT03` thiếu 5/29 | ⚠️ **UI không lọc được** (SP vẫn chạy vì các tham số còn lại đã có default? — cần kiểm chứng từng SP) |
| **Wrapper truyền `[]` rỗng** | **55** | `AsARRptBCCN011` (0/6), `AsGLRptNKCTBK1` (0/3), `AsGetSysVar` (0/2) | ❌ **gọi sẽ lỗi** `expects parameter` |
| **Khác** | ~28 | `AsGetMenuInfoAll` (0/1), `AsGetRight`, `AsInUpdGiaFifo` (1/9) | ⚠️ tùy |

### 🔑 Wrapper TRUYỀN `[]` RỖNG nhưng SP cần tham số — **55 cái**

Tổng `[]` rỗng: **84** (55 có tham số bắt buộc → gọi sẽ lỗi; 29 còn lại SP
không có tham số nên OK).

| Wrapper | SP | Tham số bắt buộc thiếu |
|---|---|---|
| `AsGLRptNKCTBK1` | `asglrptnkctbk1` | `pngay1,pngay2` |
| `AsGLRptNKCTBK2` | `asglrptnkctbk2` | `pma_cty,pngay1,pngay2` |
| `AsGLRptNKCTBK4` | `asglrptnkctbk4` | `pma_cty,pngay1,pngay2` |
| `AsGLRptNKCTNK1` | `asglrptnkctnk1` | `pngay1,pngay2` |
| `AsGLRptNKCTNK2` | `asglrptnkctnk2` | `pma_cty,pngay1,pngay2` |
| `AsGLRptNKCTNK4` | `asglrptnkctnk4` | `pma_cty,pngay1,pngay2,ptk` |
| `AsGLRptNKCTNK8` | `asglrptnkctnk8` | `pma_cty,pngay1,pngay2` |
| `AsARRptBCCN011` | `asarrptbccn011` | `ma_cty,ngay1,ngay2,tk,ma_kh,ma_nt` |
| `AsGetSample0Budget` | `asglgetsample0budget` | 8 tham số |
| `AsGetSysVar` | `asgetsysvar` | `pma_cty,pphan_he` |
| `AsGetMenuInfoAll` | `asgetmenuinfoall` | `menu_id` |
| `AsGetMenuDrillDownInfo` | `asgetmenudrilldowninfo` | `pmenuid,planguage` |
| `AsGetQuoc_giaById` | `asgetquoc_giabyid` | `pma_qg` |
| `AsGetMaPlvt1ByMaVt` | `asgetmaplvt1bymavt` | `pma_vt` |
| `AsPostSoPh4_glct` | `aspostsoph4_glct` | `pma_cty,pstt_rec` |
| `AsSORptPrintVoucher` | `assorptprintvoucher` | `pma_cty,pngay1,pngay2` |

### 🎯 Đã sửa trong đợt này: `AsGLRptTH01` (task 144, PR #563)

| Tham số thiếu | Ảnh hưởng |
|---|---|
| `pNo_co` | không lọc được Nợ/Có |
| `pma_nhhd` | không lọc được mã nhóm HĐ |
| `pGroup` | **không chọn được "Nhóm theo"** → luôn `TK_DU` |
| `pBcNt` | không chọn được VND/NT |

Sau khi sửa: `pGroup=MA_KH` → **350 dòng** (thay vì luôn 13).

### Cách kiểm chứng mỗi wrapper (script)

```php
// 1. lấy tham số SP thật: sys.parameters (has_default_value)
// 2. parse wrapper: ProcedureCaller::call('<sp>', [ 'pX' => ... ])
// 3. diff tham số KHÔNG default
//   -> wrapper thiếu = không thể truyền filter đó từ UI
```

Script: `/tmp/r29_audit2.php` (chạy trong container).

### Kế hoạch nếu Sếp duyệt

| Bước | Việc | Ước lượng |
|---|---|---|
| 1 | Sửa **55** wrapper truyền `[]` (❌ gọi sẽ lỗi) | 55 file |
| 2 | Sửa ~25 wrapper báo cáo thiếu filter (mở khả năng lọc) | 25 file + view |
| 3 | Sửa ~90 wrapper ghi thiếu `pRet` (OUTPUT) | 90 file |
| 4 | Verify từng nhóm bằng SP thật | 3-5 lượt |

## Điều kiện mở khoá

1. Sếp xác nhận phạm vi (nhóm 1-2 trước hay cả 3 nhóm).
2. Mỗi nhóm = 1 PR (11 + 25 + 90 file quá lớn cho 1 PR).

## Ghi chú

- `pRet` là **OUTPUT** param của SP ghi — wrapper hiện gửi như INPUT (`'pRet' => ...`),
  nhưng `ProcedureCaller` nhận diện `output` qua `['type'=>'INT','output'=>true]`.
  Thiếu `pRet` chỉ mất **return code** (SP vẫn chạy) → rủi ro thấp.
- Bug này **đã lặp lại** (task 144 `AsGLRptTH01`) → nên kiểm tra hết 154.
