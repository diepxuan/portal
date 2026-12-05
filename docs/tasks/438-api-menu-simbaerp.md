# Task 438: API menu SimbaERP

## Status

**DONE** — đã xuất API, verify bằng browser + HTTP thật.

**API docs:** [api/438.md](api/438.md)

## Mục tiêu

Xuất API menu SimbaERP cho app mobile dựng sidebar, dùng **chung** logic với
sidebar web (`System\SimbaErpMenus`).

## Kiến trúc

| | Web | API |
|---|---|---|
| Component | `Http\Livewire\System\SimbaErpMenus` | — |
| Controller | — | `Http\Api\V1\System\MenuController` |
| **Logic dùng chung** | **`Queries\System\MenuQuery`** | **`Queries\System\MenuQuery`** |
| Route name | (component) | `api.system.menu` |
| URI | `/simba` (sidebar) | `/api/v1/system/menu` |

`MenuQuery` là **nguồn duy nhất**: cả web và API cùng đọc nó, nên danh sách menu,
cờ `active`, URL Portal và số liệu thống kê luôn khớp — không thể lệch.

Component web trước đây 336 dòng tự dựng cây → giờ 88 dòng, delegate hết sang `MenuQuery`.

## Endpoints

| # | Method | URL | Mô tả |
|---|---|---|---|
| 1 | GET | `/api/v1/system/menu` | Cây menu đầy đủ (gồm cả `active=0`) |
| 2 | GET | `/api/v1/system/menu?active=1` | Chỉ menu đang bật |
| 3 | GET | `/api/v1/system/menu?flat=1` | Dạng phẳng |
| 4 | GET | `/api/v1/system/menu?search=kho` | Lọc theo menuid/tên/dllName/route |
| 5 | GET | `/api/v1/system/menu/{menuid}` | Một menu |
| 6 | GET | `/api/v1/system/menu-stats` | Thống kê bật/tắt/đã map |

## Checklist

- [x] `MenuQuery` — `flat()`, `tree()`, `activeTree()`, `find()`, `routeMap()`, `stats()`
- [x] `GET /api/v1/system/menu` (cây + meta)
- [x] `GET /api/v1/system/menu?active=1`
- [x] `GET /api/v1/system/menu?flat=1`
- [x] `GET /api/v1/system/menu?search=`
- [x] `GET /api/v1/system/menu/{menuid}` + 404
- [x] `GET /api/v1/system/menu-stats`
- [x] Web `SimbaErpMenus` refactor dùng chung `MenuQuery`
- [x] Node F5 tổng hợp vẫn hoạt động trên cả web và API
- [x] Giữ cờ `is_active` để app tự quyết định ẩn/làm mờ

## Bằng chứng kiểm chứng

### API

| Test | Kết quả |
|---|---|
| `GET /api/v1/system/menu-stats` | `{"total":661,"active":357,"disabled":304,"mapped":495}` |
| `GET /api/v1/system/menu` | 200, **13 gốc**, 168 KB |
| `GET ...?active=1` | 200, **9 gốc** |
| `GET ...?flat=1` | 200, **665 node** |
| `GET ...?search=kho&flat=1` | 200, **19 kết quả** |
| `GET .../menu/22.00.00` | 200, `is_active: false` (HR đang tắt) |
| `GET .../menu/99.99.99` | **404** |
| Không token | **401** |

### Web không hồi quy

| Kiểm chứng | Trước refactor | Sau refactor |
|---|---|---|
| Tổng menu | 661 | **661** |
| Bật / tắt | 357 / 304 | **357 / 304** |
| Menu map Portal | 495 | **495** |
| Dòng sidebar | 667 | **667** |
| Có link | 497 | **497** |
| Chấm xanh / đỏ | 362 / 305 | **362 / 305** |
| Kích thước chấm | 2px | **2px** |
| Console error | 0 | **0** |

## Liên quan

- [`docs/api/README.md`](../../api/README.md) — kiến trúc API
- [`docs/PROJECT_CONVENTIONS.md`](../../PROJECT_CONVENTIONS.md) §10 — chấm xanh/đỏ `active`
- [`docs/PROJECT_CONVENTIONS.md`](../../PROJECT_CONVENTIONS.md) §12 — đối xứng web ↔ API
