# Task 557: SIDMCT — Bổ sung form **Sửa** (không Mới/Xoá/Đổi mã theo DLL) + 20 cột

- **API docs:** [api/477.md](../api/477.md) — EDIT-ONLY: chỉ PUT Sidmct (asSIUpdDMCT), không POST/DELETE (2026-12-28)

## Nhóm: SI — khai báo các màn hình nhập chứng từ (menu 90.10.02)

## Mục tiêu
Đối chiếu **DLL** `SIDMCT.dll` + `sysDAOInfo` với UI Portal (task 477 read-only
10 cột) → port màn hình Sửa.

## Trạng thái

- **Status:** DONE (2026-12-28) — `Si\Vch\Sidmct` bổ sung `openEdit/save` +
  **20 cột**; verify browser thật (200, 31 dòng, chỉ nút In + Sửa)
- **Trước (task 477):** read-only 10 cột
- **KHÔNG có ảnh SimbaERP** — đối chiếu **DLL + SP + `sysDAOInfo`**

## 🔑 Bằng chứng DLL (reversed) — chỉ **Sửa**, KHÔNG Mới/Xoá/Đổi mã

`simba-docs/decompiled/asia/SIDMCT.dll/AsiaERP.UserInterface/frmSIDMCT.cs`:
```csharp
public class frmSIDMCT : frmDMView
{
    // InitializeComponent():
    cmdChgCode.Visible = false;
    cmdDel.Visible = false;
    cmdAdd.Visible = false;
    // cmdEdit, cmdSearch, cmdPrint, cmdClose → visible
}
```
→ **Sửa · Tìm · In · Thoát**. Đây là danh mục điều khiển TOÀN BỘ màn hình chứng
từ nên SimbaERP **khoá thêm/xoá**.

Form sửa `frmSIDMCTEdit : frmDMEdit` — **22 field binding**:
`ma_ct, ma_ct_me, vn_pattern, phan_he, vn_prefix, vn_sequence, vn_postfix,
so_lien, stt_nkc, stt_ntxt, ten_ct, tk_co, tk_no, loc_nsd, bp, lo, phi, spct, vv,
Vn_width, kieu_trung_so_ct` — `txtMa_ct.Enabled = false` (mã CT khoá khi sửa).

## 🔑 SP (từ `sysDAOInfo` table `SIDMCT`)

| SP | Param | Vai trò |
|---|---:|---|
| `asSIGetDMCT` | 5 (`@pMa_cty, @pMa_ct, @pPhan_he, @pLanguage, @pStruct`) | đọc — `left join sidmctResX b ... where ... and sd='1'` → **31 dòng cty 001** |
| `asSIInsDMCT` | 30 | thêm (không port — DLL khoá) |
| `asSIUpdDMCT` | 32 (`+ pVn_postfix, pLanguage`) | **sửa** |
| `asSIDelDMCT` | 3 (`@pMa_cty, @pMa_ct, @pRet`) | xoá (không port — DLL khoá) |

## Đã làm

1. `Si\Vch\Sidmct` — thêm `openEdit/save/cancelForm` + 20 cột (Mã CT, Phân hệ,
   Tên chứng từ, CT mẫu, TK nợ, TK có, Mã NT, Số liên, Tiền tố, Số TT, Hậu tố,
   Mẫu số CT, Độ rộng, Menu, SD, SP post, SP process, Ph, Nxt) + nút In
2. View `si/vch/sidmct.blade.php` — 20 cột + nút **Sửa** duy nhất + modal 29 field
3. Task doc 557 mới

## Bằng chứng verify browser thật (2026-12-28, cty 001)

```
/simba/si/vch/sidmct → 200
  headers: # | Mã CT | Phân hệ | Tên chứng từ | CT mẫu | TK nợ | TK có | Mã NT |
           Số liên | Tiền tố | Số TT | Hậu tố | Mẫu số CT | Độ rộng | Menu | SD |
           SP post | SP process | Ph | Nxt
  rows: 31, btns: ["In","Sửa"]  ← KHÔNG Mới / KHÔNG Xoá / KHÔNG Đổi mã (đúng DLL)
  bấm "Sửa" → heading "Khai báo màn hình chứng từ [Sửa]", labels 29 field
```

## Ghi chú

- Chỉ verify **mở form** — không ghi thật DB production.
- `asSIInsDMCT`/`asSIDelDMCT` có tồn tại nhưng **DLL khoá** → không port.
- 5 menu cùng DLL `SIDMCT` (`02.90.14`, `04.90.14`, `06.90.53`, `10.90.83`,
  `14.90.41`) đều **active=0** — chờ Sếp bật.
