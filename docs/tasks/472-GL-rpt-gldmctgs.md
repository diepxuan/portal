# Task 472: GL — Khai báo cách đánh chứng từ ghi sổ (GLDMCTGS)

## Nhóm: GL

## Mục tiêu
Port màn hình **Khai báo cách đánh chứng từ ghi sổ** (menu `02.20.02`, DLL
`GLDMCTGS`) từ SimbaERP .NET sang Portal.

## Trạng thái

- **Status:** DONE (2026-12-21) — component `Gl\Rpt\Gldmctgs` (route `gl.rpt.gldmctgs`)
- **API docs:** [api/472.md](../api/472.md) — READ-ONLY 2 endpoint, cột động (2026-12-12)
- **DLL:** `GLDMCTGS.dll`
- **SP:** `asGLGetDMCTGS` (pMa_cty, pMa_ct)

## Menu (1 menu active)

| Menu | Route | Tên |
|---|---|---|
| `02.20.02` | `gl.rpt.gldmctgs` | Khai báo cách đánh chứng từ ghi sổ |

## Việc đã làm

1. `Gl\Rpt\Gldmctgs` — `extends AbstractReport`
2. View `gl/rpt/gldmctgs.blade.php` + filter `gl/rpt/filters/gldmctgs.blade.php`
3. **Override `validateReport()`** — SP không có tham số ngày nên bỏ validation ngày
4. Filter `pMa_ct`

## Bằng chứng verify browser thật (2026-12-21, cty 001)

```
/simba/gl/rpt/gldmctgs → HTTP 200
component catalog::gl.rpt.gldmctgs
click "Thực hiện" → 26 dòng / 15 cột
dòng đầu: 0 | 001 | AP4 | ... (lọc theo ma_ct)
```

### SP

`asGLGetDMCTGS` (pMa_cty, pMa_ct) → **26 dòng** (cả cty 001 + cty 002)

Cột: tag, ma_cty, ma_ct, tk, ten_tk, ten_ctgs, so_hieu, ngay, stt, ksd,
cuser, cdate, luser, ldate

### Bảng dữ liệu

`GldmCtgs` = 26 dòng (cả 2 cty).

## Ghi chú

- `asGLGetDMCTGS` chỉ 2 tham số (không có ngày) → component override
  `validateReport()` (rỗng) để không bị bắt buộc nhập ngày.
- Filter `pMa_ct` (vd `AP4`).


---

## 🔑 SỬA SAI NGHIỆP VỤ (2026-12-27 — task 553): **report → CRUD dictionary**

`frmGLDMCTGS` kế thừa **`frmDMView`** (dictionary CRUD), DLL ẩn `cmdPrint` +
`cmdChgCode` → **Mới/Sửa/Xoá** (KHÔNG Đổi mã, KHÔNG In). Portal trước port thành
**report** (`AbstractReport` + report shell) → chỉ đọc, không sửa/xoá.

Ảnh `gldmctgs-khai-bao-cach-danh-chung-tu-ghi-so.webp`: 13 cột (tag, Mã ctừ, TK,
Tên ctừ ghi sổ, Số hiệu, Số ngày, KSD, Ngày tạo, Người tạo, Ngày sửa cuối, Người
sửa cuối) + Mới/Sửa/Xoá; **26 dòng** cả 2 cty.

SP: `asGLGetDMCTGS`(2) → 26 dòng; `asGLInsDMCTGS`(10), `asGLUpdDMCTGS`(10),
`asGLDelDMCTGS`(3, `afChkExistsCodeDict` → **pRet=50004** nếu đã dùng).

Nay `Gl\Rpt\Gldmctgs` = Livewire CRUD (giữ route `gl.rpt.gldmctgs`);
`GldmctgsQuery` vẫn dùng cho API. Verify: 200, 11 cột (+Thao tác), 26 dòng,
modal `Khai báo chứng từ ghi sổ [Sửa]`.
