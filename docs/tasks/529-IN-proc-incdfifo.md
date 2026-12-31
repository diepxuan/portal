# Task 529: IN — Nhập tồn kho đầu kỳ NTXT (INCDFIFO)

- **API docs:** [api/529.md](../api/529.md) — READ-ONLY NTXT INCDFIFO (asINGetCDFIFO) (2026-12-28)

## Nhóm: IN (Tồn kho) — nhập liệu (type=6)

## Mục tiêu
Tạo màn hình Portal cho menu **14.10.23** "Nhập tồn kho đầu kỳ NTXT"
(`INCDFIFO`, type=6, active=1) — menu active đã có metadata route
`in.proc.incdfifo` nhưng chưa có component.

## Trạng thái

- **Status:** DONE (2026-12-27) — component `In\Proc\Incdfifo` + route
  `in.proc.incdfifo`, verify browser thật (200, **0 dòng**)
- **Menu:** `14.10.23` (type=6, active=1)
- **DLL:** `INCDFIFO`
- **Bảng:** `InCdFifo`
- **SP đọc:** `asINGetCDFIFO` (**6 tham số** `@pMa_cty, @pNam, @pMa_kho,
  @pMa_vt, @pStt_rec_nt, @pStt_rec0`)

## Dữ liệu thật (cty 001 & 002)

| Nguồn | Số dòng |
|---|---:|
| `InCdFifo` | **0** |
| `asINGetCDFIFO` cty 001 / 002, năm 2026 | **0 / 0** |

## SP trả (24 cột)

ma_cty, nam, thang, stt_rec_nt, stt_rec0, ma_ct, stt_ntxt, ngay_ct, so_ct,
ma_kho, ma_vt, ten_vt, dvt, so_luong, so_luong_qd, ma_nt, tien, tien_nt,
tien_cp, tien_cp_nt, ton_kho, so_du, so_du_nt, tat_toan

(`FROM dbo.InCdFifo a INNER JOIN dbo.InDmVt vt ON a.ma_cty = vt.ma_cty ...`)

## Giao diện (9 cột)

Số CT · Ngày CT · Mã kho · Mã VT · Tên vật tư · ĐVT · Số lượng · Tiền

## Việc đã làm

1. `In\Proc\Incdfifo` (đọc `asINGetCDFIFO`, filter Năm/Mã kho/Mã VT)
2. View `in/proc/incdfifo.blade.php`
3. Cập nhật task doc 101 (SHELL_ONLY → DONE) + task doc 529 mới

## Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/in/proc/incdfifo → 200
component catalog::in.proc.incdfifo
headers: # | Số CT | Ngày CT | Mã kho | Mã VT | Tên vật tư | ĐVT | Số lượng | Tiền
rows: 0 ("Không có dữ liệu tồn kho đầu kỳ NTXT."), errorMessage=null
```
