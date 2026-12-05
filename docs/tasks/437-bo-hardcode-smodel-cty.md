# Task 437: Bỏ hardcode `SModel::CTY` + sửa cast sai khóa chính toàn bộ SModel

## Status

**IN PROGRESS** — PR đang làm, phần lớn đã xong, còn 52 chỗ `SModel::CTY` trong Livewire.

## Phần 1 — Bug khóa chính bị cast sai (NGHIÊM TRỌNG, đã sửa)

### Phát hiện

`SModel` cha khai báo:

```php
public $incrementing = true;
protected $keyType = 'int';
```

Laravel **chỉ cast primary key khi `incrementing = true`**:

```php
// HasAttributes::getCasts()
if ($this->getIncrementing()) {
    return array_merge([$this->getKeyName() => $this->getKeyType()], $this->casts);
}
```

→ **Mọi SModel có PK là chuỗi đều bị cast sang int.**

### Bằng chứng đo được

| Model | Raw | `->$pk` trả | `getKey()` |
|---|---|---|---|
| `InDmKhoModel` (PK `ma_kho`) | `"K2"` | **`0`** | **`0`** |
| `InDmVtModel` (PK `ma_vt`) | `"ANHDD09"` | **`0`** | **`0`** |
| `sysCompanyModel` (PK `ma_cty`) | `"001"` | **`1`** | **`1`** |

### Quy mô — quét toàn bộ 296 SModel

| Kết quả | Số model |
|---|---:|
| PK chuỗi **bị cast sai** | **269** |
| PK chuỗi OK | 7 |
| Bỏ qua (PK=`id`, kiểu ngày, không load được) | 166 |
| **Còn sai sau khi sửa gốc** | **7** (đều là PK số thật: `nam`, `stt`, `ID`, `Changeset`, `dashid`) |

**Nhóm PK bị ảnh hưởng nặng nhất:**

| PK | Số model | Kiểu thật (simba-docs) |
|---|---:|---|
| `stt_rec` | 74 | `NVARCHAR (20)` |
| `mau` | 33 | `NVARCHAR (10)` |
| `Id` | 17 | chuỗi |
| `code_name` | 9 | `NVARCHAR (50)` |
| `ma_ct` | 8 | `NVARCHAR` |
| `menuid` | 6 | `NVARCHAR (8)` |
| + 60+ PK khác | ~190 | `NVARCHAR` |

### Xác nhận không có IDENTITY

```bash
grep -rl "IDENTITY" simba-docs/tables/*.md | wc -l
# 0
```

**Không bảng nào trong SimbaERP dùng IDENTITY.** Khóa chính luôn là mã nghiệp vụ `NVARCHAR`.

### Sửa gốc — 1 chỗ thay vì 269 file

`diepxuan/laravel-simba/src/SModel/SModel.php`:

```php
public $incrementing = false;    // trước: true
protected $keyType = 'string';   // trước: 'int'
```

**Kết quả quét lại:** 269 sai → **7 sai** (7 cái còn lại là PK số thật, đúng).

### Model đã có config đúng trước đó (không cần sửa)

- `ArDmKhModel` — `incrementing=false`, `keyType='string'`
- `sysUserInfoModel` — `incrementing=false`, `keyType='string'`
- `GlCtModel`, `InPh3Model` — `incrementing=false`

---

## Phần 2 — Bỏ hardcode `SModel::CTY` (ĐANG LÀM)

`SModel::CTY = '001'` là hằng số hardcode. Khi dùng làm **fallback**, nó che giấu trường hợp không xác định được công ty.

### Đã sửa

| File | Thay đổi |
|---|---|
| `Services/CatalogService.php` | `selectedCompanyCode()` — migrate session nhiễm int tại chỗ, luôn ghi chuỗi |
| `Services/KhoaSo.php` | Bỏ fallback → ném `KhoaSoException` (fail-fast) |
| `Services/SimbaVoucherMetadata.php` | Bỏ fallback → trả chuỗi rỗng |
| `Http/Livewire/Si/Vch/Smks.php` | Bỏ 2 chỗ fallback |
| `Http/Livewire/System/CompanySelector.php` | Ép chuỗi khi ghi session |
| `Queries/In/Dict/IndmkhoQuery.php` | Dùng trait `ResolvesCompany` |
| `Queries/Concerns/ResolvesCompany.php` | **Mới** — `resolveCompanyCode()`, `assertCompanyAccess()` |
| `Exceptions/CompanyAccessDeniedException.php` | **Mới** — trả 403 |

