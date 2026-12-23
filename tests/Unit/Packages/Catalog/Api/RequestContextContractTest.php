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

use PHPUnit\Framework\TestCase;

/**
 * Guard cho **ngữ cảnh request API** — công ty + năm làm việc.
 *
 * ## Vì sao test này quan trọng
 *
 * Mọi endpoint API đều cần `ma_cty` để gọi SP. Ngữ cảnh được xác định bởi
 * `Support\RequestContext` với thứ tự ưu tiên:
 *
 * ```
 * header X-Company-Id  →  session (web)  →  lỗi
 * header X-Year        →  session (web)  →  năm hiện tại
 * ```
 *
 * Nếu một controller bỏ qua `RequestContext` mà đọc thẳng session, app sẽ nhận
 * dữ liệu của **công ty khác** với công ty đang chọn.
 *
 * ## Bug thật đã xảy ra
 *
 * `MeController::currentCompany()` gọi `catalog()->company()` (chỉ session) →
 * client gửi `X-Company-Id: 002` nhưng `/api/v1/me` vẫn trả `001`. Test này
 * chốt lại để không tái phát.
 */
final class RequestContextContractTest extends TestCase
{
    private function apiSource(string $relative): string
    {
        $path = __DIR__ . '/../../../../../diepxuan/laravel-catalog/src/Http/Api/V1/' . $relative;

        self::assertFileExists($path, "Thiếu file {$relative}");

        return (string) file_get_contents($path);
    }

    /**
     * Mọi controller đọc công ty phải đi qua `RequestContext` (hoặc
     * `ResolvesCompany` trait) — KHÔNG đọc thẳng `catalog()->company()`.
     *
     * Đọc thẳng session sẽ bỏ qua header → trả sai công ty.
     */
    public function testControllersUseRequestContextNotRawSession(): void
    {
        $root = __DIR__ . '/../../../../../diepxuan/laravel-catalog/src/Http/Api/V1';

        $offenders = [];
        $checked   = 0;

        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($root, \FilesystemIterator::SKIP_DOTS)
        );

        foreach ($iterator as $file) {
            if ('php' !== $file->getExtension()) {
                continue;
            }

            $source = (string) file_get_contents($file->getPathname());

            // Chi xet controller co doc cong ty.
            if (!str_contains($source, 'company()')) {
                continue;
            }

            $checked++;

            // Mẫu SAI: goi thang catalog()->company() (bo qua header).
            if (preg_match('/catalog\(\)\s*->\s*company\(\)/', $source)) {
                $offenders[] = str_replace($root . '/', '', $file->getPathname());
            }
        }

        self::assertGreaterThan(0, $checked, 'Phải có ít nhất 1 controller đọc công ty');

        self::assertSame(
            [],
            $offenders,
            "Controller đọc thẳng `catalog()->company()` (bỏ qua header X-Company-Id):\n  - "
            . implode("\n  - ", $offenders)
            . "\nDùng `RequestContext` hoặc trait `ResolvesCompany`."
        );
    }

    /**
     * `MeController` phải dùng `RequestContext` (đây là endpoint app gọi đầu
     * tiên để biết ngữ cảnh).
     */
    public function testMeControllerUsesRequestContext(): void
    {
        $source = $this->apiSource('MeController.php');

        self::assertStringContainsString(
            'RequestContext',
            $source,
            'MeController phải dùng `Support\\RequestContext` để tôn trọng header X-Company-Id'
        );
    }

    /**
     * `RequestContext` phải khai báo đúng tên header — app dựa vào 2 header này.
     */
    public function testHeaderNamesAreStable(): void
    {
        $path = __DIR__ . '/../../../../../diepxuan/laravel-catalog/src/Support/RequestContext.php';

        self::assertFileExists($path);

        $source = (string) file_get_contents($path);

        self::assertStringContainsString("HEADER_COMPANY = 'X-Company-Id'", $source);
        self::assertStringContainsString("HEADER_YEAR = 'X-Year'", $source);
    }

    /**
     * Trait `ResolvesCompany` phải là đường đi chung cho Query — Query nào
     * nhận `maCty` cũng phải resolve qua trait này.
     */
    public function testQueriesUseResolvesCompanyTrait(): void
    {
        $root = __DIR__ . '/../../../../../diepxuan/laravel-catalog/src/Queries';

        $withTrait = 0;

        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($root, \FilesystemIterator::SKIP_DOTS)
        );

        foreach ($iterator as $file) {
            if ('php' !== $file->getExtension() || str_contains($file->getPathname(), '/Concerns/')) {
                continue;
            }

            $source = (string) file_get_contents($file->getPathname());

            if (str_contains($source, 'use ResolvesCompany;')) {
                $withTrait++;
            }
        }

        // Ngưỡng thực tế hiện tại: 18 Query dùng trait (đo 2026-12-12). Đặt 15 để
        // test không gãy khi ai đó refactor, nhưng vẫn bắt được việc bỏ trait
        // hàng loạt.
        self::assertGreaterThanOrEqual(
            15,
            $withTrait,
            'Phải có >= 15 Query dùng trait `ResolvesCompany` (đường đi chung xác định công ty)'
        );
    }
}
