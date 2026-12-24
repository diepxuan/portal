# Task 483: GL/CO — Kết chuyển tự động (GLPost2GLKC)

## Nhóm: GL / CO

## Mục tiêu
Port màn hình **Kết chuyển tự động** (DLL `GLPost2GLKC`, 2 menu dùng chung):

| Menu | Route | `par1` (moduleid) |
|---|---|---|
| `02.10.05` | `gl.vch.glpost2glkc` | `GL` |
| `18.10.02` | `co.vch.glpost2glkc` | `CO` |

## Trạng thái

- **Status:** DONE (2026-12-21) — component `Gl\Vch\Glpost2glkc` + alias `Co\Vch\Glpost2glkc`
- **API docs:** [api/483.md](../api/483.md) — READ-ONLY 2 menu (2026-12-12)
- **DLL:** `GLPost2GLKC.dll`
- **SP đọc:** `asGLGetDMKC4KC` (pMa_cty, pModuleid, pStruct)
- **SP ghi (KHÔNG gọi):** `asGLCrtKC`, `asGLDelKC`

## Việc đã làm

1. `Gl\Vch\Glpost2glkc` — base (`MODULE_ID='GL'`), đọc `asGLGetDMKC4KC`
2. `Co\Vch\Glpost2glkc` — alias (`MODULE_ID='CO'`)
3. View `gl/vch/glpost2glkc.blade.php` — bảng 7 cột + module + cảnh báo SP ghi

## 🔑 Phát hiện: DLL `GLPost2GLKC` dùng 3 SP

Đọc `MsSqlGLPost2GLKCDAO.cs` (decompile):

| SP | Vai trò | INSERT/UPDATE |
|---|---|---|
| `asGLGetDMKC4KC` | danh mục bút toán kết chuyển | 0/0 (read) |
| `asGLCrtKC` | **tạo kết chuyển** | 1/2 |
| `asGLDelKC` | **xoá kết chuyển** | 0/0 |

Form gốc dùng `MyMenuInfo.par1` làm moduleid:
```
iGLPost2GLKCDAO.GetDmKC(MyMenuInfo.par2)
iGLPost2GLKCDAO.CreateKc(dataRow, MyMenuInfo.par1, ...)
```

→ `sysMenu.par1` = `GL` / `CO`, `par2` = `GL` / `CO`.

## Bằng chứng verify browser thật (2026-12-21, cty 001)

| Route | component | kết quả | dòng đầu |
|---|---|---:|---|
| `/simba/gl/vch/glpost2glkc` | `catalog::gl.vch.glpost2glkc` | **13** | `Kết chuyển giảm trừ doanh thu \| 521 \| 5111` |
| `/simba/co/vch/glpost2glkc` | `catalog::co.vch.glpost2glkc` | **0** | "Không có bút toán kết chuyển nào cho module CO." |

Header: "Kết chuyển tự động"

### SP `asGLGetDMKC4KC` (pMa_cty, pModuleid, pStruct)

| cty | module GL | module CO |
|---|---:|---:|
| 001 | **13** | 0 |
| 002 | 15 | **1** |

### SP GHI — không gọi

`asGLCrtKC` (pMa_cty, pMa_ct, pNgay1, pNgay2, pTk, pTk_du, pUser, pRet) — **INSERT=1, UPDATE=2**
`asGLDelKC` (pMa_cty, pMa_ct, pngay1, pngay2, pTk, pTk_du, pRet)

→ Màn hình chỉ hiển thị danh mục, **chưa gắn nút tạo/xoá**.

## Ghi chú

- Task 286 (`glpost2glkc`) và task 342 (`co-lien-ket-ket-chuyen`) cùng DLL — trước đây SHELL_ONLY.
- `pStruct='0'` bắt buộc.
- Khác task 470 (`gldmkc` — menu 18.90.17): task đó dùng `asGLGetDMKC`, task này dùng `asGLGetDMKC4KC`.
