# Task 093: SIDMPHI

## Nhom: SI (System Integration - He thong)

## Muc tieu
Chuyen doi chuc nang danh muc phi tu .NET sang PHP Laravel.

## Chi tiet
- **DLL:** SIDMPHI.dll
- **Chuc nang:** Danh muc phi
- **Loai:** Danh muc (DM)
- **Assembly Title:** Danh muc phi
- **Version:** 9.1.0.0
- **Namespace:** `AsiaErp.UserInterface`
- **Company:** Asia Software Development JSC
- **Ma_ct:** SIDMPHI

## Tai lieu tham khao
`/root/.openclaw/workspace/projects/SimbaSql/docs/decompiled/asia/SIDMPHI.dll/README.md`

---

## Cau truc du lieu

### Bang: DMPHI (Danh muc phi)

| Truong | Kieu | Mo ta |
|--------|------|-------|
| ma_phi | varchar | Ma phi (khoa chinh) |
| ten_phi | nvarchar | Ten phi |
| ksd | bit | Khoa su dung |

---

## Form classes

### 1. frmSIDMPHI (Form xem danh sach)
- **Ke thua:** frmDMView

### 2. frmSIDMPHIEdit (Form them/sua)
- **Ke thua:** frmDMEdit
- **Controls:**

| Control | Type | DataField | Mo ta |
|---------|------|-----------|-------|
| txtMa_phi | AsTextBox | ma_phi | Ma phi |
| txtTen_phi | TextBox | ten_phi | Ten phi |
| chkKsd | AsCheckBox | ksd | Khoa su dung |

---

## Stored Procedures

| SP Name | Mo ta |
|---------|-------|
| SP_SI_DMPHI_GET | Lay danh sach |
| SP_SI_DMPHI_GETBYID | Lay chi tiet |
| SP_SI_DMPHI_INSERT | Them moi |
| SP_SI_DMPHI_UPDATE | Cap nhat |
| SP_SI_DMPHI_DELETE | Xoa |
| SP_SI_DMPHI_FIND | Tim kiem |
| SP_SI_DMPHI_CHECK | Kiem tra trung ma |

---

## Business Logic

### Validate Rules

| Rule | Field | Message |
|------|-------|---------|
| Required | ma_phi | 'Ma phi khong duoc trong' |
| Unique | ma_phi | 'Ma da ton tai' |
| Required | ten_phi | 'Ten phi khong duoc trong' |

### Business Rules

1. **Loai phi**:
   - Phi van chuyen
   - Phi bao bi
   - Phi bung ke...

2. **Su dung trong chung tu**:
   - PO3: Chi phi mua hang
   - SIDMCT: Cau hinh su dung ma_phi

---

## Mapping PHP

### 1. Model

```php
// app/Models/SI/DMPHI.php
namespace Diepxuan\Simba\Models\SI;

class DMPHI extends Model
{
    protected $table = 'DMPHI';
    protected $primaryKey = 'ma_phi';
    protected $keyType = 'string';
    public $incrementing = false;
    protected $connection = 'simba';

    protected $fillable = [
        'ma_phi',
        'ten_phi',
        'ksd',
    ];

    protected $casts = [
        'ksd' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('ksd', false);
    }
}
```

### 2. Livewire Components

```php
// diepxuan/laravel-catalog/src/Http/Livewire/SI/Danhmuc/Danhmucphi.php
namespace Diepxuan\Catalog\Http\Livewire\SI\Danhmuc;

class Danhmucphi extends Component
{
    const MA_CT = 'SIDMPHI';

    public Collection $pDanhSach;

    public function render(): View
    {
        return view('catalog::si.danhmuc.danhmucphi');
    }
}
```

### 3. Views

```
resources/views/catalog/si/danhmuc/
├── danhmucphi.blade.php
├── danhmucphi-edit.blade.php
└── _danhmucphi-row.blade.php
```

### 4. Routes

```php
Route::prefix('catalog/si/danhmuc')
    ->name('catalog.si.danhmuc.')
    ->group(function () {
        Route::get('/danh-muc-phi', [Danhmucphi::class, 'render'])
            ->name('danhmucphi');
        Route::get('/danh-muc-phi/edit/{ma_phi?}', [DanhmucphiEdit::class, 'render'])
            ->name('danhmucphi.edit');
    });
```

---

