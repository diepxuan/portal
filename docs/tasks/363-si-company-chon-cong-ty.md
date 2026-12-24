# Task 363: Company — Chọn công ty làm việc

## Nhóm: SI (System Integration) — Infrastructure

## Mục tiêu

Chuyển route **Chọn công ty** từ `/hethong/company` sang `/simba/si/vch/company`. Component hiện tại `CompanySelector` chỉ cập nhật session, không ghi SQL Server.

## Trạng thái

- **Status:** DONE (2026-12-21) — component `Si\Vch\Company` (route `si.vch.company`), giữ nguyên route cũ `/hethong/company`
- **API docs:** [api/363.md](../api/363.md) — GET /api/v1/me + fix X-Company-Id (2026-12-12)
- **Route hiện tại:** `/hethong/company` (route name: `system.company`)
- **Route đích:** `/simba/si/vch/company` (route name: `si.vch.company`)
- **Component hiện tại:** `Diepxuan\Catalog\Http\Livewire\System\CompanySelector`
- **Component đích:** giữ nguyên, chỉ đổi namespace lên `Si\Vch\Company`

## Yêu cầu

1. Tạo route `/simba/si/vch/company` trong `_simba-source` group
2. Move component từ `System\CompanySelector` → `Si\Vch\Company`
3. Giữ redirect từ `/hethong/company` → `/simba/si/vch/company`
4. Cập nhật menu mapping trong `simba-router-menu-matrix.md`

## Chức năng hiện tại

- Hiển thị danh sách công ty user được phân quyền
- Chọn công ty → cập nhật session `selected_company`
- KHÔNG ghi SQL Server — chỉ thay đổi context làm việc

## Độ phức tạp

**Thấp.** Component nhỏ, không có SP, chỉ đọc danh sách công ty từ Eloquent.

## Audit Status

- **2026-07-20:** Tách từ task 181-196.


---

## Hoàn thiện 2026-12-21 — DONE

- **Component mới:** `Si\Vch\Company` (alias `extends System\CompanySelector`)
- **Route mới:** `si.vch.company` → `/simba/si/vch/company`
- **Route cũ:** `system.company` → `/hethong/company` **giữ nguyên**
  (navigation-menu + dashboard còn dùng)
- **Metadata override:** cập nhật `MENU_ROUTE_OVERRIDES['90.40.17']` →
  `route_name = si.vch.company`, `url = /simba/si/vch/company`
  (trước là `system.company` / `/hethong/company`)

### Browser thật `/simba/si/vch/company`

```
component : catalog::si.vch.company (qua SimbaPage)
header    : "Chọn đơn vị"
text      : "Chọn đơn vị Menu 90"
có 5 select, chọn được đơn vị (session selected_company)
```

### Ghi chú

- `CompanySelector` chỉ cập nhật **session**, không ghi SQL Server.
- Route cũ `/hethong/company` vẫn hoạt động (verify: 302 → login khi
  auto-login tắt, 200 khi bật).
