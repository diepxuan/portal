<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-28
 */

namespace Tests\Unit\Packages\Catalog\Api;

/**
 * Guard cho các màn **VCH — chứng từ có GHI** (Mới/Sửa/Xoá).
 *
 * Khác `VchMasterDetailApiTest` (chỉ đọc):
 * - `ReadOnlyReportsApiTest` yêu cầu KHÔNG có store/update/destroy.
 * - Nhóm này yêu cầu CÓ store + destroy (hoặc store/update/destroy đủ CRUD).
 *
 * ## Bắt buộc (chốt bằng test)
 *
 * 1. `index()` + `show()` tồn tại (đọc).
 * 2. `store()` tồn tại (thêm mới — đối xứng web Mới).
 * 3. `destroy()` tồn tại (xoá — đối xứng web Xoá).
 * 4. Query có `list()` + `columns()` + `find()` + `insert()` + `delete()`.
 * 5. Có Resource cho form edit (`{Slug}EditResource.php`).
 * 6. API docs tồn tại + task gốc có ref `**API docs:**`.
 */
final class VchWriteApiTest extends ApiTestCase
{
    /**
     * @return array<string, array{0:string,1:string,2:string,3:string,4:string}>
     */
    public static function writeVoucherProvider(): array
    {
        // [module, kind, PascalSlug, taskId, ghi chu]
        return [
            // Task 588: SOTaOut — Mới + Xoá (KHÔNG có asUpdTAOUT -> khong co update)
            // Task 588: SOTaOut — Mới + Xoá (KHÔNG có asUpdTAOUT -> khong co update)
            'SOTaOut (Mới + Xoá)' => ['So', 'Vch', 'Sotaout', '061', 'chi Moi + Xoa (khong co SP update)', false],
            // Task 589: POTaIn — Mới + Xem/Xoá (KHÔNG có asUpdTAin -> khong co update)
            'POTaIn (Mới + Xoá)'  => ['Po', 'Vch', 'Potain', '079', 'chi Moi + Xoa (khong co SP update)', false],
            // Task 590: IN3 — Mới + Sửa + Xoá (header + chi tiết)
            'phiếu xuất điều chuyển IN3' => ['In', 'Vch', 'Invchin3', '466', 'Moi+Sua+Xoa (header + chi tiet)', true],
            // Task 591: FADMTS — Mới + Sửa + Xoá (cty 002, save() insert|update)
            'Sổ TSCĐ FADMTS' => ['Fa', 'Vch', 'Fadmts', '473', 'Moi+Sua+Xoa (cty 002)', true],
            // Task 592: GL1 — Mới + Sửa + Xoá (header + chi tiết)
            'phiếu kế toán GL1' => ['Gl', 'Vch', 'Glvchgl1', '467', 'Moi+Sua+Xoa (header + chi tiet)', true],
            // Task 530: CA3 Bao co — Moi/Sua/Xoa (header CaPh1 + CT1 + post GL)
            'báo có CA3' => ['Ca', 'Vch', 'Cavchca3', '029', 'Moi+Sua+Xoa (header + chi tiet)', true],
            // Task 587: SO4 — Mới + Sửa + Xoá (header + chi tiết)
            'phiếu nhập hàng bán trả lại SO4' => ['So', 'Vch', 'Sovchso4', '465', 'Moi+Sua+Xoa (header + chi tiet)', true],
            // Task 586: PO5 — Mới + Sửa + Xoá (header + chi tiết)
            'phiếu xuất trả lại NCC PO5' => ['Po', 'Vch', 'Povchpo5', '464', 'Moi+Sua+Xoa (header + chi tiet)', true],
            // Task 585: PO4 — Mới + Sửa + Xoá (header + chi tiết, có chi phí cp)
            'phiếu chi phí mua hàng PO4' => ['Po', 'Vch', 'Povchpo4', '463', 'Moi+Sua+Xoa (header + chi tiet)', true],
            // Task 583: PO1 — Mới + Sửa + Xoá (header + chi tiết)
            'đơn đặt hàng mua PO1' => ['Po', 'Vch', 'Povchpo1', '065', 'Moi+Sua+Xoa (header + chi tiet)', true],
            // Task 568: FABHCC — Mới + Sửa + Xoá (CCDC, khoá ma_cc+id)
            'báo hỏng CCDC FABHCC' => ['Fa', 'Vch', 'Fabhcc', '568', 'Moi+Sua+Xoa (don, khong master-detail)', true],
            // Task 567: FADMCC — Mới + Sửa + Xoá (sổ CCDC, khoá ma_cc+stt_rec)
            'sổ công cụ dụng cụ FADMCC' => ['Fa', 'Vch', 'Fadmcc', '567', 'Moi+Sua+Xoa (don, khong master-detail)', true],
            // Task 565: FACHUYENTS — Điều chuyển TS (khoá composite ma_ts::ngay::loai_dt)
            'điều chuyển tài sản FACHUYENTS' => ['Fa', 'Vch', 'Fachuyents201017', '565', 'Moi+Sua+Xoa (khoa ::, khong master-detail)', true],
            // Task 564: FATHOIKHTS — Tạm ngừng KH (khoá ma_ts::ngay_dung_kh)
            'tạm ngừng khấu hao FATHOIKHTS' => ['Fa', 'Vch', 'Fathoikhts', '564', 'Moi+Sua+Xoa (khoa ::, khong master-detail)', true],
            // Task 563: FADGTS — Thay đổi nguyên giá (khoá ma_ts::ma_ts_tgng)
            'thay đổi nguyên giá FADGTS' => ['Fa', 'Vch', 'Fadgts', '563', 'Moi+Sua+Xoa (khoa ::, khong master-detail)', true],
            // Task 562: FAGIAMTS — Giảm TSCD (không có SP Ins; save dùng asFAUpdGiamTS)
            'giảm tài sản FAGIAMTS' => ['Fa', 'Vch', 'Fagiamts', '562', 'Moi+Sua+Xoa (khoa ma_ts, khong master-detail)', true],
            // Task 561: GLNB — Chứng từ ngoại bảng NB1 (khoá stt_rec)
            'chứng từ ngoại bảng GLNB' => ['Gl', 'Vch', 'Glnb', '561', 'Moi+Sua+Xoa (khoa stt_rec, khong master-detail)', true],
            // Task 558: GLBUDGET — Kế hoạch ngân sách 12 tháng (khoá stt_rec)
            'kế hoạch ngân sách GLBUDGET' => ['Gl', 'Vch', 'Glbudget', '558', 'Moi+Sua+Xoa (khoa stt_rec, khong master-detail)', true],
        ];
    }

