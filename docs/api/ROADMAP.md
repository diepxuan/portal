# API Roadmap — Danh sách endpoint cần xây dựng

> Danh sách endpoint cho app mobile, dựa trên các màn hình Portal đã port.
>
> Cập nhật: 2026-11-28

---

## Nguyên tắc đặt tên

- **Tiếng Việt không dấu, kebab-case** — theo nghiệp vụ SimbaERP, không theo REST thuần tiếng Anh.
- Mỗi resource map 1-1 với bảng/SP trong `simba-docs`, không tự đặt tên mới.
- Ví dụ đúng: `doi-tuong` (không phải `customers`), `vat-tu` (không phải `products`), `hoa-don-ban` (không phải `invoices`).

---

## Phase 0 — Nền tảng (bắt buộc)

| # | Method | Endpoint | Mô tả | Nguồn |
|---|---|---|---|---|
| 0.1 | POST | `/api/v1/auth/token` | Cấp access token | `SysUserInfo` |
| 0.2 | POST | `/api/v1/auth/revoke` | Thu hồi token hiện tại | Sanctum |
| 0.3 | GET | `/api/v1/me` | Thông tin user đang đăng nhập | `SysUserInfo` |
| 0.4 | GET | `/api/v1/me/cong-ty` | Công ty đang chọn | `SysCompany` |
| 0.5 | POST | `/api/v1/me/cong-ty/{ma_cty}` | Đổi công ty | `CatalogService` |
| 0.6 | GET | `/api/v1/me/nam-lam-viec` | Năm làm việc hiện tại | `SiChangeFY` |
| 0.7 | POST | `/api/v1/me/nam-lam-viec/{nam}` | Đổi năm làm việc | `SiChangeFY` |

---

## Phase 1 — Danh mục (master data)

### 1.1. Đối tượng (`ArDmKh` — dùng chung KH/NCC/NV)

| # | Method | Endpoint | Mô tả |
|---|---|---|---|
| 1.1.1 | GET | `/api/v1/doi-tuong?module=ar\|ap\|ca&search=` | Danh sách (lọc theo cờ `iskh/isncc/isnv`) |
| 1.1.2 | GET | `/api/v1/doi-tuong/{ma_kh}` | Chi tiết — **khớp chính xác**, không prefix |
| 1.1.3 | POST | `/api/v1/doi-tuong` | Tạo mới |
| 1.1.4 | PUT | `/api/v1/doi-tuong/{ma_kh}` | Cập nhật |
| 1.1.5 | DELETE | `/api/v1/doi-tuong/{ma_kh}` | Xóa (tên method `deleteDoiTuong`) |

**Lưu ý bắt buộc** (từ bài học thực tế):
- `AsARGetDMKH` nhận `pMa_kh` là **prefix search** → API chi tiết phải lọc `ma_kh === $maKh` chính xác, không lấy `first()`.
- Payload phải gửi đủ **35 cột NOT NULL** của `ArDmKh` (xem `PROJECT_CONVENTIONS §9`).
- Cờ `iskh`/`isncc`/`isnv` **lấy từ client**, không hardcode.

### 1.2. Vật tư (`InDmVt`)

| # | Method | Endpoint | Nguồn SP |
|---|---|---|---|
| 1.2.1 | GET | `/api/v1/vat-tu?search=` | `AsINGetDMVT` |
| 1.2.2 | GET | `/api/v1/vat-tu/{ma_vt}` | `AsINGetDMVT` |
| 1.2.3 | POST | `/api/v1/vat-tu` | `asINInsDMVT` (nếu có) |
| 1.2.4 | PUT | `/api/v1/vat-tu/{ma_vt}` | `asINUpdDMVT` (nếu có) |

### 1.3. Kho (`InDmKho`)

| # | Method | Endpoint | Nguồn SP |
|---|---|---|---|
| 1.3.1 | GET | `/api/v1/kho` | `AsINGetDMKHO` |
| 1.3.2 | GET | `/api/v1/kho/{ma_kho}` | `AsINGetDMKHO` |

### 1.4. Tài khoản (`GlDmTk`)

| # | Method | Endpoint | Nguồn SP |
|---|---|---|---|
| 1.4.1 | GET | `/api/v1/tai-khoan?tk_cn=` | `asGLGetDMTK` |
| 1.4.2 | GET | `/api/v1/tai-khoan/{tk}` | `asGLGetDMTK` |

### 1.5. Danh mục phụ trợ

| # | Method | Endpoint | Nguồn |
|---|---|---|---|
| 1.5.1 | GET | `/api/v1/ngoai-te` | `AsSIGetDMNT` |
| 1.5.2 | GET | `/api/v1/hinh-thuc-thanh-toan?module=so\|po` | `AsGetDMHTTT` |
| 1.5.3 | GET | `/api/v1/nhom-khach-hang` | `ArDmNhoKh` |
| 1.5.4 | GET | `/api/v1/phan-loai-khach-hang` | `ArDmPlkh` |
| 1.5.5 | GET | `/api/v1/nhom-vat-tu` | `InDmNhoMvt` |
| 1.5.6 | GET | `/api/v1/phan-loai-vat-tu` | `InDmPlvt` |
| 1.5.7 | GET | `/api/v1/lo` | `InDmLo` |
| 1.5.8 | GET | `/api/v1/bo-phan` | `SiDmBp` |

---

## Phase 2 — Chứng từ (transaction)

### 2.1. Hóa đơn bán hàng (SO3 — `SoPh3` + `SoCt3`)

