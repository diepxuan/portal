# Task 617: CARptTMNH02 — sửa tài khoản mặc định 331 → 112 (Sổ tiền gửi ngân hàng)

## Nhóm: CA — báo cáo tiền mặt/ngân hàng (menu 04.20.05)

## Chỉ đạo nghiệp vụ của Sếp (2026-12-28)

> "cái này em tự điều chỉnh cho anh, nếu là công nợ thì 331, bán hàng thu tiền
> thì 111, 112 là tài khoản"

Quy tắc tài khoản:

- **331** = tài khoản **công nợ phải trả** nhà cung cấp.
- **111** = **tiền mặt**, dùng cho nghiệp vụ bán hàng thu tiền / quỹ.
- **112** = **tiền gửi ngân hàng**.

## Sai lệch

Component `Ca/Rpt/Carpttmnh02` (route `ca.rpt.carpttmnh02`, menu
`04.20.05` **"Sổ tiền gửi ngân hàng"**, DLL `CARptTMNH02`, SP
`asCARptTMNH02`) đang để:

```php
public string $pTk = '331';   // SAI: 331 là công nợ, không phải tiền gửi NH
```

Đây là mặc định không đúng nghiệp vụ: màn tiền gửi ngân hàng phải lọc TK 112.
Docblock wrapper `AsCARptTMNH02` cũng ghi `@pTk Default '112'`, và ảnh filter
Simba (`carpttmnh02-so-tien-gui-ngan-hang.webp`) ghi tài khoản `111` cho kỳ
tháng 1 — nhưng ảnh đó là một lần lọc tay cụ thể; metadata menu/report và bản
chất màn hình là tiền gửi ngân hàng → 112.

## Bằng chứng SP thật (cty 001, kỳ 12/2026, pMaNt=VND)

`asCARptTMNH02` có 5 tham số `@pMa_Cty,@pTk,@pNgay1,@pNgay2,@pMaNt`. So sánh
cùng kỳ chỉ đổi `pTk`:

| pTk | Số dòng | Mẫu dòng | Nghĩa |
|---|---:|---|---|
| `331` | 27 | `331/1111/CA2/PC00020`; `331/1561/PO3/HDMH00214` | Sổ công nợ phải trả NCC (CA2/PO3) |
| `112` | 16 | `11211/331/CA4/BN00021`; `11211/331/CA4/BN00020` | Tiền gửi ngân hàng (CA4, TK 11211 đối ứng 331) |
| `111` | 139 | `1111/131/CA1/PT0437`; `1111/131/CA1/PT0438` | Quỹ tiền mặt / bán hàng thu tiền (CA1) |

Metadata: `sysmenu` menu `04.20.05` short_name "Sổ tiền gửi ngân hàng",
dllName `CARptTMNH02`; `sysReportInfo` menuid `04.20.05`, ma_mau `01`,
spname `asCARptTMNH02`, rptname `CATMNH021.rpt`.

## Trạng thái

- **Status:** DONE (2026-12-28) — đổi mặc định `pTk` từ `'331'` sang `'112'`,
- **API docs:** [api/032.md](../api/032.md) — API TMNH02 mặc định `tk=112` (2026-12-28)
  có comment ghi quy tắc Sếp + bằng chứng; verify browser.

## Đã làm

`diepxuan/laravel-catalog/src/Http/Livewire/Ca/Rpt/Carpttmnh02.php`:

```php
/**
 * Task 617 — mac dinh TK 112 (tien gui ngan hang).
 * 331 = cong no phai tra NCC; 111 = tien mat/ban hang thu tien;
 * 112 = tien gui ngan hang.
 */
public string $pTk = '112';
```

Không đổi payload, không đổi SP; người dùng vẫn nhập TK khác được trên bộ lọc.
CA01 (`Carpttmnh01`) đã để `pTk='111'` — đúng quy tắc tiền mặt, không sửa.
Không có alias component nào `extends Carpttmnh02`.

## Verify browser

`/simba/ca/rpt/carpttmnh02` → 200; ô Tài khoản mặc định `112`; bấm Thực hiện
bảng kết quả trả các dòng tiền gửi ngân hàng (CA4, TK 11211 đối ứng 331),
cột `# | Ngày ghi sổ | Số CT | Ngày CT | Diễn giải | TK Đ/Ư | Thu (gửi vào) |
Chi (rút ra) | Tồn | Mã KH | Tên KH | Mã CT`, không pageerror.

## Ghi chú

- Không ghi thật DB — chỉ gọi SP báo cáo (đọc).
- Ảnh filter Simba ghi `111` là giá trị lọc tay của lần chụp (tháng 1/2026);
  mặc định nghiệp vụ của màn tiền gửi ngân hàng là `112` theo Sếp + docblock
  SP + metadata menu. Nếu Sếp muốn mặc định khác theo từng mẫu báo cáo
  (`ma_mau`), sẽ tách theo alias/`ma_mau` sau.
