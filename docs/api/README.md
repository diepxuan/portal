# Portal API Documentation

> Tài liệu API của Portal — hiện trạng và định hướng.
>
> Cập nhật: 2026-11-28 · Phạm vi: toàn bộ API hiện có + kiến trúc đề xuất cho web & app.

---

## 0. TL;DR — Hiện trạng API

| Mục | Trạng thái |
|---|---|
| **API đang chạy được** | **0 endpoint** |
| API stub (trả 501) | 10 endpoint (`products`, `categories`) |
| API hỏng (lỗi runtime) | 5 endpoint (`SoPh3`) |
| Auth cho API | Chưa cấu hình — mọi request bị `302` redirect về `/login` |
| Số màn hình đã port (nguồn API tương lai) | **138 route**, ~155 Livewire component |

**Kết luận: Portal hiện là ứng dụng web thuần (Livewire server-rendered). Chưa có API thực chất để app mobile dùng được.**

---

## 1. Kiến trúc hiện tại

### 1.1. Mô hình

```
┌──────────────────────────────────────────────┐
│  Browser                                     │
│    ↕ HTML + Livewire AJAX (POST /livewire)   │
├──────────────────────────────────────────────┤
│  Laravel 11 + Livewire 3 + Alpine.js         │
│    ├─ 138 route web (/simba/{module}/{kind}/)│
│    ├─ Livewire component (server-rendered)   │
│    └─ Stored Procedure wrapper → SQL Server  │
└──────────────────────────────────────────────┘
```

- **Toàn bộ UI render phía server** qua Livewire. Không có lớp JSON API cho client.
- Dữ liệu đi trực tiếp từ Livewire component → SP wrapper (`diepxuan/laravel-simba/src/StoredProcedures/`) → SQL Server.
- Không có tầng Resource / DTO / Transformer trung gian.

### 1.2. Điểm mạnh

| Điểm | Chi tiết |
|---|---|
| Domain model đầy đủ | 14 package `diepxuan/*`, ~155 Livewire component, bám sát SimbaERP gốc |
| SP wrapper có kiểu | Mỗi SP có class riêng trong `laravel-simba/src/StoredProcedures/`, tham số đặt tên rõ |
| Nguồn sự thật rõ | `simba-docs/` mount readonly, mọi bảng/SP/field đều có tài liệu |
| Auth sẵn | Jetstream + Fortify + Sanctum đã cài (`laravel/sanctum ^4.0`) |

### 1.3. Điểm yếu cho app mobile

| Vấn đề | Hệ quả |
|---|---|
| **Không có JSON API** | App không lấy được dữ liệu |
| Logic nằm trong Livewire component | Không tái sử dụng được — phải viết lại cho API |
| Validate + tính toán gắn với `wire:model` | Không tách được khỏi tầng HTTP session |
| Auth bằng session cookie | App mobile cần token, không dùng được cookie |
| Response SP trả raw row | App phải biết tên cột SQL, dễ vỡ khi SP đổi |

---

## 2. API hiện có (đầy đủ)

### 2.1. Bảng tổng hợp

| Method | URI | Route name | Controller | Trạng thái |
|---|---|---|---|---|
| GET | `/api/user` | (closure) | `routes/api.php` | ❌ 302 → `/login` |
| GET | `/api/v1/SoPh3` | `SoPh3.index` | `SoPh3Controller@index` | ❌ **500 — lỗi code** |
| POST | `/api/v1/SoPh3` | `SoPh3.store` | `SoPh3Controller@store` | ❌ rỗng (void) |
| GET | `/api/v1/SoPh3/{SoPh3}` | `SoPh3.show` | `SoPh3Controller@show` | ❌ rỗng (void) |
| PUT/PATCH | `/api/v1/SoPh3/{SoPh3}` | `SoPh3.update` | `SoPh3Controller@update` | ❌ rỗng (void) |
| DELETE | `/api/v1/SoPh3/{SoPh3}` | `SoPh3.destroy` | `SoPh3Controller@destroy` | ❌ rỗng (void) |
| GET | `/api/v1/products` | `api.product.index` | `CatalogController@index` | ⚠️ **501 Not Implemented** |
| POST | `/api/v1/products` | `api.product.store` | `CatalogController@store` | ⚠️ 501 |
| GET | `/api/v1/products/{product}` | `api.product.show` | `CatalogController@show` | ⚠️ 501 |
| PUT/PATCH | `/api/v1/products/{product}` | `api.product.update` | `CatalogController@update` | ⚠️ 501 |
| DELETE | `/api/v1/products/{product}` | `api.product.destroy` | `CatalogController@destroy` | ⚠️ 501 |
| GET | `/api/v1/categories` | `api.category.index` | `CategoryController@index` | ⚠️ 501 |
| POST | `/api/v1/categories` | `api.category.store` | `CategoryController@store` | ⚠️ 501 |
| GET | `/api/v1/categories/{category}` | `api.category.show` | `CategoryController@show` | ⚠️ 501 |
| PUT/PATCH | `/api/v1/categories/{category}` | `api.category.update` | `CategoryController@update` | ⚠️ 501 |
| DELETE | `/api/v1/categories/{category}` | `api.category.destroy` | `CategoryController@destroy` | ⚠️ 501 |

