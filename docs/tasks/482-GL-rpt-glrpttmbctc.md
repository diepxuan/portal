# Task 482: GL — Thuyết minh báo cáo tài chính (GLRptTMBCTC)

## Nhóm: GL

## Mục tiêu
Port màn hình **Thuyết minh báo cáo tài chính** (menu `02.50.20`, DLL
`GLRptTMBCTC`) — 32 mẫu báo cáo từ SimbaERP .NET sang Portal.

## Trạng thái

- **Status:** DONE (2026-12-21) — component `Gl\Rpt\Glrpttmbctc` (route `gl.rpt.glrpttmbctc`)
- **API docs:** [api/482.md](../api/482.md) — READ-ONLY 32 mẫu (2026-12-12)
- **DLL:** `GLRptTMBCTC.dll`
- **SP:** 32 SP `asGLRptBCTCTM*` (theo mẫu)

## Menu (1 menu active)

| Menu | Route | Tên |
|---|---|---|
| `02.50.20` | `gl.rpt.glrpttmbctc` | Thuyết minh báo cáo tài chính |

## 🔑 Phát hiện: `pMau='200'`

| pMau | Kết quả |
|---|---|
| `'VII'`, `'X'`, `'15'`, `'VI18'` | **0 dòng** (mọi cty) |
| **`'200'`** | **32/32 mẫu có dữ liệu (cty 002)** |

Giá trị `mau` thật trong `GlMauBctcTm*` = `'200'` cho cả 32 mẫu.

### 32 mẫu + số dòng (cty 002, `pMau='200'`, kỳ 2016)

| Mẫu | SP | Dòng | Cột |
|---|---|---:|---:|
| I | `asGLRptBCTCTMI` | 51 | 12 |
| IX | `asGLRptBCTCTMIX` | 8 | 12 |
| VI01 | `asGLRptBCTCTMVI01` | 5 | 16 |
| VI02a | `asGLRptBCTCTMVI02a` | 8 | 20 |
| VI02B | `asGLRptBCTCTMVI02B` | 9 | 18 |
| VI02c | `asGLRptBCTCTMVI02c` | 4 | 20 |
| VI03 | `asGLRptBCTCTMVI03` | 6 | 16 |
| VI04 | `asGLRptBCTCTMVI04` | 11 | 18 |
| VI05 | `asGLRptBCTCTMVI05` | 5 | 18 |
| VI06 | `asGLRptBCTCTMVI06` | 5 | 20 |
| VI0708 | `asGLRptBCTCTMVI0708` | 14 | 18 |
| VI08b | `asGLRptBCTCTMVI08b` | 4 | 16 |
| VI09 | `asGLRptBCTCTMVI09` | 20 | 27 |
| VI10 | `asGLRptBCTCTMVI10` | 19 | 29 |
| VI11 | `asGLRptBCTCTMVI11` | 20 | 29 |
| VI12 | `asGLRptBCTCTMVI12` | 15 | 18 |
| VI13 | `asGLRptBCTCTMVI13` | 15 | 16 |
| VI15A | `asGLRptBCTCTMVI15a` | 2 | 20 |
| VI15c | `asGLRptBCTCTMVI15C` | 3 | 22 |
| VI15D | `asGLRptBCTCTMVI15D` | 5 | 18 |
| VI16 | `asGLRptBCTCTMVI16` | 12 | 18 |
| VI17 | `asGLRptBCTCTMVI17` | 5 | 18 |
| VI18 | `asGLRptBCTCTMVI18` | 34 | 16 |
| VI211 | `asGLRptBCTCTMVI211` | 8 | 20 |
| VI212 | `asGLRptBCTCTMVI212` | 35 | 12 |
| VI23 | `asGLRptBCTCTMVI23` | 20 | 16 |
| VI25a | `asGLRptBCTCTMVI25A` | 15 | 40 |
| VI25b | `asGLRptBCTCTMVI25b` | 36 | 16 |
| VI29B | `asGLRptBCTCTMVI29b` | 8 | 12 |
| VII | `asGLRptBCTCTMVII` | **110** | 17 |
| VIII | `asGLRptBCTCTMVIII` | 20 | 17 |
| X | `asGLRptBCTCTM` | 1 | 4 |

## Việc đã làm

1. `Gl\Rpt\Glrpttmbctc` (`extends AbstractReport`) — chọn SP động theo
   `pMa_mau`, gửi `pMau='200'`
2. View `gl/rpt/glrpttmbctc.blade.php` + filter `gl/rpt/filters/glrpttmbctc.blade.php`
   (dropdown 32 mẫu + 2 ngày)

## Bằng chứng verify browser thật (2026-12-21, cty 002)

```
/hethong/company → selectCompany('002')
/simba/gl/rpt/glrpttmbctc → HTTP 200
component catalog::gl.rpt.glrpttmbctc
mẫu VII + kỳ 2016 → click "Thực hiện" → 110 dòng / 6 cột
dòng đầu: 100 | 1.Tổng doanh thu bán hàng và cung cấp dịch vụ
```

### 🐛 Bug đã sửa

`spClass()` ban đầu trả tên SP ngắn (`asGLRptBCTCTMVII`) → lỗi
`Class "asGLRptBCTCTMVII" not found`. Sửa thành
`\Diepxuan\Simba\StoredProcedures\AsGLRptBCTCTMVII::class`.

**Casing class không đồng nhất:** `AsGLRptBCTCTmVI15c`, `AsGLRptBCTCTMVI25a`,
`AsGLRptBctcTmVI211`...

## Ghi chú

- 2 field: `pMa_mau` (tên mẫu hiển thị) + `pMauValue` (`'200'`).
- Task 316 (`GLRptTMBCTC`) cùng DLL — cập nhật DONE cùng ngày.
- `GlBctcTm*` rỗng (chỉ lưu dữ liệu người dùng đã sửa); `GlMauBctcTm*` = mẫu.
