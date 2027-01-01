# Task 518: GL — Chứng từ ngoại bảng (GLNB)

- **API docs:** [api/561.md](../api/561.md) — CRUD GlNb chứng từ ngoại bảng NB1 (asGLIns/Upd/DelNB) (2026-12-28)

## Nhóm: GL (Sổ cái tổng hợp) — chứng từ

## Mục tiêu
Tạo màn hình Portal cho menu **02.10.17** "Chứng từ ngoại bảng" (`GLNB`,
type=1, active=1) — menu active chưa có component/task doc.

## Trạng thái

- **Status:** DONE (2026-12-27) — component `Gl\Vch\Glnb` + route
  `gl.vch.glnb`, verify browser thật (200, **0 dòng** cty 001)
- **Menu:** `02.10.17` (type=1, active=1)
- **DLL:** `GLNB`
- **SP đọc:** `asGLGetNB` (**3 tham số** `@pMa_cty, @pStt_rec, @pStruct`)
- **Nguồn binding:** `sysDAOInfo` table `GLNB`

## Dữ liệu thật (cty 001)

| Nguồn | Số dòng |
|---|---:|
| `GlNb` | **0** |
| `asGLGetNB` | **0** |

## Giao diện (10 cột)

Số CT · Ngày CT · TK · Diễn giải · Mã NT · PS Nợ · PS Nợ NT · PS Có · PS Có NT

## Việc đã làm

1. `Gl\Vch\Glnb` (đọc `asGLGetNB`, filter JS trên so_ct/tk/dien_giai)
2. View `gl/vch/glnb.blade.php`
3. Task doc 284 (BLOCKED → DONE) + task doc 518 mới

## SP CRUD (sysDAOInfo GLNB)

`asGLInsNB`, `asGLUpdNB`, `asGLDelNB` — **chưa port**.

## Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/gl/vch/glnb → 200
component catalog::gl.vch.glnb
headers: # | Số CT | Ngày CT | TK | Diễn giải | Mã NT | PS Nợ | PS Nợ NT
  | PS Có | PS Có NT
rows: 0 ("Không có chứng từ ngoại bảng nào."), errorMessage=null
```
