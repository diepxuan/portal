# Task 242: FADMLDTS

## Nhom: FA (Fixed Assets - Tai san co dinh)

## Muc tieu
Chuyen doi chuc nang danh muc ly do tang giam tai san tu .NET sang PHP Laravel.

## Chi tiet
- **DLL:** FADMLDTS.dll
- **Chuc nang:** Danh muc ly do tang giam tai san
- **Loai:** Danh muc (DM)
- **Assembly Title:** danh muc ly do tang giam tai san co dinh
- **Version:** 1.0.0.0
- **Namespace:** `AsiaErp.UserInterface`
- **Company:** ASIASOFT
- **Ma_ct:** FA (Danh muc)

## Tai lieu tham khao
`/root/.openclaw/workspace/projects/SimbaSql/docs/decompiled/asia/FADMLDTS.dll/README.md`

---

## Cau truc du lieu

### Bang: DMLDTS (Danh muc ly do tang giam tai san)

| Truong | Kieu | Chieu dai | Mo ta |
|--------|------|-----------|-------|
| ma_ldts | varchar | 50 | Ma ly do TS (khoa chinh) |
| ten_ldts | nvarchar | 200 | Ten ly do TS |
| tg | varchar | 1 | Loai: T (tang) / G (giam) |
| ghi_chu | nvarchar | 500 | Ghi chu |

---

## Form classes

### 1. frmFADMLDTS (Form xem danh sach)
- **Ke thua:** frmDMView
- **Chuc nang:** Hien thi danh sach ly do TS

### 2. frmFADMLDTGEdit (Form them/sua)
- **Ke thua:** frmDMEdit
- **Controls:**

| Control | Type | DataField | Mo ta |
|---------|------|-----------|-------|
| txtMa_Ldts | TextBox | ma_ldts | Ma ly do TS |
| txtTen_Ldts | TextBox | ten_ldts | Ten ly do TS |
| cboTg | ComboBox | tg | Loai (T/G) |
| txtGhi_Chu | TextBox | ghi_chu | Ghi chu |

---

## Stored Procedures

| SP Name | Mo ta |
|---------|-------|
| SP_FA_DMLDTS_GET | Lay danh sach ly do TS |
| SP_FA_DMLDTS_GETBYID | Lay chi tiet 1 ly do TS |
| SP_FA_DMLDTS_INSERT | Them ly do TS |
| SP_FA_DMLDTS_UPDATE | Cap nhat ly do TS |
| SP_FA_DMLDTS_DELETE | Xoa ly do TS |
| SP_FA_DMLDTS_FIND | Tim kiem ly do TS |
| SP_FA_DMLDTS_CHECK | Kiem tra trung ma |

---

## Business Logic

### Business Rules

1. **2 loai**:
   - T (Tang): Tang nguyen gia TS
   - G (Giam): Giam nguyen gia TS

2. **Validation**:
   - ma_ldts: required, unique
   - ten_ldts: required
   - tg: required (T hoac G)

---

## Mapping PHP

### 1. Model

```php
// app/Models/FA/DMLDTS.php
namespace Diepxuan\Simba\Models\FA;

class DMLDTS extends Model
{
    protected $table = 'DMLDTS';
    protected $primaryKey = 'ma_ldts';
    protected $keyType = 'string';
    public $incrementing = false;
    protected $connection = 'simba';

    protected $fillable = [
        'ma_ldts', 'ten_ldts', 'tg', 'ghi_chu',
    ];

    public function scopeTang($query)
    {
        return $query->where('tg', 'T');
    }

    public function scopeGiam($query)
    {
        return $query->where('tg', 'G');
    }
}
```

### 2. Livewire Components

```php
// diepxuan/laravel-catalog/src/Http/Livewire/FA/Danhmuc/LyDoTs.php
class LyDoTs extends Component
{
    const MA_CT = 'FA';
}

// diepxuan/laravel-catalog/src/Http/Livewire/FA/Danhmuc/LyDoTsEdit.php
class LyDoTsEdit extends Component
{
    // Edit modal
}
```

