# API — Danh mục tài khoản kế toán (GL DMTK)

**Web component:** `Gl\Dict\Gldmtk`
**API controller:** `Api\V1\Gl\Dict\GldmtkController`
**Query:** `Queries\Gl\Dict\GldmtkQuery`
**Resource:** `Http\Resources\V1\Gl\Dict\GldmtkResource`

---

## Checklist API

- [x] `GET    /api/v1/gl/dict/gldmtk` — danh sách (`?search=`)
- [x] `POST   /api/v1/gl/dict/gldmtk` — tạo tài khoản
- [x] `GET    /api/v1/gl/dict/gldmtk/{tk}` — chi tiết
- [x] `PUT    /api/v1/gl/dict/gldmtk/{tk}` — cập nhật
- [x] `DELETE /api/v1/gl/dict/gldmtk/{tk}` — xoá

**5/5 mục (100%)**

---

## Khác biệt có chủ đích so với web

| | Web | API |
|---|---|---|
| Nguồn | Eloquent `GlDmTk::all()` | **SP** `asGLGetDMTK` |
| Lý do | Code cũ | AGENTS.md §2 ưu tiên SP khi simba-docs có |

Hai bên độc lập — API dùng SP, web giữ nguyên Eloquent, không ảnh hưởng nhau.

---

## Đặc thù nghiệp vụ

| Đặc điểm | Chi tiết |
|---|---|
| Khoá chính | Composite: `ma_cty` + `tk` |
| `tk` | **Chuỗi** NVARCHAR(20), giữ nguyên (`111`, `1111`) |
| `bac_tk` | SP **tự tính** từ cấp của `tk_me` — không nhận giá trị client gửi |
| `pStruct` | **Không truyền** — `'1'` làm SP trả rỗng |

---

## Bug hệ thống đã phát hiện và fix — 134 wrapper

### `pRet` output param thiếu ở hàng loạt SP wrapper

Khi gọi `POST`/`DELETE` → **500**:

```
SQLSTATE[42000]: Procedure or function 'asGLInsDMTK' expects parameter
'@pRet', which was not supplied.
```

**Quy mô (đo bằng script + đối chiếu simba-docs):**

| Nguồn bằng chứng | Số wrapper thiếu |
|---|---|
| Docblock trong code ghi `@pRet` | 58 |
| `simba-docs/procedures/*/procedures.md` ghi `pRet int (output) Required=Yes` | +76 |
| Runtime báo lỗi (docs ghi thiếu) | +1 (`asGLDelDMTK`) |
| **Tổng đã fix** | **134** |

**Ảnh hưởng:** mọi chức năng ghi (thêm/sửa/xoá) gọi các SP này đều **500** — cả web lẫn API.

**Lưu ý:** `simba-docs` **không nhất quán** — nhiều SP có `@pRet` required
nhưng tài liệu không ghi. Phải đối chiếu cả 3 nguồn: docblock, simba-docs, runtime.

### `pStruct = '1'` làm SP trả rỗng

`GET /api/v1/gl/dict/gldmtk?tree=1` → **0 dòng** dù `?tree=0` trả 153.
`simba-docs` không ghi giá trị hợp lệ nào ngoài mặc định → **bỏ hẳn tham số `tree`**.

---

## Bằng chứng kiểm chứng — HTTP thật

| # | Test | Kết quả |
|---|---|---|
| 1 | `GET` list | **200**, **153 tài khoản** |
| 2 | Dữ liệu mẫu `111` | `ten_tk: "Tiền mặt"`, `ma_nt: VND` |
| 3 | `GET` show `111` | **200** — **exact match**, không lẫn `1111` |
| 4 | `GET` show `999999` | **404** |
| 5 | `POST` tạo `APITESTOK` | **201** |
| 6 | `PUT` sửa `ten_tk` | **200** |
| 7 | `DELETE` | **200** |
| 8 | `GET` sau xoá | **404** |

### Web không hồi quy sau khi fix 134 wrapper — 8/8 trang, 0 lỗi

| Trang | HTTP | Dữ liệu |
|---|---|---|
| `/simba/gl/dict/gldmtk` | 200 | 312 dòng |
| `/simba/so/dict/ardmkh` | 200 | 666 |
| `/simba/po/dict/ardmkh` | 200 | 97 |
| `/simba/ca/dict/ardmkh` | 200 | 28 |
| `/simba/ca/dict/cadmku` | 200 | 2 |
| `/simba/in/dict/indmvt` | 200 | 3663 |
| `/simba/so/vch/sovchso3` | 200 | 1 |
| `/simba/po/vch/povchpo3` | 200 | 1 |

---

## Quan hệ PR

Stacked trên #454 → #455 → #456 → #458.