### 2.2. Chi tiết từng nhóm

#### 2.2.1. `GET /api/user`

```php
// routes/api.php
Route::get('/user', fn (Request $request) => $request->user())->middleware('auth:sanctum');
```

- Middleware `auth:sanctum` nhưng **Sanctum chưa cấu hình cho API token** (`config/sanctum.php` chỉ có `guard => ['web']`).
- Request không có session cookie → Sanctum không authenticate được → Laravel redirect `302 /login`.
- **Không dùng được cho app.**

#### 2.2.2. `api/v1/SoPh3` — hỏng hoàn toàn

[`SoPh3Controller.php`](../diepxuan/laravel-catalog/src/Http/Api/SoPh3Controller.php):

```php
class SoPh3Controller extends Controller
{
    public function index(Request $request)
    {
        return SoPh3::getAsSoFilt3([        // ← SoPh3 class KHÔNG được import
            'pMa_Cty'   => \CatalogService::company()->id,
            'pNgay_Ct1' => \CatalogService::timerFrom(),
            'pNgay_Ct2' => \CatalogService::timerTo(),
            'pMa_CT'    => $this->pMa_CT,   // ← property KHÔNG khai báo
            'pMa_Kh'    => $this->pMa_Kh,   // ← property KHÔNG khai báo
            'pMa_Nt'    => $this->pMa_Nt,
            'pMa_Bp'    => $this->pMa_Bp,
        ]);
    }

    public function store(Request $request): void {}   // ← rỗng
    public function show(string $id): void {}           // ← rỗng
    public function update(Request $request, string $id): void {}
    public function destroy(string $id): void {}
}
```

**3 lỗi chặn:**
1. `SoPh3` không được `use` — fatal error `Class not found`
2. `$this->pMa_CT`, `$this->pMa_Kh`, `$this->pMa_Nt`, `$this->pMa_Bp` không khai báo — `Undefined property`
3. 4/5 method là `void` — không trả response, Laravel trả empty body

→ Toàn bộ nhóm này **không chạy được**, cần viết lại từ đầu.

#### 2.2.3. `api/v1/products`, `api/v1/categories` — stub 501

[`CatalogController.php`](../diepxuan/laravel-catalog/src/Http/Controllers/CatalogController.php):

```php
public function index(): JsonResponse
{
    return response()->json(['message' => 'Catalog API is not implemented.'], 501);
}
```

Cả 5 method đều trả 501. **Đây là scaffolding cố ý** — chưa implement. Tên `products`/`categories` cũng không khớp nghiệp vụ SimbaERP (nên là `vat-tu` / `nhom-vat-tu` theo `INDMVt`, `INDMNHVT`).

### 2.3. Lỗi hạ tầng API

| Lỗi | Chi tiết | Ảnh hưởng |
|---|---|---|
| **Không có API authentication** | `config/sanctum.php` `guard => ['web']`; Sanctum chưa bật `HasApiTokens` cho model `User` | Không thể cấp token cho app |
| **`auth:sanctum` redirect thay vì 401** | Laravel mặc định redirect route không có header `Accept: application/json` | App nhận HTML login thay vì JSON error |
| **Không có CORS cho app** | `config/cors.php` chưa cấu hình origin cho mobile | App gọi bị chặn |
| **Không có versioning policy** | `/api/v1` có tồn tại nhưng không có quy ước breaking change | Khó tiến hoá API |
| **Không có rate limiting** | Chưa cấu hình `throttle` cho API | Dễ bị abuse |

---

## 3. Nguồn dữ liệu cho API tương lai

