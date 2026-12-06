# API Roadmap — Mapping màn hình ↔ endpoint ↔ nguồn dữ liệu

> Rà soát toàn bộ mapping component → SP/Eloquent, đối chiếu với `sysMenu`.
>
> Cập nhật: 2026-11-29 · Phương pháp: dump runtime từ browser thật (`http://portal.diepxuan.corp/simba`), đối chiếu `simba-docs/data/sysMenu.md`

---

## 0. Phương pháp rà soát

Mapping dưới đây **không phải suy đoán** — lấy từ 3 nguồn đối chiếu chéo:

| Bước | Nguồn | Kết quả |
|---|---|---|
| 1 | Dump sidebar runtime: mỗi `<a title="route: name">` + menuid + chấm active | **493 route** có link |
| 2 | Resolve `route → component file` theo convention `{module}.{kind}.{slug}` → `{Module}/{Kind}/{PascalSlug}.php` | **89** component thật, **404** shell metadata |
| 3 | Parse `use Diepxuan\Simba\StoredProcedures\*` + quan hệ kế thừa trong component | **85** dùng SP, **4** dùng Eloquent |
| 4 | Đối chiếu menuid với `simba-docs/data/sysMenu.md` | **89/89 khớp**, **0 lệch** cờ `active` |

**Kiểm chứng chéo quan trọng:** cờ `active` trong sidebar khớp 100% với cột `active` trong `sysMenu` — xác nhận Portal đọc đúng dữ liệu gốc.

---

## 1. Tổng quan hiện trạng

### 1.1. Màn hình đã có component thật — 89

| Module | Số màn | dict | vch | rpt |
|---|---:|---:|---:|---:|
| GL — Tổng hợp | 35 | 1 | 0 | 34 |
| SO — Bán hàng | 13 | 3 | 1 | 9 |
| IN — Tồn kho | 11 | 3 | 0 | 8 |
| CA — Tiền mặt/NH | 9 | 1 | 4 | 4 |
| PO — Mua hàng | 8 | 2 | 1 | 5 |
| FA — Tài sản | 7 | 0 | 0 | 7 |
| CO — Giá thành | 4 | 1 | 0 | 3 |
| SI — Hệ thống | 2 | 0 | 2 | 0 |
| **Tổng** | **89** | **11** | **8** | **70** |

### 1.2. Nguồn dữ liệu

| Nguồn | Số màn | Ghi chú |
|---|---:|---|
| **Stored Procedure** | **85** | Đúng AGENTS.md §2 — ưu tiên SP gốc |
| **Eloquent** | **4** | `gl.dict.gldmtk`, `ca.vch.cavchca1/2/3` — chưa có SP phù hợp |

### 1.3. Còn lại — 404 route chưa có component

| Module | Shell-only |
|---|---:|
| SO | 76 |
| PO | 66 |
| GL | 41 |
| HR | 38 |
| IN | 37 |
| CO | 37 |
| FA | 34 |
| SI | 25 |
| CA | 18 |
| SA | 18 |
| MM | 13 |
| System | 1 |
| **Tổng** | **404** |

Trong đó: **172 đang bật** (`active=1`), **232 đang tắt** (`active=0`).

---

## 2. Danh mục đã có component — 11 (ưu tiên cho **API Phase 1**, tức bước đọc dữ liệu)

> ⚠️ **Phân biệt thuật ngữ:** "API Phase 1" ở đây thuộc **lộ trình API**
> trong [`README.md`](README.md) §5 (Phase 0 nền tảng → **Phase 1 đọc** →
> Phase 2 ghi → Phase 3 offline sync). **Khác hoàn toàn** với **"Phase 1"
> của task board** (`docs/tasks/phase 1/`) — đó là giai đoạn *mở rộng chức
> năng Portal* sau khi port xong. Xem `docs/tasks/phase 1/_index.md`.

Đây là **nguồn thật** cho các endpoint danh mục. Cột "Nguồn" là những gì component **thực tế gọi**, không phải suy đoán.

