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
 * Guard cho **báo cáo / danh sách chỉ đọc** (task 027/028/030/040).
 *
 * ## Nhóm này khác VchMasterDetail / RptReports ở đâu?
 *
 * - **KHÔNG** có master-detail, không `details()` / `SUB_RESOURCES`.
 * - Dữ liệu đọc bằng SP báo cáo (`asGLRptNKC03`, `asGetCOdd`) — dùng chung
 *   cho nhiều màn (CA1/CA2/CA4 đều `asGLRptNKC03`).
 * - Trả cột động → response có `columns`.
 *
 * ## Bắt buộc (chốt bằng test)
 *
 * 1. Query có `list()` + `columns()`.
 * 2. Controller có `index()`, có `columns` + `meta` trong response.
 * 3. KHÔNG có `store/update/destroy`.
 * 4. API docs tồn tại + task gốc có ref.
 * 5. Web component đối xứng tồn tại.
 */
final class ReadOnlyReportsApiTest extends ApiTestCase
{
    /**
     * @return array<string, array{0:string, 1:string, 2:string, 3:string}>
     */
    public static function readOnlyReportProvider(): array
    {
        // [module, kind, PascalSlug, taskId]
        return [
            'CA1 phiếu thu'      => ['Ca', 'Vch', 'Cavchca1', '027'],
            'CA2 phiếu chi'      => ['Ca', 'Vch', 'Cavchca2', '028'],
            'CA4 báo nợ'         => ['Ca', 'Vch', 'Cavchca4', '030'],
            'CO định mức CT'     => ['Co', 'Proc', 'Codd1181011', '040'],
            // Task 532: nhap phat sinh luy ke COLK (read-only)
            'phát sinh lũy kế COLK' => ['Co', 'Proc', 'Colk', '532'],
            // Task 504: danh muc chi phi tra truoc CoDMCPTT (read-only)
            'chi phí trả trước DMCPTT' => ['Co', 'Vch', 'Codmcptt171502', '504'],
            // Task 505: ngung phan bo chi phi tra truoc (pThoi_kh=1)
            'ngừng phân bổ CPTT' => ['Co', 'Vch', 'Congungkhcptt171508', '505'],
            // Task 529: nhap ton kho dau ky NTXT INCDFIFO (read-only)
            'tồn đầu kỳ NTXT' => ['In', 'Proc', 'Incdfifo', '529'],
            // Task 483: kết chuyển tự động (2 menu GL + CO, cùng DLL)
            'kết chuyển tự động'  => ['Gl', 'Vch', 'Glpost2glkc', '483'],
            // Task 481: tinh toan & phan bo (8 menu, sysCalcInfo)
            'tính toán FA'        => ['Fa', 'Vch', 'Facalcgia', '481'],
            'tính toán CO'        => ['Co', 'Vch', 'Cocalcgia', '481'],
            // Task 480: IN tinh gia (3 menu, sysCalcInfo)
            'tính giá IN'         => ['In', 'Vch', 'Incalcgias', '480'],
            // Task 099: thong ke cap nhat chung tu (bang LogCt)
            'thống kê cập nhật CT' => ['Si', 'Vch', 'Sirptlogct', '099'],
            // Task 004: so du dau ky cong no KH (2 module SO+PO, asARGetCDKH)
            'số dư ĐK công nợ'    => ['So', 'Proc', 'Arcdkh', '004'],
            // Task 362: quan ly nguoi dung (bang SysUserInfo)
            'quản lý người dùng'  => ['Si', 'Vch', 'Smuserinfo', '362'],
            // Task 097: sao luu du lieu (config, khong co bang)
            'sao lưu dữ liệu'     => ['Si', 'Vch', 'Sibackupdata', '097'],
            // Task 220: thong tin san pham (bang SiDmProduct)
            'thông tin sản phẩm'  => ['Si', 'Vch', 'Siinfomationproduct', '220'],
            // Task 361: ngay dau nam tai chinh (bang SiSetup)
            'ngày đầu năm TC'     => ['Si', 'Vch', 'Smffy', '361'],
            // Task 219: chuyen so lieu import/export
            'chuyển số liệu IE'   => ['Si', 'Vch', 'Siimexdata', '219'],
            // Task 221: sap xep lai so chung tu (asSiGetDmCt4ReOrderVN)
            'sắp xếp lại số CT'   => ['Si', 'Vch', 'Sireordervouchernumber', '221'],
        ];
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('readOnlyReportProvider')]
    public function testReadOnlyReportApiIsComplete(string $module, string $kind, string $slug, string $taskId): void
    {
        $this->assertQueryExists($module, $kind, $slug);
        $this->assertControllerConvention($module, $kind, $slug);
        $this->assertResourceExists($module, $kind, $slug);
        $this->assertApiDocExists($taskId);
        $this->assertTaskReferencesApiDoc($taskId);

        $query = (string) file_get_contents(
            __DIR__ . '/../../../../../diepxuan/laravel-catalog/src/Queries/'
            . "{$module}/{$kind}/{$slug}Query.php"
        );

        self::assertStringContainsString('function list', $query);
        self::assertStringContainsString(
            'function columns',
            $query,
            'Query báo cáo phải có columns() — trả cột động từ SP'
        );

        $controller = (string) file_get_contents(
            __DIR__ . '/../../../../../diepxuan/laravel-catalog/src/Http/Api/V1/'
            . "{$module}/{$kind}/{$slug}Controller.php"
        );

        self::assertStringContainsString('function index', $controller);
        self::assertStringContainsString("'columns'", $controller);
        self::assertStringContainsString("'meta'", $controller);

        // Chỉ đọc.
        foreach (['function store', 'function update', 'function destroy'] as $method) {
            self::assertStringNotContainsString(
                $method,
                $controller,
                "Báo cáo chỉ đọc không được có {$method}()"
            );
        }
    }

    /**
     * Web component đối xứng phải tồn tại.
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('readOnlyReportProvider')]
    public function testWebComponentExists(string $module, string $kind, string $slug): void
    {
        $path = __DIR__ . '/../../../../../diepxuan/laravel-catalog/src/Http/Livewire/'
            . "{$module}/{$kind}/{$slug}.php";

        self::assertFileExists($path, "Thiếu web component {$module}\\{$kind}\\{$slug}");
    }
}
