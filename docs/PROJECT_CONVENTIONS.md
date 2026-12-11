# Portal Project Conventions

Tài liệu quy ước dự án bắt buộc để các session sau không lặp lại lỗi kiến trúc/domain.

## 0. Bắt buộc truyền `ma_cty` — KHÔNG có global scope

### Quy tắc

**Mọi truy vấn Eloquent trên model `SModel` phải tự thêm điều kiện `ma_cty` tường minh.**

```php
// ĐÚNG
ArDmKh::query()
    ->where('ma_cty', CompanyCode::current())
    ->where('ma_kh', $maKh)
    ->first();

// SAI — trả dữ liệu MỌI công ty
ArDmKh::where('ma_kh', $maKh)->first();
```

### Vì sao — global scope `onlyFirstCompany` đã bị bỏ

Trước đây `SModel::booted()` có global scope tự thêm `where ma_cty = <session>`.
Đã **bỏ hoàn toàn** vì 3 lý do:

| Vấn đề | Chi tiết |
|---|---|
| **Ẩn ngữ nghĩa** | Người đọc code không thấy điều kiện lọc công ty — truy vấn trông như lấy toàn bộ nhưng thực tế chỉ 1 công ty |
| **Sai khi cần đa công ty** | Muốn truy vấn nhiều công ty phải `withoutGlobalScope('onlyFirstCompany')` — đã có 4 chỗ, mỗi lần quên là lỗi âm thầm |
| **Không fallback mà cũng không báo lỗi** | Thiếu công ty trong session → scope im lặng **không thêm `where`** → trả toàn bộ dữ liệu mọi công ty. Nguy hiểm hơn cả báo lỗi |

### Nguồn mã công ty

| Ngữ cảnh | Cách lấy |
|---|---|
| Web (Livewire) | `Support\CompanyCode::current()` — session |
| API | `Support\CompanyCode::current()` — đọc header `X-Company-Id` qua `RequestContext` |
| SP wrapper | `Simba\Support\RequiredCompany::from()` — ném lỗi nếu thiếu |
| Query dùng chung | `Queries\Concerns\ResolvesCompany::resolveCompanyCode()` |

### Trường hợp ngoại lệ

Model **không có cột `ma_cty`** (metadata dùng chung) — không cần lọc:

`SysMenu`, `SysReportInfo`, `ZSysReportInfo`, `sysReportResx`,
`SysReportDrillDownInfo`, `SysDictionaryInfo`, `SysUserInfo`.

### Lưu ý: khoá chính composite

Khi model có PK composite (`ma_cty` + `ma_kh`), **`find($maKh)` là SAI** —
`find()` chỉ dùng 1 cột. Phải dùng `where('ma_cty', ...)->where('ma_kh', ...)->first()`.

### Các global scope khác vẫn giữ

| Scope | Model | Ghi chú |
|---|---|---|
| `orderByMaKh` | `Catalog\Models\Simba\ArDmKh` | Chỉ sắp xếp — vô hại |
| `ksd` | `Simba\Models\ArDmKh/ArDmPlKh/ArDmNhKh` | ⚠️ Xem cảnh báo bên dưới |

### Đã bỏ TẤT CẢ global scope — kể cả `ksd` và `orderByMaKh`

Không còn global scope nào trong toàn hệ thống (`grep addGlobalScope` → 0, trừ comment).

| Scope đã bỏ | Model | Nội dung cũ | Vì sao bỏ |
|---|---|---|---|
| `onlyFirstCompany` | 445 model (`SModel`) | `where ma_cty = <session>` | Ẩn ngữ nghĩa; thiếu công ty thì im lặng trả toàn bộ |
| `ksd` | `Simba\Models\{ArDmKh,ArDmPlKh,ArDmNhKh}` | `where('ksd', true)` | **Lọc ngược**: `ksd = 1` là *không sử dụng*, nên scope này lấy bản ghi **bị khoá** và bỏ sót bản ghi đang dùng. Ngoài ra dữ liệu danh mục hiện đi qua SP nên scope vô tác dụng |
| `orderByMaKh` | `Catalog\Models\Simba\ArDmKh` | `orderBy('ma_kh')` | Sắp xếp ngầm — caller tự thêm khi cần thứ tự ổn định |

### Quy tắc với `ksd`

`ksd = 1` = **KHÔNG sử dụng** (khoá). **Không lọc ngầm** — caller tự thêm điều kiện tường minh:

```php
->where('ksd', false)   // chỉ lấy bản ghi ĐANG sử dụng
->where('ksd', true)    // chỉ lấy bản ghi BỊ KHOÁ
```

Xem thêm §1 (ý nghĩa trường `ksd`).

---

## 1. Field `ksd`

- `ksd = 1` nghĩa là **không sử dụng / khóa sử dụng** (disabled).
- `ksd = 0` nghĩa là **đang sử dụng** (active).
- Lọc dữ liệu active dùng `ksd = 0`; `ksd = 1` là loại trừ.
- Checkbox `KSD` checked = khóa sử dụng.
- Không hiểu `ksd = 1` là active, không hỏi lại.

## 2. Namespace PHP ↔ Route ↔ View — QUY TẮC TỔNG QUÁT

> **Đây là quy tắc gốc, áp dụng cho MỌI màn hình**, không riêng ARDMKH.
> Route name là nguồn sự thật; namespace PHP và đường dẫn view phải suy ra từ đó.

### 2.1. Route name sinh từ sysMenu (nguồn sự thật)

Theo [`docs/project/simba-router-menu-matrix.md`](project/simba-router-menu-matrix.md) và
`SimbaMenuRouteMetadata::baseRouteName()`:

```
route name = {module}.{kind}.{slug}

  module = strtolower(sysMenu.moduleid)        → so, po, ca, ar, ap, gl, in, fa, co, si
  kind   = dict | vch | rpt | proc             (xem bảng dưới)
  slug   = slug(sysMenu.dllName ?: code_name)  → ardmkh, povchpo3, sorptbk01...
```

| `source_type` | `kind` | Ý nghĩa |
|---|---|---|
| `TYPE_DICTIONARY` | `dict` | Danh mục / tham số |
| `TYPE_VOUCHER` | `vch` | Chứng từ |
| `TYPE_REPORT` | `rpt` | Báo cáo |
| khác | `proc` | Xử lý / tiện ích |

Khi nhiều menu trùng `(module, kind, slug)`, `SimbaMenuRouteMetadata` nối thêm hậu tố
`menuIdSuffix(menuid)` (chỉ ký tự alphanumeric), vd `po.rpt.arrptbccn01103011`.

### 2.2. Suy namespace PHP + view từ route name

Cho route `${module}.${kind}.${slug}`:

| Thành phần | Công thức | Ví dụ (`po.vch.povchpo3`) |
|---|---|---|
| Namespace component | `Diepxuan\Catalog\Http\Livewire\{Module}\{Kind}\{PascalSlug}` | `...\Po\Vch\Povchpo3` |
| Form (create/edit) | thêm hậu tố `Form` | `...\Po\Vch\Povchpo3Form` |
| View | `{module}/{kind}/{slug}.blade.php` | `po/vch/povchpo3.blade.php` |
| View form | `{module}/{kind}/{slug}-form.blade.php` | `po/vch/povchpo3-form.blade.php` |

Trong đó `{Module}` và `{Kind}` viết **PascalCase**, `{PascalSlug}` là slug viết PascalCase
(`povchpo3` → `Povchpo3`, `ardmkh` → `Ardmkh`).

### 2.3. Cấm dùng namespace thư mục nghiệp vụ cũ

Các thư mục dưới đây là **di sản, không được dùng cho code mới**:

| Cấm | Dùng thay thế |
|---|---|
| `Muahang\*` | `Po\{Kind}\*` |
| `Banhang\*` | `So\{Kind}\*` |
| `Cash\Danhmuc\*` | `Ca\Dict\*` |
| `Danhmuc\*` (không module) | `{Module}\Dict\*` |

Đã migrate: `Banhang\Khachhang` → `So\Dict\Ardmkh`; `Cash\Danhmuc\Nhanvien*` →
`Ca\Dict\Ardmkh*` (2026-08-03).

### 2.4. Kiểm chứng — bắt buộc trước khi báo DONE

```bash
# 1. Route có thật không (KHÔNG tin tài liệu task ghi tay)
php artisan route:list --name={module}.{kind}.{slug}

# 2. Namespace có khớp quy tắc không
grep -rn "namespace Diepxuan.Catalog.Http.Livewire" diepxuan/laravel-catalog/src/Http/Livewire/{Module}/{Kind}/

# 3. Kiểm tra toàn bộ route của 1 module
php artisan route:list --path={module}
```

Mọi route/namespace ghi trong task doc **phải** khớp output của `route:list`. Tài liệu task
có thể đã lỗi thời — **`route:list` là nguồn sự thật cuối cùng**.

> ⚠️ **Route 200 + component render CHƯA ĐỦ để gọi DONE.**
>
> Đó chỉ là **2/9 mục** của định nghĩa DONE. Với bảng kê/báo cáo, phải kiểm thêm:
> submit có dữ liệu đúng kỳ, bộ chọn kỳ, label tiếng Việt, dropdown, giá trị mặc định,
> tham số rỗng `''` (không `null`).
>
> Xem **mục 2.7** — bắt buộc đọc trước khi đánh `DONE` cho bất kỳ bảng kê/báo cáo nào.
>
> *Bài học PR #428: task 071/073/077 từng được đánh DONE khi chỉ đạt 2/9 mục →
> thực tế nhập kỳ ra **0 dòng**, dùng không được.*

### 2.5. Ví dụ đúng (toàn bộ loại)

| Loại | Route | Namespace component | View |
|---|---|---|---|
| Dict | `so.dict.ardmkh` | `So\Dict\Ardmkh` | `so/dict/ardmkh.blade.php` |
| Dict form | `so.dict.ardmkh.create` | `So\Dict\ArdmkhForm` | `so/dict/ardmkh-form.blade.php` |
| Dict | `po.dict.podmcp` | `Po\Dict\Podmcp` | `po/dict/podmcp.blade.php` |
| Voucher | `po.vch.povchpo3` | `Po\Vch\Povchpo3` | `po/vch/povchpo3.blade.php` |
| Voucher + form | `so.vch.sovchso3` / `.create` | `So\Vch\Sovchso3` / `Sovchso3Edit` | `so/vch/sovchso3.blade.php` / `-edit.blade.php` |
| Report | `so.rpt.sorptbk01` | `So\Rpt\Sorptbk01` | `so/rpt/sorptbk01.blade.php` |
| Process | `si.vch.smks` | `Si\Vch\Smks` | `si/vch/smks.blade.php` |

### 2.6. ARDMKH — đặc tả riêng (canonical)

#### Ví dụ ARDMKH

| Module | Component | Blade view | Route |
|--------|-----------|------------|-------|
| SO - Khách hàng | `So\Dict\Ardmkh` | `so/dict/ardmkh.blade.php` | `so.dict.ardmkh` |
| PO - Nhà cung cấp | `Po\Dict\Ardmkh` | `po/dict/ardmkh.blade.php` | `po.dict.ardmkh` |
| SO - Form | `So\Dict\ArdmkhForm` | `so/dict/ardmkh-form.blade.php` | `so.dict.ardmkh.create/edit` |
| CA - Nhân viên | `Ca\Dict\Ardmkh` | `ca/dict/ardmkh.blade.php` | `ca.dict.ardmkh` |
| CA - Form | `Ca\Dict\ArdmkhForm` | `ca/dict/ardmkh-form.blade.php` | `ca.dict.ardmkh.create/edit` |

- Hành động xóa danh mục ARDMKH dùng method `deleteDoiTuong`, không dùng `deleteKhachHang`.

## 2.7. Định nghĩa DONE — bảng kê / báo cáo (bài học PR #428)

> **Bối cảnh:** Task 071/073/077 (3 bảng kê mua hàng PO) từng được đánh dấu `DONE`
> khi mới chỉ có *component render được + route 200*. Thực tế **không dùng được**:
> nhập kỳ → **0 dòng**, label hiện tên tham số thô (`pTrang_thai`, `pMa_kh`),
> thiếu bộ chọn kỳ, dropdown không có dữ liệu.
>
> PR #428 mới đưa 3 màn về mức **dùng được thật**. Section này chốt lại tiêu chí
> để các task sau **không dừng ở mức cũ**.

