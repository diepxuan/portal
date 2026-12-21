<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 */

namespace Diepxuan\Catalog\Http\Livewire\Ca\Dict;

use Diepxuan\Simba\StoredProcedures\AsSIGetDMNT;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 087 — Danh mục ngoại tệ `SiDmNt` (menu 90.10.26).
 *
 * SP: asSIGetDMNT / asSIInsDMNT / asSIUpdDMNT / asSIDelDMNT
 */
class Sidmnt extends Component
{
    public string $search = '';

    public function updatedSearch(): void
    {
        // search client-side, không cần reset page
    }

    public function render(): View
    {
        return view('catalog::ca.dict.sidmnt', [
            'items' => $this->getItems(),
        ])->layout('catalog::layouts.app');
    }

    protected function getItems()
    {
        $rows = AsSIGetDMNT::call([
            'pMa_cty' => \Diepxuan\Catalog\Support\CompanyCode::current(),
            'pMa_nt' => '' !== $this->search ? mb_strtoupper($this->search) : '',
            'pStruct' => '0',
        ]);

        $rows = collect($rows)->map(static fn ($item) => (object) [
            'ma_nt' => $item->ma_nt ?? $item->MA_NT ?? '',
            'ten_nt' => $item->ten_nt ?? $item->TEN_NT ?? '',
            'ksd' => (bool) ($item->ksd ?? $item->KSD ?? false),
        ]);

        if ('' !== $this->search) {
            $s = mb_strtolower($this->search);
            $rows = $rows->filter(static fn ($it) => str_contains(mb_strtolower((string) $it->ma_nt), $s) || str_contains(mb_strtolower((string) $it->ten_nt), $s))->values();
        }

        return $rows;
    }
}
