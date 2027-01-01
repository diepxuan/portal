# Task 255: GLDKCTGS

- **API docs:** [api/255.md](../api/255.md) — GLDKCTGS list+register (asGLGetDMCTGS/asGLDKCTGS) (2026-12-28)

## Nhom: GL (So cai tong hop)

## Muc tieu
Chuyen doi module dang ky chung tu ghi so (CTGS) tu .NET sang PHP Laravel.

## Chi tiet
- **DLL:** GLDKCTGS.dll
- **Assembly Title:** GLDKCTGS
- **Version:** 1.0.0.0
- **Namespace:** `AsiaErp.UserInterface`
- **Company:** -
- **Ma_ct:** GL

## Cau truc du lieu

### Bang: DMDKyCTGS (Danh muc dang ky chung tu ghi so)

| Truong | Kieu | Chieu dai | Mo ta |
|--------|------|-----------|-------|
| ma_ct | varchar | 10 | Ma chung tu |
| ten_ctgs | nvarchar | 200 | Ten chung tu ghi so |
| so_hieu | varchar | 50 | So hieu chung tu |
| ngay | datetime | - | Ngay chung tu |
| ky_bc | varchar | 10 | Ky bao cao |

### Table Navigation

| Bang | Mo ta | Relationship |
|------|-------|---------------|
| DMCTGS | Danh muc chung tu ghi so | FK ma_ct -> DMCTGS.ma_ct |

---

## Form classes

### 1. frmGLDKCTGS (Form chinh)
- **Ke thua:** frmAsiaRoot
- **Chuc nang:** Dang ky chung tu ghi so theo ky bao cao
- **Controls:**

| Control | Type | Mo ta |
|---------|------|-------|
| cboKyBc | ComboBox | Chon ky bao cao |
| txtNgay1 | AsMaskedTextBox | Tu ngay |
| txtNgay2 | AsMaskedTextBox | Den ngay |
| dgvDKCTGS | DataGridView | Danh sach chung tu |
| cmdThucHien | Button | Thuc hien dang ky |
| cmdThoat | Button | Thoat |

### DataGridView Columns

| Column | Mo ta |
|--------|-------|
| Chon | Checkbox chon chung tu |
| Ma_CT | Ma chung tu |
| TK | Tai khoan |
| Ten_CTGS | Ten chung tu ghi so |
| So_hieu | So hieu chung tu |
| Ngay | Ngay chung tu |

---

## Stored Procedures

| SP Name | Mo ta |
|---------|-------|
| asGLGetDMDKyCTGS | Lay danh sach chung tu can dang ky |
| asGLDkyCTGS | Dang ky chung tu ghi so |

### asGLGetDMDKyCTGS (reference)

```sql
EXEC asGLGetDMDKyCTGS
    @pMa_cty VARCHAR(50) = '001',
    @pKy_bc VARCHAR(10) = NULL,
    @pNgay1 DATETIME = NULL,
    @pNgay2 DATETIME = NULL
```

---

## Business Logic

### Validate Rules

| Rule | Field | Message |
|------|-------|---------|
| Required | ky_bc | 'Ky bao cao khong duoc trong' |
| Valid date range | ngay1, ngay2 | 'Ngay khong hop le' |

### Business Rules

1. **Dang ky theo ky bao cao:**
   - Chon ky (thang/quy/nam)
   - Tu dong lay ngay bat dau va ngay ket thuc theo ky

2. **Chon chung tu dang ky:**
   - Checkbox chon nhieu chung tu
   - Chon tat ca hoac bo chon tat ca

3. **Thuc hien dang ky:**
   - Cap nhat trang thai da dang ky cho chung tu
   - Ghi nhan ngay dang ky

---

## Mapping PHP

### 1. Livewire Component

```php
// diepxuan/laravel-catalog/src/Http/Livewire/GL/Chungtughiso/Dangky.php
namespace Diepxuan\Catalog\Http\Livewire\GL\Chungtughiso;

class Dangky extends Component
{
    const MA_CT = 'GL';

    public ?string $pKyBc = null;
    public ?string $pNgay1 = null;
    public ?string $pNgay2 = null;
    public Collection $pChungtus;
    public array $pSelected = [];

    public function mount(): void
    {
        $this->loadKyBc();
    }

    public function loadChungtus(): void
    {
        // Load tu Stored Procedure asGLGetDMDKyCTGS
    }

    public function register(): void
    {
        // Goi asGLDkyCTGS
    }

    public function render(): View
    {
        return view('catalog::gl.chungtughiso.dangky');
    }
}
```

