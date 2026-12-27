# Task 087: SIDMNT

## Nhom: SI (System Integration - He thong)

## Muc tieu
Chuyen doi chuc nang danh muc ngoai te tu .NET sang PHP Laravel.

## Chi tiet
- **DLL:** SIDMNT.dll
- **Chuc nang:** Danh muc ngoai te
- **Loai:** Danh muc (DM)
- **Assembly Title:** Danh muc ngoai te
- **Version:** 9.1.0.0
- **Namespace:** `AsiaErp.UserInterface`
- **Company:** Asia Software Development JSC
- **Ma_ct:** SIDMNT

## Tai lieu tham khao
`/root/.openclaw/workspace/projects/SimbaSql/docs/decompiled/asia/SIDMNT.dll/README.md`

---

## Cau truc du lieu

### Bang: DMNT (Danh muc ngoai te)

| Truong | Kieu | Mo ta |
|--------|------|-------|
| ma_nt | varchar | Ma ngoai te (khoa chinh, 3 ky tu) |
| ten_nt | nvarchar | Ten ngoai te |
| ksd | bit | Khoa su dung |

---

## Form classes

### 1. frmSIDMNT (Form xem danh sach)
- **Ke thua:** frmDMView

### 2. frmSIDMNTEdit (Form them/sua)
- **Ke thua:** frmDMEdit
- **Controls:**

| Control | Type | DataField | Mo ta |
|---------|------|-----------|-------|
| txtMa_nt | AsTextBox | ma_nt | Ma ngoai te (3 ky tu) |
| txtTen_nt | TextBox | ten_nt | Ten ngoai te |
| chkKsd | AsCheckBox | ksd | Khoa su dung |

---

## Stored Procedures

| SP Name | Mo ta |
|---------|-------|
| SP_SI_DMNT_GET | Lay danh sach |
| SP_SI_DMNT_GETBYID | Lay chi tiet |
| SP_SI_DMNT_INSERT | Them moi |
| SP_SI_DMNT_UPDATE | Cap nhat |
| SP_SI_DMNT_DELETE | Xoa |
| SP_SI_DMNT_FIND | Tim kiem |
| SP_SI_DMNT_CHECK | Kiem tra trung ma |

---

## Business Logic

### Validate Rules

| Rule | Field | Message |
|------|-------|---------|
| Required, 3 ky tu | ma_nt | 'Ma ngoai te 3 ky tu' |
| Unique | ma_nt | 'Ma da ton tai' |
| Required | ten_nt | 'Ten khong duoc trong' |

### Business Rules

1. **Ma ngoai te**:
   - Toi da 3 ky tu
   - VD: USD, EUR, JPY

2. **Refresh cau hinh**:
   - Sau cap nhat -> Refresh cau hinh

---

## Mapping PHP

### 1. Model

```php
// app/Models/SI/DMNT.php
namespace Diepxuan\Simba\Models\SI;

class DMNT extends Model
{
    protected $table = 'DMNT';
    protected $primaryKey = 'ma_nt';
    protected $keyType = 'string';
    public $incrementing = false;
    protected $connection = 'simba';

    protected $fillable = [
        'ma_nt',
        'ten_nt',
        'ksd',
    ];

    protected $casts = [
        'ksd' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('ksd', false);
    }

    public function scopeVND($query)
    {
        return $query->where('ma_nt', 'VND');
    }
}
```

### 2. Livewire Components

```php
// diepxuan/laravel-catalog/src/Http/Livewire/SI/Danhmuc/Ngoaite.php
namespace Diepxuan\Catalog\Http\Livewire\SI\Danhmuc;

class Ngoaite extends Component
{
    const MA_CT = 'SIDMNT';

    public Collection $pDanhSach;

    public function render(): View
    {
        return view('catalog::si.danhmuc.ngoaite');
    }
}
```

### 3. Views

```
resources/views/catalog/si/danhmuc/
├── ngoaite.blade.php
├── ngoaite-edit.blade.php
└── _ngoaite-row.blade.php
```

### 4. Routes

