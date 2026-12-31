# Task 125: FABHCC

- **API docs:** [api/568.md](../api/568.md) — CRUD FaBhcc báo hỏng CCDC (asFAIns/Upd/DelBHCC) (2026-12-28)

## Nhom: FA (Fixed Assets - Tai san co dinh)

## Muc tieu
Chuyen doi chuc nang bang phan bo khau hao theo nhom tai san tu .NET sang PHP Laravel.

## Chi tiet
- **DLL:** FABHCC.dll
- **Chuc nang:** Bang phan bo khau hao theo nhom tai san
- **Loai:** Report (Bao cao)
- **Assembly Title:** Bang phan bo khau hao theo nhom tai san
- **Version:** 1.0.0.0
- **Namespace:** `AsiaErp.UserInterface`
- **Company:** Asia Software Development JSC
- **Ma_ct:** FA (report)

## Tai lieu tham khao
`/root/.openclaw/workspace/projects/SimbaSql/docs/decompiled/asia/FABHCC.dll/README.md`

---

## Form classes

### frmFABHCC (Form bao cao)
- **Ke thua:** frmReport

### Controls chinh

| Control | Type | Mo ta |
|---------|------|-------|
| cboKyBc | ComboBox | Ky bao cao |
| txtNgay1 | AsMaskedTextBox | Tu ngay |
| txtNgay2 | AsMaskedTextBox | Den ngay |
| txtMa_nhts | AsTextBox | Ma nhom tai san |
| txtMa_bpsd | AsTextBox | Ma bo phan su dung |
| cboMau_bc | ComboBox | Mau bao cao |
| txtTieu_De | TextBox | Tieu de bao cao |

---

## Cấu trúc dữ liệu

| Bảng | Mô tả | Loại |
|------|--------|------|
| FAMHTS | Hao mon tai san | Transaction |
| FATSO | Tai san co dinh | Master |

## Stored Procedures

| SP Name | Mô tả |
|---------|-------|
| `FA_BHCC_GET` | Lay du lieu bang phan bo KH |

## Dependencies

| Package | Module | Mô tả |
|---------|--------|--------|
| diepxuan/catalog | FA | Module TSCĐ |
| diepxuan/reporting | CrystalReport | Xem bao cao |

## Progress Checklist

- [ ] Phan tich yeu cau & review task nay
- [ ] Tao Stored Procedure SP_FA_BHCC_GET
- [ ] Tao Livewire Bangphanbokhauhao
- [ ] Tao View bang-phan-bo-khau-hao.blade.php
- [ ] Them Routes
---
## Audit Status
- **Ngày audit:** 2026-05-10
- **Kết quả:** PENDING — spec đầy đủ, chưa implement

## Portal implementation status

- **Status:** DONE (2026-12-27) — component `Fa\Vch\Fabhcc` + route `fa.vch.fabhcc`, verify browser thật (200, 9 cột, **0 dòng** — đúng dữ liệu: `FaDmCc` = 0). CRUD chưa port.
- **Route:** `fa.rpt.bcts05`
- **Note:** Calculation/transfer/voucher shell chưa execute side-effect khi chưa audit payload.

---

## Port component (2026-12-27) — task 125 → task 511 (SHELL_ONLY → DONE)

### Đã làm

- Component `Fa\Vch\Fabhcc` — đọc `asFaGetBHCC` (**1 tham số** `@pMa_cty`)
- View `fa/vch/fabhcc.blade.php` (**9 cột**): Mã CC · Số CT · Ngày CT ·
  Tên công cụ · ĐVT · Số lượng · Nguyên giá · Giá trị còn lại
- Route `fa.vch.fabhcc` (menu `20.15.05`)
- Task doc: Status **SHELL_ONLY → DONE**

### 🔑 SP gốc khác với spec cũ

Spec task 125 ghi `FA_BHCC_GET` (không tồn tại). SP thật (từ DLL `FABHCC.dll`):
**`asFaGetBHCC`** (1 param) — SELECT từ **`Fadmcc`** WHERE `tg=0`.

### Dữ liệu thật (cty 001)

| Nguồn | Số dòng |
|---|---:|
| `asFaGetBHCC` (`pMa_cty='001'`) | **0** |

**Lý do 0**: `FaDmCc` = 0 dòng (chưa có công cụ dụng cụ).

### SP khác (từ DLL)

`asFaGetBHCCInfo` (5 tham số), `asFaInsBHCC`, `asFaUpdBHCC`, `asFaDelBHCC`.

### Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/fa/vch/fabhcc → 200
component catalog::fa.vch.fabhcc
headers: # | Mã CC | Số CT | Ngày CT | Tên công cụ | ĐVT | Số lượng | Nguyên giá
  | Giá trị còn lại
rows: 0 ("Không có công cụ báo hỏng nào."), errorMessage=null
```
