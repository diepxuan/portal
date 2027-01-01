# Task 520: Fix wrapper `AsSOGetPH3` thiếu tham số `pMa_ct` → trang Sửa SO3 không mở được

## Nhóm: SO (Bán hàng) — fix bug wrapper SP

## Mục tiêu
Sửa **BUG THẬT** phát hiện qua audit tự động toàn bộ wrapper SP của
`diepxuan/laravel-simba` (so sánh key wrapper với `sys.parameters` có
`has_default_value = 0` của SP thật).

## Trạng thái

- **Status:** DONE (2026-12-27) — fix `AsSOGetPH3` (thêm `pMa_ct`), verify browser
  thật trang Sửa SO3 **200 + load được header** (trước đó 0 dòng → "Không tìm
  thấy hóa đơn bán hàng.")
- **Loại:** Bug fix (không phải port màn hình)
- **Nguồn phát hiện:** audit wrapper vs `sys.parameters` (2026-12-27)

## 🔑 BUG

`asSOGetPH3` có **3 tham số bắt buộc** (không default):
`@pMa_cty, @pStt_rec, @pMa_ct`.

Wrapper `AsSOGetPH3::call()` chỉ gửi **2**: `pMa_cty`, `pStt_rec` — **bỏ `pMa_ct`**
→ SP nhận `@pMa_ct = ''` → `WHERE ma_ct = ''` → **luôn 0 dòng**
(dù form gốc `Sovchso3Edit` gọi `callWithParams(maCty, stt_rec, MA_CT)` có truyền).

Proof (cty 001, `stt_rec=001wSO30000000010112`):

| Cách gọi | Số dòng |
|---|---:|
| `ProcedureCaller('asSOGetPH3', 3 param)` | **1** (`so_ct=HDBH00023`) |
| Wrapper cũ (2 param) | **0** |

## Fix

```php
return ProcedureCaller::call('asSOGetPH3', [
    'pMa_cty' => $paramObj->pMa_cty ?? null,
    'pStt_rec' => $paramObj->pStt_rec ?? null,
    'pMa_ct' => $paramObj->pMa_ct ?? null,
], $connection);
```

## Ảnh hưởng

`So\Vch\Sovchso3Edit::mount()` (trang Sửa hóa đơn bán hàng SO3/SO5):
- Trước: `AsSOGetPH3::call(3 params)` → header `null` → flash "Không tìm thấy
  hóa đơn bán hàng." → không mở được form sửa
- Sau: header load được (`so_ct = HDBH00023`)

## Audit rộng: 12 wrapper GET dùng bởi catalog thiếu param bắt buộc

Script: so key wrapper (`'pXxx' => ...`) với `sys.parameters` của SP thật
(`has_default_value = 0`), rồi lọc wrapper được import bởi
`diepxuan/laravel-catalog/src/**`:

| Wrapper | Param thiếu | Đã có PR fix | Xử lý |
|---|---|---|---|
| `AsSOGetPH3` | `pMa_ct` | — | **fix trong task này** |
| `AsSORptBCPT03` | `pPsNc_BH, pPsNc_QL, pTkCP_BH_DU, pTkCP_QL, pTkCP_QL_DU` | #680 | chờ merge |
| `AsGLRptBCPT02` | `pTk, pNgay1, pNgay2, pMaNt` | #631 | chờ merge |
| `AsGLRptCTGS02` | `pCtu2` | #632 | chờ merge |
| `AsPORptBCPT03` | `pMa_tt` | #580 | chờ merge |
| `AsPORptTH01` | nhiều | #582 | chờ merge |
| `AsPORptTH03` | nhiều | #583 | chờ merge |
| `AsCORptGt01` | `pTk154` | **chưa** | còn |
| `AsCORptGt02` | `pTk154` | **chưa** | còn |
| `AsCORptGt03` | `pTk154` | **chưa** | còn |
| `AsGLRptTH01` | `pNo_co, pMa_nhhd, pGroup, pBcNt` | **chưa** | còn |
| `AsGLRptBCTCCDTf03A` | `pTk_xl, pTk_tb, pTk_bt, pTk_ql, pTk_tv` | **chưa** | còn |

→ 5 wrapper còn lại chưa có PR — làm tiếp ở round sau.

## Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/so/vch/sovchso3/001wSO30000000010112/edit → 200
hasNotFound: false
component catalog::so.vch.sovchso3-edit
pSo_ct: HDBH00023
errorMessage: null
```

Trước fix: `hasNotFound: true`, header không load.
