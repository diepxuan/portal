# Task 439: Fix `ma_cty` thiếu + đổi tên Khế ước/Báo nợ theo convention

## Status

**DONE** — 3 việc theo yêu cầu Sếp.

## Nhóm: CA / SYSTEM (cross-module)

---

## 1. Rà 25 caller thiếu `ma_cty`

### Phương pháp

Quét toàn bộ `diepxuan/laravel-catalog/src/**/*.php`, tìm các lời gọi `As*::call([...])` /
`As*::callWithDataSets([...])` mà khối tham số **không có** `pMa_cty` / `pMa_Cty` / `ma_cty`.

Kết quả ban đầu: **25 chỗ**. Sau khi kiểm tra từng SP, phân loại:

| Loại | Số SP | Xử lý |
|---|---:|---|
| SP **không nhận** tham số công ty | 7 | Không cần fix |
| SP nhận nhưng **đã truyền đúng** qua biến riêng | 4 | Không cần fix |
| **SP nhận nhưng THIẾU** | **3** | **Phải fix** |

### 7 SP không nhận `ma_cty` (bỏ qua)

`AsGetGroupInfo`, `AsDelGroupRight`, `AsInsGroupRight`, `AsGetMenuBar`,
`AsGetMenuDetail`, `AsSiGetAllGroupRights`, `AsSiDelGroupInfo`

### 4 chỗ đã truyền đúng (script báo nhầm)

`AsPOFilt3::keyPh($maCty, ...)` và `AsSoFilt3::keyPh($maCty, ...)` — `$maCty` truyền làm
**tham số riêng**, không nằm trong block `[...]` nên regex không thấy.

### 3 chỗ THẬT SỰ thiếu — đã fix

| File | SP | Triệu chứng |
|---|---|---|
| `Po/Vch/Povchpo3Edit.php:136` | `AsGetSoCt` | Số chứng từ sinh theo công ty `001` |
| `So/Vch/Sovchso3Edit.php:152` | `AsGetSoCt` | Như trên |
| `Ca/Dict/Cadmku.php` + `CadmkuEdit.php` | `AsCAGetDMKU::call([])` | **Gọi rỗng hoàn toàn** → không lọc công ty |

**Cách fix:** thêm `'pMa_Cty' => CompanyCode::current()` vào payload.

```php
// Trước
$this->pSo_ct = AsGetSoCt::call([
    'pMa_ct'   => self::MA_CT,
    'pNgay_Ct' => $this->pNgay_Ct,
]);

// Sau
$this->pSo_ct = AsGetSoCt::call([
    'pMa_ct'   => self::MA_CT,
    'pMa_Cty'  => \Diepxuan\Catalog\Support\CompanyCode::current(),
    'pNgay_Ct' => $this->pNgay_Ct,
]);
```

### Về `AsARRptBCCN01`

Rà riêng: wrapper nhận `ma_cty` / `pMa_cty` / `pCompanyID` và fallback **`null`**
(không phải `SModel::CTY`) — không có rủi ro ghi nhầm công ty. Không cần sửa.

### Về `AsPOSavePO3`

Đã được fix trong PR #441: payload có `'pMa_cty' => CompanyCode::current()`. Xác nhận
bằng `grep` — có **2 chỗ** truyền đúng. Không còn rủi ro.

---

## 2. Đổi `Kheuoc` → `Cadmku` (fix 404)

### Nguyên nhân 404

Menu `04.90.02` "Khế ước" có DLL **`CADMKU`**:

```
|04.90.02|04.90.02|2|CA|Khế ước|Khế ước|CADMKU|...|active=0|
```

- **Route metadata** sinh tên theo DLL → `ca.dict.cadmku`
- **Auto-register** sinh tên theo file component → `ca.dict.kheuoc`

Hai bên lệch → `SimbaMenuRouteMetadata` không map được → `portalUrl` null với
`ca.dict.kheuoc`, còn `/simba/ca/dict/kheuoc` không tồn tại route.

### Cách fix — KHÔNG hardcode

Đổi tên file + class cho khớp DLL:

| Trước | Sau |
|---|---|
| `Ca/Dict/Kheuoc.php` | `Ca/Dict/Cadmku.php` |
| `Ca/Dict/KheuocEdit.php` | `Ca/Dict/CadmkuEdit.php` |
| class `Kheuoc` | class `Cadmku` |
| class `KheuocEdit` | class `CadmkuEdit` |
| route `ca.dict.kheuoc` | route `ca.dict.cadmku` (tự sinh) |

View đã tên đúng từ trước (`cadmku.blade.php`, `cadmku-edit.blade.php`) nhưng
hardcode route cũ `ca.kheuoc.create` / `ca.kheuoc.edit` / `ca.kheuoc` → đã sửa thành
`ca.dict.cadmku.*`.

Bỏ import không dùng trong `routes/web.php`.

### Kết quả

| URL | Trước | Sau |
|---|---|---|
| `/simba/ca/dict/kheuoc` | 404 | 404 (không còn, đúng) |
| `/simba/ca/dict/cadmku` | (không có) | **200** |
| `/simba/ca/dict/cadmku/create` | (không có) | **200** |
| `/simba/ca/dict/cadmku/{id}/edit` | (không có) | route tồn tại |

Sidebar link: `ca.dict.cadmku: Khế ước` → `/simba/ca/dict/cadmku` ✓

---

## 3. Gộp `Phieubaono` vào `Cavchca4`

### Hiện trạng trước khi gộp

