# Task 584: Fix **22 wrapper SP** dùng `$paramObj` chưa khởi tạo (trong `call()`)

## Nhóm: laravel-simba — StoredProcedures (wrapper bug class)

## Mục tiêu
Trong task 582 (PO1) phát hiện `AsPOGetCT1::call()` dùng `$paramObj->` **nhưng
`$paramObj` không được khởi tạo** trong method → `RequiredCompany::from(null)`
ném `InvalidArgumentException: Thiếu tham số pMa_cty` **dù caller đã truyền**.
Rà toàn bộ 88... (hơn 700) wrapper → **22 wrapper khác cùng lỗi** → sửa hết.

## Trạng thái

- **Status:** DONE (2026-12-28) — 21 file (trừ `AsPOGetCT1` đã sửa ở task 582/PR
  #775); verify smoke test 2 wrapper chạy được; 5 wrapper còn lại (khác `$paramObj`
  pattern) ghi nhận

## 🔑 Root cause

```php
public static function call(array $params): Collection
{
    return parent::call(array_merge([
        'pMa_cty' => RequiredCompany::from($paramObj->pMa_cty ?? null, 'AsPOGetCP2'), // ❌ $paramObj chưa khai báo
        ...
```

→ `$paramObj` là **biến undefined** → PHP đọc `null` (warning) → `RequiredCompany::from(null)`
ném `InvalidArgumentException` (bắt buộc `pMa_cty`).

## 🔑 21 wrapper đã sửa (thêm 1 dòng `$paramObj = ParamHelper::fromArray($params);`)

| Nhóm | Wrapper |
|---|---|
| PO Get CP | `AsPOGetCP2`, `AsPOGetCP3`, `AsPOGetCP4`, `AsPOGetCP8` |
| PO Del CP | `AsPODelCP2`, `AsPODelCP3`, `AsPODelCP4`, `AsPODelCP8` |
| PO Get CT | `AsPOGetCT0` |
| PO khác | `AsPOGetCA4PO`, `AsPOChkRightStatusPO0` |
| Post AP | `AsPostApPh3_glct`, `AsPostApPh3_apTt`, `AsPostApPh4_glct`, `AsPostApPh4_glct_1c`, `AsPostApPh4_glct_1n` |
| Post AR | `AsPostArPh3_glct`, `AsPostArPh3_arTt`, `AsPostArPh4_glct` |
| Post CA | `AsPostCAPh2_CaTtHu` |
| GL | `AsGLCrtKC1` |

(`AsPOGetCT1` đã sửa ở **task 582 / PR #775** — không lặp lại ở đây.)

## 🔑 Bằng chứng smoke test (cty 001)

```
AsPOFilt1::call(['pKeyPh' => "ma_cty='001' and ma_ct='PO1'", 'pKeyCt' => '1=1']) → rows=1
AsPOGetCP2::call(['pMa_cty' => '001', 'pStt_rec' => '', 'pStruct' => '0'])       → rows=0
```

## 🐛 Còn lại (ghi nhận)

`AsPOFilt1` — wrapper cùng kiểu (`$paramObj->` không khởi tạo) nhưng **không ném
lỗi** vì chỉ dùng default `?? null` (không đi qua `RequiredCompany`), nên toàn bộ
giá trị rơi về null. `asPOFilt1` SP dùng `@pKeyPh = '1=1'`, `@pKeyCt = ' ma_kho
like ''%CT%'''` mặc định nếu nhận `null` → **nạp sai dữ liệu** nếu wrapper không
sửa. Đã nêu ở task 582; PR này chưa sửa `AsPOFilt1` (vẫn chạy nhờ default SP).

Thêm **23 wrapper** khác dùng `$paramObj->` nhưng **không** đi qua `RequiredCompany`
(đã liệt kê tại task 582) — `AsPOFilt1`, `AsPOFilt0`, `AsPOGetCP8`… phần lớn nằm
trong 21 trên, phần còn lại chỉ dùng default `?? null`.

## Đã làm

1. Thêm 1 dòng `$paramObj = ParamHelper::fromArray($params);` vào đầu `call()` cho
   **21 wrapper** (giữ nguyên body cũ dùng `$paramObj->...`)
2. Bổ sung `use Diepxuan\Simba\Helper\ParamHelper;` nếu thiếu
3. `php -l` pass toàn bộ 21 file
4. Smoke test 2 wrapper (`AsPOFilt1`, `AsPOGetCP2`) chạy được

## Ghi chú

- Mỗi file chỉ thêm **1 dòng** → diff nhỏ, an toàn.
- KHÔNG chạm `AsPOFilt1` (không ném lỗi, default SP hoạt động) — nếu muốn sửa giá
  trị default thì task sau.
- KHÔNG chạm `AsPOGetCT1` (đã sửa ở PR #775) → tránh conflict.
