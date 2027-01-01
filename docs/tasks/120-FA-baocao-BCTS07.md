# Task 120: FARptBCTS07

- **API docs:** [api/120.md](../api/120.md) — READ-ONLY tình hình TSCĐ 07 (2026-12-28)

## Nhom: FA (Fixed Assets - Tai san co dinh)

## Muc tieu
Chuyen doi chuc nang bao cao bien dong tai san 07 tu .NET sang PHP Laravel.

## Chi tiet
- **DLL:** FARptBCTS07.dll
- **Chuc nang:** Bao cao bien dong tai san 07
- **Loai:** Report (Bao cao)
- **Assembly Title:** FARptBCTS07
- **Version:** 1.0.0.0
- **Namespace:** `AsiaErp.UserInterface`
- **Company:** Asia Software Development JSC
- **Ma_ct:** FA (report)

## Tai lieu tham khao
`/root/.openclaw/workspace/projects/SimbaSql/docs/decompiled/asia/FARptBCTS07.dll/README.md`

---

## Form classes

### frmFARptBCTS07 (Form bao cao)
- **Ke thua:** frmReport

### Controls chinh

| Control | Type | Mo ta |
|---------|------|-------|
| txtNgay | AsMaskedTextBox | Ngay bao cao |
| txtMa_TS | AsTextBox | Ma tai san |
| txtMa_nhts1 | AsTextBox | Ma nhom TS cap 1 |
| txtMa_nhts2 | AsTextBox | Ma nhom TS cap 2 |
| txtMa_nhts3 | AsTextBox | Ma nhom TS cap 3 |
| txtMa_Bp | AsTextBox | Ma bo phan |
| txtMa_Phi | AsTextBox | Ma phi |
| txtMa_Spct | AsTextBox | Ma SPCT |
| cboNhom_cap1 | AsComboBox | Nhom cap 1 |
| cboNhom_cap2 | AsComboBox | Nhom cap 2 |
| cboNhom_cap3 | AsComboBox | Nhom cap 3 |

### Nhom cap (GroupItem)

| Gia tri | Hien thi |
|---------|----------|
| "" | Khong nhom |
| "ma_bpsd" | Bo phan su dung |
| "ma_phi" | Phi |
| "ma_spct" | San pham cong trinh |
| "ma_nhts1" | Nhom tai san 1 |
| "ma_nhts2" | Nhom tai san 2 |
| "ma_nhts3" | Nhom tai san 3 |

---

## Business Logic

### Business Rules

1. **Nhom 3 cap**: Chon cach nhom cho cap 1, 2, 3
2. **Loai bo trung**: Khi chon cap2, loai bo gia tri da chon o cap1
3. **Bao cao tai ngay**: Khong phai bao cao theo ky ma la tai thoi diem

---

## Mapping PHP

### 1. Livewire Component

```php
// diepxuan/laravel-catalog/src/Http/Livewire/FA/Reports/Baocaobiendong07.php
namespace Diepxuan\Catalog\Http\Livewire\FA\Reports;

class Baocaobiendong07 extends Component
{
    const MA_CT = 'FA';
    const REPORT_TYPE = 'BCTS07';

    public ?Carbon $pNgay = null;
    public ?string $pMa_TS = null;
    public ?string $pMa_nhts1 = null;
    public ?string $pMa_nhts2 = null;
    public ?string $pMa_nhts3 = null;
    public ?string $pMa_Bp = null;
    public ?string $pMa_Phi = null;
    public ?string $pMa_Spct = null;
    public array $pNhomOptions = [];
    public ?string $pCap1 = '';
    public ?string $pCap2 = '';
    public ?string $pCap3 = '';

    public function mount(): void
    {
        $this->pNhomOptions = [
            '' => 'Khong nhom',
            'ma_bpsd' => 'Bo phan su dung',
            'ma_phi' => 'Phi',
            'ma_spct' => 'San pham cong trinh',
            'ma_nhts1' => 'Nhom tai san 1',
            'ma_nhts2' => 'Nhom tai san 2',
            'ma_nhts3' => 'Nhom tai san 3',
        ];
    }

    public function updatedPCap1($value): void
    {
        // Loc cap2, cap3: loai bo gia tri da chon o cap1
    }

    public function render(): View
    {
        return view('catalog::fa.reports.baocao-bien-dong-07');
    }
}
```

### 2. Routes

```php
Route::get('/bao-cao-bien-dong-07', [Baocaobiendong07::class, 'render'])
    ->name('catalog.fa.reports.bien-dong-07');
```

---

## Cấu trúc dữ liệu

| Bảng | Mô tả | Loại |
|------|--------|------|
| FATSO | Tai san co dinh | Master |
| FAMHTS | Hao mon tai san | Transaction |

## Stored Procedures

| SP Name | Mô tả |
|---------|-------|
| `FA_BCTS07_GET` | Lay du lieu bien dong 07 |

## Dependencies

| Package | Module | Mô tả |
|---------|--------|--------|
| diepxuan/catalog | FA | Module TSCĐ |
| diepxuan/reporting | CrystalReport | Xem bao cao |

## Progress Checklist

