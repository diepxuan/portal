# Task 079: POTAIN

## Nhom: PO (Purchase Order - Don hang mua)

## Muc tieu
Chuyen doi chuc nang danh muc thue dau vao tu .NET sang PHP Laravel.

## Chi tiet
- **DLL:** POTAIN.dll
- **Chuc nang:** Danh muc thue dau vao (Thuế GTGT mua vào)
- **Loai:** Danh muc (DM)
- **Assembly Title:** Thuế đầu vào
- **Version:** 9.1.0.0
- **Namespace:** `AsiaErp.UserInterface`
- **Company:** Asia Software Development JSC
- **Ma_ct:** TAI (Thuế đầu vào)

## Tai lieu tham khao
`/root/.openclaw/workspace/projects/SimbaSql/docs/decompiled/asia/POTAIN.dll/README.md`

---

## Cau truc du lieu

### Bang: DMTAIN (Danh muc thue dau vao)

| Truong | Kieu | Mo ta |
|--------|------|-------|
| ma_ct | varchar | Ma chung tu (TAI) |
| stt_rec | varchar | So thu tu ban ghi (PK) |
| stt_rec0 | varchar | So thu tu chi tiet |
| so_ct | varchar | So chung tu |
| ngay_ct | datetime | Ngay chung tu |
| ma_nt | varchar | Ma ngoai te |
| ty_gia | decimal | Ty gia |
| t_tien_nt | decimal | Tien NT |
| t_tien | decimal | Tien |
| t_thue_nt | decimal | Thue NT |
| t_thue | decimal | Thue |
| tk_thue | varchar | TK thue |
| dien_giai | nvarchar | Dien giai |

---

## Form classes

### 1. frmPOTaIn (Form xem danh sach)
- **Ke thua:** frmDMComplexView
- **Chuc nang:** Hien thi danh sach thue dau vao
- ** Dac diem**:
   - An txtValue, cboFilter, lblTen, cmdSearch
   - An cmdChgCode
   - Chi cho phep sua/xoa ma_ct = "TAI"

### 2. frmPOTAINEdit (Form them/sua)
- **Chuc nang:** Nhap, sua thong tin thue dau vao

---

## Stored Procedures

| SP Name | Mo ta |
|---------|-------|
| SP_PO_TAIN_GET | Lay danh sach |
| SP_PO_TAIN_GETBYID | Lay chi tiet |
| SP_PO_TAIN_INSERT | Them moi |
| SP_PO_TAIN_UPDATE | Cap nhat |
| SP_PO_TAIN_DELETE | Xoa |
| SP_PO_TAIN_FIND | Tim kiem |

---

## Business Logic

### Validate Rules

| Rule | Field | Message |
|------|-------|---------|
| ma_ct = "TAI" | ma_ct | 'Chi cho phep sua/xoa TAI' |

### Business Rules

1. **Han che sua/xoa**:
   - Chi cho phep sua/xoa ban ghi co ma_ct = "TAI"
   - Ma loi 50139: Khong cho phep sua
   - Ma loi 50140: Khong cho phep xoa

2. **Lien ket voi chung tu**:
   - stt_rec0 lien ket voi chung tu goc (PO3, PO4...)

3. **Tinh toan thue**:
   - Tien = Tien_nt * Ty_gia
   - Thue = Tien * Thue_suat

---

## Mapping PHP

### 1. Model

```php
// app/Models/PO/DMTAIN.php
namespace Diepxuan\Simba\Models\PO;

class DMTAIN extends Model
{
    protected $table = 'DMTAIN';
    protected $primaryKey = 'stt_rec';
    protected $keyType = 'string';
    public $incrementing = false;
    protected $connection = 'simba';

    protected $fillable = [
        'ma_ct',
        'stt_rec',
        'stt_rec0',
        'so_ct',
        'ngay_ct',
        'ma_nt',
        'ty_gia',
        't_tien_nt',
        't_tien',
        't_thue_nt',
        't_thue',
        'tk_thue',
        'dien_giai',
    ];

    protected $casts = [
        'ngay_ct' => 'datetime',
        'ty_gia' => 'decimal:8',
        't_tien_nt' => 'decimal:8',
        't_tien' => 'decimal:8',
        't_thue_nt' => 'decimal:8',
        't_thue' => 'decimal:8',
    ];

    // Scope: chi lay TAI
    public function scopeThuếĐầuVào($query)
    {
        return $query->where('ma_ct', 'TAI');
    }
}
```

### 2. Livewire Component

