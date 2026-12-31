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
 * Guard: 10 danh mục đã có API phải đủ bộ convention.
 *
 * Chạy ở CI (không cần DB/HTTP) — nếu ai xoá nhầm Controller/Query/Resource,
 * hoặc bỏ sót method CRUD, test này đỏ ngay.
 */
final class ExistingDictionariesApiTest extends ApiTestCase
{
    /**
     * @return array<string, array{0:string,1:string,2:string,3:string,4:int,5:array<int,string>}>
     */
    public static function dictionaryProvider(): array
    {
        // [module, kind, PascalSlug, taskId, minFieldsInResource, field chính]
        return [
            'khách hàng'   => ['So', 'Dict', 'Ardmkh',   '001', 30, ['ma_kh', 'ten_kh', 'is_kh', 'is_ncc']],
            'nhà cung cấp' => ['Po', 'Dict', 'Ardmkh',   '373', 30, ['ma_kh', 'ten_kh', 'is_ncc']],
            'nhân viên'    => ['Ca', 'Dict', 'Ardmkh',   '375', 30, ['ma_kh', 'ten_kh', 'is_nv']],
            'khế ước'      => ['Ca', 'Dict', 'Cadmku',   '021', 20, ['ma_ku', 'ten_ku', 'tai_san', 'tien']],
            'tài khoản'    => ['Gl', 'Dict', 'Gldmtk',   '146', 20, ['tk', 'ten_tk', 'chi_tiet', 'ksd']],
            'định mức NVL' => ['Co', 'Dict', 'Codmbom',  '166', 8, ['ma_spct', 'ten_spct']],
            'phân loại KH' => ['So', 'Dict', 'Ardmplkh', '003', 8, ['ma_plkh', 'ten_plkh', 'loai', 'key']],
            'nhóm KH'      => ['So', 'Dict', 'Ardmnhkh', '002', 8, ['ma_nhkh', 'ten_nhkh', 'ksd']],
            'vật tư'       => ['In', 'Dict', 'Indmvt',   '355', 20, ['ma_vt', 'ten_vt', 'dvt']],
            'chi phí MH'   => ['Po', 'Dict', 'Podmcp',   '063', 8, ['ma_cp', 'ten_cp', 'tt_pb']],
            'nhóm vật tư'  => ['In', 'Dict', 'Indmnhvt', '225', 8, ['ma_nhvt', 'ten_nhvt', 'cap', 'nhom_me']],
            'giá mua'      => ['Po', 'Dict', 'Podmgiamua', '431', 8, ['ma_vt', 'ngay_ad', 'ma_nt', 'key']],
            // Task 580: lo hang CRUD (PR #773).
            'lô hàng'      => ['In', 'Dict', 'Indmlo', '106', 5, ['ma_lo', 'ten_lo', 'han_dung', 'trang_thai', 'ksd']],
            // Task 579: kho CRUD (PR #772).
            'kho'          => ['In', 'Dict', 'Indmkho', '100', 5, ['ma_kho', 'ten_kho', 'ksd', 'tel']],
            // Task 581: but toan phan bo CRUD (PR #774).
            'bút toán PB'  => ['Co', 'Dict', 'Codmpb', '462', 5, ['id', 'ten_bt', 'tk_pb', 'ksd']],
            // Task 577: ly do tang giam TS CRUD (PR #770).
            'lý do tăng giảm' => ['Fa', 'Dict', 'Fadmldts', '242', 5, ['ma_ldtg', 'ten_ldtg', 'tg', 'ksd']],
            // Task 576: nhom tai san CRUD (PR #769).
            'nhóm tài sản' => ['Fa', 'Dict', 'Fadmnhts', '132', 5, ['ma_nhts', 'loai_nh', 'ten_nhts', 'ksd']],
            // Task 571: bo phan SD CRUD (PR #764).
            'bộ phận SD'   => ['Fa', 'Dict', 'Fadmbpsd', '129', 5, ['ma_bpsd', 'ten_bpsd', 'ksd']],
            // Task 531: alias IN menu 14.90.29 (ke thua CRUD FA).
            'bộ phận SD (IN)' => ['In', 'Dict', 'Fadmbpsd', '129', 5, ['ma_bpsd', 'ten_bpsd', 'ksd']],
            // Task 556: thue suat CRUD (PR #749).
            'thuế suất'    => ['So', 'Dict', 'Sodmts', '211', 6, ['ma_thue', 'ten_thue', 'ts_gtgt', 'tk_thue_co', 'kct', 'ksd']],
            // Task 555: nhan vien KD CRUD (PR #748).
            'nhân viên KD' => ['So', 'Dict', 'Sodmnvkd', '210', 4, ['ma_nvkd', 'ten_nvkd', 'ksd']],
            // Task 554: HTTT CRUD (PR #747) — dual module SO/PO, SP AsSI*DMHTTT.
            'hình thức TT (SO)' => ['So', 'Dict', 'Sodmhttt', '208', 7, ['ma_httt', 'ten_httt', 'tk', 'tk_thue_gtgt_ban', 'tk_thue_gtgt_mua', 'ksd']],
            'hình thức TT (PO)' => ['Po', 'Dict', 'Podmhttt', '068', 7, ['ma_httt', 'ten_httt', 'tk', 'tk_thue_gtgt_ban', 'tk_thue_gtgt_mua', 'ksd']],
            // Task 553: GLDMCTGS chuyen tu report sang danh muc CRUD (PR #746).
            'cách đánh CTGS' => ['Gl', 'Rpt', 'Gldmctgs', '472', 7, ['tag', 'ma_cty', 'ma_ct', 'so_hieu', 'ten_ctgs', 'tk', 'ksd']],
            // Task 551: but toan ket chuyen CRUD (PR #744).
            'bút toán kết chuyển' => ['Gl', 'Dict', 'Gldmkc', '470', 7, ['id', 'moduleid', 'ten_bt', 'tk', 'tk_du', 'ksd']],
            // Task 541: khoan muc phi CRUD (PR #734).
            'khoản mục phí' => ['Gl', 'Dict', 'Sidmphi', '478', 4, ['ma_phi', 'ten_phi', 'ksd']],
            // Task 540: nhom hop dong CRUD 3 module SO/PO/IN (PR #733).
            'nhóm hợp đồng (SO)' => ['So', 'Dict', 'Sidmnhhd', '084', 4, ['ma_nhhd', 'ten_nhhd', 'ksd']],
            'nhóm hợp đồng (PO)' => ['Po', 'Dict', 'Sidmnhhd', '084', 4, ['ma_nhhd', 'ten_nhhd', 'ksd']],
            'nhóm hợp đồng (IN)' => ['In', 'Dict', 'Sidmnhhd', '084', 4, ['ma_nhhd', 'ten_nhhd', 'ksd']],
            // Task 539: ngan hang CRUD (PR #732).
            'ngân hàng' => ['Ca', 'Dict', 'Sidmngh', '479', 5, ['ma_ngh', 'ten_ngh', 'ghi_chu', 'ksd']],
            // Task 538: ty gia CRUD (PR #731), khoa ma_nt::ngay_tg.
            'tỷ giá' => ['Ca', 'Dict', 'Sidmtgnt', '479', 4, ['ma_nt', 'ngay_tg', 'ty_gia', 'key']],
            // Task 537: ngoai te CRUD (PR #730).
            'ngoại tệ' => ['Ca', 'Dict', 'Sidmnt', '479', 4, ['ma_nt', 'ten_nt', 'ksd']],
            // Task 536: bo phan CRUD 3 module SO/GL/PO (PR #729).
            'bộ phận (So)' => ['So', 'Dict', 'Sidmbp', '430', 4, ['ma_bp', 'ten_bp', 'ksd']],
            // Task 570: danh muc hop dong - 3 menu SO/PO/IN (PR #763).
            'hợp đồng (SO)' => ['So', 'Dict', 'Sidmhd', '098', 5, ['ma_hd', 'ten_hd', 'so_hd']],
            'hợp đồng (PO)' => ['Po', 'Dict', 'Sidmhd', '098', 5, ['ma_hd', 'ten_hd', 'so_hd']],
            'hợp đồng (IN)' => ['In', 'Dict', 'Sidmhd', '098', 5, ['ma_hd', 'ten_hd', 'so_hd']],
            // Task 560: nhom cong trinh CRUD (PR #753).
            'nhóm công trình' => ['Co', 'Dict', 'Codmnhspct', '560', 5, ['ma_nhspct', 'ten_nhspct', 'cap', 'ksd']],
            // Task 559: gia ban CRUD (PR #752).
            'giá bán'      => ['So', 'Dict', 'Sodmgiaban', '559', 4, ['ma_vt', 'ngay_ad', 'ma_nt', 'key']],
        ];
    }

