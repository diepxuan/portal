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
 * Guard cho các màn **VCH — Tìm kiếm nâng cao** (hộp Search của SimbaERP).
 *
 * ## Bắt buộc (chốt bằng test)
 *
 * 1. Query `list()` nhận bộ tiêu chí nâng cao (không phải chỉ `search`).
 * 2. Controller `index()` validate các query param tương ứng (nullable).
 * 3. API docs có mục tìm kiếm nâng cao + task gốc có ref.
 */
final class AdvancedSearchApiTest extends ApiTestCase
{
    /**
     * @return array<string, array{0:string,1:string,2:string,3:string,4:array<int,string>}>
     */
    public static function advancedSearchProvider(): array
    {
        // [module, kind, PascalSlug, taskId, query params]
        return [
            // Task 593: PO1 — 13 tiêu chí (frmPOVchPO1Find)
            'PO1 tìm kiếm nâng cao' => ['Po', 'Vch', 'Povchpo1', '065', [
                'ngay_ct1', 'ngay_ct2', 'so_ct1', 'so_ct2', 'so_tien1', 'so_tien2',
                'ma_kh', 'nguoi_gd', 'dien_giai', 'ma_kho', 'ma_vt', 'ma_hd',
                'ma_bp', 'ma_phi', 'ma_spct', 'so_pdn',
            ]],
            // Task 594: PO4 — 16 tiêu chí (frmPOVchPO4Find)
            'PO4 tìm kiếm nâng cao' => ['Po', 'Vch', 'Povchpo4', '463', [
                'ngay_ct1', 'ngay_ct2', 'so_ct1', 'so_ct2', 'so_tien1', 'so_tien2',
                'ma_kh', 'ma_httt', 'nguoi_gd', 'dien_giai', 'ma_kho', 'ma_vt',
                'tk_vt', 'ma_lo', 'ma_hd', 'so_pn', 'ma_bp', 'ma_spct', 'ma_phi',
            ]],
            // Task 595: PO5 — 15 tiêu chí (frmPOVchPO5Find, khong so_pn)
            'PO5 tìm kiếm nâng cao' => ['Po', 'Vch', 'Povchpo5', '464', [
                'ngay_ct1', 'ngay_ct2', 'so_ct1', 'so_ct2', 'so_tien1', 'so_tien2',
                'ma_kh', 'ma_httt', 'nguoi_gd', 'dien_giai', 'ma_kho', 'ma_vt',
                'tk_vt', 'ma_lo', 'ma_hd', 'ma_bp', 'ma_spct', 'ma_phi',
            ]],
            // Task 596: SO4 — 16 tiêu chí (frmSoVchSO4Find)
            'SO4 tìm kiếm nâng cao' => ['So', 'Vch', 'Sovchso4', '465', [
                'ngay_ct1', 'ngay_ct2', 'so_ct1', 'so_ct2', 'so_tien1', 'so_tien2',
                'ma_kh', 'ma_httt', 'nguoi_gd', 'dien_giai', 'ma_lo', 'tk_tl',
                'tk_gv', 'ma_nvkd', 'ma_vt', 'ma_hd', 'ma_kho', 'tk_vt', 'ma_bp',
            ]],
            // Task 597: GL1 — 11 tiêu chí (frmGlVchGL1Find)
            'GL1 tìm kiếm nâng cao' => ['Gl', 'Vch', 'Glvchgl1', '467', [
                'ngay_ct1', 'ngay_ct2', 'so_ct1', 'so_ct2', 'so_tien1', 'so_tien2',
                'ma_kh', 'tk', 'ma_bp', 'ma_phi', 'ma_hd', 'ma_spct', 'ma_lo', 'dien_giai',
            ]],
            // Task 598: IN3 — 17 tiêu chí (frmInVchIN3Find)
            'IN3 tìm kiếm nâng cao' => ['In', 'Vch', 'Invchin3', '466', [
                'ngay_ct1', 'ngay_ct2', 'so_ct1', 'so_ct2', 'so_tien1', 'so_tien2',
                'ma_kh', 'ma_gd', 'nguoi_gd', 'dien_giai', 'ma_khox', 'ma_khon',
                'ma_lo', 'ma_vt', 'tk_no', 'tk_vt', 'ma_hd', 'ma_bp', 'ma_phi', 'ma_spct',
            ]],
        ];
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('advancedSearchProvider')]
    public function testAdvancedSearchApiIsComplete(
        string $module,
        string $kind,
        string $slug,
        string $taskId,
        array $params,
    ): void {
        $this->assertQueryExists($module, $kind, $slug);
        $this->assertControllerConvention($module, $kind, $slug);
        $this->assertApiDocExists($taskId);
        $this->assertTaskReferencesApiDoc($taskId);

        $query = (string) file_get_contents(
            __DIR__ . '/../../../../../diepxuan/laravel-catalog/src/Queries/'
            . "{$module}/{$kind}/{$slug}Query.php"
        );

        $controller = (string) file_get_contents(
            __DIR__ . '/../../../../../diepxuan/laravel-catalog/src/Http/Api/V1/'
            . "{$module}/{$kind}/{$slug}Controller.php"
        );

        foreach ($params as $param) {
            self::assertStringContainsString(
                "'{$param}'",
                $query,
                "Query phải xử lý tiêu chí '{$param}'"
            );
            self::assertStringContainsString(
                "'{$param}'",
                $controller,
                "Controller phải validate tiêu chí '{$param}'"
            );
        }
    }
}
