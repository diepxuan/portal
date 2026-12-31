# Task 582: PO1 — Sửa wrapper `AsPOGetPH1` + `AsPOGetCT1`; `Povchpo1` đọc bằng **SP gốc** (bỏ đọc trực tiếp bảng)

## Nhóm: PO — đơn đặt hàng mua (menu 10.10.05)

## Mục tiêu
Task 065 ghi DONE nhưng component `Po\Vch\Povchpo1` **đọc trực tiếp bảng
`POPH1`/`POCT1`** bằng `DB::table()` (trái AGENTS.md §2 "ưu tiên Stored Procedure
gốc") vì wrapper `asPOGetPH1` ném lỗi. Rà lại và sửa wrapper → dùng SP gốc.

## Trạng thái

- **Status:** DONE (2026-12-28) — `Povchpo1` đọc bằng `AsPOGetPH1` + `AsPOGetCT1`
  (SP gốc); verify browser thật (200, **1 dòng header thật**, **2 dòng chi tiết**)

## 🐛 3 lỗi thật đã phát hiện & sửa

### 1. `AsPOGetPH1` — "The active result for the query contains no fields"

SP `asPOGetPH1` (1502 ký tự) có **2 result set**: `select top 1 * into #POPH1 ...`
(temp table) rồi `select top 1 ... from #POPH1 a left join ardmkh ...`.
`ProcedureCaller` chỉ đọc result set **đầu**; với `SET NOCOUNT ON` + temp table,
PDO/ODBC ném `IMSSP: The active result for the query contains no fields`.
→ **Sửa wrapper**: dùng `PDO::prepare` + `execute` + vòng `nextRowset()` đọc hết
result set, trả `collect($rows)` (giống pattern `callWithDataSets` của
`AsPOGetPO3`). Nay `asPOGetPH1` trả **1 dòng** đủ 36 cột.

### 2. `AsPOGetCT1` — `$paramObj` KHÔNG được khởi tạo

```php
public static function call(array $params): Collection
{
    return parent::call(array_merge([
        'pMa_cty' => RequiredCompany::from($paramObj->pMa_cty ?? null, 'AsPOGetCT1'), // ❌ $paramObj undefined
        ...
```

`$paramObj` chưa khai báo trong method → `RequiredCompany::from(null)` ném
`InvalidArgumentException: Thiếu tham số pMa_cty ...` **dù caller đã truyền**.
→ **Sửa**: đọc trực tiếp `$params` (normalize lowercase key) để lấy 4 tham số.

### 3. `Povchpo1` — map row dạng ARRAY vs OBJECT

Wrapper trả `PDO::FETCH_ASSOC` (mảng). Component cũ viết `$r->stt_rec` → NULL hết
(dòng bảng rỗng dù SP có dữ liệu). → **Sửa**: `$a = is_array($r) ? $r : (array) $r`.

## 🔑 SP gốc & dữ liệu thật (cty 001)

| SP | Param | Kết quả |
|---|---|---|
| `asPOGetPH1` | 4 (`@pMa_cty, @pStt_rec, @pMa_ct, @pStruct`) | **1 dòng** `stt_rec=001wPO10000013868210`, `so_ct=00001`, `ma_kh=CCEVERON`, `ten_kh=Everon`, `ngay_ct=2020-04-22`, `dien_giai="dat hang 22/04/2020"`, `t_so_luong=7`, `cuser=TRANTHIOANH` — 36 cột |
| `asPOGetCT1` | 4 (`@pMa_cty, @pStt_rec, @pStt_rec0, @pStruct`) | **2 dòng**: `EBM2022EST20035 / Chăn bốn mùa EST20035 200x220 / Cái / 2`, `EDM31809 / Nệm Everon 180x200x9 / Cái / 5` |

⚠️ `asPOGetPH1` dùng **`select top 1`** → trả **chứng từ mới nhất** (đúng hành vi
SimbaERP: mở form là chứng từ cuối). Muốn danh sách đầy đủ phải truyền
`@pStt_rec` cụ thể.

## Ảnh SimbaERP (`po1-don-hang-mua.webp` + `po1-tim-kiem.webp`)

Header: Mã NCC + tên, Địa chỉ, Người bán, Ngày đơn hàng, Số đơn hàng, Mã số thuế,
Tỷ giá, Diễn giải, Trạng thái, Mã thanh toán.
Lưới chi tiết: Mã hàng, Tên hàng, Đvt, Kho, Vị trí, Tồn, Số lượng, Đơn giá VND,
Thành tiền VND, %VAT, VAT VND, Bộ phận, Phí, SPCT, Lô.
Nút: **Mới · In · Sửa · Xoá**; F4 Thêm dòng, F8 Xoá dòng.
Hộp "Tìm kiếm": Chứng từ ngày/ngày, Chứng từ số/số, Số tiền từ/đến, Mã khách hàng,
Người giao dịch, Diễn giải; chi tiết: Mã kho, Mã hàng, Hợp đồng, Bộ phận, Mã phí,
Mã SPCT, Số phiếu ĐN.

→ **Còn thiếu** (ghi nhận cho task sau): nút **Mới/Sửa/Xoá/In** + hộp tìm kiếm
(Portal mới chỉ có bảng + lọc text). Chứng từ PO1 hiện **chưa có CRUD**
(`asPOInsPH1`/`asPOUpdPH1`/`asPODelPH1`/`asPOInsCT1`/`asPODelCT1` đã có wrapper +
`asGetSttRec` sinh stt_rec → khả thi như PO3).

## Đã làm

1. `AsPOGetPH1` — đọc hết result set (`nextRowset`) → SP gốc chạy được
2. `AsPOGetCT1` — sửa `$paramObj` undefined (3 caller name)
3. `Po\Vch\Povchpo1` — bỏ `DB::table('POPH1'/'POCT1')`, dùng **SP gốc**
   `AsPOGetPH1` + `AsPOGetCT1`; map row array→object; bổ sung 14 field chi tiết
   (`ma_kho, ts_gtgt, thue_gtgt, ma_bp, ma_phi, ma_spct, ma_lo`)
4. Cập nhật task doc 065 + task doc 582 mới

## Bằng chứng verify browser thật (2026-12-28, cty 001)

```
/simba/po/vch/povchpo1 → 200
  headers (chính): # | Số CT | Ngày CT | Mã NCC | Người GD | Diễn giải | Tổng tiền | Tổng thuế | TT
  rows: 1 (firstRow: 1 | 00001 | 2020-04-22 | CCEVERON | Hoa | dat hang 22/04/2020 | 0.00 | 0.00 | 0.00)
  headers (chi tiết): # | Mã VT | Tên vật tư | ĐVT | Số lượng | Đơn giá | Thành tiền
  detailRows: 2 (firstRow: 1 | EBM2022EST20035 | Chăn bốn mùa EST20035 200x220 | Cái | 2.0000)
  error: null
```

## ⚠️ Ghi nhận thêm (chưa sửa — wrapper latent)

`grep` thấy **23 wrapper** khác cũng dùng `$paramObj->` mà không khởi tạo `$paramObj`
(`AsPOFilt1`, `AsPOGetCP2/3/4/8`, `AsPODelCP2/3/4/8`, `AsPOGetCT0`,
`AsPostApPh3/4_glct`, `AsPostArPh3/4_glct`, `AsPostCAPh2_CaTtHu`, `AsGLCrtKC1`,
`AsPOChkRightStatusPO0`, `AsPOGetCA4PO`). Các wrapper này chỉ dùng làm giá trị
mặc định nên `?? null` che được (không ném lỗi) — chỉ `AsPOGetCT1` đưa vào
`RequiredCompany::from()` nên ném lỗi thật. Đề nghị rà cả nhóm sau.
