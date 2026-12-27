<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Fa\Vch;

use Diepxuan\Simba\StoredProcedures\AsFAGetGiamTS;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 510 — FA: Giảm tài sản (FAGiamTS), menu 20.10.11 (type=1, active=1).
 *
 * Route: `fa.vch.fagiamts`.
 *
 * SP đọc: `asFAGetGiamTS` (**2 tham số** `@pMa_cty, @pMa_ts`) →
 * `Select ma_cty, ma_ts, ten_ts, dvt, ngay_bdkh, st_kh, so_ct_giam, ngay_ct_giam,
 *  so_luong, ngay_tang, ma_giam_ts, ngay_giam, ngay_gt_cl, ngay_bdkh, t_ng_gia,
 *  luser from FadmTs where ... and ma_giam_ts <> ''`
 * → cty 001: **0 dòng** (FaDmTs = 1 dòng nhưng chưa có giảm TS).
 *
 * Form gốc: `frmFAGiamTS` (frmDMComplexView). SP CRUD: `asFAUpdGiamTS`,
 * `asFADelGiamTS`, `asFAChkGiamTs`, `asFaCheckDgtsSauGiamTS` (chưa port).
 */
class Fagiamts extends Component
{
    public string $pMa_ts = '';

    public ?string $errorMessage = null;

    public function render(): View
    {
        try {
            $rows = AsFAGetGiamTS::call([
                'pMa_cty' => (string) \CatalogService::company()->id,
                'pMa_ts' => $this->pMa_ts,
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được danh sách giảm tài sản: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'ma_ts' => $item->ma_ts ?? '',
            'ten_ts' => $item->ten_ts ?? '',
            'dvt' => $item->dvt ?? '',
            'ngay_bdkh' => $item->ngay_bdkh ?? null,
            'st_kh' => $item->st_kh ?? 0,
            'so_ct_giam' => $item->so_ct_giam ?? '',
            'ngay_ct_giam' => $item->ngay_ct_giam ?? null,
            'so_luong' => $item->so_luong ?? 0,
            'ngay_tang' => $item->ngay_tang ?? null,
            'ma_giam_ts' => $item->ma_giam_ts ?? '',
            'ngay_giam' => $item->ngay_giam ?? null,
            'ngay_gt_cl' => $item->ngay_gt_cl ?? null,
            't_ng_gia' => $item->t_ng_gia ?? 0,
            'luser' => $item->luser ?? '',
        ]);

        if ('' !== $this->pMa_ts) {
            $s = mb_strtolower($this->pMa_ts);
            $items = $items->filter(static fn ($it) => str_contains(mb_strtolower((string) $it->ma_ts), $s)
                || str_contains(mb_strtolower((string) $it->ten_ts), $s))->values();
        }

        return view('catalog::fa.vch.fagiamts', [
            'items' => $items,
            'total' => $items->count(),
        ])->layout('catalog::layouts.app');
    }
}