| menuid | Route | Tên màn hình | Nguồn dữ liệu thực tế | Active |
|---|---|---|---|---|
| `02.90.02` | `gl.dict.gldmtk` | Tài khoản | **Eloquent** `GlDmTk` | 🟢 |
| `04.90.05` | `ca.dict.ardmkh` | Nhân viên | `AsARDelDMKH`, `AsARGetDMKH` | 🟢 |
| `06.90.02` | `so.dict.ardmkh` | Khách hàng | `AsARDelDMKH`, `AsARGetDMKH` | 🟢 |
| `06.90.11` | `so.dict.ardmplkh` | Phân loại khách hàng | `AsARDelDMPLKH`, `AsARGetDMPLKH` | 🟢 |
| `06.90.14` | `so.dict.ardmnhkh` | Nhóm khách hàng | `AsARGetDMNHKH` | 🔴 |
| `10.90.14` | `po.dict.podmcp` | Chi phí mua hàng | `AsPOGetDMCP` | 🟢 |
| `10.90.22` | `po.dict.ardmkh` | Nhà cung cấp | `AsARDelDMKH`, `AsARGetDMKH` | 🟢 |
| `14.90.02` | `in.dict.indmvt` | Hàng hóa, vật tư | `AsDoiMa`, `AsINGetDMBOM`, `AsINGetDMKHO`, `AsINGetDMNHVT`, `AsINGetDMVT`, `AsInGetDmLoaiGiaTon`, `AsInGetDmLoaiVt`, `ProcedureCaller` | 🟢 |
| `14.90.05` | `in.dict.indmnhvt` | Nhóm hàng hóa, vật tư | `AsINGetDMNHVT` | 🟢 |
| `14.90.14` | `in.dict.indmkho` | Kho hàng | `AsINGetDMKHO` | 🟢 |
| `18.90.11` | `co.dict.codmbom` | Định mức sản phẩm | `AsCOGetDMCoBomCT`, `AsCOGetDMCoBomPH` | 🟢 |

### 2.1. Đề xuất endpoint Phase 1 (chỉ dùng màn đã có)

| # | Endpoint | Component nguồn | Nguồn dữ liệu | Ghi chú |
|---|---|---|---|---|
| 1 | `GET /api/v1/doi-tuong?module=ar` | `so.dict.ardmkh` | `AsARGetDMKH` | Khách hàng (`pModuleId='AR'`) |
| 2 | `GET /api/v1/doi-tuong?module=ap` | `po.dict.ardmkh` | `AsARGetDMKH` | Nhà cung cấp (`pModuleId='AP'`) |
| 3 | `GET /api/v1/doi-tuong?module=ca` | `ca.dict.ardmkh` | `AsARGetDMKH` | Nhân viên (`pModuleId='CA'`) |
| 4 | `GET /api/v1/vat-tu` | `in.dict.indmvt` | `AsINGetDMVT` | 7 SP phụ (BOM, kho, nhóm, loại giá tồn…) |
| 5 | `GET /api/v1/kho` | `in.dict.indmkho` | `AsINGetDMKHO` | |
| 6 | `GET /api/v1/nhom-vat-tu` | `in.dict.indmnhvt` | `AsINGetDMNHVT` | |
| 7 | `GET /api/v1/phan-loai-khach-hang` | `so.dict.ardmplkh` | `AsARGetDMPLKH` | |
| 8 | `GET /api/v1/nhom-khach-hang` | `so.dict.ardmnhkh` | `AsARGetDMNHKH` | 🔴 active=0 — cần bật trước |
| 9 | `GET /api/v1/chi-phi-mua-hang` | `po.dict.podmcp` | `AsPOGetDMCP` | |
| 10 | `GET /api/v1/dinh-muc-san-pham` | `co.dict.codmbom` | `AsCOGetDMCoBomPH/CT` | |
| 11 | `GET /api/v1/tai-khoan` | `gl.dict.gldmtk` | **Eloquent** `GlDmTk` | ⚠️ Xem §2.2 |

### 2.2. Ca đặc biệt — `gl.dict.gldmtk` dùng Eloquent

Component web dùng `GlDmTkModel::all()`, **không** gọi `AsGLGetDMTK` dù wrapper SP có tồn tại.

**Khi làm API, phải chọn:**
- (a) Dùng `GlDmTkModel` giống web → API và web cùng nguồn, nhưng lệch AGENTS.md §2 (chưa ưu tiên SP)
- (b) Refactor cả web + API sang `AsGLGetDMTK` → đúng AGENTS.md §2, nhưng phải verify web không đổi hành vi

**Khuyến nghị: (b)** — đúng quy ước dự án, và làm trong task refactor riêng có verify.

Tương tự với 3 màn `ca.vch.cavchca1/2/3` dùng `GlCt` — nhưng đây là chứng từ, chưa cần cho Phase 1.

---

## 3. Chứng từ đã có component — 8

