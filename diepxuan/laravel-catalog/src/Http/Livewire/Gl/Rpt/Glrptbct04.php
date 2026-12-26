<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsGLRptBCT04;
use Illuminate\Contracts\View\View;

/**
 * Tờ khai thuế thu nhập doanh nghiệp tạm tính (GLRptBCT04, menu 02.40.14).
 *
 * Giao diện SimbaERP (ảnh `glrptbct04-to-khai-thue-tndn-tam-tinh-loc.webp`):
 *   Mẫu báo cáo `1. Tờ khai thuế thu nhập doanh nghiệp tạm tính`
 *   | Tiêu đề `TỜ KHAI THUẾ THU NHẬP DOANH NGHIỆP TẠM TÍNH`
 *   | Kỳ báo cáo (tháng 12 + 01/12–31/12/2026) | nút `Thực hiện` + `KB Công thức`.
 *
 * SP `asGLRptBCT04` — **4 tham số**: `@pMa_Cty, @pNgay1, @pNgay2, @pMau`.
 *
 * ⚠️ BUG ĐÃ SỬA (2026-12-26):
 *   - `pNgay1`/`pNgay2` để `null` → SP **SQL ERROR**:
 *     *"Cannot insert the value NULL into column 'ngay1', table
 *     'diepxuan.dbo....' column does not allow nulls"* (SP INSERT vào bảng tạm
 *     `curstemp` có cột NOT NULL) — KHÔNG phải "0 dòng".
 *   - thiếu Mẫu báo cáo / Tiêu đề / timer
 *   - `pMau=''` → 0 dòng (phải `'01'` theo `sysReportInfo`)
 *
 * Dữ liệu thật (cty 001, kỳ 2026-12): `pMau='01'` → **28 dòng / 12 cột**.
 */
class Glrptbct04 extends AbstractReport
{
    public string $pNgay1 = '';

    public string $pNgay2 = '';

    /** Mẫu báo cáo — sysReportInfo.ma_mau (`'01'`). */
    public string $pMau = '01';

    /** Tiêu đề báo cáo — theo ảnh SimbaERP. */
    public string $pTieu_de = 'TỜ KHAI THUẾ THU NHẬP DOANH NGHIỆP TẠM TÍNH';

    protected function spClass(): string
    {
        return AsGLRptBCT04::class;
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
        return view('catalog::gl.rpt.glrptbct04', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
