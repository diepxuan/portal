# Task 480: IN — Tính giá (3 menu, SP ghi)

## Nhóm: IN

## Mục tiêu
Port 3 màn hình **Tính giá** từ SimbaERP .NET sang Portal (SP ghi — display-only):

| Menu | Route | SP (`sysCalcInfo`) | Mô tả |
|---|---|---|---|
| `14.10.26` | `in.vch.incalgiatb` | `asINCalGiaTB` | Tính giá trung bình tháng |
| `14.10.29` | `in.vch.incalgiabqdd` | `asINCalGiabqdd` | Tính giá bình quân di động |
| `14.10.32` | `in.vch.incalgiantxt` | `asInCalGiaFIFO` | Tính giá nhập trước xuất trước |

## Trạng thái

- **Status:** DONE (2026-12-21) — component `In\Vch\Incalcgias` + 3 alias
- **API docs:** [api/480.md](../api/480.md) — READ-ONLY metadata (2026-12-12)
- **Nguồn phát hiện:** `sysCalcInfo` (bảng map menuid → SP tính toán)

## Việc đã làm

1. `In\Vch\Incalcgias` — base component: gọi `asGetCalcInfo @pMenuID=?` để lấy
   metadata, hiển thị bảng thông tin (menu, SP, mô tả)
2. 3 alias: `Incalgiatb` (14.10.26), `Incalgiabqdd` (14.10.29),
   `Incalgiantxt` (14.10.32) — override `MENU_ID`
3. View `in/vch/incalcgias.blade.php` — bảng thông tin + cảnh báo SP ghi

## 🔑 Phát hiện: bảng `sysCalcInfo`

`sysCalcInfo` map `menuid` → `spname` + `rettype` + `description` + `par0..par9`
cho **19 màn hình tính toán**:

| menuid | SP | active | Mô tả |
|---|---|---|---|
| `02.10.20` | `asGLChuyenSdTk` | 1 | Chuyển số dư TK sang năm sau |
| `14.10.26` | `asINCalGiaTB` | 1 | Tính giá trung bình tháng |
| `14.10.29` | `asINCalGiabqdd` | 1 | Tính giá bình quân di động |
| `14.10.32` | `asInCalGiaFIFO` | 1 | Tính giá nhập trước xuất trước |
| `14.10.38` | `asINChuyenTonKho` | 1 | Chuyển tồn kho sang năm sau |
| `17.15.05` | `asCoCpCalDepreciation` | 1 | Phân bổ chi phí trả trước |
| `17.15.11` | `asCODelPostCp2GlCt` | 1 | Xoá phân bổ chi phí trả trước |
| `18.10.05` | `asCOCalcPb1` | 1 | Phân bổ chi phí lần 1 |
| `20.10.23` | `asFaCalDepreciation` | 1 | Tính khấu hao TSCĐ |
| `20.10.29` | `asFaDelDepreciation` | 1 | Xoá khấu hao TSCĐ |
| `20.10.35` | `asFAPost2GlCt` | 1 | Phân bổ khấu hao TSCĐ |
| `20.10.38` | `asFADelPostGlCt` | 1 | Xoá phân bổ khấu hao TSCĐ |
| `20.15.08` | `asFaCcCalDepreciation` | 1 | Phân bổ công cụ dụng cụ |
| `20.15.11` | `asFADelPostCc2GlCt` | 1 | Xoá phân bổ công cụ dụng cụ |
| `04.10.29` | `asProcessCalLaiKU` | 0 | Tính lãi khế ước |
| `06.10.46` | `asARRecalCustBalance` | 0 | Tính số dư tức thời KH |
| `10.10.50` | `asARRecalCustBalance` | 0 | Tính lại số dư NCC |

SP **asGetCalcInfo (pMenuID)** → trả 1 dòng metadata.

## Bằng chứng verify browser thật (2026-12-21)

| Route | component | dòng thông tin |
|---|---|---|
| `/simba/in/vch/incalgiatb` | `catalog::in.vch.incalgiatb` | `14.10.26 \| dbo.asINCalGiaTB \| Tính giá trung bình tháng` |
| `/simba/in/vch/incalgiabqdd` | `catalog::in.vch.incalgiabqdd` | `14.10.29 \| dbo.asINCalGiabqdd \| Tính giá bình quân di động` |
| `/simba/in/vch/incalgiantxt` | `catalog::in.vch.incalgiantxt` | `14.10.32 \| dbo.asInCalGiaFIFO \| Tính giá nhập trước xuất trước` |

Header: "Tính giá"

## ⚠️ SP GHI — không gọi

| SP | INSERT | UPDATE |
|---|---:|---:|
| `asINCalGiaTB` | 1 | 1 |
| `asINCalGiabqdd` | 0 | 22 |
| `asInCalGiaFIFO` | 4 | 34 |

→ Màn hình chỉ **hiển thị thông tin**, chưa gắn nút gọi (tránh ghi dữ liệu thật).

## Bug đã sửa: `self::MENU_ID` → `static::MENU_ID`

Khi dùng `self::MENU_ID` trong base component, tất cả alias đều hiển thị
`14.10.26` (hằng của class cha). Chuyển sang `static::MENU_ID` → mỗi route
hiển thị đúng menu của nó.

## Ghi chú

- Task 110 (`asINCalGiaBQDD`) và 113 (`asINCalGiaTB`) cập nhật DONE cùng ngày.
- Bảng `sysCalcInfo` còn nhiều màn hình tính toán khác — sẽ lần lượt làm.
