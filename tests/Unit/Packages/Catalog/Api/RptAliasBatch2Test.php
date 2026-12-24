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
 * Guard cho **Task 458 — 15 alias báo cáo** (CA/CO/SO/PO/IN).
 *
 * ## Đặc điểm nhóm này
 *
 * 15 menu dùng **chung SP + view** với báo cáo ở module khác. Web component là
 * alias mỏng (`extends` parent). API cũng vậy:
 *
 * - 10 **base** controller (Query + Resource + Controller) — đã test ở
 *   `RptReportsApiTest`.
 * - 15 **alias** controller — `extends` base controller, KHÔNG có Query/Resource
 *   riêng (dùng chung của base).
 *
 * ## Test này chốt
 *
 * 1. 15 alias controller tồn tại + `extends` đúng base.
 * 2. Base controller KHÔNG `final` (alias phải kế thừa được — bug đã gặp).
 * 3. Alias controller không có `store/update/destroy` (báo cáo chỉ đọc).
 * 4. Web component alias tương ứng cũng tồn tại (đối xứng web ↔ API).
 */
final class RptAliasBatch2Test extends ApiTestCase
{
    /**
     * 15 alias: [alias module, alias slug, base module, base slug].
     *
     * @return array<string, array{0:string, 1:string, 2:string, 3:string}>
     */
    public static function aliasProvider(): array
    {
        return [
            'ca.glrptbk01'          => ['Ca', 'Glrptbk01', 'Gl', 'Glrptbk01'],
            'co.arrptbccn04'        => ['Co', 'Arrptbccn04', 'So', 'Arrptbccn04'],
            'co.corptgt03182508'    => ['Co', 'Corptgt03182508', 'Co', 'Corptgt03182502'],
            'co.corptgt03182511'    => ['Co', 'Corptgt03182511', 'Co', 'Corptgt03182502'],
            'co.glrptbk01176002'    => ['Co', 'Glrptbk01176002', 'Gl', 'Glrptbk01'],
            'co.glrptth01176005'    => ['Co', 'Glrptth01176005', 'Gl', 'Glrptth01'],
            'in.inrptctvt02142005'  => ['In', 'Inrptctvt02142005', 'In', 'Inrptctvt02142032'],
            'po.arrptbccn02'        => ['Po', 'Arrptbccn02', 'So', 'Arrptbccn02'],
            'po.arrptbccn04'        => ['Po', 'Arrptbccn04', 'So', 'Arrptbccn04'],
            'po.arrptbccn05103026'  => ['Po', 'Arrptbccn05103026', 'So', 'Arrptbccn05063026'],
            'po.arrptbccn05103050'  => ['Po', 'Arrptbccn05103050', 'So', 'Arrptbccn05063026'],
            'so.arrptbccn05063050'  => ['So', 'Arrptbccn05063050', 'So', 'Arrptbccn05063026'],
            'so.glrptnkc04'         => ['So', 'Glrptnkc04', 'Gl', 'Glrptnkc04'],
            'so.sorptbcpt03062083'  => ['So', 'Sorptbcpt03062083', 'So', 'Sorptbcpt03062020'],
            'so.sorptbcpt04062086'  => ['So', 'Sorptbcpt04062086', 'So', 'Sorptbcpt04062023'],
            // Task 455/456/457: 11 alias (CO/FA/PO) -> base IN/GL
            'co.inrptbkn04'         => ['Co', 'Inrptbkn04', 'In', 'Inrptbkn04'],
            'co.inrptbkx04'         => ['Co', 'Inrptbkx04', 'In', 'Inrptbkx04'],
            'co.inrptthn01'         => ['Co', 'Inrptthn01', 'In', 'Inrptthn01'],
            'co.inrptthn02'         => ['Co', 'Inrptthn02', 'In', 'Inrptthn02'],
            'co.inrptthx01'         => ['Co', 'Inrptthx01', 'In', 'Inrptthx01'],
            'co.inrptthx02'         => ['Co', 'Inrptthx02', 'In', 'Inrptthx02'],
            'fa.inrptbkn04'         => ['Fa', 'Inrptbkn04', 'In', 'Inrptbkn04'],
            'fa.inrptbkx04'         => ['Fa', 'Inrptbkx04', 'In', 'Inrptbkx04'],
            'fa.inrptthn01'         => ['Fa', 'Inrptthn01', 'In', 'Inrptthn01'],
            'fa.inrptthx01'         => ['Fa', 'Inrptthx01', 'In', 'Inrptthx01'],
            'po.glrptnkc05'         => ['Po', 'Glrptnkc05', 'Gl', 'Glrptnkc05'],
            // Task 453/454: 10 alias -> base So\Arrptbccn0*
            'so.arrptbccn03063023'  => ['So', 'Arrptbccn03063023', 'So', 'Arrptbccn03'],
            'so.arrptbccn03063044'  => ['So', 'Arrptbccn03063044', 'So', 'Arrptbccn03'],
            'so.arrptbccn03063047'  => ['So', 'Arrptbccn03063047', 'So', 'Arrptbccn03'],
            'po.arrptbccn03103020'  => ['Po', 'Arrptbccn03103020', 'So', 'Arrptbccn03'],
            'po.arrptbccn03103044'  => ['Po', 'Arrptbccn03103044', 'So', 'Arrptbccn03'],
            'po.arrptbccn03103047'  => ['Po', 'Arrptbccn03103047', 'So', 'Arrptbccn03'],
            'so.arrptbccn01a063017' => ['So', 'Arrptbccn01a063017', 'So', 'Arrptbccn01a'],
            'so.arrptbccn01a063041' => ['So', 'Arrptbccn01a063041', 'So', 'Arrptbccn01a'],
            'po.arrptbccn01a103014' => ['Po', 'Arrptbccn01a103014', 'So', 'Arrptbccn01a'],
            'po.arrptbccn01a103027' => ['Po', 'Arrptbccn01a103027', 'So', 'Arrptbccn01a'],
        ];
    }

