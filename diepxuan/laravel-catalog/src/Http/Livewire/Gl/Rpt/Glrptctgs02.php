<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsGLRptCTGS02;
use Illuminate\Contracts\View\View;

/**
 * Chứng từ ghi sổ (GLRptCTGS02, menu 02.20.14).
 *
 * Giao diện SimbaERP (ảnh `glrptctgs02-chung-tu-ghi-so-loc.webp` + form gốc
 * `frmGLRptCTGS02.cs`):
 *   Mẫu báo cáo `1. Chứng từ ghi sổ` | Tiêu đề `CHỨNG TỪ GHI SỔ`
 *   | Kỳ báo cáo (tháng 12 + 01/12–31/12/2026)
 *   | **Chứng từ từ số → đến số** | **Mã ngoại tệ** + radio VND/Ngoại tệ.
 *
 * SP `asGLRptCTGS02` — **5 tham số**: `@pMa_cty, @pNgay_ct1, @pNgay_ct2,
 * @pCtu1, @pCtu2` (form gốc `LoadData()` gửi 6 vì có `txtMa_Nt`, nhưng SP
 * **không có** `@pMa_Nt` — bị comment `--@pMa_Nt nvarchar(3)`).
 *
 * ⚠️ 3 BUG ĐÃ SỬA (2026-12-27):
 *   - Wrapper `AsGLRptCTGS02` **thiếu `pCtu2`** → SQL Server lỗi
 *     *"expects parameter '@pCtu2'"*; đã thêm.
 *   - Component **thiếu property `$pCtu2`** (filter vẫn bind `wire:model="pCtu2"`
 *     — vì asset "đến số" không đến SP) → thêm property + payload.
 *   - `pNgay_ct1/pNgay_ct2/pCtu1` `?string = null` → `string = ''` + timer.
 *   - Thiếu Mẫu báo cáo / Tiêu đề / timer / Mã ngoại tệ.
 *
 * Dữ liệu thật: SP đọc `glct` + `glctgs` (bảng `glctgs` **0 dòng**) → **0 dòng**
 * với mọi kỳ 2026 (đúng dữ liệu, KHÔNG phải lỗi).
 * `pMa_Nt` là UI-only (SP không có tham số) — ảnh có nhưng không truyền.
 */
class Glrptctgs02 extends AbstractReport
{
    public string $pNgay_ct1 = '';

    public string $pNgay_ct2 = '';

    public string $pCtu1 = '';

    /** Chứng từ đến số — form gốc `txtDen_so`; BUG cũ: thiếu property. */
    public string $pCtu2 = '';



    /** Mẫu báo cáo (sysReportInfo.ma_mau). */
    public ?string $pMau = '01';

    /** Tiêu đề báo cáo — theo ảnh SimbaERP. */
    public string $pTieu_de = 'CHỨNG TỪ GHI SỔ';

    protected function spClass(): string
    {
        return AsGLRptCTGS02::class;
    }

    /**
     * @return array<string,mixed>
     */
    public function procedurePayload(): array
    {
        return [
            'pMa_cty' => (string) \CatalogService::company()->id,
            'pNgay_ct1' => $this->pNgay_ct1,
            'pNgay_ct2' => $this->pNgay_ct2,
            'pCtu1' => trim($this->pCtu1),
            'pCtu2' => trim($this->pCtu2),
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

        $this->pNgay_ct1 = (string) ($timer['from'] ?? now()->startOfMonth()->toDateString());
        $this->pNgay_ct2 = (string) ($timer['to'] ?? now()->toDateString());
    }

    public function render(): View
    {
        return view('catalog::gl.rpt.glrptctgs02', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
