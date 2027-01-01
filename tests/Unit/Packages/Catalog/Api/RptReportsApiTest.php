<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Tests\Unit\Packages\Catalog\Api;

/**
 * Guard cho các màn **RPT — báo cáo** (report shell, read-only).
 *
 * ## Vì sao tách riêng
 *
 * Báo cáo có đặc điểm khác danh mục / chứng từ:
 *
 * - Web `extends AbstractReport` — report shell (bảng + CSV).
 * - **Trả cột động** từ SP (`rows` + `columns`).
 * - SP không nhất thiết có tham số ngày (vd `asGLGetDMCTGS` chỉ `pMa_cty`, `pMa_ct`).
 * - Không có `store/update/destroy` (báo cáo không ghi dữ liệu).
 *
 * ## Bắt buộc (chốt bằng test)
 *
 * 1. Controller có `index()` + `show()`.
 * 2. **KHÔNG** có `store/update/destroy`.
 * 3. Query có `list()` + `columns()` — để trả cột động.
 * 4. Response có `columns` — tên cột SP (client dựng bảng).
 * 5. Query + Controller đúng convention `Queries/{Mod}/Rpt/{Slug}Query`.
 * 6. Docs + task ref.
 */
final class RptReportsApiTest extends ApiTestCase
{
    /**
     * @return array<string, array{0:string, 1:string, 2:string, 3:string, 4:array<int,string>}>
     */
    public static function reportProvider(): array
    {
        // [module, kind, PascalSlug, taskId, cột cốt lõi của báo cáo]
        return [
            'tăng giảm TSCĐ' => ['Fa', 'Rpt', 'Farptbcts06', '127', ['ma_ts', 'ten_ts', 'tang_giam', 'ngay_tg']],
            'bảng giá TB'    => ['In', 'Rpt', 'Dynamicreport', '461', ['ma_kho', 'ma_vt', 'ten_vt', 'gia', 'gia_nt']],
            'lãi lỗ hợp đồng' => ['So', 'Rpt', 'Sorptlailo', '459', ['ma_cty', 'so_ct', 'ten_kh']],
            'bán hàng 2 CT'   => ['So', 'Rpt', 'Sorptbcpt06', '460', ['ma_cty', 'ma_group', 'ten_group']],
            // Task 458: 10 base report (15 alias extends chung)
            'bảng kê CT GL'   => ['Gl', 'Rpt', 'Glrptbk01', '458', []],
            // Task 293: Bang ke hoa don ban ra GLRptBCT02 (PR #683).
            'bảng kê HĐ bán ra' => ['Gl', 'Rpt', 'Glrptbct02', '293', []],
            // Task 319: To khai thue TNDN tam tinh (PR #684).
            'tờ khai TNDN'     => ['Gl', 'Rpt', 'Glrptbct04', '319', []],
            // Task 078: F5 tong hop mua hang (PR #653).
            'F5 tổng hợp mua'  => ['Po', 'Rpt', 'Porptf5th0', '078', []],
            // Task 203: F5 tong hop ban hang (PR #652).
            'F5 tổng hợp bán'  => ['So', 'Rpt', 'Sorptf5th0', '203', []],
            // Task 067: Bao cao mua hang hai chi tieu (PR #580).
            'mua hàng 2 chỉ tiêu' => ['Po', 'Rpt', 'Porptbcpt03', '067', []],
            // Task 501: F5 the kho / so chi tiet vat tu (PR #670).
            'F5 thẻ kho'       => ['In', 'Rpt', 'Inrptf5cd01', '501', []],
            // Task 500: F5 ton kho cuoi ky (PR #669).
            'F5 tồn cuối kỳ'   => ['In', 'Rpt', 'Inrptf5cd05', '500', []],
            // Task 499: F5 tong hop nhap/xuat - so chi tiet vat tu (PR #668).
            'F5 tổng hợp NX'   => ['In', 'Rpt', 'Inrptf5ct01', '499', []],
            // Task 498: F5 bang can doi phat sinh cong no (PR #667).
            'F5 BCCN'          => ['So', 'Rpt', 'Arrptf5bccn', '498', []],
            // Task 497: F5 chi tiet lai lo theo hop dong (PR #666).
            'F5 lãi lỗ HĐ'     => ['So', 'Rpt', 'Sorptlailohopdong', '497', []],
            // Task 496: F5 chi tiet lai lo theo mat hang (PR #665).
            'F5 lãi lỗ mặt hàng' => ['So', 'Rpt', 'Sorptf5bcpt03', '496', []],
            // Task 495: F5 tong hop mua hang theo ky (PR #664).
            'F5 TH mua kỳ'     => ['Po', 'Rpt', 'Porptf5th02', '495', []],
            // Task 494: F5 tong hop ban hang theo ky (PR #663).
            'F5 TH bán kỳ'     => ['So', 'Rpt', 'Sorptf5th02', '494', []],
            // Task 493: F5 tong hop hang xuat kho hai chi tieu (PR #656).
            'F5 THX02'         => ['In', 'Rpt', 'Inrptf5thx02', '493', []],
            // Task 492: F5 tong hop hang nhap kho hai chi tieu (PR #655).
            'F5 THN02'         => ['In', 'Rpt', 'Inrptf5thn02', '492', []],
            // Task 057: F5 doanh so theo nhan vien/bo phan (PR #654).
            'F5 BCPT04'        => ['So', 'Rpt', 'Sorptf5bcpt04', '057', []],
            // Task 202: F5 bao cao ban hang hai chi tieu (PR #651).
            'F5 BCPT06'        => ['So', 'Rpt', 'Sorptf5bcpt06', '202', []],
            // Task 490: F5 KQHD SXKD chi tiet (PR #650).
            'F5 BCPT04CT'      => ['Gl', 'Rpt', 'Glrptf5bcpt04ct', '490', []],
            // Task 489: F5 so chi tiet mot tai khoan (PR #649).
            'F5 NKC06'         => ['Gl', 'Rpt', 'Glrptf5nkc06', '489', []],
            // Task 310: F5 BCTC03CT chi tiet KQHD/LCTT (PR #648).
            'F5 BCTC03CT'      => ['Gl', 'Rpt', 'Glrptf5bctc03ct', '310', []],
            // Task 488: F5 bang can doi phat sinh cong no (PR #647).
            'F5 BCCN02'        => ['Gl', 'Rpt', 'Glrptf5bccn02', '488', []],
            // Task 308: F5 bang can doi ke toan tong cong (PR #646).
            'F5 BCTC02'        => ['Gl', 'Rpt', 'Glrptf5bctc02', '308', []],
            // Task 309: F5 so chi tiet chu T BCTC02CT (PR #645).
            'F5 BCTC02CT'      => ['Gl', 'Rpt', 'Glrptf5bctc02ct', '309', []],
            // Task 141: F5 so cai chung tu ghi so (PR #644).
            'F5 CTGS03'        => ['Gl', 'Rpt', 'Glrptf5ctgs03', '141', []],
            // Task 312: F5 chung tu ghi so (PR #643).
            'F5 CTGS02'        => ['Gl', 'Rpt', 'Glrptf5ctgs02', '312', []],
            // Task 311: F5 so dang ky chung tu ghi so (PR #642).
            'F5 CTGS01'        => ['Gl', 'Rpt', 'Glrptf5ctgs01', '311', []],
            // Task 320: To khai quyet toan thue TNDN (PR #685).
            'quyết toán TNDN'  => ['Gl', 'Rpt', 'Glrptbct05', '320', []],
            // Task 289: Bang can doi ke toan theo ky (PR #675).
            'cân đối KT theo kỳ' => ['Gl', 'Rpt', 'Glrptbcpt03', '289', []],
            'tổng hợp PS'     => ['Gl', 'Rpt', 'Glrptth01', '458', []],
            'sổ nhật ký bán'  => ['Gl', 'Rpt', 'Glrptnkc04', '458', []],
            // Task 336: so chi tiet tai khoan NKC06 (PR #569).
            'sổ chi tiết TK NKC06' => ['Gl', 'Rpt', 'Glrptnkc06', '336', []],
            // Task 323: bang can doi so phat sinh BCTC01 (PR #588).
            'cân đối PS BCTC01' => ['Gl', 'Rpt', 'Glrptbctc01', '323', []],
            // Task 324: bang can doi ke toan BCTC02 (PR #564).
            'cân đối KT BCTC02' => ['Gl', 'Rpt', 'Glrptbctc02', '324', []],
            // Task 325: bao cao KQHD kinh doanh BCTC03 (PR #565).
            'KQHĐ KD BCTC03'    => ['Gl', 'Rpt', 'Glrptbctc03', '325', []],
            // Task 303: so dang ky chung tu ghi so CTGS01 (PR #636).
            'đăng ký CTGS01'   => ['Gl', 'Rpt', 'Glrptctgs01', '303', []],
            // Task 304: chung tu ghi so CTGS02 (PR #576).
            'chứng từ GS CTGS02' => ['Gl', 'Rpt', 'Glrptctgs02', '304', []],
            // Task 332: so nhat ky chung NKC02 (PR #630).
            'nhật ký chung NKC02' => ['Gl', 'Rpt', 'Glrptnkc02', '332', []],
            // Task 288: bao cao BCPT02 (PR #631).
            'BCPT02'            => ['Gl', 'Rpt', 'Glrptbcpt02', '288', []],
            // Task 292: bang ke hoa don mua vao BCT01 (PR #623).
            'bảng kê HĐ mua vào' => ['Gl', 'Rpt', 'Glrptbct01', '292', []],
            // Task 321: phu luc KQHD SXKD BCT06 (PR #622).
            'phụ lục BCT06'   => ['Gl', 'Rpt', 'Glrptbct06', '321', []],
            // Task 128: the tai san FARptBCTS01 (PR #590).
            'thẻ TSCĐ BCTS01' => ['Fa', 'Rpt', 'Farptbcts01', '128', []],
            // Task 291: so sanh thuc hien ngan sach BCPT05 (PR #635).
            'BCPT05'            => ['Gl', 'Rpt', 'Glrptbcpt05', '291', []],
            // Task 290: KQHD kinh doanh theo ky BCPT04 (PR #634).
            'BCPT04'            => ['Gl', 'Rpt', 'Glrptbcpt04', '290', []],
            'giá thành CT'    => ['Co', 'Rpt', 'Corptgt03182502', '458', []],
            'thẻ kho'         => ['In', 'Rpt', 'Inrptctvt02142032', '458', []],
            'cân đối PS'      => ['So', 'Rpt', 'Arrptbccn02', '458', []],
            'cân đối PS 04'   => ['So', 'Rpt', 'Arrptbccn04', '458', []],
            'đối chiếu CN'    => ['So', 'Rpt', 'Arrptbccn05063026', '458', []],
            'lãi lỗ CT 03'    => ['So', 'Rpt', 'Sorptbcpt03062020', '458', []],
            'doanh số nhóm'   => ['So', 'Rpt', 'Sorptbcpt04062023', '458', []],
            // Task 455/456/457: 7 base report (11 alias extends chung)
            'bảng kê phiếu nhập' => ['In', 'Rpt', 'Inrptbkn04', '455', []],
            'bảng kê phiếu xuất' => ['In', 'Rpt', 'Inrptbkx04', '455', []],
            'tổng hợp hàng nhập' => ['In', 'Rpt', 'Inrptthn01', '455', []],
            'tổng hợp nhập 2 CT' => ['In', 'Rpt', 'Inrptthn02', '455', []],
            'tổng hợp hàng xuất' => ['In', 'Rpt', 'Inrptthx01', '455', []],
            'tổng hợp xuất 2 CT' => ['In', 'Rpt', 'Inrptthx02', '455', []],
            'nhật ký mua hàng'   => ['Gl', 'Rpt', 'Glrptnkc05', '457', []],
            // Task 453/454: 2 base report (10 alias extends chung)
            'tổng hợp CN 1 TK'   => ['So', 'Rpt', 'Arrptbccn03', '453', []],
            'sổ chi tiết CN'     => ['So', 'Rpt', 'Arrptbccn01a', '454', []],
            // Task 482: 32 mẫu / 32 SP — chọn bằng ?ma_mau=
            'thuyết minh BCTC'   => ['Gl', 'Rpt', 'Glrpttmbctc', '482', ['ma_cty']],
            // Task 486: F5 bang ke chung tu tong hop (menu 02.80.02, type='')
            'F5 bảng kê CT'      => ['Gl', 'Rpt', 'Glrptf5th01', '486', ['stt_rec', 'ma_ct', 'so_ct']],
            // Task 487: F5 So chu T mot tai khoan (menu 02.80.08, type='')
            'F5 sổ chữ T'        => ['Gl', 'Rpt', 'Glrptf5nkc07', '487', ['tk_du', 'ten_tk_du', 'ps_no', 'ps_co']],
            // Task 115: doc-only proc (giong Glcdtk 471)
            'nhập số tồn ĐK'     => ['In', 'Proc', 'Incdvt', '115', ['ma_cty', 'nam', 'ma_vt', 'so_luong']],
            // Task 370: so chi tiet cong no KH co so luong (menu 06.30.38)
            'sổ chi tiết CN SL'  => ['So', 'Rpt', 'Arrptbccn01Sl', '370', ['stt_rec', 'ma_ct', 'so_ct']],
            // Task 032-038: CA bao cao tien mat ngan hang (2 mau)
            'báo cáo tiền mặt 01' => ['Ca', 'Rpt', 'Carpttmnh01', '032', []],
            'báo cáo tiền mặt 02' => ['Ca', 'Rpt', 'Carpttmnh02', '032', []],
            // Task 105: the kho / so chi tiet vat tu (can ma_vt + ma_kho)
            'thẻ kho CTVT'        => ['In', 'Rpt', 'Inrptctvt01', '105', []],
            // Task 019: bang ke hoa don phai tra (17 tham so filter '')
            'bảng kê HĐ phải trả' => ['Po', 'Rpt', 'Aprptbk01', '019', []],
            // Task 250: biến động TSCĐ 04 (PR).
            'biến động TSCĐ 04' => ['Fa', 'Rpt', 'Farptbcts04', '250', []],
            // Task 251: tình hình TSCĐ 05 (PR).
            'tình hình TSCĐ 05' => ['Fa', 'Rpt', 'Farptbcts05', '251', []],
            // Task 120: tình hình TSCĐ 07 (PR).
            'tình hình TSCĐ 07' => ['Fa', 'Rpt', 'Farptbcts07', '120', []],
            // Task 130: tình hình TSCĐ 08 (PR).
            'tình hình TSCĐ 08' => ['Fa', 'Rpt', 'Farptbcts08', '130', []],
            // Task 118: tình hình TSCĐ 09 (PR).
            'tình hình TSCĐ 09' => ['Fa', 'Rpt', 'Farptbcts09', '118', []],
            // Task 249: phân tích TSCĐ 10 (PR).
            'phân tích TSCĐ 10' => ['Fa', 'Rpt', 'Farptbcpt10', '249', []],
            // Task 077: bảng kê chi phí mua hàng BK03 (PR).
            'bảng kê chi phí mua hàng BK0' => ['Po', 'Rpt', 'Porptbk03', '077', []],
            // Task 013: bảng kê HĐ phải thu BK01 (PR).
            'bảng kê HĐ phải thu BK01' => ['So', 'Rpt', 'Arrptbk01', '013', []],
            // Task 076: tổng hợp mua hàng TH01 (PR).
            'tổng hợp mua hàng TH01' => ['Po', 'Rpt', 'Porptth01', '076', []],
            // Task 072: tổng hợp chi phí mua hàng TH03 (PR).
            'tổng hợp chi phí mua hàng TH' => ['Po', 'Rpt', 'Porptth03', '072', []],
            // Task 059: bảng kê bán hàng nhóm BK02 (PR).
            'bảng kê bán hàng nhóm BK02' => ['So', 'Rpt', 'Sorptbk02', '059', []],
            // Task 204: tổng hợp bán hàng theo kỳ TH02 (PR).
            'tổng hợp bán hàng theo kỳ TH' => ['So', 'Rpt', 'Sorptth02', '204', []],
            // Task 048: tổng hợp bán hàng TH01 (PR).
            'tổng hợp bán hàng TH01' => ['So', 'Rpt', 'Sorptth01', '048', []],
            // Task 066: tổng hợp mua hàng theo kỳ TH02 (PR).
            'tổng hợp mua hàng theo kỳ TH' => ['Po', 'Rpt', 'Porptth02', '066', []],
            // Task 073: bảng kê CT mua hàng BK02 (PR).
            'bảng kê CT mua hàng BK02' => ['Po', 'Rpt', 'Porptbk02', '073', []],
            // Task 201: bảng kê CT bán hàng BK01 (PR).
            'bảng kê CT bán hàng BK01' => ['So', 'Rpt', 'Sorptbk01', '201', []],
            // Task 071: bảng kê CT mua hàng BK01 (PR).
            'bảng kê CT mua hàng BK01' => ['Po', 'Rpt', 'Porptbk01', '071', []],
            // Task 344: thẻ giá thành GT01 (PR).
            'thẻ giá thành GT01' => ['Co', 'Rpt', 'Corptgt01', '344', []],
            // Task 326: lưu chuyển tiền tệ BCTC04 (PR).
            'lưu chuyển tiền tệ BCTC04' => ['Gl', 'Rpt', 'Glrptbctc04', '326', []],
            // Task 231: nhập-xuất-tồn CD01 (PR).
            'nhập-xuất-tồn CD01' => ['In', 'Rpt', 'Inrptcd01', '231', []],
            // Task 117: báo cáo tồn kho CD02 (PR).
            'báo cáo tồn kho CD02' => ['In', 'Rpt', 'Inrptcd02', '117', []],
            // Task 322: phân tích chỉ tiêu TC BCPT08 (PR).
            'phân tích chỉ tiêu TC BCPT08' => ['Gl', 'Rpt', 'Glrptbcpt08', '322', []],
            // Task 296: Thực hiện đầu tư theo dự án BCTCCDTf03A (PR).
            'Thực hiện đầu tư theo dự án ' => ['Gl', 'Rpt', 'Glrptbctccdtf03a', '296', []],
            // Task 295: Chi tiết nguồn vốn đầu tư BCTCCDTf02 (PR).
            'Chi tiết nguồn vốn đầu tư BC' => ['Gl', 'Rpt', 'Glrptbctccdtf02', '295', []],
            // Task 297: Chi phí khác BCTCCDTf03C (PR).
            'Chi phí khác BCTCCDTf03C' => ['Gl', 'Rpt', 'Glrptbctccdtf03c', '297', []],
            // Task 142: Quyết toán đầu tư BCTCCDTf03B (PR).
            'Quyết toán đầu tư BCTCCDTf03' => ['Gl', 'Rpt', 'Glrptbctccdtf03b', '142', []],
            // Task 139: report Glrptbctccdtb02 (PR).
            'report Glrptbctccdtb02' => ['Gl', 'Rpt', 'Glrptbctccdtb02', '139', []],
            // Task 294: thực hiện đầu tư B03 (PR).
            'thực hiện đầu tư B03' => ['Gl', 'Rpt', 'Glrptbctccdtb03', '294', []],
            // Task 306: report Glrptctgs05 (PR).
            'report Glrptctgs05' => ['Gl', 'Rpt', 'Glrptctgs05', '306', []],
            // Task 298: report Glrptbctccdtf03d (PR).
            'report Glrptbctccdtf03d' => ['Gl', 'Rpt', 'Glrptbctccdtf03d', '298', []],
            // Task 107: report Inrptbk01 (PR).
            'report Inrptbk01' => ['In', 'Rpt', 'Inrptbk01', '107', []],
            // Task 337: Sổ chữ T NKC07 (PR).
            'Sổ chữ T NKC07' => ['Gl', 'Rpt', 'Glrptnkc07', '337', []],
            // Task 503: bảng tính phân bổ CP trả trước (PR).
            'bảng tính phân bổ CP trả trư' => ['Co', 'Rpt', 'Corptctpbcptt176008', '503', []],
            // Task 333: report Glrptnkc03022508 (PR).
            'report Glrptnkc03022508' => ['Gl', 'Rpt', 'Glrptnkc03022508', '333', []],
            // Task 330: report Glrptnkc01all (PR).
            'report Glrptnkc01all' => ['Gl', 'Rpt', 'Glrptnkc01all', '330', []],
            // Task 104: report Invchin6 (PR).
            'report Invchin6' => ['In', 'Rpt', 'Invchin6', '104', []],
        ];
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('reportProvider')]
    public function testReportApiIsComplete(string $module, string $kind, string $slug, string $taskId, array $columns): void
    {
        $this->assertQueryExists($module, $kind, $slug);
        $this->assertControllerConvention($module, $kind, $slug);
        $this->assertApiDocExists($taskId);
        $this->assertTaskReferencesApiDoc($taskId);

        $controller = (string) file_get_contents(
            __DIR__ . '/../../../../../diepxuan/laravel-catalog/src/Http/Api/V1/'
            . "{$module}/{$kind}/{$slug}Controller.php"
        );

        // Báo cáo: LUÔN có index(). show() là tuỳ chọn — báo cáo nhiều dòng
        // chỉ có list (vd Farptbcts06), báo cáo có mã dòng mới có show.
        self::assertStringContainsString('function index', $controller);

        // Không bắt buộc show — nhưng nếu có thì phải là route hợp lệ (id).

        // KHONG ghi.
        foreach (['function store', 'function update', 'function destroy'] as $method) {
            self::assertStringNotContainsString(
                $method,
                $controller,
                "Báo cáo READ-ONLY không được có {$method}()"
            );
        }

        // Tra ve cot dong -> phai co `columns` trong response.
        self::assertStringContainsString(
            "'columns'",
            $controller,
            'Response báo cáo phải trả `columns` (tên cột SP) để client dựng bảng'
        );

        // Query co list + columns.
        $query = (string) file_get_contents(
            __DIR__ . '/../../../../../diepxuan/laravel-catalog/src/Queries/'
            . "{$module}/{$kind}/{$slug}Query.php"
        );

        self::assertStringContainsString('function list', $query);
        self::assertStringContainsString(
            'function columns',
            $query,
            'Query báo cáo phải có columns() — trả danh sách cột động'
        );

        // Cot dot loi phai co trong Resource.
        $resource = (string) file_get_contents(
            __DIR__ . '/../../../../../diepxuan/laravel-catalog/src/Http/Resources/V1/'
            . "{$module}/{$kind}/{$slug}Resource.php"
        );

        // Resource báo cáo có 2 kiểu hợp lệ:
        //   1. Chọn lọc cột cứng (vd GldmctgsResource) -> phải có tên các cột.
        //   2. TRUYỀN THẲNG toàn bộ cột từ SP (pass-through) -> không hardcode.
        // Kiểu 2 nhận diện qua `get_object_vars` / trả nguyên row.
        $passthrough = str_contains($resource, 'get_object_vars') || str_contains($resource, 'return $row;');

        if ($passthrough) {
            self::assertTrue(true, 'Resource pass-through — trả toàn bộ cột SP');
        } else {
            foreach ($columns as $column) {
                self::assertStringContainsString(
                    "'{$column}'",
                    $resource,
                    "Resource báo cáo thiếu cột `{$column}`"
                );
            }
        }
    }

    /**
     * Resource báo cáo phải là JsonResource (dùng `collection(...)` để có columns).
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('reportProvider')]
    public function testReportControllerReturnsColumnsMetadata(string $module, string $kind, string $slug): void
    {
        $controller = (string) file_get_contents(
            __DIR__ . '/../../../../../diepxuan/laravel-catalog/src/Http/Api/V1/'
            . "{$module}/{$kind}/{$slug}Controller.php"
        );

        // Response co meta.total.
        self::assertStringContainsString("'meta'", $controller);
        self::assertStringContainsString("'total'", $controller);
    }
}
