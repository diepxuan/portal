# Mapping đầy đủ — 89 màn hình có component + 404 shell

> Dump từ runtime `http://portal.diepxuan.corp/simba`, đối chiếu `simba-docs/data/sysMenu.md`.
> Cập nhật: 2026-11-29

---

## A. 89 màn hình có component thật

### CA — 9 màn

| menuid | Route | Tên | Kind | Nguồn | Active |
|---|---|---|---|---|---|
| `04.10.02` | `ca.vch.cavchca1` | Phiếu thu | vch | **Eloquent** `GlCt` | 🟢 |
| `04.10.05` | `ca.vch.cavchca2` | Phiếu chi | vch | **Eloquent** `GlCt` | 🟢 |
| `04.10.08` | `ca.vch.cavchca3` | Báo có | vch | **Eloquent** `GlCt` | 🟢 |
| `04.10.11` | `ca.vch.cavchca4` | Báo nợ | vch | `AsCADelPH2`, `AsProcessCT` | 🟢 |
| `04.20.05` | `ca.rpt.carpttmnh02` | Sổ tiền gửi ngân hàng | rpt | `AsCARptTMNH02`, `AsGLRptBCT01` | 🟢 |
| `04.20.08` | `ca.rpt.glrptnkc03042008` | Sổ nhật ký thu tiền | rpt | `AsGLRptBCT01`, `AsGLRptNKC03` | 🟢 |
| `04.20.11` | `ca.rpt.glrptnkc03042011` | Sổ nhật ký chi tiền | rpt | `AsGLRptBCT01`, `AsGLRptNKC03` | 🟢 |
| `04.20.14` | `ca.rpt.carpttmnh06` | Sổ chi tiết tiền vay | rpt | `AsCARptTMNH06`, `AsGLRptBCT01` | 🟢 |
| `04.90.05` | `ca.dict.ardmkh` | Nhân viên | dict | `AsARDelDMKH`, `AsARGetDMKH` | 🟢 |

### CO — 4 màn

| menuid | Route | Tên | Kind | Nguồn | Active |
|---|---|---|---|---|---|
| `18.20.02` | `co.rpt.corptgt01` | Thẻ giá thành | rpt | `AsCORptGt01`, `AsGLRptBCT01` | 🟢 |
| `18.20.05` | `co.rpt.corptgt02` | Bảng tính giá thành sản phẩm | rpt | `AsCORptGt02`, `AsGLRptBCT01` | 🟢 |
| `18.25.02` | `co.rpt.corptgt03182502` | Bảng giá thành công trình | rpt | `AsCORptGt03`, `AsGLRptBCT01` | 🟢 |
| `18.90.11` | `co.dict.codmbom` | Định mức sản phẩm | dict | `AsCOGetDMCoBomCT`, `AsCOGetDMCoBomPH` | 🟢 |

### FA — 7 màn

| menuid | Route | Tên | Kind | Nguồn | Active |
|---|---|---|---|---|---|
| `20.20.02` | `fa.rpt.farptbcts01` | Thẻ tài sản cố định | rpt | `AsFARptBCTS01`, `AsGLRptBCT01` | 🟢 |
| `20.20.05` | `fa.rpt.farptbcts08` | Sổ tài sản cố định | rpt | `AsFARptBCTS08`, `AsGLRptBCT01` | 🟢 |
| `20.20.08` | `fa.rpt.farptbcts09` | Sổ theo dõi TSCĐ và CCDC tại nơi sử dụ | rpt | `AsFARptBCTS09`, `AsGLRptBCT01` | 🟢 |
| `20.20.11` | `fa.rpt.farptbcts04` | Bảng tính khấu hao tài sản | rpt | `AsFARptBCTS04`, `AsGLRptBCT01` | 🟢 |
| `20.20.14` | `fa.rpt.farptbcts05` | Bảng phân bổ khấu hao tài sản | rpt | `AsFARptBCTS05`, `AsGLRptBCT01` | 🟢 |
| `20.20.20` | `fa.rpt.farptbcts07` | Báo cáo chi tiết kiểm kê tài sản | rpt | `AsFARptBCTS07`, `AsGLRptBCT01` | 🟢 |
| `20.30.02` | `fa.rpt.farptbcpt10` | Sổ chi tiết công cụ dụng cụ | rpt | `AsFARptBCPT10`, `AsGLRptBCT01` | 🟢 |

### GL — 35 màn

