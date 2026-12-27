<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Fa\Vch;

use Diepxuan\Simba\StoredProcedures\AsFaGetDMTS1;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 512 — FA: Đánh giá lại tài sản cố định (FADGTS), menu 20.10.05
 * (type=1, active=1) — "Thay đổi nguyên giá".
 *
 * Route: `fa.vch.fadgts`.
 *
 * 🔑 **Nguồn binding**: `sysDictionaryComplexInfo` (code_name `MA_TS1`,
 * menuid `20.10.05`) → `table_name = fadmts1`, `dllname = FADGTS` →
 * get_sp = **`asFaGetDMTS1`** (**1 tham số** `@pMa_cty`), JOIN `fadmts`
 * (`ten_ts`) — cột `ma_ts_tgng, dien_giai, tang_giam, ma_ldtg, so_ct, ngay_ct,
 * ngay_tg, ngay_gt_cl, ngay_bdkh, ngay_tkh, ngay_giam, tinh_kh, st_kh, tl_kh,
 * so_luong, ng_*_n1..4, t_ng_gia, gt_kh_*, t_gt_kh, gt_cl_*, t_gt_cl, kh_th_*,
 * t_kh_th, sua_kh, is_giam, is_tkh, cdate, cuser, ldate, luser, ksd, ...*0`.
 * → cty 001: **0 dòng** (`FaDmTs1` = 0 dòng).
 *
 * Form gốc: `frmFADGTS` (frmDMComplexView) + `frmFADGTSEdit`.
 * SP lookups khác (từ DLL EDIT): `asFaGetDmTs` (3), `asFAGetDmLDtg` (3).
 */
class Fadgts extends Component
{
    public string $pMa_ts = '';

    public ?string $errorMessage = null;

    public function render(): View
    {
        try {
            $rows = AsFaGetDMTS1::call([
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
            'ten_ts' => $item->ten_ts ?? '',
            'ma_ts_tgng' => $item->ma_ts_tgng ?? '',
            'dien_giai' => $item->dien_giai ?? '',
            'tang_giam' => $item->tang_giam ?? '',
            'ma_ldtg' => $item->ma_ldtg ?? '',
            'so_ct' => $item->so_ct ?? '',
            'ngay_ct' => $item->ngay_ct ?? null,
            'ngay_tg' => $item->ngay_tg ?? null,
            'ngay_gt_cl' => $item->ngay_gt_cl ?? null,
            'ngay_bdkh' => $item->ngay_bdkh ?? null,
            'st_kh' => $item->st_kh ?? 0,
            'tl_kh' => $item->tl_kh ?? 0,
            'so_luong' => $item->so_luong ?? 0,
            't_ng_gia' => $item->t_ng_gia ?? 0,
            't_gt_kh' => $item->t_gt_kh ?? 0,
            't_gt_cl' => $item->t_gt_cl ?? 0,
            't_kh_th' => $item->t_kh_th ?? 0,
            'sua_kh' => (bool) ($item->sua_kh ?? false),
            'is_giam' => (bool) ($item->is_giam ?? false),
            'is_tkh' => (bool) ($item->is_tkh ?? false),
        ]);

        if ('' !== $this->pMa_ts) {
            $s = mb_strtolower($this->pMa_ts);
            $items = $items->filter(static fn ($it) => str_contains(mb_strtolower((string) $it->ma_ts), $s)
                || str_contains(mb_strtolower((string) $it->ten_ts), $s))->values();
        }

        return view('catalog::fa.vch.fadgts', [
            'items' => $items,
            'total' => $items->count(),
        ])->layout('catalog::layouts.app');
    }
}
