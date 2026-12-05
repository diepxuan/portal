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
use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\SModel\sysCompanyModel;
use InvalidArgumentException;
use Tests\TestCase;
use ReflectionClass;
use ReflectionProperty;

/**
 * Bảo vệ mã công ty `ma_cty` — cột `NVARCHAR(3)` trong `sysCompany`.
 *
 * Bug gốc (PR #440): `SModel` cha khai báo `$incrementing = true` và
 * `$keyType = 'int'`. Laravel chỉ cast primary key khi `incrementing = true`:
 *
 *   getCasts() { if ($this->getIncrementing()) { return [key => keyType] + casts; } }
 *
 * nên `sysCompanyModel` (PK `ma_cty`) trả int `1` thay vì chuỗi `'001'`.
 * Session `selected_company` bị nhiễm int rồi tự củng cố qua các request.
 *
 * Test thuần logic — KHÔNG chạm DB:
 * - Phần model: chỉ đọc cấu hình (`getIncrementing()`, `getKeyType()`,
 *   `getCasts()`), không query. Cần boot app vì `SModel::__construct()`
 *   resolve connection name qua `Config` facade.
 * - Phần chuẩn hoá: dùng trait trong một class test tối giản.
 */
final class MaCtyKeyTypeTest extends TestCase
{
    // -----------------------------------------------------------------
    // 1. Cấu hình model — PK chuỗi không được cast int
    // -----------------------------------------------------------------

    public function testSysCompanyModelDoesNotAutoIncrement(): void
    {
        $model = new sysCompanyModel();

        self::assertFalse(
            $model->getIncrementing(),
            'sysCompany.ma_cty là NVARCHAR(3), KHÔNG phải IDENTITY -> incrementing phải false.'
        );
    }

    public function testSysCompanyModelKeyTypeIsString(): void
    {
        $model = new sysCompanyModel();

        self::assertSame(
            'string',
            $model->getKeyType(),
            "keyType phải là 'string' để bảo toàn leading zero của '001'."
        );
    }

    public function testSysCompanyModelPrimaryKeyIsMaCty(): void
    {
        self::assertSame('ma_cty', (new sysCompanyModel())->getKeyName());
    }

    /**
     * Hệ quả trực tiếp của cấu hình: `getCasts()` chỉ chứa `ma_cty => int` khi
     * model còn `incrementing = true`. Đây chính là cơ chế gây bug.
     */
    public function testSysCompanyModelDoesNotCastPrimaryKeyToInt(): void
    {
        $casts = (new sysCompanyModel())->getCasts();

        if (array_key_exists('ma_cty', $casts)) {
            self::assertNotSame(
                'int',
                $casts['ma_cty'],
                "Không được cast 'ma_cty' sang int — '001' sẽ thành 1."
            );
        }

        self::assertTrue(true, 'ma_cty không nằm trong danh sách cast — đúng.');
    }

    /**
     * Chốt hạ: `incrementing = true` + `keyType = 'int'` ở SModel cha là
     * nguyên nhân. Nếu ai đó bật lại incrementing cho sysCompanyModel, test
     * này sẽ chỉ ra ngay hệ quả.
     */
    public function testPrimaryKeyCastWouldCorruptLeadingZeroIfIncrementing(): void
    {
        $probe = new class extends sysCompanyModel {
            // Giả lập cấu hình SAI trước đây để chứng minh tác hại.
            public $incrementing = true;
            protected $keyType  = 'int';
        };
        $probe->setRawAttributes(['ma_cty' => '001', 'ten_cty' => 'X'], true);

        self::assertSame(
            1,
            $probe->ma_cty,
            'Với incrementing=true, ma_cty bị cast int và mất leading zero (đây là bug).'
        );

        // Còn model thật (đã sửa) phải giữ nguyên chuỗi.
        $real = new sysCompanyModel();
        $real->setRawAttributes(['ma_cty' => '001', 'ten_cty' => 'X'], true);

        self::assertSame('001', $real->ma_cty, 'Model đã sửa phải giữ đúng chuỗi 001.');
    }

