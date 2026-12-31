# Task 555: SODMNVKD — Bổ sung CRUD (Mới/Sửa/Xoá/Đổi mã) + 7 cột theo ảnh SimbaERP

- **API docs:** [api/210.md](../api/210.md) — CRUD SoDmNvkd (asSOIns/Upd/DelDMNVKD) (2026-12-28)

## Nhóm: SO — nhân viên kinh doanh (menu 06.90.38)

## Mục tiêu
Đối chiếu **ảnh SimbaERP** (`sodmnvkd-nhan-vien-kinh-doanh.webp` + `...-moi.webp`)
với UI Portal (task 210 read-only 4 cột) → port CRUD.

## Trạng thái

- **Status:** DONE (2026-12-27) — `So\Dict\Sodmnvkd` CRUD đầy đủ; verify browser
  thật (200, 8 cột, **11 dòng**, modal Sửa + Đổi mã)
- **Ảnh đối chiếu:** `sodmnvkd-nhan-vien-kinh-doanh.webp` +
  `sodmnvkd-nhan-vien-kinh-doanh-moi.webp`
- **Trước (task 210):** read-only 4 cột, không CRUD, không Đổi mã

## 🔑 Ảnh SimbaERP vs Portal UI

| | SimbaERP (ảnh) | Portal cũ | Portal mới |
|---|---|---|---|
| Cột lưới | **7 cột**: Mã NVKD, Tên NVKD, KSD, Ngày tạo, Người tạo, Ngày sửa cuối, Người sửa cuối | 4 cột | **8 cột** (+ #, Thao tác) |
| Nút | **Mới · Sửa · Xoá · Đổi mã · In** | — | **Mới · Sửa · Xoá · Đổi mã · In** |
| Dữ liệu | **11 dòng** (01593TM, 03166CN, 03166TM, 05605CN, 05605TM, DIEMNV, HAINV, HUYENNV, MINHNV, TUANNV, TUNV) | 11 dòng | 11 dòng — khớp ảnh |

## 🔑 SP (từ `sysDAOInfo` table `SODMNVKD`)

| SP | Param | Vai trò |
|---|---:|---|
| `asSOGetDMNVKD` | 3 (`@pMa_cty, @pMa_nvkd, @pStruct`) | đọc — `Select ... from SODMNVKD ...` → **11 dòng cty 001** |
| `asSOInsDMNVKD` | 6 | thêm |
| `asSOUpdDMNVKD` | 6 | sửa |
| `asSODelDMNVKD` | 3 (`pRet`) | xoá |
| `asDoiMa` | 5 (`code_name='MA_NVKD'`, `table_name='SODMNVKD'`) | **đổi mã** — `sidmma` MA_NVKD có `GlCt.ma_nvkd`, `inct.ma_nvkd`, `soct.ma_nvkd` |

## Dữ liệu thật (cty 001) — khớp ảnh 100%

**11 dòng**: 01593TM (Xe 01593 tiền mặt, KSD=1), 03166CN (Xe 03166 chở nợ giao
hàng), 03166TM, 05605CN, 05605TM, DIEMNV (Trần Thị Mỹ Điềm), HAINV (Lê Minh
Hải), HUYENNV (Phan Thị Khánh Huyền), MINHNV (Bùi Văn Minh), TUANNV (Lê Văn
Tuấn), TUNV (Nguyễn Thị Cẩm Tú).

## Đã làm

1. `So\Dict\Sodmnvkd` — thêm `openCreate/openEdit/save/confirmDelete/deleteItem/openRename/renameItem`
   + `cdate/cuser/ldate/luser`
2. View `so/dict/sodmnvkd.blade.php` — 8 cột + nút + 3 khối modal
3. Task doc 555 mới

## Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/so/dict/sodmnvkd → 200
  headers: # | Mã NVKD | Tên NVKD | KSD | Ngày tạo | Người tạo |
           Ngày sửa cuối | Người sửa cuối
  rows: 11, btns: ["Mới","In","Sửa","Xoá","Đổi mã"]
  bấm "Sửa" → heading "Nhân viên kinh doanh [Sửa]",
    labels: Mã NVKD, Tên NVKD, Không sử dụng
  bấm "Đổi mã" → heading "Đổi mã nhân viên kinh doanh"
```

## Ghi chú

- Chỉ verify **mở form/modal** — không ghi thật DB production.
- Ảnh khớp dữ liệu thật 100% (11 dòng cùng thứ tự).
