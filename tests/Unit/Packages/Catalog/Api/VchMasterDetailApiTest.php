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
            'phiếu kế toán GL1' => ['Gl', 'Vch', 'Glvchgl1', '467', 'stt_rec', ['stt_rec', 'ma_ct', 'so_ct', 'ngay_ct', 't_tt']],
            'phiếu xuất điều chuyển IN3' => ['In', 'Vch', 'Invchin3', '466', 'stt_rec', ['stt_rec', 'ma_ct', 'so_ct', 'ngay_ct', 'ma_kh', 't_tien']],
            'phiếu nhập hàng trả lại SO4' => ['So', 'Vch', 'Sovchso4', '465', 'stt_rec', ['stt_rec', 'ma_ct', 'so_ct', 'ngay_ct', 'ma_kh', 't_tt']],
            'phiếu xuất trả lại PO5'      => ['Po', 'Vch', 'Povchpo5', '464', 'stt_rec', ['stt_rec', 'ma_ct', 'so_ct', 'ngay_ct', 'ma_kh', 't_tien']],
            'phiếu chi phí mua hàng PO4'  => ['Po', 'Vch', 'Povchpo4', '463', 'stt_rec', ['stt_rec', 'stt_rec0', 'ma_ct', 'so_ct', 'ngay_ct', 'ma_kh', 't_tt']],
            'hoá đơn MH nhập khẩu PO7'    => ['Po', 'Vch', 'Povchpo7', '484', 'stt_rec', []],
            'đơn đặt hàng mua PO1'        => ['Po', 'Vch', 'Povchpo1', '065', 'stt_rec', []],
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