### 3.1. Màn hình đã port — theo module

Route web hiện có (`_simba-source` prefix), là danh mục chức năng sẽ cần API:

| Module | Số route | Bao gồm |
|---|---:|---|
| **GL** — Tổng hợp | 37 | 36 báo cáo + 1 danh mục tài khoản |
| **SO** — Bán hàng | 28 | 15 báo cáo + 9 danh mục + 4 chứng từ |
| **PO** — Mua hàng | 18 | 11 báo cáo + 4 danh mục + 3 chứng từ |
| **CA** — Tiền mặt/NH | 18 | 8 báo cáo + 6 danh mục + 4 chứng từ |
| **IN** — Tồn kho | 15 | 10 báo cáo + 5 danh mục |
| **FA** — Tài sản | 7 | 7 báo cáo |
| **CO** — Giá thành | 5 | 3 báo cáo + 1 danh mục + 1 xử lý |
| **SI** — Hệ thống | 5 | 5 chứng từ/tiện ích |
| **Tổng** | **133** | |

### 3.2. Component Livewire theo module

| Module | Component | Đại diện |
|---|---:|---|
| GL | 37 | `Gl\Dict\Ardmkh` (tài khoản), `Gl\Rpt\*` (36 báo cáo) |
| SO | 24 | `So\Vch\Sovchso3` (hóa đơn BH), `So\Dict\Ardmkh` (KH), `So\Rpt\Sorptbk01` |
| CA | 17 | `Ca\Vch\Phieuthu/Phieuchi` (thu/chi), `Ca\Dict\Ardmkh` (nhân viên) |
| IN | 16 | `In\Dict\Indmvt` (vật tư), `In\Rpt\Inrptcd02` (tồn kho) |
| PO | 16 | `Po\Vch\Povchpo3` (hóa đơn MH), `Po\Dict\Ardmkh` (NCC) |
| System | 14 | `SimbaPage`, `SimbaErpMenus`, `CompanySelector`, ... |
| Component (dùng chung) | 13 | Input lookup: `InputKhachhang`, `InputTaikhoan`, `InputIndmvt`, ... |
| FA | 7 | `Fa\Rpt\*` (báo cáo TSCĐ) |
| Co | 5 | `Co\Rpt\*`, `Co\Dict\*` |
| Si | 4 | `Si\Vch\Smks` (khóa sổ), `Si\Vch\YearSelector` |
| Home | 1 | Dashboard |

### 3.3. Đối tượng dữ liệu cốt lõi (domain objects)

Dựa trên các màn hình đã port, các **resource** mà app sẽ cần:

| Resource | Nguồn SimbaERP | Màn hình web hiện có |
|---|---|---|
| **Khách hàng** | `ArDmKh` (`iskh=1`) | `So\Dict\Ardmkh`, `Po\Dict\Ardmkh`, `Ca\Dict\Ardmkh` |
| **Nhà cung cấp** | `ArDmKh` (`isncc=1`) | `Po\Dict\Ardmkh` (dùng chung `Po\Dict\ArdmkhForm`) |
| **Nhân viên** | `ArDmKh` (`isnv=1`) | `Ca\Dict\Ardmkh` |
| **Vật tư** | `InDmVt` | `In\Dict\Indmvt` |
| **Kho** | `InDmKho` | `In\Dict\Indmkho` |
| **Tài khoản** | `GlDmTk` | `Gl\Dict\Ardmkh` |
| **Ngoại tệ** | `SiDmNt` | `Component\InputNgoaite` |
| **HTTT** | `SiDmHttt` | `Component\InputHttt` |
| **Hóa đơn bán hàng (SO3)** | `SoPh3` + `SoCt3` | `So\Vch\Sovchso3` + `Sovchso3Edit` |
| **Hóa đơn mua hàng (PO3)** | `PoPh3` + `PoCt3` | `Po\Vch\Povchpo3` + `Povchpo3Edit` |
| **Phiếu thu/chi (CA1/CA2)** | `CaPh1` + `CaCt1` | `Ca\Vch\Phieuthu`, `Ca\Vch\Phieuchi` |
| **Bảng kê bán hàng** | `asSORptBK01` | `So\Rpt\Sorptbk01` |
| **Sổ chi tiết công nợ KH** | `asARRptBCCN01` | `So\Rpt\Arrptbccn01` |
| **Sổ chi tiết công nợ NCC** | `asARRptBCCN01SL` | `Po\Rpt\Arrptbccn01Sl` |
| **Báo cáo tồn kho** | `asINRptCD02` | `In\Rpt\Inrptcd02` |
| **Khóa sổ liệu kỳ** | `SiSetup.ngay_ks` | `Si\Vch\Smks` + service `KhoaSo` |
| **Chọn năm làm việc** | `SiChangeFY` | `Si\Vch\YearSelector` |
| **Chọn công ty** | `SysCompany` | `System\CompanySelector` |

