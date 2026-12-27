<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Fa\Vch;

use Diepxuan\Simba\StoredProcedures\AsFAGetKHTS;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 514 — FA: Điều chỉnh khấu hao tài sản (FAAdjustKHTS), menu 20.10.26
 * (type=1, active=1).
 *
 * Route: `fa.vch.faadjustkhts`.
 *
 * 🔑 Nguồn binding: `sysDictionaryComplexInfo` (code_name `MA_FADCKH`,
 * menuid `20.10.26`) → `table_name = FAKHTS`, `dllname = FAAdjustKHTS`.
 *
 * SP đọc: **`asFAGetKhTs`** (**4 tham số** `@pMa_cty, @pNam, @pThang, @pMa_ts`)
 * → `SELECT ... FROM FaKhts kh LEFT JOIN fadmts ... UNION ALL ... fadmts1`
 * → cty 001: **0 dòng**; cty 002: **1 dòng** (30 cột).
 *
 * Form gốc: `frmFAAdjustKHTS` (frmDMComplexView).
 */
class Faadjustkhts extends Component
{
    public string $pMa_ts = '';

    public ?int $pNam = null;

    public ?int $pThang = null;

    public ?string $errorMessage = null;

    public function mount(): void
    {
        $this->pNam ??= (int) now()->year;
        $this->pThang ??= (int) now()->month;
    }

    public function render(): View
    {
        $maCty = (string) \CatalogService::company()->id;

        try {
            $rows = AsFAGetKHTS::call([
                'pMa_cty' => $maCty,
                'pNam' => (int) $this->pNam,
                'pThang' => (int) $this->pThang,
                'pMa_ts' => $this->pMa_ts,
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được điều chỉnh khấu hao: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'nam' => $item->Nam ?? $item->nam ?? 0,
            'thang' => $item->Thang ?? $item->thang ?? 0,
            'ma_ts' => $item->Ma_Ts ?? $item->ma_ts ?? '',
            'ten_ts' => $item->Ten_Ts ?? $item->ten_ts ?? '',
            'ngay_bdkh' => $item->ngay_bdkh ?? null,
            'st_kh' => $item->st_kh ?? 0,
            'ma_ts_tgng' => $item->Ma_ts_tgng ?? $item->ma_ts_tgng ?? '',
            't_ng_gia' => $item->T_Ng_Gia ?? $item->t_ng_gia ?? 0,
            't_kh_th' => $item->T_Kh_Th ?? $item->t_kh_th ?? 0,
            't_gt_cl' => $item->T_Gt_Cl ?? $item->t_gt_cl ?? 0,
            't_gt_da_kh' => $item->T_Gt_Da_Kh ?? $item->t_gt_da_kh ?? 0,
            'sua_kh' => (bool) ($item->Sua_Kh ?? $item->sua_kh ?? false),
        ]);

        if ('' !== $this->pMa_ts) {
            $s = mb_strtolower($this->pMa_ts);
            $items = $items->filter(static fn ($it) => str_contains(mb_strtolower((string) $it->ma_ts), $s)
                || str_contains(mb_strtolower((string) $it->ten_ts), $s))->values();
        }

        return view('catalog::fa.vch.faadjustkhts', [
            'items' => $items,
            'total' => $items->count(),
        ])->layout('catalog::layouts.app');
    }
}
