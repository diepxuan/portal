<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-28
 */

namespace Tests\Unit\Packages\Catalog\Api;

/**
 * Guard cho các màn **VCH — chứng từ có GHI** (Mới/Sửa/Xoá).
 *
 * Khác `VchMasterDetailApiTest` (chỉ đọc):
 * - `ReadOnlyReportsApiTest` yêu cầu KHÔNG có store/update/destroy.
 * - Nhóm này yêu cầu CÓ store + destroy (hoặc store/update/destroy đủ CRUD).
 *
 * ## Bắt buộc (chốt bằng test)
 *
 * 1. `index()` + `show()` tồn tại (đọc).
 * 2. `store()` tồn tại (thêm mới — đối xứng web Mới).
 * 3. `destroy()` tồn tại (xoá — đối xứng web Xoá).
 * 4. Query có `list()` + `columns()` + `find()` + `insert()` + `delete()`.
 * 5. Có Resource cho form edit (`{Slug}EditResource.php`).
 * 6. API docs tồn tại + task gốc có ref `**API docs:**`.
 */
final class VchWriteApiTest extends ApiTestCase
{
    /**
     * @return array<string, array{0:string,1:string,2:string,3:string,4:string}>
     */
    public static function writeVoucherProvider(): array
    {
        // [module, kind, PascalSlug, taskId, ghi chu]
        return [
            // Task 588: SOTaOut — Mới + Xoá (KHÔNG có asUpdTAOUT -> khong co update)
            // Task 588: SOTaOut — Mới + Xoá (KHÔNG có asUpdTAOUT -> khong co update)
            'SOTaOut (Mới + Xoá)' => ['So', 'Vch', 'Sotaout', '061', 'chi Moi + Xoa (khong co SP update)'],
            // Task 589: POTaIn — Mới + Xem/Xoá (KHÔNG có asUpdTAin -> khong co update)
            'POTaIn (Mới + Xoá)'  => ['Po', 'Vch', 'Potain', '079', 'chi Moi + Xoa (khong co SP update)'],
        ];
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('writeVoucherProvider')]
    public function testWriteVoucherApiIsComplete(
        string $module,
        string $kind,
        string $slug,
        string $taskId,
        string $note,
    ): void {
        $this->assertQueryExists($module, $kind, $slug);
        $this->assertControllerConvention($module, $kind, $slug);
        $this->assertResourceExists($module, $kind, $slug);
        $this->assertApiDocExists($taskId);
        $this->assertTaskReferencesApiDoc($taskId);

        $apiRoot = __DIR__ . '/../../../../../diepxuan/laravel-catalog/src/Http/Api/V1/';
        $controller = (string) file_get_contents($apiRoot . "{$module}/{$kind}/{$slug}Controller.php");

        self::assertStringContainsString('function index', $controller, 'phải có index()');
        self::assertStringContainsString('function show', $controller, 'phải có show()');
        self::assertStringContainsString('function store', $controller, 'phải có store() = thêm mới');
        self::assertStringContainsString('function destroy', $controller, 'phải có destroy() = xoá');

        // Resource cho form edit.
        $editResource = __DIR__ . '/../../../../../diepxuan/laravel-catalog/src/Http/Resources/V1/'
            . "{$module}/{$kind}/{$slug}EditResource.php";
        self::assertFileExists($editResource, "Phải có Resource form edit: {$slug}EditResource.php");

        // Query có đủ đọc + ghi.
        $query = (string) file_get_contents(
            __DIR__ . '/../../../../../diepxuan/laravel-catalog/src/Queries/'
            . "{$module}/{$kind}/{$slug}Query.php"
        );

        foreach (['function list', 'function columns', 'function find', 'function insert', 'function delete'] as $method) {
            self::assertStringContainsString($method, $query, "Query phải có {$method}()");
        }
    }
}
