<?php

declare(strict_types=1);

namespace Tests\Unit\Packages\Catalog\Api;

use PHPUnit\Framework\Attributes\Test;

/**
 * Task 255: GLDKCTGS — danh mục CTGS (GET) + đăng ký (POST asGLDKCTGS).
 */
final class GldkctgsApiTest extends ApiTestCase
{
    #[Test]
    public function gldkctgsApiIsComplete(): void
    {
        $this->assertQueryExists('Gl', 'Vch', 'Gldkctgs');
        $this->assertControllerConvention('Gl', 'Vch', 'Gldkctgs');
        $this->assertApiDocExists('255');
        $this->assertTaskReferencesApiDoc('255');

        $controller = (string) file_get_contents(
            __DIR__ . '/../../../../../diepxuan/laravel-catalog/src/Http/Api/V1/Gl/Vch/GldkctgsController.php'
        );
        self::assertStringContainsString('function index', $controller);
        self::assertStringContainsString('function store', $controller);
        foreach (['function update', 'function destroy'] as $m) {
            self::assertStringNotContainsString($m, $controller);
        }

        $query = (string) file_get_contents(
            __DIR__ . '/../../../../../diepxuan/laravel-catalog/src/Queries/Gl/Vch/GldkctgsQuery.php'
        );
        self::assertStringContainsString('function list', $query);
        self::assertStringContainsString('function register', $query);
        self::assertStringContainsString('AsGLGetDMCTGS', $query);
        self::assertStringContainsString('AsGLDKCTGS', $query);
    }
}
