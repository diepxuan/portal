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
 * Base class cho **unit test API thuần logic** — chạy được cả trên CI.
 *
 * ## Vì sao cần 2 tầng test
 *
 * API Portal gọi Stored Procedure của **SQL Server** thật. Môi trường CI là
 * `ubuntu-latest` (GitHub-hosted) nên **không thể**:
 * - kết nối SQL Server nội bộ (`sql.diepxuan.corp`),
 * - gọi HTTP tới `portal.diepxuan.corp` (10.0.0.113 — mạng nội bộ).
 *
 * Vì vậy tách làm 2 tầng:
 *
 * | Tầng | File | Chạy ở đâu | Cần gì |
 * |---|---|---|---|
 * | Unit thuần logic | `tests/Unit/Packages/Catalog/Api/**` | **CI + local** | Không DB, không HTTP |
 * | HTTP script | `scripts/test-api.php` | Local / server thật | SQL Server + HTTP |
 *
 * Lớp này là nền cho **tầng 1** — KHÔNG chạm DB, KHÔNG gọi HTTP, KHÔNG boot
 * Laravel app. Nhờ vậy CI luôn chạy nhanh và xanh.
 *
 * Xem `docs/api/README.md` §"Kiểm thử API".
 */
abstract class ApiTestCase extends TestCase
{
    /**
     * Khẳng định một endpoint có trong bảng route của package.
     *
     * KHÔNG boot app — quét file `routes/api.php` để tìm route name, giống cách
     * test `MaCtyKeyTypeTest`/`CompanyCodeTest` đang làm (source-scanning guard).
     *
     * @param string $routeName Tên route, vd `api.v1.so.dict.ardmkh`
     */
    protected function assertRouteRegistered(string $routeName): void
    {
        $source = (string) file_get_contents(
            __DIR__ . '/../../../../../diepxuan/laravel-catalog/routes/api.php'
        );

        self::assertStringContainsString(
            $routeName,
            $source,
            "Route `{$routeName}` phải được đăng ký trong routes/api.php"
        );
    }

    /**
     * Log `[api]` cho task phải tồn tại trong `docs/tasks/api/{id}.md`.
     *
     * Task Manager đọc file này để gắn tag `[api]` màu xanh — thiếu file là
     * task không được đánh dấu đã có API (xem `docs/tasks/api/_index.md`).
     */
    protected function assertApiDocExists(string $id): void
    {
        $path = __DIR__ . '/../../../../../docs/tasks/api/' . $id . '.md';

        self::assertFileExists($path, "Thiếu API docs `docs/tasks/api/{$id}.md`");

        $content = (string) file_get_contents($path);

        self::assertStringContainsString(
            'GET',
            $content,
            'API docs phải liệt kê endpoint GET'
        );
    }

    /**
     * Task gốc phải trỏ tới API docs: `**API docs:** api/{id}.md`.
     */
    protected function assertTaskReferencesApiDoc(string $id): void
    {
        $found = false;

        $candidates = glob(
            __DIR__ . '/../../../../../docs/tasks/{,phase 1/}' . $id . '-*.md',
            GLOB_BRACE
        ) ?: [];

        foreach ($candidates as $file) {
            $content = (string) file_get_contents($file);

            if (str_contains($content, '**API docs:**')) {
                $found = true;
                break;
            }
        }

        self::assertTrue(
            $found,
            "Task {$id} phải có dòng `**API docs:** api/{$id}.md` để Task Manager gắn tag [api]"
        );
    }

    /**
     * Controller phải nằm ĐÚNG convention đối xứng web ↔ API.
     *
     * Convention (PROJECT_CONVENTIONS §12):
     *   web: Http/Livewire/{Module}/{Kind}/{PascalSlug}.php
     *   API: Http/Api/V1/{Module}/{Kind}/{PascalSlug}Controller.php
     */
    protected function assertControllerConvention(string $module, string $kind, string $pascalSlug): void
    {
        $path = __DIR__ . '/../../../../../diepxuan/laravel-catalog/src/Http/Api/V1/'
            . "{$module}/{$kind}/{$pascalSlug}Controller.php";

        self::assertFileExists(
            $path,
            "Controller phải đặt theo convention: Api/V1/{$module}/{$kind}/{$pascalSlug}Controller.php"
        );
    }