| menuid | Route | Tên | Kind | Nguồn | Active |
|---|---|---|---|---|---|
| `02.20.11` | `gl.rpt.glrptctgs01` | Sổ đăng ký chứng từ ghi sổ | rpt | `AsGLRptBCT01`, `AsGLRptCTGS01` | 🟢 |
| `02.20.14` | `gl.rpt.glrptctgs02` | Chứng từ ghi sổ | rpt | `AsGLRptBCT01`, `AsGLRptCTGS02` | 🟢 |
| `02.20.17` | `gl.rpt.glrptctgs03` | Sổ cái chứng từ ghi sổ | rpt | `AsGLRptBCT01`, `AsGLRptCTGS03` | 🟢 |
| `02.20.20` | `gl.rpt.glrptctgs05` | Bảng kê chứng từ ghi sổ | rpt | `AsGLRptBCT01`, `AsGLRptCTGS05` | 🟢 |
| `02.25.05` | `gl.rpt.glrptnkc02` | Sổ nhật ký chung | rpt | `AsGLRptBCT01`, `AsGLRptNKC02` | 🟢 |
| `02.25.08` | `gl.rpt.glrptnkc03022508` | Sổ nhật ký thu tiền | rpt | `AsGLRptBCT01`, `AsGLRptNKC03` | 🟢 |
| `02.25.11` | `gl.rpt.glrptnkc03022511` | Sổ nhật ký chi tiền | rpt | `AsGLRptBCT01`, `AsGLRptNKC03` | 🟢 |
| `02.25.14` | `gl.rpt.glrptnkc04` | Sổ nhật ký bán hàng | rpt | `AsGLRptBCT01`, `AsGLRptNKC04` | 🟢 |
| `02.25.17` | `gl.rpt.glrptnkc05` | Sổ nhật ký mua hàng | rpt | `AsGLRptBCT01`, `AsGLRptNKC05` | 🟢 |
| `02.25.20` | `gl.rpt.glrptnkc06` | Sổ chi tiết tài khoản | rpt | `AsGLRptBCT01`, `AsGLRptNKC06` | 🟢 |
| `02.25.23` | `gl.rpt.glrptnkc07` | Sổ chữ T của một tài khoản | rpt | `AsGLRptBCT01`, `AsGLRptNKC07` | 🟢 |
| `02.25.26` | `gl.rpt.glrptbk01` | Bảng kê chứng từ | rpt | `AsGLRptBCT01`, `AsGLRptBK01` | 🟢 |
| `02.25.29` | `gl.rpt.glrptth01` | Tổng hợp phát sinh nhóm theo chỉ tiêu | rpt | `AsGLRptBCT01`, `AsGLRptTH01` | 🟢 |
| `02.40.02` | `gl.rpt.glrptbct01` | Bảng kê hoá đơn, chứng từ HHDV mua vào | rpt | `AsGLRptBCT01` | 🟢 |
| `02.40.05` | `gl.rpt.glrptbct02` | Bảng kê hoá đơn, chứng từ HHDV bán ra | rpt | `AsGLRptBCT01`, `AsGLRptBCT02` | 🟢 |
| `02.40.08` | `gl.rpt.glrptbct03` | Tờ khai thuế giá trị gia tăng | rpt | `AsGLRptBCT01`, `AsGLRptBCT03` | 🟢 |
| `02.40.14` | `gl.rpt.glrptbct04` | Tờ khai thuế thu nhập doanh nghiệp tạm | rpt | `AsGLRptBCT01`, `AsGLRptBCT04` | 🟢 |
| `02.40.17` | `gl.rpt.glrptbct05` | Tờ khai quyết toán thuế thu nhập doanh | rpt | `AsGLRptBCT01`, `AsGLRptBCT05` | 🟢 |
| `02.40.20` | `gl.rpt.glrptbct06` | Phụ lục kết quả hoạt động sản xuất kin | rpt | `AsGLRptBCT01`, `AsGLRptBCT06` | 🟢 |
| `02.50.02` | `gl.rpt.glrptbctc01` | Bảng cân đối số phát sinh | rpt | `AsGLRptBCT01`, `AsGLRptBCTC01` | 🟢 |
| `02.50.05` | `gl.rpt.glrptbctc02` | Bảng cân đối kế toán | rpt | `AsGLRptBCT01`, `AsGLRptBCTC02` | 🟢 |
| `02.50.08` | `gl.rpt.glrptbctc03` | Báo cáo kết quả hoạt động kinh doanh | rpt | `AsGLRptBCT01`, `AsGLRptBCTC03` | 🟢 |
| `02.50.11` | `gl.rpt.glrptbctc04` | Báo cáo lưu chuyển tiền tệ (PP trực ti | rpt | `AsGLRptBCT01`, `AsGLRptBCTC04` | 🟢 |
| `02.55.02` | `gl.rpt.glrptbctccdtb02` | Nguồn vốn đầu tư | rpt | `AsGLRptBCTCCDTb02` | 🟢 |
| `02.55.05` | `gl.rpt.glrptbctccdtf02` | Chi tiết nguồn vốn đầu tư | rpt | `AsGLRptBCT01`, `AsGLRptBCTCCDTf02` | 🟢 |
| `02.55.08` | `gl.rpt.glrptbctccdtf03a` | Thực hiện đầu tư theo dự án công trình | rpt | `AsGLRptBCT01`, `AsGLRptBCTCCDTf03A` | 🟢 |
| `02.55.11` | `gl.rpt.glrptbctccdtf03b` | Quyết toán đầu tư theo dự án công trìn | rpt | `AsGLRptBCT01`, `AsGLRptBCTCCDTf03B` | 🟢 |
| `02.55.14` | `gl.rpt.glrptbctccdtb03` | Thực hiện đầu tư | rpt | `AsGLRptBCT01`, `AsGLRptBCTCCDTb03` | 🟢 |
| `02.55.17` | `gl.rpt.glrptbctccdtf03c` | Chi phí khác | rpt | `AsGLRptBCT01`, `AsGLRptBCTCCDTf03C` | 🟢 |
| `02.55.20` | `gl.rpt.glrptbctccdtf03d` | Chi phí ban quản lý dự án | rpt | `AsGLRptBCT01`, `AsGLRptBCTCCDTf03D` | 🟢 |
| `02.60.05` | `gl.rpt.glrptbcpt02` | Bảng cân đối phát sinh một TK theo ngà | rpt | `AsGLRptBCPT02`, `AsGLRptBCT01` | 🟢 |
| `02.60.08` | `gl.rpt.glrptbcpt03` | Bảng cân đối kế toán theo kỳ | rpt | `AsGLRptBCPT03`, `AsGLRptBCT01` | 🟢 |
| `02.60.11` | `gl.rpt.glrptbcpt04` | Kết quả hoạt động kinh doanh theo kỳ | rpt | `AsGLRptBCPT04`, `AsGLRptBCT01` | 🟢 |
| `02.60.14` | `gl.rpt.glrptbcpt05` | So sánh tình hình thực hiện ngân sách | rpt | `AsGLRptBCPT05`, `AsGLRptBCT01` | 🟢 |
| `02.90.02` | `gl.dict.gldmtk` | Tài khoản | dict | **Eloquent** `GlDmTk` | 🟢 |

### IN — 11 màn

| menuid | Route | Tên | Kind | Nguồn | Active |
|---|---|---|---|---|---|
| `14.20.14` | `in.rpt.inrptbkn04` | Bảng kê phiếu nhập | rpt | `AsGLRptBCT01`, `AsINRptBKN04` | 🟢 |
| `14.20.17` | `in.rpt.inrptthn01` | Tổng hợp hàng nhập | rpt | `AsGLRptBCT01`, `AsINRptTHN01` | 🟢 |
| `14.20.18` | `in.rpt.inrptthn02` | Tổng hợp hàng nhập theo hai chỉ tiêu | rpt | `AsGLRptBCT01`, `AsINRptTHN02` | 🟢 |
| `14.20.20` | `in.rpt.inrptbkx04` | Bảng kê phiếu xuất | rpt | `AsGLRptBCT01`, `AsINRptBKX04` | 🟢 |
| `14.20.23` | `in.rpt.inrptthx01` | Tổng hợp hàng xuất | rpt | `AsGLRptBCT01`, `AsINRptTHX01` | 🟢 |
| `14.20.24` | `in.rpt.inrptthx02` | Tổng hợp hàng xuất theo hai chỉ tiêu | rpt | `AsGLRptBCT01`, `AsINRptTHX02` | 🟢 |
| `14.20.26` | `in.rpt.inrptbk01` | Thông tin tính giá NTXT | rpt | `AsGLRptBCT01`, `AsINRptBK01` | 🟢 |
| `14.20.32` | `in.rpt.inrptctvt02142032` | Sổ chi tiết vật tư (in tất cả) | rpt | `AsGLRptBCT01`, `AsINRptCTVT02` | 🟢 |
| `14.90.02` | `in.dict.indmvt` | Hàng hóa, vật tư | dict | `AsDoiMa`, `AsINGetDMBOM`, `AsINGetDMKHO`, `AsINGetDMNHVT`, `AsINGetDMVT`, `AsInGetDmLoaiGiaTon`, `AsInGetDmLoaiVt`, `ProcedureCaller` | 🟢 |
| `14.90.05` | `in.dict.indmnhvt` | Nhóm hàng hóa, vật tư | dict | `AsINGetDMNHVT` | 🟢 |
| `14.90.14` | `in.dict.indmkho` | Kho hàng | dict | `AsINGetDMKHO` | 🟢 |

### PO — 8 màn

| menuid | Route | Tên | Kind | Nguồn | Active |
|---|---|---|---|---|---|
| `10.10.14` | `po.vch.povchpo3` | Hoá đơn mua hàng trong nước | vch | `AsPODeletePO3`, `AsPOFilt3` | 🟢 |
| `10.20.20` | `po.rpt.porptbk03` | Bảng kê chi phí mua hàng | rpt | `AsGLRptBCT01`, `AsPORptBK03` | 🟢 |
| `10.20.23` | `po.rpt.porptth03` | Tổng hợp chi phí mua hàng | rpt | `AsGLRptBCT01`, `AsPORptTH03` | 🟢 |
| `10.20.26` | `po.rpt.porptbcpt03` | Báo cáo mua hàng theo hai chỉ tiêu | rpt | `AsGLRptBCT01`, `AsPORptBCPT03` | 🟢 |
| `10.30.11` | `po.rpt.arrptbccn01103011` | Sổ chi tiết công nợ một nhà cung cấp | rpt | `AsARRptBCCN01` | 🟢 |
| `10.30.23` | `po.rpt.arrptbccn01103023` | Sổ chi tiết công nợ một nhà cung cấp - | rpt | `AsARRptBCCN01SL` | 🟢 |
| `10.90.14` | `po.dict.podmcp` | Chi phí mua hàng | dict | `AsPOGetDMCP` | 🟢 |
| `10.90.22` | `po.dict.ardmkh` | Nhà cung cấp | dict | `AsARDelDMKH`, `AsARGetDMKH` | 🟢 |

### SI — 2 màn

| menuid | Route | Tên | Kind | Nguồn | Active |
|---|---|---|---|---|---|
| `90.20.05` | `si.vch.sigroupinfo` | Quản lý nhóm người sử dụng | vch | `AsGetGroupInfo`, `AsInsGroupInfo`, `AsSiDelGroupInfo`, `AsUpdGroupInfo` | 🟢 |
| `90.30.05` | `si.vch.smks` | Khoá số liệu | vch | `AssiUpd_ks` | 🟢 |

### SO — 13 màn

| menuid | Route | Tên | Kind | Nguồn | Active |
|---|---|---|---|---|---|
| `06.10.08` | `so.vch.sovchso3` | Hoá đơn bán hàng | vch | `AsSODelPH3`, `AsSOGetCT3`, `AsSoFilt3` | 🟢 |
| `06.20.02` | `so.rpt.sorptbk01062002` | Bảng kê bán hàng | rpt | `AsSIGetDmSo_ct`, `AsSODelPH3`, `AsSORptBK01` | 🟢 |
| `06.20.20` | `so.rpt.sorptbcpt03062020` | Báo cáo chi tiết lãi lỗ theo mặt hàng | rpt | `AsGLRptBCT01`, `AsSORptBCPT03` | 🟢 |
| `06.20.23` | `so.rpt.sorptbcpt04062023` | Báo cáo doanh số theo bộ phận bán hà | rpt | `AsGLRptBCT01`, `AsSORptBCPT04` | 🟢 |
| `06.30.02` | `so.rpt.arrptbk01` | Bảng kê hóa đơn phải thu | rpt | `AsARRptBK01`, `AsGLRptBCT01` | 🟢 |
| `06.30.14` | `so.rpt.arrptbccn01063014` | Sổ chi tiết công nợ một khách hàng | rpt | `AsARRptBCCN01` | 🟢 |
| `06.30.20` | `so.rpt.arrptbccn02` | Bảng cân đối phát sinh công nợ | rpt | `AsARRptBCCN02`, `AsGLRptBCT01` | 🟢 |
| `06.30.26` | `so.rpt.arrptbccn05063026` | Biên bản đôi chiếu công nợ - mẫu tổng  | rpt | `AsARRptBCCN05`, `AsGLRptBCT01` | 🟢 |
| `06.30.35` | `so.rpt.arrptbccn04` | Bảng cân đối phát sinh công nợ theo ch | rpt | `AsARRptBCCN04`, `AsGLRptBCT01` | 🟢 |
| `06.30.38` | `so.rpt.arrptbccn01063038` | Sổ chi tiết công nợ một khách hàng - c | rpt | `AsARRptBCCN01SL` | 🟢 |
| `06.90.02` | `so.dict.ardmkh` | Khách hàng | dict | `AsARDelDMKH`, `AsARGetDMKH` | 🟢 |
| `06.90.11` | `so.dict.ardmplkh` | Phân loại khách hàng | dict | `AsARDelDMPLKH`, `AsARGetDMPLKH` | 🟢 |
| `06.90.14` | `so.dict.ardmnhkh` | Nhóm khách hàng | dict | `AsARGetDMNHKH` | 🔴 |

---

## B. 404 route chưa có component (shell metadata)

### CA — 18 shell (6 bật, 12 tắt)

| menuid | Route | Tên | Kind | Active |
|---|---|---|---|---|
| `04.10.14` | `ca.vch.cavchca5` | Phiếu thanh toán | vch | 🔴 |
| `04.10.20` | `ca.proc.cacdpc` | Số dư đầu các phiếu chi | proc | 🔴 |
| `04.10.23` | `ca.proc.cacdku` | Số dư đầu kỳ của khế ước | proc | 🔴 |
| `04.10.29` | `ca.vch.cacallaiku` | Tính lãi khế ước | vch | 🔴 |
| `04.10.32` | `ca.vch.calaiku` | Điều chỉnh lãi khế ước | vch | 🔴 |
| `04.10.69` | `ca.vch.glpost2gl` | Chuyển số liệu vào sổ cái | vch | 🔴 |
| `04.20.02` | `ca.rpt.carpttmnh01042002` | Sổ quỹ tiền mặt | rpt | 🟢 |
| `04.20.17` | `ca.rpt.carpttmnh05` | Bảng dự tính lãi vay | rpt | 🔴 |
| `04.20.20` | `ca.rpt.carpttmnh03` | Báo cáo khế ước | rpt | 🔴 |
| `04.20.23` | `ca.rpt.carpttmnh07` | Bảng cân đối phát sinh khế ước | rpt | 🔴 |
| `04.20.26` | `ca.rpt.carpttmnh04` | Bảng theo dõi tạm ứng | rpt | 🔴 |
| `04.20.29` | `ca.rpt.glrptbk01` | Bảng kê chứng từ | rpt | 🟢 |
| `04.20.32` | `ca.rpt.carpttmnh01042032` | Sổ kế toán chi tiết quỹ tiền mặt | rpt | 🟢 |
| `04.90.02` | `ca.dict.cadmku` | Khế ước | dict | 🔴 |
| `04.90.08` | `ca.dict.sidmngh` | Ngân hàng | dict | 🟢 |
| `04.90.14` | `ca.dict.sidmct` | Khai báo màn hình chứng từ | dict | 🔴 |
| `90.10.26` | `ca.dict.sidmnt` | Ngoại tệ | dict | 🟢 |
| `90.10.29` | `ca.dict.sidmtgnt` | Tỷ giá ngoại tệ | dict | 🟢 |

### CO — 37 shell (33 bật, 4 tắt)

| menuid | Route | Tên | Kind | Active |
|---|---|---|---|---|
| `17.15.02` | `co.vch.codmcptt171502` | Cập nhật chi phí trả trước | vch | 🟢 |
| `17.15.05` | `co.vch.copostcptt2gl171505` | Phân bổ chi phí trả trước | vch | 🟢 |
| `17.15.08` | `co.vch.congungkhcptt171508` | Ngừng phân bổ chi phí trả trước | vch | 🟢 |
| `17.15.11` | `co.vch.codelpostcp2gl171511` | Xoá phân bổ chi phí trả trước | vch | 🟢 |
| `17.60.02` | `co.rpt.glrptbk01176002` | Bảng kê chứng từ | rpt | 🟢 |
| `17.60.05` | `co.rpt.glrptth01176005` | Tổng hợp phát sinh nhóm theo chỉ tiêu | rpt | 🟢 |
| `17.60.08` | `co.rpt.corptctpbcptt176008` | Bảng tính phân bổ chi phí trả trước | rpt | 🟢 |
| `18.10.02` | `co.vch.glpost2glkc` | Kết chuyển chi phí tự động | vch | 🟢 |
| `18.10.05` | `co.vch.copb` | Phân bổ chi phí tự động | vch | 🟢 |
| `18.10.08` | `co.vch.cocalccost` | Tính giá thành sản phẩm-công trình | vch | 🟢 |
| `18.10.11` | `co.proc.codd1181011` | Nhập giá trị sản phẩm dở dang cuối kỳ | proc | 🟢 |
| `18.10.14` | `co.proc.colk` | Nhập phát sinh lũy kế từ khi khởi công | proc | 🟢 |
| `18.15.02` | `co.vch.codmcptt181502` | Cập nhật chi phí trả trước | vch | 🟢 |
| `18.15.05` | `co.vch.copostcptt2gl181505` | Phân bổ chi phí trả trước | vch | 🟢 |
| `18.15.08` | `co.vch.congungkhcptt181508` | Ngừng phân bổ chi phí trả trước | vch | 🟢 |
| `18.15.11` | `co.vch.codelpostcp2gl181511` | Xoá phân bổ chi phí trả trước | vch | 🟢 |
| `18.20.14` | `co.rpt.inrptbkn04` | Bảng kê phiếu nhập | rpt | 🟢 |
| `18.20.17` | `co.rpt.inrptthn01` | Tổng hợp hàng nhập | rpt | 🟢 |
| `18.20.18` | `co.rpt.inrptthn02` | Tổng hợp hàng nhập theo hai chỉ tiêu | rpt | 🟢 |
| `18.20.20` | `co.rpt.inrptbkx04` | Bảng kê phiếu xuất | rpt | 🟢 |
| `18.20.23` | `co.rpt.inrptthx01` | Tổng hợp hàng xuất | rpt | 🟢 |
| `18.20.26` | `co.rpt.inrptthx02` | Tổng hợp hàng xuất theo hai chỉ tiêu | rpt | 🟢 |
| `18.25.08` | `co.rpt.corptgt03182508` | Bảng giá thành công trình có dự toán | rpt | 🟢 |
| `18.25.11` | `co.rpt.corptgt03182511` | Báo cáo lãi lỗ theo công trình | rpt | 🟢 |
| `18.25.14` | `co.rpt.arrptbccn04` | Bảng cân đối phát sinh công nợ theo cô | rpt | 🟢 |
| `18.30.02` | `co.proc.codd1183002` | Nhập sản phẩm dở dang cuối kỳ | proc | 🔴 |
| `18.30.05` | `co.rpt.cogdbgt` | Bảng giá thành sản phẩm | rpt | 🔴 |
| `18.40.02` | `co.proc.codd1184002` | Nhập sản phẩm dở dang cuối kỳ | proc | 🔴 |
| `18.40.08` | `co.rpt.codmbgt` | Bảng giá thành sản phẩm | rpt | 🔴 |
| `18.60.02` | `co.rpt.glrptbk01186002` | Bảng kê chứng từ | rpt | 🟢 |
| `18.60.05` | `co.rpt.glrptth01186005` | Tổng hợp phát sinh nhóm theo chỉ tiêu | rpt | 🟢 |
| `18.60.08` | `co.rpt.corptctpbcptt186008` | Bảng tính phân bổ chi phí trả trước | rpt | 🟢 |
| `18.90.02` | `co.dict.codmspct189002` | Sản phẩm | dict | 🟢 |
| `18.90.05` | `co.dict.codmspct189005` | Công trình | dict | 🟢 |
| `18.90.08` | `co.dict.codmnhspct` | Nhóm công trình | dict | 🟢 |
| `18.90.17` | `co.dict.gldmkc` | Bút toán kết chuyển tự động | dict | 🟢 |
| `18.90.20` | `co.dict.codmpb` | Bút toán phân bổ tự động | dict | 🟢 |

### FA — 34 shell (24 bật, 10 tắt)

| menuid | Route | Tên | Kind | Active |
|---|---|---|---|---|
| `20.10.02` | `fa.vch.fadmts` | Sổ tài sản cố định | vch | 🟢 |
| `20.10.05` | `fa.vch.fadgts` | Thay đổi nguyên giá | vch | 🟢 |
| `20.10.08` | `fa.vch.fachuyents201008` | Chuyển tài sản cố định | vch | 🔴 |
| `20.10.11` | `fa.vch.fagiamts` | Giảm tài sản | vch | 🟢 |
| `20.10.14` | `fa.vch.fathoikhts` | Tạm ngừng khấu hao tài sản | vch | 🟢 |
| `20.10.17` | `fa.vch.fachuyents201017` | Điều chuyển tài sản | vch | 🟢 |
| `20.10.23` | `fa.vch.facalkhts` | Tính khấu hao tài sản | vch | 🟢 |
| `20.10.26` | `fa.vch.faadjustkhts` | Điều chỉnh khấu hao tài sản | vch | 🟢 |
| `20.10.29` | `fa.vch.fadelkhts` | Xoá khấu hao tài sản | vch | 🟢 |
| `20.10.35` | `fa.vch.fapostts2gl` | Phân bổ khấu hao tài sản | vch | 🟢 |
| `20.10.38` | `fa.vch.fadelts2gl` | Xoá phân bổ khấu hao tài sản | vch | 🟢 |
| `20.15.02` | `fa.vch.fadmcc` | Sổ công cụ dụng cụ | vch | 🟢 |
| `20.15.05` | `fa.vch.fabhcc` | Báo hỏng công cụ dụng cụ | vch | 🟢 |
| `20.15.08` | `fa.vch.fapostcc2gl` | Phân bổ công cụ dụng cụ | vch | 🟢 |
| `20.15.11` | `fa.vch.fadelcc2gl` | Xoá phân bổ công cụ dụng cụ | vch | 🟢 |
| `20.20.17` | `fa.rpt.farptbcts06` | Báo cáo tăng giảm tài sản | rpt | 🟢 |
| `20.20.26` | `fa.rpt.farptbcpt01` | Báo cáo tài sản cố định theo hai chỉ t | rpt | 🔴 |
| `20.20.29` | `fa.rpt.farptbcpt02` | *Báo cáo tài sản hai chỉ tiêu theo ngu | rpt | 🔴 |
| `20.20.32` | `fa.rpt.farptbcpt03` | *Bảng tính khấu hao tài sản theo nguồn | rpt | 🔴 |
| `20.20.35` | `fa.rpt.farptbcpt04` | *Bảng phân bổ khấu hao theo nhóm tài s | rpt | 🔴 |
| `20.20.38` | `fa.rpt.farptbcpt05` | Bảng phân bổ khấu hao theo hai chỉ tiê | rpt | 🔴 |
| `20.20.41` | `fa.rpt.farptbcpt06` | *Bảng phân bổ khấu hao theo nguồn vốn | rpt | 🔴 |
| `20.20.44` | `fa.rpt.farptbcpt07` | *Báo cáo tăng giảm tài sản hai chỉ tiê | rpt | 🔴 |
| `20.20.47` | `fa.rpt.farptbcpt08` | *Báo cáo chi tiết kiểm kê tài sản theo | rpt | 🔴 |
| `20.30.05` | `fa.rpt.farptbcpt09` | *Tổng hợp phân bổ công cụ dụng cụ theo | rpt | 🔴 |
| `20.30.08` | `fa.rpt.inrptbkn04` | Bảng kê phiếu nhập | rpt | 🟢 |
| `20.30.11` | `fa.rpt.inrptthn01` | Tổng hợp hàng nhập | rpt | 🟢 |
| `20.30.14` | `fa.rpt.inrptbkx04` | Bảng kê phiếu xuất | rpt | 🟢 |
| `20.30.17` | `fa.rpt.inrptthx01` | Tổng hợp hàng xuất | rpt | 🟢 |
| `20.90.02` | `fa.dict.fadmnv` | Nguồn vốn | dict | 🟢 |
| `20.90.05` | `fa.dict.fadmldts` | Lý do tăng giảm tài sản | dict | 🟢 |
| `20.90.08` | `fa.dict.fadmbpsd` | Bộ phận sử dụng | dict | 🟢 |
| `20.90.11` | `fa.dict.fadmnhts` | Nhóm tài sản | dict | 🟢 |
| `20.90.17` | `fa.dict.sisysvars` | Khai báo tham số hệ thống | dict | 🟢 |

### GL — 41 shell (15 bật, 26 tắt)

| menuid | Route | Tên | Kind | Active |
|---|---|---|---|---|
| `02.10.02` | `gl.vch.glvchgl1` | Phiếu kế toán | vch | 🟢 |
| `02.10.05` | `gl.vch.glpost2glkc` | Kết chuyển tự động | vch | 🟢 |
| `02.10.08` | `gl.vch.copb` | Phân bổ chi phí tự động | vch | 🔴 |
| `02.10.11` | `gl.vch.glpost2dgtg` | Đánh giá tỷ giá cuối kỳ | vch | 🔴 |
| `02.10.14` | `gl.proc.glcdtk` | Số dư đầu kỳ các tài khoản | proc | 🟢 |
| `02.10.17` | `gl.vch.glnb` | Chứng từ ngoại bảng | vch | 🟢 |
| `02.10.20` | `gl.proc.gltransferglcdtk` | Chuyển số dư tài khoản sang năm sau | proc | 🟢 |
| `02.10.23` | `gl.vch.glpost2gl` | Chuyển số liệu vào sổ cái | vch | 🔴 |
| `02.10.24` | `gl.vch.glbudget` | Khai báo kế hoạch ngân sách | vch | 🟢 |
| `02.20.02` | `gl.rpt.gldmctgs` | Khai báo cách đánh chứng từ ghi sổ | rpt | 🟢 |
| `02.20.05` | `gl.rpt.gldkctgs` | Đăng ký chứng từ ghi sổ | rpt | 🟢 |
| `02.25.02` | `gl.rpt.glrptnkc01all022502` | Sổ cái | rpt | 🟢 |
| `02.25.32` | `gl.rpt.glrptnkc01all022532` | Sổ cái (In tất cả) | rpt | 🔴 |
| `02.30.02` | `gl.rpt.dynamicreport023002` | Sổ cái | rpt | 🔴 |
| `02.30.05` | `gl.rpt.dynamicreport023005` | Nhật ký chứng từ 1-5,9 | rpt | 🔴 |
| `02.30.08` | `gl.rpt.dynamicreport023008` | Nhật ký chứng từ 8 | rpt | 🔴 |
| `02.30.11` | `gl.rpt.dynamicreport023011` | Bảng kê 1,2 | rpt | 🔴 |
| `02.30.14` | `gl.rpt.dynamicreport023014` | Bảng kê số 4 | rpt | 🔴 |
| `02.30.17` | `gl.rpt.dynamicreport023017` | Bảng kê số 5 | rpt | 🔴 |
| `02.30.20` | `gl.rpt.dynamicreport023020` | Bảng kê số 11 | rpt | 🔴 |
| `02.50.14` | `gl.rpt.glrptbctc05` | Báo cáo lưu chuyển tiền tệ (PP gián ti | rpt | 🔴 |
| `02.50.20` | `gl.rpt.glrpttmbctc` | Thuyết minh báo cáo tài chính | rpt | 🟢 |
| `02.50.23` | `gl.dict.glmaubs01` | Khai báo công thức bảng cân đối kế toá | dict | 🔴 |
| `02.50.26` | `gl.dict.glmaupl01` | Khai báo công thức bảng kết quả hoạt đ | dict | 🔴 |
| `02.50.29` | `gl.dict.glmaucf01` | Khai báo công thức bảng lưu chuyển tiề | dict | 🔴 |
| `02.60.02` | `gl.rpt.glrptbcpt08026002` | Phân tích các chỉ tiêu tài chính | rpt | 🟢 |
| `02.60.17` | `gl.rpt.glrptbcpt06` | Bảng kê tình hình hàng nhập kho | rpt | 🔴 |
| `02.60.20` | `gl.rpt.glrptbcpt07` | Bảng kê tình hình hàng xuất kho | rpt | 🔴 |
| `02.60.23` | `gl.rpt.glrptbcpt08026023` | Báo cáo phân tích chỉ tiêu tài chính | rpt | 🔴 |
| `02.65.02` | `gl.vch.glvchcr1` | Bút toán điều chỉnh | vch | 🔴 |
| `02.65.08` | `gl.rpt.glrptbctccr01` | Bảng cân đối số phát sinh | rpt | 🔴 |
| `02.65.11` | `gl.rpt.glrptbctccr02` | Bảng cân đối kế toán | rpt | 🔴 |
| `02.65.14` | `gl.rpt.glrptbctccr03` | Báo cáo kết quả hoạt động kinh doanh | rpt | 🔴 |
| `02.65.17` | `gl.rpt.glrptbctccr04` | Báo cáo lưu chuyển tiền tệ - PP trực t | rpt | 🔴 |
| `02.90.05` | `gl.dict.gldmkc` | Khai báo bút toán kết chuyển | dict | 🟢 |
| `02.90.08` | `gl.dict.gldmdgtg` | Khai báo bút toán đánh giá tỷ giá | dict | 🔴 |
| `02.90.11` | `gl.dict.codmpb` | Khai báo bút toán phân bổ tự động | dict | 🔴 |
| `02.90.14` | `gl.dict.sidmct` | Khai báo màn hình chứng từ | dict | 🔴 |
| `17.90.04` | `gl.dict.sidmphi179004` | Khoản mục phí | dict | 🟢 |
| `90.10.20` | `gl.dict.sidmphi901020` | Khoản mục phí | dict | 🟢 |
| `90.10.23` | `gl.dict.sidmbp` | Danh mục bộ phận | dict | 🟢 |

### HR — 38 shell (0 bật, 38 tắt)

| menuid | Route | Tên | Kind | Active |
|---|---|---|---|---|
| `22.10.02` | `hr.vch.hrhsns221002` | Hồ sơ nhân sự | vch | 🔴 |
| `22.10.05` | `hr.vch.hrqtnangluong` | Quá trình nâng lương | vch | 🔴 |
| `22.10.08` | `hr.vch.hrhsns221008` | Hồ sơ ứng viên | vch | 🔴 |
| `22.10.11` | `hr.vch.hryctd` | Yêu cầu tuyển dụng | vch | 🔴 |
| `22.10.14` | `hr.vch.hrclhsuv` | Chọn lọc hồ sơ ứng viên | vch | 🔴 |
| `22.10.17` | `hr.vch.hrkqpv` | Kết quả phỏng vấn | vch | 🔴 |
| `22.10.20` | `hr.vch.hrhsns221020` | Hồ sơ nhân sự đã nghỉ việc | vch | 🔴 |
| `22.20.02` | `hr.rpt.hrrptage` | Thống kê tuổi lao động | rpt | 🔴 |
| `22.20.05` | `hr.rpt.hrrptdsnkn` | Danh sách ngày kỷ niệm của nhân viên | rpt | 🔴 |
| `22.20.08` | `hr.rpt.hrrptdsktkl` | Danh sách khen thưởng kỷ luật | rpt | 🔴 |
| `22.20.11` | `hr.rpt.hrrptdsttll` | Danh sách thông tin liên lạc của nhân  | rpt | 🔴 |
| `22.20.14` | `hr.rpt.hrrptdsdv` | Danh sách Đảng viên | rpt | 🔴 |
| `22.20.17` | `hr.rpt.hrrpttktdnn` | Thống kê trình độ ngoại ngữ | rpt | 🔴 |
| `22.20.20` | `hr.rpt.hrrpttktdth` | Thống kê trình độ tin học | rpt | 🔴 |
| `22.20.23` | `hr.rpt.hrrpttktddt` | Thống kê trình độ đào tạo | rpt | 🔴 |
| `22.20.26` | `hr.rpt.hrrptdstbcc` | Danh sách trang bị công cụ lao động | rpt | 🔴 |
| `22.20.27` | `hr.rpt.hrrpthdld` | Hợp đồng lao động | rpt | 🔴 |
| `22.30.02` | `hr.rpt.hrrptthns` | Báo cáo tình hình nhân sự | rpt | 🔴 |
| `22.30.05` | `hr.rpt.hrrptns2ct` | Báo cáo nhân sự theo hai chỉ tiêu | rpt | 🔴 |
| `22.30.08` | `hr.rpt.hrrptqtcbp` | Quá trình thay đổi bộ phận | rpt | 🔴 |
| `22.30.14` | `hr.rpt.hrrpthhhd` | Danh sách nhân viên hết hạn HĐLĐ | rpt | 🔴 |
| `22.30.17` | `hr.rpt.hrrpttnld` | Danh sách nhân viên bị tai nạn | rpt | 🔴 |
| `22.30.20` | `hr.rpt.hrrptnstv` | Danh sách nhân viên thôi việc | rpt | 🔴 |
| `22.30.23` | `hr.rpt.hrrptqtncd` | Quá trình nghỉ chế độ | rpt | 🔴 |
| `22.30.29` | `hr.rpt.hrrptother` | Thông tin y tế và thông tin khác | rpt | 🔴 |
| `22.30.32` | `hr.rpt.hrrptbhxh` | Danh sách lao động và quỹ tiền lương n | rpt | 🔴 |
| `22.30.35` | `hr.rpt.hrrptnangluong` | Danh sách nhân viên nâng lương | rpt | 🔴 |
| `22.90.02` | `hr.vch.hrutilities` | Khai báo tổ chức các đơn vị trong công | vch | 🔴 |
| `22.90.05` | `hr.dict.hrdmtbl229005` | Thang bảng lương | dict | 🔴 |
| `22.90.08` | `hr.dict.hrdmtbl229008` | Ngạch bậc | dict | 🔴 |
| `22.90.11` | `hr.dict.hrdmltt` | Lương tối thiểu | dict | 🔴 |
| `22.90.14` | `hr.dict.hrdmcdn` | Chế độ nghỉ | dict | 🔴 |
| `22.90.17` | `hr.dict.hrdmndg` | Nhóm đánh giá | dict | 🔴 |
| `22.90.20` | `hr.dict.hrdmltcdg` | Loại tiêu chuẩn đánh giá | dict | 🔴 |
| `22.90.23` | `hr.dict.hrdmkqdg` | Kết quả đánh giá | dict | 🔴 |
| `22.90.26` | `hr.dict.hrdmopt` | Các trường tuỳ chọn | dict | 🔴 |
| `22.90.29` | `hr.dict.hrdmorther` | Các danh mục khác | dict | 🔴 |
| `22.90.32` | `hr.dict.sisysvars` | Khai báo tham số hệ thống | dict | 🔴 |

### IN — 37 shell (23 bật, 14 tắt)

| menuid | Route | Tên | Kind | Active |
|---|---|---|---|---|
| `14.10.02` | `in.vch.invchin1` | Phiếu nhập kho | vch | 🟢 |
| `14.10.05` | `in.vch.invchin2` | Phiếu xuất kho | vch | 🟢 |
| `14.10.08` | `in.vch.invchin3` | Phiếu xuất điều chuyển kho | vch | 🟢 |
| `14.10.11` | `in.vch.invchin5` | Phiếu xuất công cụ dụng cụ | vch | 🟢 |
| `14.10.14` | `in.vch.invchin6` | Phiếu tháo dỡ lắp ráp | vch | 🟢 |
| `14.10.17` | `in.vch.invchin9` | Điều chỉnh kiểm kê cuối kỳ | vch | 🔴 |
| `14.10.20` | `in.proc.incdvt` | Nhập tồn kho đầu kỳ | proc | 🟢 |
| `14.10.23` | `in.proc.incdfifo` | Nhập tồn kho đầu kỳ NTXT | proc | 🟢 |
| `14.10.26` | `in.vch.incalgiatb` | Tính giá trung bình tháng | vch | 🟢 |
| `14.10.29` | `in.vch.incalgiabqdd` | Tính giá bình quân di động | vch | 🟢 |
| `14.10.32` | `in.vch.incalgiantxt` | Tính giá nhập trước xuất trước | vch | 🟢 |
| `14.10.35` | `in.vch.glpost2gl` | Chuyển số liệu vào sổ cái | vch | 🔴 |
| `14.10.38` | `in.proc.intransferincdvt` | Chuyển tồn kho sang năm sau | proc | 🟢 |
| `14.20.02` | `in.rpt.inrptctvt01142002` | Thẻ kho | rpt | 🟢 |
| `14.20.05` | `in.rpt.inrptctvt02142005` | Thẻ kho (in tất cả) | rpt | 🟢 |
| `14.20.08` | `in.rpt.inrptcd01142008` | Tổng hợp nhập xuất tồn | rpt | 🟢 |
| `14.20.11` | `in.rpt.inrptcd02142011` | Báo cáo tồn kho | rpt | 🟢 |
| `14.20.29` | `in.rpt.inrptctvt01142029` | Sổ chi tiết vật tư | rpt | 🟢 |
| `14.20.35` | `in.rpt.inrptcd01142035` | Nhập xuất tồn: Số lượng - cộng theo nh | rpt | 🔴 |
| `14.20.38` | `in.rpt.inrptcd01142038` | Nhập xuất tồn: Cộng theo phân loại 1/2 | rpt | 🔴 |
| `14.20.41` | `in.rpt.inrptcd01142041` | Nhập xuất tồn: Cộng theo tài khoản | rpt | 🔴 |
| `14.20.44` | `in.rpt.inrptcd01142044` | Nhập xuất tồn: Cộng theo kho và vị trí | rpt | 🔴 |
| `14.20.47` | `in.rpt.inrptcd01142047` | Nhập xuất tồn: Cộng theo theo lô | rpt | 🔴 |
| `14.20.50` | `in.rpt.inrptcd02142050` | Báo cáo tồn kho (in số lượng) | rpt | 🔴 |
| `14.20.53` | `in.rpt.inrptcd02142053` | Báo cáo tồn kho theo kho | rpt | 🔴 |
| `14.20.56` | `in.rpt.dynamicreport` | Bảng giá trung bình | rpt | 🟢 |
| `14.90.08` | `in.dict.indmplvt` | Phân loại hàng hóa, vật tư | dict | 🔴 |
| `14.90.11` | `in.dict.indmnhvat` | Nhóm hàng VAT | dict | 🔴 |
| `14.90.17` | `in.dict.indmvitri` | Vị trí | dict | 🔴 |
| `14.90.20` | `in.dict.indmlo` | Lô hàng | dict | 🟢 |
| `14.90.23` | `in.dict.codmspct` | Công trình | dict | 🟢 |
| `14.90.25` | `in.dict.sidmnhhd` | Nhóm hợp đồng | dict | 🟢 |
| `14.90.26` | `in.dict.sidmhd` | Hợp đồng | dict | 🟢 |
| `14.90.29` | `in.dict.fadmbpsd` | Bộ phận sử dụng công cụ | dict | 🟢 |
| `14.90.32` | `in.dict.sidmhttt` | Dạng nhập xuất | dict | 🔴 |
| `14.90.38` | `in.dict.sisysvars` | Khai báo tham số hệ thống | dict | 🟢 |
| `14.90.41` | `in.dict.sidmct` | Khai báo màn hình chứng từ | dict | 🔴 |

### MM — 13 shell (0 bật, 13 tắt)

| menuid | Route | Tên | Kind | Active |
|---|---|---|---|---|
| `16.10.05` | `mm.vch.mmvchmm3` | Lệnh sản xuất | vch | 🔴 |
| `16.10.10` | `mm.vch.invchin2` | Phiếu xuất nguyên vật liệu | vch | 🔴 |
| `16.10.15` | `mm.vch.invchin1` | Phiếu nhập thành phẩm | vch | 🔴 |
| `16.20.02` | `mm.rpt.mmrptbcpt01` | Báo cáo nhu cầu NVL phục vụ sản xuất | rpt | 🔴 |
| `16.20.05` | `mm.rpt.mmrptbcpt02` | Báo cáo tình hình thực hiện lệnh sản x | rpt | 🔴 |
| `16.20.08` | `mm.rpt.inrptbkn04` | Bảng kê phiếu nhập | rpt | 🔴 |
| `16.20.11` | `mm.rpt.inrptthn02` | Tổng hợp hàng nhập | rpt | 🔴 |
| `16.20.14` | `mm.rpt.inrptbkx04` | Bảng kê phiếu xuất | rpt | 🔴 |
| `16.20.17` | `mm.rpt.inrptthx02` | Tổng hợp hàng xuất | rpt | 🔴 |
| `16.90.02` | `mm.dict.mmdmlotp` | Lô thành phẩm | dict | 🔴 |
| `16.90.05` | `mm.dict.mmtaolotp` | Tạo lô thành phẩm | dict | 🔴 |
| `16.90.08` | `mm.dict.codmspct` | Sản phẩm | dict | 🔴 |
| `16.90.11` | `mm.dict.codmbom` | Định mức sản phẩm | dict | 🔴 |

### PO — 66 shell (30 bật, 36 tắt)

| menuid | Route | Tên | Kind | Active |
|---|---|---|---|---|
| `10.10.02` | `po.vch.povchpo0` | Đề nghị mua hàng | vch | 🔴 |
| `10.10.05` | `po.vch.povchpo1` | Đơn hàng mua | vch | 🟢 |
| `10.10.08` | `po.vch.povchpo2` | Phiếu nhập mua hàng | vch | 🔴 |
| `10.10.11` | `po.vch.povchpo8` | Phiếu nhập mua xuất thẳng | vch | 🔴 |
| `10.10.17` | `po.vch.povchpo7` | Hoá đơn mua hàng nhập khẩu | vch | 🟢 |
| `10.10.20` | `po.vch.povchpo4` | Phiếu chi phí mua hàng | vch | 🟢 |
| `10.10.23` | `po.vch.povchpo5` | Phiếu xuất trả lại nhà cung cấp | vch | 🟢 |
| `10.10.26` | `po.vch.povchpo6` | Hoá đơn mua dịch vụ | vch | 🟢 |
| `10.10.29` | `po.vch.apvchap1` | Phiếu chi tiền hàng | vch | 🔴 |
| `10.10.32` | `po.vch.apvchap2` | Phiếu chi tiền hàng qua ngân hàng | vch | 🔴 |
| `10.10.35` | `po.vch.apvchap3` | Phiếu điều chỉnh công nợ phải trả | vch | 🔴 |
| `10.10.38` | `po.vch.apvchap4` | Phiếu bù trừ công nợ | vch | 🟢 |
| `10.10.41` | `po.vch.appost2tt` | Phân bổ các phiếu thanh toán khác cho  | vch | 🔴 |
| `10.10.44` | `po.proc.arcdkh` | Số dư đầu kỳ công nợ phải trả | proc | 🟢 |
| `10.10.47` | `po.proc.aptt` | Số dư đầu kỳ các hóa đơn phải trả | proc | 🔴 |
| `10.10.50` | `po.vch.arrecalcustbalance` | Tính lại số dư nhà cung cấp | vch | 🔴 |
| `10.10.53` | `po.vch.potain` | Vào các hoá đơn GTGT đầu vào | vch | 🟢 |
| `10.10.56` | `po.vch.glpost2gl` | Chuyển số liệu vào sổ cái | vch | 🔴 |
| `10.20.02` | `po.rpt.porptbk01102002` | Bảng kê mua hàng | rpt | 🟢 |
| `10.20.05` | `po.rpt.porptbk02102005` | Bảng kê mua hàng nhóm theo chỉ tiêu | rpt | 🟢 |
| `10.20.08` | `po.rpt.porptth01102008` | Tổng hợp mua hàng | rpt | 🟢 |
| `10.20.11` | `po.rpt.porptth02102011` | Tổng hợp mua hàng theo kỳ | rpt | 🟢 |
| `10.20.14` | `po.rpt.porptbcpt01102014` | Tình hình thực hiện đơn hàng | rpt | 🔴 |
| `10.20.17` | `po.rpt.porptbcpt02102017` | Tình hình thực hiện phiếu nhập mua hàn | rpt | 🔴 |
| `10.20.29` | `po.rpt.porptbcpt04` | Báo cáo chiết khấu mua hàng | rpt | 🔴 |
| `10.20.32` | `po.rpt.glrptnkc05` | Sổ nhật ký mua hàng | rpt | 🟢 |
| `10.20.35` | `po.rpt.porptbk01102035` | Bảng kê hóa đơn mua hàng nhập khẩu | rpt | 🔴 |
| `10.20.38` | `po.rpt.porptbk01102038` | Bảng kê hóa đơn mua hàng dịch vụ | rpt | 🔴 |
| `10.20.41` | `po.rpt.porptbk01102041` | Bảng kê phiếu chi phí mua hàng | rpt | 🔴 |
| `10.20.44` | `po.rpt.porptbk01102044` | Bảng kê phiếu xuất trả lại nhà cung cấ | rpt | 🔴 |
| `10.20.47` | `po.rpt.porptbk02102047` | Bảng kê hóa đơn mua hàng nhập khẩu nhó | rpt | 🔴 |
| `10.20.50` | `po.rpt.porptbk02102050` | Bảng kê hóa đơn mua hàng dịch vụ nhóm  | rpt | 🔴 |
| `10.20.53` | `po.rpt.porptbk02102053` | Bảng kê phiếu chi phí mua hàng nhóm th | rpt | 🔴 |
| `10.20.56` | `po.rpt.porptbk02102056` | Bảng kê phiếu xuất trả lại nhà cung cấ | rpt | 🔴 |
| `10.20.59` | `po.rpt.porptth01102059` | Tổng hợp hóa đơn mua hàng nhập khẩu | rpt | 🔴 |
| `10.20.62` | `po.rpt.porptth01102062` | Tổng hợp hóa đơn mua hàng dịch vụ | rpt | 🔴 |
| `10.20.65` | `po.rpt.porptth01102065` | Tổng hợp phiếu chi phí mua hàng | rpt | 🔴 |
| `10.20.68` | `po.rpt.porptth01102068` | Tổng hợp phiếu xuất trả lại nhà cung c | rpt | 🔴 |
| `10.20.71` | `po.rpt.porptth02102071` | Tổng hợp hóa đơn mua hàng nhập khẩu th | rpt | 🔴 |
| `10.20.74` | `po.rpt.porptth02102074` | Tổng hợp hóa đơn mua hàng dịch vụ theo | rpt | 🔴 |
| `10.20.77` | `po.rpt.porptth02102077` | Tổng hợp chi phí mua hàng theo kỳ | rpt | 🔴 |
| `10.20.80` | `po.rpt.porptth02102080` | Tổng hợp phiếu xuất trả lại nhà cung c | rpt | 🔴 |
| `10.20.83` | `po.rpt.porptbcpt01102083` | Tình hình thực hiện phiếu nhập/hóa đơn | rpt | 🔴 |
| `10.20.86` | `po.rpt.porptbcpt02102086` | Tình hình thực hiện hóa đơn theo phiếu | rpt | 🔴 |
| `10.30.02` | `po.rpt.aprptbk01` | Bảng kê hóa đơn phải trả | rpt | 🟢 |
| `10.30.05` | `po.rpt.aprptbk02` | Bảng kê hóa đơn theo hạn thanh toán | rpt | 🔴 |
| `10.30.08` | `po.rpt.aprptbk03` | Bảng kê phiếu chi thanh toán tiền hàng | rpt | 🔴 |
| `10.30.14` | `po.rpt.arrptbccn01a103014` | Sổ chi tiết công nợ nhiều nhà cung cấp | rpt | 🟢 |
| `10.30.17` | `po.rpt.arrptbccn02` | Bảng cân đối phát sinh công nợ | rpt | 🟢 |
| `10.30.20` | `po.rpt.arrptbccn03103020` | Tổng hợp số dư công nợ một tài khoản | rpt | 🟢 |
| `10.30.26` | `po.rpt.arrptbccn05103026` | Biên bản đôi chiếu công nợ - mẫu tổng  | rpt | 🟢 |
| `10.30.27` | `po.rpt.arrptbccn01a103027` | Sổ chi tiết công nợ nhiều nhà cung cấp | rpt | 🟢 |
| `10.30.35` | `po.rpt.arrptbccn04` | Bảng cân đối phát sinh công nợ theo ch | rpt | 🟢 |
| `10.30.44` | `po.rpt.arrptbccn03103044` | Tổng hợp số dư công nợ một tài khoản - | rpt | 🟢 |
| `10.30.47` | `po.rpt.arrptbccn03103047` | Tổng hợp số dư công nợ một tài khoản - | rpt | 🟢 |
| `10.30.50` | `po.rpt.arrptbccn05103050` | Biên bản đôi chiếu công nợ - mẫu chi t | rpt | 🟢 |
| `10.90.02` | `po.dict.podmhttt` | Thanh toán | dict | 🟢 |
| `10.90.05` | `po.dict.podmdktt` | Điều khoản thanh toán | dict | 🔴 |
| `10.90.07` | `po.dict.sidmnhhd` | Nhóm hợp đồng | dict | 🟢 |
| `10.90.08` | `po.dict.sidmhd` | Hợp đồng | dict | 🟢 |
| `10.90.11` | `po.dict.sidmbp` | Bộ phận | dict | 🟢 |
| `10.90.12` | `po.dict.podmgiamua` | Giá mua | dict | 🟢 |
| `10.90.25` | `po.dict.ardmplkh` | Phân loại nhà cung cấp | dict | 🟢 |
| `10.90.28` | `po.dict.ardmnhkh` | Phân nhóm nhà cung cấp | dict | 🔴 |
| `10.90.80` | `po.dict.sisysvars` | Khai báo tham số hệ thống | dict | 🟢 |
| `10.90.83` | `po.dict.sidmct` | Khai báo màn hình chứng từ | dict | 🔴 |

### SA — 18 shell (0 bật, 18 tắt)

| menuid | Route | Tên | Kind | Active |
|---|---|---|---|---|
| `24.10.02` | `sa.vch.sabangluong` | Bảng lương | vch | 🔴 |
| `24.10.05` | `sa.vch.saquyluongbp` | Quỹ lương bộ phận | vch | 🔴 |
| `24.20.02` | `sa.rpt.sarptbangluong` | Bảng thanh toán tiền lương | rpt | 🔴 |
| `24.20.05` | `sa.rpt.sarptphieuluong` | Phiếu lương | rpt | 🔴 |
| `24.20.08` | `sa.rpt.sarpttamung` | Bảng thanh toán tạm ứng | rpt | 🔴 |
| `24.20.11` | `sa.rpt.sarptthemgio` | Bảng lương thêm giờ | rpt | 🔴 |
| `24.20.14` | `sa.rpt.sarptthuetncn` | Bảng trích nộp thuế thu nhập cá nhân | rpt | 🔴 |
| `24.20.17` | `sa.rpt.sarptphibhxh` | Trích nộp bảo hiểm xã hội | rpt | 🔴 |
| `24.20.20` | `sa.rpt.sarptphicongdoan` | Trích nộp đoàn phí công đoàn | rpt | 🔴 |
| `24.20.23` | `sa.rpt.sarpttongquyluong` | Bảng tổng hợp tiền lương | rpt | 🔴 |
| `24.20.26` | `sa.rpt.sarptdynbangluong` | Bảng lương (tùy chọn) | rpt | 🔴 |
| `24.90.02` | `sa.dict.sadmxeploai` | Xếp loại | dict | 🔴 |
| `24.90.05` | `sa.dict.sadmsanpham249005` | Sản phẩm | dict | 🔴 |
| `24.90.08` | `sa.dict.sadmsanpham249008` | Công đoạn | dict | 🔴 |
| `24.90.11` | `sa.dict.sadongiasp` | Đơn giá sản phẩm | dict | 🔴 |
| `24.90.14` | `sa.dict.sadmthuetncn` | Thuế TNCN | dict | 🔴 |
| `24.90.17` | `sa.dict.sadmnguoiphuthuoc` | Số người phụ thuộc | dict | 🔴 |
| `24.90.20` | `sa.dict.sisysvars` | Khai báo tham số hệ thống | dict | 🔴 |

### SI — 25 shell (11 bật, 14 tắt)

| menuid | Route | Tên | Kind | Active |
|---|---|---|---|---|
| `90.10.02` | `si.vch.sidmct` | Khai báo các màn hình nhập chứng từ | vch | 🟢 |
| `90.10.05` | `si.vch.sisysvars` | Khai báo tham số hệ thống | vch | 🟢 |
| `90.10.14` | `si.vch.sidmnhhd` | Danh mục nhóm hợp đồng | vch | 🔴 |
| `90.10.17` | `si.vch.sidmhd` | Danh mục hợp đồng | vch | 🔴 |
| `90.10.35` | `si.vch.optfieldinfo` | Danh mục các trường tự do | vch | 🔴 |
| `90.10.38` | `si.vch.optfieldsetup` | Khai báo các trường tự do cho các ctừ | vch | 🔴 |
| `90.10.41` | `si.vch.sidmopt9` | Danh mục tự do 9 (OPT9) | vch | 🔴 |
| `90.10.44` | `si.vch.sidmopt10` | Danh mục tự do 10 (OPT10) | vch | 🔴 |
| `90.10.72` | `si.vch.simaintain901072` | Kiểm tra hạch toán vào tài khoản tổng  | vch | 🔴 |
| `90.10.73` | `si.vch.simaintain901073` | Kiểm tra lệch giữa các sổ (kế toán - k | vch | 🔴 |
| `90.20.02` | `si.vch.smuserinfo902002` | Quản lý người sử dụng | vch | 🟢 |
| `90.20.08` | `si.vch.smuserinfo902008` | Đổi mật khẩu | vch | 🟢 |
| `90.30.02` | `si.vch.year` | Chọn năm làm việc | vch | 🟢 |
| `90.30.08` | `si.vch.simaintain903008` | Bảo trì và kiểm tra dữ liệu | vch | 🔴 |
| `90.30.11` | `si.vch.sibackupdata` | Sao lưu dữ liệu | vch | 🟢 |
| `90.30.14` | `si.vch.siimexdata` | Sao chép vào ra số liệu | vch | 🟢 |
| `90.30.17` | `si.vch.sireordervouchernumber` | Đánh lại số chứng từ | vch | 🟢 |
| `90.30.20` | `si.vch.sirptlogct` | Thống kê cập nhật chứng từ | vch | 🟢 |
| `90.30.23` | `si.vch.siupdatelog` | Thông tin update | vch | 🔴 |
| `90.30.26` | `si.vch.smffy` | Ngày đầu năm tài chính | vch | 🟢 |
| `90.30.29` | `si.vch.siabout` | Thông tin chương trình | vch | 🔴 |
| `90.30.32` | `si.vch.siinfomationproduct` | Giới thiệu sản phẩm | vch | 🟢 |
| `90.40.02` | `si.vch.siupdatetool` | Cập nhật các chỉnh sửa | vch | 🔴 |
| `90.40.05` | `si.vch.sitheme` | Khai báo kiểu menu và màu hệ thống | vch | 🔴 |
| `90.40.11` | `si.vch.sitools` | Công cụ hỗ trợ triển khai | vch | 🔴 |

### SO — 76 shell (29 bật, 47 tắt)

| menuid | Route | Tên | Kind | Active |
|---|---|---|---|---|
| `06.10.02` | `so.vch.sovchso1` | Đơn đặt hàng | vch | 🟢 |
| `06.10.05` | `so.vch.sovchso2` | Phiếu xuất bán hàng | vch | 🔴 |
| `06.10.11` | `so.vch.sovchso4` | Phiếu nhập hàng bán bị trả lại | vch | 🟢 |
| `06.10.14` | `so.vch.sovchso5` | Hoá đơn dịch vụ | vch | 🟢 |
| `06.10.20` | `so.vch.arvchar1` | Phiếu thu tiền hàng | vch | 🔴 |
| `06.10.23` | `so.vch.arvchar2` | Phiếu thu tiền hàng qua ngân hàng | vch | 🔴 |
| `06.10.26` | `so.vch.arvchar3` | Phiếu điều chỉnh công nợ phải thu | vch | 🔴 |
| `06.10.29` | `so.vch.arvchar4` | Phiếu bù trừ công nợ | vch | 🟢 |
| `06.10.32` | `so.vch.arpost2tt` | Phân bổ các phiếu thanh toán khác cho  | vch | 🔴 |
| `06.10.35` | `so.vch.sotaout` | Vào các hóa đơn GTGT đầu ra | vch | 🟢 |
| `06.10.40` | `so.proc.arcdkh` | Số dư đầu kỳ công nợ phải thu | proc | 🟢 |
| `06.10.43` | `so.proc.artt` | Số dư đầu kỳ các hóa đơn phải thu | proc | 🔴 |
| `06.10.46` | `so.vch.arrecalcustbalance` | Tính số dư tức thời khách hàng | vch | 🔴 |
| `06.10.80` | `so.vch.glpost2gl` | Chuyển số liệu vào sổ cái | vch | 🔴 |
| `06.20.05` | `so.rpt.sorptbk02062005` | Bảng kê bán hàng nhóm theo chỉ tiêu | rpt | 🟢 |
| `06.20.08` | `so.rpt.sorptth01062008` | Tổng hợp bán hàng | rpt | 🟢 |
| `06.20.11` | `so.rpt.sorptth02062011` | Tổng hợp bán hàng theo kỳ | rpt | 🟢 |
| `06.20.14` | `so.rpt.sorptbcpt01062014` | Tình hình thực hiện đơn hàng | rpt | 🔴 |
| `06.20.17` | `so.rpt.sorptbcpt02062017` | Tình hình thực hiện phiếu xuất bán hàn | rpt | 🔴 |
| `06.20.26` | `so.rpt.sorptbcpt06` | Báo cáo bán hàng theo hai chỉ tiêu | rpt | 🟢 |
| `06.20.29` | `so.rpt.sorptbcpt07` | Báo cáo bán hàng theo ba chỉ tiêu | rpt | 🔴 |
| `06.20.32` | `so.rpt.sorptbcpt08` | Báo cáo chiết khấu bán hàng | rpt | 🔴 |
| `06.20.35` | `so.rpt.sorptbcpt09` | Báo cáo chiết khấu thương mại | rpt | 🔴 |
| `06.20.38` | `so.rpt.sorptbcpt10` | Báo cáo chiết khấu thanh toán | rpt | 🔴 |
| `06.20.41` | `so.rpt.sorptcvt01` | Bảng kê tính cước vận tải | rpt | 🔴 |
| `06.20.44` | `so.rpt.sorptcvt02` | Tổng hợp tính cước vận tải | rpt | 🔴 |
| `06.20.47` | `so.rpt.sorptlailo062047` | Báo cáo lãi lỗ theo hợp đồng | rpt | 🟢 |
| `06.20.50` | `so.rpt.glrptnkc04` | Sổ nhật ký bán hàng | rpt | 🟢 |
| `06.20.53` | `so.rpt.sorptbk01062053` | Bảng kê phiếu nhập hàng bán bị trả lại | rpt | 🔴 |
| `06.20.56` | `so.rpt.sorptbk01062056` | Bảng kê hóa đơn dịch vụ | rpt | 🔴 |
| `06.20.59` | `so.rpt.sorptbk02062059` | Bảng kê phiếu nhập hàng bán bị trả lại | rpt | 🔴 |
| `06.20.62` | `so.rpt.sorptbk02062062` | Bảng kê hóa đơn dịch vụ nhóm theo chỉ  | rpt | 🔴 |
| `06.20.65` | `so.rpt.sorptth01062065` | Tổng hợp phiếu nhập hàng bán bị trả lạ | rpt | 🔴 |
| `06.20.68` | `so.rpt.sorptth01062068` | Tổng hợp hóa đơn dịch vụ | rpt | 🔴 |
| `06.20.71` | `so.rpt.sorptth02062071` | Tổng hợp phiếu nhập hàng bán bị trả lạ | rpt | 🔴 |
| `06.20.74` | `so.rpt.sorptth02062074` | Tổng hợp hóa đơn dịch vụ theo kỳ | rpt | 🔴 |
| `06.20.77` | `so.rpt.sorptbcpt01062077` | Tình hình thực hiện xuất hàng/hóa đơn  | rpt | 🔴 |
| `06.20.80` | `so.rpt.sorptbcpt02062080` | Tình hình thực hiện xuất hóa đơn theo  | rpt | 🔴 |
| `06.20.83` | `so.rpt.sorptbcpt03062083` | Báo cáo chi tiết lãi lỗ theo mặt hàng  | rpt | 🟢 |
| `06.20.86` | `so.rpt.sorptbcpt04062086` | Báo cáo doanh số theo nhân viên bán hà | rpt | 🟢 |
| `06.20.89` | `so.rpt.sorptlailo062089` | Báo cáo tổng hợp lãi lỗ theo hợp đồng | rpt | 🟢 |
| `06.30.05` | `so.rpt.arrptbk02` | Bảng kê hóa đơn theo hạn thanh toán | rpt | 🔴 |
| `06.30.08` | `so.rpt.arrptbk03` | Bảng kê phiếu thu thanh toán tiền hàng | rpt | 🔴 |
| `06.30.17` | `so.rpt.arrptbccn01a063017` | Sổ chi tiết công nợ nhiều khách hàng | rpt | 🟢 |
| `06.30.23` | `so.rpt.arrptbccn03063023` | Tổng hợp số dư công nợ một tài khoản | rpt | 🟢 |
| `06.30.32` | `so.rpt.arrptbccn06` | Bảng cân đối công nợ theo hạn thanh to | rpt | 🔴 |
| `06.30.41` | `so.rpt.arrptbccn01a063041` | Sổ chi tiết công nợ nhiều khách hàng ( | rpt | 🟢 |
| `06.30.44` | `so.rpt.arrptbccn03063044` | Tổng hợp số dư công nợ một tài khoản - | rpt | 🟢 |
| `06.30.47` | `so.rpt.arrptbccn03063047` | Tổng hợp số dư công nợ một tài khoản - | rpt | 🟢 |
| `06.30.50` | `so.rpt.arrptbccn05063050` | Biên bản đôi chiếu công nợ - mẫu chi t | rpt | 🟢 |
| `06.90.05` | `so.dict.sodmhttt` | Thanh toán | dict | 🟢 |
| `06.90.08` | `so.dict.sodmdktt` | Điều khoản thanh toán | dict | 🔴 |
| `06.90.17` | `so.dict.sodmck` | Chiết khấu | dict | 🔴 |
| `06.90.20` | `so.dict.sodmkm` | Khuyến mại | dict | 🔴 |
| `06.90.23` | `so.dict.sodmtkm` | Hàng trả khuyến mại | dict | 🔴 |
| `06.90.26` | `so.dict.sodmhhkm` | Hàng hóa khuyến mại | dict | 🔴 |
| `06.90.29` | `so.dict.sodmgiaban` | Giá bán | dict | 🟢 |
| `06.90.31` | `so.dict.sidmnhhd` | Nhóm hợp đồng | dict | 🟢 |
| `06.90.32` | `so.dict.sidmhd` | Hợp đồng | dict | 🟢 |
| `06.90.35` | `so.dict.sidmbp` | Bộ phận | dict | 🟢 |
| `06.90.38` | `so.dict.sodmnvkd` | Nhân viên kinh doanh | dict | 🟢 |
| `06.90.41` | `so.dict.sodmtd` | Các tuyến đường | dict | 🔴 |
| `06.90.44` | `so.dict.sodmptvt` | Phương tiện vận tải | dict | 🔴 |
| `06.90.47` | `so.dict.sodmdgvt` | Giá vận tải | dict | 🔴 |
| `06.90.50` | `so.dict.sodmts` | Thuế suất | dict | 🟢 |
| `06.90.53` | `so.dict.sidmct` | Khai báo màn hình chứng từ | dict | 🔴 |
| `06.90.56` | `so.dict.sisysvars` | Khai báo tham số hệ thống | dict | 🟢 |
| `06.95.01` | `so.rpt.sond51dmqdadhd` | Quyết định in hoá đơn tự in | rpt | 🔴 |
| `06.95.02` | `so.rpt.sond51dmmhd` | Khai báo mẫu hoá đơn tự in | rpt | 🔴 |
| `06.95.03` | `so.rpt.sond51phhd` | Phát hành mẫu hoá đơn tự in | rpt | 🔴 |
| `06.95.04` | `so.rpt.sond51bkhd` | Bảng kê hoá đơn tự in | rpt | 🔴 |
| `06.95.05` | `so.rpt.sond51huyhd` | Thông báo huỷ hoá đơn tự in | rpt | 🔴 |
| `06.95.06` | `so.rpt.sond51mathd` | Thông báo mất, cháy, hỏng hoá đơn tự i | rpt | 🔴 |
| `06.95.07` | `so.rpt.sond51xoahd` | Thông báo xoá hoá đơn tự in | rpt | 🔴 |
| `06.95.08` | `so.rpt.sond51bmhd` | Bảo mật hoá đơn tự in | rpt | 🔴 |
| `06.95.09` | `so.rpt.sond51tkhd` | Tình hình sử dụng hoá đơn tự in | rpt | 🔴 |

### SYSTEM — 1 shell (1 bật, 0 tắt)

| menuid | Route | Tên | Kind | Active |
|---|---|---|---|---|
| `90.40.14` | `system.balance.index` | Nhập/Chuyển số dư | balance | 🟢 |
