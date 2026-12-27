<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Fa\Vch;

use Diepxuan\Simba\StoredProcedures\AsFAGetThoiKHTS;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 513 — FA: Tạm ngừng khấu hao tài sản (FAThoiKHTS), menu 20.10.14
 * (type=1, active=1).
 *
 * Route: `fa.vch.fathoikhts`.
 *
 * SP đọc: `asFAGetThoiKHTS` (**2 tham số** `@pMa_cty, @pMa_ts`) →
 * `Select ma_cty, ma_ts, ten_ts, dvt, ngay_bdkh, st_kh, so_luong, ngay_tang,
 *  ma_giam_ts, ngay_tkh, ngay_gt_cl, ngay_bdkh, t_ng_gia, luser from FaDmTs
 *  where ... and is_tkh = 1`
 * → cty 001: **0 dòng** (`FaDmTs` 1 dòng cty 002, chưa có `is_tkh=1`).
 *
 * Form gốc: `frmFAThoiKHTS` (frmDMComplexView). SP khác (từ DLL):
 * `asFAChkThoiKHTS`, `asFAUpdThoiKHTS`, `asFADelThoiKHTS`, `asFaDelDungKH`.
 */
class Fathoikhts extends Component
{
    public string $pMa_ts = '';

    public ?string $errorMessage = null;

    public function render(): View
    {
        try {
            $rows = AsFAGetThoiKHTS::call([
                'pMa_cty' => (string) \CatalogService::company()->id,
                'pMa_ts' => $this->pMa_ts,
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được danh sách tạm ngừng khấu hao: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'ma_ts' => $item->ma_ts ?? '',
            'ten_ts' => $item->ten_ts ?? '',
            'dvt' => $item->dvt ?? '',
            'ngay_bdkh' => $item->ngay_bdkh ?? null,
            'st_kh' => $item->st_kh ?? 0,
            'so_luong' => $item->so_luong ?? 0,
            'ngay_tang' => $item->ngay_tang ?? null,
            'ma_giam_ts' => $item->ma_giam_ts ?? '',
            'ngay_tkh' => $item->ngay_tkh ?? null,
            'ngay_gt_cl' => $item->ngay_gt_cl ?? null,
            't_ng_gia' => $item->t_ng_gia ?? 0,
            'luser' => $item->luser ?? '',
        ]);

        if ('' !== $this->pMa_ts) {
            $s = mb_strtolower($this->pMa_ts);
            $items = $items->filter(static fn ($it) => str_contains(mb_strtolower((string) $it->ma_ts), $s)
                || str_contains(mb_strtolower((string) $it->ten_ts), $s))->values();
        }

        return view('catalog::fa.vch.fathoikhts', [
            'items' => $items,
            'total' => $items->count(),
        ])->layout('catalog::layouts.app');
    }
}
