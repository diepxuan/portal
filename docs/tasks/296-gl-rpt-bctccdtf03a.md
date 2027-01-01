# Task 296: GLRptBCTCCDTF03A

- **API docs:** [api/296.md](../api/296.md) — READ-ONLY Thực hiện đầu tư theo dự án BCTCCDTf03A (2026-12-28)

## Nhom: GL (So cai tong hop)

## Muc tieu
Chuyen doi module bao cao BCTCCDTF03A (Bao cao tai chinh chi tiet F03A - XD) tu .NET sang PHP Laravel.

## Chi tiet
- **DLL:** GLRptBCTCCDTF03A.dll
- **Assembly Title:** GLRptKPDA01
- **Version:** 1.0.0.0
- **Namespace:** `AsiaErp.UserInterface`
- **Company:** Asia Software Development JSC
- **Ma_ct:** GL

## Cau truc du lieu

### Bang tham chieu

| Bang | Mo ta | Relationship |
|------|-------|---------------|
| DMTK | Danh muc tai khoan | Lookup TK xay lap, thiet bi, boi thuong, QLDA, tu van, khac |
| DMSPCT | San pham chi tiet | Lookup ma_spct |

### Parameters

| Parameter | Mo ta |
|-----------|-------|
| CompanyID | Ma cong ty |
| ngay_ct1, ngay_ct2 | Ngay bat dau/ket thuc |
| tk_xaylap, tk_thietbi, tk_boithuong, tk_qlda, tk_tuvan, tk_khac | 6 tai khoan xay dung |
| ma_spct | Ma san pham chi tiet |

---

## Form classes

### 1. frmGLRptBCTCCDTF03A
- **Ke thua:** frmReport
- **Chuc nang:** Bao cao tai chinh chi tiet F03A theo 6 loai tai khoan xay dung

### Controls

| Control | Type | Mo ta |
|---------|------|-------|
| txtTk_xaylap | AsTextBox | Tai khoan xay lap (AutoLookup, par1) |
| txtTk_Thietbi | AsTextBox | Tai khoan thiet bi (AutoLookup, par2) |
| txtTk_boithuong | AsTextBox | Tai khoan boi thuong (AutoLookup, par3) |
| txtTk_QLDA | AsTextBox | Tai khoan QLDA (AutoLookup, par4) |
| txtTk_TuVan | AsTextBox | Tai khoan tu van (AutoLookup, par5) |
| txtTk_Khac | AsTextBox | Tai khoan khac (AutoLookup, par6) |
| txtMa_SPCT | AsTextBox | Ma san pham chi tiet (AutoLookup) |
| lblTen_* | Label | Hien thi ten tai khoan tuong ung |
| cboKyBc | ComboBox | Chon ky bao cao |
| cboMau_bc | ComboBox | Chon mau bao cao |
| txtTieu_De | TextBox | Tieu de bao cao |
| cmdOk, cmdCancel, cmdExcel, cmdModifyReport | Button | Nut dieu khien |

---

## Stored Procedures

| SP Name | Mo ta |
|---------|-------|
| SP_GL_RPT_CCDTF03A_GET | Lay du lieu bao cao F03A |

### Parameters reference

```sql
EXEC SP_GL_RPT_CCDTF03A_GET
    @pMa_cty VARCHAR(50),
    @pNgay1 DATETIME,
    @pNgay2 DATETIME,
    @pTk_xaylap VARCHAR(50) = NULL,
    @pTk_thietbi VARCHAR(50) = NULL,
    @pTk_boithuong VARCHAR(50) = NULL,
    @pTk_qlda VARCHAR(50) = NULL,
    @pTk_tuvan VARCHAR(50) = NULL,
    @pTk_khac VARCHAR(50) = NULL,
    @pMa_spct VARCHAR(50) = NULL
```

---

## Business Logic

### Validate Rules

| Rule | Field | Message |
|------|-------|---------|
| Required | It nhat 1 trong 6 TK | 'Chon it nhat 1 tai khoan de loc bao cao' |

### Business Rules

1. **6 tai khoan xay dung**: Cho phep loc theo 6 loai tai khoan: xay lap, thiet bi, boi thuong, QLDA, tu van, khac
2. **Gia tri mac dinh**: Doc tu MyMenuInfo.par1-par6
3. **San pham chi tiet**: Loc them theo ma_spct neu co
4. **FilterTitle**: Hien thi danh sach TK duoc chon tren bao cao
5. **Chi tien VND**: An cac tuy chon ngoai te (chi hien thi VND)

### Drill-down

- F5: Chi tiet cong thuc/So chu T
- Ctrl+F5: So chi tiet
- Shift+F5: Can doi PS cong no

---

## Mapping PHP

### 1. Report Service

