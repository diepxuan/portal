# Task 437: Bỏ hardcode `SModel::CTY` còn lại (52 chỗ)

## Status

**PENDING** — task này chỉ xử lý phần đã sửa trong PR #441 (services + API mẫu). 52 chỗ trong Livewire component còn lại làm sau.

## Bối cảnh

`SModel::CTY = '001'` là hằng số hardcode. Khi được dùng làm **fallback** (truyền `null`), nó che giấu trường hợp không xác định được công ty — code chạy như thể luôn có công ty `001`, dù user có thể thuộc công ty khác hoặc chưa liên kết SimbaERP.

Đã sửa trong PR #441:

| File | Thay đổi |
|---|---|
| `Services/CatalogService.php` | Thêm `selectedCompanyCode()` — migrate session nhiễm int, luôn ghi chuỗi |
| `Services/KhoaSo.php` | Bỏ fallback `SModel::CTY` → ném `KhoaSoException` (fail-fast) |
| `Services/SimbaVoucherMetadata.php` | Bỏ fallback → trả chuỗi rỗng để caller xử lý |
| `Http/Livewire/Si/Vch/Smks.php` | Bỏ 2 chỗ fallback |
| `Http/Livewire/System/CompanySelector.php` | Ghi session dạng chuỗi |
| `Queries/In/Dict/IndmkhoQuery.php` | Dùng trait `ResolvesCompany` |
| `SModel/sysCompanyModel.php` | `incrementing=false` + `keyType='string'` |

## Còn lại — 52 chỗ

| Nhóm file | Số chỗ |
|---|---:|
| `Http/Livewire/Component/Input*` (Chiphi, Httt, LoaiPhieu, Ngoaite...) | ~8 |
| `Http/Livewire/Po/**` | ~6 |
| `Http/Livewire/In/**` | ~5 |
| `Http/Livewire/So/**` | ~5 |
| `Http/Livewire/Co/**` | ~2 |
| Khác | ~26 |

Danh sách đầy đủ:

```bash
grep -rn "SModel::CTY" diepxuan/laravel-catalog/src/ | grep -v "^\s*\*"
```

## Cách sửa

Thay `'pMa_cty' => SModel::CTY,` bằng:

```php
'pMa_cty' => \CatalogService::company()?->ma_cty ?? throw new \RuntimeException(
    'Không xác định được mã công ty.'
),
```

Hoặc dùng trait có sẵn:

```php
use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
// ...
'pMa_cty' => $this->resolveCompanyCode(),
```

## Điều kiện DONE

1. `grep -rn "SModel::CTY" diepxuan/` chỉ còn trong docblock/comment, không có code.
2. Tất cả màn hình web verify bằng browser: 200, dữ liệu đúng.
3. `phpunit` pass.
4. Cập nhật task doc này + `_index.md`.

## Rủi ro

- Sửa 52 chỗ ảnh hưởng nhiều màn hình → phải verify từng màn bằng browser.
- Nếu một component không lấy được company (user chưa liên kết Simba) → sẽ throw. Cần đảm bảo UI có xử lý lỗi, không trắng trang.

## Liên quan

- PR #441 — sửa bug `ma_cty` bị cast int + bỏ hardcode ở tầng service
- `docs/PROJECT_CONVENTIONS.md` §12
