# Task 569: Fix **73 wrapper SP gửi payload rỗng `[]`** (mất toàn bộ tham số)

## Nhóm: laravel-simba — stored procedure wrappers

## Mục tiêu
Rà soát phát hiện ở task 560 (CODMNHSPCT) và các task 562–568: nhiều wrapper
`diepxuan/laravel-simba/src/StoredProcedures/*.php` gọi
`ProcedureCaller::call('sp', [], ...)` — **mất hết tham số** → khi gọi SP sẽ
báo lỗi *"Procedure or function 'X' expects parameter '@p...', which was not
supplied."* (đã gặp ở `AsGetSysVar` task 533).

## Trạng thái

- **Status:** DONE (2026-12-28) — sửa **73/73** wrapper còn `[]` (88 tổng, 15
  wrapper SP không có tham số → không cần sửa)
- **Nguồn tham số:** `sys.parameters` (name, is_output, type, max_length,
  precision, scale) — **không tự đặt tên param**
- **Không sửa logic** — chỉ điền lại payload đúng tên param thật

## 🔑 Phát hiện

Khi port dict CODMNHSPCT (task 560) thấy 4 wrapper lỗi:
- `AsCOGetDMNHSPCT` + `AsCOUpdDMNHSPCT`: `call(..., [])` → mất cả 3 / 11 param
- `AsCOInsDMNHSPCT`: thiếu `pMa_cty` + thiếu `pRet` output
- `AsCODelDMNHSPCT`: thiếu `pRet` output

Quét toàn bộ `src/StoredProcedures/*.php` → **88 wrapper** dùng `call(..., [])`.
Trong đó **73** wrapper có SP nhận tham số (15 wrapper SP thật sự 0 param:
`asGetMenuForm`, `asGetOptFieldInfo`, `asGetQuoc_gia`, `asGetUserInfo`,
`asGetVideoInfo`, `spUtil_ReIndexDatabase_UpdateStats`, `zGenSP_GetCol2Select`,
`z_TestVnField`, `zzz_VertCDT`, ...).

## 🔑 Cách sinh payload (từ `sys.parameters`)

Với mỗi wrapper:
- **input** param → `'name' => $paramObj->name ?? null`
- **output** param (`is_output = 1`) → `'name' => ['type' => 'TYPE', 'output' => true]`
  (dùng đúng kiểu: `INT`, `BIT` → `INT`, `NVARCHAR(n)`, `DECIMAL(p,s)`...)
- Kiểu lấy từ `TYPE_NAME(user_type_id)` + `max_length` (nvarchar chia 2) +
  `precision/scale` — **không đoán**

## 📊 Kết quả

| | |
|---|---:|
| Wrapper quét | 88 |
| Wrapper sửa | **73** |
| Wrapper SP 0 param (bỏ qua) | 15 |
| Wrapper còn `call(..., [])` | **0** |
| Tổng dòng sửa | 73 files, +348 / −47 |

Ví dụ điển hình:
- `AsARRptBCCN011` → thêm `ma_cty, Ngay1, Ngay2, Tk, ma_kh, ma_nt`
- `AsGetStoredProcedureParameters` → thêm `spName`
- `AsDynGetControl4Form` → `sp_name` (input) + `str` (output `NVARCHAR(1000)`)
- `AsGetMaxDashID` → `pDashId` (output INT)
- `AsChkCodeExists` → 4 param `pMa_Cty, pTable_name, pCode_name, pCode_value`

## ✅ Kiểm chứng

1. **69/73 wrapper lint pass** (`php -l`), 0 fail.
2. **Smoke test SP read-only** (gọi thật qua container):
   - `AsGetMaPlvt1ByMaVt::call(['pMa_vt'=>'DV001'])` → **0 dòng** (không lỗi)
   - `AsGetMenuInfoAll::call(['menu_id'=>'06.90.05'])` → **1 dòng**
   - `AsCOGetDMPB1::call(['pMa_cty'=>'001','pModuleId'=>'CO'])` → 0 dòng
   - `AsCOGetDMNHSPCT` → 0 dòng; `AsCoGetDMCPTT` → 0 dòng
3. **Regression HTTP**: `/simba/gl/dict/gldmkc` 200, `/simba/co/dict/codmnhspct`
   200, `/simba/fa/vch/fadmcc` 200, `/simba/gl/vch/glnb` 200.
4. ⚠️ `AsGetVatTuInLo` → SP lỗi `Invalid object name 'mmct4'` — **SP hỏng trong DB**
   (không phải wrapper) — ghi nhận để Sếp xem.

## Ghi chú

- Đây là **hệ quả** của commit `f0148658d` (convert SP tự động sinh `[]`).
- 15 wrapper SP 0 param vẫn để `[]` — đúng.
- Chưa gọi thử SP **ghi dữ liệu** (Ins/Upd/Del) — không ghi thật DB production.