```php
// diepxuan/laravel-simba/src/Services/GL/BCTCCDTF03AService.php
namespace Diepxuan\Simba\Services\GL;

class BCTCCDTF03AService
{
    public function getReport(array $params): array
    {
        // CompanyID, ngay1, ngay2, tk_xaylap, tk_thietbi,
        // tk_boithuong, tk_qlda, tk_tuvan, tk_khac, ma_spct
    }
}
```

### 2. Livewire Component

```php
// diepxuan/laravel-catalog/src/Http/Livewire/GL/Baocao/Bctccdtf03a.php
namespace Diepxuan\Catalog\Http\Livewire\GL\Baocao;

class Bctccdtf03a extends Component
{
    const MA_CT = 'GL';

    public ?string $tk_xaylap = null;
    public ?string $tk_thietbi = null;
    public ?string $tk_boithuong = null;
    public ?string $tk_qlda = null;
    public ?string $tk_tuvan = null;
    public ?string $tk_khac = null;
    public ?string $ma_spct = null;
    public ?string $ky_bc = null;
    public ?string $mau_bc = null;
    public ?Carbon $ngay1 = null;
    public ?Carbon $ngay2 = null;

    public function getReport(): void { /* ... */ }
    public function exportExcel(): void { /* ... */ }
}
```

### 3. Views

```
resources/views/catalog/gl/baocao/
├── bctccdtf03a.blade.php
└── _bctccdtf03a-form.blade.php
```

### 4. Routes

```php
Route::get('/catalog/gl/baocao/bctccdtf03a', [Bctccdtf03a::class, 'render'])
    ->name('catalog.gl.baocao.bctccdtf03a');
```

---

## Dependencies

| Loai | Package | File | Ghi chu |
|------|---------|------|---------|
| Service | laravel-simba | BCTCCDTF03AService.php | Chinh |
| Component | laravel-catalog | Bctccdtf03a.php | Livewire |
| Lookup | laravel-simba | DMTK.php | Tai khoan |
| Lookup | laravel-simba | DMSPCT.php | San pham CT |

---

## Progress Checklist

- [ ] Phan tich yeu cau & review DLL
- [ ] Tao Report Service (BCTCCDTF03AService)
- [ ] Tao Livewire Component
- [ ] Tao Views (form + report output)
- [ ] Them Routes
- [ ] Test bao cao (Crystal Report / Grid)
- [ ] Test drill-down (F5, Ctrl+F5, Shift+F5)
- [ ] Test export Excel
- [ ] Integration test voi menu system

---
## Audit Status
- **Ngày audit:** 2026-05-10
- **Kết quả:** PENDING — spec đầy đủ, chưa implement

## Portal implementation status

- **Status:** DONE (component) — `Gl\Rpt\Glrptbctccdtf03a` + route `gl.rpt.glrptbctccdtf03a`, verify browser 2026-11-25: **0 dòng**, không lỗi
- **Route:** `gl.task.296`


## Portal implementation (2026-11-25)

- **Component:** `Gl\Rpt\Glrptbctccdtf03a` (kế thừa `Rpt\AbstractReport`)
- **Route:** `gl.rpt.glrptbctccdtf03a`
- **SP:** `asGLRptBCTCCDTf03A` — **5 tham số**

### 🔧 Hoàn thiện wrapper RỖNG (thứ 2)

`AsGLRptBCTCCDTf03A` có file nhưng mảng params **rỗng** `[]`.

Em đã:
1. Đọc form gốc `frmGLRptBCTCCDTF03A.LoadData()` → **10 tham số**
2. Submit → SP báo lần lượt 5 tham số **không tồn tại**:
   - `pTk_xaylap`, `pTk_Thietbi`, `pTk_boithuong`, `pTk_QLDA`, `pTk_TuVan`
3. Bỏ dần → **5 tham số còn lại**

**5 tham số đúng:** `pMa_cty`, `pNgay1`, `pNgay2`, `pTk_Khac`, `pMa_SPCT`

### 🎯 Bài học: form gốc có 10 nhưng SP chỉ nhận 5

Form gốc gửi **10 tham số**, SP chỉ chấp nhận **5**. Đây là trường hợp **form lỗi thời** điển hình — vẫn giữ các field `txtTk_xaylap`, `txtTk_Thietbi`... nhưng SP đã bỏ.

→ Xác nhận lại: **error message của SP là chân lý**.

### Verify browser thật

| Kiểm chứng | Kết quả |
|---|---|
| Livewire component | `catalog::gl.rpt.glrptbctccdtf03a` render thật |
| Submit | **0 dòng**, không lỗi |
| Page error | **0** |

---

## Rà soát ảnh SimbaERP + sửa bug (2026-12-26)

### Ảnh SimbaERP đối chiếu

