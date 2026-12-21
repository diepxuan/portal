<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 */

namespace Diepxuan\Catalog\Http\Livewire\Gl\Dict;

use Diepxuan\Simba\StoredProcedures\AsSIGetDMPHI;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 093 — Danh mục khoản mục phí `SiDmPhi` (moduleid GL).
 *
 * 2 menu cùng DLL nên route có suffix menuid (task 358):
 *   17.90.04 -> gl.dict.sidmphi179004
 *   90.10.20 -> gl.dict.sidmphi901020
 *
 * Base class — 2 subclass mỏng.
 */
class Sidmphi extends Component
{
    public string $search = '';

    public function render(): View
    {
        return view('catalog::gl.dict.sidmphi', [
            'items' => $this->getItems(),
            'menuId' => $this->menuId(),
        ])->layout('catalog::layouts.app');
    }

    protected function menuId(): string
    {
        return '17.90.04';
    }

    protected function getItems()
    {
        $rows = AsSIGetDMPHI::call([
            'pMa_cty' => \Diepxuan\Catalog\Support\CompanyCode::current(),
            'pMa_phi' => '',
            'pStruct' => '0',
        ]);

        $rows = collect($rows)->map(static fn ($item) => (object) [
            'ma_phi' => $item->ma_phi ?? $item->MA_PHI ?? '',
            'ten_phi' => $item->ten_phi ?? $item->TEN_PHI ?? '',
            'ksd' => (bool) ($item->ksd ?? $item->KSD ?? false),
        ]);

        if ('' !== $this->search) {
            $s = mb_strtolower($this->search);
            return $rows->filter(static fn ($it) => str_contains(mb_strtolower((string) $it->ma_phi), $s) || str_contains(mb_strtolower((string) $it->ten_phi), $s))->values();
        }

        return $rows;
    }
}