    /**
     * Query dùng chung phải tồn tại — web và API gọi CÙNG một Query.
     */
    protected function assertQueryExists(string $module, string $kind, string $pascalSlug): void
    {
        $path = __DIR__ . '/../../../../../diepxuan/laravel-catalog/src/Queries/'
            . "{$module}/{$kind}/{$pascalSlug}Query.php";

        self::assertFileExists(
            $path,
            "Query phải đặt theo convention: Queries/{$module}/{$kind}/{$pascalSlug}Query.php"
        );
    }

    /**
     * Resource (hop dong JSON) phải tồn tại.
     */
    protected function assertResourceExists(string $module, string $kind, string $pascalSlug): void
    {
        $path = __DIR__ . '/../../../../../diepxuan/laravel-catalog/src/Http/Resources/V1/'
            . "{$module}/{$kind}/{$pascalSlug}Resource.php";

        self::assertFileExists(
            $path,
            "Resource phải đặt theo convention: Http/Resources/V1/{$module}/{$kind}/{$pascalSlug}Resource.php"
        );
    }

    /**
     * Controller phải có đủ 5 method CRUD.
     *
     * Đọc source thay vì reflection vì file controller trong package không được
     * autoload khi chạy test thuần (tránh boot app).
     */
    protected function assertCrudMethods(string $module, string $kind, string $pascalSlug): void
    {
        $path = __DIR__ . '/../../../../../diepxuan/laravel-catalog/src/Http/Api/V1/'
            . "{$module}/{$kind}/{$pascalSlug}Controller.php";

        $source = (string) file_get_contents($path);

        // Controller có thể KẾ THỪA toàn bộ CRUD từ controller khác — vd
        // `Po\Dict\ArdmkhController` (module AP) và `Ca\Dict\ArdmkhController`
        // (module CA) kế thừa `So\Dict\ArdmkhController` (module AR), chỉ
        // override `module()`. Nghĩa là source không cần chứa 5 method CRUD.
        //
        // Nhận diện: file KHÔNG có method riêng nào nhưng có `extends`.
        if (preg_match('/\bextends\s+\S+/', $source) && !str_contains($source, 'function index')) {
            self::assertStringContainsString(
                'function module',
                $source,
                "Controller `{$pascalSlug}` kế thừa CRUD nhưng phải override `module()`"
            );

            return;
        }

        foreach (['function index', 'function show', 'function store', 'function update', 'function destroy'] as $method) {
            self::assertStringContainsString(
                $method,
                $source,
                "Controller `{$pascalSlug}` thiếu method `{$method}()`"
            );
        }
    }

    /**
     * Resource phải có đủ field chính — hợp đồng JSON cho app.
     *
     * @param array<int, string> $fields
     */
    protected function assertResourceFields(string $module, string $kind, string $pascalSlug, array $fields): void
    {
        $path = __DIR__ . '/../../../../../diepxuan/laravel-catalog/src/Http/Resources/V1/'
            . "{$module}/{$kind}/{$pascalSlug}Resource.php";

        // Resource dùng chung giữa module (vd `ArDmKh` một bảng cho cả AR/AP/CA)
        // -> fallback sang bản của `So`.
        if (!is_file($path) && 'So' !== $module) {
            $path = __DIR__ . '/../../../../../diepxuan/laravel-catalog/src/Http/Resources/V1/'
                . "So/{$kind}/{$pascalSlug}Resource.php";
        }

        $source = (string) file_get_contents($path);

        foreach ($fields as $field) {
            self::assertStringContainsString(
                "'{$field}'",
                $source,
                "Resource `{$pascalSlug}` thiếu field `{$field}`"
            );
        }
    }
}