    /**
     * Chứng từ EDIT-ONLY: web chỉ có nút Sửa (không Mới/Xoá).
     * Provider: [module, kind, PascalSlug, taskId, ghi chu]
     *
     * @return array<string, array{0:string,1:string,2:string,3:string,4:string}>
     */
    public static function editOnlyVoucherProvider(): array
    {
        return [
            // Task 566: FAADJUSTKHTS — Điều chỉnh khấu hao, chỉ Sửa (asFAUpdKhTs)
            'điều chỉnh khấu hao FAADJUSTKHTS' => ['Fa', 'Vch', 'Faadjustkhts', '566', 'chi Sua (khong Moi/Xoa)'],
        ];
    }

    /**
     * Kiểm tra API chứng từ edit-only: có index/show/update, KHÔNG store/destroy.
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('editOnlyVoucherProvider')]
    public function testEditOnlyVoucherApi(
        string $module,
        string $kind,
        string $slug,
        string $taskId,
        string $note,
    ): void {
        $this->assertQueryExists($module, $kind, $slug);
        $this->assertControllerConvention($module, $kind, $slug);
        $this->assertResourceExists($module, $kind, $slug);
        $this->assertApiDocExists($taskId);
        $this->assertTaskReferencesApiDoc($taskId);

        $apiRoot = __DIR__ . '/../../../../../diepxuan/laravel-catalog/src/Http/Api/V1/';
        $controller = (string) file_get_contents($apiRoot . "{$module}/{$kind}/{$slug}Controller.php");

        foreach (['function index', 'function show', 'function update'] as $m) {
            self::assertStringContainsString($m, $controller, "phải có {$m}()");
        }
        foreach (['function store', 'function destroy'] as $m) {
            self::assertStringNotContainsString($m, $controller, "EDIT-ONLY không được có {$m}()");
        }

        $query = (string) file_get_contents(
            __DIR__ . '/../../../../../diepxuan/laravel-catalog/src/Queries/'
            . "{$module}/{$kind}/{$slug}Query.php"
        );
        foreach (['function list', 'function columns', 'function save'] as $m) {
            self::assertStringContainsString($m, $query, "Query phải có {$m}()");
        }
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('writeVoucherProvider')]
    public function testWriteVoucherApiIsComplete(
        string $module,
        string $kind,
        string $slug,
        string $taskId,
        string $note,
        bool $hasUpdate = false,
    ): void {
        $this->assertQueryExists($module, $kind, $slug);
        $this->assertControllerConvention($module, $kind, $slug);
        $this->assertResourceExists($module, $kind, $slug);
        $this->assertApiDocExists($taskId);
        $this->assertTaskReferencesApiDoc($taskId);

        $apiRoot = __DIR__ . '/../../../../../diepxuan/laravel-catalog/src/Http/Api/V1/';
        $controller = (string) file_get_contents($apiRoot . "{$module}/{$kind}/{$slug}Controller.php");

        self::assertStringContainsString('function index', $controller, 'phải có index()');
        self::assertStringContainsString('function show', $controller, 'phải có show()');
        self::assertStringContainsString('function store', $controller, 'phải có store() = thêm mới');
        self::assertStringContainsString('function destroy', $controller, 'phải có destroy() = xoá');

        // Resource cho form edit — bắt buộc với chứng từ đơn (không master-detail).
        $editResource = __DIR__ . '/../../../../../diepxuan/laravel-catalog/src/Http/Resources/V1/'
            . "{$module}/{$kind}/{$slug}EditResource.php";
        if (!str_contains($controller, 'SUB_RESOURCES')) {
            self::assertFileExists($editResource, "Phải có Resource form edit: {$slug}EditResource.php");
        }

        // Query có đủ đọc + ghi.
        $query = (string) file_get_contents(
            __DIR__ . '/../../../../../diepxuan/laravel-catalog/src/Queries/'
            . "{$module}/{$kind}/{$slug}Query.php"
        );

        foreach (['function list', 'function columns'] as $method) {
            self::assertStringContainsString($method, $query, "Query phải có {$method}()");
        }

        // Tìm bản ghi: `find()` (đơn giản) hoặc `findBySttRec()` (master-detail).
        self::assertTrue(
            str_contains($query, 'function find(') || str_contains($query, 'function findBySttRec(')
                || str_contains($query, 'function findByCode('),
            'Query phải có find(), findBySttRec() hoặc findByCode()'
        );

        // Thêm bản ghi: `insert()` (đơn giản) hoặc `saveHeader()` (master-detail).
        self::assertTrue(
            str_contains($query, 'function insert(') || str_contains($query, 'function saveHeader(')
                || str_contains($query, 'function save('),
            'Query phải có insert(), saveHeader() hoặc save()'
        );

        self::assertStringContainsString('function delete', $query, 'Query phải có delete()');

        // Sửa: CHỈ khi web có (hasUpdate) — SOTaOut/POTaIn không có SP update.
        if ($hasUpdate) {
            $hasUpdateMethod = str_contains($controller, 'function update');
            self::assertTrue($hasUpdateMethod, 'Provider hasUpdate=true -> Controller phải có update()');
        } else {
            self::assertStringNotContainsString(
                'function update',
                $controller,
                'Web không có Sửa -> Controller không được có update()'
            );
        }

        // Master-detail: có details() + SUB_RESOURCES + DetailResource.
        $isMasterDetail = str_contains($controller, 'SUB_RESOURCES');
        if ($isMasterDetail) {
            self::assertStringContainsString('function details', $controller, 'Master-detail phải có details()');
            self::assertFileExists(
                __DIR__ . '/../../../../../diepxuan/laravel-catalog/src/Http/Resources/V1/'
                . "{$module}/{$kind}/{$slug}DetailResource.php",
                "Master-detail phải có {$slug}DetailResource.php"
            );
            foreach (['function deleteDetails', 'function insertDetail'] as $method) {
                self::assertStringContainsString($method, $query, "Master-detail Query phải có {$method}()");
            }
        }
    }
}
