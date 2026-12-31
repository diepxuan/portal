# Task 530: CA — Báo có (CAVchCA3) — thêm create/edit (`Cavchca3Edit`)

- **API docs:** [api/029.md](../api/029.md) — CRUD CA3 báo có header+chi tiết (asCAIns/Upd/DelPH1/CT1) (2026-12-28)

## Nhóm: CA (Tiền mặt / Ngân hàng) — chứng từ

## Mục tiêu
Sau task 523 (port CA3 thành voucher list), menu **04.10.08** còn **thiếu**
create/edit: route `ca.vch.cavchca3.create` / `.edit` chưa tồn tại vì chưa có
component `Cavchca3Edit`. Nay tạo `Ca\Vch\Cavchca3Edit` (từ `Cavchca1Edit` — cùng
bảng `CaPh1`/`CaCt1`).

## Trạng thái

- **Status:** DONE (2026-12-27) — component `Ca\Vch\Cavchca3Edit` + view
  `ca/vch/cavchca3-edit.blade.php`, verify browser thật **create + edit** (200)
- **Menu:** `04.10.08` (type=1, active=1)
- **Route:** `ca.vch.cavchca3.create`, `ca.vch.cavchca3.edit` (auto-registration)

## 🔑 Nguồn dữ liệu mặc định: `SiDmCt` (không tự đặt)

`SiDmCt` CA3: `tk_no = 11211` (TK nợ header — tiền gửi NH), `ph = caPh1`,
`ct = caCt1`, `sp_post = asPostCaPh1_glct`, `sp_process = asProcessCaPh1`,
`ten_ct = "Báo có"`.

(CA1 `tk_no=1111`; CA2 `tk_co=1111`; CA4 `tk_co=11211`.)

## Khác biệt CA3 vs CA1 (`Cavchca3Edit` tạo từ `Cavchca1Edit`)

| | CA1 (Phiếu thu) | CA3 (Báo có) |
|---|---|---|
| `MA_CT` | `CA1` | **`CA3`** |
| `DEFAULT_TK_NO_HEADER` | `1111` (quỹ tiền mặt) | **`11211`** (tiền gửi NH — từ SiDmCt) |
| Bảng | `CaPh1`/`CaCt1` | **`CaPh1`/`CaCt1`** (cùng) |
| SP | `asCAGetPH1`, `asCAInsPH1`, `asCAUpdPH1`, `asCAInsCT1`, `asCADelCT1`, `asPostCaPh1_glct` | **cùng** |
| `pMa_ct` gửi | `CA1` | **`CA3`** |
| Nhãn | "Phiếu thu" | **"Báo có"** |

## Dữ liệu thật (cty 001)

| Nguồn | Số dòng |
|---|---:|
| `CaPh1` `ma_ct='CA3'` | **325** |
| Mẫu edit `001wCA30000013783483` (so_ct `BC00001`, ngày 03/10/2016) | 1 |

## Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/ca/vch/cavchca3/create → 200
component catalog::ca.vch.cavchca3-edit
pMode: create, pSo_Ct: BC00057, pTk_No: 11211, pNgay_Ct: 2026-12-27, err: null

/simba/ca/vch/cavchca3/001wCA30000013783483/edit → 200
component catalog::ca.vch.cavchca3-edit
pMode: edit, pSo_Ct: BC00001, pTk_No: 11213, pNgay_Ct: 2016-10-03, err: null
```

→ create mode lấy đúng default **11211** từ `SiDmCt`; edit mode load đúng header
từ `asCAGetPH1` (`pMa_ct='CA3'`).
