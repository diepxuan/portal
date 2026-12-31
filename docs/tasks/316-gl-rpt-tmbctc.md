# Task 316: GLRptTMBCTC

## Nhom: GL (So cai tong hop)

## Muc tieu
Chuyen doi module TMBCTC (Bao cao ton kho cuoi ky) tu .NET sang PHP Laravel.

## Chi tiet
- **DLL:** GLRptTMBCTC.dll
- **Assembly Title:** Bao cao ton kho cuoi ky
- **Version:** 1.0.0.0
- **Namespace:** `AsiaErp.UserInterface`
- **Company:** Asia Software Development JSC
- **Ma_ct:** GL

## Cau truc du lieu

### Bang tham chieu

| Bang | Mo ta | Relationship |
|------|-------|---------------|
| DMKHO | Danh muc kho | Lookup qd_cdkt |

### Parameters

| Parameter | Mo ta |
|-----------|-------|
| CompanyID | Ma cong ty |
| qd_cdkt | Quyet dinh cong dung |
| ngay1, ngay2 | Ngay bat dau/ket thuc |

---

## Form classes

### 1. frmGLRptTMBCTC
- **Ke thua:** frmReport
- **Chuc nang:** Bao cao ton kho cuoi ky

### Controls

| Control | Type | Mo ta |
|---------|------|-------|
| txtQd_cdkt | AsTextBox | Quyet dinh cong dung (Lookup) |
| cboKyBc | ComboBox | Chon ky bao cao |
| txtNgay1, txtNgay2 | AsMaskedTextBox | Ngay bat dau/ket thuc |
| cboMau_bc | ComboBox | Chon mau bao cao |
| cmdOk, cmdCancel, cmdExcel | Button | Nut dieu khien |

---

## Stored Procedures

| SP Name | Mo ta |
|---------|-------|
| SP_GL_RPT_TMBCTC_GET | Lay du lieu ton kho cuoi ky |

### Parameters reference

```sql
EXEC SP_GL_RPT_TMBCTC_GET
    @pMa_cty VARCHAR(50),
    @pQd_cdkt VARCHAR(50) = NULL,
    @pNgay1 DATETIME,
    @pNgay2 DATETIME
```

---

## Business Logic

### Business Rules

1. **Bao cao ton kho**: Hien thi ton kho cuoi ky theo ky
2. **Hai che do**: Crystal Report hoac Grid view

---

## Mapping PHP

### 1. Report Service

```php
// diepxuan/laravel-simba/src/Services/GL/TMBCTCService.php
namespace Diepxuan\Simba\Services\GL;

class TMBCTCService
{
    public function getReport(array $params): array;
}
```

### 2. Livewire Component

```php
// diepxuan/laravel-catalog/src/Http/Livewire/GL/Baocao/Tmbctc.php
namespace Diepxuan\Catalog\Http\Livewire\GL\Baocao;

class Tmbctc extends Component
{
    const MA_CT = 'GL';

    public ?string $qd_cdkt = null;
    public ?Carbon $ngay1 = null;
    public ?Carbon $ngay2 = null;
}
```

### 3. Views

```
resources/views/catalog/gl/baocao/
├── tmbctc.blade.php
└── _tmbctc-form.blade.php
```

### 4. Routes

```php
Route::get('/catalog/gl/baocao/tmbctc', [Tmbctc::class, 'render'])
    ->name('catalog.gl.baocao.tmbctc');
```

---

## Dependencies

| Loai | Package | File | Ghi chu |
|------|---------|------|---------|
| Service | laravel-simba | TMBCTCService.php | Chinh |
| Component | laravel-catalog | Tmbctc.php | Livewire |
| Lookup | laravel-simba | DMKHO.php | Kho |

---

## Progress Checklist

- [ ] Phan tich yeu cau & review DLL
- [ ] Tao Report Service
- [ ] Tao Livewire Component
- [ ] Tao Views
- [ ] Them Routes
- [ ] Test bao cao
- [ ] Test Crystal/Grid
- [ ] Test export Excel
- [ ] Integration test
---
## Audit Status
- **Ngày audit:** 2026-05-10
- **Kết quả:** PENDING — spec đầy đủ, chưa implement

## Portal implementation status

- **Status:** DONE (2026-12-21) — component `Gl\Rpt\Glrpttmbctc` (route `gl.rpt.glrpttmbctc`), 32 mẫu, verify cty 002 = 110 dòng
- **API docs:** [api/482.md](../api/482.md) — READ-ONLY 32 mẫu (2026-12-12)
- **Route:** `gl.rpt.glrpttmbctc`


---

## Hoàn thiện 2026-12-21 — DONE

- **Component:** `Gl\Rpt\Glrpttmbctc` (`extends AbstractReport`), route
  `gl.rpt.glrpttmbctc`, menu `02.50.20`
