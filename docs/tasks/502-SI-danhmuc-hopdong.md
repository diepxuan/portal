# Task 502: SI — Danh mục hợp đồng (SIDMHD) — 3 menu active chưa có route

- **API docs:** [api/098.md](../api/098.md) — CRUD SiDmHd hợp đồng 3 module SO/PO/IN (asSIIns/Upd/DelDMHD) (2026-12-28)

## Nhóm: SI (Hệ thống) — Danh mục

## Mục tiêu
Tạo màn hình Portal cho **3 menu active type=2** "Hợp đồng" (SIDMHD) — chưa có
component/route/task doc.

## Trạng thái

- **Status:** DONE (2026-12-27) — component `So\Dict\Sidmhd` + alias `Po\Dict\Sidmhd`,
  `In\Dict\Sidmhd`, verify browser thật cả **3 route** (200)
- **Menu:** `06.90.32` (SO) · `10.90.08` (PO) · `14.90.26` (IN) — type=2
- **DLL:** `SIDMHD` / `frmSIDMHD` — **bảng `SiDmHd`**
- **SP:** `asSIGetDMHD` — **3 tham số** `@pMa_cty, @pMa_hd, @pStruct`

## 🔑 PHÁT HIỆN: menu active type=2 chưa có component → route không đăng ký

`SimbaMenuRouteMetadata` đã sinh metadata route cho 3 menu (`so.dict.sidmhd`,
`po.dict.sidmhd`, `in.dict.sidmhd`) nhưng **chưa có class Livewire** →
`routes/web.php` auto-register *chỉ khi có class* → **không có route thật**
(`app('router')` không tìm thấy `sidmhd`).

→ Tạo component `So\Dict\Sidmhd` + 2 alias → cả 3 route xuất hiện.

## Dữ liệu thật (cty 001)

| Bảng / SP | Số dòng |
|---|---:|
| `SiDmHd` (bảng) | **0** |
| `asSIGetDMHD @pMa_cty='001',@pMa_hd='',@pStruct='0'` | **0** |

Ảnh `si/sidmhd-hop-dong.webp` cũng **trống** → khớp.

## Giao diện (10 cột)

Theo ảnh 9 cột: **Loại HĐ · Mã HĐ · Số HĐ · Tên HĐ · Mã KH · Ngày HĐ ·
Ngày hết hạn · Nội dung** (+ Giá trị bị cắt ở ảnh) — Portal hiện 9 cột + `Mã NT`
từ SP (`ma_cty, ma_hd, so_hd, loai, ngay_hd, ngay_hh, ten_hd, ma_kh, noi_dung,
ma_nt`), + cột audit nếu SP trả.

## Việc đã làm

1. `So\Dict\Sidmhd` (component đọc `asSIGetDMHD`, filter `pMa_hd`)
2. `Po\Dict\Sidmhd` + `In\Dict\Sidmhd` (alias, `MODULE_SLUG`)
3. View `so/dict/sidmhd.blade.php` (9 cột theo ảnh)
4. Task doc mới này

## Ghi nhận chưa port

Ảnh có nút **Mới/Sửa/Xoá/Đổi mã/In/Thoát** + ô tìm → **CRUD chưa port**.
SP CRUD có sẵn: `asSIInsDMHD`, `asSIUpdDMHD`, `asSIDelDMHD` → có thể rà soát sau.

## Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/so/dict/sidmhd → 200  headers: # | Loại HĐ | Mã HĐ | Số HĐ | Tên HĐ |
  Mã KH | Ngày HĐ | Ngày hết hạn | Nội dung | Mã NT  rows=0
/simba/po/dict/sidmhd → 200  cùng headers, rows=0
/simba/in/dict/sidmhd → 200  cùng headers, rows=0
```
