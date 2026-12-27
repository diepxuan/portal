<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Fa\Vch;

use Diepxuan\Simba\StoredProcedures\AsFaGetBHCC;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 511 — FA: Báo hỏng công cụ dụng cụ (FABHCC), menu 20.15.05
 * (type=1, active=1).
 *
 * Route: `fa.vch.fabhcc`.
 *
 * SP đọc: `asFaGetBHCC` (**1 tham số** `@pMa_cty`) →
 * `Select ma_cty, ma_cc, stt_rec, stt_rec0, moduleid, tg, id, so_ct, ngay_ct,
 *  ten_cc, dvt, so_luong, don_gia, ng_gia, gt_da_kh, gt_cl, ky_pb, so_ky, kh_ky,
 *  ngay_bdkh, ngay_gt_cl, ngay_giam, tk_cc, tk_cp, ma_bpsd, ma_spct, ma_phi,
 *  cong_suat, tinh_kh, sua_kh, is_giam, is_het_kh, cdate, cuser, ldate, luser,
 *  ksd, stt_rec_glct from Fadmcc where Ma_cty = @pMa_cty and tg=0`
 * → cty 001: **0 dòng** (`FaDmCc` = 0 dòng).
 *
 * Form gốc: `frmFABHCC` (frmDMView) + `frmFABHCCEdit`.
 * SP khác: `asFaGetBHCCInfo` (5 tham số), `asFaInsBHCC`, `asFaUpdBHCC`, `asFaDelBHCC`.
 */
class Fabhcc extends Component
{
    public string $pMa_cc = '';

    public ?string $errorMessage = null;

    public function render(): View
    {
        try {
            $rows = AsFaGetBHCC::call([
                'pMa_cty' => (string) \CatalogService::company()->id,
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được danh sách báo hỏng công cụ: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'ma_cc' => $item->ma_cc ?? '',
            'so_ct' => $item->so_ct ?? '',
            'ngay_ct' => $item->ngay_ct ?? null,
            'ten_cc' => $item->ten_cc ?? '',
            'dvt' => $item->dvt ?? '',
            'so_luong' => $item->so_luong ?? 0,
            'don_gia' => $item->don_gia ?? 0,
            'ng_gia' => $item->ng_gia ?? 0,
            'gt_da_kh' => $item->gt_da_kh ?? 0,
            'gt_cl' => $item->gt_cl ?? 0,
            'so_ky' => $item->so_ky ?? 0,
            'ky_pb' => $item->ky_pb ?? '',
            'ma_bpsd' => $item->ma_bpsd ?? '',
            'ksd' => (bool) ($item->ksd ?? false),
            'cdate' => $item->cdate ?? null,
            'cuser' => $item->cuser ?? '',
            'ldate' => $item->ldate ?? null,
            'luser' => $item->luser ?? '',
        ]);

        if ('' !== $this->pMa_cc) {
            $s = mb_strtolower($this->pMa_cc);
            $items = $items->filter(static fn ($it) => str_contains(mb_strtolower((string) $it->ma_cc), $s)
                || str_contains(mb_strtolower((string) $it->ten_cc), $s))->values();
        }

        return view('catalog::fa.vch.fabhcc', [
            'items' => $items,
            'total' => $items->count(),
        ])->layout('catalog::layouts.app');
    }
}
