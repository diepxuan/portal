# Task 490: Audit filter `wire:model` trỏ property KHÔNG tồn tại

## Nhóm: nhiều module (GL / PO / SO / AR / CO)

## Mục tiêu
Phát hiện filter view bind `wire:model` vào property **không tồn tại** trong
Livewire component (như bug `pNhom_tk` ở task 337) — ô nhập liệu bị vô dụng
(Livewire bỏ qua không lỗi, nên rất khó phát hiện khi verify).

## Trạng thái

- **Status:** PENDING — chờ Sếp xác nhận
- **Phát hiện:** 2026-12-26 (round 30)
- **Nguồn:** audit 86 filter view có component tương ứng

## Kết quả audit

| | |
|---|---:|
| Filter kiểm tra | **86** |
| Có `wire:model` KHÔNG tồn tại | **18** |
| Đã sửa | **16** (thêm `arrptbccn02` #584, `sorptbcpt03062020` #585) |
| **Còn lại** | **2** |

### 17 filter còn lỗi binding

| # | Filter | Property thiếu | Module |
|---:|---|---|---|
| 1 | ~~`corptgt01`~~ | ~~`pTk`~~ → **ĐÃ SỬA #572** (SP dùng `pTk154`) | CO |
| 2 | ~~`corptgt02`~~ | ~~`pTk`~~ → **ĐÃ SỬA #574** | CO |
| 3 | ~~`corptgt03182502`~~ | ~~`pTk`~~ → **ĐÃ SỬA #575** | CO |
| 4 | ~~`glrptbcpt03`~~ | ~~`pGroup`~~ → **ĐÃ SỬA #573** | GL |
| 5 | ~~`glrptbctccdtf03a`~~ | ~~`pTk_xaylap`, `pTk_Thietbi`, `pTk_boithuong`, `pTk_QLDA`, `pTk_TuVan`~~ → **ĐÃ SỬA #579** (SP dùng `pTk_xl`, `pTk_tb`, `pTk_bt`, `pTk_ql`, `pTk_tv`) | GL |
| 6 | ~~`glrptctgs02`~~ | ~~`pCtu2`~~ → **ĐÃ SỬA #576** | GL |
| 7 | ~~`glrptth01`~~ | ~~`pma_nhhd`, `pnhom_kh`, `pNo_co`, `pGroup`, `pBcNt`~~ → **ĐÃ SỬA #563** | GL |
| 8 | ~~`porptbcpt03`~~ | ~~`pMa_DKTT`~~ → **ĐÃ SỬA #580** (SP dùng `@pMa_tt`) | PO |
| 9 | ~~`porptbk03`~~ | ~~`pMa_ct`~~ → **ĐÃ SỬA #581** (SP không có `@pMa_ct`) | PO |
| 10 | ~~`porptth01`~~ | ~~**22 property**~~ → **ĐÃ SỬA #582** (tên sai: `pMa_ncc`→`pMa_kh`…) | PO |
| 11 | ~~`porptth03`~~ | ~~**12** property~~ → **ĐÃ SỬA #583** (17 property) | PO |
| 12 | ~~`arrptbccn02`~~ | ~~`pSysMsg1`, `pSysMsg2`~~ → **ĐÃ SỬA #584** (message SP) | AR |
| 13 | `arrptbccn04` | `pNgay1`, `pNgay2`, `pMa_kh`, `pTk` | AR |
| 14 | `arrptbk01` | `pTk` | AR |
| 15 | ~~`sorptbcpt03062020`~~ | ~~**11** property~~ → **ĐÃ SỬA #585** | SO |
| 16 | `arrptbccn03` | (kiểm tra) | AR |
| 17 | (còn lại) | — | — |

### Phân loại nguyên nhân

| Loại | Số filter | Mô tả |
|---|---:|---|
| **Property thật sự thiếu** | ~12 | Component chưa khai báo (vd `pMa_DKTT`, `pCtu2`) |
| **Tên property sai** | ~3 | Filter bind `pTk` nhưng component dùng `pTk_List` |
| **Property của SP không tồn tại** | 2 | `pSysMsg1`/`pSysMsg2` (message SP, không nhập) |
| **Đã sửa (task 144/337)** | 2 | `glrptth01` (#563), `glrptnkc07` (#570) — audit cũ chưa thấy |

### 🔑 PHÁT HIỆN LỚN TỪ 3 FILTER ĐÃ SỬA: tên tham số SP sai (`pTk` vs `pTk154`)

| Filter | Property filter | Tên SP THẬT | Hậu quả |
|---|---|---|---|
| `corptgt01` | `pTk` | **`pTk154`** | truyền `pTk` → `@pTk is not a parameter` |
| ~~`corptgt02`~~ | ~~`pTk`~~ | **`pTk154`** (#574) | đã sửa |
| ~~`corptgt03182502`~~ | ~~`pTk`~~ | **`pTk154`** (#575) | đã sửa |

→ 3 filter CO **cùng họ** dùng tên `pTk` trong khi SP `asCORptGt01/02` nhận `@pTk154`.
Wrapper `AsCORptGt01` cũng **thiếu hẳn `pTk154`** (gửi 5/6) — cùng loại bug
với `AsGLRptTH01` (task 144).

### 🔑 Phát hiện phụ: alias cùng slug

Audit lần đầu báo **nhầm** `glrptnkc05`, `glrptth01`, `glrptnkc07` vì slug trùng
giữa nhiều module (vd `Po\Rpt\Glrptnkc05` alias `extends Gl\Rpt\Glrptnkc05`).
Phải **gộp property của tất cả class cùng slug + class cha**.

### Script kiểm tra

```php
// /tmp/r30_bindaudit3.php (chạy trong container)
// 1. map slug (lowercase) -> các component file
// 2. gộp public property của tất cả + extends + AbstractReport
// 3. đọc wire:model="X" trong filter view
// 4. property X không có -> báo
```

### Kế hoạch nếu Sếp duyệt

| Bước | Việc | Ước lượng |
|---|---|---|
| 1 | Sửa ~12 property thiếu (khai báo + payload + view) | 12 file |
| 2 | Sửa ~3 tên property sai | 3 file |
| 3 | Bỏ 2 `pSysMsg` (không phải input) | 2 view |
| 4 | Mỗi nhóm verify browser thật | 3-4 lượt |

## Điều kiện mở khoá

1. Sếp xác nhận sửa các filter còn lại (12+3+2).
2. Mỗi filter = 1 PR nhỏ hoặc gộp nhóm theo module.

## Ghi chú

- Bug này **im lặng** — không 500, không errorMessage; verify browser vẫn thấy
  trang 200 + dữ liệu, chỉ là ô lọc **không có tác dụng**.
- `pSysMsg1`/`pSysMsg2` là message SP (`'#...'`), không nên là input.
