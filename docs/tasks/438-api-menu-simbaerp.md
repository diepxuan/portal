# Task 438: Menu SimbaERP — sidebar web + API

## Status

**DONE** — sidebar web đã hoạt động từ trước (chưa có task doc), API xuất trong PR #442.

**API docs:** [api/438.md](api/438.md)

## Nhóm: SYSTEM (catalog / navigation)

---

## 1. Menu SimbaERP là gì

Sidebar trái của Portal tại `/simba`, hiển thị **toàn bộ menu SimbaERP** đọc từ bảng `sysMenu` + `zsysmenu` (SQL Server), kèm:

- Cấu trúc cây nhiều cấp (module → nhóm → số liệu/báo cáo/danh mục)
- **Chấm xanh/đỏ** thể hiện `active` (`1` = đang bật, `0` = đang tắt trên SimbaERP gốc)
- Link tới màn hình Portal tương ứng (nếu đã port)
- Tìm kiếm, collapse/expand, tự mở nhánh chứa menu đang active
- Lưu trạng thái collapse vào `localStorage`

---

## 2. Những gì đã làm để có menu như hiện tại

### 2.1. Lịch sử hình thành (git log)

| Commit | Ngày | Nội dung |
|---|---|---|
| `12383418a` | 2026-05-12 | Tách SimbaERP Tree khỏi quản trị menu, thêm SimbaID selection mode (#176) |
| `9315f0d2f` | 2026-05-16 | Registry/menu/report/dictionary improvements (#186) |
| `1c853a3e7` | 2026-06-06 | **Đọc metadata từ SQL models** (#192) — chuyển từ config tĩnh sang đọc DB thật |
| `6af26bd88` | 2026-06-14 | **Panel: Sidebar SimbaERP Left Navigation (#197)** — đổi `SimbaMenuTree` → `SimbaErpMenus` |
| `da217d081` | 2026-06-16 | Unify dictionary/process/report vào `SimbaPage` (#198) |
| `fdc01058d` | 2026-06-16 | **Xoá menu DB-backed của Portal** (#199) — chỉ dùng `sysMenu` gốc |
| `1218ed00e` | 2026-06-20 | Thêm catalog menu model layer |
| `6dc77dded` | 2026-06-23 | Chuyển model Simba sang `Models/Simba` (#230) |
| `72c57d3b0` | 2026-06-30 | **Memoize metadata + inline view** (#239) — O(1) lookup thay N+1 |
| `5da940726` | 2026-08-09 | Utility metadata cho YearSelector (#277) |
| `2e5948512` | 2026-11-28 | **Hiện toàn bộ menu + chấm xanh/đỏ** (#431) |

### 2.2. Kiến trúc hiện tại (sau PR #442)

```
┌─────────────────────────────────────────────────────────┐
│  sysMenu + zsysmenu (SQL Server)                        │
└────────────────────┬────────────────────────────────────┘
                     ▼
┌─────────────────────────────────────────────────────────┐
│  SimbaMetadataService   — cache request-level,           │
│                           mergedMenus() gộp 2 bảng       │
└────────────────────┬────────────────────────────────────┘
                     ▼
┌─────────────────────────────────────────────────────────┐
│  SimbaMenuRepository    — allMenus() / activeMenus()     │
│  SimbaMenuRouteMetadata — menuid → route name            │
│  SimbaMenuTargetResolver— route name → URL Portal        │
└────────────────────┬────────────────────────────────────┘
                     ▼
┌─────────────────────────────────────────────────────────┐
│  Queries\System\MenuQuery   ← NGUỒN DUY NHẤT (PR #442)   │
│    flat() · tree() · activeTree() · find()               │
│    routeMap() · stats()                                  │
└──────────┬────────────────────────────┬─────────────────┘
           ▼                            ▼
┌──────────────────────┐    ┌────────────────────────────┐
│ Web                  │    │ API                        │
│ System\SimbaErpMenus │    │ Api\V1\System\MenuController│
│ (88 dòng, delegate)  │    │ (6 endpoint)                │
└──────────────────────┘    └────────────────────────────┘
```

### 2.3. Các service nền

| Service | Vai trò |
|---|---|
| `SimbaMetadataService` | Đọc + cache `sysMenu`, `zsysmenu`, `sysReportInfo`; `mergedMenus()` gộp 2 bảng rồi dedupe theo menuid |
| `SimbaMenuRepository` | `allMenus()` (toàn bộ) / `activeMenus()` (chỉ `active=1`) / `countActiveMenus()` |
| `SimbaMenuRouteMetadata` | Sinh route name từ menu: `sourceTypeFor()` → dict/vch/rpt/proc; xử lý trùng tên bằng suffix menuid; `MENU_ROUTE_OVERRIDES` cho menu tiện ích |
| `SimbaMenuTargetResolver` | Route name → URL Portal; fallback match theo prefix slug |

### 2.4. Hành vi đặc thù đã xử lý

| Vấn đề | Cách giải quyết | Task/PR |
|---|---|---|
| Menu `active=0` bị ẩn hoàn toàn | Hiển thị **toàn bộ**, thêm chấm đỏ/xanh 2px | #431 |
| Menu tắt không bấm được | `activeLeafMenus()` đổi sang `allMenus()` để sinh route metadata | #432 |
| Menu tiện ích (`type=3`) không có DLL → không có route | `MENU_ROUTE_OVERRIDES`: `90.40.14` → balance, `90.40.17` → company | #432 |
| Route name trùng khi cùng `code_name` | Suffix `menuid` compact, deterministic theo nhóm | Task 358 / 372 |
| Nhóm `XX.80.00` có con nhưng không tồn tại trong `sysMenu` | Tạo **node F5 tổng hợp** | #197 |
| N+1 query khi render 661 menu | Memoize metadata + index `indexBy(dataset, field)` | #239 |

---

## 3. Cập nhật để sinh ra menu API (PR #442)

### 3.1. Tách tầng dùng chung `MenuQuery`

Trước PR #442, component web `SimbaErpMenus` **tự dựng cây** (336 dòng): tự lọc, tự group, tự build routeMap, tự chèn F5. API muốn dùng phải **copy logic** → nguy cơ lệch.

**Sau PR #442:**

| File | Dòng | Vai trò |
|---|---|---|
| `Queries/System/MenuQuery.php` | **484** | Nguồn duy nhất — cả web và API |
| `Http/Livewire/System/SimbaErpMenus.php` | **88** (giảm từ 336) | Delegate hoàn toàn sang `MenuQuery` |
| `Http/Api/V1/System/MenuController.php` | **96** | 6 endpoint, controller mỏng |

### 3.2. `MenuQuery` API

| Method | Trả về | Dùng cho |
|---|---|---|
| `flat(?string $search)` | `Collection<object>` | Web render sidebar |
| `tree(?string $search)` | `list<array>` | API trả cây |
| `activeTree(?string $search)` | `list<array>` | API chỉ menu bật |
| `find(string $menuid)` | `?array` | API chi tiết |
| `routeMap()` | `array<menuid, {route,url,type,label}>` | Cả hai |
| `stats()` | `{total,active,disabled,mapped}` | Cả hai |

### 3.3. 6 endpoint mới

| # | Method | URL | Mô tả |
|---|---|---|---|
| 1 | GET | `/api/v1/system/menu` | Cây đầy đủ (gồm `active=0`) |
| 2 | GET | `/api/v1/system/menu?active=1` | Chỉ menu đang bật |
| 3 | GET | `/api/v1/system/menu?flat=1` | Dạng phẳng |
| 4 | GET | `/api/v1/system/menu?search=` | Lọc menuid/tên/dllName/route |
| 5 | GET | `/api/v1/system/menu/{menuid}` | Một menu (404 nếu không có) |
| 6 | GET | `/api/v1/system/menu-stats` | Thống kê bật/tắt/map |

### 3.4. Shape JSON

```json
{
  "data": [
    {
      "menuid": "02.00.00",
      "name": "Tổng hợp",
      "dll_name": null,
      "type": "5",
      "parent_id": "",
      "depth": 0,
      "is_active": true,
      "has_children": true,
      "is_group": true,
      "portal": null,
      "children": []
    }
  ],
  "meta": { "total": 661, "active": 357, "disabled": 304, "mapped": 495 }
}
```

Cờ `is_active` cho app biết menu nào đang tắt — tự quyết định ẩn hay làm mờ (web dùng chấm đỏ).

### 3.5. Route khai báo tay

`System` không thuộc các Kind tự động (`Dict`/`Vch`/`Rpt`/`Proc`) nên 3 route khai báo trong `routes/api.php`, không qua auto-registration.

---

## 4. Checklist

### Menu web (đã có từ trước, nay có task doc)

- [x] Đọc `sysMenu` + `zsysmenu` từ SQL Server
- [x] Gộp 2 bảng, dedupe theo menuid
- [x] Dựng cây nhiều cấp + node F5 tổng hợp
- [x] Hiển thị toàn bộ menu gồm `active=0`
- [x] Chấm xanh/đỏ 2px thể hiện `active`
- [x] Link tới màn hình Portal (nếu đã port)
- [x] Tìm kiếm theo menuid/tên/dllName/route
- [x] Collapse/expand + lưu `localStorage`
- [x] Tự mở nhánh chứa menu đang active
- [x] Memoize metadata (O(1) thay N+1)

### Menu API (PR #442)

- [x] `MenuQuery` — tách tầng dùng chung
- [x] Web `SimbaErpMenus` delegate sang `MenuQuery` (336 → 88 dòng)
- [x] `GET /api/v1/system/menu` (cây + meta)
- [x] `GET ...?active=1`
- [x] `GET ...?flat=1`
- [x] `GET ...?search=`
- [x] `GET .../{menuid}` + 404
- [x] `GET /api/v1/system/menu-stats`
- [x] Cờ `is_active` + thông tin `portal` trong mỗi node

**Hoàn thành: 19/19 mục (100%)**

---

## 5. Bằng chứng kiểm chứng

### API (token thật)

| Test | Kết quả |
|---|---|
| `menu-stats` | `{"total":661,"active":357,"disabled":304,"mapped":495}` |
| `menu` | 200, **13 gốc**, 168 KB |
| `menu?active=1` | 200, **9 gốc** |
| `menu?flat=1` | 200, **665 node** |
| `menu?search=kho&flat=1` | 200, **19 kết quả** |
| `menu/22.00.00` | 200, `is_active: false` (HR đang tắt) |
| `menu/99.99.99` | **404** |
| Không token | **401** |

### Web không hồi quy sau refactor

| Kiểm chứng | Trước | Sau |
|---|---|---|
| Tổng menu / bật / tắt | 661 / 357 / 304 | **661 / 357 / 304** |
| Menu map Portal | 495 | **495** |
| Dòng sidebar | 667 | **667** |
| Có link | 497 | **497** |
| Chấm xanh / đỏ | 362 / 305 | **362 / 305** |
| Kích thước chấm | 2px | **2px** |
| Console error | 0 | **0** |

---

## 6. Ghi chú

- Task này **không tồn tại trước đó** — menu sidebar được làm từ PR #197 (2026-06-14) nhưng chưa có task doc. Em tạo bổ sung theo yêu cầu Sếp.
- Chấm xanh/đỏ và API đều là bổ sung sau, đã ghi rõ mốc thời gian.
- Các task 384–394 là task con ghi nhận **menu đang tắt** theo module, không phải task tạo menu.

---

## Liên quan

- [api/438.md](api/438.md) — chi tiết API
- [Task 358](phase%201/358-simba-menu-route-metadata-suffix-format.md) — định dạng hậu tố route name
- [Task 372](372-fix-simba-menu-route-suffix-deterministic.md) — fix route suffix deterministic
- [Task 384–394](_index.md) — menu đang tắt theo module
- [`docs/PROJECT_CONVENTIONS.md`](../PROJECT_CONVENTIONS.md) §10 (chấm `active`), §12 (đối xứng web↔API)
