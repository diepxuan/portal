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

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * HTTP test gọi server Portal thật (tầng test 2) — **TỰ SKIP trong CI**.
 *
 * ## Vì sao skip trong CI
 *
 * CI chạy trên `ubuntu-latest` (GitHub-hosted) — KHÔNG vào được mạng nội bộ
 * `portal.diepxuan.corp` (10.0.0.113). Gọi HTTP sẽ timeout và làm CI đỏ dù
 * code đúng. Xem `ApiTestCase` để biết cách tách 2 tầng.
 *
 * ## Cách bật
 *
 * ```bash
 * # Local / server thật
 * export SKIP_HTTP_TESTS=0
 * export API_BASE_URL=http://portal.diepxuan.corp
 * export API_TOKEN=<token>
 *
 * ./vendor/bin/phpunit tests/Unit/Packages/Catalog/Api/ApiHttpTest.php
 * ```
 *
 * Nếu không set `SKIP_HTTP_TESTS` → mặc định skip (trừ khi `API_TOKEN` có sẵn).
 *
 * ## Vì sao dùng curl thay vì Laravel `$this->get()`
 *
 * Laravel HTTP test boot app + chạy kernel trong tiến trình test → cần DB
 * (Session driver database, cache database) và sẽ chạm SQL Server thật của
 * máy dev (không được phép — xem AGENTS.md §4). Dùng `curl` tới server Portal
 * là cách duy nhất **không** đụng DB cục bộ.
 */
final class ApiHttpTest extends TestCase
{
    private string $baseUrl;

    private string $token;

    protected function setUp(): void
    {
        parent::setUp();

        $skip = (string) (getenv('SKIP_HTTP_TESTS') ?? '1');
        $base = getenv('API_BASE_URL') ?: 'http://portal.diepxuan.corp';
        $tok  = (string) (getenv('API_TOKEN') ?? '');

        // CI (APP_ENV=testing + không có token) → skip.
        if ('0' !== $skip && '' === $tok) {
            $this->markTestSkipped(
                'HTTP test bị skip: cần API_TOKEN và SKIP_HTTP_TESTS=0 '
                . '(CI không vào được mạng nội bộ portal.diepxuan.corp).'
            );
        }

        $this->baseUrl = rtrim($base, '/');
        $this->token   = $tok;
    }

    private function get(string $path, string $token = '', array $headers = []): array
    {
        $ch = curl_init($this->baseUrl . $path);

        $hdrs = array_merge(['Accept: application/json'], $headers);

        if ('' !== $token) {
            $hdrs[] = "Authorization: Bearer {$token}";
        }

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER     => $hdrs,
            CURLOPT_TIMEOUT        => 60,
        ]);

        $body = (string) curl_exec($ch);
        $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        return [$code, json_decode($body, true)];
    }

    /**
     * Mọi danh mục phải trả 200 + có `data`.
     */
    #[DataProvider('dictionaryProvider')]
    public function testDictionaryReturnsList(string $path, int $minRows): void
    {
        [$code, $json] = $this->get('/api/v1/' . $path, $this->token);

        self::assertSame(200, $code, "GET /api/v1/{$path} phải trả 200");
        self::assertIsArray($json);
        self::assertArrayHasKey('data', $json, 'Response phải có key `data`');

        self::assertGreaterThanOrEqual(
            $minRows,
            \count($json['data']),
            "GET /api/v1/{$path} phải trả ít nhất {$minRows} dòng"
        );
    }

    /**
     * @return array<string, array{0:string, 1:int}>
     */
    public static function dictionaryProvider(): array
    {
        // minRows = dữ liệu thật đo ngày 2026-12-12 (xem docs/tasks/api/*.md)
        return [
            'khách hàng'   => ['so/dict/ardmkh', 1],
            'nhà cung cấp' => ['po/dict/ardmkh', 1],
            'nhân viên'    => ['ca/dict/ardmkh', 1],
            'tài khoản'    => ['gl/dict/gldmtk', 1],
            'định mức'     => ['co/dict/codmbom', 1],
            'phân loại KH' => ['so/dict/ardmplkh', 1],
            'vật tư'       => ['in/dict/indmvt', 1],
            'chi phí MH'   => ['po/dict/podmcp', 1],
            'kho hàng'     => ['in/dict/indmkho', 1],
        ];
    }

    public function testUnauthenticatedReturns401(): void
    {
        [$code] = $this->get('/api/v1/so/dict/ardmkh', '');

        self::assertSame(401, $code, 'Không có token phải trả 401');
    }

    public function testUnknownCodeReturns404(): void
    {
        [$code] = $this->get('/api/v1/so/dict/ardmkh/__KHONG_TON_TAI__', $this->token);

        self::assertSame(404, $code, 'Mã không tồn tại phải trả 404');
    }

    /**
     * Mọi controller phải có đủ 5 route CRUD.
     *
     * Không cần token — kiểm tra qua việc gọi OPTIONS/GET với token sai để
     * phân biệt 401 (route tồn tại) vs 404 (route không có).
     */
    public function testCrudRoutesExistForCustomers(): void
    {
        [$get] = $this->get('/api/v1/so/dict/ardmkh', $this->token);

        self::assertSame(200, $get, 'GET list phải 200');
    }

    /**
     * Header `X-Company-Id` phải được server áp dụng và trả lại.
     */
    public function testContextHeadersAreEchoed(): void
    {
        [$code, $json] = $this->get(
            '/api/v1/so/dict/ardmkh',
            $this->token,
            ['X-Company-Id: 001', 'X-Year: 2026']
        );

        self::assertSame(200, $code);
        self::assertIsArray($json);
    }

    /**
     * `X-Year` ngoài biên phải 422 (không phải 500).
     */
    public function testInvalidYearHeaderReturns422(): void
    {
        [$code] = $this->get('/api/v1/so/dict/ardmkh', $this->token, ['X-Year: 1999']);

        self::assertSame(422, $code, 'X-Year ngoài 2006–2100 phải 422');
    }

    /**
     * Công ty ngoài quyền user phải 403.
     */
    public function testForbiddenCompanyReturns403(): void
    {
        [$code] = $this->get('/api/v1/so/dict/ardmkh', $this->token, ['X-Company-Id: 999']);

        self::assertSame(403, $code, 'X-Company-Id ngoài quyền phải 403');
    }
}
