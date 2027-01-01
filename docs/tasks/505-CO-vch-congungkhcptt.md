# Task 505: CO — Ngừng phân bổ chi phí trả trước (CoNgungKHCPTT)

- **API docs:** [api/505.md](../api/505.md) — READ-ONLY CoNgungKHCPTT (asCoGetDMCPTT pThoi_kh=1) (2026-12-28)

## Nhóm: CO (Giá thành) — chứng từ

## Mục tiêu
Tạo màn hình Portal cho menu **17.15.08** "Ngừng phân bổ chi phí trả trước"
(`CoNgungKHCPTT`, type=1, active=1) — menu active chưa có component/task doc.

## Trạng thái

- **Status:** DONE (2026-12-27) — component `Co\Vch\Congungkhcptt171508` + route
  `co.vch.congungkhcptt171508`, verify browser thật (200, **0 dòng**)
- **Menu:** `17.15.08` (type=1, active=1)
- **DLL:** `CoNgungKHCPTT` / `frmCoNgungKhCPTT`
- **SP đọc:** `asCoGetDMCPTT` — **cùng SP với `CoDMCPTT` (task 504)**, nhưng
  **`pThoi_kh = 1`** (form gốc `GetData()` = (CompanyID, "", **true**))
- **SP sửa/xoá:** `asCoUpdNgungKH_CPTT`, `asCoDelNgungKH_CPTT`

## 🔑 ĐIỂM KHÁC BIỆT với task 504

| | CoDMCPTT (17.15.02) | CoNgungKHCPTT (17.15.08) |
|---|---|---|
| `pMa_cptt` | `''` | `''` |
| `pThoi_kh` | **0** | **1** |

→ Cùng SP nhưng khác `pThoi_kh` → danh sách khác nhau (nhánh trong SP).

## Dữ liệu thật (cty 001)

| Tham số | Số dòng |
|---|---:|
| `pMa_cty='001', pMa_cptt='', pThoi_kh=1` | **0** |

## Ghi chú: phụ thuộc fix wrapper `AsCoGetDMCPTT` (PR #697 task 504)

Trên main wrapper vẫn `[]` rỗng → sau khi branch này **cherry-pick** file wrapper
(cùng nội dung PR #697) mới load được. Khi PR #697 merge → bỏ commit wrapper trùng.

## Giao diện (12 cột)

Mã CPTT · Số CT · Ngày CT · Tên CPTT · ĐVT · Số lượng · Đơn giá · Nguyên giá ·
Số kỳ · Kỳ PB · KSD

## Việc đã làm

1. `Co\Vch\Congungkhcptt171508` (đọc `asCoGetDMCPTT` với `pThoi_kh=1`, filter `pMa_cptt`)
2. View `co/vch/congungkhcptt171508.blade.php`
3. Cherry-pick wrapper fix `AsCoGetDMCPTT` từ PR #697
4. Task doc mới này

## SP sửa/xoá chưa port

`asCoUpdNgungKH_CPTT` (cập nhật), `asCoDelNgungKH_CPTT` (xoá).

## Bằng chứng verify browser thật (2026-12-27, cty 001)

```
/simba/co/vch/congungkhcptt171508 → 200
headers: # | Mã CPTT | Số CT | Ngày CT | Tên CPTT | ĐVT | Số lượng | Đơn giá
  | Nguyên giá | Số kỳ | Kỳ PB | KSD
rows: 0 ("Không có chi phí cần ngừng phân bổ nào."), errorMessage=null
```
