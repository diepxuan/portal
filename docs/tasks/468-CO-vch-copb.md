# Task 468: CO — Phân bổ chi phí tự động (COPB)

## Nhóm: CO

## Mục tiêu
Port màn hình **Phân bổ chi phí tự động** (menu `18.10.05`, DLL `COPB`) từ
SimbaERP .NET sang Portal.

## Trạng thái

- **Status:** DONE (2026-12-21) — component `Co\Vch\Copb` (route `co.vch.copb`)
- **API docs:** [api/468.md](../api/468.md) — READ-ONLY 2 endpoint (2026-12-12)
- **Nguồn phát hiện:** rà `sysMenu` active=1 có route metadata nhưng chưa có component
- **DLL:** `COPB.dll`
- **SP:** `asCOGetDMPB12` (đọc) — `asCOCalcPb` (**ghi**, không gọi)

## Menu (1 menu active)

| Menu | Route | Tên |
|---|---|---|
| `18.10.05` | `co.vch.copb` | Phân bổ chi phí tự động |

## Việc đã làm

1. `Co\Vch\Copb` — Livewire component (thư mục `Co\Vch` **tạo mới**)
2. View `co/vch/copb.blade.php` — bảng 8 cột
3. **FIX BUG wrapper `AsCOGetDMPB12::call()`** — truyền `[]` rỗng (**lần thứ 5**
   gặp dạng này: `AsCOGetDMSPCT`, `AsARRptBCCN03`, `AsSORptLaiLoHopDong`,
   `AsCOGetDMPB`, `AsCOGetDMPB12`) → luôn 0 dòng. Đã map 3 tham số.

## Bằng chứng verify browser thật (2026-12-21, cty 002)

- HTTP **200**, component `catalog::co.vch.copb`
- **2 kết quả** (cty 002, module CO)
- header "Phân bổ chi phí tự động"
- dòng đầu: `154 | Chi phí sản xuất, kinh doanh dở dang | .0000`

### SP

| SP | Tham số | Kết quả | Ghi chú |
|---|---|---|---|
| `asCOGetDMPB12` | `pMa_cty`, `pNam`, `pModuleId` | **2 dòng** / 12 cột | read-only |
| `asCOCalcPb` | `pMa_cty`, `pNgay1`, `pNgay2`, `pId`, `pMa_ct`, `pUser` | — | **CÓ INSERT/UPDATE** |

### Bảng dữ liệu

`CoDmPb` = 2 dòng (cty 002) — cty 001 = 0 dòng.
`CoDmPbCachTinhHS` = 8 dòng (cả 2 cty).

### Quy ước màn hình "tính toán"

Màn hình chỉ **hiển thị** kết quả đọc từ SP read-only.
SP ghi (`asCOCalcPb`) **chưa gắn nút** — cần Sếp duyệt riêng (như task 097, 110, 113).

## Ghi chú

- `sysMenu` 18.10.05 có `par2=asCOGetDMPB`, `par3=asCOGetDMPB12`
- Cột: ma_cty, thang, nam, id, tk_nhan_pb, ten_tk, ma_spct, ten_spct, ma_bp,
  ten_bp, he_so, tien_nhan