### 2. Views

```
resources/views/catalog/gl/chungtughiso/
├── dangky.blade.php      (Form dang ky)
└── _chungtu-row.blade.php (Component row)
```

---

## Dependencies

| Loai | Package | File | Ghi chu |
|------|---------|------|---------|
| Component | laravel-catalog | GL/Chungtughiso/Dangky.php | Chinh |
| Model | laravel-simba | DMCTGS.php | Chung tu ghi so |

---

## Progress Checklist

- [ ] Phan tich yeu cau & review DLL
- [ ] Tao Stored Procedure classes
- [ ] Tao Livewire Dangky component
- [ ] Tao Views
- [ ] Them Routes
- [ ] Test chuc nang dang ky
---
## Audit Status
- **Ngày audit:** 2026-05-10
- **Kết quả:** PENDING — spec đầy đủ, chưa implement

## Portal implementation status

- **Status:** SHELL_ONLY — route `gl.task.255` KHONG ton tai trong `route:list`. Chua co man hinh CRUD; can port Livewire component.
- **Route:** `gl.rpt.gldkctgs`

---

## Port màn hình — GLDKCTGS (menu 02.20.05) (2026-12-27)

### Trạng thái mới

- **Status:** DONE — component `Gl\Vch\Gldkctgs` + route `gl.vch.gldkctgs`,
  verify browser thật 2026-12-27 (**26 chứng từ / 14 cột**)
- **Menu:** `02.20.05` — "Đăng ký chứng từ ghi sổ" (`sysMenu.type = 4`!)

### 🔑 PHÁT HIỆN: menu `type = 4` (REPORT) nhưng là màn hình CHỨNG TỪ

`02.20.05` có `sysMenu.type='4'` (REPORT) → `SimbaMenuRouteMetadata.sourceTypeFor()`
trả `TYPE_REPORT` → route `gl.rpt.gldkctgs`, **KHÔNG** tự sinh `gl.vch.*`, và
`sysReportInfo` của menu này **rỗng** (`metadata_missing: report_info`) → **404**.

**Cách giải quyết:** thêm `MENU_ROUTE_OVERRIDES['02.20.05']`:

```php
'02.20.05' => [
    'route_name'  => 'gl.vch.gldkctgs',
    'url'         => '/simba/gl/vch/gldkctgs',
    'source_type' => self::TYPE_VOUCHER,
],
```

### SP nguồn (từ `MsSqlGLDKCTGSDAO.cs` + `frmGLDKCTGS.cs`)

| SP | Tham số | Ghi chú |
|---|---|---|
| **`asGLGetDMCTGS`** | `@pMa_cty, @pMa_ct` | `GetData()` — đọc **`GlDmCtgs`** |
| **`asGLDKCTGS`** | 9 tham số `@pMa_cty, @pThang, @pNam, @pMa_ct, @pTk, @pTen_ctgs, @pSo_hieu, @pNgay, @pRet` (OUTPUT) | `DangKyCTGS()` — đăng ký từng dòng |

⚠️ Task doc cũ ghi sai tên SP (`asGLGetDMDKyCTGS`, `asGLDkyCTGS` — **không tồn
tại** trong DB). Tên thật: `asGLGetDMCTGS` / `asGLDKCTGS`.

### Dữ liệu thật (cty 001)

| Bảng / SP | Số dòng |
|---|---:|
| `GlDmCtgs` | **52** |
| `GlDmCtgsResx` | 136 |
| `GlCtGs` | **0** (chưa đăng ký) |
| `asGLGetDMCTGS @pMa_cty='001', @pMa_ct=''` | **26 dòng / 14 cột** |

Cột: `tag, ma_cty, ma_ct, tk, ten_tk, ten_ctgs, so_hieu, ngay, stt, ksd, cuser,
cdate, luser, ldate`.

### Giao diện (theo form gốc `frmGLDKCTGS`)

Kỳ báo cáo (`pKy_bc`) · Từ ngày / Đến ngày (`pNgay1`, `pNgay2`) · Tìm kiếm
(`pSearch`) · tổng số chứng từ · bảng 6 cột: **Chọn** (checkbox `tag`),
Mã CT, TK, Tên chứng từ ghi sổ, Số hiệu, Ngày · nút **Đăng Ký** (`wire:click="dangKy"`).

### Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/gl/vch/gldkctgs → 200
title: "Đăng ký chứng từ ghi sổ [SimbaERP]"
container .gl-gldkctgs-container present, 27 <tr> (26 chứng từ + header)
```
