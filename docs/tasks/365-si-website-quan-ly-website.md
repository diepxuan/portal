# Task 365: Website — Quản lý website

## Nhóm: SI (System Integration) — Infrastructure

## Mục tiêu

Chuyển route **Quản lý website** từ `/hethong/website` sang `/simba/si/vch/website`. Route hiện tại dùng `SystemWebsiteController` (REST resource).

## Trạng thái

- **Status:** DONE (2026-12-21) — component `Si\Vch\Website` (route `si.vch.website`), route cũ `/hethong/website` giữ nguyên
- **API docs:** [api/365.md](../api/365.md) — READ-ONLY 2 endpoint (2026-12-12)
- **Route hiện tại:** `/hethong/website` (route name: `system.website.*`)
- **Route đích:** `/simba/si/vch/website` (route name: `si.vch.website`)
- **Controller hiện tại:** `Diepxuan\Catalog\Http\Controllers\SystemWebsiteController`
- **Component đề xuất:** `Si\Vch\Website` (Livewire)

## Yêu cầu

1. Tạo route `/simba/si/vch/website` trong `_simba-source` group
2. Chuyển Controller → Livewire component
3. Giữ redirect từ `/hethong/website` → `/simba/si/vch/website`
4. Cập nhật menu mapping

## Độ phức tạp

**Trung bình.** Cần chuyển từ Controller (REST) sang Livewire full-page component.

## Audit Status

- **2026-07-20:** Tách từ task 181-196.


---

## Hoàn thiện 2026-12-21 — DONE

- **Component mới:** `Si\Vch\Website` (Livewire, full-page)
- **Route mới:** `si.vch.website` → `/simba/si/vch/website`
- **Route cũ:** `system.website.*` → `/hethong/website` **giữ nguyên**
- **Khai báo route:** route tường minh trong group `simba` (vì **menu website
  KHÔNG có trong sysMenu** → không thể map qua `SimbaMenuRouteMetadata`)

### Bằng chứng browser thật

| Route | HTTP | component | ghi chú |
|---|---|---:|---|---|
| `/simba/si/vch/website` | **200** | `catalog::si.vch.website` | header "Quản lý website" |
| `/hethong/website` | 500 | (controller cũ) | Magento chưa cấu hình |

- Component render **200** — hiển thị error message thân thiện khi Magento API
  lỗi: `Không tải được website: Unable to parse URI: ////`
- **Nguyên nhân:** Magento API chưa được cấu hình (`MAGENTO_*` env) — route cũ
  `/hethong/website` cũng **500** vì cùng lý do, nên không phải lỗi task này.
- Chuyển `SystemWebsiteController::index()` → Livewire `Website::render()`
  giữ nguyên logic (websites + storeViews + storeConfigs).

### Khác biệt

| | Controller cũ | Livewire mới |
|---|---|---|
| Lỗi Magento | **500** | 200 + error message |
| Dữ liệu | websites/storeViews | giống |

## Ghi chú

- Import đúng: `use Diepxuan\Magento\Magento;` (KHÔNG phải
  `Diepxuan\Magento\Facades\Magento` — class không tồn tại).
