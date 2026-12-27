# Task 284: GLNB

## Nhom: GL (So cai tong hop)

## Muc tieu
Chuyen doi module chứng từ ngoại bảng tu .NET sang PHP Laravel.

## Chi tiet
- **DLL:** GLNB.dll
- **Version:** 9.1.0.0
- **Namespace:** `AsiaErp.UserInterface`
- **Company:** Asia Software Development JSC
- **Ma_ct:** GL

## Cau truc du lieu

### Bang: GLNB (Chứng từ ngoại bảng)

| Truong | Kieu | Chieu dai | Mo ta |
|--------|------|-----------|-------|
| so_ct | varchar | 20 | So chung tu |
| ngay_ct | datetime | 8 | Ngay chung tu |
| tk | varchar | 20 | Tai khoan (chi_tiet=1) |
| ngoai_te | varchar | 20 | Ngoai te |
| ty_gia | float | 8 | Ty gia |
| ty_gia_nt | float | 8 | Ty gia noi te |

---

## Form classes

### 1. frmGLNB (Form xem danh sach)
- **Ke thua:** frmDMView

### 2. frmGLNBEdit (Form them/sua)
- **Ke thua:** frmDMEdit
- **Controls:**

| Control | Type | DataField | Mo ta |
|---------|------|-----------|-------|
| txtSo_ct | TextBox | so_ct | So chung tu |
| txtNgay_ct | AsMaskedTextBox | ngay_ct | Ngay chung tu (dd/MM/yyyy) |
| txtTK | AsTextBox | tk | Tai khoan (lookup DMTK, chi_tiet=1) |
| lblTen_tk | Label | - | Ten tai khoan |
| cboNgoai_te | AsComboBoxNT | ngoai_te | Ngoai te |

---

## Stored Procedures

| SP Name | Mo ta |
|---------|-------|
| SP_GL_NB_GET | Lay danh sach chứng từ ngoại bảng |
| SP_GL_NB_GETBYID | Lay chi tiet 1 chứng từ |
| SP_GL_NB_INSERT | Them chứng từ ngoại bảng |
| SP_GL_NB_UPDATE | Cap nhat chứng từ ngoại bảng |
| SP_GL_NB_DELETE | Xoa chứng từ ngoại bảng |

---

## Business Logic

1. **Tai khoan:** Chi tiết, lookup tu DMTK voi chi_tiet=1
2. **Ngoai te:** ComboBoxNT, hien thi ten ngoai te
3. **Ty gia:** Tu dong lay tu ty_gia ngan hang

---

## Mapping PHP

### 1. Model

```php
// diepxuan/laravel-simba/src/Models/GL/GLNB.php
namespace Diepxuan\Simba\Models\GL;

class GLNB extends Model
{
    protected $table = 'GLNB';
    protected $primaryKey = 'so_ct';
    protected $keyType = 'string';
    public $incrementing = false;
    protected $connection = 'simba';

    protected $fillable = ['so_ct', 'ngay_ct', 'tk', 'ngoai_te', 'ty_gia', 'ty_gia_nt'];
    protected $casts = ['ngay_ct' => 'datetime', 'ty_gia' => 'float', 'ty_gia_nt' => 'float'];
}
```

---

## Dependencies

| Loai | Package | File | Ghi chu |
|------|---------|------|---------|
| Model | laravel-simba | GLNB.php | Chinh |
| Model | laravel-simba | DMTK.php | Tai khoan |

---

## Progress Checklist

- [x] Phan tich yeu cau & review DLL
- [ ] Tao Stored Procedure classes
- [x] Tao Model GLNB
- [x] Tao Livewire Components
- [x] Tao Views
- [x] Them Routes
- [ ] Test CRUD operations
---
## Audit Status
- **Ngày audit:** 2026-05-10
- **Kết quả:** PENDING — spec đầy đủ, chưa implement

## Portal Update 2026-05-15

- Đã mở route shell `gl.vch.nb1` theo active menu `02.10.17`.
- `SiDmCt.md` có `ma_ct = NB1` nhưng để trống `ph/ct`; Portal không bịa tên `ph/ct`.
- `sysVoucherInfo.md` xác nhận bảng `GLNB`, nên shell hiển thị theo `table_ph/table_ct = GLNB`.
- Đã thêm model wrapper `Diepxuan\Simba\Models\GlNb` trỏ về `SModel\GlNbModel`.
- CRUD/execute vẫn bị chặn cho đến khi đối chiếu đủ payload, validation và stored procedure từ `simba-docs`.

## Portal implementation status

- **Status:** DONE (2026-12-27) — component `Gl\Vch\Glnb` + route `gl.vch.glnb`, verify browser thật (200, 10 cột, **0 dòng** — đúng dữ liệu: `GlNb` = 0 dòng). CRUD chưa port.
- **Source:** `docs/project/simba-router-menu-matrix.md`, `SimbaRouteRegistry` / registry tương ứng.
- **Note:** Không code lại route đã có; execute SP/write vẫn chỉ mở khi metadata payload đã audit đủ.


---

## Kiem tra 2026-12-21 — BLOCKED

- Bang `GlNb`: bang `GlNb` **0 dong**
- SP wrapper co san nhung tra **0 dong** khi dung cty 001 (cong ty portal dang chay)
- Khong the verify "hien thi dung N dong" theo §2.7 (du lieu rong / khac cty)
- **Cho Sep**: nhap du lieu cho cty 001, hoac xac nhan doi sang cty 002

---

## Port component (2026-12-27) — task 284 → task 518 (BLOCKED → DONE)

### Đã làm

- Component `Gl\Vch\Glnb` — đọc `asGLGetNB` (**3 tham số** `@pMa_cty, @pStt_rec, @pStruct`)
- View `gl/vch/glnb.blade.php` (**10 cột**): Số CT · Ngày CT · TK · Diễn giải ·
  Mã NT · PS Nợ · PS Nợ NT · PS Có · PS Có NT
- Route `gl.vch.glnb` (menu `02.10.17`)
- Task doc: Status **BLOCKED → DONE**

### 🔑 Nguồn binding: `sysDAOInfo`

table `GLNB` → get_sp **`asGLGetNB`**, ins `asGLInsNB`, upd `asGLUpdNB`,
del `asGLDelNB`.

### Dữ liệu thật (cty 001)

| Nguồn | Số dòng |
|---|---:|
| `GlNb` | **0** |
| `asGLGetNB` (`pMa_cty='001', pStt_rec='', pStruct='0'`) | **0** |

### Bảng `GlNb` (17 cột)

ma_cty, ma_ct, stt_rec, so_ct, ngay_ct, ma_nt, ty_gia, tk, dien_giai, ps_co,
ps_co_nt, ps_no, ps_no_nt, luser, ldate, cuser, cdate

### Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/gl/vch/glnb → 200
component catalog::gl.vch.glnb
headers: # | Số CT | Ngày CT | TK | Diễn giải | Mã NT | PS Nợ | PS Nợ NT
  | PS Có | PS Có NT
rows: 0 ("Không có chứng từ ngoại bảng nào."), errorMessage=null
```
