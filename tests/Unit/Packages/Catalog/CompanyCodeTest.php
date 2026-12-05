<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-11-29
 */

namespace Tests\Unit\Packages\Catalog;

use Diepxuan\Catalog\Exceptions\CompanyAccessDeniedException;
use Diepxuan\Catalog\Support\CompanyCode;
use PHPUnit\Framework\TestCase;
use ReflectionClass;

/**
 * Test phần logic thuần của `Support\CompanyCode` (task 437).
 *
 * Chỉ test `normalize()` — hàm thuần, không phụ thuộc container/DB. Các hàm
 * `current()` / `optional()` / `assertAccess()` cần Laravel container nên đã
 * được cover qua `MaCtyKeyTypeTest` (dùng trait tương đương) và verify
 * browser thật.
 */
final class CompanyCodeTest extends TestCase
{
    public function testSingleDigitIsPaddedToThreeChars(): void
    {
        self::assertSame('001', CompanyCode::normalize('1'));
        self::assertSame('009', CompanyCode::normalize('9'));
    }

    public function testTwoDigitsArePadded(): void
    {
        self::assertSame('012', CompanyCode::normalize('12'));
        self::assertSame('099', CompanyCode::normalize('99'));
    }

    public function testThreeDigitsAreKept(): void
    {
        self::assertSame('100', CompanyCode::normalize('100'));
        self::assertSame('999', CompanyCode::normalize('999'));
    }

    public function testLeadingZerosArePreserved(): void
    {
        self::assertSame('001', CompanyCode::normalize('001'));
        self::assertSame('010', CompanyCode::normalize('010'));
    }

    public function testWhitespaceIsTrimmed(): void
    {
        self::assertSame('001', CompanyCode::normalize('  001  '));
        self::assertSame('001', CompanyCode::normalize(" 1\t"));
    }

    public function testAlphanumericCodeIsNotPadded(): void
    {
        // Mã công ty có chữ cái thì không pad — giữ nguyên nghiệp vụ.
        self::assertSame('A1', CompanyCode::normalize('A1'));
        self::assertSame('CTY', CompanyCode::normalize('CTY'));
        self::assertSame('CTY01', CompanyCode::normalize('CTY01'));
    }

    public function testEmptyStringStaysEmpty(): void
    {
        self::assertSame('', CompanyCode::normalize(''));
        self::assertSame('', CompanyCode::normalize('   '));
    }

    public function testLongerNumericCodeIsNotTruncated(): void
    {
        // Cột là NVARCHAR(3) nhưng hàm không được tự cắt — để tầng validate lo.
        self::assertSame('1234', CompanyCode::normalize('1234'));
    }

    /**
     * Chống tái phát: hằng số `SModel::CTY` không được xuất hiện trong code
     * nghiệp vụ nữa (chỉ cho phép trong docblock/comment).
     *
     * 106 SP wrapper vẫn còn fallback (chấp nhận có chủ đích, xem task 437
     * Phần 2.4) nên chỉ quét tầng Livewire/Model/Query của laravel-catalog.
     */
    public function testNoHardcodedCompanyConstantInCatalogCode(): void
    {
        $root = __DIR__ . '/../../../../diepxuan/laravel-catalog/src';

        $dirs = ['Http/Livewire', 'Models', 'Queries'];

        $offenders = [];

        foreach ($dirs as $dir) {
            $path = "{$root}/{$dir}";

            if (!is_dir($path)) {
                continue;
            }

            $iterator = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($path, \FilesystemIterator::SKIP_DOTS)
            );

            foreach ($iterator as $file) {
                if (!$file->isFile() || 'php' !== $file->getExtension()) {
                    continue;
                }

                $lineNumber = 0;

                foreach (file($file->getPathname()) ?: [] as $line) {
                    ++$lineNumber;
                    $trimmed = ltrim($line);

                    // Bỏ qua dòng comment/docblock.
                    if (str_starts_with($trimmed, '*') || str_starts_with($trimmed, '//')) {
                        continue;
                    }

                    if (str_contains($line, 'SModel::CTY')) {
                        $offenders[] = "{$file->getPathname()}:{$lineNumber}";
                    }
                }
            }
        }

        self::assertSame(
            [],
            $offenders,
            "Không được dùng hằng số hardcode SModel::CTY. Dùng CompanyCode::current()/optional().\n"
            . implode("\n", $offenders)
        );
    }

    /**
     * `const CTY` trên model cũng là hardcode — đã xoá khỏi 3 model.
     *
     * Đọc SOURCE FILE thay vì `ReflectionClass::hasConstant()`: PHPUnit chạy
     * nhiều test trong 1 process, constante có thể đã được nạp từ trước khi
     * sửa (opcache/class cache) và không phản ánh trạng thái file hiện tại.
     */
    public function testModelsDoNotDeclareCompanyConstant(): void
    {
        $base = __DIR__ . '/../../../../diepxuan/laravel-catalog/src/Models/Simba';

        $models = ['ArDmKh', 'ArDmPlKh', 'ArDmNhKh'];

        foreach ($models as $name) {
            $path = "{$base}/{$name}.php";

            if (!is_file($path)) {
                self::markTestSkipped("Không tìm thấy {$path}");
            }

            $source = (string) file_get_contents($path);

            self::assertStringNotContainsString(
                'const CTY',
                $source,
                "{$name}.php không được khai báo const CTY (hardcode '001'). Dùng CompanyCode."
            );
        }
    }

    /**
     * Cùng bản chất với `SModel::CTY`: hardcode literal `'001'` làm fallback
     * cũng che giấu trường hợp không xác định được công ty.
     *
     * Quét tầng nghiệp vụ (Livewire + Queries + Services), bỏ qua comment.
     */
    public function testNoLiteralCompanyFallbackInCatalogCode(): void
    {
        $root = __DIR__ . '/../../../../diepxuan/laravel-catalog/src';

        $dirs = ['Http/Livewire', 'Queries', 'Services'];

        $offenders = [];

        foreach ($dirs as $dir) {
            $path = "{$root}/{$dir}";

            if (!is_dir($path)) {
                continue;
            }

            $iterator = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($path, \FilesystemIterator::SKIP_DOTS)
            );

            foreach ($iterator as $file) {
                if (!$file->isFile() || 'php' !== $file->getExtension()) {
                    continue;
                }

                $lineNumber = 0;

                foreach (file($file->getPathname()) ?: [] as $line) {
                    ++$lineNumber;
                    $trimmed = ltrim($line);

                    if (str_starts_with($trimmed, '*') || str_starts_with($trimmed, '//')) {
                        continue;
                    }

                    // Fallback kiểu `?? '001'` hoặc `return '001';`
                    if (preg_match("/\\?\\?\s*'001'|return\s+'001'\s*;/", $line)) {
                        $offenders[] = "{$file->getPathname()}:{$lineNumber}";
                    }
                }
            }
        }

        self::assertSame(
            [],
            $offenders,
            "Không được hardcode '001' làm fallback mã công ty. Dùng CompanyCode::current()/optional().\n"
            . implode("\n", $offenders)
        );
    }

    public function testCompanyAccessDeniedExceptionIs403(): void
    {
        $exception = CompanyAccessDeniedException::forCompany('999');

        self::assertSame(403, $exception->getStatusCode());
        self::assertSame([], $exception->getHeaders());
        self::assertStringContainsString('999', $exception->getMessage());
    }
}