### Còn lại — 52 chỗ

Chạy lệnh sau để lấy danh sách đầy đủ hiện tại:

```bash
grep -rn "SModel::CTY" diepxuan/laravel-catalog/src/ | grep -v "^\s*\*"
```

Nhóm chính:

| Nhóm | Số chỗ |
|---|---:|
| `Http/Livewire/Component/Input*` | ~8 |
| `Http/Livewire/Po/**` | ~6 |
| `Http/Livewire/In/**` | ~5 |
| `Http/Livewire/So/**` | ~5 |
| `Http/Livewire/Co/**` | ~2 |
| Khác | ~26 |

### Cách sửa

```php
// Trước
'pMa_cty' => SModel::CTY,

// Sau — cách 1: dùng trait
use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
'pMa_cty' => $this->resolveCompanyCode(),

// Sau — cách 2: trực tiếp
'pMa_cty' => \CatalogService::company()?->ma_cty ?? throw new \RuntimeException(
    'Không xác định được mã công ty.'
),
```

---

## Test

`tests/Unit/Packages/Catalog/MaCtyKeyTypeTest.php` — **19 tests, 35 assertions, OK**

| Nhóm test | Nội dung |
|---|---|
| Cấu hình model | `sysCompanyModel` không incrementing, keyType string, PK đúng |
| Cơ chế cast | Chứng minh `incrementing=true` làm `'001'` → `1`; model đã sửa giữ `'001'` |
| Chuẩn hoá mã | `'1'` → `'001'`, `'001'` giữ nguyên, trim, mã chữ không pad, rỗng ném lỗi |
| Phân quyền | Cho phép công ty trong scope, chặn công ty lạ (403), bỏ qua khi user chưa liên kết |
| Chống tái phát | 5 model PK chuỗi phải có `incrementing=false` + `keyType='string'` |

---

## Verify (browser thật + HTTP)

| Trang/API | Kết quả |
|---|---|
| `/api/v1/me` | `"ma_cty":"001"` ✓ |
| `/api/v1/in/dict/indmkho` | 200, 19 kho |
| `/api/v1/in/dict/indmkho/K2` | 200 |
| `?ma_cty=999` | **403** |
| `/simba` | 200 |
| `/simba/in/dict/indmkho` | 200, 20 dòng |
| `/simba/in/dict/indmvt` | 200, **3663 dòng**, 0 error |
| `/simba/so/dict/ardmkh` | 200, **666 dòng**, 0 error |
| `/simba/so/vch/sovchso3` | 200 |
| `/simba/si/vch/smks` | 200 |
| `/hethong/company` | 200 |

## Điều kiện DONE

- [x] Sửa gốc `SModel` (`incrementing=false`, `keyType='string'`)
- [x] Quét xác nhận: 269 → 7 (7 là PK số thật)
- [x] Bỏ hardcode ở tầng service (6 file)
- [x] Test 19 cases pass
- [x] Verify browser: 6 trang + API đều OK
- [ ] Bỏ 52 chỗ `SModel::CTY` trong Livewire component
- [ ] Verify từng màn hình sau khi sửa

## Rủi ro

- Sửa 52 chỗ ảnh hưởng nhiều màn → verify từng cái bằng browser.
- Component không lấy được company (user chưa liên kết Simba) → sẽ throw, cần UI xử lý lỗi, không trắng trang.
- Sửa `SModel` base ảnh hưởng 296 model → đã quét + verify 6 màn đại diện.

## Liên quan

- PR #440 — fix `ma_cty` cast int (đã merge)
- `docs/PROJECT_CONVENTIONS.md` §12