### 2.7.1. Checklist bắt buộc — 9 mục

Một task bảng kê/báo cáo **chỉ được đánh `DONE`** khi qua đủ 9 mục:

| # | Hạng mục | Cách kiểm chứng | Mức cũ | Mức #428 |
|---|---|---|---|---|
| 1 | Component render thật (không phải shell) | `window.Livewire.all()` có `catalog::{module}.{kind}.{slug}` | ✅ | ✅ |
| 2 | Route trả 200 | `curl -o /dev/null -w "%{http_code}"` | ✅ | ✅ |
| 3 | **Submit có dữ liệu đúng kỳ** | Nhập kỳ có phát sinh → `rows.length > 0` | ❌ | ✅ |
| 4 | **Không lỗi `errorMessage`** | `$wire.get('errorMessage') === null` | ⚠️ | ✅ |
| 5 | **Bộ chọn kỳ** (`component.timer`) | `@livewire('catalog::component.timer')` trong filter | ❌ | ✅ |
| 6 | **Label tiếng Việt** | Lấy từ `grep 'lbl*.Text = "..."'` form gốc | ❌ | ✅ |
| 7 | **Dropdown cho field có danh mục** | field nào SP có danh mục → dùng `input-*` component | ❌ | ✅ |
| 8 | **Giá trị mặc định đúng** | Đọc `sysReportInfo.par0` / form gốc | ❌ | ✅ |
| 9 | **Tham số rỗng = `''` không `null`** | Xem 2.7.3 | ❌ | ✅ |

**"Mức cũ" = chỉ mục 1-2.** Đây **KHÔNG đủ** để gọi DONE.

### 2.7.2. Bộ chọn kỳ — luôn dùng `component.timer`

Bảng kê/báo cáo **bắt buộc** có bộ chọn kỳ giống SimbaERP:

```blade
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Kỳ báo cáo</label>
    <div class="col-span-2">
        @livewire('catalog::component.timer', key('{slug}-timer'))
        <x-input-error for="pNgay1" class="mt-1" />
        <x-input-error for="pNgay2" class="mt-1" />
    </div>
</div>
```

```php
public function mount(?string $module = null, ?string $kind = null, ?string $slug = null): void
{
    parent::mount($module, $kind, $slug);

    $this->syncTimer();
}

private function syncTimer(): void
{
    $timer = \CatalogService::timer();

    $this->pNgay1 = (string) ($timer['from'] ?? now()->startOfMonth()->toDateString());
    $this->pNgay2 = (string) ($timer['to'] ?? now()->toDateString());
}
```

**Không dùng `now()` trực tiếp** — `pNgay2` sẽ là *hôm nay* thay vì *cuối kỳ*
→ lệch số liệu so với SimbaERP.

### 2.7.12. Chia nhóm filter — bắt buộc cho báo cáo nhiều field

**Vấn đề:** bảng kê có 15-20 field lọc. Để phẳng thành 1 danh sách dài → khó tìm, dễ sót.

**Chuẩn tham chiếu:** `/simba/so/rpt/sorptbk01` (Bảng kê bán hàng).

#### a) Cấu trúc chuẩn

```
Kỳ báo cáo        [ Tháng 11 ▼ ] [ 11/01/2026 ] - [ 11/30/2026 ]   ← luôn đầu, không nhóm

─── Chứng từ ──────────────────────────────────────────────────────
Chứng từ số       [ ____ ] - Đến số [ ____ ]
Loại phiếu        [ Hoá đơn mua hàng trong nước            ▼ ]
Trạng thái        [ ____ ]

─── Khách hàng ─────────────────────────────────────────────────────
Mã khách hàng     [ Chọn khách hàng...                    🔍 ]
Nhóm khách hàng   [ ____ ]
Phân loại KH 1    [ ____ ]
Phân loại KH 2    [ ____ ]
Phân loại KH 3    [ ____ ]
...
```

**Header nhóm** dùng `<h4>`, **KHÔNG** dùng `<fieldset>/<legend>`:

```blade
<h4 class="border-t border-gray-200 pt-2 text-sm font-semibold text-gray-800">Chứng từ</h4>
```

- `border-t` — đường kẻ phân cách phía trên
- `pt-2` — khoảng cách sau đường kẻ
- `text-sm font-semibold text-gray-800` — cỡ chữ + đậm + màu

#### b) Nhóm filter chuẩn — 5 nhóm theo nghiệp vụ

| # | Nhóm | Field thường gặp |
|---|---|---|
| 1 | **Chứng từ** | Số chứng từ từ/đến, Loại phiếu, Trạng thái |
| 2 | **Khách hàng** / **Nhà cung cấp** | Mã KH/NCC, Nhóm KH/NCC, Phân loại 1/2/3 |
| 3 | **Hợp đồng** | Mã hợp đồng, Nhóm hợp đồng |
| 4 | **Vật tư** | Mã vật tư, Nhóm vật tư, Phân loại VT 1/2/3, Mã SPCT |
| 5 | **Kho và điều kiện khác** | Kho, Vị trí, Lô, Hình thức TT, Điều khoản TT, Bộ phận, NVKD, Mã phí, Ngoại tệ |

**Quy tắc đặt tên nhóm:**

- Nhóm 2 đổi tên theo đối tượng: mua hàng → **"Nhà cung cấp"**, bán hàng → **"Khách hàng"**
- Nhóm 5 là nhóm "còn lại" — chứa mọi field không thuộc 4 nhóm trên
- **Không** tự tạo nhóm mới nếu field đã khớp nhóm có sẵn

#### c) Thứ tự field trong nhóm — theo form gốc SimbaERP

Lấy từ `frm*.cs` (`Controls.SetChildIndex` hoặc thứ tự khai báo), **không tự sắp**.

Nếu không có form decompiled: theo thứ tự `sysReportInfo` / màn hình SimbaERP thực tế.

#### d) Vị trí "Kỳ báo cáo"

Luôn **đầu tiên, không nằm trong nhóm nào** — vì áp dụng cho toàn báo cáo:

```blade
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Kỳ báo cáo</label>
    <div class="col-span-2">
        @livewire('catalog::component.timer', key('{slug}-timer'))
        <x-input-error for="pNgay1" class="mt-1" />
        <x-input-error for="pNgay2" class="mt-1" />
    </div>
</div>
```

#### e) Độ phủ toàn hệ (cập nhật 2026-12-11)

```
Tổng filter files : 74
Đã chia nhóm      : 74 / 74
Field bị mất      : 0
```