| menuid | Route | Tên màn hình | Nguồn dữ liệu thực tế | Active |
|---|---|---|---|---|
| `04.10.02` | `ca.vch.cavchca1` | Phiếu thu | **Eloquent** `GlCt` | 🟢 |
| `04.10.05` | `ca.vch.cavchca2` | Phiếu chi | **Eloquent** `GlCt` | 🟢 |
| `04.10.08` | `ca.vch.cavchca3` | Báo có | **Eloquent** `GlCt` | 🟢 |
| `04.10.11` | `ca.vch.cavchca4` | Báo nợ | `AsCADelPH2`, `AsProcessCT` | 🟢 |
| `06.10.08` | `so.vch.sovchso3` | Hoá đơn bán hàng | `AsSODelPH3`, `AsSOGetCT3`, `AsSoFilt3` | 🟢 |
| `10.10.14` | `po.vch.povchpo3` | Hoá đơn mua hàng trong nước | `AsPODeletePO3`, `AsPOFilt3` | 🟢 |
| `90.20.05` | `si.vch.sigroupinfo` | Quản lý nhóm người sử dụng | `AsGetGroupInfo`, `AsInsGroupInfo`, `AsSiDelGroupInfo`, `AsUpdGroupInfo` | 🟢 |
| `90.30.05` | `si.vch.smks` | Khoá số liệu | `AssiUpd_ks` | 🟢 |

**Ghi chú:** `ca.vch.cavchca1/2/3` dùng Eloquent `GlCt` — sẽ cần refactor sang SP khi làm API ghi chứng từ (Phase 2). `ca.vch.cavchca4` đã dùng SP (`AsCADelPH2`, `AsProcessCT`).

---

## 4. Báo cáo đã có component — 70

Phần lớn là báo cáo GL (34) + SO (9) + IN (8) + FA (7) + PO (5) + CA (4) + CO (3). Tất cả dùng SP (`As*Rpt*`).

Không ưu tiên cho app Phase 1 vì:
- Báo cáo trả bảng rộng, không phù hợp màn hình mobile
- App nên có màn danh sách + chi tiết trước, báo cáo sau (Phase 3)

Danh sách đầy đủ: xem `docs/api/_mapping-full.md` (bảng 89 màn).

---

## 5. Danh mục chưa port — 84 (tương lai)

Toàn bộ là shell metadata, chưa có component. Trong đó **38 đang bật** — có thể làm sau khi Phase 1 xong.

