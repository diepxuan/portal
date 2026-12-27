<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Vch;

use Diepxuan\Simba\StoredProcedures\AsGLGetNB;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 518 — GL: Chứng từ ngoại bảng (GLNB), menu 02.10.17
 * (type=1, active=1).
 *
 * Route: `gl.vch.glnb`.
 *
 * 🔑 Nguồn binding: `sysDAOInfo` table `GLNB` → get_sp **`asGLGetNB`**
 * (**3 tham số** `@pMa_cty, @pStt_rec, @pStruct`).
 *
 * Bảng `GlNb` (17 cột): ma_cty, ma_ct, stt_rec, so_ct, ngay_ct, ma_nt, ty_gia,
 * tk, dien_giai, ps_co, ps_co_nt, ps_no, ps_no_nt, luser, ldate, cuser, cdate
 * → cty 001: **0 dòng**.
 *
 * Form gốc: `frmGLNB` (frmDMView) + `frmGLNBEdit`.
 * SP khác (sysDAOInfo): `asGLInsNB`, `asGLUpdNB`, `asGLDelNB`.
 */
class Glnb extends Component
{
    public string $pSearch = '';

    public ?string $errorMessage = null;

    public function render(): View
    {
        try {
            $rows = AsGLGetNB::call([
                'pMa_cty' => (string) \CatalogService::company()->id,
                'pStt_rec' => '',
                'pStruct' => '0',
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được chứng từ ngoại bảng: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'stt_rec' => $item->stt_rec ?? '',
            'so_ct' => $item->so_ct ?? '',
            'ngay_ct' => $item->ngay_ct ?? null,
            'ma_nt' => $item->ma_nt ?? '',
            'ty_gia' => $item->ty_gia ?? 0,
            'tk' => $item->tk ?? '',
            'dien_giai' => $item->dien_giai ?? '',
            'ps_no' => $item->ps_no ?? 0,
            'ps_no_nt' => $item->ps_no_nt ?? 0,
            'ps_co' => $item->ps_co ?? 0,
            'ps_co_nt' => $item->ps_co_nt ?? 0,
        ]);

        if ('' !== $this->pSearch) {
            $s = mb_strtolower($this->pSearch);
            $items = $items->filter(static fn ($it) => str_contains(mb_strtolower((string) $it->so_ct), $s)
                || str_contains(mb_strtolower((string) $it->tk), $s)
                || str_contains(mb_strtolower((string) $it->dien_giai), $s))->values();
        }

        return view('catalog::gl.vch.glnb', [
            'items' => $items,
            'total' => $items->count(),
        ])->layout('catalog::layouts.app');
    }
}
