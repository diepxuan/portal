# Task {ID}: {TÊN DLL}

## Nhóm: {MODULE}

## Trạng thái
- **Status:** {DONE|DONE (component)|SHELL_ONLY|BLOCKED}
- **DLL:** {DLL}.dll
- **Route:** `{module}.{kind}.{slug}`
- **Menu:** `{menuid}`

---

## Checklist DONE (9 mục — xem PROJECT_CONVENTIONS §2.7)

| # | Mục | Kết quả | Bằng chứng |
|---|---|---|---|
| 1 | Component render thật | ⬜ | `window.Livewire.all()` → `catalog::{route}` |
| 2 | Route 200 | ⬜ | `curl -o /dev/null -w "%{http_code}"` |
| 3 | Submit có dữ liệu đúng kỳ | ⬜ | kỳ {ngày} → {n} dòng |
| 4 | Không `errorMessage` | ⬜ | `err: null` |
| 5 | Bộ chọn kỳ (`component.timer`) | ⬜ | filter view |
| 6 | Label tiếng Việt | ⬜ | grep `lbl*.Text` frm{DLL}.cs |
| 7 | Dropdown field có danh mục | ⬜ | {n} field |
| 8 | Giá trị mặc định | ⬜ | `sysReportInfo.par0` |
| 9 | Tham số rỗng = `''` | ⬜ | test NULL vs `''` |

> **Chỉ đánh DONE khi đủ 9/9.**

---

## Tham số SP — đối chiếu `INFORMATION_SCHEMA`

```sql
SELECT PARAMETER_NAME FROM INFORMATION_SCHEMA.PARAMETERS
WHERE SPECIFIC_NAME = 'as{DLL}' ORDER BY ORDINAL_POSITION;
```

| # | Tham số | Kiểu | Ghi chú |
|---|---|---|---|

### Kiểm tra NULL vs `''`

| Tham số | `NULL` | `''` | Kết luận |
|---|---:|---:|---|

---

## Label — từ form gốc

```bash
grep -oE 'lbl[A-Za-z_0-9]+\.Text = "[^"]+"' \
  simba-docs/decompiled/asia/{DLL}.dll/AsiaERP.UserInterface/frm{DLL}.cs
```

| Field | Label |
|---|---|

---

## Field ẩn (`.Visible = false`)

```bash
grep -E "\.Visible = false" frm{DLL}.cs
```

```
...
```

Vẫn gửi trong payload, chỉ không hiện UI.

---

## Giá trị mặc định — `sysReportInfo`

```sql
SELECT menuid, ma_mau, isdefault, par0, hasNT
FROM sysReportInfo WHERE menuid = '{menuid}' AND isdefault = 1;
```

| Menu | `par0` | Ý nghĩa |
|---|---|---|

---

## Component & view

- **Component:** `{Module}\{Kind}\{PascalSlug}` (kế thừa `Rpt\AbstractReport`)
- **View:** `{module}/{kind}/{slug}.blade.php`
- **Filter:** `{module}/{kind}/filters/{slug}.blade.php`

### Dropdown dùng lại

| Field | Component | Props |
|---|---|---|

---

---

## Đối chiếu trang chuẩn (§2.8)

**Trang chuẩn cùng loại:** `/simba/so/rpt/sorptbk01` _(hoặc route khác cùng loại)_

| # | Hạng mục | Trang chuẩn | Trang của mình | Ghi chú |
|---|---|---|---|---|
| 1 | Component render thật | ✅ | ⬜ | |
| 2 | Route 200 | ✅ | ⬜ | |
| 3 | Submit dữ liệu đúng kỳ | ✅ | ⬜ | |
| 4 | Bộ chọn kỳ (`component.timer`) | ✅ | ⬜ | |
| 5 | **Label cột tiếng Việt** | ✅ | ⬜ | **quan trọng** |
| 6 | Sticky header | ✅ | ⬜ | |
| 7 | Cột `#` số thứ tự | ✅ | ⬜ | |
| 8 | Màu/nền hover dòng | ✅ | ⬜ | |
| 9 | Click dòng → panel chi tiết | ✅ | ⬜ | Master-Detail |
| 10 | Format số `vi-VN` | ✅ | ⬜ | |
| 11 | Số tiền theo loại tiền tệ | ✅ | ⬜ | VND/NT |
| 12 | Xuất Excel | ✅ | ⬜ | |
| 13 | Empty state khi 0 dòng | ✅ | ⬜ | |
| 14 | Hiển thị `errorMessage` | ✅ | ⬜ | |

> Hạng mục nào ❌ phải ghi lý do chấp nhận hoặc task riêng. Không bỏ trống.

### Tự trả lời 7 câu (§2.8.7)

1. Trang chuẩn cùng loại: _..._
2. Đã mở cả 2 trang trên browser: _có/không_
3. Hạng mục trang mình thiếu: _..._
4. 5 cột đầu hiện label gì: _..._
5. Số tiền định dạng thế nào: _..._
6. Khi 0 dòng người dùng thấy gì: _..._
7. Đã so số dòng/cột với SQL trực tiếp: _..._

