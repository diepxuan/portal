# Task 345: CO - Bao cao Gia thanh 02 (CORptGt02)

- **API docs:** [api/345.md](../api/345.md) — READ-ONLY bảng tính giá thành GT02 (2026-12-28)

## Thong tin co ban

| Thuoc tinh | Gia tri |
|------------|---------|
| **Task #** | 345 |
| **DLL** | CORptGt02.dll |
| **Module** | CO (Manufacturing) |
| **Loai** | Report |
| **Assembly Title** | So cai |
| **Version** | 9.1.0.0 |
| **GUID** | 2b77c71e-b8d4-4512-9c4a-843e2824a429 |
| **Trang thai** | Da phan tich |

## Mo ta chuc nang

Bao cao Gia thanh 02 - Bao cao phan tich gia thanh theo SPCT, tong hop chi phi theo tai khoan va san pham. Danh gia gia thanh thuc te. Hien thi ten SPCT day du.

## Form classes

### 1. frmCORptGt02 (Form bao cao)
- **Ke thua:** `frmReport`
- **Chuc nang:** Bao cao Gia thanh 02
- **Controls:**

| Control | Type | Mo ta |
|---------|------|-------|
| txtTk | AsTextBox | Ma tai khoan (AutoLookup) |
| lblTen_Tk | Label | Ten tai khoan |
| lblTk | Label | Nhan "Tai khoan" |
| Label1 | Label | Nhan phu |
| txtNam | AsTextNumeric | Nam bao cao |
| txtThang1 | AsTextNumeric | Thang bat dau |
| txtThang2 | AsTextNumeric | Thang ket thuc |
| txtMA_SPCT | AsTextBox | Ma san pham chi tiet (AutoLookup) |
| lblMa_SPCT | Label | Nhan "Ma SPCT" |
| lblTen_SPCT | Label | Ten san pham chi tiet |

## Data structures

### Du lieu tra ve tu SP

| Truong | Kieu | Mo ta |
|--------|------|-------|
| ma_spct | varchar | Ma SPCT |
| ten_spct | nvarchar | Ten SPCT |
| tk | varchar | Tai khoan |
| ten_tk | nvarchar | Ten tai khoan |
| thang | int | Thang |
| nam | int | Nam |
| tong_chi_phi | decimal | Tong chi phi |
| gia_thanh_thuc_te | decimal | Gia thanh thuc te |

## Stored Procedures

| SP Name | Mo ta |
|---------|-------|
| asCORptGt02 | Lay du lieu bao cao gia thanh 02 |

## Business Logic

### Validation Rules
| Rule | Field | Message |
|------|-------|---------|
| Required | txtNam | Nam khong duoc trong |
| Required | txtThang1 | Thang bat dau khong duoc trong |
| Required | txtThang2 | Thang ket thuc khong duoc trong |

### Business Rules
1. **AutoLookup TK**: Lookup tu danh muc tai khoan
2. **AutoLookup SPCT**: Lookup tu danh muc san pham chi tiet
3. **Hien thi ten SPCT**: Tu dong hien thi ten khi chon ma SPCT
4. **Khoang thang**: Thang2 >= Thang1
5. **Nam tai chinh**: Lay nam tai chinh hien tai lam mac dinh

## Mapping PHP

### 1. Model

```php
// app/Models/CO/RptGt02.php
namespace Diepxuan\Simba\Models\CO;

class RptGt02 extends Model
{
    protected $table = 'RPT_GT02';
    protected $connection = 'simba';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'ma_cty', 'ma_spct', 'ten_spct', 'tk', 'ten_tk',
        'thang', 'nam', 'tong_chi_phi', 'gia_thanh_thuc_te',
    ];

    protected $casts = [
        'thang' => 'integer',
        'nam' => 'integer',
        'tong_chi_phi' => 'decimal:2',
        'gia_thanh_thuc_te' => 'decimal:2',
    ];
}
```

### 2. Stored Procedure Classes

```php
// diepxuan/laravel-simba/src/StoredProcedures/AsCORptGt02.php
class AsCORptGt02 extends StoredProcedure
{
    protected $procedure = 'asCORptGt02';
    protected $params = [
        'pMa_cty', 'pTk', 'pMa_spct', 'pNam',
        'pThang1', 'pThang2',
    ];
}
```

### 3. Livewire Component

```php
// diepxuan/laravel-catalog/src/Http/Livewire/CO/BaocaoGt02.php
namespace Diepxuan\Catalog\Http\Livewire\CO;

class BaocaoGt02 extends Component
{
    const MA_CT = 'CO';

    public Collection $pData;
    public ?string $pTk = null;
    public ?string $pMaSpct = null;
    public string $pTenSpct = '';
    public ?int $pNam = null;
    public ?int $pThang1 = null;
    public ?int $pThang2 = null;

    protected $rules = [
        'pNam' => 'required|integer',
        'pThang1' => 'required|integer|min:1|max:12',
        'pThang2' => 'required|integer|min:1|max:12',
    ];

    public function mount(): void
    {
        $this->pNam = date('Y');
        $this->pThang1 = 1;
        $this->pThang2 = 12;
    }

    public function xemBaoCao(): void
    {
        $this->validate();
        // Goi SP asCORptGt02
    }

    public function xuatExcel(): void
    {
        // Xuat Excel
    }

    public function render(): View
    {
        return view('catalog::co.baocao-gt02');
    }
}
```

