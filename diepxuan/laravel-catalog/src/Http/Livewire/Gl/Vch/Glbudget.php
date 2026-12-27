<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Vch;

use Diepxuan\Simba\StoredProcedures\AsGLGetBudget;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 519 — GL: Khai báo kế hoạch ngân sách (GLBudget), menu 02.10.24
 * (type=1, active=1).
 *
 * Route: `gl.vch.glbudget`.
 *
 * 🔑 Nguồn binding: `sysDAOInfo` table `GLBUDGET` → get_sp **`asGLGetBudget`**
 * (**9 tham số** `@pMa_cty, @pNam, @pStt_rec, @pMa_tk, @pMa_tk_du, @pMa_bp,
 *  @pMa_phi, @pMa_spct, @pTtps_no_co`).
 *
 * SP trả (từ definition): stt_rec, ma_cty, nam, tk, ttps_no_co, ten_tk, tk_du,
 * ten_tk_du, ma_bp, ten_bp, ma_phi, ten_phi, ma_spct, ten_spct, t1..t12,
 * cuser, cdate, luser, ldate (`from glbudget g left join gldmtk ...`).
 * → cty 001, năm 2026: **0 dòng** (`GlBudget` = 0 dòng).
 *
 * Form gốc: `frmGLBudget` (frmDMView).
 * SP khác (sysDAOInfo): `asGLInsBudget`, `asGLUpdBudget`, `asGLDelBudget`.
 */
class Glbudget extends Component
{
    public ?int $pNam = null;

    public string $pMa_tk = '';

    public ?string $errorMessage = null;

    public function mount(): void
    {
        $this->pNam ??= (int) now()->year;
    }

    public function render(): View
    {
        try {
            $rows = AsGLGetBudget::call([
                'pMa_cty' => (string) \CatalogService::company()->id,
                'pNam' => (int) $this->pNam,
                'pStt_rec' => null,
                'pMa_tk' => '' !== $this->pMa_tk ? $this->pMa_tk : null,
                'pMa_tk_du' => null,
                'pMa_bp' => null,
                'pMa_phi' => null,
                'pMa_spct' => null,
                'pTtps_no_co' => null,
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được kế hoạch ngân sách: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'stt_rec' => $item->stt_rec ?? '',
            'nam' => $item->nam ?? 0,
            'tk' => $item->tk ?? '',
            'ten_tk' => $item->ten_tk ?? '',
            'ttps_no_co' => $item->ttps_no_co ?? '',
            'tk_du' => $item->tk_du ?? '',
            'ten_tk_du' => $item->ten_tk_du ?? '',
            'ma_bp' => $item->ma_bp ?? '',
            'ten_bp' => $item->ten_bp ?? '',
            'ma_phi' => $item->ma_phi ?? '',
            'ten_phi' => $item->ten_phi ?? '',
            'ma_spct' => $item->ma_spct ?? '',
            'ten_spct' => $item->ten_spct ?? '',
            't1' => $item->t1 ?? 0,
            't2' => $item->t2 ?? 0,
            't3' => $item->t3 ?? 0,
            't4' => $item->t4 ?? 0,
            't5' => $item->t5 ?? 0,
            't6' => $item->t6 ?? 0,
            't7' => $item->t7 ?? 0,
            't8' => $item->t8 ?? 0,
            't9' => $item->t9 ?? 0,
            't10' => $item->t10 ?? 0,
            't11' => $item->t11 ?? 0,
            't12' => $item->t12 ?? 0,
            'tong' => (float) ($item->t1 ?? 0) + ($item->t2 ?? 0) + ($item->t3 ?? 0)
                + ($item->t4 ?? 0) + ($item->t5 ?? 0) + ($item->t6 ?? 0)
                + ($item->t7 ?? 0) + ($item->t8 ?? 0) + ($item->t9 ?? 0)
                + ($item->t10 ?? 0) + ($item->t11 ?? 0) + ($item->t12 ?? 0),
        ]);

        if ('' !== $this->pMa_tk) {
            $s = mb_strtolower($this->pMa_tk);
            $items = $items->filter(static fn ($it) => str_contains(mb_strtolower((string) $it->tk), $s)
                || str_contains(mb_strtolower((string) $it->ten_tk), $s))->values();
        }

        return view('catalog::gl.vch.glbudget', [
            'items' => $items,
            'total' => $items->count(),
        ])->layout('catalog::layouts.app');
    }
}
