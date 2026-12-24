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
 * Guard cho các màn **tích hợp ngoài Simba** (không dùng Stored Procedure).
 *
 * ## Vì sao tách khỏi `ExistingDictionariesApiTest`
 *
 * `ExistingDictionariesApiTest` giả định danh mục SimbaERP: Query dùng
 * `ResolvesCompany` (nhận `ma_cty`), controller validate `ma_cty`. Các màn tích
 * hợp ngoài (Magento...) **không có `pMa_cty`** nên không thuộc nhóm đó.
 *
 * ## Đặc điểm chung của nhóm này
 *
 * - Dữ liệu từ **API ngoài** (Magento) hoặc nguồn không phải SQL Server.
 * - **READ-ONLY** — đối xứng web (web chỉ hiển thị bảng).
 * - Khi dịch vụ ngoài chưa cấu hình → trả **200 + error message** (không 500),
 *   đồng bộ với web.
 */
final class SiIntegrationsApiTest extends ApiTestCase
{
    /**
     * @return array<string, array{0:string, 1:string, 2:string, 3:string, 4:array<int,string>}>
     */
    public static function integrationProvider(): array
    {
        // [module, kind, PascalSlug, taskId, field chính trong Resource]
        return [
            'website (Magento)' => ['Si', 'Vch', 'Website', '365', ['id', 'name', 'code', 'store_views']],
        ];
    }

    /**
     * Màn tích hợp phải có Query + Controller + Resource, chỉ đọc, docs + ref.
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('integrationProvider')]
    public function testIntegrationApiIsComplete(
        string $module,
        string $kind,
        string $slug,
        string $taskId,
        array $fields,
    ): void {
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

        self::assertStringContainsString('function index', $source);
        self::assertStringContainsString('function show', $source);

        foreach (['function store', 'function update', 'function destroy'] as $method) {
            self::assertStringNotContainsString(
                $method,
                $source,
                "Màn tích hợp READ-ONLY không được có {$method}()"
            );
        }
    }

    /**
     * Màn tích hợp KHÔNG được đòi `pMa_cty` — dữ liệu không thuộc công ty nào.
     *
     * (Nếu sau này có tích hợp theo công ty thì bỏ ngoại lệ ở đây.)
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('integrationProvider')]
    public function testIntegrationDoesNotRequireCompany(string $module, string $kind, string $slug): void
    {
        $source = (string) file_get_contents(
            __DIR__ . '/../../../../../diepxuan/laravel-catalog/src/Queries/'
            . "{$module}/{$kind}/{$slug}Query.php"
        );

        self::assertStringNotContainsString(
            'ResolvesCompany',
            $source,
            'Màn tích hợp ngoài không dùng trait ResolvesCompany (không có ma_cty)'
        );
    }
}
