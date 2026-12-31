# Task 573: PODMCP — Bổ sung CRUD + Đổi mã + 9 cột theo DLL (bỏ pagination)

- **API docs:** [api/063.md](../api/063.md) — CRUD PO DmCP (asPOIns/Upd/DelDMCP) (2026-12-28)

## Nhóm: PO — chi phí mua hàng (menu 10.90.14)

## Mục tiêu
Task 063 đã DONE nhưng component chỉ **read-only** (5 cột, có pagination).
DLL `frmPODMCP` cho phép **Mới · Sửa · Xoá · Đổi mã** → bổ sung CRUD.

## Trạng thái

- **Status:** DONE (2026-12-28) — `Po\Dict\Podmcp` CRUD đầy đủ; verify browser
  thật (200, 9 cột, **3 dòng thật**, nút Mới/Sửa/Xoá/Đổi mã, modal Sửa + Đổi mã)

## 🔑 Bằng chứng DLL

`PODMCP.dll/.../frmPODMCP.cs`: `public class frmPODMCP : frmDMView` —
**ẩn `cmdPrint`** (KHÔNG In) nhưng **mở `cmdChgCode`** → **Mới · Sửa · Xoá · Đổi mã**.
`frmPODMCPEdit` bind `Ma_cp, Ten_cp, Ksd, tt_pb`.

## 🔑 SP (`sysDAOInfo` table `PODMCP`)

| SP | Param | Vai trò |
|---|---:|---|
| `asPOGetDMCP` | 3 (`@pMa_cty, @pMa_cp, @pStruct`) | đọc → **cty 001 = 3 dòng; cty 002 = 2** |
| `asPOInsDMCP` | 7 (`pMa_cty, pMa_cp, pTen_cp, pTt_pb, pKsd, pLUser, pRet`) | thêm |
| `asPOUpdDMCP` | 7 | sửa |
| `asPODelDMCP` | 3 (`pMa_cty, pMa_cp, pRet`) | xoá |
| `asDoiMa` | 5 (`MA_CP` / `PODMCP`) | **đổi mã** — `sidmma` MA_CP có `pocp2/3/4/8.ma_cp` |

Khoá **`(ma_cty, ma_cp)`**.

## Dữ liệu thật (cty 001) — **3 dòng**

| ma_cp | ten_cp | tt_pb | ksd |
|---|---|---:|---:|
| BOCVAC | Bốc vác | 1 | 0 |
| CHIPHI | Chi phí | 1 | 0 |
| CUOCXE | Cước xe | 1 | 0 |

## 🐛 2 wrapper bug đã fix (laravel-simba)

| Wrapper | Bug | Fix |
|---|---|---|
| `AsPOUpdDMCP` | truyền **`pRet` dạng input** (`?? ''`) | đổi thành `['type'=>'INT','output'=>true]` |
| `AsPODelDMCP` | truyền **`pRet` dạng input** (`?? null`) | đổi thành output |

## Đã làm

1. `Po\Dict\Podmcp` — thêm `openCreate/openEdit/save/confirmDelete/deleteItem/openRename/renameItem`
   + 4 cột `cdate/cuser/ldate/luser`; bỏ `WithPagination` (giữ 3 dòng/trang như
   danh mục nhỏ — đồng bộ các dict CRUD khác)
2. View `po/dict/podmcp.blade.php` — 9 cột + Mới + 3 khối modal
3. Fix 2 wrapper `AsPO*DMCP`
4. Cập nhật task doc 063 + task doc 573 mới

## Bằng chứng verify browser thật (2026-12-28, cty 001)

```
/simba/po/dict/podmcp → 200
  headers: # | Mã chi phí | Tên chi phí | Phân bổ | KSD | Ngày tạo | Người tạo |
           Ngày sửa cuối | Người sửa cuối   (9 cột)
  rows: 3 (BOCVAC, CHIPHI, CUOCXE)
  btns: ["Mới","Sửa","Xoá","Đổi mã"]
  bấm "Sửa" → heading "Chi phí mua hàng [Sửa]",
    labels: Mã chi phí, Tên chi phí, Phân bổ, Không sử dụng
  bấm "Đổi mã" → heading "Đổi mã chi phí mua hàng"
```

## Ghi chú

- Chỉ verify **mở form/modal** — không ghi thật DB production.
- Không có ảnh SimbaERP cho PODMCP → đối chiếu **DLL + SP + `sysDAOInfo`**.
