# Task 373: PO/ARDMKH — Danh mục nhà cung cấp (CRUD đầy đủ)

## Nhóm

PO (Purchase Order — Đơn hàng mua) / dictionary chung ARDMKH (`frmARDMKH`)

## Mục tiêu

Hoàn thiện danh mục nhà cung cấp dùng chung bảng Simba `ARDMKH` / form `frmARDMKH`, phân loại `pModuleId=AP`, cờ `pIsncc=1`. CRUD đầy đủ (xem, thêm, sửa, xóa) qua SP wrappers chuẩn của `laravel-simba`.

## Trạng thái hiện tại

- **Status:** DONE — code merged qua các PR #214, #230, #255
- **API docs:** [api/373.md](../api/373.md) — CRUD 5 endpoint (2026-12-10)
- **Fix 2026-11-17 (PR #296) — cờ loại đối tượng:** form nhà cung cấp trước đây **hardcode**
  `pIskh`/`pIsncc`/`pIsnv` trong payload SP, nên mỗi lần bấm Lưu là **xoá cờ** của các loại
  khác. Ví dụ thật: đối tượng `2VANQT` vừa là khách hàng vừa là nhà cung cấp; form PO gửi
  `pIskh => 0, pIsncc => 1` nên Lưu xong `2VANQT` chỉ còn là nhà cung cấp.
  + Nay form có đủ 3 checkbox **Là khách hàng / Là nhà cung cấp / Là nhân viên**, payload lấy
    theo lựa chọn thay vì hardcode.
  + Gửi đủ **35 cột NOT NULL** của `ArDmKh` (`pHome_page`, `pMa_ngh`, `pTen_nh`, `pCn_nh`,
    `pSo_tk_nh`, `pTinh_tp_nh`, `pMa_tt`, `pMa_httt`, `pGh_no`, `pHan_ck`, `pTl_ck`, `pHan_tt`,
    `pLs_qh`, `pTinh_dt_nb`) — thiếu tham số thì SP nhận `NULL` và SQL báo
    `Cannot insert the value NULL into column ...; UPDATE fails`.
  + Verify browser thật: bỏ tick "Là nhà cung cấp" của `2VANQT` trên form PO rồi Lưu →
    `success: "Đã lưu nhà cung cấp 2VANQT"`; đọc lại: SO `isKh=true, isNcc=false`;
    PO **không còn** `2VANQT`; CA không có. Đúng yêu cầu "chỉ là khách hàng".
  + Quy tắc đã ghi vào `docs/PROJECT_CONVENTIONS.md` §9.
- **Verify 2026-11-17** (Playwright + Chromium, browser thật — không dùng CLI/DB):
  + `/simba/po/dict/ardmkh` → HTTP **200**, title `Nhà cung cấp [SimbaERP]`, 5 Livewire.
  + `/simba/po/dict/ardmkh/create` → HTTP **200**, 11 field `wire:model`, có nút Lưu.
  + **Lỗi JS (P2):** `SyntaxError: Unexpected string` từ Alpine parse `x-data` menu sidebar —
    cùng lỗi trên cả 3 màn ARDMKH. Không chặn chức năng (Alpine vẫn init, dữ liệu vẫn render).
  + **Bug dùng chung:** `loadDoiTuong()` khớp tiền tố thay vì khớp chính xác mã — xem task 375.
- **Ngày tạo:** 2026-07-28
- **Người tạo:** Bot (Portal Agent)
- **Tách từ:** task 356 (gộp KH + NCC + NV ARDMKH) → tách thành 373 / 374 / 375
- **Phase:** hiện tại (root `docs/tasks/`)
- **Canonical URL:** `/simba/po/dict/ardmkh`
- **Route name:** `po.dict.ardmkh` (+ `.create`, `.edit`)

## Source of truth từ Simba

### sysMenu

| MenuID | Module | Tiêu đề | Command | Form | Active |
|--------|--------|---------|---------|------|--------|
| `10.90.22` | PO | Danh mục nhà cung cấp | `MA_NCC` | `AsiaErp.UserInterface.frmARDMKH` | `1` |

### sysDictionaryInfo

| Code | Table | menuid | Ghi chú |
|------|-------|--------|---------|
| `MA_NCC` | `ARDMKH` | `10.90.22` | Cờ phân loại `pIskh=0, pIsncc=1, pIsnv=0` |

### Stored procedures

| SP | Vai trò | Wrapper |
|----|---------|---------|
| `asARGetDMKH` | Lấy danh sách / chi tiết NCC theo `pModuleId='AP'` | [`AsARGetDMKH.php`](/root/.openclaw/workspace/projects/portal/diepxuan/laravel-simba/src/StoredProcedures/AsARGetDMKH.php) (helper `getSuppliers()`) |
| `asARInsDMKH` | Thêm NCC | [`AsARInsDMKH.php`](/root/.openclaw/workspace/projects/portal/diepxuan/laravel-simba/src/StoredProcedures/AsARInsDMKH.php) (37 tham số) |
| `asARUpdDMKH` | Cập nhật NCC | [`AsARUpdDMKH.php`](/root/.openclaw/workspace/projects/portal/diepxuan/laravel-simba/src/StoredProcedures/AsARUpdDMKH.php) (37 tham số) |
| `asARDelDMKH` | Xóa NCC (validate `KSd=0` qua `hasTransactions()`) | [`AsARDelDMKH.php`](/root/.openclaw/workspace/projects/portal/diepxuan/laravel-simba/src/StoredProcedures/AsARDelDMKH.php) |

## Phạm vi đã implement

### Routes ([routes/web.php:234-236](/root/.openclaw/workspace/projects/portal/diepxuan/laravel-catalog/routes/web.php:234))

| URI | Route name | Component |
|-----|-----------|-----------|
| `/po/dict/ardmkh` | `po.dict.ardmkh` | `Po\Dict\Ardmkh` |
| `/po/dict/ardmkh/create` | `po.dict.ardmkh.create` | `Po\Dict\ArdmkhForm` |
| `/po/dict/ardmkh/{id}/edit` | `po.dict.ardmkh.edit` | `Po\Dict\ArdmkhForm` |

URL thật: `http://portal.diepxuan.corp/simba/po/dict/ardmkh`

### Components

- [`Po\Dict\Ardmkh`](/root/.openclaw/workspace/projects/portal/diepxuan/laravel-catalog/src/Http/Livewire/Po/Dict/Ardmkh.php): danh sách NCC với `search` (debounce 300ms), `WithPagination` (perPage=50), `deleteDoiTuong(maKh)` qua `AsARDelDMKH`.
- [`Po\Dict\ArdmkhForm`](/root/.openclaw/workspace/projects/portal/diepxuan/laravel-catalog/src/Http/Livewire/Po/Dict/ArdmkhForm.php): mode `create` / `edit` (theo route param), `mount($id)` load qua `AsARGetDMKH` với `pModuleId='AP'`, `save()` chọn `AsARInsDMKH` / `AsARUpdDMKH` theo mode, validation rules 11 trường, redirect về `po.dict.ardmkh` sau khi lưu.

### Views

- [`po/dict/ardmkh.blade.php`](/root/.openclaw/workspace/projects/portal/diepxuan/laravel-catalog/resources/views/po/dict/ardmkh.blade.php): bảng NCC + 8 cột (mã, tên, địa chỉ, điện thoại, người GD, HTTT mua, thao tác), nút Thêm / Sửa / Xóa (`wire:confirm` cho xóa), `wire:model.live.debounce.300ms="search"`.
- [`po/dict/ardmkh-form.blade.php`](/root/.openclaw/workspace/projects/portal/diepxuan/laravel-catalog/resources/views/po/dict/ardmkh-form.blade.php): 4 section (Thông tin cơ bản / Liên hệ và thanh toán / Phân loại / Ghi chú), dropdown phân loại + nhóm NCC, checkbox khóa sử dụng, `wire:submit="save"`, `readonly` cho `ma_kh` khi edit.

### Model

- [`ArDmKh.php`](/root/.openclaw/workspace/projects/portal/diepxuan/laravel-catalog/src/Models/Simba/ArDmKh.php): kế thừa `Diepxuan\Simba\Models\ArDmKh`, quan hệ `glCts()` (HasMany), `hasTransactions()` (check trước khi xóa), `nhomKhachHang()`, `phanLoaiKhachHang1/2/3()`.

## Thay đổi chính (theo PR)

- **PR #214 (`e718d0c86`):** canonicalize PO supplier ARDMKH actions — chuẩn hoá action routes cho supplier PO.
- **PR #230 (`6dc77dded`):** refactor — chuyển Simba-extending models sang `Models/Simba` (ArDmKh, ArDmKhNgh, ArDmNhKh, ArDmPlKh, GlCt, GlCt1, GlCtGs, ApCt1/3/4, ApPh1/3/4, ApTt).
- **PR #255 (`af30db3e6`):** unit test reflection-based cho AsPOGetPO3/AsPOSavePO3/AsPODeletePO3 — pattern tham khảo cho SP wrapper tests (chưa có test cho AsARGetDMKH family).

## Kiểm chứng

- `php -l` pass cho [Ardmkh.php](/root/.openclaw/workspace/projects/portal/diepxuan/laravel-catalog/src/Http/Livewire/Po/Dict/Ardmkh.php), [ArdmkhForm.php](/root/.openclaw/workspace/projects/portal/diepxuan/laravel-catalog/src/Http/Livewire/Po/Dict/ArdmkhForm.php), 4 SP wrappers trong `laravel-simba`, 2 view blade.
- [`SourceRouteCoverageTest::testCanonicalPoSupplierCreateEditUrlsResolve`](/root/.openclaw/workspace/projects/portal/diepxuan/laravel-catalog/tests/Feature/SourceRouteCoverageTest.php:62) PASS: `/simba/po/dict/ardmkh/create` resolve tới `simba.create` (vì component `ArdmkhForm` cùng slug `ardmkh`), `/simba/po/dict/ardmkh/{id}/edit` resolve tới `simba.edit`.
- [`SourceRouteCoverageTest`](/root/.openclaw/workspace/projects/portal/diepxuan/laravel-catalog/tests/Feature/SourceRouteCoverageTest.php:150) có expectation cho `po.dict.ardmkh` → `Po\Dict\Ardmkh`.
- Không tạo bảng mới, không ALTER/INSERT SQL, không tự đặt tên SP/table/field ngoài metadata Simba.

## Bài học / Backlog

- **Pattern chuẩn cho ARDMKH dictionary:** route concrete đầy đủ 3 endpoint (`index`, `create`, `edit`) + component đặt trong namespace `{module}\Dict\{Slug}` để khớp slug — em đã áp dụng đúng ở PO. SO (`So\Dict\Ardmkh`) và CA (`Ca\Dict\Ardmkh`) đã theo pattern này.
- **Unit test Livewire riêng:** đã bổ sung test visibility `field()` và test `Sorptbk01` payload/lọc chi tiết tại `tests/Unit/Packages/Catalog/ArdmkhFormTest.php`; cần tiếp tục bổ sung Livewire CRUD với DB test cho `Po\Dict\Ardmkh` và `Po\Dict\ArdmkhForm`.
- **Test DB baseline issue:** `PhieubaonoTest::test_update_khach_hang_auto_fills` hiện fail vì `RefreshDatabase` + `ArDmKh::create()` — không liên quan ARDMKH PO, nhưng cần lưu ý khi viết test mới dùng `ArDmKh::create()`.
- **Token Simba:** `AsARGetDMKH::call` có `pStruct='0'` cố định; nếu sau này cần `pStruct='1'` cho form edit, cần verify metadata Simba trước.

## Liên quan

- Task 001 (`001-ar-danh-muc-khach-hang.md`) — AR khách hàng, gốc.
- Task **374** (`374-so-ardmkh-khach-hang-crud.md`) — SO khách hàng (cùng bảng DMKH, namespace lệch — backlog refactor).
- Task **375** (`375-ca-ardmkh-nhan-vien.md`) — CA nhân viên (cùng bảng DMKH, namespace lệch, blocker debug runtime).
- Task 069 (`069-po-hoadon-mua-hang.md`) — PO3 hoá đơn mua hàng, dùng `Po\Dict\Ardmkh` làm NCC lookup.

## Checklist triển khai (chuẩn Kanban)

- [x] Component canonical `Po\Dict\Ardmkh` + `Po\Dict\ArdmkhForm`
- [x] View `po/dict/ardmkh.blade.php` + `ardmkh-form.blade.php`
- [x] Route `po.dict.ardmkh` + `.create` + `.edit` (đã đăng ký, resolve đúng component)
- [x] Dùng SP wrapper `asARGetDMKH` (moduleId AP) thay query Eloquent
- [x] Method xóa đặt tên `deleteDoiTuong` (theo PROJECT_CONVENTIONS §2)
- [x] Áp quy ước `ksd`: `ksd=0` active, `ksd=1` khóa
- [x] Danh sách load toàn bộ + client-side filter (không pagination)
- [x] Merge qua PR #214, #230, #255

> **Đối chiếu code 2026-11-17:** `php artisan route:list --name=po.dict.ardmkh` xác nhận 3 route
> đã đăng ký; class `Po\Dict\Ardmkh` + `ArdmkhForm` tồn tại trong
> `diepxuan/laravel-catalog/src/Http/Livewire/Po/Dict/`.