```php
// diepxuan/laravel-catalog/src/Http/Livewire/PO/Danhmuc/ThueDauvao.php
namespace Diepxuan\Catalog\Http\Livewire\PO\Danhmuc;

class ThueDauvao extends Component
{
    const MA_CT = 'TAI';

    public Collection $pDanhSach;

    public function mount(): void
    {
        $this->loadData();
    }

    public function loadData(): void
    {
        $this->pDanhSach = DMTAIN::thuếĐầuVào()
            ->orderBy('ngay_ct', 'desc')
            ->paginate(50);
    }

    public function render(): View
    {
        return view('catalog::po.danhmuc.thuedauvao');
    }
}
```

### 3. Views

```
resources/views/catalog/po/danhmuc/
├── thuedauvao.blade.php
└── _thuedauvao-row.blade.php
```

### 4. Routes

```php
Route::prefix('catalog/po/danhmuc')
    ->name('catalog.po.danhmuc.')
    ->group(function () {
        Route::get('/thue-dau-vao', [ThueDauvao::class, 'render'])
            ->name('thuedauvao');
    });
```

---

## Dependencies

| Loai | Package | File | Ghi chu |
|------|---------|------|---------|
| Model | laravel-simba | DMTAIN.php | Chinh |

---

## Progress Checklist

- [ ] Phan tich yeu cau & review task nafy
- [ ] Tao Model DMTAIN
- [ ] Tao Livewire ThueDauvao
- [ ] Tao Views
- [ ] Them Routes
- [ ] Test chi hien thi TAI
- [ ] Test khong cho sua ma_ct khac TAI
---
## Audit Status
- **Ngày audit:** 2026-05-10
- **Kết quả:** PENDING — spec đầy đủ, chưa implement

## Portal implementation status

- **Status:** DONE (2026-12-21) — component `Po\Vch\Potain` (route `po.vch.potain`)
- **API docs:** [api/079.md](../api/079.md) — READ-ONLY + Mới (POST asInsTaIn) + Xoá (DELETE asDelTain) (2026-12-28) — READ-ONLY bảng Tain (2026-12-12)
- **Route:** `po.dict.tain`
- **Note:** Shell/voucher route đã có; không execute write ngoài payload đã audit.


---

## Hoàn thiện 2026-12-21 — DONE

- **Component:** `Po\Vch\Potain`, route `po.vch.potain`, menu `10.10.53`
- **Bảng:** `Tain` (**79 dòng**, cty 001) — 49 cột
- **SP:** `asGetTain` (pMa_cty, pStt_rec) lọc `where a.Ma_cty=@pMa_cty and a.Stt_rec=@pStt_rec`
  → **bắt buộc stt_rec**; để trống = 0 dòng → em đọc bảng trực tiếp

### Browser thật `/simba/po/vch/potain`

```
component : catalog::po.vch.potain
header    : "Vào các hoá đơn GTGT đầu vào"
79 kết quả | bảng 10 cột
dòng đầu  : HDMH00134 | 26E737 | 2026-04-11 | CCEVERON | Everon | nhập kho | 8.0000 | 7,755,919.00 | 620,474.00
```

### Ghi chú

- `Tain` là bảng "hoá đơn GTGT đầu vào" (không phải PoPh4/PoPh5).
- SP còn lại: `asCaVchCA2GetVATNK_TAIN`, `asCaVchCA2UpdateTAIN`, `asDelTain`,
  `asInsTaIn`, `asTaInsIn`, `asTaInsOut` (ghi dữ liệu — không gọi).


---

## Cập nhật (2026-12-28 — task 589): thêm Mới/Xem-Xoá + fix 2 wrapper

`Po\Vch\PotainEdit` (create/delete) + nút Mới/In + cột Xem/Xoá (task 589).
DLL `frmPOTaIn : frmDMComplexView` **ẩn** `cmdSearch`, `cmdChgCode` → KHÔNG tìm
kiếm, KHÔNG Đổi mã; `cmdAdd/cmdEdit/cmdDel` visible.
SP: `asGetTain`(2 — **bắt buộc `stt_rec`**), `asInsTaIn`(**42**), `asDelTain`(3 —
xoá theo `stt_rec`); ⚠️ **KHÔNG có SP update** → chỉ Mới + Xem/Xoá.
Dữ liệu thật cty 001: **Tain = 79 dòng** (PO3); dòng mới nhất
`so_ct=HDMH00134 / so_ct0=26E737 / ngay_ct0=2026-04-11 / CCEVERON / Everon /
Da Nang / t_tien=7.755.919 / thue_suat=8 / t_thue=620.474 / tk_thue_no=1331 /
tk_du=331`.
🐛 **2 wrapper bug**: `AsInsTaIn` (pRet dạng input), `AsDelTain` (thiếu `pRet`).
Verify 3 route: list 200 (79 rows, Mới/In/Xem/Xoá), create 200 (`Thêm hoá đơn GTGT
đầu vào` 43 field), edit 200 (`Xem hoá đơn GTGT đầu vào`, 2026-04-11/HDMH00134,
btns Xoá/Huỷ bỏ).
