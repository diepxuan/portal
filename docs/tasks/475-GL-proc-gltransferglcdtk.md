# Task 475: GL — Chuyển số dư tài khoản sang năm sau (GLTransferGLCDTK)

## Nhóm: GL

## Mục tiêu
Port màn hình **Chuyển số dư tài khoản sang năm sau** (menu `02.10.20`, DLL
`GLTransferGLCDTK`) từ SimbaERP .NET sang Portal.

## Trạng thái

- **Status:** DONE (2026-12-21) — component `Gl\Proc\Gltransferglcdtk` (route `gl.proc.gltransferglcdtk`)
- **API docs:** [api/475.md](../api/475.md) — SP ghi, 2 endpoint (GET preview + POST execute) (2026-12-12)
- **DLL:** `GLTransferGLCDTK.dll`
- **SP:** `asGLChuyenSdTk` (pMa_cty, pNgay_cnt, pRet) — **SP GHI** (INSERT/UPDATE)

## Menu (1 menu active)

| Menu | Route | Tên |
|---|---|---|
| `02.10.20` | `gl.proc.gltransferglcdtk` | Chuyển số dư tài khoản sang năm sau |

## Việc đã làm

1. `Gl\Proc\Gltransferglcdtk` — alias `extends System\Balance\Transfer`
   (component đã có sẵn: "Chuyển Số Dư Sang Năm Sau", `AsGLChuyenSdTk`)
2. Route `gl.proc.gltransferglcdtk` (auto-register từ convention)
3. View: dùng `system/balance/transfer.blade.php` (component gốc)

## Bằng chứng verify browser thật (2026-12-21)

```
/simba/gl/proc/gltransferglcdtk → HTTP 200
component catalog::gl.proc.gltransferglcdtk
header "Hệ Thống" | text "Nhập/Chuyển Số Dư [ DUCTN ] [ 2026 ]"
select năm 2016..2027 + công ty [ 001 ] — sẵn sàng chạy
```

## 🔑 Phát hiện: component đã có sẵn từ trước (System\Balance\Transfer)

- `System\Balance\Transfer` = **chuyển số dư TK** (không phải "Nhập/Chuyển số
  dư đầu kỳ" như các component Balance khác).
- Route cũ: `/hethong/balance/transfer` (menu 90.40.14 — `system.balance.transfer`).
- Task 475 chỉ **thêm route theo convention** cho **menu 02.10.20**.

### SP `asGLChuyenSdTk` — SP GHI

| | |
|---|---|
| Params | `pMa_cty`, `pNgay_cnt`, `pRet` (OUTPUT) |
| INSERT | 6 |
| UPDATE | 5 |
| SELECT | 19 |

→ **Không gọi thử** (thao tác ghi dữ liệu thật — chuyển số dư giữa các năm).
Component có confirm + preview trước khi chạy.

### Đối chiếu task 317 (cùng DLL)

Task 317 (`GLTransferGLCDTK`) ghi menu 90.40.14 map sang `system.balance.index` —
**đó là Nhập/Chuyển số dư** (không phải chuyển số dư TK). Task 475 mới là đúng
cho menu 02.10.20 (Chuyển số dư tài khoản sang năm sau).

## Ghi chú

- `asGLChuyenSdTk` là SP GHI → **không bấm nút** trên browser thật (chỉ verify
  render + form).
- Component gốc đã có từ trước (task 366 đã DONE 10 route `gl.balance.*`).
- Route `gl.proc.gltransferglcdtk` chỉ thêm alias, không sửa logic.
