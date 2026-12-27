<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Co\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsCORptGt01;
use Illuminate\Contracts\View\View;

/**
 * Task 521 — CO: Thẻ giá thành (CORptGt01), menu 18.20.02.
 *
 * SP `asCORptGt01` — **6 tham số**: `@pMa_cty, @pNgay1, @pNgay2, @pMa_spct,
 * @pTk154, @pCt_vt` → 6 dòng (cty 001, năm 2026).
 *
 * 🔑 RÀ SOÁT ẢNH `corptgt01-the-gia-thanh-loc.webp` + form gốc `frmCORptGt01.cs`:
 *   1. **Thiếu Mẫu báo cáo** + **Tiêu đề** ("THẾ GIÁ THÀNH") — form gốc có
 *      `cboMau_bc` + `txtTieu_De`.
 *   2. **Kỳ báo cáo** = combobox (Cả năm / tháng) + 2 ngày; nhãn tiếng Việt.
 *   3. **Tài khoản** = `txtTk` default **154** → **`pTk154`** (SP param),
 *      KHÔNG phải `pTk` (property chết — view có `wire:model="pTk"` nhưng
 *      component không có property).
 *   4. **Chi tiết theo VT** = checkbox `chkCt_vt.Checked` → boolean, view trước
 *      để **textbox** → sai kiểu.
 *   5. `LoadData()` = (CompanyID, txtNgay1, txtNgay2, txtMA_SPCT, txtTk,
 *      chkCt_vt.Checked) → **(pMa_cty, pNgay1, pNgay2, pMa_SPCT, pTk154, pCt_vt)**.
 */
class Corptgt01 extends AbstractReport
{
    public ?string $pNgay1 = null;

    public ?string $pNgay2 = null;

    public ?string $pMa_SPCT = null;

    /** Tài khoản 154 (txtTk — SP param @pTk154). */
    public string $pTk154 = '';

    /** Chi tiết theo vật tư (chkCt_vt.Checked). */
    public bool $pCt_vt = false;

    /** Mẫu báo cáo (cboMau_bc). */
    public string $pMau = '';

    /** Tiêu đề (txtTieu_De). */
    public string $pTieu_de = 'THẾ GIÁ THÀNH';

    protected function initialiseFilters(): void
    {
        $this->pNgay1 ??= now()->startOfYear()->toDateString();
        $this->pNgay2 ??= now()->endOfYear()->toDateString();
        if ('' === trim($this->pTk154)) {
            $this->pTk154 = '154';
        }
    }

    protected function spClass(): string
    {
        return AsCORptGt01::class;
    }

    /**
     * @return array<string,mixed>
     */
    public function procedurePayload(): array
    {
        return [
            'pMa_cty' => (string) \CatalogService::company()->id,
            'pNgay1' => $this->pNgay1,
            'pNgay2' => $this->pNgay2,
            'pMa_SPCT' => $this->pMa_SPCT,
            'pTk154' => trim($this->pTk154),
            'pCt_vt' => (int) $this->pCt_vt,
        ];
    }

    public function render(): View
    {
        return view('catalog::co.rpt.corptgt01', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
