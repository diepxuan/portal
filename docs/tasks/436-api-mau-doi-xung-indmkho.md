# Task 436: API mẫu — đối xứng 1-1 với web (`In/Dict/Indmkho`)

## Status

**DONE** — PR mẫu để các API sau làm theo.

## Yêu cầu của Sếp

> "web sử dụng class `In/Dict/Indmkho`, thì api sẽ là `Api/V1/In/Dict/IndmkhoController.php`
> web route `/simba/in/dict/indmkho` thì api là `/api/v1/in/dict/indmkho`
> em làm pr mẫu đi"

## Convention đã triển khai

| | Web | API |
|---|---|---|
| Component | `src/Http/Livewire/In/Dict/Indmkho.php` | `src/Http/Api/V1/In/Dict/IndmkhoController.php` |
| Class | `Http\Livewire\In\Dict\Indmkho` | `Http\Api\V1\In\Dict\IndmkhoController` |
| Route name | `in.dict.indmkho` | `api.v1.in.dict.indmkho` |
| URI | `/simba/in/dict/indmkho` | `/api/v1/in/dict/indmkho` |
| Resource | view Blade | `Http/Resources/V1/In/Dict/IndmkhoResource.php` |
| Logic | → `Queries/In/Dict/IndmkhoQuery` | → **cùng** `Queries/In/Dict/IndmkhoQuery` |

## Files

### Mới

| File | Vai trò |
|---|---|
| `Queries/In/Dict/IndmkhoQuery.php` | **Nghiệp vụ** — `list()`, `findByCode()`. Gọi SP `asINGetDMKHO`. 1 nơi duy nhất. |
| `Http/Api/V1/In/Dict/IndmkhoController.php` | Controller API — mỏng: validate → Query → Resource |
| `Http/Resources/V1/In/Dict/IndmkhoResource.php` | Hợp đồng JSON — đổi tên cột SQL thành field ổn định, ép `ksd` → bool, ẩn cột nội bộ |

### Sửa

| File | Thay đổi |
|---|---|
| `Http/Livewire/In/Dict/Indmkho.php` | Bỏ `AsINGetDMKHO::call()` trực tiếp → inject `IndmkhoQuery` |
| `routes/api.php` | Thêm **auto-registration** theo convention (giống `routes/web.php`) |
| `docs/PROJECT_CONVENTIONS.md` §12 | Thêm mục "Đối xứng 1-1: web ↔ API" + "Tự động đăng ký route" |

## Điểm then chốt: auto-registration

**Không sửa `routes/api.php` khi thêm màn mới.** Route tự sinh:

```
src/Http/Api/V1/{Module}/{Kind}/{PascalSlug}Controller.php
  → api.v1.{module}.{kind}.{slug}         GET /api/v1/{module}/{kind}/{slug}
  → api.v1.{module}.{kind}.{slug}.show    GET /api/v1/{module}/{kind}/{slug}/{id}
```

Cùng cơ chế với `routes/web.php` (đã có từ trước cho Livewire). Nhờ vậy nhiều PR song song không conflict ở file route dùng chung.

## Verification — dữ liệu thật

### API

```bash
GET /api/v1/in/dict/indmkho
→ 200, 19 kho thật: CH01593, CH03166, CH05605, CH12827, K1, K2, K3,
  KCC, KCHO, KCT1, KKCN, KKH, KLTK, KSX, KVIN, KXE01593... 
  {"ma_kho":"K2","ten_kho":"Kho cửa hàng","dia_chi":"","dien_thoai":"","ksd":true}

GET /api/v1/in/dict/indmkho/K2
→ 200 {"ma_kho":"K2","ten_kho":"Kho cửa hàng","ksd":true}

GET /api/v1/in/dict/indmkho/K        ← prefix của K1/K2/K3…
→ 404 {"message":"Không tìm thấy kho 'K'."}   ✓ không khớp nhầm

GET /api/v1/in/dict/indmkho?ma_kho=K2
→ 200, lọc đúng 1 kết quả

GET /api/v1/in/dict/indmkho   (không token)
→ 401 {"message":"Unauthenticated."}
```

### Web không hồi quy

```
/simba/in/dict/indmkho → 200
  title: "Kho hàng [SimbaERP]"
  20 dòng dữ liệu thật (K1 "Kho 1", K2 "Kho cửa hàng"...)
  0 console error
```

Xác nhận web chuyển sang dùng `IndmkhoQuery` mà **không đổi hành vi**.

## Bài học áp dụng

| Bài học | Áp dụng trong code |
|---|---|
| SP là prefix search | `findByCode()` lọc lại khớp **chính xác** — `K2` đúng, `K` trả 404 |
| Không query Eloquent | Dùng `AsINGetDMKHO::call()` theo AGENTS.md §2 |
| Ẩn tên cột SQL khỏi app | `IndmkhoResource` map sang field ổn định |
| Controller mỏng | Không có nghiệp vụ trong controller — chỉ validate → Query → Resource |

## Mẫu cho các API tiếp theo

Khi làm danh mục/chứng từ tiếp theo, chỉ cần 4 bước:

1. Tạo `Queries/{Module}/{Kind}/{PascalSlug}Query.php` — nghiệp vụ + gọi SP
2. Tạo `Http/Resources/V1/{Module}/{Kind}/{PascalSlug}Resource.php` — shape JSON
3. Tạo `Http/Api/V1/{Module}/{Kind}/{PascalSlug}Controller.php` — validate → Query → Resource
4. Sửa web component sang inject Query (bỏ gọi SP trực tiếp)

Route tự sinh, không sửa `routes/api.php`.

## Liên quan

- `docs/PROJECT_CONVENTIONS.md` §12 — "Đối xứng 1-1: web ↔ API"
- `docs/api/README.md` §4 — kiến trúc logic song song
- `docs/api/ROADMAP.md` §2.1 — 11 danh mục cần làm theo mẫu này
