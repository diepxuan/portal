# Task 129: FADMBPSD

## Nhom: FA (Fixed Assets - Tai san co dinh)

## Muc tieu
Chuyen doi chuc nang danh muc bo phan su dung tu .NET sang PHP Laravel.

## Chi tiet
- **DLL:** FADMBPSD.dll
- **Chuc nang:** Danh muc bo phan su dung
- **Loai:** Danh muc (DM)
- **Assembly Title:** Danh muc bo phan su dung
- **Version:** 1.0.0.0
- **Namespace:** `AsiaErp.UserInterface`
- **Company:** ASIASOFT
- **Ma_ct:** FA (danh muc FA)

## Tai lieu tham khao
`/root/.openclaw/workspace/projects/SimbaSql/docs/decompiled/asia/FADMBPSD.dll/README.md`

---

## Cau truc du lieu

### Bang: DMBPSD (Danh muc bo phan su dung)

| Truong | Kieu | Chieu dai | Mo ta |
|--------|------|-----------|-------|
| ma_bpsd | varchar | 50 | Ma bo phan SD (khoa chinh) |
| ten_bpsd | nvarchar | 200 | Ten bo phan SD |
| ksd | bit | 1 | Khoa su dung |

---

## Form classes

### 1. frmFADMBPSD (Form xem danh sach)
- **Ke thua:** frmDMView

### 2. frmFADMBPSDEdit (Form them/sua)
- **Ke thua:** frmDMEdit

| Control | Type | DataField | Mo ta |
|---------|------|-----------|-------|
| txtMa_Bp | TextBox | ma_bpsd | Ma bo phan |
| txtTen_Bp | TextBox | ten_bpsd | Ten bo phan |
| chkKsd | AsCheckBox | ksd | Khoa su dung |

---

## Stored Procedures

| SP Name | Mo ta |
|---------|-------|
| SP_FA_DMBPSD_GET | Lay danh sach |
| SP_FA_DMBPSD_GETBYID | Lay chi tiet |
| SP_FA_DMBPSD_INSERT | Them |
| SP_FA_DMBPSD_UPDATE | Cap nhat |
| SP_FA_DMBPSD_DELETE | Xoa |
| SP_FA_DMBPSD_FIND | Tim kiem |
| SP_FA_DMBPSD_CHECK | Kiem tra trung ma |

---

## Mapping PHP

### 1. Model

```php
// app/Models/FA/DMBPSD.php
namespace Diepxuan\Simba\Models\FA;

class DMBPSD extends Model
{
    protected $table = 'DMBPSD';
    protected $primaryKey = 'ma_bpsd';
    protected $keyType = 'string';
    public $incrementing = false;
    protected $connection = 'simba';

    protected $fillable = ['ma_bpsd', 'ten_bpsd', 'ksd'];
    protected $casts = ['ksd' => 'boolean'];

    public function scopeActive($query)
    {
        return $query->where('ksd', false);
    }
}
```

### 2. Routes

```php
Route::prefix('catalog/fa/danhmuc')
    ->name('catalog.fa.danhmuc.')
    ->group(function () {
        Route::get('/bo-phan-su-dung', [Bophansudung::class, 'render'])->name('bo-phan-su-dung');
        Route::get('/bo-phan-su-dung/edit/{maBpsd?}', [BophansudungEdit::class, 'render'])->name('bo-phan-su-dung.edit');
    });
```

---

## Progress Checklist

- [ ] Phan tich yeu cau & review task nay
- [ ] Tao Model DMBPSD
- [ ] Tao Livewire Bophansudung va BophansudungEdit
- [ ] Tao Views
- [ ] Them Routes
- [ ] Test CRUD operations
---
## Audit Status
- **Ngày audit:** 2026-05-10
- **Kết quả:** PENDING — spec đầy đủ, chưa implement

## Portal implementation status

- **Status:** DONE (2026-12-21) — component `Fa\Dict\Fadmbpsd` (route `fa.dict.fadmbpsd`), verify bằng **cty 002**
- **API docs:** [api/129.md](../api/129.md) — READ-ONLY (2026-12-12)
- **Source:** `docs/project/simba-router-menu-matrix.md`, `SimbaRouteRegistry` / registry tương ứng.
- **Note:** Không code lại route đã có; execute SP/write vẫn chỉ mở khi metadata payload đã audit đủ.


---

## Bằng chứng verify (2026-12-21)

- Component: `Fa\Dict\Fadmbpsd`, route `fa.dict.fadmbpsd`
- bảng FaDmBpsd — **3 dòng** (chỉ có ở **cty 002**; cty 001 = 0)
- Browser thật `/simba/fa/dict/fadmbpsd` (sau khi chọn cty 002
  tại `/hethong/company`): HTTP 200, 3 kết quả

### Quy trình đổi công ty để verify

1. Vào `http://portal.diepxuan.corp/hethong/company`
2. Gọi `selectCompany('002')` (Livewire `catalog::system.company-selector`)
3. Session ghi `selected_company = 002`
4. Mở màn hình → dữ liệu cty 002 hiện

> **Lưu ý:** user `ductn@diepxuan.com` có quyền **cả 2 công ty** (001, 002).


---

## Cập nhật (2026-12-28 — task 571): bổ sung CRUD + Đổi mã + 7 cột + alias IN

Ảnh `fadmpsd-bo-phan-su-dung.webp` + `...-moi.webp`: **7 cột** (Mã BPSD, Tên BPSD,
KSD, Ngày tạo, Người tạo, Ngày sửa cuối, Người sửa cuối) + **Mới · Sửa · Xoá ·
Đổi mã · In** — DLL `frmFADMBPSD : frmDMView` **KHÔNG ẩn nút nào**.
Portal trước: read-only 4 cột, không dùng SP ghi, không Đổi mã.

SP (`sysDAOInfo` table `FADMBPSD`):
- `asFAGetDMBPSD` (3) → **cty 001 = 0 dòng** (cty 002 = 3 dòng)
- `asFAInsDMBPSD` (6), `asFAUpdDMBPSD` (6), `asFADelDMBPSD` (3)
- đổi mã: `asDoiMa` (`code_name='MA_BPSD'`, `table_name='FADMBPSD'`); `sidmma`
  MA_BPSD có `fadmbpsd.ma_bpsd`, `codmcptt.ma_bpsd`, `cokhcptt.ma_bpsd`

🐛 **3 wrapper bug đã fix**: `AsFAInsDMBPSD`, `AsFAUpdDMBPSD`, `AsFADelDMBPSD`
thiếu `pRet` output.

Nay `Fa\Dict\Fadmbpsd` CRUD + alias `In\Dict\Fadmbpsd` (menu 14.90.29 chưa có
component) + view 8 cột.

Verify `/simba/fa/dict/fadmbpsd` + `/simba/in/dict/fadmbpsd` → 200, 8 cột, 0 dòng,
nút Mới/In, modal `Bộ phận sử dụng [Mới]` 3 label.
