# Task 571: FADMBPSD — Bổ sung CRUD + Đổi mã + 7 cột + alias IN (theo ảnh SimbaERP)

- **API docs:** [api/129.md](../api/129.md) — CRUD FA/IN DmBPSD (asFAIns/Upd/DelDMBPSD) (2026-12-28)

## Nhóm: FA/IN — bộ phận sử dụng công cụ (2 menu: 20.90.08 FA / 14.90.29 IN)

## Mục tiêu
Đối chiếu ảnh SimbaERP (`fadmpsd-bo-phan-su-dung.webp`) với UI Portal (task 129
read-only 4 cột) → port CRUD + Đổi mã + alias IN (menu 14.90.29 chưa có component
→ route chưa tồn tại).

## Trạng thái

- **Status:** DONE (2026-12-28) — `Fa\Dict\Fadmbpsd` CRUD + alias `In\Dict\Fadmbpsd`;
  verify browser thật **2 route** 200, 8 cột, 0 dòng, modal Mới 3 label
- **Ảnh đối chiếu:** `fadmpsd-bo-phan-su-dung.webp` + `...-moi.webp`

## 🔑 Ảnh SimbaERP vs Portal UI

| | SimbaERP (ảnh) | Portal cũ | Portal mới |
|---|---|---|---|
| Cột | **7 cột**: Mã BPSD, Tên BPSD, KSD, Ngày tạo, Người tạo, Ngày sửa cuối, Người sửa cuối | 4 cột | **8 cột** (+ #, Thao tác) |
| Nút | **Mới · Sửa · Xoá · Đổi mã · In** | — | **Mới · In** + Sửa/Xoá/Đổi mã mỗi dòng |
| Dữ liệu | 0 dòng (cty 001) | 0 dòng | 0 dòng — khớp (cty 002 = 3 dòng) |

## 🔑 Bằng chứng DLL

`FADMBPSD.dll/.../frmFADMBPSD.cs`: `public class frmFADMBPSD : frmDMView` —
**KHÔNG ẩn nút nào** (cmdChgCode / cmdAdd / cmdEdit / cmdDel / cmdPrint đều visible)
→ có **Đổi mã**.
`frmFADMBPSDEdit` bind `ma_bpsd, ten_bpsd, ksd`.

## 🔑 SP (`sysDAOInfo` table `FADMBPSD`)

| SP | Param | Vai trò |
|---|---:|---|
| `asFAGetDMBPSD` | 3 (`@pMa_cty, @pMa_bpsd, @pStruct`) | đọc → **cty 001 = 0 dòng; cty 002 = 3 dòng** |
| `asFAInsDMBPSD` | 6 (`pMa_cty, pMa_bpsd, pTen_bpsd, pKsd, pLUser, pRet`) | thêm |
| `asFAUpdDMBPSD` | 6 | sửa |
| `asFADelDMBPSD` | 3 (`pMa_cty, pMa_bpsd, pRet`) | xoá |
| `asDoiMa` | 5 (`MA_BPSD` / `FADMBPSD`) | **đổi mã** — `sidmma` MA_BPSD có `fadmbpsd.ma_bpsd`, `codmcptt.ma_bpsd`, `cokhcptt.ma_bpsd` |

## 🐛 3 wrapper bug đã fix (laravel-simba)

| Wrapper | Bug | Fix |
|---|---|---|
| `AsFAInsDMBPSD` | thiếu `pRet` output | thêm `pRet` output |
| `AsFAUpdDMBPSD` | thiếu `pRet` output | thêm `pRet` output |
| `AsFADelDMBPSD` | thiếu `pRet` output | thêm `pRet` output |

## Đã làm

1. `Fa\Dict\Fadmbpsd` — thêm `openCreate/openEdit/save/openRename/renameItem`
   + 4 cột mới (`cdate/cuser/ldate/luser`)
2. Alias `In\Dict\Fadmbpsd` (menu 14.90.29 — trước **chưa có component**)
3. View `fa/dict/fadmbpsd.blade.php` — 8 cột + 3 khối modal
4. Fix 3 wrapper `AsFA*DMBPSD`
5. Cập nhật task doc 129 + task doc 571 mới

## Bằng chứng verify browser thật (2026-12-28, cty 001)

```
/simba/fa/dict/fadmbpsd → 200
/simba/in/dict/fadmbpsd → 200
  headers: # | Mã BPSD | Tên BPSD | KSD | Ngày tạo | Người tạo |
           Ngày sửa cuối | Người sửa cuối   (8 cột)
  rows: 0 (empty: "Không tìm thấy bộ phận sử dụng nào.")  ← cty 001 = 0 dòng
  btns: ["Mới","In"]
  bấm "Mới" → heading "Bộ phận sử dụng [Mới]", labels: Mã BPSD, Tên BPSD,
    Không sử dụng
```

## Ghi chú

- Chỉ verify **mở modal** — không ghi thật DB production.
- `sidmma` MA_BPSD còn `codmcptt.ma_bpsd`, `cokhcptt.ma_bpsd` → đổi mã đụng nhiều
  bảng liên quan (SP `asDoiMa` lo).
