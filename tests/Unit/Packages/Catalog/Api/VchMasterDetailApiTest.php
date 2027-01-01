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
 * Guard cho các màn **VCH — chứng từ master-detail** (read-only).
 *
 * ## Vì sao tách riêng
 *
 * Nhóm `ExistingDictionariesApiTest` là danh mục (1 resource, key = mã).
 * Chứng từ master-detail có điểm khác:
 *
 * - 2 bảng: header (`GlPh1`) + chi tiết (`GlCt1`).
 * - `stt_rec` (NVARCHAR 20) là định danh phiếu — KHÔNG phải mã ngắn.
 * - Có **sub-resource** `.../{id}/details` sinh qua `SUB_RESOURCES`.
 * - Không dùng `ma_*` mã mà key là `stt_rec` (ID record sinh tự động).
 *
 * ## Bắt buộc (chốt bằng test)
 *
 * 1. `index()` + `show()` + `details()` đều tồn tại.
 * 2. Khai báo `SUB_RESOURCES = ['details' => 'details']`.
 * 3. Có 2 Resource: header + detail.
 * 4. KHÔNG có `store/update/destroy` (chứng từ ở đây chỉ đọc).
 * 5. API docs tồn tại + task gốc có ref.
 * 6. Query + Controller đúng convention.
 */
final class VchMasterDetailApiTest extends ApiTestCase
{
    /**
     * @return array<string, array{0:string,1:string,2:string,3:string,4:string,5:array<int,string>}>
     */
    public static function masterDetailProvider(): array
    {
        // [module, kind, PascalSlug, taskId, resource chính, field header]
        return [
            'hoá đơn MH nhập khẩu PO7'    => ['Po', 'Vch', 'Povchpo7', '484', 'stt_rec', []],
            'hoá đơn bán hàng SO3'        => ['So', 'Vch', 'Sovchso3', '197', 'stt_rec', []],
            // Task 517: SO1 don dat hang (read-only, cty 001 = 0 dong)
            'đơn đặt hàng SO1'            => ['So', 'Vch', 'Sovchso1', '517', 'stt_rec', []],
            // Task 506: PO6 hoa don mua dich vu (read-only)
            'hoá đơn mua dịch vụ PO6'     => ['Po', 'Vch', 'Povchpo6', '506', 'stt_rec', []],
            // Task 507: SO5 hoa don dich vu (read-only)
            'hoá đơn dịch vụ SO5'         => ['So', 'Vch', 'Sovchso5', '507', 'stt_rec', []],
            // Task 103: phieu nhap kho IN1 (read-only master-detail)
            'phiếu nhập kho IN1'          => ['In', 'Vch', 'Invchin1', '103', 'stt_rec', []],
            // Task 226: phieu xuat kho IN2 (read-only master-detail)
            'phiếu xuất kho IN2'          => ['In', 'Vch', 'Invchin2', '226', 'stt_rec', []],
            // Task 228: phieu xuat CCDC IN5 (read-only master-detail)
            'xuất CCDC IN5'               => ['In', 'Vch', 'Invchin5', '228', 'stt_rec', []],
            // Task 104: phieu thao do lap rap IN6 (read-only master-detail)
            'tháo dỡ lắp ráp IN6'         => ['In', 'Vch', 'Invchin6', '104', 'stt_rec', []],
            // Task 508: AR4 phieu bu tru cong no (read-only)
            'bù trừ công nợ AR4'          => ['So', 'Vch', 'Arvchar4', '508', 'stt_rec', []],
            // Task 509: AP4 phieu bu tru cong no phai tra (read-only)
            'bù trừ công nợ AP4'          => ['Po', 'Vch', 'Apvchap4', '509', 'stt_rec', []],
            // Task 603: PO3 hoa don mua hang trong nuoc (base cua PO7)
            'hoá đơn mua hàng trong nước PO3' => ['Po', 'Vch', 'Povchpo3', '069', 'stt_rec', []],
        ];
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('masterDetailProvider')]
    public function testMasterDetailApiIsComplete(
        string $module,
        string $kind,
        string $slug,
        string $taskId,
        string $headerKey,
        array $headerFields,
    ): void {
        $this->assertQueryExists($module, $kind, $slug);
        $this->assertControllerConvention($module, $kind, $slug);
        $this->assertResourceExists($module, $kind, $slug);
        $this->assertResourceFields($module, $kind, $slug, $headerFields);
        $this->assertApiDocExists($taskId);
        $this->assertTaskReferencesApiDoc($taskId);

        $controller = (string) file_get_contents(
            __DIR__ . '/../../../../../diepxuan/laravel-catalog/src/Http/Api/V1/'
            . "{$module}/{$kind}/{$slug}Controller.php"
        );

        // 3 method: list / show / details.
        self::assertStringContainsString('function index', $controller);
        self::assertStringContainsString('function show', $controller);
        self::assertStringContainsString('function details', $controller);

        // Sub-resource details.
        self::assertStringContainsString(
            "SUB_RESOURCES",
            $controller,
            'Controller phải khai báo SUB_RESOURCES để sinh route /details'
        );

        // Read-only.
        foreach (['function store', 'function update', 'function destroy'] as $method) {
            self::assertStringNotContainsString(
                $method,
                $controller,
                "Chứng từ READ-ONLY không được có {$method}()"
            );
        }

        // Có Resource chi tiết riêng.
        $detailResource = __DIR__ . '/../../../../../diepxuan/laravel-catalog/src/Http/Resources/V1/'
            . "{$module}/{$kind}/{$slug}DetailResource.php";

        self::assertFileExists(
            $detailResource,
            "Phải có Resource chi tiết: {$slug}DetailResource.php"
        );

        // Query phải có details().
        $query = (string) file_get_contents(
            __DIR__ . '/../../../../../diepxuan/laravel-catalog/src/Queries/'
            . "{$module}/{$kind}/{$slug}Query.php"
        );

        self::assertStringContainsString('function details', $query);

        // Key header dùng stt_rec.
        self::assertStringContainsString(
            $headerKey,
            $query,
            "Query phải dùng `{$headerKey}` làm khoá tra cứu"
        );
    }
}