| | `Cavchca4` | `Phieubaono` |
|---|---|---|
| Dòng | 143 | **834** |
| Vai trò | Danh sách + xóa | **Form CRUD đầy đủ** |
| SP | `AsCADelPH2`, `AsProcessCT`, `GlCt::getGLRptNKC03` | `AsCAInsPH2`, `AsCAUpdPH2`, `AsCAInsCT2`, `AsCADelCT2`, `AsCAGetPH2`, `AsChkSoCt`, `AsGetSoCt`, `AsGetSttRec`, `AsPostCaPh2_glct`, `AsProcessCT` |
| Route | `ca.vch.cavchca4` (200) | **không có** |
| Namespace | `Ca\Vch` | `Ca\Vch\Baono` (thư mục con) |
| Test | — | `Cash\Nganhang\Baono\PhieubaonoTest` (**namespace chết**) |

Menu `04.10.11` "Báo nợ" (DLL `CAVchCA4`) → `Cavchca4` đã phục vụ.

### Cách gộp — theo pattern chuẩn của dự án

Dự án dùng cặp `{Slug}` (list) + `{Slug}Edit` (form), route `.create` / `.edit`:

| Module | List | Form |
|---|---|---|
| SO3 | `So/Vch/Sovchso3` | `So/Vch/Sovchso3Edit` |
| PO3 | `Po/Vch/Povchpo3` | `Po/Vch/Povchpo3Edit` |
| **CA4** | **`Ca/Vch/Cavchca4`** | **`Ca/Vch/Cavchca4Edit`** ← mới |

**Đã làm:**

| Trước | Sau |
|---|---|
| `Ca/Vch/Baono/Phieubaono.php` | `Ca/Vch/Cavchca4Edit.php` |
| class `Phieubaono` | class `Cavchca4Edit` |
| namespace `Ca\Vch\Baono` | `Ca\Vch` |
| view `ca/vch/baono/phieubaono.blade.php` | `ca/vch/cavchca4-edit.blade.php` |
| `<livewire:...baono.phieubaono>` trong `cavchca4.blade.php` | `<livewire:...cavchca4-edit>` |
| test `Cash/Nganhang/Baono/PhieubaonoTest` | `Ca/Vch/Cavchca4EditTest` |

Route tự sinh: `ca.vch.cavchca4.create` và `ca.vch.cavchca4.{id}.edit` — dùng chung
`cavchca4` slug nên **không đổi URL** của màn danh sách.

### Dọn nợ kỹ thuật kèm theo

- Xoá **20 dòng `\Debugbar::info(...)`** còn sót trong component (từ code cũ).
- Xoá import không dùng, sửa comment tham chiếu đường dẫn cũ.

---

## Checklist

- [x] Rà 25 caller thiếu `ma_cty`, phân loại 7 không cần / 4 báo nhầm / 3 thật sự thiếu
- [x] Fix `AsGetSoCt` ở `Povchpo3Edit`, `Sovchso3Edit` (thêm `pMa_Cty`)
- [x] Fix `AsCAGetDMKU::call([])` ở `Cadmku` + `CadmkuEdit`
- [x] Xác nhận `AsARRptBCCN01` fallback `null` (không rủi ro), `AsPOSavePO3` đã có `pMa_cty`
- [x] Đổi `Kheuoc` → `Cadmku` (file + class + route)
- [x] Sửa route hardcode trong view `cadmku*.blade.php`
- [x] Bỏ import không dùng trong `routes/web.php`
- [x] Đổi `Phieubaono` → `Cavchca4Edit` (file + class + namespace + view)
- [x] Sửa `<livewire:...>` include trong `cavchca4.blade.php`
- [x] Di chuyển + fix test cũ sang namespace đúng
- [x] Xoá 20 dòng `Debugbar` trong `Cavchca4Edit`

**Hoàn thành: 11/11 mục (100%)**

---

## Bằng chứng kiểm chứng

### Trước / sau

| URL | Trước | Sau |
|---|---|---|
| `/simba/ca/dict/kheuoc` | 404 | 404 (đúng — không còn dùng) |
| `/simba/ca/dict/cadmku` | — | **200** |
| `/simba/ca/dict/cadmku/create` | — | **200** |
| `/simba/ca/vch/cavchca4` | 200 | **200** |
| `/simba/ca/vch/cavchca4/create` | 404 | **200** |
| `/simba/ca/vch/baono/phieubaono` | 404 | 404 (đúng — đã gộp) |

### Browser thật

| Trang | HTTP | Nội dung |
|---|---|---|
| `/simba/ca/vch/cavchca4` | 200 | title "Báo nợ - Tiền tệ", có form + danh sách **3 dòng**, 0 error |
| `/simba/ca/vch/cavchca4/create` | 200 | form đầy đủ (Số CT, Ngày CT, Diễn giải, Tài khoản), 0 error |
| Sidebar "Khế ước" | — | link `ca.dict.cadmku` → `/simba/ca/dict/cadmku` |

### Không hồi quy

| Trang | HTTP |
|---|---|
| `/simba` | 200 |
| `/simba/ca/vch/cavchca4` | 200 |
| `/simba/ca/vch/cavchca4/create` | 200 |
| `/simba/ca/dict/cadmku` | 200 |
| `/simba/ca/dict/cadmku/create` | 200 |
| `/simba/so/vch/sovchso3` | 200 |
| `/simba/po/vch/povchpo3` | 200 |
| `/simba/in/dict/indmkho` | 200 |

`php -l` toàn bộ 12 file: OK. Không còn `Kheuoc`/`Phieubaono` trong code (trừ test đã đổi tên).

---

## Liên quan

- [Task 437](437-bo-hardcode-smodel-cty.md) — bỏ hardcode `SModel::CTY`, thêm `CompanyCode`
- [`docs/PROJECT_CONVENTIONS.md`](../PROJECT_CONVENTIONS.md) §2 (namespace convention), §12 (đối xứng web↔API)
- [`docs/api/README.md`](../api/README.md) — kiến trúc API