### 4. Views

```
resources/views/catalog/co/
├── baocao-gt02.blade.php    (Form bao cao)
└── _gt02-result.blade.php   (Ket qua bao cao)
```

### 5. Routes

```php
Route::prefix('catalog/co')
    ->name('catalog.co.')
    ->group(function () {
        Route::get('/baocao-gt02', [BaocaoGt02::class, 'render'])
            ->name('baocao-gt02');
        Route::post('/baocao-gt02/xem', [BaocaoGt02::class, 'xemBaoCao'])
            ->name('baocao-gt02.xem');
    });
```

## Dependencies

| Loai | Package | File | Ghi chu |
|------|---------|------|---------|
| Model | laravel-simba | RptGt02.php | Bao cao |
| SP | laravel-simba | AsCORptGt02.php | Lay du lieu |
| Component | laravel-catalog | BaocaoGt02.php | Bao cao |
| DM | System | DSTK | Lookup TK |
| DM | CO | DMSPCT | Lookup SPCT |

## Progress Checklist

- [ ] Phan tich yeu cau & review task
- [ ] Tao Stored Procedure class AsCORptGt02
- [ ] Tao Model RptGt02
- [ ] Tao Livewire BaocaoGt02
- [ ] Tao Views
- [ ] Them Routes
- [ ] Test bao cao voi cac filter
- [ ] Test xuat Excel

---
## Audit Status
- **Ngày audit:** 2026-05-10
- **Kết quả:** PENDING — spec đầy đủ, chưa implement

## Portal implementation status

- **Status:** DONE (component) — `Co\Rpt\Corptgt02` + route `co.rpt.corptgt02`, verify browser 2026-11-26: **0 dòng**
- **Source:** `docs/project/simba-router-menu-matrix.md`, `SimbaRouteRegistry` / registry tương ứng.
- **Note:** Không code lại route đã có; execute SP/write vẫn chỉ mở khi metadata payload đã audit đủ.

---

## Rà soát ảnh SimbaERP + sửa bug (2026-12-26)

### Ảnh SimbaERP đối chiếu

Ảnh `corptgt02-bang-tinh-gia-thanh-san-pham-loc.webp`:
Mẫu báo cáo `1. Bảng giá thành sản phẩm` | Tiêu đề `BẢNG GIÁ THÀNH SẢN PHẨM`
| Kỳ báo cáo (Cả năm + 01/01/2026–31/12/2026) | **Tài khoản `154`** | Mã SPCT.

### 🔑 2 BUG ĐÃ SỬA (cùng họ với task 344 `corptgt01`)

| # | Bug | Chi tiết |
|---:|---|---|
| 1 | Wrapper `AsCORptGt02` gửi **4/5** tham số | **thiếu `pTk154`** — SP nhận `@pMa_cty, @pNgay1, @pNgay2, @pMa_spct, @pTk154` |
| 2 | Filter bind `wire:model="pTk"` | property **không tồn tại** (`pTk` không phải tên tham số SP) |

**Đã sửa:** wrapper + `pTk154`; component khai báo `pTk154` (mặc định **154**
theo ảnh); view đổi sang `pTk154` + thêm Mẫu báo cáo / Tiêu đề / Kỳ báo cáo.

### Giao diện theo ảnh

| # | Field | Portal |
|---|---|---|
| 1 | Mẫu báo cáo | ✅ `pMau` = `01` |
| 2 | Tiêu đề | ✅ `pTieu_de` = `BẢNG GIÁ THÀNH SẢN PHẨM` |
| 3 | Kỳ báo cáo | ✅ `component.timer` + `syncTimer()` |
| 4 | Tài khoản | ✅ `input-taikhoan wire:model="pTk154"`, mặc định **`154`** |
| 5 | Mã SPCT | ✅ `pMa_SPCT` |

### ⚠️ 0 dòng — chứng minh nguyên nhân

SP `asCORptGt02` đọc bảng **`cobgt`**:

| Bảng | Số dòng |
|---|---:|
| `cobgt` | **0** |

→ Bảng giá thành **rỗng** → báo cáo luôn 0 dòng (đã test `pTk154` = '' và '154') —
**không phải bug code**.

### Bằng chứng verify browser thật (2026-12-26, cty 001)

```
/simba/co/rpt/corptgt02 → HTTP 200
labels: Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Tài khoản | Mã SPCT
default pTk154=154, kỳ 2026-01-01..2026-12-31
submit → 0 dòng, "Chưa có dữ liệu", errorMessage=null
```

### Ghi chú

- Cùng họ bug `pTk` → `pTk154` với **task 344** (`corptgt01`, PR #572) — còn
  `corptgt03182502` (dùng `CORptGt03` — SP khác, cần kiểm tra riêng).
