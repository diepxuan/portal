<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Fa\Vch;

use Diepxuan\Simba\StoredProcedures\AsFAGetDTSD;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 516 — FA: Điều chuyển tài sản (FAChuyenTS), menu 20.10.17
 * (type=1, active=1).
 *
 * Route: `fa.vch.fachuyents201017` (**suffix menuid** — vì 2 menu
 * 20.10.08 + 20.10.17 cùng DLL `FAChuyenTS` → metadata gắn suffix menuid).
 *
 * 🔑 Nguồn binding: `sysDictionaryComplexInfo` (code_name `FAChuyenTS`,
 * menuid `20.10.08`) → `table_name = FADTSD`, `dllname = FAChuyenTS`
 * → get_sp **`asFAGetDTSD`** (**1 tham số** `@pMa_cty`).
 *
 * SP trả: `ma_cty, ma_ts, ngay, loai_dt, is_dmts, ma_bpsd, ma_spct, ma_phi,
 * tk_ts, tk_kh, tk_cp, cdate, cuser, ldate, luser` từ `fadtsd`
 * WHERE `ma_cty = @pMa_cty AND is_dmts = 0`
 * → cty 001: **0 dòng** (`FaDtsd` 6 dòng toàn cty 002 + `is_dmts=1`).
 *
 * Form gốc: `frmFAChuyenTS` (frmDMComplexView) + `frmFAChuyenTSEdit`.
 */
class Fachuyents201017 extends Component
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
            $this->errorMessage = 'Không tải được danh sách điều chuyển tài sản: '.$e->getMessage();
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
            $items = $items->filter(static fn ($it) => str_contains(mb_strtolower((string) $it->ma_ts), $s)
                || str_contains(mb_strtolower((string) $it->loai_dt), $s))->values();
        }

        return view('catalog::fa.vch.fachuyents201017', [
            'items' => $items,
            'total' => $items->count(),
        ])->layout('catalog::layouts.app');
    }
}