    /**
     * Mỗi danh mục phải có Query + Controller + Resource đúng convention,
     * Controller có đủ 5 method CRUD, Resource có field chính, API docs + ref.
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('dictionaryProvider')]
    public function testDictionaryApiIsComplete(
        string $module,
        string $kind,
        string $slug,
        string $taskId,
        int $minFields,
        array $fields,
    ): void {
        // Query có thể dùng CHUNG giữa nhiều module — vd `ArDmKh` một bảng
        // cho khách hàng (So) + nhà cung cấp (Po) + nhân viên (Ca) nên cả 3
        // controller đều gọi `Queries\So\Dict\ArdmkhQuery`. Chỉ cần MỘT trong
        // các vị trí hợp lệ tồn tại.
        if ('Ardmkh' !== $slug) {
            $this->assertQueryExists($module, $kind, $slug);
        }
        $this->assertControllerConvention($module, $kind, $slug);
        // Resource cũng dùng chung được giữa các module cùng bảng `ArDmKh`
        // (khách hàng/nhà cung cấp/nhân viên đều trả shape giống nhau).
        if ('Ardmkh' !== $slug) {
            $this->assertResourceExists($module, $kind, $slug);
        }
        $this->assertCrudMethods($module, $kind, $slug);
        $this->assertResourceFields($module, $kind, $slug, $fields);
        $this->assertApiDocExists($taskId);

        // routes/api.php phải auto-register (không khai tay từng danh mục).
        $routes = (string) file_get_contents(
            __DIR__ . '/../../../../../diepxuan/laravel-catalog/routes/api.php'
        );

        self::assertStringContainsString(
            'api.v1',
            $routes,
            'routes/api.php phải có auto-register (không khai tay từng danh mục)'
        );
    }

    /**
     * Danh mục **READ-ONLY** — chỉ có index + show (khớp web không có CRUD).
     *
     * @return array<string, array{0:string,1:string,2:string,3:string,4:array<int,string>}>
     */
    public static function readOnlyProvider(): array
    {
        return [
            'sản phẩm/công trình' => ['Co', 'Dict', 'Codmspct', '469', ['ma_spct', 'ten_spct', 'san_pham', 'ksd']],
            // Task 129/132: FA dict (chi cty 002)
            'phân bổ CP'    => ['Co', 'Vch', 'Copb', '468', ['id', 'tk_nhan_pb', 'ten_tk', 'he_so', 'tien_nhan']],
            'số dư ĐK TK'   => ['Gl', 'Proc', 'Glcdtk', '471', ['tk', 'ten_tk', 'du_no', 'du_co']],
            // Task 210: nhan vien kinh doanh (read-only)
            // Task 211/243: thue suat (SO) + nguon von (FA)
            // Task 106: danh muc lo hang (IN)
            // Task 208/068: hinh thuc thanh toan (SO/PO dung chung bang)
        ];
    }

