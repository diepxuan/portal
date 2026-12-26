<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Ca\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsCARptTMNH06;
use Illuminate\Contracts\View\View;

/**
 * Sổ chi tiết tiền vay (CARptTMNH06, menu 04.20.08).
 *
 * Giao diện SimbaERP (ảnh `carpttmnh06-so-chi-tiet-tien-vay-loc.webp` + form gốc
 * `frmCARptTMNH06.cs`):
 *   Mẫu báo cáo `1. Sổ chi tiết tiền vay` | Tiêu đề `SỔ CHI TIẾT TIỀN VAY`
 *   | Kỳ báo cáo (tháng 1 + 01/01–31/01/2026) | **Tài khoản**
 *   | **Mã ngoại tệ** + radio VND/Ngoại tệ.
 *
 * SP `asCARptTMNH06` — **6 tham số**: `@pMa_cty, @pNgay_ct1, @pNgay_ct2, @pTk,
 * @pMa_Ku, @pMa_Nt` = `LoadData()` (CompanyID, `txtNgay1`, `txtNgay2`,
 * `txtMa_TK`, `txtMa_ku`, `txtMa_Nt`).
 *
 * ⚠️ BUG ĐÃ SỬA (2026-12-26):
 *   - `pNgay1`/`pNgay2` để `null` → SP **SQL ERROR**:
 *     *"Cannot insert the value NULL into column 'ngay_ct', table 'tempdb.dbo....'"*
 *     (bảng tạm có cột `ngay_ct` NOT NULL)
 *   - thiếu Mẫu báo cáo / Tiêu đề / timer
 *   - 5 label thô
 *
 * Dữ liệu thật (cty 001, kỳ 2026-01): `pTk=''` → **5245 dòng**; `pTk='111'` →
 * **544 dòng / 28 cột** → cần cap 300.
 */
class Carpttmnh06 extends AbstractReport
{
    public string $pTk = '';

    public string $pNgay1 = '';

    public string $pNgay2 = '';

    /** Mã khế ước — form gốc `txtMa_ku`. */
    public string $pMa_Ku = '';

    public string $pMa_Nt = 'VND';

    /** Mẫu báo cáo (sysReportInfo.ma_mau). */
    public ?string $pMau = '01';

    /** Tiêu đề báo cáo — theo ảnh SimbaERP. */
    public string $pTieu_de = 'SỔ CHI TIẾT TIỀN VAY';

    /** Radio chọn loại tiền: 'VND' hoặc 'NT'. */
    public string $pLoaiNt = 'VND';

    protected function spClass(): string
    {
        return AsCARptTMNH06::class;
    }

    /**
     * @return array<string,mixed>
     */
    public function procedurePayload(): array
    {
        return [
            'pMa_cty' => (string) \CatalogService::company()->id,
            'pNgay_ct1' => $this->pNgay1,
            'pNgay_ct2' => $this->pNgay2,
            'pTk' => trim($this->pTk),
            'pMa_Ku' => trim($this->pMa_Ku),
            'pMa_Nt' => trim($this->pMa_Nt),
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

    public function updatedPLoaiNt(string $value): void
    {
        if ('VND' === $value) {
            $this->pMa_Nt = 'VND';
        } elseif ('VND' === $this->pMa_Nt) {
            $this->pMa_Nt = '';
        }
    }

    /**
     * SP tra 5245 dong (pTk='') -> gioi han 300 dong cho UI.
     */
    public function submit(): void
    {
        parent::submit();

        if (count($this->rows) > 300) {
            $this->rows = array_slice($this->rows, 0, 300);
        }
    }

    public function render(): View
    {
        return view('catalog::ca.rpt.carpttmnh06', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
