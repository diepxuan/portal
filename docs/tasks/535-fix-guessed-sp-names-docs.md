# Task 535: Sửa tên bảng/SP **bịa** trong 12 task doc (AR/CA/CO/IN/FA)

## Nhóm: Docs (task documentation) — audit

## Mục tiêu
Rà soát toàn bộ task doc tìm các **SP tên bịa** dạng `XXX_Get`, `XXX_Insert`,
`XXX_Update`, `XXX_Delete` (không tồn tại trong DB Simba) → sửa theo
`sysDAOInfo` / `sysVoucherInfo` / `sysDictionaryComplexInfo` (nguồn sự thật).

## Trạng thái

- **Status:** DONE (2026-12-27) — **12 task doc** sửa tên bảng/SP (3 doc CA 027–029 đã sửa ở task 534); quét lại
  toàn bộ docs: **0 mention** SP bịa còn lại
- **Loại:** Docs / audit
- **Nguồn phát hiện:** audit `docs/tasks/*.md` regex `_(Get|Insert|Update|Delete)`

## 🔑 Bảng đối chiếu (spec cũ → tên thật)

| Task | Voucher/Bảng | SP cũ (bịa) | SP thật (sysDAOInfo) |
|---|---|---|---|
| 016 | AR4 `ArPh4`/`ArCt4` | `AR4PH_*`, `AR4CT_*` | `asARFilt4`, `asARGetPH4`/`Ins`/`Upd`/`Del`, `asARGetCT4`... |
| 021 | CA `CaDmKu` | `DMKU_*` | `asCAGetDMKU`/`asCAInsDMKU`/`asCAUpdDMKU`/`asCADelDMKU` |
| 022 | CA `CaCdKu` | `CADKU_*` | `ascaGetcdku`/`ascaInscdku`/`ascaUpdcdku`/`ascaDelcdku` |
| 023 | CA `CACDPC` (menu active=0) | `CADPC_*` | **không có bảng/DAO** → cần chờ bật menu |
| 026 | CA `CaLaiKu` | `CALAIKU_*` | `asCAGetLaiKu`/`asCAInsLaiKu`/`asCAUpdLaiKu`/`asCADelLaiKu` |
| 031 | CA5 `CaPh3`/`CaCt3` | `CA5PH_*`, `CA5CT_*` | `asCAGetPH3`..., `asCAGetCT3`... |
| 039 | CO BOM `CoDmBomPh`(9)/`CoDmBomCt`(25) | `DMBOMPH_*`, `DMBOMCT_*` | `asCOGetDMCoBomPH` + `...Ins/Upd/Del`, `...CT` |
| 040 | CO `CODD` | `CODMD1_*` | `asGetcodd`/`asInscodd`/`asUpdcodd`/`asDelcodd` |
| 041 | CO `CoDmNhSpct`(0) | `DMNHSPCT_*` | `asCOGetDMNHSPCT`/`asCOInsDMNHSPCT`/`asCOUpdDMNHSPCT`/`asCODelDMNHSPCT` |
| 042 | CO `CoDmPb`(2) | `CODMPB_*` | `asCOGetDMPB`/`asCOInsDMPB`/`asCOUpdDMPB`/`asCODelDMPB` |
| 100 | IN `InDmKho`(21) | `DMKHO_*` | `asINGetDMKHO`/`asINInsDMKHO`/`asINUpdDMKHO`/`asINDelDMKHO` |
| 131 | FA `fadmts1` | `FA_DGTS_*` | `asfaGetDmTs1`/`asfaInsDmTs1`/`asfaUpdDmTs1`/`asfaDelDmTs1` |

## Dữ liệu thật (cty 001)

`CoDmBomPh`=9 · `CoDmBomCt`=25 · `CoDmNhSpct`=0 · `CoDmPb`=2 · `InDmKho`=21 ·
`CODD`=0 · `CaCdKu`=0 · `CaLaiKu`=0 · `CaPh3`=0 · `CaCt3`=0 · `fadmts1`=0 ·
`ArPh4`=0.

(027–029 CA1/CA2/CA3 đã sửa ở **task 534**: `CaPh1`/`CaCt1`, `CaPh2`/`CaCt2`, `asCAFilt1/2`, `asCA...PH1/2`, `asCA...CT1/2`)

## Đã sửa

- 12 task doc thay tên SP trong toàn văn + thêm section **"🔑 SỬA TÊN BẢNG/SP
  BỊA"** cuối mỗi doc (ghi bảng đối chiếu + nguồn `sysDAOInfo`/`sysVoucherInfo`/
  `sysDictionaryComplexInfo`)
- Task 023 (CACDPC, menu `04.10.20` active=0): ghi rõ **không có bảng/DAO** →
  sẽ kiểm khi menu được bật (chờ Sếp)

## Kết quả quét

```
grep -rhoE '`[A-Za-z][A-Za-z0-9]*_(Get|Insert|Update|Delete)`' docs/tasks/*.md | sort -u | wc -l
  → 52 trước → 0 sau (chỉ còn trong section "SỬA TÊN BẢNG/SP BỊA")

**Ghi chú:** task này xử lý 12 doc còn lại; 3 doc CA voucher (027/028/029) đã
sửa trong **task 534** (PR riêng) → tách PR tránh conflict.
```
