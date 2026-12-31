# Task 550: INDMNHVT — Bổ sung CRUD (Mới/Sửa/Xoá/Đổi mã) + 16 cột theo ảnh SimbaERP

- **API docs:** [api/225.md](../api/225.md) — CRUD InDmNhomVT (task 550; API đã có trên main từ PR #560) (2026-12-28)

## Nhóm: IN — nhóm hàng hóa, vật tư (menu 14.90.05)

## Mục tiêu
Đối chiếu **ảnh SimbaERP** (`indmnhvt-nhom-vat-tu.webp`,
`indmnhvt-nhom-vat-tu-moi.webp`, `indmnhvt-nhom-vat-tu-sau-khi-them.webp`) với
UI Portal (task 225 chỉ read-only bảng thô) → port CRUD + đủ cột.

## Trạng thái

- **Status:** DONE (2026-12-27) — `In\Dict\Indmnhvt` CRUD đầy đủ; verify browser
  thật (200, 17 cột, **106 dòng**, modal Mới 12 label)
- **Ảnh đối chiếu:** `indmnhvt-nhom-vat-tu.webp`, `...-moi.webp`, `...-sau-khi-them.webp`
- **Trước (task 225):** read-only bảng thô, không CRUD, không Đổi mã, không `Cấp`/`STT nhóm`

## 🔑 Ảnh SimbaERP vs Portal UI

| | SimbaERP (ảnh) | Portal cũ | Portal mới |
|---|---|---|---|
| Cột lưới | **16 cột**: Mã nhóm VT, Tên nhóm VT, Cấp, Nhóm mẹ, Cộng SL, TK VT, TK DT, TK DTNB, TK GV, TK HBTL, TK CK, KSD, Ngày tạo, Người tạo, Ngày sửa cuối, Người sửa cuối | 15 cột (bảng thô) | **17 cột** (+ #) |
| Nút | **Mới · Sửa · Xoá · Đổi mã · In · Thoát** | — | **Mới · Sửa · Xoá · Đổi mã · In** |
| Modal Mới | **11 control**: Mã nhóm, Tên nhóm, Nhóm mẹ, 6 TK (vật tư, DT, DTNB, giá vốn, trả lại, chiết khấu), Cộng SL, KSD, Cấp | — | **đủ 12 field** (+ STT nhóm) |

## 🔑 SP (từ `sysDAOInfo` table `INDMNHVT`)

| SP | Param | Vai trò |
|---|---:|---|
| `asINGetDMNHVT` | 3 (`@pMa_cty, @pMa_nhvt, @pStruct`) | đọc — trả thêm `ten_nhvt_view` (thụt lề theo cấp), `ten_tk_*`, `bold` → **106 dòng cty 001 / 117 cty 002** |
| `asINInsDMNHVT` | 16 | thêm |
| `asINUpdDMNHVT` | 16 | sửa |
| `asINDelDMNHVT` | 3 | xoá |
| `asDoiMa` | 5 (`code_name='MA_NHVT'`, `table_name='INDMNHVT'`) | đổi mã — `sidmma`: `indmnhvt.ma_nhvt`, `indmnhvt.nhom_me`, `indmvt.ma_nhvt` |

## Dữ liệu thật (cty 001) — khớp ảnh

**106 dòng** — PRODUCT (Hàng Hóa, cấp 1, cap=1, bold), ABC (cấp 2, nhóm mẹ
PRODUCT), CGGABC, NABC, CHGG, CGGCO, CGGCP, CGGCS, CGGKS, CGGMA, CGGMI, BCI,
CGGXN, CHAN, CHHE, CHHOI, CHLE, CHLONG, CHNI, GA, GOI, RUOTCGG, DRCGG, CHIEU,
CDH, DHCSN, CL, CN, CT, CCCG... (tổng 106).

## Đã làm

1. `In\Dict\Indmnhvt` — thêm `openCreate/openEdit/save/confirmDelete/deleteItem/openRename/renameItem`
   + map `ten_nhvt_view`, `cap`, `stt_nhom`, `ten_tk_*`, `bold`, `cdate/cuser/ldate/luser`
2. View `in/dict/indmnhvt.blade.php` — 17 cột (bold theo cấp), nút + 3 khối modal
3. Cập nhật task doc 225 (phase 1) + task doc 550 mới

## Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/in/dict/indmnhvt → 200
  headers: # | Mã nhóm VT | Tên nhóm VT | Cấp | Nhóm mẹ | Cộng SL | TK VT |
           TK DT | TK DTNB | TK GV | TK HBTL | TK CK | KSD | Ngày tạo |
           Người tạo | Ngày sửa cuối | Người sửa cuối
  rows: 106, btns: ["Mới","In","Sửa","Xoá"]
  bấm "Mới" → heading "Nhóm hàng hóa, vật tư [Mới]",
    labels: Mã nhóm, Tên nhóm, Nhóm mẹ, Cấp, Tài khoản vật tư, Tài khoản doanh thu,
            Tài khoản DT nội bộ, Tài khoản giá vốn, Tài khoản trả lại,
            Tài khoản chiết khấu, STT nhóm, Cộng số lượng
  bấm "Sửa" → heading "Nhóm hàng hóa, vật tư [Sửa]"
```

## Ghi chú

- Chỉ verify **mở form/modal** — không ghi thật DB production.
- Ảnh khớp dữ liệu thật (106 dòng, cùng thứ tự PRODUCT/ABC/CGGABC...).