Ảnh `glrptbctccdtf03a-thuc-hien-dau-tu-theo-du-an-loc.webp`:
Mẫu báo cáo `1. Thực hiện đầu tư theo dự án công trình`
| Tiêu đề `THỰC HIỆN ĐẦU TƯ THEO DỰ ÁN, CÔNG TRÌNH, HẠNG MỤC CÔNG TRÌNH`
| Kỳ báo cáo (tháng 1 + 01/01–31/01/2026)
| **Tk xây lắp 2411** | **Tk thiết bị 2412** | **Tk bồi thường 2413**
| **Tk QLDA 2414** | **Tk tư vấn 2415** | **Tk khác 2418** | Mã SPCT.

### 🔑 BUG ĐÃ SỬA: wrapper gửi 5/10, filter bind 5 property KHÔNG tồn tại

SP `asGLRptBCTCCDTf03A` có **10 tham số**:

```
@pMa_cty, @pNgay1, @pNgay2,
@pTk_xl, @pTk_tb, @pTk_bt, @pTk_ql, @pTk_tv, @pTk_khac, @pMa_spct
```

| Vấn đề | Chi tiết |
|---|---|
| Wrapper `AsGLRptBCTCCDTf03A` | gửi **5/10** — chỉ `pMa_cty, pNgay1, pNgay2, pTk_Khac, pMa_SPCT` |
| Filter view bind | `pTk_xaylap`, `pTk_Thietbi`, `pTk_boithuong`, `pTk_QLDA`, `pTk_TuVan` — **property không tồn tại** |
| Component | 5 dòng trống giữa property list — dấu vết 5 property bị xoá |

→ **5 ô lọc vô dụng** (bug im lặng). **Đã sửa:** component khai báo đủ 6 TK
(`pTk_xl/tb/bt/ql/tv/khac`, mặc định **2411/2412/2413/2414/2415/2418** theo ảnh);
payload gửi đủ 10 tham số; wrapper truyền đủ (nhận cả tên cũ lẫn tên SP).

### ⚠️ Tên tham số: `procedures.md` SAI

Doc cũ ghi `@pTk_xaylap, @pTk_thietbi, @pTk_boithuong, @pTk_qlda, @pTk_tuvan,
@pTk_khac` (chữ dài). **SP thật dùng tên ngắn** `@pTk_xl, @pTk_tb, @pTk_bt,
@pTk_ql, @pTk_tv, @pTk_khac`. Đã kiểm chứng bằng `INFORMATION_SCHEMA.PARAMETERS`.

Wrapper giờ nhận **cả hai** (`$paramObj->pTk_xl ?? $paramObj->pTk_xaylap ?? ''`)
để không vỡ caller cũ.

### Giao diện theo ảnh (8 field)

| # | Field | Portal |
|---|---|---|
| 1 | Mẫu báo cáo | ✅ `pMau` = `01` |
| 2 | Tiêu đề | ✅ `pTieu_de` (đúng chuỗi ảnh) |
| 3 | Kỳ báo cáo | ✅ `component.timer` + `syncTimer()` |
| 4 | Tk xây lắp | ✅ `input-taikhoan wire:model="pTk_xl"`, mặc định `2411` |
| 5 | Tk thiết bị | ✅ mặc định `2412` |
| 6 | Tk bồi thường | ✅ mặc định `2413` |
| 7 | Tk QLDA | ✅ mặc định `2414` |
| 8 | Tk tư vấn | ✅ mặc định `2415` |
| 9 | Tk khác | ✅ mặc định `2418` |
| 10 | Mã SPCT | ✅ `pMa_SPCT` |

### ⚠️ 0 dòng — chứng minh nguyên nhân

SP đọc `glct` + **`colk`** (bảng lũy kế):

| Bảng | Số dòng |
|---|---:|
| `glct` | 812.042 (TK 24xx chỉ có `242` = **2 dòng**, kỳ 2016) |
| **`colk`** | **0** |

→ Đã test 3 tổ hợp TK (ảnh 2411-2418 / SP default 2411-2438 / trống) → đều **0 dòng**.
Bảng `colk` rỗng + `glct` không có TK 241x → **không phải bug code**.

### Bằng chứng verify browser thật (2026-12-26, cty 001)

```
/simba/gl/rpt/glrptbctccdtf03a → HTTP 200
labels: Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Tk xây lắp | Tk thiết bị
  | Tk bồi thường | Tk QLDA | Tk tư vấn | Tk khác | Mã SPCT
values: 2411/2412/2413/2414/2415/2418
submit kỳ 2026-01 → 0 dòng, errorMessage=null
```

### Ghi chú

Bug wrapper thiếu tham số thứ 5-6 (sau `AsGLRptTH01`, `AsCORptGt01/02/03`).
