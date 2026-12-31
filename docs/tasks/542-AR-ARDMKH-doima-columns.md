# Task 542: ARDMKH — Bổ sung cột (Mã số thuế/Fax/Email/Websites) + chức năng **Đổi mã** theo ảnh SimbaERP

- **API docs:** [api/001.md](../api/001.md) (KH) · [api/373.md](../api/373.md) (NCC) — CRUD ArDmKh + đủ cột MST/Fax/Email/Websites (`home_page`) + Đổi mã (task 542) (2026-12-28)

## Nhóm: AR/PO/CA — danh mục đối tượng (ARDMKH, 3 menu: 06.90.26 / 10.90.35 / 04.90.11)

## Mục tiêu
Đối chiếu **ảnh SimbaERP** (`ardmkh-danh-muc-khach-hang.webp` +
`ardmkh-doi-ma.webp`) với UI Portal → bổ sung cột còn thiếu + chức năng **Đổi mã**.

## Trạng thái

- **Status:** DONE (2026-12-27) — `Po\Dict\Ardmkh` (base) + component
  `x-ardmkh-list` + 3 view caller; verify browser thật 3 route 200 + modal Đổi mã
- **Ảnh đối chiếu:** `ardmkh-danh-muc-khach-hang.webp`, `ardmkh-doi-ma.webp`
- **Trước:** 8 cột (thiếu Mã số thuế/Fax/Email/Websites), **không** có Đổi mã

## 🔑 Ảnh SimbaERP vs Portal UI

| | SimbaERP (ảnh) | Portal cũ | Portal mới |
|---|---|---|---|
| Cột lưới | **12 cột**: Mã KH, Tên KH, **Mã số thuế**, Địa chỉ, ĐT, **Fax**, **Email**, **Websites**, Người GD, ... | 8 cột | **13 cột** (SO) / 12 (CA) |
| Nút | Mới · Sửa · Xoá · **Đổi mã** · In · Thoát | Mới · Sửa · Xoá | **+ Đổi mã** |
| Modal Đổi mã | **"Doi ma / Change code"**: Mã cũ + Mã mới + Nhận/Huỷ | **không có** | **đúng** |

## 🔑 SP (từ `sysDAOInfo`)

| SP | Param | Vai trò |
|---|---:|---|
| `asARGetDMKH` | 4 (`pMa_cty, pMa_kh, pStruct, pModuleId`) | đọc — `pModuleId` = AR/AP/CA |
| `asARDelDMKH` | 2 | xoá |
| `asDoiMa` | 5 (`pMa_Cty, pCode_name='MA_KH', pOldValue, pNewValue, pTable_name='ARDMKH'`) | **đổi mã** — `sidmma` có **50 bảng** tham chiếu `MA_KH` |

## Dữ liệu thật (cty 001)

| | |
|---|---:|
| `ARDMKH` cty 001 | **761 dòng** |
| SO (Khách hàng) | **665 dòng** — `0384845135` KS Đại Nam, `0812112156` Ocean Hotel... |
| PO (Nhà cung cấp) | **96 dòng** — dòng đầu `CC EM NHUNG` |
| CA (Nhân viên) | **27 dòng** — dòng đầu `CONGTY` |

## Đã làm

1. `Po\Dict\Ardmkh::normalizeRows` — thêm `fax`, `email`, `home_page`, `loai`
2. `Po\Dict\Ardmkh` — thêm `openRename/closeRename/submitRename` (state
   `showRenameModal`, `renameOldMa`, `renameNewMa`, `renameError`) + truyền
   xuống view trong `render()`
3. `x-ardmkh-list` — thêm 4 cột (Mã số thuế/Fax/Email/Websites), nút **Đổi mã**,
   modal "Doi ma / Change code", sửa `colspan` (7/8 → 12/13), search gồm fax/
   email/home_page
4. 3 view caller (`so/po/ca/dict/ardmkh.blade.php`) — truyền prop
   `show-rename-modal`/`rename-old-ma`/`rename-new-ma`/`rename-error`
5. Task doc 542 mới

## Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/so/dict/ardmkh → 200
  headers: # | Mã KH | Tên khách hàng | Mã số thuế | Địa chỉ | ĐT | Fax |
           Email | Websites | Người GD | Nhóm KH | Thao tác
  rows: 665
  bấm "Đổi mã" → modal "Doi ma / Change code",
    Mã cũ (disabled)=0384845135, Mã mới=0384845135
/simba/po/dict/ardmkh → 200, rows 96, modal "Doi ma / Change code" (CC EM NHUNG)
/simba/ca/dict/ardmkh → 200, rows 27, modal "Doi ma / Change code" (CONGTY)
```

## Ghi chú

- Chỉ verify **mở modal** — không ghi thật DB production (761 dòng dữ liệu thật).
- `ardmkh-doi-ma.webp` xác nhận nút "Đổi mã" + modal "Doi ma / Change code".
- **BUG đã fix trong lúc verify**: modal không hiện vì `x-ardmkh-list` là anonymous
  component → phải truyền prop từ 3 caller + từ `render()`.
