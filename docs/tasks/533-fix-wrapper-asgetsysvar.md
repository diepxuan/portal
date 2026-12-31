# Task 533: Fix wrapper `AsGetSysVar` gửi `[]` rỗng (SP cần 3 tham số)

## Nhóm: SI (Hệ thống) — fix bug wrapper SP

## Mục tiêu
Sửa **BUG** wrapper `AsGetSysVar::call()` gửi **`[]` rỗng** dù SP cần **3 tham số**
`@pMa_cty, @pPhan_he, @pLanguage` → SQL luôn lỗi.

## Trạng thái

- **Status:** DONE (2026-12-27) — fix wrapper (thêm 3 key), verify `AsGetSysVar`
  không còn lỗi SQL (trả **0 dòng** cho mọi `pPhan_he` — đúng dữ liệu)
- **Loại:** Bug fix
- **Nguồn phát hiện:** audit wrapper (task 520) + kiểm `asGetSysVar` (task 085)

## 🔑 BUG

```php
return ProcedureCaller::call('asGetSysVar', [

], $connection);
```

→ SQL error: **"Procedure or function 'asGetSysVar' expects parameter '@pMa_cty',
which was not supplied."**

## Fix

```php
return ProcedureCaller::call('asGetSysVar', [
    'pMa_cty' => $paramObj->pMa_cty ?? null,
    'pPhan_he' => $paramObj->pPhan_he ?? null,
    'pLanguage' => $paramObj->pLanguage ?? null,
], $connection);
```

## Sau fix — kết quả gọi thật (cty 001)

| `pPhan_he` | Số dòng |
|---|---:|
| SO | **0** |
| SI | **0** |
| PO | **0** |
| FA | **0** |
| IN | **0** |

**Vẫn 0 dòng** — nguyên nhân đã biết (từ plan đợt trước): SP `asGetSysVar`
`INNER JOIN sys.extended_properties WHERE NAME='AS_User_Editable'` — bảng
extended property này **không có row** → SP luôn trả 0 dòng.

→ **KHÔNG phải do wrapper nữa** (bug missing-params đã hết). 5 menu `SISysvars`
(06.90.56, 10.90.80, 14.90.38, 20.90.17, 90.10.05) vẫn **BLOCKED thật** vì
thiếu extended property (chờ Sếp/DBA).

## Ảnh SimbaERP 14.2: `smks-khoa-so-lieu.webp`

Ảnh này là màn **Khoá sổ liệu** (modal: Năm tài chính 2026 + "Khoá sổ đến ngày
01/08/2026" + Thực hiện/Huỷ) — **không** phải SISysvars.
→ KHÔNG dùng ảnh này cho task 085 (SISysvars).

## Bằng chứng (container, cty 001)

```
AsGetSysVar::call(['pMa_cty'=>'001','pPhan_he'=>'SO','pLanguage'=>'vi'])
  → 0 dòng (trước fix: SQL error "expects parameter '@pMa_cty'")
AsGetSysVar::call(phân hệ SI/PO/FA/IN) → 0 dòng (không lỗi)
```