Làm **tự động bằng script** (PR #452), map tên field → nhóm, khớp **không phân
biệt hoa/thường** vì SP SimbaERP đặt tên lung tung (`pMa_NhVT` / `PmA_Nhvt` /
`pMa_Nhvt` đều là nhóm vật tư). Field không khớp nhóm nào → `"Điều kiện khác"`,
**không bịa nhóm**.

Script kiểm `wire:model` giữa bản cũ và mới cho cả 74 file → **0 field mất**.

#### f) Kết quả áp dụng — 3 bảng kê mua hàng

**Trước:** 17 field để phẳng, không phân nhóm.

**Sau:** 5 nhóm

| Nhóm | Field |
|---|---|
| Chứng từ | Chứng từ số/Đến số, Loại phiếu |
| Nhà cung cấp | Mã NCC, P loại NCC 1/2/3 |
| Hợp đồng | Mã hợp đồng, Nhóm hợp đồng |
| Vật tư | Mã vật tư, Mã nhóm vật tư, Mã SPCT |
| Kho và điều kiện khác | Mã kho, Mã lô, Hình thức TT, Mã phí, Mã ngoại tệ |

**Verify browser thật:** 5 nhóm hiển thị đúng thứ tự, 17 field, timer hoạt động.

#### g) Checklist khi chia nhóm filter

- [ ] "Kỳ báo cáo" ở đầu, ngoài nhóm
- [ ] Đủ 5 nhóm (hoặc ít hơn nếu báo cáo ít field)
- [ ] Nhóm 2 đặt tên đúng đối tượng (KH/NCC)
- [ ] Field xếp theo form gốc, không tự sắp
- [ ] Header dùng `<h4 class="border-t border-gray-200 pt-2 text-sm font-semibold text-gray-800">`
- [ ] Không field nào bị mất khi tái cấu trúc
- [ ] Verify browser: đếm số nhóm + số field

### 2.7.3. 🔴 Tham số rỗng PHẢI là `''`, KHÔNG được `null`

**Đây là bug nghiêm trọng nhất của PR #428.**

Nhiều SP dựng SQL động:

```sql
+ case @pX when '' then '' else ' AND col LIKE @pX + ''%''' end
```

Trong SQL Server: **`NULL = ''` → `UNKNOWN`** (không phải `TRUE`)
→ rơi vào nhánh `else` → sinh `AND col LIKE NULL + '%'` → **lọc sạch 0 dòng**.

**Triệu chứng:** nhập kỳ có dữ liệu nhưng báo cáo **luôn 0 dòng, không lỗi**.
Không có error message → rất khó phát hiện.

**Quy tắc:**

```php
// SAI — gây 0 dòng âm thầm
public ?string $pMa_nt = null;

// ĐÚNG
public ?string $pMa_nt = '';
```

**Cách xác định field nào bắt buộc `''`:** test từng tham số với `NULL` và `''`,
so số dòng. Field nào `NULL` → 0 dòng thì **phải** `''`.

Ví dụ đã kiểm chứng (`asPORptBK01`, tháng 10/2026, `pMa_ct='PO3'`):

| Tham số | `NULL` | `''` | Kết luận |
|---|---|---|---|
| `pTrang_thai` | **0** | 111 | bắt buộc `''` |
| `pMa_nt` | **0** | 111 | bắt buộc `''` |
| `pMa_kho` | **0** | 111 | bắt buộc `''` |
| `pMa_lo` | **0** | 111 | bắt buộc `''` |
| `pMa_httt` | **0** | 111 | bắt buộc `''` |
| `pMa_bp` | **0** | 111 | bắt buộc `''` |
| `pMa_spct` | **0** | 111 | bắt buộc `''` |
| `pMa_Phi` | **0** | 111 | bắt buộc `''` |
| `pMa_kh` | 111 | 111 | an toàn cả 2 |
| `pMa_vt` | 111 | 111 | an toàn cả 2 |
| `pMa_hd` | 111 | 111 | an toàn cả 2 |

> **Lưu ý:** không có quy tắc chung "mọi field `''`" — phải **test từng SP**.
> Nhưng mặc định an toàn là `''` (khớp default SimbaERP `= ''` trong khai báo SP).

### 2.7.4. Label tiếng Việt — lấy từ form gốc, không tự đặt

```bash
# Lay label that tu form decompiled
grep -oE 'lbl[A-Za-z_0-9]+\.Text = "[^"]+"' \
  simba-docs/decompiled/asia/{DLL}.dll/AsiaERP.UserInterface/frm{DLL}.cs
```

| Field | Label (từ form gốc) |
|---|---|
| `pSoct1` | Chứng từ số |
| `pSoct2` | Đến số |
| `pMa_ct` | Loại phiếu |
| `pMa_kh` | Mã NCC / Mã nhà cung cấp |
| `pMa_plkh1/2/3` | P loại NCC1/2/3 |
| `pMa_hd` | Mã hợp đồng |
| `pMa_nhhd` | Nhóm hợp đồng |
| `pMa_httt` | Hình thức TT |
| `pMa_kho` | Mã kho |
| `pMa_lo` | Mã lô |
| `pMa_Phi` | Mã phí |
| `pMa_spct` | Mã SPCT |
| `pMa_vt` | Mã vật tư |
| `pMa_nhvt` | Mã nhóm vật tư |
| `pMa_nt` | Mã ngoại tệ |
| `pGroupType` | Nhóm theo |

**Cấm** hiển thị thẳng tên tham số SP (`pMa_kh`, `pSoct1`...) trên UI.

### 2.7.5. Field ẩn — theo `.Visible = false` của form gốc

Form gốc ẩn nhiều field. **Không hiện trên UI nhưng vẫn gửi trong payload**
(SP cần đủ tham số).

```bash
grep -E "\.Visible = false" frmXXX.cs | grep -oE "[A-Za-z_0-9]+\)\.Visible" | sed 's/)\.Visible//'
```

Ví dụ `PORptBK01/02/03` ẩn:

```
pTrang_thai, pMa_nhkh, pMa_vitri, pMa_nvkd,
pMa_plvt1/2/3, pMa_TT, pMa_bp
```

### 2.7.6. Giá trị mặc định — đọc `sysReportInfo`

**Nguồn:** bảng `sysReportInfo` (= `MyReportInfo` trong form C#).

```sql
SELECT menuid, ma_mau, isdefault, par0, hasNT
FROM sysReportInfo
WHERE menuid = '{menuid}' AND isdefault = 1
```

Form gốc gán:

```csharp
((ListControl)cboLoaiPhieu).SelectedValue = base.MyReportInfo.par0;
```

Ví dụ:

| Menu | `par0` | Ý nghĩa |
|---|---|---|
| `10.20.02` (BK01) | `PO3` | Hoá đơn mua hàng trong nước |
| `10.20.05` (BK02) | `PO3` | Hoá đơn mua hàng trong nước |
| `10.20.20` (BK03) | `''` | Tất cả |

Ngoại tệ mặc định: `Framework.dll` dòng `optVND.Checked = true` → **`'VND'`**.

### 2.7.7. Dropdown — dùng component có sẵn, không viết mới

Trước khi viết component mới, **kiểm tra `src/Http/Livewire/Component/`**:

| Field | Component | Ghi chú |
|---|---|---|
| Loại phiếu | `input-loai-phieu` | `phan-he="{PO\|SO\|CA...}"` |
| Khách hàng / NCC / NV | `input-khachhang` | `mode="{khachhang\|nhacungcap\|nhanvien}"` |
| Hình thức TT | `input-httt` | **bắt buộc `module-id`** |
| Kho | `input-indmkho` | |
| Vật tư | `input-indmvt` | |
| Nhóm vật tư | `input-indmnhvt` | dùng `<datalist>` |
| Ngoại tệ | `input-ngoaite` | |
| Tài khoản | `input-taikhoan` | |
| Kỳ báo cáo | `component.timer` | |

**Field không có danh mục** (giữ `input type="text"`):
`pMa_hd`, `pMa_nhhd`, `pMa_lo`, `pMa_Phi`, `pMa_spct`, `pGroupType`...

### 2.7.8. Bug thường gặp khi dùng component autocomplete

#### a) `mount()` không nhận `wire:model` value

Parent set default (`pMa_nt='VND'`) nhưng `mount($value)` **không nhận được**
→ input hiện **rỗng**.

**Fix — thêm `hydrate()` + sync trong `render()`:**

```php
public function hydrate(): void
{
    if (null !== $this->value && '' !== trim((string) $this->value) && '' === trim($this->search)) {
        $this->refreshSearchFromValue();
    }
}

public function render(): View
{
    if (null !== $this->value && '' !== trim((string) $this->value) && '' === trim($this->search)) {
        $this->refreshSearchFromValue();
    }

    return view('...', [...]);
}
```

#### b) `pLanguageId` — không dùng `app()->getLocale()`

`asSIGetDmSo_ct` cần culture **`vi-VN`**. `app()->getLocale()` trả `'en'`
→ SP trả **0 dòng**.

| `pLanguageId` | Dòng |
|---|---:|
| `vi-VN` | **6** ✅ |
| `en` | 0 |
| `vi` | 0 |
| `''` | 2 |

#### c) `InputHttt` bắt buộc `module-id`

| `pModuleid` | Dòng |
|---|---:|
| `null` / `''` | **0** |
| `PO` | **6** ✅ |
| `SO` | 7 |

### 2.7.9. Quy trình kiểm chứng — 6 bước

```
1. Tham số:  query INFORMATION_SCHEMA.PARAMETERS → wrapper phải khớp CHÍNH XÁC
2. NULL test: từng field NULL vs '' → field nào 0 dòng thì đổi sang ''
3. Label:    grep 'lbl*.Text' trong frmXXX.cs → không tự đặt tên
4. Default:  sysReportInfo.par0 (isdefault=1) + Framework.dll optVND.Checked
5. Browser:  mở trang → kiểm DOM component → nhập kỳ CÓ DỮ LIỆU → submit
6. So sánh:  số dòng + số cột với query SQL trực tiếp
```

**Bước 5 là quan trọng nhất** — phải nhập kỳ **có phát sinh thật**, không dùng
kỳ mặc định (dễ trúng kỳ rỗng → tưởng bug).

### 2.7.10. Task doc — phải ghi đủ

> **Template:** `docs/templates/task-report-template.md` — copy ra
> `docs/tasks/{ID}-{ten}.md` rồi điền. Template đã có sẵn 9 mục checklist.

Task doc đạt chuẩn phải có:

- **9 mục checklist** ở 2.7.1, mỗi mục ghi ✅/❌
- **Bảng chứng** cho từng mục (query DB, DOM, số dòng)
- **Nguồn** đã tra: `procedures.md` / form gốc / `sysReportInfo` / `INFORMATION_SCHEMA`
- **Bug đã fix** (nếu có) với triệu chứng + nguyên nhân + cách fix
- **Ảnh hưởng các báo cáo khác** (nếu bug mang tính hệ thống)

### 2.7.11. Ví dụ đạt chuẩn — task 071/073/077 sau PR #428

| Mục | Trước #428 | Sau #428 |
|---|---|---|
| Component render | ✅ | ✅ |
| Route 200 | ✅ | ✅ |
| Submit kỳ 10/2026 | **0 dòng** ❌ | **111 dòng** ✅ |
| `errorMessage` | null | null |
| Bộ chọn kỳ | ❌ | ✅ `component.timer` |
| Label tiếng Việt | ❌ thô | ✅ 22-23 label |
| Dropdown | ❌ | ✅ 7 field |
| Default | ❌ | ✅ `PO3` + `VND` |
| Param `''` | ❌ `null` | ✅ `''` |

**Trước #428 = 2/9 mục. Sau #428 = 9/9 mục.**

Đây là mức tối thiểu để gọi `DONE`.

---

## 2.8. Tự kiểm tra — đối chiếu với trang chuẩn (không dừng ở checklist)

§2.7 là **danh sách tối thiểu**. Để đạt mức **hoàn thiện như trang chuẩn**, agent phải
**tự đối chiếu** với một màn hình đã được công nhận tốt — không chỉ tick đủ ô.

### 2.8.1. Trang chuẩn tham chiếu

**`/simba/so/rpt/sorptbk01`** (Sổ chi tiết công nợ khách hàng) — được xem là
**mức hoàn thiện tương đối** để so sánh.

Lý do: có Master-Detail, label cột tiếng Việt, xử lý số tiền theo loại tiền tệ,
empty state, sticky header, xuất Excel, và đã verify với dữ liệu thật.

Khi làm task mới **cùng loại** (bảng kê / báo cáo), phải tự hỏi:

> Trang chuẩn có gì mà trang của mình **chưa có**? Vì sao thiếu? Có chấp nhận được không?

### 2.8.2. Bảng đối chiếu bắt buộc — 12 hạng mục

Agent phải tự điền bảng này vào task doc:

| # | Hạng mục | Trang chuẩn `sorptbk01` | Trang của mình | Ghi chú |
|---|---|---|---|---|
| 1 | Component render thật | ✅ | ? | |
| 2 | Route 200 | ✅ | ? | |
| 3 | Submit dữ liệu đúng kỳ | ✅ | ? | |
| 4 | Bộ chọn kỳ (`component.timer`) | ✅ | ? | |
| 5 | **Label cột tiếng Việt** | ✅ `'label' => 'Loại phiếu'` | ? | **quan trọng** |
| 6 | Sticky header | ✅ | ? | |
| 7 | Cột số thứ tự `#` | ✅ | ? | |
| 8 | Màu/nền theo loại dòng | ✅ | ? | |
| 9 | Click dòng → panel chi tiết | ✅ | ? | Master-Detail |
| 10 | Định dạng số theo `vi-VN` | ✅ | ? | |
| 11 | Số tiền theo loại tiền tệ (VND/NT) | ✅ | ? | |
| 12 | Xuất Excel | ✅ | ? | |
| 13 | Empty state khi 0 dòng | ✅ | ? | |
| 14 | Hiển thị `errorMessage` | ✅ | ? | |

**Quy tắc:** hạng mục nào đánh `❌` phải ghi rõ **lý do chấp nhận** hoặc **task riêng
sẽ làm**. Không được bỏ trống.

### 2.8.3. Label cột — khác biệt lớn nhất

`report-shell` hiện `$column` thô (`ma_cty`, `stt_rec`, `ma_kh`).
Trang chuẩn map sang label tiếng Việt:

```php
$columns = [
    ['key' => 'ma_ct',   'label' => 'Loại phiếu', 'class' => 'text-left whitespace-nowrap'],
    ['key' => 'ngay_ct', 'label' => 'Ngày CT',    'class' => 'text-left whitespace-nowrap'],
    ['key' => 'so_ct',   'label' => 'Số CT',      'class' => 'text-left whitespace-nowrap font-mono'],
    ['key' => 'ma_kh',   'label' => 'Mã KH',      'class' => 'text-left whitespace-nowrap'],
    ['key' => 'ten_kh',  'label' => 'Khách hàng', 'class' => 'text-left'],
];
```

**Pattern cần áp dụng cho report dùng `report-shell`:**

1. Component khai báo `columnLabels(): array` map `key => label`
2. Truyền vào view: `'columnLabels' => $this->columnLabels()`
3. `report-shell` dùng `$columnLabels[$column] ?? $column`

Với cột động (SP trả nhiều cột), thêm fallback `appendDynamicColumns()`:
cột quen → label tay, cột lạ → dùng tên cột.

### 2.8.4. Nguồn label cột — lấy từ đâu

| Nguồn | Ưu tiên | Ghi chú |
|---|---|---|
| **Form decompiled** (`lbl*.Text`) | 1 | chính xác nhất |
| **`sysReportResx`** trong DB | 2 | bản dịch chính thức SimbaERP |
| **RPT file** (Crystal Report) | 3 | nếu có decompiled |
| Tự đặt | ❌ | **cấm** |

Query `sysReportResx`:

```sql
SELECT * FROM sysReportResx WHERE menuid = '{menuid}' ORDER BY ctlname;
```

### 2.8.5. Định dạng số — theo `vi-VN` và loại tiền tệ

Trang chuẩn xử lý:

```php
$currency = $this->isForeignCurrency() ? 'NT' : 'VND';

['key' => 'tien2', 'label' => 'Tiền ' . $currency, ...]
```

- `1.234.567` (dấu chấm ngăn nghìn, không thập phân cho VND)
- Ngoại tệ: hiện thêm cột `_nt`
- Ô tiền trống: `'—'` trên UI, `''` khi xuất CSV

### 2.8.6. Quy trình tự đối chiếu — 5 bước

```
1. Chọn trang chuẩn CÙNG LOẠI (bảng kê / báo cáo / phiếu / danh mục)
2. Mở cả 2 trang trên browser, chụp lại cấu trúc
3. Điền bảng đối chiếu 14 hạng mục (§2.8.2)
4. Với mỗi ❌: quyết định "làm ngay" / "task riêng + lý do"
5. Ghi kết quả vào task doc — KHÔNG chỉ ghi ✅
```

### 2.8.7. Câu hỏi tự kiểm tra (bắt buộc trả lời trong task doc)

1. **Trang chuẩn cùng loại là gì?** (route cụ thể)
2. **Đã mở cả 2 trang trên browser chưa?** (có/không)
3. **Hạng mục nào trang mình thiếu so với chuẩn?** (liệt kê)
4. **Cột kết quả hiện label gì?** (chụp 5 cột đầu)
5. **Số tiền định dạng thế nào?** (ví dụ thực)
6. **Nếu 0 dòng, người dùng thấy gì?** (empty state)
7. **Đã so số dòng/cột với query SQL trực tiếp chưa?** (số cụ thể)

**Không trả lời được 7 câu này = chưa đủ điều kiện báo xong.**

### 2.8.8. Ví dụ — đối chiếu 071/073/077 với `sorptbk01`

| # | Hạng mục | `sorptbk01` | `porptbk01` | Ghi chú |
|---|---|---|---|---|
| 1 | Component render | ✅ | ✅ | |
| 2 | Route 200 | ✅ | ✅ | |
| 3 | Submit dữ liệu | ✅ | ✅ 111 / 1.371 dòng | |
| 4 | Bộ chọn kỳ | ✅ | ✅ | |
| 5 | **Label cột tiếng Việt** | ✅ | ❌ **`ma_cty`, `stt_rec`** | **cần fix** |
| 6 | Sticky header | ✅ | ✅ | |
| 7 | Cột `#` | ✅ | ✅ | |
| 8 | Màu dòng hover | ✅ | ✅ | |
| 9 | Click dòng → chi tiết | ✅ | ✅ (`selectedRow`) | |
| 10 | Format số `vi-VN` | ✅ | ⚠️ `number_format` | chưa có locale |
| 11 | Số tiền theo tiền tệ | ✅ | ❌ | cần biết cột tiền |
| 12 | Xuất Excel | ✅ | ✅ | |
| 13 | Empty state | ✅ | ✅ | |
| 14 | `errorMessage` | ✅ | ✅ | |

**Kết luận:** 11/14 ✅, **3 mục cần fix** (5, 10, 11) — ghi vào task riêng.

## 2.9. `report-shell` — quy tắc chung cho MỌI báo cáo

`report-shell` (`catalog::rpt.report-shell`) là shell dùng chung cho **74 view báo cáo**.
Sửa nó = ảnh hưởng tất cả → phải hiểu rõ cơ chế trước khi đụng.

### 2.9.1. Cách dùng

```blade
{{-- Cách 1: chỉ định view filter --}}
@include('catalog::rpt.report-shell', ['filterView' => 'catalog::po.rpt.filters.porptbk01'])

{{-- Cách 2: dùng slot --}}
<x-report-shell>
    <x-slot:filter> ...field lọc... </x-slot:filter>
</x-report-shell>
```

### 2.9.2. Label cột — 3 tầng ưu tiên

`AbstractReport::columnLabel($column)` resolve theo thứ tự:

| Tầng | Nguồn | Ai dùng |
|---|---|---|
| 1 | `reportColumnLabels()` override trong component | báo cáo cần label đặc biệt |
| 2 | `sysReportResx.formated_col_list` theo `menuid` + `ma_mau` | **mặc định — đúng SimbaERP** |
| 3 | `ReportColumnLabels::allLabels()` (gộp toàn bộ 465 dòng Resx → ~700 label) | cột phụ |
| 4 | Tên cột thô | fallback cuối |

**Cấm** tự đặt label khi đã có trong `sysReportResx`.

### 2.9.3. Cột hiển thị — lấy từ `formated_col_list`

`AbstractReport::resolveColumns()` lọc cột theo `sysReportResx.formated_col_list`.

**Vì sao cần:** SP thường trả **nhiều cột hơn** cần hiển thị.

Ví dụ `asPORptBK01`: SP trả **40 cột**, `formated_col_list` chỉ định nghĩa **14 cột**.

| Loại cột | Ví dụ | Xử lý |
|---|---|---|
| Cột kỹ thuật | `ma_cty`, `stt_rec`, `stt_rec0` | **ẩn** |
| Cột `_nt` khi là VND | `gia_nt0`, `tien_nt0`, `tt_nt` | ẩn theo `formated_col_list` |
| Cột hiển thị | `ngay_ct`, `so_ct`, `ma_kh`, `ten_kh` | hiện, đúng thứ tự Resx |

**An toàn:** nếu `formated_col_list` rỗng hoặc không khớp cột nào → hiện **toàn bộ**
cột SP trả (không giấu dữ liệu).

### 2.9.4. Cấu trúc `formated_col_list`

```
ten_cot:H=<header>:F=<format>:W=<width>,ten_cot2:H=...
```

| Trường | Nghĩa | Ví dụ |
|---|---|---|
| (đầu) | tên cột | `ngay_ct` |
| `H=` | header hiển thị | `H=Ngày CT` |
| `F=` | format | `dd/MM/yyyy`, `QT` (số lượng), `OA` (tiền) |
| `W=` | width (px) | `W=75` |

Service `ReportColumnLabels`:
- `for($menuId, $maMau)` → `[cot => label]`
- `visibleColumns($menuId, $maMau)` → `[cot, ...]` giữ thứ tự
- `allLabels()` → map toàn cục (fallback)
- `parse()`, `parseColumns()` → parse thuần (có unit test)

### 2.9.5. Bảng Resx — 2 loại danh sách cột

| Cột | Dùng cho |
|---|---|
| `formated_col_list` | bảng **master** (danh sách phiếu) |
| `ct_formated_col_list` | bảng **chi tiết** (Master-Detail) |
| `formated_col_list_nt` | master khi là **ngoại tệ** |
| `ct_formated_col_list_nt` | chi tiết khi là ngoại tệ |

Báo cáo Master-Detail (như `sorptbk01`) dùng cả 2; báo cáo 1 bảng chỉ dùng `formated_col_list`.

### 2.9.6. Độ phủ thực tế (kiểm 2026-11-27)

| Chỉ số | Số lượng |
|---|---:|
| `sysReportResx` (vi-VN) | 465 dòng |
| Có `formated_col_list` | 366 dòng |
| Report route có `ma_mau` | 131/134 |
| Label gộp toàn cục | ~700 |

→ Đa số báo cáo có định nghĩa cột; số còn lại fallback hiện toàn bộ cột.

### 2.9.7. Quy trình sửa `report-shell` — BẮT BUỘC

Vì ảnh hưởng 74 view, mỗi lần sửa phải:

```
1. Sửa AbstractReport (logic) hoặc report-shell (hiển thị) — KHÔNG sửa từng view
2. Verify tối thiểu 4 báo cáo thuộc 4 module khác nhau
3. Verify báo cáo có Master-Detail (sorptbk01) không bị ảnh hưởng
4. Verify báo cáo KHÔNG có formated_col_list vẫn hiện đủ cột
5. Chạy unit test ReportColumnLabelsTest
```

### 2.9.8. Ví dụ đạt chuẩn — `porptbk01` sau khi áp dụng

| | Trước | Sau |
|---|---|---|
| Số cột hiện | **41** (gồm `ma_cty`, `stt_rec`, `stt_rec0`) | **15** |
| Header | `ma_cty`, `stt_rec`, `ma_ct`, `ma_kh` | `#`, **Ngày CT**, **Số CT**, **Mã CT**, **Mã KH**, **Tên KH**, **Diễn giải** |
| Nguồn label | không có | `sysReportResx` `10.20.02`/`04` |

### 2.9.9. Master-Detail — bảng chi tiết BÊN DƯỚI (chuẩn)

**Chuẩn tham chiếu:** `/simba/so/rpt/sorptbk01` — chọn dòng → panel **"Chi tiết phiếu #N"** hiện **bên dưới** bảng master, dạng **bảng** có header riêng.

**Cấm:** hiện panel chi tiết **bên trên** dạng `<dl>` (định dạng cũ) — sai vị trí và khó đọc.

> ⚠️ **MERGE, KHÔNG THAY THẾ.** Khi bật Master-Detail, phải hiện **CẢ HAI**:
> 1. **Thông tin** — `<dl>` các field của dòng đang chọn (bảng cũ, giữ nguyên)
> 2. **Các dòng chi tiết** — bảng chi tiết từ RS1
>
> Không được bỏ phần "Thông tin" khi thêm bảng chi tiết.
> *Bài học: lần đầu implement đã thay thế `<dl>` bằng bảng chi tiết → Sếp phải nhắc
> "bảng thông tin cũ đâu rồi? anh bảo merge với nhau chứ có bảo thay thế đâu".*

#### a) Điều kiện: SP phải trả 2 result set

Kiểm tra trước khi bật:

```
RS1 = chi tiết  (nhiều dòng / phiếu, có ma_vt, so_luong, gia, tien...)
RS2 = master    (mỗi stt_rec 1 dòng)
Lien ket: RS1.stt_rec = RS2.stt_rec
```

Ví dụ đã kiểm chứng `asPORptBK01` (kỳ 2025):

| Result set | Dòng | Cột | Vai trò |
|---|---:|---:|---|
| RS1 | **1.371** | 40 | chi tiết |
| RS2 | **366** | 27 | danh sách phiếu |

`366/366` stt_rec của RS2 đều có trong RS1.

**SP chỉ trả 1 result set** (`asPORptBK02`, `asPORptBK03`) → **không** bật Master-Detail,
giữ bảng đơn.

#### b) Bật Master-Detail trong component

```php
// 1. Wrapper SP phai co callWithDataSets() — xem AsPORptBK01
// 2. Component override:
protected function usesDataSets(): bool
{
    return true;
}
```

`AbstractReport::submit()` tự động:
- gọi `$sp::callWithDataSets($payload)` thay vì `$sp::call()`
- `$rows` = `ph` (master), `$detailRows` = `ct` (chi tiết)
- `$detailColumns` lấy từ `sysReportResx.ct_formated_col_list`

#### c) Method có sẵn trong `AbstractReport`

| Method | Việc |
|---|---|
| `usesDataSets()` | override → `true` để bật |
| `hasDetail()` | có dữ liệu chi tiết để hiện không |
| `selectedDetailRows()` | các dòng chi tiết của phiếu đang chọn (lọc theo `detailKey`) |
| `detailColumnLabel($col)` | label cột chi tiết (4 tầng như `columnLabel`) |
| `resolveDetailColumns($row)` | lọc cột chi tiết theo `ct_formated_col_list` |

**Property mới:** `$detailRows`, `$detailColumns`, `$detailColumnLabelMap`, `$detailKey` (mặc định `stt_rec`).

#### d) `report-shell` render 2 bảng

```
[bảng master — 366 phiếu]
   ↓ click dòng
┌─ Chi tiết phiếu #3 ─────────────────── HDMH00115 ─┐
│ THÔNG TIN                                          │
│   <dl> 27 field của dòng đang chọn (bảng cũ)       │
│ CÁC DÒNG CHI TIẾT                                  │
│   <table> 5 dòng, header từ ct_formated_col_list   │
│   5 dòng chi tiết                                  │
└────────────────────────────────────────────────────┘
```

**Cơ chế:** một khối duy nhất `@if ([] !== $selectedRow)`:

| Phần | Điều kiện | Nội dung |
|---|---|---|
| **Thông tin** | luôn hiện khi có dòng chọn | `<dl>` từ `$selectedRow` |
| **Các dòng chi tiết** | `@if ($this->hasDetail())` | `<table>` từ `$detailRows` |

Báo cáo 1 bảng → chỉ hiện phần **Thông tin** (không có tiêu đề "Các dòng chi tiết").

#### e) Bảng Resx cho Master-Detail

| Cột Resx | Dùng cho | Method |
|---|---|---|
| `formated_col_list` | bảng master | `visibleColumns()` |
| `ct_formated_col_list` | bảng chi tiết | `visibleDetailColumns()` |
| `formated_col_list_nt` | master khi ngoại tệ | (chưa dùng) |
| `ct_formated_col_list_nt` | chi tiết khi ngoại tệ | (chưa dùng) |

Nhãn: `for($menuId,$maMau)` cho master, `forDetail($menuId,$maMau)` cho chi tiết.

#### f) Ví dụ đạt chuẩn — `porptbk01`

| | Trước | Sau |
|---|---|---|
| Bảng trên | 366 phiếu (sau khi lọc cột) | 366 phiếu |
| Panel chi tiết | **bên trên**, chỉ `<dl>` | **bên dưới**, **merge**: `<dl>` Thông tin + bảng Các dòng chi tiết |
| Tiêu đề | "Chi tiết dòng 23" | **"Chi tiết phiếu #3"** + `so_ct` |
| Header chi tiết | tên cột thô | **Mã VT, Tên VT, ĐVT, Số lượng, Giá mua, Tiền mua** |
| Số dòng chi tiết | 40 cột flat | **5 dòng** của riêng phiếu đó |

### 2.9.10. Định dạng số & ngày — `SimbaNumberFormat`

**Vấn đề:** bảng kê hiện số thô từ SQL Server: `4400000.0000`, `.0000`, `2025-01-03 00:00:00`.

**Nguồn sự thật — 2 tầng:**

#### a) Mã format trong `sysReportResx`

`formated_col_list` có trường `F=<mã>`:

```
ngay_ct:H=Ngày CT:F=dd/MM/yyyy:W=75,
so_luong:H=Số lượng:F=QT:W=55,
tien:H=Thành tiền:F=OA:W=80,
thue_gtgt:H=Thuế GTGT:F=OA:W=74,
tt:H=Tổng tiền:F=OA:W=77,
ty_gia:H=Tỷ giá:F=OA:W=61
```

Thống kê mã `F=` trong toàn bộ Resx:

| Mã | Số lần | Nghĩa |
|---|---:|---|
| `### ### ###` | 223 | pattern tiền trực tiếp |
| `dd/MM/yyyy` | 208 | ngày |
| `QT` | 144 | số lượng |
| `FA` | 29 | tiền ngoại tệ |
| `OP` | 28 | đơn giá |
| `###.##`, `##0.####`... | 20 | pattern trực tiếp |

#### b) Ánh xạ mã → cột cấu hình `SiSetup`

Theo `Framework.dll` (class `frmReport`, hàm đọc `formated_col_list`):

```csharp
switch (text.Left(2)) {
  case "QT": Format = SiSetup.Qty_Input_Format;       break;
  case "OA": Format = SiSetup.Amount_Input_Format;    break;
  case "FP": Format = SiSetup.Amount_Input_Format;    break;
  case "FA": Format = SiSetup.FCAmount_Input_Format;  break;
  case "OP": Format = SiSetup.Price_Input_Format;     break;
  case "##": Format = text;  // pattern truc tiep
}
```

Giá trị thực trong DB (cty `001`):

| Cột `SiSetup` | Giá trị |
|---|---|
| `Qty_Input_Format` | `### ### ###.##` |
| `Price_Input_Format` | `### ### ### ###` |
| `Amount_Input_Format` | `### ### ### ### ###` |
| `FCAmount_Input_Format` | `### ### ### ##0.#0` |

#### c) Quy tắc pattern .NET

| Ký tự | Nghĩa |
|---|---|
| `#` | chữ số **hoặc bỏ trống** (không hiện số 0 thừa) |
| `0` | chữ số **bắt buộc** (luôn hiện) |
| `.` | dấu thập phân |
| dấu cách trong phần nguyên | **dấu ngăn cách nghìn** |

⚠️ **SimbaERP dùng DẤU CÁCH ngăn cách nghìn**, không phải dấu chấm:
`4 400 000` — **không** phải `4.400.000`.

#### d) Service `SimbaNumberFormat`

| Method | Việc |
|---|---|
| `config()` | đọc 5 cột format từ `SiSetup`, cache theo request |
| `format($value, $code)` | `QT`/`OA`/`FP`/`FA`/`OP` hoặc pattern trực tiếp |
| `applyPattern($number, $pattern)` | áp dụng pattern .NET lên số |
| `formatDate($value, 'dd/MM/yyyy')` | đổi .NET date format → PHP |

#### e) Tích hợp `AbstractReport`

| Method | Việc |
|---|---|
| `displayValue($value, $column)` | format ô bảng master theo `F=` |
| `displayDetailValue($value, $column)` | format ô bảng chi tiết |
| `columnFormatMap()` | map `[cột => F=]` từ Resx |
| `detailColumnFormatMap()` | map của `ct_formated_col_list` |

`ReportColumnLabels::formats()` / `detailFormats()` / `parseFormats()` đọc mã `F=`.

`report-shell` truyền `$column` vào `displayValue($value, $column)`.

#### f) Kết quả — `porptbk01` kỳ 2025

| Cột | Trước | Sau |
|---|---|---|
| Ngày CT | `2025-01-03 00:00:00` | **`03/01/2025`** |
| Số lượng | `3.0000` | **`3`** |
| Thành tiền | `4400000.0000` | **`4 400 000`** |
| Thuế GTGT | `.0000` | **`0`** |
| Tổng tiền | `4400000.0000` | **`4 400 000`** |
| Tỷ giá | `1.0000` | **`1`** |
| Chi tiết — Số lượng | `67.0000` | **`67`** |
| Chi tiết — Giá mua | `420000.0000` | **`420 000`** |

#### g) Lưu ý

- **CSV export giữ số thô** (`csvValue`) — để Excel tự format, tránh mất dữ liệu khi tính toán.
- Cột không có `F=` → giữ nguyên giá trị gốc (không tự đoán định dạng).
- `CatalogServiceTimerTest` có **9 error có sẵn trên `main`** — không liên quan module báo cáo.

### 2.9.11. Trang kết quả — 4 lỗi thường gặp (bài học #447)

Đối chiếu `/simba/ca/rpt/glrptnkc03042008` với `/simba/po/rpt/porptbk01102002`
(đã đạt chuẩn) phát hiện **4 lỗi**. Task sau phải tự kiểm 4 điểm này.

#### a) 4 lỗi và cách phát hiện

| # | Triệu chứng trên màn hình | Nguyên nhân thật | Cách sửa |
|---|---|---|---|
| 1 | Số hiện `46040008.0000` thay vì `46 040 008` | `displayValue()` tra format bằng tên cột **nguyên gốc** (`Tien`), trong khi map key là `tien` (lowercase) → không khớp | Tra **cả 2 dạng**: exact + `mb_strtolower` |
| 2 | Nhãn cột hiện `Tien_nt` thay vì `Phát sinh NT` | `sysReportResx` ghi `tien_nt → 'Tien_nt'` — SimbaERP **chưa đặt nhãn**, chỉ chép lại tên cột | Nếu nhãn resx **trùng tên cột** → fallback `allLabels()` |
| 3 | Dòng tổng hiện `#GLRpt_TPS` | SP trả `bold=1`, `has_sysmsg=1`, `dien_giai` là **resource key** chưa dịch | `AbstractReport::translateSysMessages()` + const `SYS_MESSAGES` |
| 4 | Dòng tổng không in đậm | `report-shell` bỏ qua cột `bold` | `$row['bold'] == 1` → `bg-gray-100 font-semibold text-gray-900` |

#### b) ⚠️ `mb_strcasecmp()` KHÔNG tồn tại trong PHP

Lần đầu sửa lỗi #2 dùng `mb_strcasecmp()` → **fatal 500 toàn trang**.

```php
function_exists('mb_strcasecmp');  // false — PHP chỉ có strcasecmp()
```

**Đúng:**
```php
if (null !== $fromMenu && mb_strtolower($fromMenu) !== mb_strtolower($column)) {
```

**Bài học:** trước khi dùng hàm `mb_*`, kiểm `function_exists()` — PHP không có
đủ họ `mb_*` như tài liệu hay ngụ ý.

#### c) Contract của SP SimbaERP — cột tổng hợp

SP báo cáo SimbaERP đánh dấu dòng tổng bằng **2 cột kỹ thuật**:

| Cột | Giá trị | Ý nghĩa |
|---|---|---|
| `bold` | `1` / `0` | `1` = dòng tổng, phải in đậm |
| `has_sysmsg` | `1` / `0` | `1` = `dien_giai` là **resource key** (`#...`) |

**Quy tắc:** dòng có `bold=1` **không phải dữ liệu nghiệp vụ** — không tính vào
tổng, không cho click chọn chi tiết (hoặc xử lý riêng).

Mapping resource key đồng bộ với `GlCt::dienGiai()`:

```php
protected const SYS_MESSAGES = [
    '#CARptTMNH_DDK' => 'Dư đầu kỳ',
    '#CARptTMNH_DCK' => 'Dư cuối kỳ',
    '#CARptTMNH_TPS' => 'Tổng phát sinh trong kỳ',
    '#GLRpt_TPS'     => 'Tổng phát sinh',
];
```

Gặp key mới → **bổ sung vào đây**, không hardcode trong blade.

#### d) Format `FA` — số 0 ra `0.0` là ĐÚNG

`SiSetup.FCAmount_Input_Format = '### ### ### ##0.#0'`
→ `0` → **`0.0`** (pattern `#0` buộc 1 số thập phân).

**Không sửa** thành rỗng. Đây là hành vi .NET đúng, khớp SimbaERP.

| Code | Pattern | `0` | `1234.5` |
|---|---|---|---|
| `QT` | `### ### ###.##` | `0` | `1 234.5` |
| `OA` | `### ### ### ### ###` | `0` | `1 234` |
| `FA` | `### ### ### ##0.#0` | **`0.0`** | `1 234.5` |

#### e) Checklist kiểm trang kết quả (bắt buộc trước khi báo DONE)

- [ ] **Nhãn cột** — 100% tiếng Việt, không có `ma_xxx`, `Tien_nt`, `#KEY`
- [ ] **Format số** — có dấu cách ngăn nghìn (`1 234 567`), không `1234567.0000`
- [ ] **Format ngày** — `dd/MM/yyyy`, không `2025-01-03 00:00:00`
- [ ] **Dòng tổng** — in đậm + nền xám + diễn giải tiếng Việt
- [ ] **Đếm cột** khớp `formated_col_list` của `sysReportResx`
- [ ] Đối chiếu **cùng kỳ, cùng công ty** với 1 báo cáo đã đạt chuẩn
- [ ] **0 console error**, `errorMessage = null`

#### f) Cách đo bằng Playwright (không đoán bằng mắt)

```js
const w = window.Livewire.all().find(x => x.$wire.get('rows') !== undefined);
const t = document.querySelector('table');
return {
  headers: [...t.querySelectorAll('thead th')].map(x => x.textContent.trim()),
  row1: [...t.querySelectorAll('tbody tr')[0].querySelectorAll('td')].map(x => x.textContent.trim()),
  rows: (w.$wire.get('rows') || []).length,
  err: w.$wire.get('errorMessage'),
};
```

**Cảnh báo:** gọi `$wire.set()` + `$wire.call('submit')` trong **cùng 1
`page.evaluate`** có thể bị *"promise was garbage collected"* → phải tách
thành nhiều `evaluate` hoặc bấm nút thật.

### 2.9.12. Chuẩn trang kết quả — đối chiếu `/simba/so/rpt/sorptbk01`

**Trang chuẩn:** `/simba/so/rpt/sorptbk01` — mọi màn báo cáo **phải giống**.

#### a) Panel danh sách — cấu trúc 3 phần

```
┌─────────────────────────────────────────────────┐
│ Danh sách phiếu            ← header bg-gray-50  │
├─────────────────────────────────────────────────┤
│  #  │ Ngày CT │ Số CT │ ...     ← thead sticky  │
│  1  │ ...                                  ← tbody divide-y
├─────────────────────────────────────────────────┤
│ 17 dòng dữ liệu            [Xuất Excel] ← footer│
└─────────────────────────────────────────────────┘
```

```blade
<div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
    <div class="border-b border-gray-200 bg-gray-50 px-3 py-2 text-sm font-medium text-gray-700">
        Danh sách phiếu
    </div>
    <div class="max-h-[calc(100vh-320px)] overflow-x-auto overflow-y-auto">
        <table class="min-w-max text-left text-xs">
            <thead class="sticky top-0 z-10 bg-gray-50 text-gray-500">
                <tr><th class="border-b border-gray-200 px-2 py-2 text-right font-medium">#</th>...</tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <tr class="cursor-pointer hover:bg-sky-50">...</tr>
            </tbody>
        </table>
    </div>
    <div class="flex items-center justify-between border-t border-gray-200 bg-gray-50 px-3 py-2 text-xs text-gray-500">
        <span>{{ number_format(count($rows)) }} dòng dữ liệu</span>
        <x-button-loading ... wire:click="exportCsv">Xuất Excel</x-button-loading>
    </div>
</div>
```

#### b) Bảng 5 tiêu chí style

| # | Tiêu chí | Chuẩn | Sai |
|---|---|---|---|
| 1 | Header panel | `"Danh sách phiếu"` `bg-gray-50` | không có header |
| 2 | Footer panel | `"N dòng dữ liệu"` + nút Xuất Excel | không có / đặt trên bảng |
| 3 | Số | `tabular-nums` (thẳng cột) | `font-mono` |
| 4 | Độ rộng bảng | `min-w-max` (rộng theo nội dung) | `w-full` |
| 5 | Kẻ dòng | `divide-y divide-gray-100` trên `tbody` | `border-b` từng `td` |

#### c) Dòng tổng hợp — `bold` + `has_sysmsg`

| Cột | Giá trị | Xử lý |
|---|---|---|
| `bold` | `1` | **in đậm** + `bg-gray-100 font-semibold text-gray-900` |
| `has_sysmsg` | `1` | `dien_giai` là **resource key** → dịch qua `SYS_MESSAGES` |
| `bold` | `0` | dòng dữ liệu thường |

Mapping key đồng bộ với `GlCt::dienGiai()`, khai báo tại `AbstractReport::SYS_MESSAGES`.

#### d) Nút "Mở chứng từ" — MỞ TAB MỚI

**Yêu cầu Sếp:** mở tab mới, **không** điều hướng trang hiện tại (**giữ kết quả báo cáo**), **không** dùng drawer.

```blade
@php($voucherUrl = $this->voucherEditUrl($selectedRow))
@if (null !== $voucherUrl)
    <a href="{{ $voucherUrl }}" target="_blank" rel="noopener noreferrer"
        class="rounded bg-yellow-100 px-2 py-1 text-xs text-yellow-700 hover:bg-yellow-200"
        title="Mở chứng từ trong tab mới">
        Mở chứng từ
    </a>
@endif
```

`target="_blank"` + `rel="noopener noreferrer"` (bắt buộc — chống tabnabbing).

#### e) Map `ma_ct` → route edit chứng từ

```php
protected const VOUCHER_EDIT_ROUTES = [
    'CA1' => 'ca.vch.cavchca1.edit',
    'CA2' => 'ca.vch.cavchca2.edit',
    'CA4' => 'ca.vch.cavchca4.edit',
    'PO3' => 'po.vch.povchpo3.edit',
    'SO3' => 'so.vch.sovchso3.edit',
];
```

**Quy tắc:**

1. **CHỈ** khai báo loại chứng từ **đã có form edit** trong Portal
2. Chứng từ chưa port → **không** có trong map → `voucherEditUrl()` trả `null` → **nút tự ẩn**
3. **Cấm** hiện nút cho chứng từ chưa có form (dẫn tới 404)
4. Port form mới → **thêm 1 dòng** vào map

**Hiện trạng chứng từ trong báo cáo CA:**

| Báo cáo | `ma_ct` | Form edit |
|---|---|---|
| Sổ NK thu tiền | `CA1` | ✅ `ca.vch.cavchca1.edit` |
| Sổ NK chi tiền | `CA4`, `CA2` | ✅ cả hai |
| Sổ tiền gửi NH | `PO3`, `CA4`, `CA2` | ✅ cả ba |

**Đã port đủ 5 loại chứng từ** (PR #450). Không còn chứng từ nào trong báo cáo CA
bị ẩn nút "Mở chứng từ".

#### f) URL phải là **tương đối**

```php
return simbaroute($routeName, ['id' => $sttRec], false);  // absolute = false
```

**Lý do:** metadata SimbaERP chứa host riêng (`portaldev.diepxuan.io.vn`), **không phải**
host đang chạy → `absolute = true` sinh link sai domain.

#### g) Checklist kiểm trang kết quả

- [ ] Panel có header `"Danh sách phiếu"`
- [ ] Panel có footer `"N dòng dữ liệu"` + nút Xuất Excel
- [ ] Số dùng `tabular-nums`, có dấu cách ngăn nghìn
- [ ] Bảng `min-w-max`, `tbody divide-y`
- [ ] Dòng tổng **in đậm** + diễn giải tiếng Việt
- [ ] Nhãn cột 100% tiếng Việt
- [ ] Nút "Mở chứng từ" chỉ hiện với chứng từ có form
- [ ] Bấm nút → **tab mới**, trang báo cáo **giữ nguyên**
- [ ] `0 console error`, `errorMessage = null`

#### h) Verify bằng Playwright — mở tab mới

```js
const ctx = await b.newContext();
const p = await ctx.newPage();
// ... submit + selectRow ...
const tabsBefore = ctx.pages().length;
await p.click('a:has-text("Mở chứng từ")');
await p.waitForTimeout(6000);
const tabsAfter = ctx.pages().length;   // phải = tabsBefore + 1
```

### 2.9.13. Form chứng từ CA — 3 bug chặn `{id}/edit` (bài học #450)

Khi port form chứng từ CA (hoặc bất kỳ form nào auto-register qua `/{id}/edit`),
**phải kiểm 3 điểm sau** — nếu không form luôn trống hoặc 500.

#### a) `mount()` PHẢI nhận tham số route

Route auto-register sinh `/{id}/edit` và truyền `id` vào `mount()`. Nếu khai
báo `mount(): void`, Livewire **bỏ qua** tham số → form luôn ở chế độ tạo mới.

```php
// SAI — /123/edit vẫn ra chế độ create
public function mount(): void

// ĐÚNG
public function mount(?string $id = null): void
{
    if (null !== $id && '' !== trim($id)) {
        $this->sttRec = trim($id);   // hoặc $this->pStt_Rec
    }
}
```

**Triệu chứng:** URL đúng `/.../{id}/edit`, HTTP 200, nhưng `pMode='create'`,
`pStt_Rec=''`, form trống.

#### b) `asCAGetPH1` / `asCAGetPH2` BẮT BUỘC `@pMa_ct`

Đo thực tế trước khi sửa:

```
pMa_ct=CA2   → 1 dòng
pMa_ct=null  → 0 dòng
```

Thiếu `pMa_ct` → SP trả **0 dòng** → `loadPhieu()` không tìm thấy header.

```php
$result = AsCAGetPH2::call([
    'pMa_cty'  => CompanyCode::current(),
    'pStt_rec' => $this->pStt_Rec,
    'pMa_ct'   => self::MA_CT,      // ← BẮT BUỘC
]);
```

#### c) Ngày từ SP có thể là **string**, không phải Carbon

```php
// SAI — HTTP 500 "Call to a member function toDateString() on string"
$this->pNgay_Ct = $caPh2->ngay_ct->toDateString();

// ĐÚNG — chuẩn hoá trước
protected function toDate(mixed $value): ?string
{
    if (null === $value || '' === $value) return null;
    if ($value instanceof \DateTimeInterface) return $value->format('Y-m-d');

    $ts = strtotime((string) $value);

    return false === $ts ? null : date('Y-m-d', $ts);
}
```

#### d) Checklist port form chứng từ mới

- [ ] `mount(?string $id = null)` — nhận và gán `sttRec`
- [ ] SP `Get*` có đủ tham số bắt buộc (đối chiếu `INFORMATION_SCHEMA.PARAMETERS`)
- [ ] Chuẩn hoá ngày từ SP (string **và** Carbon)
- [ ] Đối chiếu header param CA1 vs CA4: CA1 dùng `@pTk_no` (không `@pTk_co`),
      **không** có `pKht_tain` / `pT_Thue` / `pT_Tt_nt` / `pT_Tt`
- [ ] Thêm vào `AbstractReport::VOUCHER_EDIT_ROUTES` để nút "Mở chứng từ" hiện
- [ ] Verify **mở `/edit` thật** → `pMode='edit'`, `pSo_Ct` khớp DB, có dòng chi tiết

## 3. ARDMKH Save: default không được `NULL`

Theo `simba-docs/tables/ArDmKh.md`, hầu hết cột `NOT NULL` có default:

- String: `''`
- Decimal: `0`
- Bit: `0` / `1`

Khi gọi `asARInsDMKH` / `asARUpdDMKH`, payload phải convert null thành default:

```php
protected function stringValue(?string $value): string
{
    return (string) ($value ?? '');
}

protected function numberValue(mixed $value): float
{
    return null === $value || '' === $value ? 0.0 : (float) $value;
}
```

Các wrapper `AsARInsDMKH` / `AsARUpdDMKH` phải khai báo output `pRet`:

```php
'pRet' => ['type' => 'INT', 'output' => true],
```

## 4. Header / SimbaPage

- `SimbaPage` là nơi duy nhất render `x-head-title` và `x-slot name="header"` cho màn hình `/simba/*`.
- Các Livewire component con trong `SimbaPage` **không được lặp lại** `x-head-title` / `x-slot name="header"`.
- View danh sách đặt nút `Create` trong toolbar nội dung, không đưa vào header slot.
- Danh sách ARDMKH không dùng pagination; load toàn bộ rows một lần và dùng client-side JS filter (Alpine).
- View form đặt link `Quay lại` trong toolbar nội dung; tiêu đề thêm/sửa hiển thị trong nội dung nếu cần.
- Đã áp dụng cho ARDMKH SO/PO/CA:
  - `so/dict/ardmkh*.blade.php`
  - `po/dict/ardmkh*.blade.php`
  - `ca/dict/ardmkh*.blade.php`

## 5. Input autocomplete khách hàng / đối tượng

- `input-khachhang` là lookup dùng chung cho khách hàng, nhà cung cấp và nhân viên theo `mode`.

### Quy tắc search chung (áp dụng cho mọi filter/list/autocomplete)

- Search luôn chuẩn hóa trước khi so khớp: bỏ dấu NFD, quy `đ/Đ` về `d`, lowercase, gộp khoảng trắng.
- Khớp theo **dãy con đúng thứ tự** (subsequence) sau khi bỏ khoảng trắng: query không cần nằm liền nhau, không cần bắt đầu từ, và không cần là chữ cái đầu mỗi từ.
- Ví dụ `Thủy Đông Hà` khớp cả `tdh`, `tda`, `ygh`, `thuy dong`, `dong ha`.
- Không dùng alias, không dùng bí danh từ khóa, không dùng viết tắt chữ cái đầu mỗi từ, không hardcode từ khóa nào vào filter.
- Thứ tự kết quả ưu tiên: mã chính xác → tên chính xác → chuỗi liên tiếp (contains) → dãy con đúng thứ tự.
- `commitSearch()` chỉ tự chọn khi có một kết quả rõ ràng; nhiều kết quả thì giữ dropdown để người dùng chọn.

### Chi tiết áp dụng

- Search luôn chuẩn hóa trước khi so khớp: bỏ dấu NFD, quy `đ/Đ` về `d`, lowercase, gộp khoảng trắng.
- Danh sách dùng client-side filter (vd ARDMKH, INDMVT) phải áp dụng cùng quy tắc dãy con đúng thứ tự cho toàn bộ field được tìm kiếm.

## 6. Danh sách chứng từ và bảng phụ chi tiết

- Danh sách voucher SO3/PO3 không đặt nút `Sửa` trực tiếp trong bảng chính và không có cột `Chi tiết`.
- Click dòng chứng từ sẽ mở bảng phụ `Chi tiết phiếu #N` bên dưới; click lại dòng đang mở sẽ đóng, click dòng khác sẽ chuyển selection.
- Bảng phụ hiển thị chi tiết vật tư lấy từ CT result set của SP filter, không gọi SP load edit riêng.
- Nút `Sửa` / `Xóa` đặt bên phải header bảng phụ; action xóa dùng `wire:confirm` và SP delete gốc.
- `Xuất Excel` đặt ở footer bảng chính, không đặt trong tab lọc.

## 7. Bảng kê gộp nhiều loại chứng từ — cột `Loại phiếu`

- Báo cáo bảng kê gộp nhiều loại chứng từ (vd `SORptBK01` gộp SO1–SO5; menu `06.20.53`/`06.20.56` là các mẫu in riêng cho SO4/SO5 nhưng cùng form) **bắt buộc hiển thị cột `Loại phiếu`** trong bảng phiếu để phân biệt từng loại.
- Giá trị cột lấy `ma_ct` từ PH result set của SP, map sang `ten_ct` từ danh mục `asSIGetDmSo_ct` (đã load sẵn cho dropdown lọc); fallback hiển thị chính `ma_ct` nếu chưa có trong danh mục.
- Cột đặt đầu bảng phiếu, class `text-left whitespace-nowrap`; khi export CSV cũng phải kèm cột `Loại phiếu`.
- Ví dụ đã áp dụng: `So\Rpt\Sorptbk01` (`phieuColumns()` + `phieuCellValue()` + `csvRows()`, helper `voucherTypeName()`).

### Bảng hiển thị đầy đủ cột của SP (auto-generate như SimbaERP)

- Báo cáo master-detail (vd `SORptBK01`) phải hiển thị **mọi cột** mà SP trả về, không chỉ subset cố định — giống DataGridView của SimbaERP (`ReportGridviewBrowseDynamic` tự sinh cột từ DataTable của result set).
- Cách làm: khai báo các cột quen thuộc (nhãn tiếng Việt, canh lề, xử lý VND/NT) trước, sau đó `appendDynamicColumns()` tự bổ sung các cột còn lại của từng dòng với nhãn từ `extraColumnLabel()` và class từ `extraColumnClass()`.
- Bỏ qua cột liên kết nội bộ `stt_rec`; bỏ qua biến thể tiền tệ không được chọn (`isCurrencyVariantToSkip()` theo `pMa_nt`) để không trùng cột tiền chính.
- Tên cột chuẩn của PH/CT `asSORptBK01` lấy từ SQL definition trên SQL Server (không lấy từ bảng voucher `SO3` vì khác tên): PH trả về `tien2`/`tien_nt2`, `thue_gtgt`/`thue_gtgt_nt`, `tt`/`tt_nt`; CT trả về `gia2`/`gia_nt2`, `tien2`/`tien_nt2`, `thue_gtgt`/`thue_gtgt_nt`, `tt`/`tt_nt`.
- Cột động chỉ thêm khi có nhãn tiếng Việt trong `extraColumnLabel()`; không hiển thị cột raw chỉ có tên kỹ thuật (vd `ma_cty`, `stt_rec0`, `ma_lo`, `ma_vitri`, `tk_pt`, `tk_thue`, `tk_ck_ds`) vì DataGridView gốc không có header tương ứng.
- Không viết tắt nhãn nghiệp vụ khi có thể đọc rõ: `ck_ds`/`t_ck_ds` hiển thị là `Chiết khấu doanh số`, `tien_ck` hiển thị là `Tiền chiết khấu`, `tk_ck_ds` hiển thị là `TK chiết khấu doanh số`; không dùng `CK ĐS`/`Tiền CK`.
- Định dạng cell động theo loại cột: cột tiền (`isMoneyColumn()`) dùng `moneyCell()` (định dạng số, ô trống hiển thị `—`), cột ngày (`ngay*`) dùng `dateValue()`, còn lại chuỗi thô — qua `dynamicCellValue()`.
- CSV export cũng phải kèm đủ các cột động (đi qua `phieuColumns()`/`chiTietColumns()`), ô tiền trống xuất `''` (dùng cờ `$forExport` của `phieuCellValue()`/`chiTietCellValue()`).

### Phiếu trả lại (SO4) / giá trị âm và ô tiền trống

- SO4 (phiếu nhập hàng bán bị trả lại) lưu số tiền **dương** trong `SoPh4`; dấu âm chỉ áp dụng khi post GL (`asPostSoPh4_glct`). **Phải đánh dấu theo `ma_ct == 'SO4'`**, không dựa vào dấu âm, nếu không phiếu trả hàng không bao giờ có màu; cell âm nói chung vẫn được đánh dấu.
- Màu đánh dấu dùng `text-red-500` (đỏ nhạt, nhẹ nhàng, không gây rối / không xáo trộn design), không đổi nền row (giữ pattern hover/chọn `sky-50`).
- Ô tiền/thuế/thanh toán trống (phiếu không phát sinh tiền, vd SO1 đơn đặt hàng) hiển thị `—` trong UI nhưng CSV export vẫn xuất `''`.
- Ví dụ đã áp dụng: `So\Rpt\Sorptbk01` (`phieuCellClass()` / `chiTietCellClass()` đánh dấu theo `ma_ct == 'SO4'` hoặc giá trị âm; `moneyDisplay()` cho placeholder `—`; `columnKeys()` map tên cột PH/CT; `appendDynamicColumns()` + `dynamicCellValue()` cho cột động của SP).

## 8. Khóa sổ liệu kỳ (`SiSetup.ngay_ks`)

### Quy tắc

- Mốc khóa sổ lưu ở `SiSetup.ngay_ks`, đọc theo công ty hiện tại — **không hardcode**.
- Chứng từ hợp lệ khi `ngay_ct > ngay_ks` (bằng ngày khóa sổ **vẫn bị chặn**).
- Hành động tính/post theo kỳ hợp lệ khi `ngay2 > ngay_ks`.
- Không có cấu hình `ngay_ks` → **không chặn** (tránh chặn nhầm).
- Dùng service `Diepxuan\Catalog\Services\KhoaSo` (singleton, cache theo request):
  `lockDate()`, `isDocumentDateLocked()`, `isPeriodLocked()`,
  `assertDocumentDateNotLocked()`, `assertPeriodNotLocked()`.
- Message tiếng Việt: "Không được nhập/sửa/xóa chứng từ trước ngày khóa sổ." và
  "Kỳ đã khóa sổ, không thể thực hiện tính toán/kết chuyển."

### `ngay_ks` KHÔNG liên quan màn xem báo cáo

Đã rà toàn bộ `simba-docs/decompiled/asia/*`: chỉ **15 DLL** dùng `ngay_ks` và
**không DLL nào là báo cáo** (`*Rpt*`). Tất cả đều là hành động ghi/tính dữ liệu:
`CoCalcCost`, `CoDelPostCP2GL`, `CoPostCPTT2GL`, `FACalKHTS`, `FADelCC2GL`,
`FADelKHTS`, `FADelTS2GL`, `FAPostCC2GL`, `GLPost2DGTG`, `GLPost2GL`,
`GLPost2GLKC`, `INCalGiaNTXT`, `SIAbout`, `SMKS`, `SOTaOut`.

Cảnh báo thuật ngữ: "kỳ báo cáo" (`cboKyBc`) trong simba-docs là **tham số đầu vào
của hành động tính/post** (vd `FACalKHTS`, `INCalGiaNTXT`, `CoPostCPTT2GL`), không
phải màn hiển thị báo cáo. Vì thế message lỗi không dùng chữ "kỳ báo cáo".

| Loại màn hình | Guard `ngay_ks`? |
|---|---|
| Form chứng từ (nhập/sửa/xóa) | **Có** — theo `ngay_ct`, áp cho cả `submit()` và `delete*()` |
| Hành động tính/post theo kỳ | **Có** — theo `ngay2` |
| Màn cập nhật `ngay_ks` (`/simba/si/vch/smks`) | Không (chính là nơi mở khóa) |
| Màn xem báo cáo / tra cứu | **Không** — phải xem được kỳ đã khóa |
| Đường xóa chứng từ (kể cả xóa từ bảng kê báo cáo) | **Có** — xóa là ghi dữ liệu |

### Bắt buộc: guard cả đường xóa

Nhiều SP xóa **không có** tham số `pNgay_ks` nên SQL không tự chặn:
`asSODelPH3`, `asPODeletePO3`, `asCADelCT2`, `asCADelPH2`, `asSOUpdPH3`,
`asPOUpdPH3`, `AsPostCaPh2_glct`. Các form gọi nhóm này **phải tự guard** ở tầng
Livewire cho cả `submit()` lẫn `delete*()`. Đã áp dụng: `Sovchso3Edit`,
`Povchpo3Edit`, `Phieubaono`, `Sorptbk01::deleteVoucher()`.

## 9. Cờ loại đối tượng `iskh` / `isncc` / `isnv` (ARDMKH)

### Quy tắc

- Một đối tượng ARDMKH có thể **đồng thời** là khách hàng, nhà cung cấp và nhân viên —
  ba cờ độc lập, không loại trừ nhau.
- `iskh = 1` → là khách hàng (SO/AR dùng).
- `isncc = 1` → là nhà cung cấp (PO/AP dùng).
- `isnv = 1` → là nhân viên (CA dùng).
- Cả ba cột là `NOT NULL`, default `1` theo `simba-docs/tables/ArDmKh.md`.
- Việc lọc theo module do **tham số `pModuleId` của `asARGetDMKH`** quyết định:
  `'AR'` = khách hàng, `'AP'` = nhà cung cấp, `'CA'` = nhân viên.

### Bắt buộc khi lưu (save/persist)

- **KHÔNG hardcode** `pIskh`/`pIsncc`/`pIsnv` trong payload SP. Phải lấy từ checkbox
  người dùng chọn: `$this->isKh ? 1 : 0`, v.v.
- Lý do: hardcode làm **mất cờ** của đối tượng. Ví dụ đã xảy ra: `2VANQT` vừa là
  khách hàng vừa là nhà cung cấp; form PO hardcode `pIskh => 0, pIsncc => 1` nên mỗi
  lần bấm Lưu đều **xoá cờ khách hàng**, biến đối tượng thành chỉ còn nhà cung cấp.
- Form phải hiển thị đủ 3 checkbox `isKh` / `isNcc` / `isNv` cho người dùng quyết định.
  Đã áp dụng cho `po/dict/ardmkh-form`, `so/dict/ardmkh-form`, `ca/dict/ardmkh-form`.

### Bắt buộc: gửi đủ cột NOT NULL khi save

`ArDmKh` có **35 cột NOT NULL** (xem `simba-docs/tables/ArDmKh.md`). Nếu payload SP thiếu
tham số, SP nhận `NULL` và SQL Server báo:

```
Cannot insert the value NULL into column '<ten_cot>', table 'ArDmKh'; column does not allow nulls. UPDATE fails.
```

Vì vậy mọi form ARDMKH **phải** gửi đủ các cột sau (đã áp dụng PO/SO/CA):

- Chuỗi (default `''`): `pHome_page`, `pMa_ngh`, `pTen_nh`, `pCn_nh`, `pSo_tk_nh`,
  `pTinh_tp_nh`, `pMa_tt`, `pMa_httt`, `pGhi_chu`, cùng các cột đã có.
- Số (default `0`): `pGh_no`, `pHan_ck`, `pTl_ck`, `pHan_tt`, `pLs_qh`.
- Bit (default `0`/`1`): `pTinh_dt_nb`, `pIskh`, `pIsncc`, `pIsnv`, `pKsd`.

Helper dùng chung trong `Po\Dict\ArdmkhForm`: `stringValue()` (null → `''`) và
`numberValue()` (null/`''` → `0`). Đây chính là quy tắc §3 áp dụng cho đầy đủ payload.

## 10. Sidebar `SimbaERP Menus` — trạng thái `active`

### Quy tắc hiển thị

Sidebar `SimbaERP Menus` (component `System\SimbaErpMenus`, hiển thị tại `/simba`) **hiển thị
TOÀN BỘ menu** trong `sysMenu`, gồm cả menu `active = 0`. Mỗi dòng có **chấm tròn trạng thái
ngay sau icon**:

| Chấm | Ý nghĩa | Nguồn |
|---|---|---|
| 🟢 **xanh** (`bg-emerald-500`) | `active = 1` — menu đang hoạt động trên SimbaERP gốc | `sysMenu.active` |
| 🔴 **đỏ** (`bg-red-500`) | `active = 0` — menu đang **tắt** trên SimbaERP gốc | `sysMenu.active` |

- Tên menu `active = 0` hiển thị màu xám nhạt (`text-gray-400`) để phân biệt trực quan.
- Header và footer hiển thị số liệu: `{activeCount} bật` / `{disabledCount} tắt`.

### Lý do hiển thị cả menu tắt

- Thấy được **toàn cảnh** module SimbaERP so với phần Portal đã port.
- Phát hiện menu bị tắt do **chưa mua license/chưa triển khai** (vd HR 48/48, SA 22/22,
  MM 17/17 đều `active = 0`) thay vì tưởng Portal thiếu.
- Chấm đỏ **không phải lỗi Portal** — Portal đọc đúng giá trị `active` từ `sysMenu`.

### Bắt buộc

- **KHÔNG** sửa `active` trực tiếp qua Portal. Muốn bật/tắt phải cập nhật trên **SimbaERP gốc**.
- `SimbaMenuRepository::activeMenus()` vẫn là API lọc `active = 1` cho các nơi cần menu hoạt động
  (navigation, đếm menu). Chỉ `SimbaErpMenus` dùng `allMenus()` để hiển thị đầy đủ.
- Sau khi đổi `active` trên DB, cần refresh cache `SimbaMetadataService` để sidebar nhận thay đổi.
- Mỗi nhóm menu `active = 0` có task riêng trong `docs/tasks/` (task 384–394, gom theo module)
  ghi danh sách menuid cần dựng màn hình khi được bật.

## 11. Tailwind CSS — dùng bình thường, không cần build tay

### 11.1. Tailwind là CSS chính thức của dự án

Mọi view Blade **dùng Tailwind utility class trực tiếp**. Không viết CSS thuần.

```blade
<div class="mt-4 flex flex-wrap items-center justify-between gap-3">
    <button type="button" class="rounded-md bg-blue-600 px-3 py-1.5 text-sm text-white hover:bg-blue-700">
        Mới
    </button>
</div>
```

- Config: `tailwind.config.js`, quét `./diepxuan/*/resources/views/**/*.blade.php` + `./resources/views/**`
- Entry: `resources/css/app.css` (`@tailwind base/components/utilities`), nạp qua `@vite` trong layout
- **Tailwind build đúng mọi class có trong Blade** — kể cả class mới chưa từng dùng

### 11.2. Service watch đã chạy — KHÔNG cần `npm run build` thủ công

Dự án **đã có service watch** rebuild CSS/JS tự động khi Blade thay đổi.

> ✅ **Cứ viết class Tailwind mới bình thường.** Không cần:
> - chạy `npm run build`
> - kiểm tra `grep "<class>" public/build/assets/*.css`
> - đổi sang class "đã có sẵn" để tránh rebuild

**Cấm** kết luận "class không tồn tại" khi thấy element không style. Nếu gặp element
vô hình/không style, kiểm tra **logic hiển thị** (Alpine `x-show`, `@disabled`,
điều kiện Blade) trước — không đổ cho Tailwind.

### 11.3. Bài học — kết luận sai đã mắc

Khi nút "Phân quyền" vô hình, agent kết luận **sai** là "Tailwind purge class
`bg-emerald-600`" rồi khuyên "ưu tiên class có sẵn trong build".

**Sai ở đâu:** lúc đó `public/build/assets/app-*.css` được build **09:22**, còn Blade
sửa **13:58** — CSS cũ 4.5 giờ. Nguyên nhân là **CSS chưa rebuild**, không phải purge.

**Sếp chất vấn:** *"vì sao không có ml-auto? khi có css sẽ tự build mà?"* — đúng.

**Quy tắc rút ra:**

| ❌ Không làm | ✅ Làm |
|---|---|
| Kết luận Tailwind purge | Kiểm tra CSS có rebuild chưa (mtime) |
| Khuyên đổi sang class "có sẵn" | Giữ class đúng thiết kế |
| Chạy `npm run build` thủ công | Tin service watch đã chạy |
| Đổ lỗi cho CSS khi element vô hình | Kiểm tra `x-show` / `@disabled` / `@if` trước |

## 12. API & Mobile App (Expo)

### Bắt buộc đọc trước khi làm

Task chạm **API, mobile app, hoặc tích hợp Expo** phải đọc `docs/api/` theo thứ tự:

1. [`docs/api/README.md`](api/README.md) — **kiến trúc + quy ước**. Đặc biệt §4 (logic song song web+app) và §6 (quy ước đặt tên).
2. [`docs/api/ENDPOINTS.md`](api/ENDPOINTS.md) — hiện trạng 16 endpoint. Biết cái gì đang hỏng, tránh sửa mò.
3. [`docs/api/ROADMAP.md`](api/ROADMAP.md) — danh sách endpoint cần viết + mapping SP gốc.
4. [`docs/api/AUTH.md`](api/AUTH.md) — Sanctum token.
5. [`docs/api/EXPO.md`](api/EXPO.md) — tích hợp Expo cụ thể.

### Hiện trạng (2026-11-28)

| Mục | Trạng thái |
|---|---|
| Endpoint dùng được | **0 / 16** |
| `/api/v1/SoPh3` | Hỏng — `SoPh3` không import, 4 property không khai báo, 4/5 method `void` |
| `/api/v1/products`, `/api/v1/categories` | Stub trả 501 — tên **không khớp nghiệp vụ SimbaERP** |
| Sanctum token | Chưa bật `HasApiTokens` |
| `config/cors.php` | **Chưa tồn tại** |
| Response khi thiếu token | `302 /login` (HTML) thay vì `401` JSON |
| App | **Expo (React Native)** — xem `EXPO.md` |

### Đối xứng 1-1: web ↔ API

Web và API **phải đối xứng 1-1** về đường dẫn, để ai đọc web biết ngay API ở đâu và ngược lại:

| | Web | API |
|---|---|---|
| Component | `src/Http/Livewire/{Module}/{Kind}/{PascalSlug}.php` | `src/Http/Api/V1/{Module}/{Kind}/{PascalSlug}Controller.php` |
| Class | `Http\Livewire\In\Dict\Indmkho` | `Http\Api\V1\In\Dict\IndmkhoController` |
| Route name | `in.dict.indmkho` | `api.v1.in.dict.indmkho` |
| URI | `/simba/in/dict/indmkho` | `/api/v1/in/dict/indmkho` |
| Resource | view Blade | `Http/Resources/V1/{Module}/{Kind}/{PascalSlug}Resource.php` |
| Logic | → `Queries/{Module}/{Kind}/{PascalSlug}Query.php` | → **cùng** `Queries/.../{PascalSlug}Query.php` |

**Quy tắc đặt tên:** mọi thành phần mang **cùng** tên `{PascalSlug}` — không đặt tên nghiệp vụ khác:

| Thành phần | Tên |
|---|---|
| Component web | `{PascalSlug}` |
| Controller API | `{PascalSlug}Controller` |
| Resource | `{PascalSlug}Resource` |
| **Query** | **`{PascalSlug}Query`** |

Ví dụ SAI: `Indmkho` (web) + `KhoQuery` (query) — tên lệch, khó tra.
Ví dụ ĐÚNG: `Indmkho` + `IndmkhoController` + `IndmkhoResource` + `IndmkhoQuery`.

**Ví dụ mẫu (đã triển khai):** `In\Dict\Indmkho` (web) ↔ `Api\V1\In\Dict\IndmkhoController` (API), cả hai gọi `Queries\In\Dict\IndmkhoQuery`.

### Tự động đăng ký route

**KHÔNG sửa `routes/api.php`** khi thêm màn mới — route tự sinh theo convention (giống `routes/web.php`):

```
src/Http/Api/V1/{Module}/{Kind}/{PascalSlug}Controller.php
  -> route api.v1.{module}.{kind}.{slug}        GET /api/v1/{module}/{kind}/{slug}
  -> route api.v1.{module}.{kind}.{slug}.show   GET /api/v1/{module}/{kind}/{slug}/{id}  (nếu có method show)
```

Chỉ cần **thêm file** controller → route xuất hiện. Nhiều PR song song không conflict ở file dùng chung.

### Quy tắc bắt buộc

- **Kiến trúc:** nghiệp vụ đặt trong `Actions/` (write) và `Queries/` (read), **không** viết trong API controller. Web (Livewire) và app (API) cùng gọi tầng này — 1 nguồn logic, 2 adapter.
- **Không tự đặt tên resource.** Dùng tiếng Việt không dấu kebab-case theo nghiệp vụ SimbaERP: `doi-tuong`, `vat-tu`, `kho`, `hoa-don-ban`, `hoa-don-mua`, `phieu-thu`, `phieu-chi`. **Cấm** `products`/`categories`/`invoices`.
- **Dữ liệu qua SP wrapper**, không query trực tiếp bằng Eloquent trong API (AGENTS.md §2). Eloquent chỉ fallback khi `simba-docs` không có SP phù hợp, phải ghi lý do.
- **Guard nghiệp vụ không được bỏ qua trên API:** `KhoaSo` (khóa sổ), `ksd` (khóa sử dụng), đủ 35 cột NOT NULL của `ArDmKh`, tra cứu `firstExactMatch` (không prefix), cờ `iskh/isncc/isnv` lấy từ client.
- **Response:** `{data: ...}` cho thành công, `{message, errors}` cho lỗi, ISO 8601 kèm offset cho ngày giờ, message tiếng Việt.
- **Versioning:** breaking change → `/api/v2`, không sửa `/v1`.
- **Không xoá/sửa route API cũ** khi chưa có PR riêng được duyệt — app đã phát hành có thể còn gọi.

### Việc cần làm trước khi app dùng được (Phase 0)

| # | Việc | File |
|---|---|---|
| 1 | Bật `HasApiTokens` trên `User` | `app/Models/User.php` |
| 2 | Tạo `config/cors.php` (chưa tồn tại) | `config/cors.php` |
| 3 | Render JSON cho `api/*` | `bootstrap/app.php` |
| 4 | `POST /api/v1/auth/token`, `POST /auth/revoke`, `GET /me` | `Http/Api/V1/` |
| 5 | Xoá `SoPh3Controller`, `CatalogController`, `CategoryController` | `Http/Api/`, `Http/Controllers/` |

## 13. Phân biệt "Phase" — task board vs lộ trình API

Dự án có **hai hệ "Phase" độc lập**, không được gộp:

| Hệ | Vị trí | Ý nghĩa |
|---|---|---|
| **Phase của task board** | `docs/tasks/*.md` (phase hiện tại) và `docs/tasks/phase 1/*.md` (phase 1) | Giai đoạn phát triển: **port** từ SimbaERP .NET → **mở rộng** chức năng Portal |
| **Phase của lộ trình API** | `docs/api/README.md` §5 | Bước triển khai API: **0** nền tảng auth → **1** đọc → **2** ghi → **3** offline sync |

### Cách gọi đúng

| Đúng | Sai |
|---|---|
| "API Phase 1" (bước đọc dữ liệu) | "Phase 1 API" |
| "Phase 1 của task board" | "Phase 1" khi ngụ ý lộ trình API |

**Khi viết docs:** luôn ghi rõ "API Phase N" hoặc "task board Phase 1". Không viết
"Phase 1" trần vì sẽ gây nhầm giữa 18 task mở rộng (`docs/tasks/phase 1/`) với
bước thứ 2 của lộ trình API.

## 14. Task API docs — `docs/tasks/api/{id}.md`

### Quy ước

Khi làm API cho một task đã có (task port màn hình web), phải tạo **`docs/tasks/api/{id}.md`** và khai báo ref trong task gốc.

| Vị trí | Nội dung |
|---|---|
| `docs/tasks/api/{id}.md` | Endpoint đã xuất: method, URL, mô tả, trạng thái, bằng chứng kiểm chứng |
| `docs/tasks/{id}-*.md` | Dòng khai báo `**API docs:** api/{id}.md` (hoặc dạng bảng `| **API docs** | [api/{id}.md](api/{id}.md) |`) |

### Task Manager hiển thị gì

`TaskRepository::parseApiRef()` đọc ref, sau đó:

1. **Tag `api` màu xanh** trên Kanban card và cột API trong view Danh sách
2. **Khối "API đã làm"** trong panel chi tiết, gồm:
   - `{done}/{total}` và `%` hoàn thành
   - Progress bar
   - Checklist từng endpoint với ✓ / ○
   - Ref file (vd `api/100.md`)

### Định dạng checklist API

Trong `api/{id}.md`, dùng checklist chuẩn markdown — Task Manager parse và tính %:

```markdown
- [x] GET /api/v1/in/dict/indmkho — danh sách kho
- [ ] POST /api/v1/in/dict/indmkho — tạo kho (chưa làm)
```

### Bắt buộc

- **Một task chỉ có một file** `api/{id}.md` — gom hết endpoint của task đó.
- % hoàn thành API **tách riêng** khỏi checklist task gốc (không trộn).
- Task chưa có API thì **không** tạo file, không khai báo ref — tránh nhiễu.
- Task API thuần (không có màn hình web, vd task 438 menu API) vẫn dùng cùng convention.

## Liên quan

- `docs/README.md` — documentation index
- `docs/SIMBA-DOCS.md` — hướng dẫn simba-docs
- `docs/DESIGN.md` — design tokens UI
- `docs/DEVELOPMENT.md` — setup dev
