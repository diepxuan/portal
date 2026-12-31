# Task 543: ARDMPLKH — Bổ sung 4 cột (KSD/Ngày tạo/Người tạo/Sửa cuối) + chức năng **Đổi mã** theo ảnh SimbaERP

- **API docs:** [api/003.md](../api/003.md) — CRUD ArDmPlKh + 4 cột audit/Đổi mã (task 543) (2026-12-28)

## Nhóm: AR/SO/PO — phân loại khách hàng (2 menu: 06.90.11 / 10.90.25)

## Mục tiêu
Đối chiếu **ảnh SimbaERP** (`ardmplkh-phan-loai-khach-hang.webp`,
`ardmplkh-doi-ma.webp`) với UI Portal → bổ sung cột + chức năng **Đổi mã**.

## Trạng thái

- **Status:** DONE (2026-12-27) — `So\Dict\Ardmplkh` (+ `Po` alias kế thừa),
  verify browser thật 2 route 200 + modal Đổi mã
- **Ảnh đối chiếu:** `ardmplkh-phan-loai-khach-hang.webp`,
  `ardmplkh-doi-ma.webp`, `ardmplkh-phan-loai-khach-hang-moi.webp`
- **Trước:** 5 cột (Mã PL, Tên, Loại, Ghi chú) — không KSD/ngày/người; **không** Đổi mã

## 🔑 Ảnh SimbaERP vs Portal UI

| | SimbaERP (ảnh) | Portal cũ | Portal mới |
|---|---|---|---|
| Cột lưới | **8 cột**: Mã phân loại, Tên phân loại, Loại, KSD, Ngày tạo, Người tạo, Ngày sửa cuối, Người sửa cuối | 5 cột (có Ghi chú) | **10 cột** (+ #, Thao tác) |
| Nút | Mới · Sửa · Xoá · **Đổi mã** · In · Thoát | Thêm · Sửa · Xóa | **+ Đổi mã** |
| Modal | **"Doi ma / Change code"**: Mã cũ + Mã mới + Nhận/Huỷ | **không có** | **đúng** |

## 🔑 SP (từ `sysDAOInfo` table `ARDMPLKH`)

| SP | Param | Vai trò |
|---|---:|---|
| `asARGetDMPLKH` | 4 (`pMa_cty, pMa_plkh, pStruct, pLoai`) | đọc — `where a.Ma_cty like ... and a.Ma_plkh like ... and a.loai like @pLoai + '%' and @pStruct='0'` → **20 dòng cty 001** |
| `asARInsDMPLKH` | 7 | thêm |
| `asARUpdDMPLKH` | 7 | sửa |
| `asARDelDMPLKH` | 4 (`+ pLoai`) | xoá |
| `asDoiMa` | 5 (`pCode_name='MA_PLKH'`, `pTable_name='ARDMPLKH'`) | **đổi mã** |

`sidmma` code_name **`MA_PLKH`**: 4 bảng tham chiếu (`ardmkh.ma_plkh1/2/3`,
`ardmplkh.ma_plkh`).

## Dữ liệu thật (cty 001) — khớp ảnh 100%

20 dòng: `BTQT` (Bố Trạch Quảng Trạch, loai=1), `CHBD` (Chợ Ba Đồn, loai=2),
`CHBL`, `CHC4`, `CHCD`, `CHCON`, `CHDH`, `CHDN`, `CHGA`, `CHHL`, `CHLD`, `CHNT`,
`DATHANG`, `DHQT`, `HUE`, `KHLE` (loai=3), `KHSI` (loai=3), `MHTH`, `QNLT`, `TPDH`.

## Đã làm

1. `So\Dict\Ardmplkh::normalizeRows` — thêm `cdate`, `cuser`, `ldate`, `luser`
2. `So\Dict\Ardmplkh` — thêm `openRename/closeRename/submitRename` + state
   `showRenameModal`, `statusMessage`; truyền xuống view
3. View `so/dict/ardmplkh.blade.php` — 10 cột (8 ảnh + #/Thao tác), nút Đổi mã,
   modal "Doi ma / Change code", sửa `colspan` 6 → 10
4. `Po\Dict\Ardmplkh` alias kế thừa (không cần sửa)
5. Task doc 543 mới

## Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/so/dict/ardmplkh → 200
  headers: # | Mã phân loại | Tên phân loại | Loại | KSD | Ngày tạo |
           Người tạo | Ngày sửa cuối | Người sửa cuối | Thao tác
  rows: 21 (20 dữ liệu + 1 dòng trống), hasRename: true
  bấm "Đổi mã" → modal "Doi ma / Change code",
    Mã cũ (disabled)=BTQT, Mã mới=BTQT
/simba/po/dict/ardmplkh → 200 (same)
```

## Ghi chú

- Chỉ verify **mở modal** — không ghi thật DB production.
- Dữ liệu khớp ảnh 100% (20 mã BTQT/CHBD/CHBL/... đúng thứ tự).
