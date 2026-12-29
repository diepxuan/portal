# Task 599: SO4 — Bổ sung lưới chi tiết đầy đủ theo ảnh SimbaERP

## Nhóm: SO — phiếu nhập hàng bán bị trả lại (menu 06.10.11)

## Mục tiêu
Ảnh SimbaERP `so4-phieu-nhap-hang-ban-tra-lai.webp` có lưới chi tiết **15 cột**:
Mã hàng, Tên hàng, Đvt, **Kho**, **Tồn**, Số lượng, **Giá VND**, **Tiền bán VND**,
**%CK**, **C.Khấu VND**, **%VAT**, **VAT VND**, **Giá vốn VND**, **Tiền vốn VND**,
**NVKD**. Portal (task 465) mới hiển thị 7 cột → bổ sung 8 cột còn thiếu.

## Trạng thái

- **Status:** DONE (2026-12-28) — `Sovchso4` map thêm 11 field từ `asSOGetCT4`,
- **API docs:** [api/465.md](../api/465.md) — DetailResource bổ sung 11 field lưới 15 cột (2026-12-28)
  view lưới chi tiết 15 cột; verify browser thật

## 🔑 Bằng chứng SP `asSOGetCT4` (cty 001, `001wSO40000000774832`)

Output của SP có các cột ảnh cần: `ma_kho`, `ten_kho`, `ton_kho`, `so_luong`,
`gia2`, `tien2`, `tl_ck`, `tien_ck`, `ts_gtgt`, `thue_gtgt`, `tk_gv`, `ten_tk_gv`,
`ma_nvkd`, `ten_nvkd`, `ton`, `ton_all`, `ton_mua`, `ton_mua_all`, `ton_ban`,
`ton_ban_all`, `gia_ton`.
Dòng thật: `ma_vt=CCMAY316, ten_vt="Chiếu mây 160x200 loại 3 M50", dvt=Chiếc,
ma_kho=KXE05605, ten_kho="Kho xe 05605", ton_kho=1, gia2=350000, tien2=350000,
tl_ck=0, tien_ck=0, ts_gtgt=0, thue_gtgt=0, tk_gv=632, ten_tk_gv="Giá vốn hàng bán"`.

## 🐛 Điểm quan trọng

- **Giá/Tiền bán** nằm ở **`gia2`/`tien2`** (KHÔNG phải `gia`/`tien` — hai cột đó
  bằng 0 trong dữ liệu thật) → đã map `'gia' => $r->gia2 ?? $r->gia`,
  `'tien' => $r->tien2 ?? $r->tien`.
- `ton_kho` là cột tồn thật của SP (SP `CAST(0 AS DECIMAL)` cho `ton_ht/ton_tc` —
  không dùng).

## Đã làm

1. `So\Vch\Sovchso4` — map chi tiết thêm: `ma_kho, ten_kho, ton_kho, tl_ck,
   tien_ck, ts_gtgt, thue_gtgt, tk_gv, ten_tk_gv, ma_nvkd, ten_nvkd`; đổi `gia`/
   `tien` lấy từ `gia2`/`tien2`
2. View `so/vch/sovchso4.blade.php` — lưới chi tiết **7 → 15 cột** (đúng thứ tự
   ảnh), colspan empty state 7 → 15
3. Cập nhật task doc 465 + task doc 599 mới

## Bằng chứng verify browser thật (2026-12-28, cty 001)

```
/simba/so/vch/sovchso4 → 200
  mainHeaders: # | Số CT | Ngày CT | Mã KH | Tên khách hàng | Diễn giải | Tiền |
               Thuế | Tổng TT
  detailHeaders (15): # | Mã hàng | Tên hàng | Đvt | Kho | Tồn | Số lượng |
               Giá VND | Tiền bán VND | %CK | C.Khấu VND | %VAT | VAT VND |
               TK giá vốn | NVKD
  detailRow: 1 | CTD14 | Chiếu trúc đen 14 | Chiếc | KXE01593 | 1 | 1.0000 |
             460,000.00 | 460,000.00 | .0000 | 0.00 | .0000 | 0.00 | 632 | 
```

## Ghi chú

- **Không ghi thật DB** — chỉ đọc.
- Ảnh còn có cột **Giá vốn VND / Tiền vốn VND** — SP `asSOGetCT4` không trả
  (chỉ có `tk_gv`/`ten_tk_gv` + `gia_ton`); đã ghi nhận, chưa port 2 cột này.
- Cột **NVKD** hiển thị `ma_nvkd` (dữ liệu thật đang rỗng cho chứng từ này).