| menuid | Route | Tên | Active |
|---|---|---|---|
| `02.50.23` | `gl.dict.glmaubs01` | Khai báo công thức bảng cân đố | 🔴 |
| `02.50.26` | `gl.dict.glmaupl01` | Khai báo công thức bảng kết qu | 🔴 |
| `02.50.29` | `gl.dict.glmaucf01` | Khai báo công thức bảng lưu ch | 🔴 |
| `02.90.05` | `gl.dict.gldmkc` | Khai báo bút toán kết chuyển | 🟢 |
| `02.90.08` | `gl.dict.gldmdgtg` | Khai báo bút toán đánh giá tỷ  | 🔴 |
| `02.90.11` | `gl.dict.codmpb` | Khai báo bút toán phân bổ tự đ | 🔴 |
| `02.90.14` | `gl.dict.sidmct` | Khai báo màn hình chứng từ | 🔴 |
| `04.90.02` | `ca.dict.cadmku` | Khế ước | 🔴 |
| `04.90.08` | `ca.dict.sidmngh` | Ngân hàng | 🟢 |
| `04.90.14` | `ca.dict.sidmct` | Khai báo màn hình chứng từ | 🔴 |
| `06.90.05` | `so.dict.sodmhttt` | Thanh toán | 🟢 |
| `06.90.08` | `so.dict.sodmdktt` | Điều khoản thanh toán | 🔴 |
| `06.90.17` | `so.dict.sodmck` | Chiết khấu | 🔴 |
| `06.90.20` | `so.dict.sodmkm` | Khuyến mại | 🔴 |
| `06.90.23` | `so.dict.sodmtkm` | Hàng trả khuyến mại | 🔴 |
| `06.90.26` | `so.dict.sodmhhkm` | Hàng hóa khuyến mại | 🔴 |
| `06.90.29` | `so.dict.sodmgiaban` | Giá bán | 🟢 |
| `06.90.31` | `so.dict.sidmnhhd` | Nhóm hợp đồng | 🟢 |
| `06.90.32` | `so.dict.sidmhd` | Hợp đồng | 🟢 |
| `06.90.35` | `so.dict.sidmbp` | Bộ phận | 🟢 |
| `06.90.38` | `so.dict.sodmnvkd` | Nhân viên kinh doanh | 🟢 |
| `06.90.41` | `so.dict.sodmtd` | Các tuyến đường | 🔴 |
| `06.90.44` | `so.dict.sodmptvt` | Phương tiện vận tải | 🔴 |
| `06.90.47` | `so.dict.sodmdgvt` | Giá vận tải | 🔴 |
| `06.90.50` | `so.dict.sodmts` | Thuế suất | 🟢 |
| `06.90.53` | `so.dict.sidmct` | Khai báo màn hình chứng từ | 🔴 |
| `06.90.56` | `so.dict.sisysvars` | Khai báo tham số hệ thống | 🟢 |
| `10.90.02` | `po.dict.podmhttt` | Thanh toán | 🟢 |
| `10.90.05` | `po.dict.podmdktt` | Điều khoản thanh toán | 🔴 |
| `10.90.07` | `po.dict.sidmnhhd` | Nhóm hợp đồng | 🟢 |
| `10.90.08` | `po.dict.sidmhd` | Hợp đồng | 🟢 |
| `10.90.11` | `po.dict.sidmbp` | Bộ phận | 🟢 |
| `10.90.12` | `po.dict.podmgiamua` | Giá mua | 🟢 |
| `10.90.25` | `po.dict.ardmplkh` | Phân loại nhà cung cấp | 🟢 |
| `10.90.28` | `po.dict.ardmnhkh` | Phân nhóm nhà cung cấp | 🔴 |
| `10.90.80` | `po.dict.sisysvars` | Khai báo tham số hệ thống | 🟢 |
| `10.90.83` | `po.dict.sidmct` | Khai báo màn hình chứng từ | 🔴 |
| `14.90.08` | `in.dict.indmplvt` | Phân loại hàng hóa, vật tư | 🔴 |
| `14.90.11` | `in.dict.indmnhvat` | Nhóm hàng VAT | 🔴 |
| `14.90.17` | `in.dict.indmvitri` | Vị trí | 🔴 |

*(còn 44 mục — xem `docs/api/_mapping-full.md`)*

---

## 6. Thứ tự triển khai đề xuất

| Phase | Nội dung | Số endpoint | Điều kiện |
|---|---|---:|---|
| **0** | Nền tảng auth (Sanctum token) | 3 | ✅ **XONG** (PR #436) |
| **1** | Danh mục — chỉ màn đã có component | 11 | Cần xử lý ca `tai-khoan` (§2.2) |
| **2** | Chứng từ đọc | 8 | Cần refactor `cavchca1/2/3` sang SP |
| **3** | Báo cáo chọn lọc (tồn kho, công nợ) | 5 | Chọn báo cáo phù hợp mobile |
| **4** | Chứng từ ghi | ~6 | Cần `Actions/` + `KhoaSo` guard |

---

## 7. Việc cần làm trước Phase 1

| # | Việc | Lý do |
|---|---|---|
| 1 | Quyết định hướng xử lý `gl.dict.gldmtk` (§2.2) | Ảnh hưởng cách viết Query |
| 2 | Bật `so.dict.ardmnhkh` (`06.90.14`, active=0) nếu cần endpoint nhóm KH | Menu đang tắt trên SimbaERP |
| 3 | Tạo tầng `Queries/` + `Data/` + `Resources/V1/` | Tránh viết nghiệp vụ 2 lần cho web + app |

---

## 8. Quy ước đặt tên (nhắc lại)

- **Tiếng Việt không dấu, kebab-case**, bám nghiệp vụ SimbaERP
- Đúng: `doi-tuong`, `vat-tu`, `kho`, `nhom-vat-tu`, `hoa-don-ban`
- Sai: `products`, `categories`, `customers`, `invoices`
- Mỗi resource phải map 1-1 với bảng/SP trong `simba-docs`

---

## Liên quan

- [`README.md`](README.md) — kiến trúc tổng thể + logic song song
- [`ENDPOINTS.md`](ENDPOINTS.md) — hiện trạng API
- [`AUTH.md`](AUTH.md) — Sanctum token
- [`EXPO.md`](EXPO.md) — tích hợp Expo
- [`_mapping-full.md`](_mapping-full.md) — bảng đầy đủ 89 màn + 404 shell
