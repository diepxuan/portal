<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Rpt;

use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 256 — GL: Khai báo cách đánh chứng từ ghi sổ (GlDmCtgs), menu 02.20.02.
 *
 * SP: `asGLGetDMCTGS` (pMa_cty, pMa_ct) → 26 dòng (cty 001).
 * Bảng: `GlDmCtgs` (52 dòng).
 *
 * LƯU Ý: kind = rpt (menu type=4) nhưng đây là danh mục — route
 * `gl.rpt.gldmctgs` theo metadata.
 */
class Gldmctgs extends Component
{
    public string $search = '';

    public function render(): View
    {
        $rows = DB::connection('sqlsrv')->select(
            "EXEC asGLGetDMCTGS @pMa_cty=?, @pMa_ct=?",
            [(string) \CatalogService::company()->id, '']
        );

        $items = collect($rows)->map(static fn ($item) => (object) [
            'ma_ct' => $item->ma_ct ?? '',
            'ten_ctgs' => $item->ten_ctgs ?? '',
            'so_hieu' => $item->so_hieu ?? '',
            'ngay' => $item->ngay ?? '',
            'stt' => $item->stt ?? '',
            'ksd' => (bool) ($item->ksd ?? false),
        ]);

        if ('' !== $this->search) {
            $s = mb_strtolower($this->search);
            $items = $items->filter(static fn ($it) => str_contains(mb_strtolower((string) $it->ma_ct), $s)
                || str_contains(mb_strtolower((string) $it->ten_ctgs), $s))->values();
        }

        return view('catalog::gl.rpt.gldmctgs', [
            'items' => $items,
            'total' => $items->count(),
        ])->layout('catalog::layouts.app');
    }
}