| # | Method | Endpoint | Nguồn SP |
|---|---|---|---|
| 2.1.1 | GET | `/api/v1/hoa-don-ban?ngay_ct_tu=&ngay_ct_den=&ma_kh=` | `asSoFilt3` |
| 2.1.2 | GET | `/api/v1/hoa-don-ban/{stt_rec}` | `asSOGetPH3` + `asSOGetCT3` |
| 2.1.3 | POST | `/api/v1/hoa-don-ban` | `asSOInsPH3` + `asSOInsCT3` |
| 2.1.4 | PUT | `/api/v1/hoa-don-ban/{stt_rec}` | `asSOUpdPH3` + `asSODelCT3`/`asSOInsCT3` |
| 2.1.5 | DELETE | `/api/v1/hoa-don-ban/{stt_rec}` | `asSODelPH3` |

**Bắt buộc:** `KhoaSo` guard cho cả POST/PUT/DELETE (`ngay_ct > ngay_ks`).

### 2.2. Hóa đơn mua hàng (PO3 — `PoPh3` + `PoCt3`)

| # | Method | Endpoint | Nguồn SP |
|---|---|---|---|
| 2.2.1 | GET | `/api/v1/hoa-don-mua?ngay_ct_tu=&ngay_ct_den=` | `asPOFilt3` |
| 2.2.2 | GET | `/api/v1/hoa-don-mua/{stt_rec}` | `asPOGetPH3` + `asPOGetCT3` |
| 2.2.3 | POST | `/api/v1/hoa-don-mua` | SP save gộp của PO3 |
| 2.2.4 | PUT | `/api/v1/hoa-don-mua/{stt_rec}` | SP save gộp của PO3 |
| 2.2.5 | DELETE | `/api/v1/hoa-don-mua/{stt_rec}` | `AsPODeletePO3` |

### 2.3. Phiếu thu / Phiếu chi (CA1 / CA2)

| # | Method | Endpoint | Nguồn |
|---|---|---|---|
| 2.3.1 | GET | `/api/v1/phieu-thu` | `Ca\Vch\Phieuthu` |
| 2.3.2 | GET | `/api/v1/phieu-thu/{stt_rec}` | |
| 2.3.3 | POST | `/api/v1/phieu-thu` | |
| 2.3.4 | GET | `/api/v1/phieu-chi` | `Ca\Vch\Phieuchi` |
| 2.3.5 | GET | `/api/v1/phieu-chi/{stt_rec}` | |
| 2.3.6 | POST | `/api/v1/phieu-chi` | |

---

## Phase 3 — Báo cáo

| # | Method | Endpoint | Nguồn SP | Màn hình web |
|---|---|---|---|---|
| 3.1 | GET | `/api/v1/bao-cao/bang-ke-ban-hang?ngay1=&ngay2=` | `asSORptBK01` | `So\Rpt\Sorptbk01` |
| 3.2 | GET | `/api/v1/bao-cao/cong-no-khach-hang?ma_kh=&ngay1=&ngay2=` | `asARRptBCCN01` | `So\Rpt\Arrptbccn01` |
| 3.3 | GET | `/api/v1/bao-cao/cong-no-nha-cung-cap?ma_kh=&ngay1=&ngay2=` | `asARRptBCCN01SL` | `Po\Rpt\Arrptbccn01Sl` |
| 3.4 | GET | `/api/v1/bao-cao/ton-kho?ngay=&ma_kho=` | `asINRptCD02` | `In\Rpt\Inrptcd02` |
| 3.5 | GET | `/api/v1/bao-cao/nhat-ky-chung?ngay1=&ngay2=` | `asGLRptNKC*` | `Gl\Rpt\*` |

---

## Phase 4 — Tiện ích / hệ thống

| # | Method | Endpoint | Mô tả |
|---|---|---|---|
| 4.1 | GET | `/api/v1/khoa-so` | Ngày khóa sổ hiện tại |
| 4.2 | GET | `/api/v1/menu` | Menu theo quyền user (cho app render sidebar) |
| 4.3 | GET | `/api/v1/thong-bao` | Thông báo (nếu có) |
| 4.4 | POST | `/api/v1/hoa-don-ban/{id}/post-gl` | Post GL (kiểm tra khóa sổ) |

---

## Tổng hợp số endpoint

| Phase | Số endpoint | Ưu tiên |
|---|---:|---|
| Phase 0 — Nền tảng | 7 | **P1** |
| Phase 1 — Danh mục | 22 | **P2** |
| Phase 2 — Chứng từ | 16 | **P3** |
| Phase 3 — Báo cáo | 5 | **P4** |
| Phase 4 — Tiện ích | 4 | **P5** |
| **Tổng** | **54** | |

---

## Mapping nguồn dữ liệu

Mọi endpoint phải lấy dữ liệu qua **Stored Procedure wrapper** có sẵn, không query trực tiếp:

```
Endpoint → Action/Query → SP wrapper (StoredProcedures/) → SQL Server
```

| Không được làm | Phải làm |
|---|---|
| `ArDmKh::where(...)->get()` trong API controller | `AsARGetDMKH::call([...])` trong Query class |
| Tự viết SQL | Dùng SP đã có trong `simba-docs` |
| Trả raw row SP ra JSON | Map qua Resource, ẩn tên cột SQL |

Lý do: **AGENTS.md §2** — ưu tiên SP gốc, Eloquent chỉ fallback khi không có SP phù hợp.

---

## Liên quan

- [`README.md`](README.md) — kiến trúc tổng thể
- [`ENDPOINTS.md`](ENDPOINTS.md) — hiện trạng API
- [`AUTH.md`](AUTH.md) — thiết kế auth cho app
- [`EXPO.md`](EXPO.md) — tích hợp Expo (React Native)
- `simba-docs/procedures/` — danh sách SP gốc