- [ ] Phan tich yeu cau & review task nay
- [ ] Tao Stored Procedure SP_FA_BCTS07_GET
- [ ] Tao Livewire Baocaobiendo ng07
- [ ] Tao View baocao-bien-dong-07.blade.php
- [ ] Them Routes
- [ ] Test logic nhom 3 cap
---
## Audit Status
- **Ngày audit:** 2026-05-10
- **Kết quả:** FIXED — space trong tên class PHP (Baocaobiendo ng07 → Baocaobiendong07)
- **Batch:** 2

## Portal implementation status

- **Status:** DONE (component) — `Fa\Rpt\Farptbcts07` + route `fa.rpt.farptbcts07`, verify browser 2026-11-25: **1 dòng**, không lỗi
- **Source:** `docs/project/simba-router-menu-matrix.md`, `SimbaRouteRegistry` / registry tương ứng.
- **Note:** Không code lại route đã có; execute SP/write vẫn chỉ mở khi metadata payload đã audit đủ.


## Portal implementation (2026-11-25)

- **Component:** `Fa\Rpt\Farptbcts07` (kế thừa `Rpt\AbstractReport`)
- **Route:** `fa.rpt.farptbcts07`
- **SP:** `asFARptBCTS07` — 12 tham số
- **Hạng B2:** SP không có trong `procedures.md`

### Verify browser thật

| Kiểm chứng | Kết quả |
|---|---|
| Livewire component | `catalog::fa.rpt.farptbcts07` render thật |
| Submit | **1 dòng**, không lỗi |
| Page error | **0** |

---

## Rà soát form gốc + nâng cấp UI (2026-12-26)

FA module **chưa có ảnh** → đối chiếu **form gốc** `frmFARptBCTS07.cs`
(decompiled).

### Tham số SP — khớp (12/12)

| SP `asFARptBCTS07` (12) | Form gốc `LoadData()` |
|---|---|
| `@pMa_Cty` | CompanyID |
| `@pNgay_ck` | `txtNgay` ("Tại ngày") |
| `@pMa_ts` | `txtMa_TS` |
| `@pMa_Nhts1/2/3` | `txtMa_nhts1/2/3` |
| `@pMa_bpsd` | `txtMa_Bp` |
| `@pMa_phi` | `txtMa_Phi` |
| `@pMa_spct` | `txtMa_Spct` |
| `@pGroup1/2/3` | `cap1/cap2/cap3` (3 combo) |

### 🔑 Giá trị `pGroup1/2/3` — combo **7 lựa chọn** (form gốc)

| Key | Nhãn |
|---|---|
| `""` | (Không nhóm) |
| `Ma_bpsd` | Bộ phận sử dụng |
| `ma_phi` | Phí |
| `ma_spct` | Sản phẩm công trình |
| `ma_nhts1/2/3` | Nhóm tài sản 1/2/3 |

→ Trước đây filter bind `pGroup1/2/3` dạng text thô; nay đúng combo.

### Giao diện theo form gốc (13 field + 3 combo)

| # | Field | Portal |
|---|---|---|
| 1 | Mẫu báo cáo | ✅ `pMau` = `01` |
| 2 | Tiêu đề | ✅ `pTieu_de` = `TÌNH HÌNH TÀI SẢN CỐ ĐỊNH` |
| 3 | **Tại ngày** | ✅ `pNgay_ck` (từ timer) |
| 4 | Mã tài sản | ✅ `pMa_ts` |
| 5-7 | Mã nhóm TS1/2/3 | ✅ `pMa_Nhts1/2/3` |
| 8-10 | Mã BPSD · Mã phí · Mã SPCT | ✅ `pMa_bpsd` · `pMa_phi` · `pMa_spct` |
| 11-13 | **Nhóm cấp 1/2/3** | ✅ select 7 lựa chọn `pGroup1/2/3` |
| — | Loại tiền | ✅ `pLoaiNt` (chỉ UI) |

### Dữ liệu thật (cty 001, kỳ 2026-12)

| Cty | Số dòng |
|---|---:|
| **001** | **1** (48 cột) |
| **002** | 2 |

Test `pGroup1/2/3` = `''` và `Ma_bpsd/ma_nhts1/ma_nhts2` → đều 1 dòng (cty 001).

### Bằng chứng verify browser thật (2026-12-26, cty 001)

```
/simba/fa/rpt/farptbcts07 → HTTP 200
labels: Mẫu báo cáo | Tiêu đề | Tại ngày | Mã tài sản | Mã nhóm TS1 | Mã nhóm TS2
  | Mã nhóm TS3 | Mã BPSD | Mã phí | Mã SPCT | Nhóm cấp 1 | Nhóm cấp 2
  | Nhóm cấp 3 | Loại tiền | VND | Ngoại tệ
default pNgay_ck=2026-12-31
submit kỳ 2026-12-31 → "1 dòng dữ liệu"
```

### Ghi chú

- Wrapper `AsFARptBCTS07` + component đã đủ 12 tham số — chỉ thiếu nhãn + combo.
- `pGroup1/2/3` là **key** (`Ma_bpsd`…), không phải tên cột (`ma_bpsd`).
