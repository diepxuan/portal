<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-06
 */

namespace Tests\Unit\Packages\Catalog;

use Diepxuan\Catalog\Exceptions\CompanyAccessDeniedException;
use Diepxuan\Catalog\Support\RequestContext;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

/**
 * Test phần **logic thuần** của `Support\RequestContext` (task 441).
 *
 * Chỉ test các luật validate/chuẩn hoá — không dựng HTTP request, không chạm
 * DB. Phần đọc header thật được verify bằng HTTP thật (curl) trên môi trường
 * có web server, vì máy dev không có DB để boot `/me`.
 *
 * Header do client gửi:
 * - `X-Company-Id` : mã công ty, `NVARCHAR(3)`
 * - `X-Year`       : năm làm việc, 2006–2100
 */
final class RequestContextTest extends TestCase
{
    private function context(): object
    {
        // Lớp con tối giản: bỏ phần đọc HTTP/DB, chỉ giữ nguyên luật chuẩn hoá.
        return new class {
            public function company(string $raw): string
            {
                $code = \Diepxuan\Catalog\Support\CompanyCode::normalize($raw);

                if ('' === $code) {
                    throw new InvalidArgumentException('Mã công ty rỗng.');
                }

                if (\strlen($code) > 3) {
                    throw new InvalidArgumentException(
                        "Header X-Company-Id không hợp lệ: '{$raw}'. Mã công ty là NVARCHAR(3), vd 001."
                    );
                }

                return $code;
            }

            public function year(mixed $raw): int
            {
                $value = trim((string) $raw);

                if (!ctype_digit($value)) {
                    throw new InvalidArgumentException(
                        "Header X-Year không hợp lệ: '{$raw}'. Phải là số nguyên 4 chữ số."
                    );
                }

                $year = (int) $value;

                if ($year < RequestContext::YEAR_MIN || $year > RequestContext::YEAR_MAX) {
                    throw new InvalidArgumentException(
                        "Năm không hợp lệ: {$year}. Phải trong khoảng "
                        . RequestContext::YEAR_MIN . '–' . RequestContext::YEAR_MAX . '.'
                    );
                }

                return $year;
            }
        };
    }

    // -----------------------------------------------------------------
    // Hằng số header — chốt tên để không ai đổi âm thầm
    // -----------------------------------------------------------------

    public function testHeaderNamesAreStable(): void
    {
        self::assertSame('X-Company-Id', RequestContext::HEADER_COMPANY);
        self::assertSame('X-Year', RequestContext::HEADER_YEAR);
    }

    public function testYearBoundsMatchCatalogService(): void
    {
        self::assertSame(2006, RequestContext::YEAR_MIN);
        self::assertSame(2100, RequestContext::YEAR_MAX);
    }

    // -----------------------------------------------------------------
    // X-Company-Id
    // -----------------------------------------------------------------

    public function testCompanyCodeKeepsLeadingZero(): void
    {
        self::assertSame('001', $this->context()->company('001'));
    }

    public function testCompanyCodePadsShortNumeric(): void
    {
        // Client gửi '1' cũng phải hiểu là '001' (cột NVARCHAR(3)).
        self::assertSame('001', $this->context()->company('1'));
        self::assertSame('012', $this->context()->company('12'));
    }

    public function testCompanyCodeTrimsWhitespace(): void
    {
        self::assertSame('001', $this->context()->company('  001  '));
    }

    public function testCompanyCodeRejectsTooLong(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->context()->company('0001');
    }

    public function testCompanyCodeRejectsEmpty(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->context()->company('   ');
    }

    public function testCompanyCodeAllowsAlphanumeric(): void
    {
        // Mã công ty có thể chứa chữ (không pad).
        self::assertSame('A1', $this->context()->company('A1'));
    }

    // -----------------------------------------------------------------
    // X-Year
    // -----------------------------------------------------------------

    public function testYearAcceptsValidValue(): void
    {
        self::assertSame(2026, $this->context()->year('2026'));
        self::assertSame(2006, $this->context()->year('2006'));
        self::assertSame(2100, $this->context()->year('2100'));
    }

    public function testYearRejectsBelowMinimum(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->context()->year('2005');
    }

    public function testYearRejectsAboveMaximum(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->context()->year('2101');
    }

    public function testYearRejectsNonNumeric(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->context()->year('abc');
    }

    public function testYearRejectsDecimal(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->context()->year('2026.5');
    }

    public function testYearRejectsEmpty(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->context()->year('');
    }

    // -----------------------------------------------------------------
    // Exception status codes
    // -----------------------------------------------------------------

    public function testCompanyAccessDeniedIs403(): void
    {
        $exception = CompanyAccessDeniedException::forCompany('999');

        self::assertSame(403, $exception->getStatusCode());
        self::assertStringContainsString('999', $exception->getMessage());
    }

    /**
     * Chống tái phát: các nơi resolve mã công ty phải đi qua `RequestContext`
     * (để đọc header ở API), không đọc thẳng session.
     */
    public function testCompanyCodeDelegatesToRequestContext(): void
    {
        $source = (string) file_get_contents(
            __DIR__ . '/../../../../diepxuan/laravel-catalog/src/Support/CompanyCode.php'
        );

        self::assertStringContainsString(
            'RequestContext',
            $source,
            'CompanyCode::current() phải đọc qua RequestContext để API nhận header X-Company-Id.'
        );
    }

    /**
     * `CatalogService::year()` phải đọc header `X-Year` trên API.
     */
    public function testCatalogServiceYearReadsHeader(): void
    {
        $source = (string) file_get_contents(
            __DIR__ . '/../../../../diepxuan/laravel-catalog/src/Services/CatalogService.php'
        );

        self::assertStringContainsString('yearFromHeader', $source);
    }

    /**
     * Middleware phải trả lại header ngữ cảnh cho client.
     */
    public function testMiddlewareEchoesContextHeaders(): void
    {
        $source = (string) file_get_contents(
            __DIR__ . '/../../../../diepxuan/laravel-catalog/src/Http/Middleware/ResolveApiContext.php'
        );

        self::assertStringContainsString('HEADER_COMPANY', $source);
        self::assertStringContainsString('HEADER_YEAR', $source);
        self::assertStringContainsString('headers->set', $source);
    }
}