## Dependencies

| Loai | Package | File | Ghi chu |
|------|---------|------|---------|
| Model | laravel-simba | DMPHI.php | Chinh |

---

## Progress Checklist

- [ ] Phan tich yeu cau & review task nafy
- [ ] Tao Model DMPHI
- [ ] Tao Livewire Danhmucphi
- [ ] Tao Livewire DanhmucphiEdit
- [ ] Tao Views
- [ ] Them Routes
- [ ] Test CRUD
---
## Audit Status
- **Ngày audit:** 2026-05-10
- **Kết quả:** PENDING — spec đầy đủ, chưa implement

## Portal implementation status

- **Status:** DONE (2026-12-21) — component `Gl\Dict\Sidmphi` + 2 alias `Sidmphi179004` / `Sidmphi901020`
- **API docs:** [api/478.md](../api/478.md) — CRUD SIDmPhi khoản mục phí (asSIIns/Upd/DelDMPHI) (2026-12-28)
- **Source:** `docs/project/simba-router-menu-matrix.md`, `SimbaRouteRegistry` / registry tương ứng.
- **Note:** Không code lại route đã có; execute SP/write vẫn chỉ mở khi metadata payload đã audit đủ.


---

## Bằng chứng verify (2026-12-21)

- Menu `17.90.04` và `90.10.20` cùng DLL `SIDMPHI`, moduleid = **GL**
  → route có suffix menuid (task 358):
  - `gl.dict.sidmphi179004`
  - `gl.dict.sidmphi901020`
- Component base `Gl\Dict\Sidmphi`; 2 alias mỏng `Sidmphi179004` / `Sidmphi901020`
  (override `menuId()` + view hiển thị "menu {menuid}")
- SP: `asSIGetDMPHI` (pMa_cty, pMa_phi, pStruct) → **7 dòng** (bảng `SiDmPhi`)
- SP khác: `asSIInsDMPHI` / `asSIUpdDMPHI` / `asSIDelDMPHI`
- Browser `/simba/gl/dict/sidmphi179004` và `/simba/gl/dict/sidmphi901020`:
  HTTP 200, component đúng alias, header "Khoản mục phí", **7 kết quả**
  dòng đầu `AN / Ăn uống`

---

## Rà soát ảnh SimbaERP + sửa UI (2026-12-27) — task 093 (SIDmPhi)

### Ảnh đối chiếu

`simba-docs/images/asia/si/sidmphi-khoan-muc-phi{.webp,-moi.webp,-sua.webp}` + `sidmphi-doi-ma.webp`.

### Danh sách (ảnh) — 7 cột

| Cột ảnh | Portal trước | Sau |
|---|---|---|
| Mã phí | ✅ ("Mã khoản mục") | ✅ |
| Tên phí | ✅ ("Tên khoản mục phí") | ✅ |
| KSD | ✅ | ✅ |
| **Ngày tạo** | ❌ | ✅ |
| **Người tạo** | ❌ | ✅ |
| **Ngày sửa cuối** | ❌ | ✅ |
| **Người sửa cuối** | ❌ | ✅ |

### 🔑 BUG ĐÃ SỬA: thiếu 4 cột audit

SP `asSIGetDMPHI` **đã trả đủ 8 cột** (`ma_cty, ma_phi, ten_phi, ksd, cdate, cuser,
ldate, luser`) — **7 dòng** cty 001; component `Sidmphi` chỉ map 3 field
`ma_phi/ten_phi/ksd` → view thiếu 4 cột. Đã map thêm 4 + thêm 4 cột (format ngày
`d/m/Y`), `colspan` 4→8.

### Form gốc (ảnh) — ghi nhận chưa port

Ảnh có nút **Mới/Sửa/Xoá/Đổi mã/Thoát** + ô tìm → **CRUD chưa port**.

### Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/gl/dict/sidmphi → 200
headers: # | Mã khoản mục | Tên khoản mục phí | KSD | Ngày tạo | Người tạo
  | Ngày sửa cuối | Người sửa cuối
firstRow: AN | Ăn uống | 22/06/2022 | DUCTN | 22/06/2022 | DUCTN
  ← KHỚP ẢNH (ảnh: AN / Ăn uống / 22/06/2022 / DUCTN / 22/06/2022 / DUCTN)
rows: 8 (7 dữ liệu + 1)
```
