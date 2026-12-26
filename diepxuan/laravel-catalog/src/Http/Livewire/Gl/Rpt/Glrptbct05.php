<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsGLRptBCT05;
use Illuminate\Contracts\View\View;

/**
 * Tờ khai quyết toán thuế thu nhập doanh nghiệp (GLRptBCT05, menu 02.40.15).
 *
 * Giao diện SimbaERP (ảnh `glrptbct05-to-khai-quyet-toan-thue-tndn-loc.webp`):
 *   Mẫu báo cáo `1. Tờ khai quyết toán thuế thu nhập doanh nghiệp`
 *   | Tiêu đề `TỜ KHAI QUYẾT TOÁN THUẾ THU NHẬP DOANH NGHIỆP`
 *   | Kỳ báo cáo (tháng 12 + 01/12–31/12/2026) | nút `Thực hiện` + `KB Công thức`.
 *
 * SP `asGLRptBCT05` — **4 tham số**: `@pMa_Cty, @pNgay1, @pNgay2, @pMau CHAR(3)='01'`.
 *
 * 🔑 `@pMau` phải là **CHUỖI `'01'`** (CHAR(3)) — KHÔNG phải số.
 *
 * ⚠️ BUG ĐÃ SỬA (2026-12-26):
 *   - `pMau` kiểu **`int = 0`** (sai) → SP trả **0 dòng** (kể cả `1`)
 *   - `pNgay1`/`pNgay2` để `null` → SP **SQL ERROR**:
 *     *"Cannot insert the value NULL into column 'ngay1', table
 *     'diepxuan.dbo.TaTndn03_...'"* — bảng tạm `TaTndn03` có cột `ngay1` NOT NULL
 *   - `pMau = '01'` + kỳ 2026 → **44 dòng / 12 cột**
 *   - thiếu Mẫu báo cáo / Tiêu đề / timer
 *
 * Bảng SP dùng: `tatndn03` (88 dòng), `glct` (812.042), `tatndn03_dc` (0),
 * `curchitieutong`/`curstemp` (bảng tạm tạo trong SP).
 */
class Glrptbct05 extends AbstractReport
{
    public string $pNgay1 = '';

    public string $pNgay2 = '';

    /** Mẫu báo cáo — CHAR(3), giá trị `'01'` (sysReportInfo.ma_mau). */
    public string $pMau = '01';

    /** Tiêu đề báo cáo — theo ảnh SimbaERP. */
    public string $pTieu_de = 'TỜ KHAI QUYẾT TOÁN THUẾ THU NHẬP DOANH NGHIỆP';

    protected function spClass(): string
    {
        return AsGLRptBCT05::class;
    }

    /**
     * @return array<string,mixed>
     */
    public function procedurePayload(): array
    {
        return [
            'pMa_Cty' => (string) \CatalogService::company()->id,
            'pNgay1' => $this->pNgay1,
            'pNgay2' => $this->pNgay2,
            'pMau' => trim($this->pMau),
        ];
    }

    public function mount(?string $module = null, ?string $kind = null, ?string $slug = null): void
    {
        parent::mount($module, $kind, $slug);

        $this->syncTimer();
    }

    /**
     * Dong bo ky bao cao tu bo chon ky (component.timer).
     */
    private function syncTimer(): void
    {
        $timer = \CatalogService::timer();

        $this->pNgay1 = (string) ($timer['from'] ?? now()->startOfMonth()->toDateString());
        $this->pNgay2 = (string) ($timer['to'] ?? now()->toDateString());
    }

    public function render(): View
    {
        return view('catalog::gl.rpt.glrptbct05', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
