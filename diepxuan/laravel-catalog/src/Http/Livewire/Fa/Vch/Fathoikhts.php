<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Fa\Vch;

use Diepxuan\Simba\StoredProcedures\AsFaGetDungKH;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 513 — FA: Tạm ngừng khấu hao tài sản (FAThoiKHTS), menu 20.10.14
 * (type=1, active=1).
 *
 * Route: `fa.vch.fathoikhts`.
 *
 * 🔑 **Nguồn binding**: `sysDictionaryComplexInfo` (code_name `MA_THOIKHTS`,
 * menuid `20.10.14`) → `table_name = FADUNGKH`, `dllname = FATHOIKHTS` →
 * get_sp = **`asFaGetDungKH`** (**1 tham số** `@pMa_cty`) → SELECT
 * `ma_cty, ma_ts, ngay_dung_kh, ngay_kh_lai, dien_giai, cdate, cuser, ldate,
 * luser FROM fadungkh` → cty 001: **0 dòng** (`FaDungKh` = 0 dòng).
 *
 * 🐞 **BUG wrapper** `AsFaGetDungKH`: gửi thừa `pStruct` (SP chỉ có `@pMa_cty`)
 * → "too many arguments" → đã fix (chỉ gửi `pMa_cty`).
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
            $rows = AsFaGetDungKH::call([
                'pMa_cty' => (string) \CatalogService::company()->id,
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được danh sách tạm ngừng khấu hao: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'ma_cty' => $item->ma_cty ?? '',
            'ma_ts' => $item->ma_ts ?? '',
            'ngay_dung_kh' => $item->ngay_dung_kh ?? null,
            'ngay_kh_lai' => $item->ngay_kh_lai ?? null,
            'dien_giai' => $item->dien_giai ?? '',
            'cdate' => $item->cdate ?? null,
            'cuser' => $item->cuser ?? '',
            'ldate' => $item->ldate ?? null,
            'luser' => $item->luser ?? '',
        ]);

        if ('' !== $this->pMa_ts) {
            $s = mb_strtolower($this->pMa_ts);
            $items = $items->filter(static fn ($it) => str_contains(mb_strtolower((string) $it->ma_ts), $s)
                || str_contains(mb_strtolower((string) $it->dien_giai), $s))->values();
        }

        return view('catalog::fa.vch.fathoikhts', [
            'items' => $items,
            'total' => $items->count(),
        ])->layout('catalog::layouts.app');
    }
}
