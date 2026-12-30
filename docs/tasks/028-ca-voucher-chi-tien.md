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
| CA2PH | Phieu chi header |
| CA2CT | Phieu chi chi tiet |
| CA2TAIN | Thuế đầu vào |

## Cấu trúc dữ liệu

| Bảng | Mô tả | Loại |
|------|--------|------|
| CA2PH | Phiếu chi header | Header |
| CA2CT | Phiếu chi chi tiết | Detail |
| CA2TAIN | Thuế đầu vào | Tax |

## Stored Procedures

| SP Name | Mô tả |
|---------|-------|
| `CA2PH_Get` | Lấy danh sách phiếu chi |
| `CA2PH_Insert` | Thêm phiếu chi header |
| `CA2PH_Update` | Cập nhật phiếu chi header |
| `CA2PH_Delete` | Xóa phiếu chi header |
| `CA2CT_Insert` | Thêm dòng chi tiết |
| `CA2CT_Delete` | Xóa dòng chi tiết |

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

## Cập nhật (2026-12-28 — task 609): lưới chi tiết 9 cột + header theo ảnh

Ảnh `cavchca2-phieu-chi.webp` + DLL `frmCaVchCA2` (dòng 1312-1328) có 14 cột chi
tiết (2 cột `Visible=false`): `TK, Tên tài khoản, Ps nợ, Ps nợ VNĐ, Mã KH, Tên
khách, Dư, Diễn giải, Hạn HƯ, B.phận, Phí, H.đồng, Khế ước, SPCT`.
Portal trước chỉ 4 cột (`TK Nợ / Diễn giải / Số dư / Số tiền`).
`Cavchca2Edit::render()` truyền thêm `$pKh` + `$pTkCo`; view đổi "TK có" →
"Tài khoản có" + thêm dòng "Tên khách hàng"; lưới chi tiết 4 → 9 cột
(`TK, Diễn giải, Số dư, Số tiền, Mã KH, B. phận, Phí, H. đồng, SPCT`).
Verify browser: th 9 cột; row0 `1331 | 0 | 0 | CCVINA`.
Còn thiếu: cột `Tên tài khoản`/`Ps nợ`/`Ps nợ VNĐ`/`Tên khách`/`Dư`, tab Thuế,
nút VAT NK/Copy, tổng Thuế GTGT/Thanh toán.
