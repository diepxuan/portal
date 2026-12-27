# Task 028: CA - Voucher chi tien

- **Status:** DONE (2026-12-21) — component `Ca\Vch\Cavchca2` (route `ca.vch.cavchca2`)
- **API docs:** [api/028.md](../api/028.md) — (2026-12-12)

## Thong tin co ban

| Thuoc tinh | Gia tri |
|------------|---------|
| **DLL** | CAVchCA2.dll |
| **Module** | CA (Cash & Banking) |
| **Loai** | Voucher |
| **Trang thai** | Da phan tich |
| **Ma CT** | CA2 |

## Mo ta chuc nang

Nhap chung tu chi tien mat/chuyen khoan (Phieu chi).

## Form classes

| Class | Ke thua | Muc dich |
|-------|---------|----------|
| frmCaVchCA2 | frmVoucher | Form nhap lieu chinh |
| frmCaVchCA2Find | - | Form tim kiem |

## Controls - Header

| Control | Type | DataField | Mo ta |
|---------|------|-----------|-------|
| txtMa_Kh | AsTextBox | Ma_Kh | Ma khach hang |
| txtDien_giai | TextBox | Dien_Giai | Dien giai |
| txtTk_Co | AsTextBox | tk_co | TK co (TM/NH) |
| cboMa_NT | AsComboBoxNT | ma_nt | Ma ngoai te |
| txtTy_gia | AsTextNumeric | ty_gia | Ty gia |
| txtT_tien_Nt | AsTextNumeric | t_tien_nt | Tong tien NT |
| txtT_tt_Nt | AsTextNumeric | t_tt_nt | Tong TT NT |
| tabTax | TabPage | - | Tab thue |

## Controls - Detail Grid

| Column | Type | Mo ta |
|--------|------|-------|
| dgvcTk | DataGridViewAsTextBoxColumn | TK no |
| dgvcPs_no_nt | DataGridViewAsTextNumericColumn | PS no NT |
| dgvcPs_no | DataGridViewAsTextNumericColumn | PS no VND |
| dgvcMa_kh | DataGridViewAsTextBoxColumn | Ma KH |

## CSDL

| Bang | Mo ta |
|------|-------|
| **CaPh2** | Phieu chi header |
| **CaCt2** | Phieu chi chi tiet |
| CA2TAIN | Thuế đầu vào |

## Cấu trúc dữ liệu

| Bảng | Mô tả | Loại |
|------|--------|------|
| **CaPh2** | Phiếu chi header | Header |
| **CaCt2** | Phiếu chi chi tiết | Detail |
| CA2TAIN | Thuế đầu vào | Tax |

## Stored Procedures

| SP Name | Mô tả |
|---------|-------|
| `asCAFilt2` (list) | Lấy danh sách phiếu chi |
| `asCAInsPH2` / `asCAUpdPH2` / `asCADelPH2` | Thêm phiếu chi header |
| `asCAUpdPH2` | Cập nhật phiếu chi header |
| `asCADelPH2` | Xóa phiếu chi header |
| `asCAInsCT2` | Thêm dòng chi tiết |
| `asCADelCT2` | Xóa dòng chi tiết |

## Business Logic

1. **Cân đối**: Tổng PS Nợ = Tổng phát sinh Có trên lưới
2. **Thuế đầu vào**: Tab thuế để nhập thông tin khấu trừ thuế GTGT
3. **Tỷ giá**: Tự động load theo mã ngoại tệ
4. **Validate**: Bắt buộc nhập TK Có, số tiền > 0

## Mapping PHP

```php
// diepxuan/laravel-catalog/src/Http/Livewire/CA/Vouchers/Phieuchi.php
namespace Diepxuan\Catalog\Http\Livewire\CA\Vouchers;

class Phieuchi extends Component
{
    const MA_CT = 'CA2';

    public function render(): View
    {
        return view('catalog::ca.vouchers.phieu-chi');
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
- [ ] Tao Model CA2PH, CA2CT
- [ ] Tao Livewire Phieuchi
- [ ] Tao View (có tab thuế)
- [ ] Test CRUD
---
## Audit Status
- **Ngày audit:** 2026-05-10
- **Kết quả:** PENDING — spec đầy đủ, chưa implement
\n## Portal implementation status\n\n- **Status:** DONE (route/component exists)\n- **Source:** SimbaRouteRegistry voucher mapping CA1/CA2/CA4 and existing Cash Livewire screens.\n


---

## Xác nhận lại 2026-12-21 — DONE

- **Component:** `Ca\Vch\Cavchca2`
- **Route:** `ca.vch.cavchca2`
- **Menu:** `04.10.05` — Phiếu chi
- **Bằng chứng browser thật:** HTTP 200, component render thật, **3 dòng**

> Doc này ghi `SHELL_ONLY` từ trước, nhưng component **đã được port** ở đợt
> trước (scan cũ bỏ sót vì DLL ghi dạng bảng `| **DLL** |`). Đã verify lại và
> cập nhật DONE.

---

## 🔑 SỬA TÊN BẢNG/SP SAI (2026-12-27 — task 534)

Spec cũ ghi **bảng `CA2PH`/`CA2CT`** và **SP `CA2PH_Get`, `CA2PH_Insert`,
`CA2PH_Update`, `CA2PH_Delete`, `CA2CT_Insert`, `CA2CT_Delete`** — **KHÔNG TỒN
TẠI** trong DB Simba.

### Tên thật (từ `sysVoucherInfo` + `sysDAOInfo`)

| | Spec cũ (sai) | Tên đúng |
|---|---|---|
| Bảng header | `CA2PH` | **`CaPh2`** |
| Bảng chi tiết | `CA2CT` | **`CaCt2`** |
| SP danh sách | `CA2PH_Get` | **`asCAFilt2`** (2 tham số `@pKeyPh, @pKeyCt`) |
| SP header get/ins/upd/del | `CA2PH_Insert`... | **asCAGetPH2/asCAInsPH2/asCAUpdPH2/asCADelPH2** |
| SP detail get/ins/upd/del | `CA2CT_Insert`... | **asCAGetCT2/asCAInsCT2/asCAUpdCT2/asCADelCT2** |

### Dữ liệu thật (cty 001)

| Bảng | Số dòng |
|---|---:|
| `CaPh2` | 2.390 (CA2) + 2.181 (CA4) |

### Component Portal

`Ca\Vch\Cavchca2` + `Ca\Vch\Cavchca2Edit` — verify browser 2026-12-27
(task 525).