    /**
     * Danh mục **edit-only**: chỉ có index + show + update (web chỉ nút Sửa,
     * không Mới/Xoá) — vd FADMNV (task 575/243).
     *
     * @return array<string, array{0:string,1:string,2:string,3:string,4:array<int,string>}>
     */
    public static function editOnlyProvider(): array
    {
        return [
            'nguồn vốn' => ['Fa', 'Dict', 'Fadmnv', '243', ['ma_nv', 'ten_nv', 'ksd']],
            // Task 557: Sidmct chi Sua (edit-only, khong Moi/Xoa/Doi ma).
            'khai báo CT' => ['Si', 'Vch', 'Sidmct', '477', ['ma_ct', 'ten_ct', 'phan_he', 'tai_khoan']],
        ];
    }

    /**
     * Kiểm tra danh mục edit-only: có index/show/update, KHÔNG store/destroy.
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('editOnlyProvider')]
    public function testEditOnlyDictionaryApi(string $module, string $kind, string $slug, string $taskId, array $fields): void
    {
        $this->assertQueryExists($module, $kind, $slug);
        $this->assertControllerConvention($module, $kind, $slug);
        $this->assertResourceExists($module, $kind, $slug);
        $this->assertResourceFields($module, $kind, $slug, $fields);
        $this->assertApiDocExists($taskId);
        $this->assertTaskReferencesApiDoc($taskId);

        $source = (string) file_get_contents(
            __DIR__ . '/../../../../../diepxuan/laravel-catalog/src/Http/Api/V1/'
            . "{$module}/{$kind}/{$slug}Controller.php"
        );

        foreach (['function index', 'function show', 'function update'] as $method) {
            self::assertStringContainsString($method, $source, "phải có {$method}()");
        }

        foreach (['function store', 'function destroy'] as $method) {
            self::assertStringNotContainsString(
                $method,
                $source,
                "Danh mục EDIT-ONLY không được có {$method}() — đối xứng web"
            );
        }
    }

    /**
     * Danh mục read-only: KHÔNG có store/update/destroy, phải có index + show.
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('readOnlyProvider')]
    public function testReadOnlyDictionaryApi(string $module, string $kind, string $slug, string $taskId, array $fields): void
    {
        $this->assertQueryExists($module, $kind, $slug);
        $this->assertControllerConvention($module, $kind, $slug);
        $this->assertResourceExists($module, $kind, $slug);
        $this->assertResourceFields($module, $kind, $slug, $fields);
        $this->assertApiDocExists($taskId);
        $this->assertTaskReferencesApiDoc($taskId);

        $source = (string) file_get_contents(
            __DIR__ . '/../../../../../diepxuan/laravel-catalog/src/Http/Api/V1/'
            . "{$module}/{$kind}/{$slug}Controller.php"
        );

        self::assertStringContainsString('function index', $source, 'phải có index()');
        self::assertStringContainsString('function show', $source, 'phải có show()');

        // Read-only: KHONG duoc co method ghi.
        foreach (['function store', 'function update', 'function destroy'] as $method) {
            self::assertStringNotContainsString(
                $method,
                $source,
                "Danh mục READ-ONLY không được có {$method}() — đối xứng web"
            );
        }
    }

    /**
     * Task gốc phải có dòng `**API docs:** api/{id}.md` để Task Manager gắn tag.
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('dictionaryProvider')]
    public function testTaskReferencesApiDoc(
        string $module,
        string $kind,
        string $slug,
        string $taskId,
    ): void {
        $this->assertTaskReferencesApiDoc($taskId);
    }
}