Chi tiết bảng/cột: xem `simba-docs/tables/`.

---

## 4. Kiến trúc đề xuất — logic song song phục vụ web & app

> Phần này là **đề xuất**, chưa implement. Xem báo cáo kèm theo để biết phân tích chi tiết và lộ trình.
>
> **App dùng Expo (React Native)** — xem hướng dẫn tích hợp cụ thể: [`EXPO.md`](EXPO.md).

### 4.1. Nguyên tắc

**Một nguồn logic duy nhất** — web (Livewire) và app (API) cùng gọi vào tầng Service/Action. Không viết lại nghiệp vụ hai lần.

```
┌─────────────────────┐        ┌──────────────────────┐
│  WEB (Livewire)     │        │  APP (Mobile)        │
│  Blade + Alpine     │        │  iOS / Android / RN  │
└──────────┬──────────┘        └──────────┬───────────┘
           │                              │
           │  Livewire action             │  HTTP JSON
           │                              │  (Sanctum token)
           ▼                              ▼
┌────────────────────────────────────────────────────────┐
│  Application Layer — DÙNG CHUNG                        │
│                                                        │
│  Actions/      (1 use-case = 1 class, có validate)     │
│  Queries/      (read-model cho list/report)            │
│  Services/     (KhoaSo, tính toán, nghiệp vụ phức tạp) │
│  Data/         (DTO vào/ra, không lộ Eloquent)         │
│  Resources/    (JSON shape cho API)                    │
└────────────────────────┬───────────────────────────────┘
                         ▼
┌────────────────────────────────────────────────────────┐
│  Domain / Infrastructure — ĐÃ CÓ                        │
│  StoredProcedures/*  (asSOInsPH3, asARGetDMKH, ...)    │
│  Models/Simba/*      (ArDmKh, InDmVt, SoPh3, ...)      │
│  KhoaSo, SimbaMetadataService, CatalogService          │
└────────────────────────┬───────────────────────────────┘
                         ▼
                  SQL Server (SimbaERP)
```

### 4.2. Cấu trúc thư mục đề xuất

```
diepxuan/laravel-catalog/src/
├── Actions/                     ← MỚI: 1 use-case = 1 class
│   ├── So/Vch/
│   │   ├── CreateSoPh3Action.php
│   │   ├── UpdateSoPh3Action.php
│   │   └── DeleteSoPh3Action.php
│   ├── Ar/Dict/
│   │   ├── SaveDoiTuongAction.php      (dùng cho KH/NCC/NV)
│   │   └── DeleteDoiTuongAction.php
│   └── ...
├── Queries/                     ← MỚI: read-model
│   ├── So/Vch/ListSoPh3Query.php
│   ├── Ar/Dict/GetDoiTuongQuery.php
│   └── ...
├── Data/                        ← MỚI: DTO
│   ├── SoPh3Data.php
│   ├── DoiTuongData.php
│   └── ...
├── Http/
│   ├── Api/V1/                  ← MỚI: versioned controllers
│   │   ├── SoPh3Controller.php
│   │   ├── DoiTuongController.php
│   │   └── ...
│   ├── Requests/Api/V1/         ← MỚI: FormRequest cho API
│   ├── Resources/V1/            ← MỚI: JsonResource
│   │   ├── SoPh3Resource.php
│   │   └── DoiTuongResource.php
│   └── Livewire/                ← ĐÃ CÓ: giữ nguyên, chỉ đổi sang gọi Action
└── Services/                    ← ĐÃ CÓ: KhoaSo, CatalogService, ...
```

### 4.3. Ví dụ minh hoạ — cùng 1 logic cho web + API

**Bước 1: Action (dùng chung)**

