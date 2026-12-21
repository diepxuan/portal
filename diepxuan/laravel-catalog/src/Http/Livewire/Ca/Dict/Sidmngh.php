<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 */

namespace Diepxuan\Catalog\Http\Livewire\Ca\Dict;

use Diepxuan\Simba\StoredProcedures\AsSIGetDMNGH;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 095 — Danh mục ngân hàng `SiDmNgh` (menu 04.90.08, moduleid=CA).
 *
 * SP: asSIGetDMNGH (pMa_cty, pMa_ngh, pStruct) / asSIInsdmngh /
 *     asSIUpddmngh / assiDeldmngh.
 *
 * 47 dòng (cty 001).
 */
class Sidmngh extends Component
{
    public string $search = '';

    public function render(): View
    {
        return view('catalog::ca.dict.sidmngh', [
            'items' => $this->getItems(),
        ])->layout('catalog::layouts.app');
    }

    protected function getItems()
    {
        $rows = AsSIGetDMNGH::call([
            'pMa_cty' => \Diepxuan\Catalog\Support\CompanyCode::current(),
            'pMa_ngh' => '',
            'pStruct' => '0',
        ]);

        $rows = collect($rows)->map(static fn ($item) => (object) [
            'ma_ngh' => $item->ma_ngh ?? $item->MA_NGH ?? '',
            'ten_ngh' => $item->ten_ngh ?? $item->TEN_NGH ?? '',
            'ghi_chu' => $item->ghi_chu ?? $item->GHI_CHU ?? '',
            'ksd' => (bool) ($item->ksd ?? $item->KSD ?? false),
        ]);

        if ('' !== $this->search) {
            $s = mb_strtolower($this->search);

            return $rows->filter(static fn ($it) => str_contains(mb_strtolower((string) $it->ma_ngh), $s)
                || str_contains(mb_strtolower((string) $it->ten_ngh), $s))->values();
        }

        return $rows;
    }
}
