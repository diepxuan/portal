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
 * Guard cho các màn **PROC — xử lý ghi dữ liệu** (SP INSERT/UPDATE).
 *
 * ## Vì sao tách riêng
 *
 * `ExistingDictionariesApiTest` giả định danh mục CRUD (5 method) hoặc read-only
 * (2 method). Nhóm PROC là loại **thứ ba**:
 *
 * - **KHÔNG** phải CRUD danh mục (không có `show/update/destroy` theo `{id}`).
 * - Có 2 bước như web: `GET` = **xem trước** (không ghi), `POST` = **thực hiện**
 *   (gọi SP ghi).
 * - **Rất nguy hiểm** nếu tự gọi: `asGLChuyenSdTk` INSERT/UPDATE số dư thật.
 *
 * ## Quy ước bắt buộc (chốt bằng test)
 *
 * 1. `index()` phải tồn tại — preview không được chạm SP ghi.
 * 2. `store()` phải tồn tại — thực hiện.
 * 3. KHÔNG có `update()`/`destroy()` — không sửa/xoá "kết quả chuyển số dư".
 * 4. Query phải có `preview()` và `execute()` tách rời.
 * 5. Docs phải cảnh báo SP GHI.
 */
final class ProcActionsApiTest extends ApiTestCase
{
    /**
     * @return array<string, array{0:string, 1:string, 2:string, 3:string, 4:string}>
     */
    public static function procProvider(): array
    {
        // [module, kind, PascalSlug, taskId, tên SP ghi]
        return [
            'chuyển số dư TK'  => ['Gl', 'Proc', 'Gltransferglcdtk', '475', 'asGLChuyenSdTk'],
            'chuyển tồn kho'   => ['In', 'Proc', 'Intransferincdvt', '476', 'asINChuyenTonKho'],
        ];
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('procProvider')]
    public function testProcActionApiIsComplete(string $module, string $kind, string $slug, string $taskId): void
    {
        $this->assertQueryExists($module, $kind, $slug);
        $this->assertControllerConvention($module, $kind, $slug);
        $this->assertResourceExists($module, $kind, $slug);
        $this->assertApiDocExists($taskId);
        $this->assertTaskReferencesApiDoc($taskId);

        $controller = (string) file_get_contents(
            __DIR__ . '/../../../../../diepxuan/laravel-catalog/src/Http/Api/V1/'
            . "{$module}/{$kind}/{$slug}Controller.php"
        );

        // 2 buoc: GET preview + POST execute.
        self::assertStringContainsString('function index', $controller, 'phải có index() = preview (GET)');
        self::assertStringContainsString('function store', $controller, 'phải có store() = execute (POST)');

        // KHONG duoc update/destroy — khong co "ban ghi" de sua/xoa.
        foreach (['function update', 'function destroy'] as $method) {
            self::assertStringNotContainsString(
                $method,
                $controller,
                "PROC không có {$method}() — không sửa/xoá kết quả SP ghi"
            );
        }

        // Query phai tach preview() / execute().
        $query = (string) file_get_contents(
            __DIR__ . '/../../../../../diepxuan/laravel-catalog/src/Queries/'
            . "{$module}/{$kind}/{$slug}Query.php"
        );

        self::assertStringContainsString('function preview', $query);
        self::assertStringContainsString('function execute', $query);
    }

    /**
     * Tài liệu PHẢI cảnh báo SP ghi — để người sau không gọi thử.
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('procProvider')]
    public function testApiDocWarnsAboutWriteProcedure(string $module, string $kind, string $slug, string $taskId): void
    {
        $doc = (string) file_get_contents(
            __DIR__ . '/../../../../../docs/tasks/api/' . $taskId . '.md'
        );

        self::assertMatchesRegularExpression(
            '/SP GHI|SP ghi|INSERT\/UPDATE|KHÔNG gọi thử/u',
            $doc,
            'API docs của PROC phải cảnh báo SP ghi dữ liệu thật'
        );
    }
}
