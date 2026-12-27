<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Fa\Vch;

use Diepxuan\Simba\StoredProcedures\AsFAGetDTSD;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 512 — FA: Thay đổi nguyên giá tài sản (FADGTS), menu 20.10.05
 * (type=1, active=1).
 *
 * Route: `fa.vch.fadgts`.
 *
 * SP đọc: `asFAGetDTSD` (**1 tham số** `@pMa_cty`) →
 * `SELECT b.ma_cty, b.ma_ts, b.ngay, b.loai_dt, b.is_dmts, b.ma_bpsd, b.ma_spct,
 *  b.ma_phi, b.tk_ts, b.tk_kh, b.tk_cp, b.cdate, b.cuser, b.ldate, b.luser
 *  FROM fadtsd AS b WHERE b.ma_cty = @pMa_cty AND b.is_dmts = 0`
 * → cty 001: **0 dòng** (`FaDtsd` 6 dòng toàn cty 002 + `is_dmts=1`).
 *
 * Form gốc: `frmFADGTS` (frmDMComplexView) + `frmFADGTSEdit`; SP khác từ DLL:
 * `asFaGetDmTs` (3), `asFAGetDmLDTG` (3), `asFaCheckDgtsSauGiamTS` (4).
 */
class Fadgts extends Component
{
    public string $pMa_ts = '';

    public ?string $errorMessage = null;

    public function render(): View
    {
        try {
            $rows = AsFAGetDTSD::call([
                'pMa_cty' => (string) \CatalogService::company()->id,
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được danh sách thay đổi nguyên giá: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'ma_ts' => $item->ma_ts ?? '',
            'ngay' => $item->ngay ?? null,
            'loai_dt' => $item->loai_dt ?? '',
            'is_dmts' => $item->is_dmts ?? '',
            'ma_bpsd' => $item->ma_bpsd ?? '',
            'ma_spct' => $item->ma_spct ?? '',
            'ma_phi' => $item->ma_phi ?? '',
            'tk_ts' => $item->tk_ts ?? '',
            'tk_kh' => $item->tk_kh ?? '',
            'tk_cp' => $item->tk_cp ?? '',
            'cdate' => $item->cdate ?? null,
            'cuser' => $item->cuser ?? '',
            'ldate' => $item->ldate ?? null,
            'luser' => $item->luser ?? '',
        ]);

        if ('' !== $this->pMa_ts) {
            $s = mb_strtolower($this->pMa_ts);
            $items = $items->filter(static fn ($it) => str_contains(mb_strtolower((string) $it->ma_ts), $s))->values();
        }

        return view('catalog::fa.vch.fadgts', [
            'items' => $items,
            'total' => $items->count(),
        ])->layout('catalog::layouts.app');
    }
}
