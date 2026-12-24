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
 * Guard cho **Task 366 — GL Balance** (10 alias `Gl\Balance\*`).
 *
 * ## Vì sao có test này
 *
 * Task 366 KHÔNG tạo API mới: đây là 10 **alias** component (extends
 * `System\Balance\*`) + route `gl.balance.*`. Ba màn đã có API qua task khác
 * (471, 475, 476); bảy màn còn lại là **static mockup** (`wire:` = 0) — chưa có
 * SP/nghiệp vụ.
 *
 * Test này chốt lại hiện trạng đó để:
 * - không ai tưởng thiếu API mà tạo Controller rỗng;
 * - phát hiện khi mockup chuyển thành thật (`wire:` > 0) → cần task API riêng.
 */
final class GlBalanceAliasTest extends TestCase
{
    private const COMPONENT_DIR = '/../../../../../diepxuan/laravel-catalog/src/Http/Livewire/Gl/Balance/';

    private const VIEW_DIR = '/../../../../../diepxuan/laravel-catalog/resources/views/system/balance/';

    /**
     * 10 alias Balance.
     *
     * @return array<string, array{0:string, 1:string}>
     */
    public static function aliasProvider(): array
    {
        return [
            'Index'                   => ['Index', 'index'],
            'AccountOpening'          => ['AccountOpening', 'account-opening'],
            'Transfer'                => ['Transfer', 'transfer'],
            'AccountsReceivable'      => ['AccountsReceivable', 'accounts-receivable'],
            'AccountsPayable'         => ['AccountsPayable', 'accounts-payable'],
            'InventoryOpening'        => ['InventoryOpening', 'inventory-opening'],
            'InventoryOpeningNtxt'    => ['InventoryOpeningNtxt', 'inventory-opening-ntxt'],
            'InventoryTransfer'       => ['InventoryTransfer', 'inventory-transfer'],
            'WorkInProgress'          => ['WorkInProgress', 'work-in-progress'],
            'CumulativeTransactions'  => ['CumulativeTransactions', 'cumulative-transactions'],
        ];
    }

    /**
     * Mỗi màn phải có component alias (extends System\Balance\*) và view.
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('aliasProvider')]
    public function testBalanceAliasExists(string $class, string $view): void
    {
        $component = __DIR__ . self::COMPONENT_DIR . $class . '.php';
        $viewPath = __DIR__ . self::VIEW_DIR . $view . '.blade.php';

        self::assertFileExists($component, "Thiếu component Gl\\Balance\\{$class}");
        self::assertFileExists($viewPath, "Thiếu view {$view}.blade.php");

        $source = (string) file_get_contents($component);

        // Phải là alias (extends Base*) — không chứa logic nghiệp vụ riêng.
        self::assertMatchesRegularExpression(
            '/extends\s+[A-Za-z0-9_\\\\]+/',
            $source,
            "Gl\\Balance\\{$class} phải là alias extends System\\Balance\\*"
        );
    }

    /**
     * Bug task 366: header `"$title"` literal — đã sửa xong, không được tái phát.
     */
    public function testNoLiteralTitleInBalanceViews(): void
    {
        $views = glob(__DIR__ . self::VIEW_DIR . '*.blade.php') ?: [];

        self::assertNotEmpty($views, 'Phải có view balance');

        foreach ($views as $view) {
            $content = (string) file_get_contents($view);

            self::assertStringNotContainsString(
                '"$title"',
                $content,
                'View ' . basename($view) . ' còn literal "$title"'
            );
        }
    }

    /**
     * Màn có SP (đã port thật) phải trỏ tới API đã có — không tạo trùng.
     *
     * 3 màn: account-opening (471), transfer (475), inventory-transfer (476).
     */
    public function testBalanceWithSpHasApiController(): void
    {
        $map = [
            // module => [controller file, kind]
            'yes' => [
                'Gl/Proc/GlcdtkController.php',          // task 471
                'Gl/Proc/GltransferglcdtkController.php', // task 475
                'In/Proc/IntransferincdvtController.php', // task 476
            ],
        ];

        $apiRoot = __DIR__ . '/../../../../../diepxuan/laravel-catalog/src/Http/Api/V1/';

        foreach ($map['yes'] as $relative) {
            self::assertFileExists(
                $apiRoot . $relative,
                "Màn Balance `{$relative}` phải có API Controller (task 471/475/476)"
            );
        }
    }

    /**
     * 7 màn STATIC MOCKUP — view không có `wire:` (không tương tác).
     *
     * Nếu test này FAIL vì có `wire:` → mockup đã chuyển thành thật,
     * cần task API riêng (và cập nhật docs/api/366.md).
     */
    public function testStaticMockupsHaveNoWire(): void
    {
        // Doc HD: 3 man da port that (470? 471/475/476) -> KHONG nam trong danh
        // sach mockup. Cac man con lai chi la giao dien tinh.
        $mockups = [
            'index',
            'accounts-receivable',
            'accounts-payable',
            'inventory-opening',
            'inventory-opening-ntxt',
            'work-in-progress',
            'cumulative-transactions',
        ];

        foreach ($mockups as $view) {
            $path = __DIR__ . self::VIEW_DIR . $view . '.blade.php';

            if (!is_file($path)) {
                continue;
            }

            $content = (string) file_get_contents($path);

            self::assertSame(
                0,
                preg_match_all('/wire:/', $content),
                "View `{$view}` đã có wire: → mockup chuyển thành thật, cần task API riêng (xem docs/api/366.md)"
            );
        }
    }

    /**
     * `index` là màn mở đầu — phải render view layout (không phải API).
     */
    public function testIndexComponentIsAlias(): void
    {
        $source = (string) file_get_contents(__DIR__ . self::COMPONENT_DIR . 'Index.php');

        self::assertStringContainsString('extends', $source);
        self::assertStringNotContainsString(
            'function index',
            $source,
            'Index là alias — không tự thêm logic trùng với System\\Balance\\Index'
        );
    }
}
