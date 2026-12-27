<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Fa\Vch;

use Diepxuan\Simba\StoredProcedures\AsFaGetDMCC;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 515 — FA: Sổ công cụ dụng cụ (FADMCC), menu 20.15.02
 * (type=1, active=1).
 *
 * Route: `fa.vch.fadmcc`.
 *
 * 🔑 Nguồn binding: `sysDictionaryComplexInfo` (code_name `MA_CC`,
 * menuid `20.15.02`) → `table_name = FADMCC`, `dllname = FADMCC`
 * → get_sp **`asFaGetDMCC`** (**2 tham số** `@pMa_cty, @pMa_cc`) →
 * `Select ma_cty, ma_cc, stt_rec, stt_rec0, moduleid, tg, id, so_ct, ngay_ct,
 *  ten_cc, dvt, so_luong, don_gia, ng_gia, gt_da_kh, gt_cl, ky_pb, so_ky,
 *  kh_ky, ngay_bdkh, ngay_gt_cl, ngay_giam, tk_cc, tk_cp, ma_bpsd, ma_spct,
 *  ma_phi, cong_suat, tinh_kh, sua_kh, is_giam, is_het_kh, cdate, cuser, ldate,
 *  luser, ksd, stt_rec_glct from FaDmCc`
 * → cty 001: **0 dòng** (`FaDmCc` = 0 dòng — cả 2 cty).
 *
 * Form gốc: `frmFADMCC` (frmDMComplexView).
 * SP khác (sysDAOInfo FADMCC): `asfaInsdmcc`, `asfaUpddmcc`, `asfaDeldmcc`.
 */
class Fadmcc extends Component
{
    public string $pMa_cc = '';

    public ?string $errorMessage = null;

    public function render(): View
    {
        try {
            $rows = AsFaGetDMCC::call([
                'pMa_cty' => (string) \CatalogService::company()->id,
                'pMa_cc' => $this->pMa_cc,
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được sổ công cụ dụng cụ: '.$e->getMessage();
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
            'ky_pb' => $item->ky_pb ?? '',
            'so_ky' => $item->so_ky ?? 0,
            'ma_bpsd' => $item->ma_bpsd ?? '',
            'ksd' => (bool) ($item->ksd ?? false),
        ]);

        if ('' !== $this->pMa_cc) {
            $s = mb_strtolower($this->pMa_cc);
            $items = $items->filter(static fn ($it) => str_contains(mb_strtolower((string) $it->ma_cc), $s)
                || str_contains(mb_strtolower((string) $it->ten_cc), $s))->values();
        }

        return view('catalog::fa.vch.fadmcc', [
            'items' => $items,
            'total' => $items->count(),
        ])->layout('catalog::layouts.app');
    }
}