```php
Route::prefix('catalog/si/danhmuc')
    ->name('catalog.si.danhmuc.')
    ->group(function () {
        Route::get('/ngoai-te', [Ngoaite::class, 'render'])
            ->name('ngoaite');
        Route::get('/ngoai-te/edit/{ma_nt?}', [NgoaiteEdit::class, 'render'])
            ->name('ngoaite.edit');
    });
```

---

## Dependencies

| Loai | Package | File | Ghi chu |
|------|---------|------|---------|
| Model | laravel-simba | DMNT.php | Chinh |
| Component | laravel-catalog | Ngoaite.php | List |

---

## Progress Checklist

- [ ] Phan tich yeu cau & review task nafy
- [ ] Tao Model DMNT
- [ ] Tao Livewire Ngoaite
- [ ] Tao Livewire NgoaiteEdit
- [ ] Tao Views
- [ ] Them Routes
- [ ] Test CRUD
---
## Audit Status
- **Ngày audit:** 2026-05-10
- **Kết quả:** PENDING — spec đầy đủ, chưa implement

## Portal implementation status

- **Status:** DONE (2026-12-21) — component `Ca\Dict\Sidmnt` (route `ca.dict.sidmnt`)
- **API docs:** [api/479.md](../api/479.md) — READ-ONLY (component lam o task 479, PR #548) (2026-12-12)
- **Source:** `docs/project/simba-router-menu-matrix.md`, `SimbaRouteRegistry` / registry tương ứng.
- **Note:** Không code lại route đã có; execute SP/write vẫn chỉ mở khi metadata payload đã audit đủ.


---

## Bằng chứng verify (2026-12-21)

- Component: `Ca\Dict\Sidmnt` — **module CA** (menu `90.10.26` có `moduleid=CA`)
- Route: `ca.dict.sidmnt` (KHÔNG phải `si.dict.sidmnt` — metadata dùng moduleid)
- SP: `asSIGetDMNT` (`pMa_cty`, `pMa_nt`, `pStruct`) → **7 dòng**
- Bảng: `SiDmNt`
- Browser `/simba/ca/dict/sidmnt`: HTTP 200, component `catalog::ca.dict.sidmnt`
  - 7 kết quả, dòng đầu `CAD / Dollar Canada / x`
  - header: "Ngoại tệ"

---

## Rà soát ảnh SimbaERP + sửa UI (2026-12-27) — task 087

### Ảnh đối chiếu

`simba-docs/images/asia/si/sidmnt-danh-muc-ngoai-te.webp`.

### Danh sách (ảnh) — 8 cột

| Cột ảnh | Portal trước | Sau |
|---|---|---|
| Mã ntệ | ✅ | ✅ |
| Tên ngoại tệ | ✅ | ✅ |
| KSD | ✅ | ✅ |
| **Ngày tạo** | ❌ | ✅ |
| **Người tạo** | ❌ | ✅ |
| **Ngày sửa cuối** | ❌ | ✅ |
| **Người sửa cuối** | ❌ | ✅ |
| **ma_cty** | ❌ | ✅ |

### 🔑 BUG ĐÃ SỬA: thiếu 4 cột audit + ma_cty

SP `asSIGetDMNT` **đã trả đủ 8 cột** (`ma_cty, ma_nt, ten_nt, ksd, cdate, cuser,
ldate, luser`) — **7 dòng** cty 001; component `Sidmnt` chỉ map 3 field
`ma_nt/ten_nt/ksd` → view thiếu **5 cột**. Đã map thêm + thêm cột (format ngày
`d/m/Y`), `colspan` 4→9.

### Form gốc (ảnh) — ghi nhận chưa port

Ảnh có nút **Mới/Sửa/Xoá/In/Thoát** + ô tìm → **CRUD chưa port** (task 087 read-only).

### Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/ca/dict/sidmnt → 200
headers: # | Mã NT | Tên ngoại tệ | KSD | Ngày tạo | Người tạo | Ngày sửa cuối
  | Người sửa cuối | ma_cty
firstRow: CAD | Dollar Canada | x | 20/06/2012 | LOANNT | 24/10/2018
  | TRANTHIOANH | 001   ← KHỚP ẢNH (ảnh: CAD / Dollar Canada / KSD x /
                           20/06/2012 / LOANNT / 24/10/2018 / TRANTHIOANH / 001)
rows: 8 (7 dữ liệu + 1)
```