```php
// Actions/So/Vch/UpdateSoPh3Action.php
final class UpdateSoPh3Action
{
    public function __construct(private readonly KhoaSo $khoaSo) {}

    public function execute(SoPh3Data $data): SoPh3Result
    {
        // Nghiệp vụ — CHỈ viết 1 lần
        $this->khoaSo->assertDocumentDateNotLocked($data->ngay_ct);

        DB::beginTransaction();
        try {
            AsSOUpdPH3::call($data->toHeaderPayload());
            AsSODelCT3::call(['pStt_rec' => $data->stt_rec]);
            foreach ($data->chi_tiet as $row) {
                AsSOInsCT3::call($row->toPayload($data->stt_rec));
            }
            DB::commit();
            return SoPh3Result::success($data->stt_rec);
        } catch (Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
```

**Bước 2: Livewire (web) gọi Action**

```php
// Http/Livewire/So/Vch/Sovchso3Edit.php
public function submit(UpdateSoPh3Action $action): void
{
    $this->validate();
    try {
        $result = $action->execute(SoPh3Data::fromLivewire($this));
        $this->redirect(simbaroute('so.vch.sovchso3'));
    } catch (KhoaSoException $e) {
        $this->addError('pNgay_ct', $e->getMessage());
    }
}
```

**Bước 3: API (app) gọi cùng Action**

```php
// Http/Api/V1/SoPh3Controller.php
public function update(UpdateSoPh3Request $request, string $id, UpdateSoPh3Action $action): SoPh3Resource
{
    $result = $action->execute(SoPh3Data::fromApiRequest($request, $id));

    return new SoPh3Resource($result);
}
```

**Bước 4: Resource (JSON shape)**

```php
// Http/Resources/V1/SoPh3Resource.php
public function toArray(Request $request): array
{
    return [
        'id'       => $this->stt_rec,
        'so_ct'    => $this->so_ct,
        'ngay_ct'  => $this->ngay_ct?->toDateString(),
        'ma_kh'    => $this->ma_kh,
        'ten_kh'   => $this->ten_kh,
        't_tt_nt'  => (float) $this->t_tt_nt,
        'chi_tiet' => SoPh3CtResource::collection($this->chi_tiet),
    ];
}
```

> **Điểm mấu chốt:** nghiệp vụ (`KhoaSo` guard, transaction, gọi SP) nằm **duy nhất trong Action**. Web và API chỉ là 2 adapter mỏng.

### 4.4. Ma trận tác động

| Thành phần | Hiện tại | Sau refactor | Công sức |
|---|---|---|---|
| SP wrapper (`StoredProcedures/`) | ✅ Đã có | Giữ nguyên | **0** |
| Model Simba (`Models/Simba/`) | ✅ Đã có | Giữ nguyên | **0** |
| Service nghiệp vụ (`KhoaSo`, `CatalogService`) | ✅ Đã có | Giữ nguyên | **0** |
| Livewire component | Logic nằm trong component | Đổi sang gọi Action | **Trung bình** — refactor từng màn hình khi có API tương ứng |
| Action / Query / DTO | ❌ Chưa có | Viết mới | **Cao** — nhưng đầu tư 1 lần |
| API Controller / Resource | ❌ Stub/hỏng | Viết mới | **Trung bình** — mỏng nếu đã có Action |
| Auth token | ❌ Chưa cấu hình | Bật Sanctum `HasApiTokens` | **Thấp** |

---

## 5. Lộ trình đề xuất

> ⚠️ **Thuật ngữ:** các "Phase" trong mục này là **lộ trình API** (0 → 1 → 2 → 3),
> KHÔNG liên quan tới **"Phase 1" của task board** (`docs/tasks/phase 1/` — giai đoạn
> mở rộng chức năng Portal sau khi port xong). Hai khái niệm độc lập, đừng gộp.

### Phase 0 — Sửa nền tảng API (bắt buộc trước mọi thứ)

| # | Việc | Ghi chú |
|---|---|---|
| 0.1 | Bật `HasApiTokens` cho `App\Models\User` | Sanctum |
| 0.2 | Cấu hình `config/sanctum.php` + `config/cors.php` | Cho phép app gọi |
| 0.3 | Middleware trả **401 JSON** thay vì redirect khi không có token | Thêm `Accept: application/json` handling |
| 0.4 | Xoá `SoPh3Controller` hỏng + 2 stub controllers (`products`/`categories`) | Không giữ code chết |
| 0.5 | Đặt quy ước versioning `/api/v1`, đặt tên theo nghiệp vụ Simba | Vd `doi-tuong`, `vat-tu`, không dùng `products` |

### Phase 1 — API đọc (app chỉ xem)

