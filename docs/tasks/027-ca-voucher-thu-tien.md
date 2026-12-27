# Task 027: CA - Voucher thu tien

- **Status:** DONE (2026-12-21) — component `Ca\Vch\Cavchca1` (route `ca.vch.cavchca1`)
- **API docs:** [api/027.md](../api/027.md) — (2026-12-12)

## Thong tin co ban

| Thuoc tinh | Gia tri |
|------------|---------|
| **DLL** | CAVchCA1.dll |
| **Module** | CA (Cash & Banking) |
| **Loai** | Voucher |
| **Trang thai** | Da phan tich |
| **Ma CT** | CA1 |

## Mo ta chuc nang

Nhap chung tu thu tien mat/chuyen khoan (Phieu thu).

## Form classes

| Class | Ke thua | Muc dich |
|-------|---------|----------|
| frmCaVchCA1 | frmVoucher | Form nhap lieu chinh |
| frmCAVchCA1Find | - | Form tim kiem |

## Controls - Header

| Control | Type | DataField | Mo ta |
|---------|------|-----------|-------|
| txtMa_Kh | AsTextBox | Ma_Kh | Ma khach hang |
| txtDien_giai | TextBox | Dien_Giai | Dien giai |
| txtTk_No | AsTextBox | tk_no | TK no (TM/NH) |
| cboMa_NT | AsComboBoxNT | ma_nt | Ma ngoai te |
| txtTy_gia | AsTextNumeric | ty_gia | Ty gia |
| txtT_tien_Nt | AsTextNumeric | t_tien_nt | Tong tien NT |
| txtT_Tien | AsTextNumeric | t_tien | Tong tien |

## Controls - Detail Grid

| Column | Type | Mo ta |
|--------|------|-------|
| dgvcTk | DataGridViewAsTextBoxColumn | TK co |
| dgvcPs_co_nt | DataGridViewAsTextNumericColumn | PS co NT |
| dgvcPs_co | DataGridViewAsTextNumericColumn | PS co VND |
| dgvcMa_kh | DataGridViewAsTextBoxColumn | Ma KH |
| dgvcDien_giai | DataGridViewTextBoxColumn | Dien giai |

## CSDL

| Bang | Mo ta |
|------|-------|
| **CaPh1** | Phieu thu header |
| **CaCt1** | Phieu thu chi tiet |

## Cấu trúc dữ liệu

| Bảng | Mô tả | Loại |
|------|--------|------|
| **CaPh1** | Phiếu thu header | Header |
| **CaCt1** | Phiếu thu chi tiết | Detail |

## Stored Procedures

| SP Name | Mô tả |
|---------|-------|
| `asCAFilt1` (list) | Lấy danh sách phiếu thu |
| `asCAInsPH1` / `asCAUpdPH1` / `asCADelPH1` | Thêm phiếu thu header |
| `asCAUpdPH1` | Cập nhật phiếu thu header |
| `asCADelPH1` | Xóa phiếu thu header |
| `asCAInsCT1` | Thêm dòng chi tiết |
| `asCAUpdCT1` | Cập nhật dòng chi tiết |
| `asCADelCT1` | Xóa dòng chi tiết |

## Business Logic

1. **Cân đối**: Tổng PS Có = Tổng phát sinh Nợ trên lưới
2. **Tỷ giá**: Tự động load tỷ giá theo mã ngoại tệ
3. **Tính VND**: Tổng VND = Tổng NT × Tỷ giá
4. **Validate**: Bắt buộc nhập TK Nợ, số tiền > 0

## Mapping PHP

```php
// diepxuan/laravel-catalog/src/Http/Livewire/CA/Vouchers/Phieuthu.php
namespace Diepxuan\Catalog\Http\Livewire\CA\Vouchers;

class Phieuthu extends Component
{
    const MA_CT = 'CA1';

    public function render(): View
    {
        return view('catalog::ca.vouchers.phieu-thu');
    }
}
```

## Dependencies

| Package | Module | Mô tả |
|---------|--------|--------|
| diepxuan/catalog | CA | Module tiền mặt/ngân hàng |
| diepxuan/system | Commons | AutoCode, FormatDate |
| diepxuan/system | Lookup | Tra cứu TK, KH |

## Progress Checklist

- [x] Phan tich DLL
- [ ] Tim kiem mapping SP
- [ ] Tao Model CA1PH, CA1CT
- [ ] Tao Livewire Phieuthu
- [ ] Tao View
- [ ] Test CRUD
---
## Audit Status
- **Ngày audit:** 2026-05-10
- **Kết quả:** PENDING — spec đầy đủ, chưa implement
\n## Portal implementation status\n\n- **Status:** DONE (route/component exists)\n- **Source:** SimbaRouteRegistry voucher mapping CA1/CA2/CA4 and existing Cash Livewire screens.\n


---

## Xác nhận lại 2026-12-21 — DONE

- **Component:** `Ca\Vch\Cavchca1`
- **Route:** `ca.vch.cavchca1`
- **Menu:** `04.10.02` — Phiếu thu
- **Bằng chứng browser thật:** HTTP 200, component render thật, **126 dòng (header "Tiền mặt")**

> Doc này ghi `SHELL_ONLY` từ trước, nhưng component **đã được port** ở đợt
> trước (scan cũ bỏ sót vì DLL ghi dạng bảng `| **DLL** |`). Đã verify lại và
> cập nhật DONE.

---

## 🔑 SỬA TÊN BẢNG/SP SAI (2026-12-27 — task 534)

Spec cũ ghi **bảng `CA1PH`/`CA1CT`** và **SP `CA1PH_Get`, `CA1PH_Insert`,
`CA1PH_Update`, `CA1PH_Delete`, `CA1CT_Insert`, `CA1CT_Delete`** — **KHÔNG TỒN
TẠI** trong DB Simba.

### Tên thật (từ `sysVoucherInfo` + `sysDAOInfo`)

| | Spec cũ (sai) | Tên đúng |
|---|---|---|
| Bảng header | `CA1PH` | **`CaPh1`** |
| Bảng chi tiết | `CA1CT` | **`CaCt1`** |
| SP danh sách | `CA1PH_Get` | **`asCAFilt1`** (2 tham số `@pKeyPh, @pKeyCt`) |
| SP header get/ins/upd/del | `CA1PH_Insert`... | **asCAGetPH1/asCAInsPH1/asCAUpdPH1/asCADelPH1** |
| SP detail get/ins/upd/del | `CA1CT_Insert`... | **asCAGetCT1/asCAInsCT1/asCAUpdCT1/asCADelCT1** |

### Dữ liệu thật (cty 001)

| Bảng | Số dòng |
|---|---:|
| `CaPh1` | 78.819 (CA1) + 325 (CA3) |

### Component Portal

`Ca\Vch\Cavchca1` + `Ca\Vch\Cavchca1Edit` — verify browser 2026-12-27
(task 524).