---

## Label cột kết quả

| Cột SP | Label tiếng Việt | Nguồn |
|---|---|---|


## Filter — chia nhóm (§2.7.12)

**Trang chuẩn:** `/simba/so/rpt/sorptbk01`

| # | Nhóm | Field |
|---|---|---|
| — | **Kỳ báo cáo** (ngoài nhóm, đầu tiên) | `pNgay1`, `pNgay2` |
| 1 | Chứng từ | |
| 2 | Khách hàng / Nhà cung cấp | |
| 3 | Hợp đồng | |
| 4 | Vật tư | |
| 5 | Kho và điều kiện khác | |

Header nhóm:
```blade
<h4 class="border-t border-gray-200 pt-2 text-sm font-semibold text-gray-800">Tên nhóm</h4>
```

**Checklist:**
- [ ] Kỳ báo cáo ở đầu, ngoài nhóm
- [ ] Đủ 5 nhóm (hoặc ít hơn nếu ít field)
- [ ] Nhóm 2 đặt tên đúng đối tượng (KH/NCC)
- [ ] Field xếp theo form gốc
- [ ] Không field nào bị mất
- [ ] Verify: đếm số nhóm + số field trên browser


## Trang kết quả — checklist (§2.9.11)

| # | Kiểm | Cách phát hiện lỗi |
|---|---|---|
| 1 | Nhãn cột 100% tiếng Việt | Có `Tien_nt`, `ma_xxx`, `#KEY` = lỗi |
| 2 | Format số có dấu cách ngăn nghìn | Có `46040008.0000` = lỗi |
| 3 | Format ngày `dd/MM/yyyy` | Có `2025-01-03 00:00:00` = lỗi |
| 4 | Dòng tổng in đậm + nền xám | `bold=1` mà chữ thường = lỗi |
| 5 | Không còn resource key thô | `#GLRpt_TPS` = lỗi |

**Đo bằng Playwright:**
```js
const w = window.Livewire.all().find(x => x.$wire.get('rows') !== undefined);
const t = document.querySelector('table');
return { headers: [...t.querySelectorAll('thead th')].map(x=>x.textContent.trim()),
         rows: (w.$wire.get('rows')||[]).length, err: w.$wire.get('errorMessage') };
```

**Đối chiếu** với `/simba/po/rpt/porptbk01102002` (đã đạt chuẩn).

**Cấm:** dùng `mb_strcasecmp()` — hàm không tồn tại, gây fatal 500.


## Trang kết quả — chuẩn `sorptbk01` (§2.9.12)

| # | Kiểm | Sai khi |
|---|---|---|
| 1 | Panel header `"Danh sách phiếu"` | không có header |
| 2 | Footer `"N dòng dữ liệu"` + Xuất Excel | đặt trên bảng |
| 3 | Số `tabular-nums` | `font-mono` |
| 4 | Bảng `min-w-max` | `w-full` |
| 5 | `tbody divide-y divide-gray-100` | `border-b` từng td |
| 6 | Dòng tổng in đậm (cột `bold=1`) | chữ thường |
| 7 | Nút "Mở chứng từ" `target="_blank"` | điều hướng trang hiện tại |
| 8 | Nút chỉ hiện khi `ma_ct` có trong `VOUCHER_EDIT_ROUTES` | hiện cho CA1/CA2 → 404 |

**Đối chiếu:** `/simba/so/rpt/sorptbk01`

**Map chứng từ đã có form:** `CA4`, `PO3`, `SO3` — thêm vào `AbstractReport::VOUCHER_EDIT_ROUTES` khi port form mới.

**Verify mở tab mới:**
```js
const tabsBefore = ctx.pages().length;
await p.click('a:has-text("Mở chứng từ")');
await p.waitForTimeout(6000);
const tabsAfter = ctx.pages().length;   // = tabsBefore + 1
```


## Form chứng từ — checklist (§2.9.13)

| # | Kiểm | Sai khi |
|---|---|---|
| 1 | `mount(?string $id = null)` nhận route param | `mount(): void` → luôn chế độ create |
| 2 | SP `Get*` có đủ tham số bắt buộc (`@pMa_ct`...) | thiếu → SP trả 0 dòng |
| 3 | Chuẩn hoá ngày từ SP (string **và** Carbon) | `->toDateString()` trên string → 500 |
| 4 | Đối chiếu param CA1 (`@pTk_no`) vs CA4 (`@pTk_co`) | copy nhầm → sai TK |
| 5 | Thêm `ma_ct` vào `VOUCHER_EDIT_ROUTES` | nút "Mở chứng từ" bị ẩn |

**Verify:** mở `/{id}/edit` thật → `pMode='edit'`, `pSo_Ct` khớp DB, có dòng chi tiết.

## Bug đã fix

### Bug 1: {tên}
- **Triệu chứng:**
- **Nguyên nhân:**
- **Cách fix:**
- **Bằng chứng:**

---

## Verify browser (2026-11-27)

| Kiểm chứng | Kết quả |
|---|---|

---

## Đang làm / Sẽ làm

| Việc | Trạng thái |
|---|---|