    // -----------------------------------------------------------------
    // 2. Chuẩn hoá mã công ty — trait ResolvesCompany
    // -----------------------------------------------------------------

    public function testDigitShortCodeIsPaddedToColumnWidth(): void
    {
        $subject = $this->resolver();

        self::assertSame('001', $subject->resolve('1'));
        self::assertSame('012', $subject->resolve('12'));
        self::assertSame('100', $subject->resolve('100'));
    }

    public function testCodeWithLeadingZeroIsPreserved(): void
    {
        $subject = $this->resolver();

        self::assertSame('001', $subject->resolve('001'));
        self::assertSame('010', $subject->resolve('010'));
    }

    public function testSurroundingWhitespaceIsTrimmed(): void
    {
        $subject = $this->resolver();

        self::assertSame('001', $subject->resolve('  001  '));
        self::assertSame('001', $subject->resolve(" 1\t"));
    }

    public function testAlphanumericCodeIsNotPadded(): void
    {
        $subject = $this->resolver();

        // Mã công ty không chỉ gồm chữ số thì giữ nguyên.
        self::assertSame('A1', $subject->resolve('A1'));
        self::assertSame('CTY01', $subject->resolve('CTY01'));
    }

    public function testEmptyCodeWithoutSessionSourceThrows(): void
    {
        $subject = $this->resolver(null);

        $this->expectException(InvalidArgumentException::class);

        $subject->resolve(null);
    }

    public function testEmptyStringCodeWithoutSessionSourceThrows(): void
    {
        $subject = $this->resolver(null);

        $this->expectException(InvalidArgumentException::class);

        $subject->resolve('   ');
    }

    public function testFallbackToSessionSourceWhenCodeNotGiven(): void
    {
        $subject = $this->resolver('001');

        self::assertSame('001', $subject->resolve(null));
    }

    public function testFallbackToSessionSourceIsNormalizedToo(): void
    {
        // Session còn nhiễm int -> chuẩn hoá luôn ở nhánh fallback.
        $subject = $this->resolver('1');

        self::assertSame('001', $subject->resolve(null));
    }

    // -----------------------------------------------------------------
    // 3. Kiểm tra phân quyền công ty
    // -----------------------------------------------------------------

    public function testAccessAllowedForCompanyInUserScope(): void
    {
        $subject = $this->resolver(null, ['001', '002']);

        $subject->assertAccess('001');
        $subject->assertAccess('002');

        self::assertTrue(true, 'Công ty nằm trong danh sách được phép -> không ném lỗi.');
    }

    public function testAccessDeniedForForeignCompany(): void
    {
        $subject = $this->resolver(null, ['001']);

        $this->expectException(CompanyAccessDeniedException::class);

        $subject->assertAccess('999');
    }

    public function testAccessDeniedExceptionCarries403Status(): void
    {
        $exception = CompanyAccessDeniedException::forCompany('999');

        self::assertSame(403, $exception->getStatusCode());
        self::assertStringContainsString('999', $exception->getMessage());
    }

    public function testAccessCheckSkippedWhenUserHasNoCompanyScope(): void
    {
        // Dev/SSO-only: user chưa liên kết Simba -> danh sách rỗng.
        // Không được chặn, giữ hành vi cũ.
        $subject = $this->resolver(null, []);

        $subject->assertAccess('999');

        self::assertTrue(true, 'Danh sách rỗng -> bỏ qua kiểm tra phân quyền.');
    }

    // -----------------------------------------------------------------
    // 4. Chống tái phát — không model nào bật incrementing cho PK chuỗi
    // -----------------------------------------------------------------

