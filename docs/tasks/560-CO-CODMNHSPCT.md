# Task 560: CODMNHSPCT — Port mới Nhóm công trình + CRUD + fix 4 wrapper (SHELL_ONLY → DONE)

- **API docs:** [api/560.md](../api/560.md) — CRUD CoDmNhspct (asCOIns/Upd/DelDMNHSPCT) (2026-12-28)

## Nhóm: CO — nhóm công trình (menu 18.90.08)

## Mục tiêu
Task 041 để **SHELL_ONLY** (route `co.dict.codmnhspct` chỉ là `SimbaPage` shell,
chưa có Livewire component). Đối chiếu ảnh SimbaERP → port component + view +
CRUD, đồng thời **fix 4 wrapper SP bị lỗi** phát hiện khi tra `sysDAOInfo`.

## Trạng thái

- **Status:** DONE (2026-12-28) — `Co\Dict\Codmnhspct` mới + view; verify browser
  thật (200, 13 cột, 0 dòng, modal Mới 8 label)
- **Ảnh đối chiếu:** `codmnhspct-nhom-cong-trinh.webp` + `...-moi.webp`

## 🔑 Ảnh SimbaERP vs Portal

| | SimbaERP (ảnh) | Portal cũ | Portal mới |
|---|---|---|---|
| Cột | **12 cột**: Mã nhóm, Tên nhóm, Cấp, Nhóm mẹ, STT nhóm, Tên nhóm SPCT, Ghi chú, KSD, Ngày tạo, Người tạo, Ngày sửa, Người sửa | không có component | **13 cột** (+ #, Thao tác) |
| Nút | **Mới · Sửa · Xoá · Đổi mã · In** | — | **Mới · In** (+ Sửa/Xoá/Đổi mã mỗi dòng) |
| Dữ liệu | 0 dòng | — | 0 dòng + thông báo rõ |

## 🔑 Bằng chứng DLL

`CODMNHSPCT.dll/AsiaErp.UserInterface/frmCODMNHSPCT.cs`:
```csharp
public class frmCODMNHSPCT : frmDMView   // KHÔNG ẩn nút nào
```
`frmCODMNHSPCTEdit : frmDMEdit` bind `Ma_NhSpct`, `Ten_NhSpct`, `Nhom_Me`,
`ten_nhom_me`, `cap`, `Ksd`.

## 🔑 SP (`sysDAOInfo` table `CODMNHSPCT`)

| SP | Param | Vai trò |
|---|---:|---|
| `asCOGetDMNHSPCT` | 3 (`@pMa_cty, @pma_nhspct, @pStruct`) | đọc — `SPACE((cap-1)*3)+ten_nhspct AS ten_nhspct_view`, `LEFT JOIN codmnhspct b` → **0 dòng** |
| `asCOInsDMNHSPCT` | 11 | thêm |
| `asCOUpdDMNHSPCT` | 11 | sửa |
| `asCODelDMNHSPCT` | 3 (`pRet`) | xoá — `afChkExistsCodeDict` → **pRet=50004**; xong còn `asUpdateLevel2Tree` |
| `asDoiMa` | 5 (`MA_NHSPCT` / `CODMNHSPCT`) | đổi mã — `sidmma` MA_NHSPCT có `codmnhspct.ma_nhspct`, `codmspct.ma_nhspct` |

## 🐛 4 wrapper bug đã fix (laravel-simba)

| Wrapper | Bug | Fix |
|---|---|---|
| `AsCOGetDMNHSPCT` | `ProcedureCaller::call(..., [])` — **mất cả 3 param** | thêm `pMa_cty, pma_nhspct, pStruct` |
| `AsCOUpdDMNHSPCT` | `ProcedureCaller::call(..., [])` — **mất cả 11 param** | thêm đủ 11 param + `pRet` output |
| `AsCOInsDMNHSPCT` | **thiếu `pMa_cty`**, thiếu `pRet` output | thêm `pMa_cty` + `pRet` output |
| `AsCODelDMNHSPCT` | thiếu `pRet` output | thêm `pRet` output |

## Đã làm

1. `Co\Dict\Codmnhspct` mới — `openCreate/openEdit/save/confirmDelete/deleteItem/openRename/renameItem`
2. View `co/dict/codmnhspct.blade.php` — 13 cột + Mới/In + 3 khối modal
3. Fix 4 wrapper `AsCO*DMNHSPCT` trong `laravel-simba`
4. Cập nhật task doc 041 (SHELL_ONLY→DONE) + task doc 560 mới

## Bằng chứng verify browser thật (2026-12-28, cty 001)

```
/simba/co/dict/codmnhspct → 200
  headers: # | Mã nhóm | Tên nhóm | Cấp | Nhóm mẹ | STT nhóm | Tên nhóm SPCT |
           Ghi chú | KSD | Ngày tạo | Người tạo | Ngày sửa | Người sửa
  rows: 0 (empty: "Không có nhóm công trình nào (CODMNHSPCT cty 001 = 0 dòng).")
  btns: ["Mới","In"]
  bấm "Mới" → heading "Nhóm công trình [Mới]", labels: Mã nhóm, Cấp, Tên nhóm,
    Nhóm mẹ, STT nhóm, Ghi chú, Cộng số lượng, Không sử dụng
```

## Ghi chú

- Chỉ verify **mở form** — không ghi thật DB production.
- Route `co.dict.codmnhspct` tự sinh theo metadata (component `Co\Dict\Codmnhspct`).
- 4 wrapper bug này do lần convert SP tự động (commit `f0148658d`) để `[]`/thiếu tham số.
