<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Co\Dict;

use Diepxuan\Simba\StoredProcedures\AsCOGetDMNHSPCT;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 041 (SHELL_ONLY) — CO: Danh mục nhóm sản phẩm công trình (CODMNHSPCT),
 * menu 18.90.08 (active=1).
 *
 * Route: `co.dict.codmnhspct`.
 *
 * SP `asCOGetDMNHSPCT` (pMa_cty, pma_nhspct, pStruct) — **3 tham số**;
 * cty 001 → **0 dòng** (bảng `CoDmNhSpct` = 0 dòng).
 *
 * Cột SP trả (`SELECT a.ma_cty, a.ma_nhspct, SPACE((a.cap -1)*3) + a.ten_nhspct
 * AS ten_nhspct_view, a.ten_nhspct, a.cap, a.stt_nhom, a.nhom_me, b.ten_nhspct
 * AS ten_nhom_me, a.cong_sl, a.ghi_chu, a.ksd, a.cdate, a.cuser, a.ldate, a.luser`).
 *
 * Cột audit: `cdate, cuser, ldate, luser`.
 */
class Codmnhspct extends Component
{
    public const MODULE_SLUG = 'co';

    public string $pma_nhspct = '';

    public ?string $errorMessage = null;

    public function render(): View
    {
        try {
            $rows = AsCOGetDMNHSPCT::call([
                'pMa_cty' => \Diepxuan\Catalog\Support\CompanyCode::current(),
                'pma_nhspct' => $this->pma_nhspct,
                'pStruct' => '0',
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được danh mục nhóm sản phẩm: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'ma_nhspct' => $item->ma_nhspct ?? '',
            'ten_nhspct' => $item->ten_nhspct ?? '',
            'ten_nhspct_view' => $item->ten_nhspct_view ?? ($item->ten_nhspct ?? ''),
            'cap' => $item->cap ?? '',
            'stt_nhom' => $item->stt_nhom ?? '',
            'nhom_me' => $item->nhom_me ?? '',
            'ten_nhom_me' => $item->ten_nhom_me ?? '',
            'cong_sl' => $item->cong_sl ?? '',
            'ghi_chu' => $item->ghi_chu ?? '',
            'ksd' => (bool) ($item->ksd ?? false),
            'cdate' => $item->cdate ?? null,
            'cuser' => $item->cuser ?? '',
            'ldate' => $item->ldate ?? null,
            'luser' => $item->luser ?? '',
        ]);

        if ('' !== $this->pma_nhspct) {
            $s = mb_strtolower($this->pma_nhspct);
            $items = $items->filter(static fn ($it) => str_contains(mb_strtolower((string) $it->ma_nhspct), $s)
                || str_contains(mb_strtolower((string) $it->ten_nhspct), $s))->values();
        }

        return view('catalog::co.dict.codmnhspct', [
            'items' => $items,
            'total' => $items->count(),
        ])->layout('catalog::layouts.app');
    }
}
