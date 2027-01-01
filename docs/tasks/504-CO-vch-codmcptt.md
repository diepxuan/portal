# Task 504: CO — Cập nhật chi phí trả trước (CoDMCPTT)

- **API docs:** [api/504.md](../api/504.md) — READ-ONLY CoDMCPTT (asCoGetDMCPTT) (2026-12-28)

## Nhóm: CO (Giá thành) — chứng từ

## Mục tiêu
Tạo màn hình Portal cho menu **17.15.02** "Cập nhật chi phí trả trước"
(`CoDMCPTT`, type=1, active=1) — menu active chưa có component/task doc.

## Trạng thái

- **Status:** DONE (2026-12-27) — component `Co\Vch\Codmcptt171502` + route
  `co.vch.codmcptt171502`, verify browser thật (200, **0 dòng**)
- **Menu:** `17.15.02` — "Cập nhật chi phí trả trước" (type=1, active=1)
- **DLL:** `CoDMCPTT` / `frmCoDMCPTT` — bảng `CoDmCPTT`
- **SP:** `asCoGetDMCPTT` — **3 tham số** `@pMa_cty, @pMa_cptt, @pThoi_kh`

## 🔑 BUG WRAPPER: `AsCoGetDMCPTT::call()` gửi `[]` RỖNG

Wrapper trước đây gọi `ProcedureCaller::call('asCoGetDMCPTT', [], ...)` — **không
truyền tham số nào** dù SP cần 3 → SQL lỗi (missing params) → luôn lỗi/0 dòng.
**Fix**: thêm 3 key `pMa_cty, pMa_cptt, pThoi_kh`.

## Form gốc

`frmCoDMCPTT.GetData()` = (`CompanyInformations.CompanyID`, **`""`**,
**`0`**) → SP (`pMa_cty`, `pMa_cptt=''`, `pThoi_kh=0`).

## Dữ liệu thật (cty 001)

| Tham số | Số dòng |
|---|---:|
| `pMa_cty='001', pMa_cptt='', pThoi_kh=0` | **0** |

## Giao diện (12 cột)

Mã CPTT · Số CT · Ngày CT · Tên CPTT · ĐVT · Số lượng · Đơn giá · Nguyên giá ·
Số kỳ · Kỳ PB · KSD (cột từ SP `asCoGetDMCPTT` 36 cột, hiển thị 12 cột chính)

## Việc đã làm

1. Fix wrapper `AsCoGetDMCPTT` (3 tham số)
2. `Co\Vch\Codmcptt171502` (component đọc SP, filter `pMa_cptt`)
3. View `co/vch/codmcptt171502.blade.php`
4. Task doc mới này

## SP CRUD chưa port

`asCoInsDMCPTT` (thêm), `asCoUpdDMCPTT` (sửa), `asCoDelDMCPTT` (xoá).

## Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/co/vch/codmcptt171502 → 200
headers: # | Mã CPTT | Số CT | Ngày CT | Tên CPTT | ĐVT | Số lượng | Đơn giá
  | Nguyên giá | Số kỳ | Kỳ PB | KSD
rows: 0 ("Không có chi phí trả trước nào."), errorMessage=null
```