Ưu tiên: app cần **xem** trước khi **sửa**.

| # | Endpoint đề xuất | Nguồn | Ghi chú |
|---|---|---|---|
| 1.1 | `GET /api/v1/me` | `SysUserInfo` | Thông tin user + công ty + năm |
| 1.2 | `GET /api/v1/doi-tuong` | `AsARGetDMKH` | Lọc `module=ar/ap/ca` — dùng chung KH/NCC/NV |
| 1.3 | `GET /api/v1/doi-tuong/{ma_kh}` | `AsARGetDMKH` | **Phải lọc khớp chính xác** (bài học prefix search) |
| 1.4 | `GET /api/v1/vat-tu` | `AsINGetDMVT` | Danh mục vật tư |
| 1.5 | `GET /api/v1/kho` | `AsINGetDMKHO` | Danh mục kho |
| 1.6 | `GET /api/v1/tai-khoan` | `AsGLGetDMTK` | Danh mục tài khoản |
| 1.7 | `GET /api/v1/hoa-don-ban` | `asSoFilt3` | List SO3, có filter kỳ/KH |
| 1.8 | `GET /api/v1/hoa-don-ban/{stt_rec}` | `asSOGetPH3` + `asSOGetCT3` | Chi tiết + dòng hàng |
| 1.9 | `GET /api/v1/hoa-don-mua` | `asPOFilt3` | List PO3 |
| 1.10 | `GET /api/v1/cong-no/khach-hang` | `asARRptBCCN01` | Sổ chi tiết công nợ KH |
| 1.11 | `GET /api/v1/ton-kho` | `asINRptCD02` | Báo cáo tồn kho |

### Phase 2 — API ghi (app thao tác)

| # | Endpoint | Rủi ro cần xử lý |
|---|---|---|
| 2.1 | `POST/PUT /api/v1/hoa-don-ban` | Transaction header+detail, `KhoaSo` guard |
| 2.2 | `POST/PUT /api/v1/phieu-thu`, `/phieu-chi` | `KhoaSo` guard |
| 2.3 | `POST/PUT /api/v1/doi-tuong` | 35 cột NOT NULL (bài học ARDMKH), cờ `iskh/isncc/isnv` |
| 2.4 | `POST /api/v1/hoa-don-ban/{id}/post-gl` | Kiểm tra kỳ khóa sổ, idempotency |

### Phase 3 — Đồng bộ offline (nếu app cần)

| # | Việc |
|---|---|
| 3.1 | Thiết kế `updated_at` / sync token cho mỗi resource |
| 3.2 | Endpoint `GET /api/v1/sync?since=` trả delta |
| 3.3 | Xử lý conflict khi app sửa offline |

---

## 5b. Ngữ cảnh công ty và năm — header `X-Company-Id` / `X-Year`

### Cách hoạt động

Client gửi 2 header ở **mỗi request** để chỉ định ngữ cảnh làm việc:

| Header | Giá trị | Ghi chú |
|---|---|---|
| `X-Company-Id` | mã công ty `NVARCHAR(3)`, vd `001` | Gửi `1` cũng được — server chuẩn hoá thành `001` |
| `X-Year` | năm làm việc, 2006–2100 | |

**Không bắt buộc.** Thiếu header thì server rơi về session/năm hiện tại (giống web).

**Response luôn trả lại 2 header** để client đối chiếu ngữ cảnh đang dùng.

### Ví dụ

```bash
curl http://portal.diepxuan.corp/api/v1/in/dict/indmkho   -H "Authorization: Bearer <token>"   -H "X-Company-Id: 001"   -H "X-Year: 2026"
```

```
HTTP/1.1 200 OK
X-Company-Id: 001
X-Year: 2026
```

### Xử lý lỗi

| Trường hợp | HTTP | `error` |
|---|---|---|
| `X-Year` ngoài 2006–2100 | **422** | `invalid_context_header` |
| `X-Year` không phải số | **422** | `invalid_context_header` |
| `X-Company-Id` dài hơn 3 ký tự | **422** | `invalid_context_header` |
| `X-Company-Id` ngoài quyền user | **403** | `company_forbidden` |

### Luồng dành cho app

```
1. POST /api/v1/auth/token          → nhận token
2. GET  /api/v1/me                  → nhận company + companies + year
3. Lưu company/year vào storage (SecureStore/AsyncStorage)
4. Mỗi request sau: gửi X-Company-Id + X-Year
```

### Thiết kế stateless

