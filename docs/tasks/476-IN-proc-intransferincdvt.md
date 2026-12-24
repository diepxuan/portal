# Task 476: IN — Chuyển tồn kho sang năm sau (INTransferINCDVT)

## Nhóm: IN

## Mục tiêu
Port màn hình **Chuyển tồn kho sang năm sau** (menu `14.10.38`, DLL
`INTransferINCDVT`) từ SimbaERP .NET sang Portal.

## Trạng thái

- **Status:** DONE (2026-12-21) — component `In\Proc\Intransferincdvt` (route `in.proc.intransferincdvt`)
- **API docs:** [api/476.md](../api/476.md) — SP ghi `asINChuyenTonKho`, 2 endpoint (2026-12-12)
- **DLL:** `INTransferINCDVT.dll`
- **SP:** không có SP riêng cho menu (chỉ `asGLChuyenSdTk` cho GL)

## Menu (1 menu active)

| Menu | Route | Tên |
|---|---|---|
| `14.10.38` | `in.proc.intransferincdvt` | Chuyển tồn kho sang năm sau |

## Việc đã làm

1. `In\Proc\Intransferincdvt` — alias `extends System\Balance\InventoryTransfer`
   (component đã có sẵn — "Chuyển Tồn Kho Sang Năm Sau")
2. Route `in.proc.intransferincdvt` (auto-register từ convention)
3. Thư mục `In\Proc` **tạo mới**

## Bằng chứng verify browser thật (2026-12-21)

```
/simba/in/proc/intransferincdvt → HTTP 200
component catalog::in.proc.intransferincdvt
text: "Nhập/Chuyển số dư ... [ DUCTN ] [ 2026 ] ... [ 001 ]"
select năm 2016..2027 + công ty [ 001 ]
```

Header hiển thị literal `"$title"` — **lỗi có sẵn** trong view
`system/balance/inventory-transfer.blade.php` (`{{ __('"$title"') }}`), đã được
**sửa ở PR #532** (task 366, nhánh `task/366-gl-balance-map`) — chưa merge.
Task 475/476 không sửa trùng để tránh conflict.

## 🔑 Phát hiện: component `System\Balance\InventoryTransfer` đã có sẵn

- Component gốc: `System\Balance\InventoryTransfer` (view `system/balance/inventory-transfer`)
- Route cũ: `/hethong/balance/inventory-transfer` (menu 90.40.14 — `system.balance.inventory-transfer`)
- Task 476 chỉ **thêm route theo convention** cho **menu 14.10.38**.

### Dữ liệu liên quan

| Bảng | Số dòng |
|---|---:|
| `InCdVt` | **89.897** (năm 2027: 3.053, 2026: 15.155, 2025: 14.364, 2024: 13.299, ...) |
| `InCdFifo` | **0** (rỗng) |

→ SP `asINGetCDFIFO` (menu 14.10.23) trả 0 dòng vì `InCdFifo` rỗng.

## Ghi chú

- `InventoryTransfer` view chỉ render form (chưa có logic chuyển thật trong
  component — `render()` đơn giản).
- Không có SP `asInTransferINCDVT` trong DB.
