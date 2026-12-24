# Task 366: GL Balance — Số dư ban đầu

## Nhóm: GL (General Ledger) — Sổ cái

## Mục tiêu

Chuyển 9 route **Số dư ban đầu (Balance)** từ `/hethong/balance/*` sang `/simba/gl/balance/*`. Các component hiện tại nằm dưới namespace `System\Balance\*`.

## Trạng thái

- **Status:** DONE (2026-12-21) — 10 alias component `Gl\Balance\*` + route `gl.balance.*`, route cũ `/hethong/balance/*` giữ nguyên
- **API docs:** [api/366.md](../api/366.md) — đánh giá 10 màn alias (2026-12-12)
- **Route hiện tại:** `/hethong/balance/*` (prefix `system.balance.*`)
- **Route đích:** `/simba/gl/balance/*` (prefix `gl.balance.*`)
- **Components hiện tại:** `Diepxuan\Catalog\Http\Livewire\System\Balance\*`
- **Components đích:** `Diepxuan\Catalog\Http\Livewire\Gl\Balance\*`

### Danh sách 9 components

| # | Route hiện tại | Component hiện tại | Route đích đề xuất |
|:-:|---------------|-------------------|-------------------|
| 1 | `/hethong/balance` | `System\Balance\Index` | `/simba/gl/balance` |
| 2 | `/hethong/balance/account-opening` | `System\Balance\AccountOpening` | `/simba/gl/balance/account-opening` |
| 3 | `/hethong/balance/transfer` | `System\Balance\Transfer` | `/simba/gl/balance/transfer` |
| 4 | `/hethong/balance/accounts-receivable` | `System\Balance\AccountsReceivable` | `/simba/gl/balance/accounts-receivable` |
| 5 | `/hethong/balance/accounts-payable` | `System\Balance\AccountsPayable` | `/simba/gl/balance/accounts-payable` |
| 6 | `/hethong/balance/inventory-opening` | `System\Balance\InventoryOpening` | `/simba/gl/balance/inventory-opening` |
| 7 | `/hethong/balance/inventory-opening-ntxt` | `System\Balance\InventoryOpeningNtxt` | `/simba/gl/balance/inventory-opening-ntxt` |
| 8 | `/hethong/balance/inventory-transfer` | `System\Balance\InventoryTransfer` | `/simba/gl/balance/inventory-transfer` |
| 9 | `/hethong/balance/work-in-progress` | `System\Balance\WorkInProgress` | `/simba/gl/balance/work-in-progress` |
| 10 | `/hethong/balance/cumulative-transactions` | `System\Balance\CumulativeTransactions` | `/simba/gl/balance/cumulative-transactions` |

## Yêu cầu

1. Move 9 components từ `System\Balance\*` → `Gl\Balance\*`
2. Tạo 10 routes mới dưới prefix `/simba/gl/balance`
3. Thêm redirect từ `/hethong/balance/*` → `/simba/gl/balance/*`
4. Cập nhật menu mapping trong `simba-router-menu-matrix.md`

## Độ phức tạp

**Trung bình.** Nhiều files (9 components + routes + redirects) nhưng mỗi component tương đối đơn giản (form nhập số dư).

## Audit Status

- **2026-07-20:** Tách từ task 181-196.


---

## Hoàn thiện 2026-12-21 — DONE

- **10 component mới:** `Gl\Balance\{Index,AccountOpening,Transfer,AccountsReceivable,AccountsPayable,InventoryOpening,InventoryOpeningNtxt,InventoryTransfer,WorkInProgress,CumulativeTransactions}` — alias `extends System\Balance\*`
- **10 route mới:** `gl.balance.*` → `/simba/gl/balance/*`
- **Route cũ:** `system.balance.*` → `/hethong/balance/*` **giữ nguyên**
- **Khai báo route:** tường minh trong group `simba` (menu 90.40.14 chỉ có 1
  override `system.balance.index`; 9 màn con không có metadata)

### Bằng chứng verify browser thật — cả 10 route HTTP 200

| Route | component | header |
|---|---|---|
| `/simba/gl/balance` | `catalog::gl.balance.index` | "Hệ Thống" |
| `.../account-opening` | `catalog::gl.balance.account-opening` | Số Dư Đầu Kỳ Tài Khoản |
| `.../transfer` | `catalog::gl.balance.transfer` | "Hệ Thống" |
| `.../accounts-receivable` | `...accounts-receivable` | **Số dư ban đầu công nợ phải thu** |
| `.../accounts-payable` | `...accounts-payable` | **Số dư ban đầu công nợ phải trả** |
| `.../inventory-opening` | `...inventory-opening` | **Số dư ban đầu hàng tồn kho** |
| `.../inventory-opening-ntxt` | `...inventory-opening-ntxt` | **Số dư ban đầu hàng tồn kho (NTXT)** |
| `.../inventory-transfer` | `...inventory-transfer` | **Chuyển số dư hàng tồn kho** |
| `.../work-in-progress` | `...work-in-progress` | **Số dư ban đầu chi phí dở dang** |
| `.../cumulative-transactions` | `...cumulative-transactions` | **Số dư ban đầu phát sinh lũy kế** |

### 🐛 Bug đã sửa: 7 view balance hiển thị literal `"$title"`

7 view `system/balance/*.blade.php` dùng `{{ __('"$title"') }}` → header hiển thị
literal **`"$title"`** (kể cả route cũ `/hethong/balance/*` cũng vậy).
→ Đã thay bằng tiêu đề tiếng Việt đúng nghiệp vụ (bảng trên).

### Khác

- 3 màn còn lại (`index`, `transfer`, `account-opening`) đã có header đúng sẵn.
- `accounts-receivable` / `accounts-payable` gốc dùng `$title` BLADE variable —
  không truyền trong view → in ra literal.