API **không ghi session** — client tự nhớ company/year. Nhờ vậy:
- 1 token dùng được nhiều công ty (miễn user có quyền)
- Không phụ thuộc cookie
- Client đổi công ty chỉ cần đổi header, không cần gọi API đổi

### Kiến trúc

| Thành phần | Vai trò |
|---|---|
| `Support\RequestContext` | Đọc header → validate → cache theo request |
| `Http\Middleware\ResolveApiContext` | Áp context cho route API, trả lại header trong response |
| `Support\CompanyCode::current()` | Đọc qua `RequestContext` (nên tự nhận header) |
| `CatalogService::year()` | Đọc `X-Year` khi request là `api/*` |

---

## 5c. Guard nghiệp vụ — `KhoaSo` và `ksd` với danh mục

### `KhoaSo` (khoá sổ) — **KHÔNG áp cho danh mục**

`KhoaSo` chỉ áp cho **chứng từ có ngày hạch toán** (`ngay_ct`, `ngay_lct`) — vì
khoá sổ chặn việc ghi sổ kế toán, không liên quan tới sửa tên danh mục.

**Bằng chứng:** web cũng không áp. Không có màn `{Module}/Dict/*` nào gọi `KhoaSo`:

```bash
grep -rln "KhoaSo" diepxuan/laravel-catalog/src/Http/Livewire/*/Dict/*.php   →  0
```

Nếu áp `KhoaSo` cho danh mục sẽ **chặn nhầm**: sửa tên khách hàng tháng 12 không
được phép vì đã khoá sổ tháng 1 — vô lý về nghiệp vụ.

`KhoaSo` sẽ áp ở API **chứng từ** (`/api/v1/{mod}/vch/*`) khi port nhóm đó.

### `ksd` (khoá sử dụng) — **lưu và trả về, KHÔNG chặn**

`ksd = 1` = không sử dụng. API:

| Hành vi | Có làm |
|---|---|
| Nhận `ksd` từ client (POST/PUT) | ✅ |
| Trả `ksd` dạng boolean trong resource | ✅ |
| Cho phép lọc `?ksd=0` / `?ksd=1` | ✅ |
| **Chặn** sửa/xoá bản ghi có `ksd=1` | ❌ |

**Lý do không chặn:** web cũng không chặn — chỉ hiển thị. `ksd` là cờ để **lọc**
khi lookup (form chứng từ chỉ hiện danh mục `ksd=0`), không phải cổng ghi.

**Bằng chứng:** `grep -rn "ksd" .../Livewire/{Po,So}/Dict/*.php` → chỉ map dữ
liệu để hiển thị, không có `throw` hay `abort`.

Nếu sau này Sếp muốn chặn (`ksd=1` không cho sửa), đó là **quyết định nghiệp vụ
mới** — cần sửa cả web lẫn API để đối xứng, không nên chỉ sửa API.

---

## 5d. Kiểm thử API — 2 tầng

### Vì sao cần 2 tầng

API Portal gọi **Stored Procedure SQL Server** thật. Môi trường CI là
`ubuntu-latest` (GitHub-hosted) nên **không thể** kết nối `sql.diepxuan.corp`
hay gọi `portal.diepxuan.corp` (10.0.0.113 — mạng nội bộ).

| Tầng | File | Chạy ở đâu | Cần gì |
|---|---|---|---|
| **1 — unit thuần logic** | `tests/Unit/Packages/Catalog/Api/` | **CI + local** | Không DB, không HTTP |
| **2 — HTTP script** | `scripts/test-api.php` | Local / server thật | SQL Server + HTTP |

### Tầng 1 — unit test (bắt buộc, chạy trong CI)

`tests/Unit/Packages/Catalog/Api/ApiTestCase.php` là base class, cho phép kiểm:

| Helper | Kiểm gì |
|---|---|
| `assertControllerConvention` | Controller đặt đúng `Api/V1/{Mod}/{Kind}/{Slug}Controller.php` |
| `assertQueryExists` | Query dùng chung tồn tại |
| `assertResourceExists` | Resource tồn tại |
| `assertCrudMethods` | Controller có đủ 5 method CRUD (hoặc kế thừa + override `module()`) |
| `assertResourceFields` | Resource có field chính |
| `assertApiDocExists` | `docs/tasks/api/{id}.md` tồn tại |
| `assertTaskReferencesApiDoc` | Task gốc có dòng `**API docs:**` |

