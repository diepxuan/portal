<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Co\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsCORptGt03;
use Illuminate\Contracts\View\View;

/**
 * CORptGt03 (5 tham so) — Bao cao gia thanh.
 */
class Corptgt03182502 extends AbstractReport
{
    public ?string $pNgay1 = null;

    public ?string $pNgay2 = null;

    public ?string $pMa_SPCT = null;

    /** Tài khoản 154 (txtTk — SP param @pTk154). */
    public string $pTk154 = '';

    /** Mẫu báo cáo (cboMau_bc). */
    public string $pMau = '';

    /** Tiêu đề (txtTieu_De). */
    public string $pTieu_de = 'Bảng giá thành công trình';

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
        return AsCORptGt03::class;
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
        ];
    }

    public function render(): View
    {
        return view('catalog::co.rpt.corptgt03182502', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
