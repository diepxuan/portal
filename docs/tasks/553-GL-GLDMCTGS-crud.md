# Task 553: GLDMCTGS — Sửa sai **report → CRUD dictionary** + 13 cột theo ảnh SimbaERP

- **API docs:** [api/472.md](../api/472.md) — CRUD GLDMCTGS (asGLIns/Upd/DelDMCTGS) (2026-12-28)

## Nhóm: GL — khai báo cách đánh chứng từ ghi sổ (menu 02.20.02)

## Mục tiêu
🔑 **Sửa sai nghiệp vụ** (giống task 523–526 CA voucher): `frmGLDMCTGS` kế thừa
`frmDMView` (dictionary CRUD) nhưng Portal port thành **report** (`AbstractReport`)
chỉ đọc → không thể Mới/Sửa/Xoá.

## Trạng thái

- **Status:** DONE (2026-12-27) — `Gl\Rpt\Gldmctgs` viết lại thành CRUD (giữ
  route `gl.rpt.gldmctgs`); verify browser thật (200, 11 cột, **26 dòng**, modal Sửa)
- **Ảnh đối chiếu:** `gldmctgs-khai-bao-cach-danh-chung-tu-ghi-so.webp` + `...-moi.webp`
- **Trước (task 472):** report shell (`AbstractReport`), chỉ đọc + xuất CSV

## 🔑 Bằng chứng DLL (reversed)

`simba-docs/decompiled/asia/GLDMCTGS.dll/.../frmGLDMCTGS.cs`:
```csharp
public class frmGLDMCTGS : frmDMView
{
    ((Control)cmdPrint).Visible = false;
    ((Control)cmdChgCode).Visible = false;
    ((Control)cmdAdd).Location = ((Control)cmdDel).Location;
    ((Control)cmdEdit).Location = ((Control)cmdChgCode).Location;
    ((Control)cmdDel).Location = ((Control)cmdPrint).Location;
}
```
→ **Mới/Sửa/Xoá** (KHÔNG Đổi mã, KHÔNG In). Kế thừa `frmDMView` = dictionary.

## 🔑 Ảnh SimbaERP vs Portal UI

| | SimbaERP (ảnh) | Portal cũ | Portal mới |
|---|---|---|---|
| Loại | **dictionary CRUD** (`frmDMView`) | report shell | **Livewire CRUD** |
| Cột | **13 cột**: tag, Mã ctừ, TK, Tên ctừ ghi sổ, Số hiệu, Số ngày, KSD, Ngày tạo, Người tạo, Ngày sửa cuối, Người sửa cuối | report columns động | **11 cột + Thao tác** |
| Nút | **Mới · Sửa · Xoá** (KHÔNG Đổi mã/In) | chỉ Thực hiện + Xuất Excel | **Mới · Sửa · Xoá** |
| Dữ liệu | **26 dòng** cả 2 cty | 26 dòng | 26 dòng — khớp ảnh |

## 🔑 SP (từ `sysDAOInfo` table `GLDMCTGS`)

| SP | Param | Vai trò |
|---|---:|---|
| `asGLGetDMCTGS` | 2 (`@pMa_cty, @pMa_ct`) | đọc — `LEFT JOIN gldmtk b` lấy `ten_tk` → **26 dòng cty 001 & 002** |
| `asGLInsDMCTGS` | 10 | thêm |
| `asGLUpdDMCTGS` | 10 | sửa |
| `asGLDelDMCTGS` | 3 (`@pRet`) | xoá — `afChkExistsCodeDict` → **pRet=50004** nếu chứng từ đã dùng |

## Dữ liệu thật (cty 001) — khớp ảnh

**26 dòng**: AP4 (Bù trừ công nợ, GL, stt 4), AR4 (Bù trừ công nợ), CA1–CA4
(Phiếu thu/chi/báo có/báo nợ), CO1–CO3, FA1–FA2, GL1/GL3, IN1–IN5, PO3–PO7,
SO3–SO5... — `ngay=30`, `so_hieu` GL/PT/PC/BC/BN/KC/PB/PN/PX/HDM/HDB.

## Đã làm

1. `Gl\Rpt\Gldmctgs` — viết lại từ `AbstractReport` → **Livewire CRUD**
   (`openCreate/openEdit/save/confirmDelete/deleteItem`), giữ nguyên route
   `gl.rpt.gldmctgs` (metadata menuid 02.20.02)
2. View `gl/rpt/gldmctgs.blade.php` → 11 cột + Mới/Sửa/Xoá + modal + xác nhận Xoá
3. Cập nhật task doc 472 + task doc 553 mới
4. `GldmctgsQuery` vẫn dùng cho API `api.v1.gl.rpt.gldmctgs` (không đổi contract)

## Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/gl/rpt/gldmctgs → 200
  headers: STT | Mã ctừ | TK | Tên ctừ ghi sổ | Số hiệu | Số ngày | KSD |
           Ngày tạo | Người tạo | Ngày sửa cuối | Người sửa cuối
  rows: 26, btns: ["Mới","Sửa","Xoá"]
  bấm "Sửa" → heading "Khai báo chứng từ ghi sổ [Sửa]",
    labels: Mã ctừ, Số hiệu, Tên ctừ ghi sổ, TK, Số ngày, STT, Không sử dụng
```

## 🐛 Bug đã fix trong lúc verify

Lần đầu HTTP 500: **"Using $this when not in object context"** — closure `static fn`
bên trong `filter()` dùng `$this->pMa_ct`. Đã tách `$needle` ra biến ngoài closure.

## Ghi chú

- Chỉ verify **mở modal** — không ghi thật DB production.
- Đây là lần thứ 5 phát hiện **"dictionary bị port thành report"** (sau CA1–CA4
  tasks 523–526).