- **32 mẫu** (sysReportInfo menuid 02.50.20) — mỗi mẫu 1 SP `asGLRptBCTCTM*`

### 🔑 Phát hiện: `pMau='200'` (không phải tên mẫu)

SP `asGLRptBCTCTM*` kiểm tra `GlBctcTm<Mau>` với:
```
WHERE ma_cty=@pMa_cty AND mau=@pMau AND ngay1=@pNgay1 AND ngay2=@pNgay2
```
- Giá trị `mau` **thật** trong `GlMauBctcTm*` = **`'200'`** (cho cả 32 mẫu)
- Với `pMau='VII'`/`'X'`/`'15'` → **0 dòng**
- Với `pMau='200'` + **cty 002** → **32/32 mẫu có dữ liệu**

| Mẫu | SP | cty 002 (`mau=200`) |
|---|---|---:|
| I | `asGLRptBCTCTMI` | 51 |
| IX | `asGLRptBCTCTMIX` | 8 |
| VI18 | `asGLRptBCTCTMVI18` | 34 |
| VI25a | `asGLRptBCTCTMVI25A` | 15 (40 cột) |
| VII | `asGLRptBCTCTMVII` | **110** |
| VIII | `asGLRptBCTCTMVIII` | 20 |
| X | `asGLRptBCTCTM` | 1 (4 cột) |

### Bằng chứng verify browser thật (2026-12-21, cty 002)

```
/hethong/company → selectCompany('002')
/simba/gl/rpt/glrpttmbctc → HTTP 200
component catalog::gl.rpt.glrpttmbctc
mẫu VII + kỳ 2016 → click "Thực hiện" → 110 dòng / 6 cột
dòng đầu: 100 | 1.Tổng doanh thu bán hàng và cung cấp dịch vụ
```

### 🐛 Bug đã sửa: `spClass()` phải trả **FQCN**

Ban đầu `MAU_SP` ghi tên SP ngắn (`asGLRptBCTCTMVII`) → `AbstractReport` báo
`Class "asGLRptBCTCTMVII" not found`. Sửa thành
`\Diepxuan\Simba\StoredProcedures\AsGLRptBCTCTMVII::class`.

⚠️ Casing class khác nhau: `AsGLRptBCTCTmVI15c`, `AsGLRptBCTCTMVI25a`,
`AsGLRptBctcTmVI211`... (không phải đồng nhất).

### Ghi chú

- 32 mẫu + 1 AI báo cáo khác — component chọn SP động theo `pMa_mau`.
- `pMa_mau` (tên mẫu) vs `pMauValue` (`'200'`) — 2 field riêng.
- View filter có dropdown 32 mẫu + 2 ngày.

---

## Rà soát ảnh SimbaERP + sửa UI (2026-12-27) — task 316

### Ảnh đối chiếu

`simba-docs/images/asia/gl/reports/glrpttmbctc-thuyet-minh-bctc-{loc,xac-nhan}.webp`.

### Form gốc (ảnh) — 3 field

| # | Nhãn ảnh | Default | Ghi chú |
|---:|---|---|---|
| 1 | **Báo cáo** | "X.Thuyết minh báo cáo tài chính" | combo 32 mẫu |
| 2 | **Tiêu đề** | "THUYẾT MINH BÁO CÁO TÀI CHÍNH" | `txtTieu_De` |
| 3 | **Kỳ báo cáo** | 01/01→31/01/2026 | tháng + cặp ngày |

+ nút **Lưu số liệu** (lưu trữ) + **Tính lại** (tính lại số liệu) + "X.Thuyết minh
báo cáo tài chính" combo ở góc phải trên.

### 🔑 2 BUG ĐÃ SỬA

| # | Bug | Chi tiết |
|---:|---|---|
| 1 | **Thiếu Tiêu đề** | thêm `pTieu_de` = "THUYẾT MINH BÁO CÁO TÀI CHÍNH" |
| 2 | Nhãn **"Mẫu báo cáo"** + nhóm "Mẫu thuyết minh" | ảnh ghi **"Báo cáo"** → đổi nhãn; **Từ ngày/Đến ngày** → **"Kỳ báo cáo"** |

+ thêm default `pNgay1`/`pNgay2` (đầu/cuối tháng), `submit()` cap 300 dòng.

### Ghi chú: SP động theo mẫu (32 SP)

`MAU_SP` map 32 mẫu → SP `asGLRptBCTCTM*`; `pMau` phải = `'200'`
(giá trị `mau` trong `GlMauBctcTm*`), không phải tên mẫu.

### Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/gl/rpt/glrpttmbctc → 200
component catalog::gl.rpt.glrpttmbctc
labels: Báo cáo | Tiêu đề | Kỳ báo cáo
default: pMa_mau=VII, pNgay1=2026-12-01
submit → "110 dòng dữ liệu", errorMessage=null
```
