# Task 509: PO — Phiếu bù trừ công nợ phải trả (APVchAP4)

- **API docs:** [api/509.md](../api/509.md) — READ-ONLY AP4 bù trừ công nợ phải trả (asAPFilt4/asApGetPH4) (2026-12-28)

## Nhóm: PO (Mua hàng) — chứng từ (AP)

## Mục tiêu
Tạo màn hình Portal cho menu **10.10.38** "Phiếu bù trừ công nợ" (`APVchAP4`,
type=1, active=1) — menu active chưa có component/task doc.

## Trạng thái

- **Status:** DONE (2026-12-27) — component `Po\Vch\Apvchap4` + route
  `po.vch.apvchap4`, verify browser thật (200, **0 dòng**)
- **Menu:** `10.10.38` (type=1, active=1)
- **DLL:** `APVchAP4`
- **SP danh sách:** `asAPFilt4` (**2 tham số** `@pKeyPh, @pKeyCt` — đoạn SQL WHERE)
- **SP chi tiết:** `asApGetPH4` (**4 tham số** `@pMa_cty, @pStt_rec, @pMa_ct, @pStruct`)

## Dữ liệu thật (cty 001)

| Bảng / SP | Số dòng |
|---|---:|
| `ApPh4` | **0** |
| `ApCt4` | **0** |
| `asAPFilt4` (`ma_ct='AP4'`) | **0** |
| `ApTt` | 4377 (bảng chung) |

## Ghi chú wrapper `asAPFilt4` (tài liệu sẵn có)

- 2 resultset: Resultset 1 (header: chon, ma_cty, ma_ct, stt_rec, so_ct, ngay_ct,
  ngay_lct, nt_ph, ma_nt, ty_gia, t_tien, t_tien_nt, trang_thai, post2gl, luser,
  ldate, cuser, cdate); Resultset 2 (detail: ma_cty, stt_rec, stt_rec0, ma_nt,
  ty_gia, tk, ten_tk, tk_cn, ma_kh, ten_kh, dien_giai, ps_co, ps_co_nt, ps_no,
  ps_no_nt, nh_dk, ma_lo, ma_bo…) — `pKeyPh`/`pKeyCt` là **đoạn SQL WHERE**.

## Giao diện (7 cột danh sách)

Số CT · Ngày CT · Loại CT · Mã NT · Tiền · Trạng thái
(+ bảng chi tiết 7 cột: TK, TK công nợ, Mã KH, Diễn giải, PS Nợ, PS Có)

## Việc đã làm

1. `Po\Vch\Apvchap4` (đọc `asAPFilt4` + `asApGetPH4`)
2. View `po/vch/apvchap4.blade.php`
3. Task doc mới này

## Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/po/vch/apvchap4 → 200
component catalog::po.vch.apvchap4
headers: # | Số CT | Ngày CT | Loại CT | Mã NT | Tiền | Trạng thái
rows: 0 (ApPh4 = 0 dòng), errorMessage=null
```