**Cách dùng** — mỗi danh mục bổ sung vào `ExistingDictionariesApiTest`:

```php
'slug mới' => ['Module', 'Dict', 'PascalSlug', 'taskId', 8, ['field1', 'field2']],
```

### Tầng 2 — HTTP script (local / server thật)

```bash
export API_TOKEN=9|xxxxx            # POST /api/v1/auth/token
php scripts/test-api.php                       # 41 check cho 11 danh mục
php scripts/test-api.php --only=in.dict.indmvt # một danh mục
php scripts/test-api.php --json               # xuất JSON
php scripts/test-api.php --write              # (chưa bật) ghi
```

**Mỗi danh mục kiểm 4 check:**
1. `GET` list → 200 + số dòng ≥ minRows
2. `GET` show bản ghi đầu → 200
3. `GET` show mã không tồn tại → **404**
4. `GET` không token → **401**

### HTTP test trong phpunit — chạy được nhưng skip trong CI

`tests/Unit/Packages/Catalog/Api/ApiHttpTest.php` dùng `curl` gọi server thật.
**Tự skip trừ khi có `API_TOKEN`**:

```bash
SKIP_HTTP_TESTS=0 API_TOKEN=9|xxxxx ./vendor/bin/phpunit tests/Unit/Packages/Catalog/Api/ApiHttpTest.php
```

**Vì sao dùng `curl` không dùng `$this->get()`:** Laravel HTTP test boot app +
kernel trong tiến trình test → cần DB (session database) → chạm SQL Server thật
của máy dev (không được phép — AGENTS.md §4). `curl` tới server Portal là cách
duy nhất **không** đụng DB cục bộ.

### Canvas `phpunit.xml`

3 test suite: `Unit`, `Feature`, `Packages` (`tests/Unit/Packages/**`).

---

## 6. Quy ước API (đề xuất, áp dụng khi implement)

| Quy ước | Giá trị |
|---|---|
| Base URL | `/api/v1` |
| Auth | Sanctum personal access token (`Authorization: Bearer <token>`) |
| Đặt tên resource | **Tiếng Việt không dấu, kebab-case**, theo nghiệp vụ Simba: `doi-tuong`, `vat-tu`, `hoa-don-ban` — **không** dùng `products`/`categories` |
| Response thành công | `{ "data": ... }` (JsonResource mặc định Laravel) |
| Response lỗi | `{ "message": "...", "errors": { "field": ["..."] } }` |
| Phân trang | `?page=1&per_page=50` (mặc định 50, tối đa 200) |
| Filter ngày | `?ngay_ct_tu=2026-01-01&ngay_ct_den=2026-01-31` |
| Múi giờ | Trả ISO 8601 kèm offset (`2026-11-28T09:30:00+07:00`) |
| Ngôn ngữ message | **Tiếng Việt** (theo chuẩn Portal) |
| Versioning | Breaking change → `/api/v2`, không sửa `/v1` |
| Rate limit | `60/phút` cho read, `20/phút` cho write |

---

## 7. Việc cần làm ngay (khuyến nghị)

| Ưu tiên | Việc | Lý do |
|---|---|---|
| **P1** | Xoá `SoPh3Controller` + 2 stub controller | Code chết gây hiểu nhầm là API đã có |
| **P1** | Bật Sanctum `HasApiTokens` + test cấp token | Không có token thì không làm được gì |
| **P2** | Viết `GET /api/v1/me` đầu tiên | Endpoint đơn giản nhất, xác nhận toàn bộ pipeline auth → resource hoạt động |
| **P2** | Trích Action cho 1 màn hình mẫu (`So\Vch\Sovchso3`) | Chứng minh pattern web+API dùng chung logic |
| **P3** | Viết đủ Phase 1 read API | App mới có dữ liệu dùng |

---

## Liên quan

- [`docs/PROJECT_CONVENTIONS.md`](../PROJECT_CONVENTIONS.md) — quy ước dự án, định nghĩa DONE
- [`docs/AGENT-THINKING-PROTOCOL.md`](../AGENT-THINKING-PROTOCOL.md) — phương thức làm việc
- [`docs/SIMBA-DOCS.md`](../SIMBA-DOCS.md) — nguồn sự thật domain (bảng, SP, field)
- [`routes/api.php`](../../routes/api.php), [`diepxuan/laravel-catalog/routes/api.php`](../../diepxuan/laravel-catalog/routes/api.php)
