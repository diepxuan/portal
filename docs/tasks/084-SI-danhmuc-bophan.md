# Task 084: SIDMNHHD

## Nhom: SI (System Integration - He thong)

## Muc tieu
Chuyen doi chuc nang danh muc nhom hop dong tu .NET sang PHP Laravel.

## Chi tiet
- **DLL:** SIDMNHHD.dll
- **Chuc nang:** Danh muc nhom hop dong
- **Loai:** Danh muc (DM)
- **Assembly Title:** Danh muc nhom hop dong
- **Version:** 9.1.0.0
- **Namespace:** `AsiaErp.UserInterface`
- **Company:** Asia Software Development JSC
- **Ma_ct:** SIDMNHHD

## Tai lieu tham khao
`/root/.openclaw/workspace/projects/SimbaSql/docs/decompiled/asia/SIDMNHHD.dll/README.md`

---

## Cau truc du lieu

### Bang: DMNHHD (Danh muc nhom hop dong)

| Truong | Kieu | Mo ta |
|--------|------|-------|
| ma_nhhd | varchar | Ma nhom (khoa chinh) |
| ten_nhhd | nvarchar | Ten nhom |
| ksd | bit | Khoa su dung |

---

## Form classes

### 1. frmSIDMNHHD (Form xem danh sach)
- **Ke thua:** frmDMView

### 2. frmSIDMNHHDEdit (Form them/sua)
- **Ke thua:** frmDMEdit
- **Controls:**

| Control | Type | DataField | Mo ta |
|---------|------|-----------|-------|
| txtMa_nhhd | AsTextBox | ma_nhhd | Ma nhom |
| txtTen_nhhd | TextBox | ten_nhhd | Ten nhom |
| chkKsd | AsCheckBox | ksd | Khoa su dung |

---

## Stored Procedures

| SP Name | Mo ta |
|---------|-------|
| SP_SI_NHHD_GET | Lay danh sach |
| SP_SI_NHHD_GETBYID | Lay chi tiet |
| SP_SI_NHHD_INSERT | Them moi |
| SP_SI_NHHD_UPDATE | Cap nhat |
| SP_SI_NHHD_DELETE | Xoa |
| SP_SI_NHHD_FIND | Tim kiem |
| SP_SI_NHHD_CHECK | Kiem tra trung ma |

---

## Business Logic

### Validate Rules

| Rule | Field | Message |
|------|-------|---------|
| Required | ma_nhhd | 'Ma nhom khong duoc trong' |
| Unique | ma_nhhd | 'Ma da ton tai' |
| Required | ten_nhhd | 'Ten nhom khong duoc trong' |

### Business Rules

1. **Phan nhom hop dong**:
   - Mua, Ban, Dich vu...

2. **Lien ket voi hop dong**:
   - Su dung trong SIDMHD

---

## Mapping PHP

### 1. Model

```php
// app/Models/SI/DMNHHD.php
namespace Diepxuan\Simba\Models\SI;

class DMNHHD extends Model
{
    protected $table = 'DMNHHD';
    protected $primaryKey = 'ma_nhhd';
    protected $keyType = 'string';
    public $incrementing = false;
    protected $connection = 'simba';

    protected $fillable = [
        'ma_nhhd',
        'ten_nhhd',
        'ksd',
    ];

    protected $casts = [
        'ksd' => 'boolean',
    ];

    public function hopDongs()
    {
        return $this->hasMany(DMHD::class, 'ma_nhhd', 'ma_nhhd');
    }

    public function scopeActive($query)
    {
        return $query->where('ksd', false);
    }
}
```

### 2. Livewire Components

```php
// diepxuan/laravel-catalog/src/Http/Livewire/SI/Danhmuc/Nhomhd.php
namespace Diepxuan\Catalog\Http\Livewire\SI\Danhmuc;

class Nhomhd extends Component
{
    const MA_CT = 'SIDMNHHD';

    public Collection $pDanhSach;

    public function render(): View
    {
        return view('catalog::si.danhmuc.nhomhd');
    }
}
```

### 3. Views

```
resources/views/catalog/si/danhmuc/
├── nhomhd.blade.php
├── nhomhd-edit.blade.php
└── _nhomhd-row.blade.php
```

### 4. Routes

```php
Route::prefix('catalog/si/danhmuc')
    ->name('catalog.si.danhmuc.')
    ->group(function () {
        Route::get('/nhom-hd', [Nhomhd::class, 'render'])
            ->name('nhomhd');
        Route::get('/nhom-hd/edit/{ma_nhhd?}', [NhomhdEdit::class, 'render'])
            ->name('nhomhd.edit');
    });
```

---

## Dependencies

