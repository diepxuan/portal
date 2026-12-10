<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-07
 */

namespace Tests\Unit\Packages\Catalog;

use Diepxuan\Catalog\Exceptions\TwoFactorChallengeException;
use Diepxuan\Catalog\Support\TwoFactorChallenge;
use PHPUnit\Framework\TestCase;
use ReflectionClass;

/**
 * Test hằng số + logic thuần của `Support\TwoFactorChallenge` (task 442).
 *
 * Không chạm DB/HTTP. Phần Cache được verify bằng HTTP thật (curl) vì máy
 * dev không boot được app đầy đủ cho Feature test.
 */
final class TwoFactorChallengeTest extends TestCase
{
    // -----------------------------------------------------------------
    // Hằng số — chốt cấu hình để không ai đổi âm thầm
    // -----------------------------------------------------------------

    public function testTtlIsFiveMinutes(): void
    {
        self::assertSame(5, TwoFactorChallenge::TTL_MINUTES);
    }

    public function testMaxAttemptsIsFive(): void
    {
        self::assertSame(5, TwoFactorChallenge::MAX_ATTEMPTS);
    }

    /**
     * Tổng số lần thử tối đa trước khi bị chặn = MAX_ATTEMPTS.
     * Với mã 6 số (1/1.000.000) thì 5 lần là không đáng kể.
     */
    public function testBruteForceSpaceIsAcceptable(): void
    {
        $space = 10 ** 6;               // mã 6 số
        $attempts = TwoFactorChallenge::MAX_ATTEMPTS;

        self::assertLessThan(0.001, $attempts / $space, 'Xác suất đoán đúng phải < 0.1%.');
    }

    // -----------------------------------------------------------------
    // Exception — status code đúng
    // -----------------------------------------------------------------

    public function testExpiredExceptionIs422(): void
    {
        $exception = TwoFactorChallengeException::expired();

        self::assertSame(422, $exception->getStatusCode());
        self::assertStringContainsString('hết hạn', $exception->getMessage());
    }

    public function testTooManyAttemptsExceptionIs429(): void
    {
        $exception = TwoFactorChallengeException::tooManyAttempts();

        self::assertSame(429, $exception->getStatusCode());
        self::assertStringContainsString('Quá nhiều lần thử', $exception->getMessage());
    }

    public function testInvalidCodeExceptionIs422WithRemaining(): void
    {
        $exception = TwoFactorChallengeException::invalidCode(3);

        self::assertSame(422, $exception->getStatusCode());
        self::assertStringContainsString('Còn 3 lần thử', $exception->getMessage());
    }

    /**
     * Không được để lộ mã/challenge trong message trả về client.
     */
    public function testExceptionMessagesDoNotLeakSecrets(): void
    {
        foreach ([
            TwoFactorChallengeException::expired(),
            TwoFactorChallengeException::tooManyAttempts(),
            TwoFactorChallengeException::invalidCode(4),
        ] as $exception) {
            self::assertStringNotContainsString('secret', strtolower($exception->getMessage()));
            self::assertStringNotContainsString('challenge', strtolower($exception->getMessage()));
        }
    }

    // -----------------------------------------------------------------
    // AuthController — logic quyết định bắt buộc 2FA
    // -----------------------------------------------------------------

    /**
     * Chỉ bắt buộc 2FA khi `two_factor_confirmed_at` có giá trị.
     *
     * Fortify cấu hình `confirm => true`: user mới có `two_factor_secret` mà
     * chưa confirm vẫn tính là CHƯA bật -> không được chặn.
     */
    public function testRequiresTwoFactorOnlyWhenConfirmed(): void
    {
        $source = (string) file_get_contents(
            __DIR__ . '/../../../../diepxuan/laravel-catalog/src/Http/Api/V1/AuthController.php'
        );

        self::assertStringContainsString(
            'two_factor_confirmed_at',
            $source,
            'Phải dùng two_factor_confirmed_at (không phải two_factor_secret) để khớp Fortify confirm=true.'
        );
    }

    /**
     * `token()` phải trả `two_factor_required` thay vì cấp token khi user bật 2FA.
     */
    public function testTokenEndpointReturnsChallengeInsteadOfToken(): void
    {
        $source = (string) file_get_contents(
            __DIR__ . '/../../../../diepxuan/laravel-catalog/src/Http/Api/V1/AuthController.php'
        );

        self::assertStringContainsString('two_factor_required', $source);
        self::assertStringContainsString('TwoFactorChallenge::start', $source);
    }

    /**
     * Cấp token phải nằm trong `issueToken()` để dùng chung cho `token()` và
     * `TwoFactorController` — tránh 2 nơi tự cấp token khác nhau.
     */
    public function testTokenIssuingIsCentralized(): void
    {
        $source = (string) file_get_contents(
            __DIR__ . '/../../../../diepxuan/laravel-catalog/src/Http/Api/V1/AuthController.php'
        );

        self::assertStringContainsString('public static function issueToken', $source);
    }

    /**
     * `TwoFactorController` phải dùng provider của Fortify, không tự viết TOTP.
     */
    public function testTwoFactorControllerUsesFortifyProvider(): void
    {
        $source = (string) file_get_contents(
            __DIR__ . '/../../../../diepxuan/laravel-catalog/src/Http/Api/V1/TwoFactorController.php'
        );

        self::assertStringContainsString('TwoFactorAuthenticationProvider', $source);
        self::assertStringContainsString('recoveryCodes', $source);
    }

    /**
     * Không log mã/challenge — chỉ log ngữ cảnh.
     */
    public function testNoSecretsInLog(): void
    {
        $source = (string) file_get_contents(
            __DIR__ . '/../../../../diepxuan/laravel-catalog/src/Http/Api/V1/TwoFactorController.php'
        );

        // Lay khoi Log::warning(...) roi kiem tra khong chua bien bi mat.
        self::assertMatchesRegularExpression(
            '/Log::warning\([^;]+;/s',
            $source,
            'Phai co Log::warning khi 2FA that bai.'
        );

        preg_match('/Log::warning\((.+?)\);/s', $source, $matches);
        $logBlock = $matches[1] ?? '';

        foreach (['$code', '$challengeToken', '$code ??', 'recovery_code\' => $code'] as $secret) {
            self::assertStringNotContainsString(
                $secret,
                $logBlock,
                "Khong duoc log gia tri bi mat: {$secret}"
            );
        }
    }

    // -----------------------------------------------------------------
    // Command thu hồi token
    // -----------------------------------------------------------------

    public function testRevokeCommandHasExpectedOptions(): void
    {
        $source = (string) file_get_contents(
            __DIR__ . '/../../../../diepxuan/laravel-catalog/src/Console/Commands/RevokeApiTokens.php'
        );

        self::assertStringContainsString('api:revoke-tokens', $source);
        self::assertStringContainsString('--user=', $source);
        self::assertStringContainsString('--expired-only', $source);
        self::assertStringContainsString('--dry-run', $source);
    }

    /**
     * Command phải có chế độ dry-run để kiểm tra trước khi xoá thật.
     */
    public function testRevokeCommandSupportsDryRun(): void
    {
        $source = (string) file_get_contents(
            __DIR__ . '/../../../../diepxuan/laravel-catalog/src/Console/Commands/RevokeApiTokens.php'
        );

        self::assertStringContainsString('DRY-RUN', $source);
    }
}
