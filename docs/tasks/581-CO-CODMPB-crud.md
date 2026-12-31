# Task 581: CODMPB — Bổ sung CRUD (Mới/Sửa/Xoá) + 9 cột + fix 3 wrapper

- **API docs:** [api/462.md](../api/462.md) — CRUD CO DmPB (asCOIns/Upd/DelDMPB) (2026-12-28)

## Nhóm: CO — bút toán phân bổ tự động (menu 18.90.20)

## Mục tiêu
Task 462 ghi DONE nhưng component `Co\Dict\Codmpb` chỉ **read-only** 10 cột.
Ảnh SimbaERP `codmpb-but-toan-phan-bo-tu-dong.webp` cho thấy **Mới · Sửa · Xoá**
(ẩn Đổi mã + In). Ngoài ra **2 wrapper `AsCOInsDMPB`/`AsCOUpdDMPB` rỗng payload**.

## Trạng thái

- **Status:** DONE (2026-12-28) — `Co\Dict\Codmpb` CRUD; verify browser thật
  (200, 9 cột, cty 001 = 0 dòng → empty message, modal `Bút toán phân bổ [Mới]` 8 field)

## 🔑 Ảnh SimbaERP (`codmpb-but-toan-phan-bo-tu-dong.webp`, menu CO 18.90.20)

Lưới chính **8 cột**: STT, Tên bút toán, TK phân bổ, Số ctừ, Theo SPCT, KSD,
Người tạo, Người sửa cuối.
Lưới con (master-detail): `TK nhận phân bổ | Tên TK nhận phân bổ`.
Nút: **Mới · Sửa · Xoá** (nút Thoát) — **KHÔNG Đổi mã, KHÔNG In**.

## 🔑 Bằng chứng DLL (`CODMPB.dll/AsiaERP.UserInterface/frmCODMPB.cs`)

`public class frmCODMPB : frmDMComplexView`:
- `((Control)cmdChgCode).Visible = false;` → **KHÔNG Đổi mã**
- `((Control)cmdPrint).Visible = false;` → **KHÔNG In**
- `cmdAdd`, `cmdEdit`, `cmdDel` **visible** → **Mới · Sửa · Xoá**

`frmCODMPBEdit.DataBinding`: `ten_bt, tk_pb, stt, so_ct, ksd, TheoBP, TheoTKDU,
TheoSPCT`.
`frmCODMPB.Delete()`: gọi `MyController.Delete(row)` (DAO xoá `CODMPB1` + `CODMPB`).
DAOs: `MssqlCODMPBDAO.cs` (`asCOInsDMPB` 12 param, `asCOUpdDMPB` 13 param),
`MssqlCODMPB1DAO.cs` (`asCOInsDMPB1`/`asCODelDMPB1` — lưới con).

## 🔑 SP (`sysDAOInfo` table `CODMPB`)

| SP | Param | Vai trò |
|---|---:|---|
| `asCOGetDMPB` | 2 (`@pMa_cty, @pModuleId`) | đọc → **cty 002 = 2 dòng**; cty 001 = 0 |
| `asCOInsDMPB` | 12 (`pMa_cty, pStt, pTen_bt, pTk_pb, pSo_ct, pKsd, pUser, pTheoSPCT, pTheoBP, pTheoTKDU, pModuleId, pRet`) | thêm |
| `asCOUpdDMPB` | 13 (`pMa_cty, **pID**, pStt, pModuleId, pTen_bt, pTk_pb, pSo_ct, pKsd, pUser, pTheoSPCT, pTheoBP, pTheoTKDU, pRet`) | sửa (`pID` = `id`) |
| `asCODelDMPB` | 5 (`pMa_cty, pId, pTk_pb, pMa_ct, pRet`) | xoá; **`pMa_ct` = module** (SP kiểm tra `glct.stt_rec` = `ma_cty+ws_id+ma_ct+id`, nếu đã phát sinh GL → `pRet>0` chặn xoá) |
| `CODMPB1` | `asCOGetDMPB1`/`asCOInsDMPB1`/`asCODelDMPB1` | lưới con "TK nhận phân bổ" — **chưa port** (PR này chỉ lưới chính) |

Dữ liệu thật (cty **002**, module `CO`): `id=1 / stt=1 / tk_pb=622 / ten_bt=\lq Bút toán phân bổ nhân công trực tiếp \rq`,
`id=2 / stt=2 / tk_pb=627 / ten_bt=...chi phí sản xuất chung` (tiền 250.000.000 / 11.060.000,
TheoSPCT=1, cuser ASIA).

## 🐛 3 wrapper bug đã fix (laravel-simba)

| Wrapper | Bug | Fix |
|---|---|---|
| `AsCOInsDMPB` | **`ProcedureCaller::call('asCOInsDMPB', [])` — RỖNG payload** | điền đủ 12 param (thứ tự `sys.parameters`) + `pRet` output |
| `AsCOUpdDMPB` | **RỖNG payload** | điền đủ 13 param + `pRet` output |
| `AsCODelDMPB` | thiếu `pRet` output | thêm `pRet` output |

## Đã làm

1. `Co\Dict\Codmpb` — thêm `openCreate/openEdit/save/confirmDelete/deleteItem`;
   đọc danh sách qua **`CodmpbQuery`** (`list($pModuleId)`, `findById($id, $pModuleId)`)
   — dùng chung tầng API; `save` đổi `pMa_cty + pID` khi sửa
2. View `co/dict/codmpb.blade.php` — 9 cột + Mới + Sửa/Xoá mỗi dòng + 2 khối modal;
   **KHÔNG Đổi mã, KHÔNG In** theo DLL
3. Fix 3 wrapper `AsCO*DMPB`
4. Cập nhật task doc 462 + task doc 581 mới

## Bằng chứng verify browser thật (2026-12-28, cty 001)

```
/simba/co/dict/codmpb → 200
  headers: # | STT | Tên bút toán | TK phân bổ | Số ctừ | Theo SPCT | KSD |
           Người tạo | Người sửa cuối   (9 cột = 8 cột ảnh + #/Thao tác)
  rows: 0 (empty: "Không có bút toán phân bổ nào.")  ← cty 001 = 0 dòng
  btns: ["Mới"]  (+ Sửa/Xoá mỗi dòng khi có dữ liệu)
  bấm "Mới" → heading "Bút toán phân bổ [Mới]",
    labels: STT, TK phân bổ, Tên bút toán, Số ctừ, Theo SPCT, Theo BP, Theo TK đu,
    Không sử dụng
```

## Ghi chú

- Chỉ verify **mở form** — không ghi thật DB production.
- Dữ liệu thật 2 dòng nằm ở cty **002**; cty 001 = 0 dòng.
- Lưới con (`CODMPB1` — TK nhận phân bổ) **chưa port** — ghi nhận cho task sau.
