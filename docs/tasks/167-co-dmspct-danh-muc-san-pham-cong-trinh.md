# Task 167: CO-DMSPCT-DanhMucSanPhamCongTrinh

## Nhom: CO (Cost Accounting - Ke toan gia thanh)

## Muc tieu
Chuyen doi chuc nang danh muc san pham cong trinh tu .NET sang PHP Laravel.

## Chi tiet
- **DLL:** CODMSPCT.dll
- **Chuc nang:** Quan ly danh muc san pham cong trinh
- **Loai:** Danh muc (DM)
- **Assembly Title:** Danh muc cong trinh
- **Version:** 9.1.0.0
- **Namespace:** `AsiaErp.UserInterface`
- **Company:** Asia Software Development JSC
- **Ma_ct:** CO

## Tai lieu tham khao
`/root/.openclaw/workspace/projects/SimbaSql/docs/decompiled/asia/CODMSPCT.dll/README.md`

---

## Cau truc du lieu

### Bang: CODMSPCT (Danh muc san pham cong trinh)

| Truong | Kieu | Mo ta |
|--------|------|-------|
| ma_spct | varchar | Ma san pham cong trinh (khoa chinh) |
| ten_spct | nvarchar | Ten san pham cong trinh |
| ma_nhspct | varchar | Ma nhom san pham |
| dvt | varchar | Don vi tinh |
| ghi_chu | nvarchar | Ghi chu |
| ksd | bit | Khoa su dung |

### Table Navigation

| Bang | Mo ta | Relationship |
|------|-------|---------------|
| CODMNHSPCT | Nhom san pham cong trinh | FK ma_nhspct |
| COBOM_PH | Dinh muc BOM | FK ma_spct |
| CODMBOM | Dinh muc BOM (version cu) | FK ma_spct |

---

## Form classes

### frmCODMSPCT (Form xem danh sach)
- **Ke thua:** frmDMView
- **Chuc nang:** Hien thi danh sach san pham cong trinh
- **Controls:**

| Control | Type | Mo ta |
|---------|------|-------|
| dgvDM | DataGridView | Luoi hien thi danh sach |
| txtSearch | TextBox | Tim kiem |
| btnAdd | Button | Nut them moi |
| btnEdit | Button | Nut sua |
| btnDelete | Button | Nut xoa |

### Chế độ xem

| Tham so | Gia tri | Hanh vi |
|---------|---------|---------|
| par1 | "1" | Che do chi xem (an cac nut thao tac) |

---

## Stored Procedures

| SP Name | Mo ta |
|---------|-------|
| SP_CO_DMSPCT_GET | Lay danh sach SPCT |
| SP_CO_DMSPCT_GETBYID | Lay chi tiet 1 SPCT |
| SP_CO_DMSPCT_INSERT | Them SPCT moi |
| SP_CO_DMSPCT_UPDATE | Cap nhat SPCT |
| SP_CO_DMSPCT_DELETE | Xoa SPCT |

### SP_GET (reference)

```sql
EXEC SP_CO_DMSPCT_GET
    @pMa_cty VARCHAR(50) = '001',
    @pSearch NVARCHAR(100) = NULL
```

---

## Business Logic

### Validate Rules

| Rule | Field | Message |
|------|-------|---------|
| Required | ma_spct | 'Ma san pham cong trinh khong duoc trong' |
| Unique | ma_spct | 'Ma san pham cong trinh da ton tai' |
| Required | ten_spct | 'Ten san pham cong trinh khong duoc trong' |

### Business Rules

1. **Ma san pham:**
   - AutoGenerate neu de trong
   - Khong cho phep sua khi da co dinh muc

2. **Che do xem:**
   - par1 = "1" -> An cac nut Add/Edit/Delete

3. **Xoa SPCT:**
   - Kiem tra khong co dinh muc BOM
   - Neu co BOM -> khong cho xoa

---

## Mapping PHP

### 1. Model

```php
// app/Models/CO/DMSPCT.php
namespace Diepxuan\Simba\Models\CO;

class DMSPCT extends Model
{
    protected $table = 'CODMSPCT';
    protected $primaryKey = 'ma_spct';
    protected $keyType = 'string';
    public $incrementing = false;
    protected $connection = 'simba';

    protected $fillable = ['ma_spct', 'ten_spct', 'ma_nhspct', 'dvt', 'ghi_chu', 'ksd'];

    protected $casts = ['ksd' => 'boolean'];

    public function nhomSpct()
    {
        return $this->belongsTo(DMNHSPCT::class, 'ma_nhspct', 'ma_nhspct');
    }
}
```

### 2. Stored Procedure Classes

```php
// diepxuan/laravel-simba/src/StoredProcedures/AsCOGetDMSPCT.php
namespace Diepxuan\Simba\StoredProcedures;

class AsCOGetDMSPCT extends StoredProcedure
{
    protected $procedure = 'SP_CO_DMSPCT_GET';
    protected $params = ['pMa_cty', 'pSearch'];
}
```

### 3. Livewire Component