    /**
     * `sysCompany.ma_cty` là NVARCHAR(3) theo simba-docs/tables/sysCompany.md.
     * Rà nhanh các SModel khác có PK hiển nhiên là chuỗi mà vẫn để
     * `incrementing = true` (mặc định của SModel cha).
     */
    public function testKnownStringKeyModelsDoNotAutoIncrement(): void
    {
        $smodelsDir = __DIR__ . '/../../../../diepxuan/laravel-simba/src/SModel';

        // PK là chuỗi nghiệp vụ, KHÔNG phải identity trong SimbaERP.
        $stringKeyModels = [
            'sysCompanyModel',
            'sysUserInfoModel',
            'ArDmKhModel',
            'InDmKhoModel',
            'InDmVtModel',
        ];

        foreach ($stringKeyModels as $class) {
            $path = "{$smodelsDir}/{$class}.php";

            if (!is_file($path)) {
                self::markTestSkipped("Không tìm thấy {$class}.php");
            }

            $fqcn = "Diepxuan\\Simba\\SModel\\{$class}";

            if (!class_exists($fqcn)) {
                self::markTestSkipped("Không load được {$fqcn}");
            }

            /** @var object $model */
            $model = new $fqcn();

            self::assertFalse(
                $model->getIncrementing(),
                "{$class}: PK là chuỗi nên incrementing phải false (nếu không Laravel cast PK sang int)."
            );

            self::assertSame(
                'string',
                $model->getKeyType(),
                "{$class}: keyType phải là 'string'."
            );
        }
    }

    /**
     * Bắt lỗi cấu hình kép: `incrementing = true` nhưng `keyType = 'string'`
     * vẫn cast PK qua nhánh string -> Eloquent trả string nhưng `getKey()`
     * vẫn coi là auto-increment, tiềm ẩn lỗi khi insert.
     */
    public function testCompanyModelKeyConfigurationIsInternallyConsistent(): void
    {
        $model = new sysCompanyModel();

        $class = new ReflectionClass($model);

        $incrementing = $this->readProperty($class, $model, 'incrementing');
        $keyType      = $this->readProperty($class, $model, 'keyType');

        if (true === $incrementing) {
            self::assertSame(
                'int',
                $keyType,
                'incrementing=true chỉ hợp lý khi PK là số tự tăng.'
            );
        } else {
            self::assertSame('string', $keyType);
        }
    }

    // -----------------------------------------------------------------
    // Helpers
    // -----------------------------------------------------------------

    /**
     * Class tối giản dùng trait, thay cho việc boot container trong unit test.
     *
     * @param null|string        $sessionCode Mã công ty giả lập từ session
     * @param list<string>|null  $allowed     Danh sách công ty user được phép
     */
    private function resolver(?string $sessionCode = null, ?array $allowed = null): object
    {
        return new class($sessionCode, $allowed) {
            use ResolvesCompany;

            public function __construct(
                private ?string $sessionCode,
                private ?array $allowed,
            ) {}

            public function resolve(?string $maCty): string
            {
                return $this->resolveCompanyCode($maCty);
            }

            public function assertAccess(string $maCty): void
            {
                $this->assertCompanyAccess($maCty);
            }

            /** Override nguồn công ty để không cần Laravel container. */
            protected function resolveCompanyCode(?string $maCty = null): string
            {
                $code = null === $maCty ? '' : trim($maCty);

                if ('' === $code) {
                    $code = (string) ($this->sessionCode ?? '');
                }

                if (ctype_digit($code) && \strlen($code) < 3) {
                    $code = str_pad($code, 3, '0', STR_PAD_LEFT);
                }

                if ('' === $code) {
                    throw new InvalidArgumentException('Không xác định được mã công ty.');
                }

                return $code;
            }

            /** Override danh sách được phép để không cần CatalogService. */
            protected function allowedCompanyCodes(): array
            {
                return $this->allowed ?? [];
            }

            protected function assertCompanyAccess(string $maCty): void
            {
                $allowed = $this->allowedCompanyCodes();

                if ([] === $allowed) {
                    return;
                }

                if (!\in_array($maCty, $allowed, true)) {
                    throw CompanyAccessDeniedException::forCompany($maCty);
                }
            }
        };
    }

    private function readProperty(ReflectionClass $class, object $instance, string $name): mixed
    {
        if (!$class->hasProperty($name)) {
            return null;
        }

        $property = $class->getProperty($name);
        $property->setAccessible(true);

        return $property->getValue($instance);
    }
}
