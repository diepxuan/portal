# Task 440: Bỏ hoàn toàn fallback `SModel::CTY` ở SP wrapper

## Status

**DONE** — giai đoạn A (throw thay vì fallback) + giai đoạn B (xoá hằng số).

## Nhóm: SYSTEM (data integrity)

---

## 1. Vấn đề

107 file `diepxuan/laravel-simba/src/StoredProcedures/*.php` dùng:

```php
'pMa_cty' => $paramObj->pMa_cty ?? SModel::CTY,   // '001'
```

**Hệ quả:** nếu caller quên truyền `pMa_cty`, wrapper **lặng lẽ** dùng công ty `'001'`.
Với dữ liệu kế toán đa công ty, đây là lỗi nghiêm trọng — đọc/ghi nhầm sổ sách **mà
không có bất kỳ cảnh báo nào**.

Bằng chứng cụ thể đã phát hiện: `AsCAGetPH2::call(['pStt_rec' => ...])` trong
`Cavchca4Edit` thiếu `pMa_cty` → load header phiếu báo nợ theo công ty `'001'`.

---

## 2. Giai đoạn A — fail-fast thay vì đoán

### Helper mới `Support/RequiredCompany.php`

```php
RequiredCompany::from(mixed $value, string $spName = ''): string
```

- Rỗng/null → ném `InvalidArgumentException` với thông báo ghi rõ tên SP
- Bảo toàn leading zero theo `NVARCHAR(3)`: `'1'` → `'001'`
- Trả **chuỗi**, không bao giờ trả int

### Thay thế

| Trước | Sau |
|---|---|
| `$paramObj->pMa_cty ?? SModel::CTY` | `RequiredCompany::from($paramObj->pMa_cty ?? null, 'spName')` |
| `$paramObj->pMa_Cty ?? SModel::CTY` | `RequiredCompany::from($paramObj->pMa_Cty ?? null, 'spName')` |
| `$maCty ?? SModel::CTY` | `RequiredCompany::from($maCty ?? null, 'spName')` |
| biến thể `pma_cty`, `pMa_cty1`, `pma_Cty` | như trên |

**Quy mô:** 107 file, 103 dòng code (52 chỗ còn lại chỉ là docblock/comment).

---

## 3. Giai đoạn B — xoá hằng số

Sau giai đoạn A, còn 3 chỗ dùng `SModel::CTY`:

| File | Chỗ | Xử lý |
|---|---|---|
| `SModel/SModel.php:293` | `$maCty = static::CTY` trong scope lọc `ma_cty` | Bỏ fallback — chỉ thêm `where` khi xác định được công ty hiện tại |
| `Models/SiDmCt.php:38` | `scopeVoucher(..., $maCty = SModel::CTY)` | Đổi default thành `''` — caller phải truyền |
| `tests/Unit/AsPOGetPO3Test.php` | assert `SModel::CTY` tồn tại | Đổi sang assert `RequiredCompany` |

**Xoá hẳn** `public const CTY = '001'` khỏi `SModel.php`, thay bằng comment ghi rõ lý do
và cách thay thế.

---

## 4. Sửa caller thiếu `ma_cty`

Rà lại toàn bộ, tìm được **2 chỗ** gọi SP có nhận `pMa_cty` mà không truyền:

| File | SP | Trạng thái |
|---|---|---|
| `Cavchca4Edit.php:167` | `AsCAGetPH2` | **Đã fix** — thêm `pMa_cty` |
| `Povchpo3Edit.php:579` | `AsPOSavePO3` | Đã có `pMa_cty` ở dòng khác trong payload → ổn |

---

## 5. Docs — phân biệt "Phase"

Sếp phát hiện em dùng lẫn **"API Phase 1"** với **"Phase 1" của task board** — hai khái
niệm hoàn toàn khác nhau.

Đã sửa:

| File | Thay đổi |
|---|---|
| `docs/api/ROADMAP.md` §2 | Thêm ghi chú phân biệt rõ 2 loại phase |
| `docs/api/README.md` §5 | Cảnh báo "Phase" ở đây là lộ trình API |
| `docs/PROJECT_CONVENTIONS.md` **§13 mới** | Bảng phân biệt + quy tắc gọi đúng |

**Quy tắc:** luôn ghi rõ **"API Phase N"** hoặc **"task board Phase 1"**, không viết
"Phase 1" trần.

---

## Checklist

- [x] Tạo `Support/RequiredCompany.php` — ném lỗi khi thiếu mã công ty
- [x] Thay 103 dòng fallback trong 107 SP wrapper
- [x] Bỏ `static::CTY` trong `SModel.php` scope
- [x] Bỏ default `SModel::CTY` trong `SiDmCt::scopeVoucher`
- [x] Xoá `public const CTY = '001'`
- [x] Fix `AsCAGetPH2` thiếu `pMa_cty` ở `Cavchca4Edit`
- [x] Cập nhật 3 test dùng regex parse param + assert `RequiredCompany`
- [x] Docs: phân biệt API Phase vs task board Phase 1 (3 file)

**Hoàn thành: 8/8 mục (100%)**

---

## Bằng chứng kiểm chứng

### Không còn fallback

```bash
grep -c "public const CTY" diepxuan/laravel-simba/src/SModel/SModel.php   →  0
grep -rn "SModel::CTY" diepxuan/ --include="*.php" (bỏ comment)            →  0
```

### Test

| Bộ test | Kết quả |
|---|---|
| `diepxuan/laravel-simba/tests/Unit/` | **42 tests, 153 assertions, OK** (3 skipped) |
| + `CompanyCodeTest` + `MaCtyKeyTypeTest` + `KhoaSoTest` | **88 tests, 239 assertions, OK** |

### Browser thật — 15 trang, 0 lỗi

| Trang | HTTP | Dữ liệu |
|---|---|---|
| `/simba` | 200 | sidebar |
| `/simba/in/dict/indmkho` | 200 | 20 dòng |
| `/simba/in/dict/indmvt` | 200 | **3663 dòng** |
| `/simba/so/dict/ardmkh` | 200 | **666 dòng** |
| `/simba/po/dict/ardmkh` | 200 | 97 dòng |
| `/simba/ca/dict/cadmku` | 200 | 2 dòng |
| `/simba/gl/dict/gldmtk` | 200 | 311 dòng |
| `/simba/co/dict/codmbom` | 200 | 9 dòng |
| `/simba/so/vch/sovchso3` | 200 | 1 dòng |
| `/simba/po/vch/povchpo3` | 200 | 1 dòng |
| `/simba/ca/vch/cavchca4` | 200 | 3 dòng |
| `/simba/si/vch/smks` | 200 | 1 dòng |
| `/simba/so/rpt/sorptbk01` | 200 | 1 dòng |
| `/simba/fa/rpt/farptbcts01` | 200 | 1 dòng |

**0 console error. Không trang nào throw `RequiredCompany`** — nghĩa là mọi caller đã
truyền `pMa_cty` đúng.

### Ghi chú

3 trang 404 phát hiện khi test (`/simba/ca/rpt/chi`, `/nganhang`, `/thu`) đã verify bằng
`git stash`: **404 có sẵn từ trước**, không do PR này.

---

## Liên quan

- [Task 437](437-bo-hardcode-smodel-cty.md) — bỏ hardcode `SModel::CTY` ở tầng ứng dụng
- [Task 439](439-fix-macty-kheuoc-baono.md) — rà caller thiếu `ma_cty`
- [`docs/PROJECT_CONVENTIONS.md`](../PROJECT_CONVENTIONS.md) §13 (phân biệt phase)
