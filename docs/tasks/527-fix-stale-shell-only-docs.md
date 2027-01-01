# Task 527: Sửa trạng thái SHELL_ONLY lỗi thời trong 10 task doc

## Nhóm: Docs (task documentation) — audit

## Mục tiêu
Nhiều task doc vẫn ghi **SHELL_ONLY** dù component đã có — đối chiếu
`sysMenu active=1` (theo DLL) + metadata route + `defaults['component']` của
router để phát hiện và cập nhật.

## Trạng thái

- **Status:** DONE (2026-12-27) — 10 task doc cập nhật SHELL_ONLY → DONE,
  verify browser thật **11 route** đều **200** + component render.
- **Loại:** Docs / audit (không phải port màn hình mới)
- **Nguồn phát hiện:** audit `SHELL_ONLY` docs × active menus × route component

## 🔑 Phát hiện: 10 task doc SHELL_ONLY nhưng component ĐÃ CÓ

| Task doc | Menu | Route | Component | Browser |
|---|---|---|---|---|
| 135-FA-xoa-chungtu-fa-gl | 20.10.38 | `fa.vch.fadelts2gl` | `Fadelts2gl` | 200 |
| 136-FA-xoa-tscd-sang-gl | 20.15.11 | `fa.vch.fadelcc2gl` | `Fadelcc2gl` | 200 |
| 199-so-phieu-nhap-hang-ban-tra-lai | 06.10.11 | `so.vch.sovchso4` | `Sovchso4` | 200 |
| 227-in-phieu-chuyen-kho | 14.10.08 | `in.vch.invchin3` | `Invchin3` | 200 |
| 235-in-tinh-gia-nhap-truoc-xuat-truoc | 14.10.32 | `in.vch.incalgiantxt` | `Incalgiantxt` | 200 |
| 236-fa-phan-bo-cong-cu-dung-cu | 20.15.08 | `fa.vch.fapostcc2gl` | `Fapostcc2gl` | 200 |
| 237-fa-phan-bo-tai-san-co-dinh | 20.10.35 | `fa.vch.fapostts2gl` | `Fapostts2gl` | 200 |
| 239-fa-xoa-khau-hao-tai-san | 20.10.29 | `fa.vch.fadelkhts` | `Fadelkhts` | 200 |
| 286-gl-post2glkc | 02.10.05 (+ 18.10.02) | `gl.vch.glpost2glkc` / `co.vch.glpost2glkc` | `Glpost2glkc` | 200 ×2 |
| 318-gl-vch-gl1 | 02.10.02 | `gl.vch.glvchgl1` | `Glvchgl1` | 200 |

## Đã sửa

- Thay dòng `- **Status:** SHELL_ONLY — route ... KHONG ton tai ...` bằng
  `DONE (component)`
- Thêm section **"2026-12-27 — cập nhật trạng thái"** cuối mỗi doc (menu, route,
  component, bằng chứng browser thật)

## Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/fa/vch/fadelts2gl   → 200, catalog::fa.vch.fadelts2gl
/simba/fa/vch/fadelcc2gl   → 200, catalog::fa.vch.fadelcc2gl
/simba/so/vch/sovchso4     → 200, catalog::so.vch.sovchso4
/simba/in/vch/invchin3     → 200, catalog::in.vch.invchin3
/simba/in/vch/incalgiantxt → 200, catalog::in.vch.incalgiantxt
/simba/fa/vch/fapostcc2gl  → 200, catalog::fa.vch.fapostcc2gl
/simba/fa/vch/fapostts2gl  → 200, catalog::fa.vch.fapostts2gl
/simba/fa/vch/fadelkhts    → 200, catalog::fa.vch.fadelkhts
/simba/gl/vch/glpost2glkc  → 200
/simba/co/vch/glpost2glkc  → 200
/simba/gl/vch/glvchgl1     → 200, catalog::gl.vch.glvchgl1
```

**Lưu ý:** lần verify đầu `fa/vch/fadelts2gl` trả **500** do
**Vite manifest** bị xoá sau `php artisan optimize:clear` → verify lại → 200.
(Lỗi tạm thời, không phải lỗi component.)

## ⚠️ SHELL_ONLY còn lại

**167 task doc** vẫn SHELL_ONLY. Phần lớn thuộc nhóm:
- `type=''` (F5 report folder menu, không có route)
- menu `active=0`
- menu không có DLL khớp trong `sysMenu`

→ **kiểm tra tiếp ở round sau** (audit SHELL_ONLY × active menu có DLL khớp).
