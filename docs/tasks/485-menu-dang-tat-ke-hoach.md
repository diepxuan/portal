# Task 485: Kế hoạch 12 menu `active=0` **có dữ liệu** (ưu tiên nếu Sếp bật)

## Nhóm: nhiều module (SO / PO / GL / SI / IN / MM / CA)

## Mục tiêu
Trong 243 menu `active=0` (11 task 384–394), rà **bảng dữ liệu thật** để chỉ ra
những menu **có dữ liệu sẵn** → nếu Sếp bật `active=1` thì làm được ngay.

## Trạng thái

- **Status:** PENDING — **chờ Sếp quyết định** bật `active=1`
- **Phát hiện:** 2026-12-21, quét 243 menu `active=0` đối chiếu bảng dữ liệu

## Kết quả quét: 12/243 menu có dữ liệu

| # | menuid | Tên menu | Module | DLL | Bảng | Dữ liệu |
|---:|---|---|---|---|---|---|
| 1 | `06.10.43` | Số dư đầu kỳ các hóa đơn phải thu | SO | ARTT | `ArTt` | 001=85.128 · 002=2 |
| 2 | `06.90.53` | Khai báo màn hình chứng từ | SO | SIDMCT | `SiDmCt` | 001=51 · 002=51 |
| 3 | `10.10.47` | Số dư đầu kỳ các hóa đơn phải trả | PO | APTT | `ApTt` | 001=4.368 · 002=3 |
| 4 | `10.90.83` | Khai báo màn hình chứng từ | PO | SIDMCT | `SiDmCt` | 001=51 · 002=51 |
| 5 | `02.90.11` | Khai báo bút toán phân bổ tự động | GL | CODMPB | `CoDmPb` | **002=2** |
| 6 | `02.90.14` | Khai báo màn hình chứng từ | GL | SIDMCT | `SiDmCt` | 001=51 · 002=51 |
| 7 | `90.10.14` | Danh mục nhóm hợp đồng | SI | SIDMNHHD | `SiDmNhHd` | **002=4** |
| 8 | `14.90.32` | Dạng nhập xuất | IN | SIDMHTTT | `SiDmHttt` | 001=31 · 002=26 |
| 9 | `14.90.41` | Khai báo màn hình chứng từ | IN | SIDMCT | `SiDmCt` | 001=51 · 002=51 |
| 10 | `16.90.08` | Sản phẩm | MM | CODMSPCT | `CoDmSpct` | 001=19 · 002=5 |
| 11 | `16.90.11` | Định mức sản phẩm | MM | CODMBOMCT | `CoDmBomCt` | 001=22 · 002=3 |
| 12 | `04.90.14` | Khai báo màn hình chứng từ | CA | SIDMCT | `SiDmCt` | 001=51 · 002=51 |

### Phân loại 12 menu

| Nhóm | Số menu | Ghi chú |
|---|---:|---|
| **SIDMCT** (Khai báo màn hình CT) | 5 | SO/PO/GL/IN/CA — **cùng bảng `SiDmCt`**, component `Si\Vch\Sidmct` đã có (task 477) |
| **SIDMNHHD** (Nhóm hợp đồng) | 1 | `Si\Vch\Sidmnhhd` đã có (task 084) — cty 002 = 4 dòng |
| **CODMPB** (Bút toán phân bổ) | 1 | `Co\Dict\Codmpb` đã có (task 462) — cty 002 = 2 dòng |
| **CODMSPCT** (Sản phẩm) | 1 | `Co\Dict\Codmspct` đã có (task 469) — 19 dòng |
| **CODMBOMCT** (Định mức SP) | 1 | `Co\Dict\Codmbom` đã có (task 166) |
| **SIDMHTTT** (Dạng nhập xuất) | 1 | chưa có component — `SiDmHttt` 31 dòng |
| **ARTT / APTT** (Số dư đầu kỳ HĐ) | 2 | chưa có component — 85.128 / 4.368 dòng |

→ **9/12 menu đã có component sẵn** (chỉ cần bật `active=1` là route tự sinh).
Chỉ **3 menu cần code mới**: `14.90.32` (SIDMHTTT), `06.10.43` (ARTT), `10.10.47` (APTT).

## Kế hoạch nếu Sếp bật

| Bước | Việc | Ước lượng |
|---|---|---|
| 1 | Sếp xác nhận menu cần dùng | — |
| 2 | Bật `active=1` trong `sysMenu` (SimbaERP gốc) | 1 lệnh SQL |
| 3 | Refresh cache `SimbaMetadataService` | 1 lệnh |
| 4 | Route tự sinh theo convention (không cần code) cho 9 menu đã có component | 0 |
| 5 | Viết component cho 3 menu còn lại (SIDMHTTT, ARTT, APTT) | 3 task |
| 6 | Verify browser thật cho từng menu | 12 lần |

## 231 menu `active=0` **không có dữ liệu**

- Bảng **không tồn tại** (204 menu)
- Bảng **rỗng** (30 menu)
- Không có DLL/không xác định (phần còn lại)

→ Nếu Sếp bật cũng **không verify được** (0 dòng).

## Điều kiện mở khoá

1. Sếp xác nhận **menu nào cần dùng** (trong 12 menu trên).
2. Bật `active=1` trên SimbaERP gốc (`sysMenu`, không sửa qua Portal).
3. Refresh cache metadata.
4. Làm + verify browser thật + cập nhật task doc tương ứng (384–394).

## Ghi chú

- Task 384–394 (11 task) đã ghi rõ: phải **xác nhận với Sếp** trước khi dựng
  màn hình; chấm đỏ trong sidebar không phải lỗi Portal.
- `SiDmCt` là bảng lớn nhất trong nhóm (51 dòng × 2 cty) — 5 menu SIDMCT.
- 2 menu ARTT/APTT liên quan "Số dư đầu kỳ hóa đơn" — có thể dùng chung logic.
