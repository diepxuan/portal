# Task 612: GlCt — map `tk_no`/`tk_co` của asGLRptNKC03 vào `tk`/`tk_du` (sửa cột TK rỗng)

## Nhóm: CA/GL — model dùng chung cho sổ nhật ký thu/chi (CA1/CA2/CA3/CA4)

## Vấn đề

Sau task 611 (PR #804) rà CA3, nghi là "`asGLRptNKC03` không trả `tk_du`".
Đào sâu xác minh (task 612) cho thấy chẩn đoán đó **chưa chính xác**:

- `asGLRptNKC03` **CÓ** trả 2 cột tài khoản: **`tk_no`** (TK ghi nợ / TK tiền)
  và **`tk_co`** (TK đối ứng / TK ghi có).
- Nhưng model `Diepxuan\Catalog\Models\Simba\GlCt` (kế thừa
  `Diepxuan\Simba\Models\GlCt` → `GlCtModel`) **không có accessor `tk`/`tk_du`**,
  trong khi view CA1/CA2/CA4 đọc `$glCt->tk` và `$glCt->tk_du`.
- Kết quả: `$g->tk = NULL`, `$g->tk_du = NULL` dù SP có dữ liệu
  (`tk_no='1111'`, `tk_co='131'`) → **cột TK ghi nợ / TK ghi có luôn rỗng** trên
  mọi danh sách CA.

Bằng chứng trước khi sửa (tinker/SP trực tiếp, kỳ 12/2026, pTk_List=111):

```
asGLRptNKC03 columns: bold, has_sysmsg, ngay_ct, ngay_lct, so_ct, stt_rec,
  ma_ct, dien_giai, tk_no, tk_co, ps_no, Tien, Tien_nt, ma_nt, ty_gia, ma_kh,
  ten_kh, ma_bp, ma_hd, ma_spct, ma_ku, ma_phi
row PT0437: ma_ct=CA1, tk_no=1111, tk_co=131, ps_no=420.000, ten_kh=Bình Vang
GlCt::getGLRptNKC03(...)->first data row: tk=NULL tk_du=NULL tk_no='1111' tk_co='131'
```

## Trạng thái

- **Status:** DONE (2026-12-28) — thêm 2 accessor `tk()` + `tkDu()` trong
- **API docs:** [api/030.md](../api/030.md) — API 4 CA list bổ sung alias `tk`/`tk_du` (2026-12-28)
  `Diepxuan\Catalog\Models\Simba\GlCt` map `tk_no`/`tk_co`; verify CLI + browser.

## Đã làm

`diepxuan/laravel-catalog/src/Models/Simba/GlCt.php`:

```php
protected function tk(): Attribute
{
    return Attribute::get(
        static fn ($value, array $attributes) => $value
            ?? $attributes['tk']
            ?? $attributes['tk_no']
            ?? null
    );
}

protected function tkDu(): Attribute
{
    return Attribute::get(
        static fn ($value, array $attributes) => $value
            ?? $attributes['tk_du']
            ?? $attributes['tk_co']
            ?? null
    );
}
```

Giữ nguyên ưu tiên `$value`/`tk`/`tk_du` gốc để không ảnh hưởng các SP/report
khác có thể đã trả đúng tên cột; chỉ fallback thêm `tk_no`/`tk_co`.

Sau khi sửa (CLI):

```
tk='1111' tk_du='131' so=PT0437
tk='1111' tk_du='131' so=PT0438
tk='1111' tk_du='131' so=PT0439
```

## Bằng chứng verify browser thật (2026-12-28, cty 001)

```
/simba/ca/vch/cavchca1 → 200; /cavchca2 → 200; /cavchca4 → 200
CA1 list kỳ 12/2026: cột TK ghi nợ = 1111, TK ghi có = 131 cho các phiếu PT0437+
```

## Ảnh hưởng & ghi chú

- View CA1 (`cavchca1.blade.php`), CA2 (`cavchca2.blade.php`) đang có sẵn 2 cột
  "TK ghi nợ"/"TK ghi có" đọc `tk`/`tk_du` → **hết rỗng** sau khi sửa model,
  không cần đổi view.
- CA3 list (task 611, PR #804) đã bỏ cột `tk_du` và gộp còn 1 cột `TK`; với
  accessor này `$glCt->tk` có dữ liệu. Có thể bổ sung lại cột đối ứng nếu Sếp
  muốn đối chiếu đủ 2 cột như CA1/CA2 — để dành sau khi #804 merge.
- CA4 list (`cavchca4.blade.php`) đọc trực tiếp `tk_no`/`tk_co` nên không bị lỗi
  này; accessor không làm thay đổi.
- **Không ghi thật DB** — chỉ đọc SP.
