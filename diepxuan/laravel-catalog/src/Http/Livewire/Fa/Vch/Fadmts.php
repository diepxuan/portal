<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Fa\Vch;

use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 244 — FA: Danh mục tài sản cố định (FADMTS), menu 20.10.02.
 *
 * Route: `fa.vch.fadmts`.
 * SP: `asFAGetDMTS` (pMa_cty, pMa_ts, pStruct) → 1 dòng (cty 002).
 */
class Fadmts extends Component
{
    public string $search = '';

    public function render(): View
    {
        try {
            $rows = DB::connection('sqlsrv')->select(
                "EXEC asFAGetDMTS @pMa_cty=?, @pMa_ts=?, @pStruct=0",
                [(string) \CatalogService::company()->id, '']
            );
        } catch (\Throwable $e) {
            report($e);
            $rows = [];
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'ma_ts' => $item->ma_ts ?? '',
            'ten_ts' => $item->ten_ts ?? '',
            'dvt' => $item->dvt ?? '',
            'so_luong' => $item->so_luong ?? 0,
            'ma_bpsd' => $item->ma_bpsd ?? '',
            'ngay_dvsd' => isset($item->ngay_dvsd) ? substr((string) $item->ngay_dvsd, 0, 10) : '',
            'nam_sx' => $item->nam_sx ?? '',
            'tk_ts' => $item->tk_ts ?? '',
        ]);

        if ('' !== $this->search) {
            $s = mb_strtolower($this->search);
            $items = $items->filter(static fn ($it) => str_contains(mb_strtolower((string) $it->ma_ts), $s)
                || str_contains(mb_strtolower((string) $it->ten_ts), $s))->values();
        }

        return view('catalog::fa.vch.fadmts', [
            'items' => $items,
            'total' => $items->count(),
        ])->layout('catalog::layouts.app');
    }
}