---

## Dependencies

| Loai | Package | File | Ghi chu |
|------|---------|------|---------|
| Model | laravel-simba | DMLDTS.php | Chinh |
| SP | laravel-simba | AsFAGetDMLDTS.php | Get |
| SP | laravel-simba | AsFAInsDMLDTS.php | Insert |
| Component | laravel-catalog | LyDoTs.php | List |
| Component | laravel-catalog | LyDoTsEdit.php | Edit |

---

## Progress Checklist

- [ ] Phan tich yeu cau & review task nay
- [ ] Tao Stored Procedure classes
- [ ] Tao Model DMLDTS
- [ ] Tao Livewire LyDoTs (list)
- [ ] Tao Livewire LyDoTsEdit (modal)
- [ ] Tao Views
- [ ] Them Routes
- [ ] Test CRUD operations
---
## Audit Status
- **Ngày audit:** 2026-05-10
- **Kết quả:** PENDING — spec đầy đủ, chưa implement

## Implementation Update 2026-05-15

- Da co route anchor `fa.dict.fadmldts` qua generic `simba.dictionary`.
- Route la alias theo `sysMenu.code_name`; `source_menuid` that trong `sysDictionaryInfo` la `18.90.05`, active FA menu la `20.90.05`.
- Chua mo CRUD ghi/xoa cho den khi audit du payload va side effect; khong goi SQL/SP/function.

## Portal implementation status

- **Status:** DONE (2026-12-21) — component `Fa\Dict\Fadmldts` (route `fa.dict.fadmldts`), verify cty 002
- **API docs:** [api/242.md](../api/242.md) — READ-ONLY 2 endpoint (2026-12-12)
- **Route:** `fa.dict.ldtg`
- **Note:** Shell/voucher; write blocked until payload audit.


---

## Mo khoa 2026-12-21 — DONE (cty 002)

- **Component:** `Fa\Dict\Fadmldts`, route `fa.dict.fadmldts`, menu `20.90.05`
- **SP:** `asFaGetDMLDTG` (pMa_cty, pMa_ldtg, pStruct) → **7 dong (cty 002)**
- **Bang:** `FaDmLdtg` — 7 dong cty 002 (cty 001 = 0)

### Browser that (doi cty 002 qua /hethong/company -> selectCompany('002'))

```
component : catalog::fa.dict.fadmldts
header    : "Ly do tang giam tai san"
7 ket qua | dong dau: GDG | Giam gia do danh gia | G
```

### Cot that

`ma_cty, ma_ldtg, tg, ten_ldtg, ksd, cdate, cuser, ldate, luser`

### Ghi chu

Task nay truoc day danh BLOCKED vi cho rang `FaDmLdtg` khong ton tai — thuc te
bang co 7 dong o **cty 002** (cty 001 = 0). Da verify va DONE.


---

## Cập nhật (2026-12-28 — task 577): CRUD + Đổi mã + 9 cột theo DLL

DLL `FADMLDTS.dll/.../frmFADMLDTS.cs`: `frmFADMLDTS : frmDMView` — **KHÔNG ẩn
nút nào** → **Mới · Sửa · Xoá · Đổi mã · In**. `frmFADMLDTGEdit` bind `ma_ldtg`,
`ten_ldtg`, `tg` (Selected), `ksd`; `DisableFields()`: `ma_ldtg` ReadOnly khi Sửa.
SP: `asFAGetDMLDTG`(3) → cty 001 = 0 dòng / cty 002 = 7; Ins/Upd(7), Del(3);
`asDoiMa` (`MA_LDTG`/`FADMLDTG`; sidmma fadmldtg + fadmts ma_giam_ts/ma_tg_ts +
fadmts1).
🐛 **3 wrapper bug**: `AsFaInsDMLDTG`/`AsFaUpdDMLDTG`/`AsFaDelDMLDTG` thiếu `pRet`.

Verify `/simba/fa/dict/fadmldts` → 200, 9 cột, 0 rows (cty 001), modal
`Lý do tăng giảm [Mới]` 4 label + select T/G.
