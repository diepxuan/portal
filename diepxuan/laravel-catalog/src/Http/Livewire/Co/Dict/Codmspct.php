<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 */

namespace Diepxuan\Catalog\Http\Livewire\Co\Dict;

use Diepxuan\Simba\StoredProcedures\AsCOGetDMSPCT;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 167 — Danh mục sản phẩm/công trình `CoDmSpCt`.
 *
 * 3 menu cùng DLL: 14.90.23 (IN), 18.90.02 (CO), 18.90.05 (CO)
 * → route có suffix menuid (task 358):
 *   in.dict.codmspct        (14.90.23)
 *   co.dict.codmspct189002  (18.90.02)
 *   co.dict.codmspct189005  (18.90.05)
 *
 * SP: asCOGetDMSPCT (pMa_cty, pMa_spct, pStruct, pIsSP)
 * PHAT HIEN BUG: wrapper cu truyen [] -> SP default pIsSP='0' trong khi
 * du lieu co san_pham='1' -> luon 0 dong. Da sua.
 */
class Codmspct extends Component
{
    public string $search = '';

    public function render(): View
    {
        return view('catalog::co.dict.codmspct', [
            'items' => $this->getItems(),
            'menuId' => $this->menuId(),
        ])->layout('catalog::layouts.app');
    }

    protected function menuId(): string
    {
        return '14.90.23';
    }

    protected function getItems()
    {
        $rows = AsCOGetDMSPCT::call([
            'pMa_cty' => \Diepxuan\Catalog\Support\CompanyCode::current(),
            'pMa_spct' => '',
            'pStruct' => '0',
            'pIsSP' => '1',
        ]);

        $rows = collect($rows)->map(static fn ($item) => (object) [
            'ma_spct' => $item->ma_spct ?? $item->MA_SPCT ?? '',
            'ten_spct' => $item->ten_spct ?? $item->TEN_SPCT ?? '',
            'dvt' => $item->dvt ?? $item->DVT ?? '',
            'ngay_kc' => isset($item->ngay_kc) ? substr((string) $item->ngay_kc, 0, 10) : '',
            'ngay_kt' => isset($item->ngay_kt) ? substr((string) $item->ngay_kt, 0, 10) : '',
            'ghi_chu' => $item->ghi_chu ?? $item->GHI_CHU ?? '',
            'ksd' => (bool) ($item->ksd ?? $item->KSD ?? false),
        ]);

        if ('' !== $this->search) {
            $s = mb_strtolower($this->search);
            return $rows->filter(static fn ($it) => str_contains(mb_strtolower((string) $it->ma_spct), $s) || str_contains(mb_strtolower((string) $it->ten_spct), $s))->values();
        }

        return $rows;
    }
}