```php
namespace Diepxuan\Catalog\Http\Livewire\CO\Danhmuc;

class SanPhamCongTrinh extends Component
{
    const MA_CT = 'CO';

    public Collection $pSpcts;
    public bool $pReadOnly = false;

    public function mount(bool $readOnly = false): void
    {
        $this->pReadOnly = $readOnly;
        $this->loadSpcts();
    }
}
```

### 4. Views

```
resources/views/catalog/co/danhmuc/
├── san-pham-cong-trinh.blade.php
└── _san-pham-cong-trinh-row.blade.php
```

### 5. Routes

```php
Route::get('/san-pham-cong-trinh', [SanPhamCongTrinh::class, 'render'])
    ->name('catalog.co.danhmuc.sanphamcongttrinh');
Route::get('/san-pham-cong-trinh/view', [SanPhamCongTrinh::class, 'render'])
    ->defaults('readOnly', true)
    ->name('catalog.co.danhmuc.sanphamcongttrinh.view');
```

---

## Dependencies

| Loai | Package | Ghi chu |
|------|---------|---------|
| Model | laravel-simba | DMSPCT |
| Model | laravel-simba | DMNHSPCT |
| Model | laravel-simba | BOMPH |
| SP | laravel-simba | AsCOGetDMSPCT |
| Component | laravel-catalog | SanPhamCongTrinh |

---

## Progress Checklist

- [ ] Phan tich yeu cau & review task nafy
- [ ] Tao Model DMSPCT
- [ ] Tao Stored Procedure classes
- [ ] Tao Livewire SanPhamCongTrinh
- [ ] Tao View
- [ ] Them Routes
- [ ] Test CRUD operations
- [ ] Test Integration voi DMNHSPCT
- [ ] Test che do chi xem
---
## Audit Status
- **Ngày audit:** 2026-05-10
- **Kết quả:** PENDING — spec đầy đủ, chưa implement

## Portal implementation status

- **Status:** DONE (2026-12-21) — component `Co\Dict\Codmspct` + 3 alias (in/co.dict.codmspct...)
- **API docs:** [api/469.md](../api/469.md) — READ-ONLY 3 menu (task 469, PR #533) (2026-12-12)
- **Source:** `docs/project/simba-router-menu-matrix.md`, `SimbaRouteRegistry` / registry tương ứng.
- **Note:** Không code lại route đã có; execute SP/write vẫn chỉ mở khi metadata payload đã audit đủ.


---

## Bằng chứng verify (2026-12-21)

### Bug wrapper đã fix

`AsCOGetDMSPCT` truyền **`[]`** (rỗng) → SP dùng default `pIsSP='0'` nhưng dữ liệu
có `san_pham='1'` → **luôn 0 dòng**. Đã sửa wrapper truyền đủ 4 tham số:

```php
'pMa_cty'  => RequiredCompany::from(...)
'pMa_spct' => ''
'pStruct'  => '0'
'pIsSP'    => '1'      // san_pham = '1' (SP lọc bằng dấu '=')
```

Sau khi sửa: **19 dòng** (cty 001).

### 3 route theo menu (suffix menuid vi cùng DLL)

| Menu | route |
|---|---|
| `14.90.23` | `in.dict.codmspct` |
| `18.90.02` | `co.dict.codmspct189002` |
| `18.90.05` | `co.dict.codmspct189005` |

Base `Co\Dict\Codmspct` + alias `In\Dict\Codmspct` / `Co\Dict\Codmspct189002` /
`Co\Dict\Codmspct189005` (override `menuId()`).

### Browser thật

| Route | HTTP | component | kết quả |
|---|---|---:|---:|
| `/simba/in/dict/codmspct` | 200 | `catalog::in.dict.codmspct` | 19 |
| `/simba/co/dict/codmspct189002` | 200 | `catalog::co.dict.codmspct189002` | 19 |
| `/simba/co/dict/codmspct189005` | 200 | `catalog::co.dict.codmspct189005` | 19 |

Header: "Sản phẩm / công trình", dòng đầu `EBBM1820EST24035 / Bộ chăn bốn mùa EST24035 180x200`


---

## Cập nhật (2026-12-27 — task 545): bổ sung 4 cột + nút In theo ảnh SimbaERP

Đối chiếu ảnh `codmspct-san-pham-danh-sach.webp`: lưới 8 cột (Mã SPCT, Tên SPCT,
ĐVT, Ngày tạo, Người tạo, Ngày sửa cuối, Người sửa cuối) + nút **In / Thoát**
(không có Mới/Sửa/Xoá — đúng là danh sách chỉ đọc).

Portal trước: 7 cột (thiếu 4 cột ngày/người) + không có nút In.
Nay thêm 4 cột (Ngày tạo/Người tạo/Ngày sửa cuối/Người sửa cuối) + nút `In`.

`asCOGetDMSPCT` trả thêm `cdate, cuser, ldate, luser` (đã có trong SELECT).

Verify 3 route: 200, 11 cột (# + 8 + Mã nhóm/Tên nhóm/SP), nút `In`;
18.90.02 = 19 dòng (sản phẩm), 18.90.05 = 0 dòng (công trình cty 001).