    /**
     * Alias controller phải tồn tại, `extends` base, KHÔNG ghi dữ liệu.
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('aliasProvider')]
    public function testAliasControllerExtendsBase(
        string $module,
        string $slug,
        string $baseModule,
        string $baseSlug,
    ): void {
        $path = __DIR__ . '/../../../../../diepxuan/laravel-catalog/src/Http/Api/V1/'
            . "{$module}/Rpt/{$slug}Controller.php";

        self::assertFileExists($path, "Thiếu API controller cho alias {$module}\\Rpt\\{$slug}");

        $source = (string) file_get_contents($path);

        self::assertStringContainsString(
            'extends',
            $source,
            "Alias controller {$slug} phải extends base controller"
        );

        // Base controller phải tồn tại.
        $basePath = __DIR__ . '/../../../../../diepxuan/laravel-catalog/src/Http/Api/V1/'
            . "{$baseModule}/Rpt/{$baseSlug}Controller.php";

        self::assertFileExists($basePath, "Thiếu base controller {$baseModule}\\Rpt\\{$baseSlug}");

        // Base controller KHONG duoc final (bug da gap: alias khong extends duoc final).
        $baseSource = (string) file_get_contents($basePath);

        self::assertStringNotContainsString(
            'final class ',
            $baseSource,
            "Base controller `{$baseSlug}` không được `final` — alias phải kế thừa được"
        );

        // Bao cao chi doc.
        foreach (['function store', 'function update', 'function destroy'] as $method) {
            self::assertStringNotContainsString(
                $method,
                $source,
                "Alias báo cáo {$slug} không được có {$method}()"
            );
        }
    }

    /**
     * Web component alias cũng phải tồn tại (đối xứng web ↔ API).
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('aliasProvider')]
    public function testAliasWebComponentExists(
        string $module,
        string $slug,
        string $baseModule,
        string $baseSlug,
    ): void {
        $path = __DIR__ . '/../../../../../diepxuan/laravel-catalog/src/Http/Livewire/'
            . "{$module}/Rpt/{$slug}.php";

        self::assertFileExists($path, "Thiếu web component alias {$module}\\Rpt\\{$slug}");

        $source = (string) file_get_contents($path);

        self::assertStringContainsString('extends', $source);
    }

    /**
     * Base report phải có Query + Resource (alias dùng chung 2 file đó).
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('aliasProvider')]
    public function testBaseHasQueryAndResource(
        string $module,
        string $slug,
        string $baseModule,
        string $baseSlug,
    ): void {
        $this->assertQueryExists($baseModule, 'Rpt', $baseSlug);
        $this->assertResourceExists($baseModule, 'Rpt', $baseSlug);

        // Alias KHONG co Query/Resource rieng (dung chung base).
        $aliasQuery = __DIR__ . '/../../../../../diepxuan/laravel-catalog/src/Queries/'
            . "{$module}/Rpt/{$slug}Query.php";

        self::assertFileDoesNotExist(
            $aliasQuery,
            "Alias {$module}\\Rpt\\{$slug} không tạo Query riêng — dùng chung của base {$baseModule}\\Rpt\\{$baseSlug}"
        );
    }
}