| Loai | Package | File | Ghi chu |
|------|---------|------|---------|
| Model | laravel-simba | DMNHHD.php | Chinh |
| Model | laravel-simba | DMHD.php | Lien quan |
| Component | laravel-catalog | Nhomhd.php | List |

---

## Progress Checklist

- [ ] Phan tich yeu cau & review task nafy
- [ ] Tao Model DMNHHD
- [ ] Tao Livewire Nhomhd
- [ ] Tao Livewire NhomhdEdit
- [ ] Tao Views
- [ ] Them Routes
- [ ] Test CRUD
---
## Audit Status
- **Ngày audit:** 2026-05-10
- **Kết quả:** PENDING — spec đầy đủ, chưa implement

## Portal implementation status

- **Status:** DONE (2026-12-21) — component `So\Dict\Sidmnhhd` + alias `Po\Dict\Sidmnhhd`, `In\Dict\Sidmnhhd`
- **API docs:** [api/084.md](../api/084.md) — READ-ONLY 3 module (2026-12-12)
- **Route:** `so.dict.sidmnhhd` / `po.dict.sidmnhhd` / `in.dict.sidmnhhd`
- **Note:** Shell metadata only; execute/write blocked until source wrapper/payload is audited.


---

## Hoàn thiện 2026-12-21 — DONE

- **Component:** `So\Dict\Sidmnhhd` (base) + alias `Po\Dict\Sidmnhhd`, `In\Dict\Sidmnhhd`
- **Menu (active=1):** `06.90.31` (SO), `10.90.07` (PO), `14.90.25` (IN) — **Nhóm hợp đồng**
- **Route:** `so.dict.sidmnhhd` / `po.dict.sidmnhhd` / `in.dict.sidmnhhd`
- **SP:** `asSIGetDMNHHD` (pMa_cty, pMa_nhhd, pStruct) → **4 dòng (cty 002)**
- **Bảng:** `SiDmNhHd` (ma_cty, ma_nhhd, ten_nhhd, ksd, cdate, cuser, ldate, luser)

### Browser thật (đổi cty 002 qua `/hethong/company` -> `selectCompany('002')`)

| Route | HTTP | component | kết quả | header |
|---|---|---:|---:|---|
| `/simba/so/dict/sidmnhhd` | 200 | `catalog::so.dict.sidmnhhd` | **4** | Nhóm hợp đồng - Bán hàng |
| `/simba/po/dict/sidmnhhd` | 200 | `catalog::po.dict.sidmnhhd` | **4** | Nhóm hợp đồng - Mua hàng |
| `/simba/in/dict/sidmnhhd` | 200 | `catalog::in.dict.sidmnhhd` | **4** | Nhóm hợp đồng - Kho |

Dòng đầu: `B001 / Bán hàng trong nước`.

---

## Rà soát ảnh SimbaERP + sửa UI (2026-12-27) — task 084 (SIDmNhHd)

### Ảnh đối chiếu

`simba-docs/images/asia/si/sidmnhhd-nhom-hop-dong.webp`.

### Danh sách (ảnh) — 7 cột (ảnh trống, 0 dòng)

| Cột ảnh | Portal trước | Sau |
|---|---|---|
| Mã nhóm HĐ | ✅ | ✅ |
| Tên nhóm HĐ | ✅ | ✅ |
| KSD | ✅ | ✅ |
| **Ngày tạo** | ❌ | ✅ |
| **Người tạo** | ❌ | ✅ |
| **Ngày sửa cuối** | ❌ | ✅ |
| **Người sửa cuối** | ❌ | ✅ |

### 🔑 BUG ĐÃ SỬA: thiếu 4 cột audit

Component `Sidmnhhd` chỉ map 3 field `ma_nhhd/ten_nhhd/ksd` → view thiếu 4 cột.
Đã map thêm `cdate/cuser/ldate/luser` (hỗ trợ cả tên UPPER/LOWER từ SP) + thêm 4
cột (format ngày `d/m/Y`), `colspan` 4→8.

`asSIGetDMNHHD` (cty 001) → **0 dòng** — ảnh cũng trống → khớp.

### Form gốc (ảnh) — ghi nhận chưa port

Ảnh có nút **Mới/Sửa/Xoá/Đổi mã/Thoát** + ô tìm → **CRUD chưa port**.

### Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/so/dict/sidmnhhd → 200
headers: # | Mã nhóm | Tên nhóm hợp đồng | KSD | Ngày tạo | Người tạo
  | Ngày sửa cuối | Người sửa cuối
rows: 0 ("Không tìm thấy nhóm hợp đồng nào.") — KHỚP ẢNH TRỐNG
```
