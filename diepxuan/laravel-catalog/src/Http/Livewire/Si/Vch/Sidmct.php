<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Si\Vch;

use Diepxuan\Simba\StoredProcedures\AsSIGetDMCT;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 094 — SI: Khai báo màn hình nhập chứng từ `SiDmCt`.
 *
 * 3 menu cùng DLL (2 dict + 1 vch), route có suffix:
 *   10.90.83 -> po.dict.sidmct   (dict, PO)
 *   14.90.41 -> in.dict.sidmct   (dict, IN)
 *   90.10.02 -> si.vch.sidmct    (voucher, SI)
 *
 * SP: asSIGetDMCT (pMa_cty, pMa_ct, pPhan_he, pLanguage, pStruct) → 31 dòng
 */
class Sidmct extends Component
{
    public string $search = '';

    public string $phanHe = '';

    public function render(): View
    {
        return view('catalog::si.vch.sidmct', [
            'items' => $this->getItems(),
        ])->layout('catalog::layouts.app');
    }

    protected function getItems()
    {
        $rows = AsSIGetDMCT::call([
            'pMa_cty' => \Diepxuan\Catalog\Support\CompanyCode::current(),
            'pMa_ct' => '',
            'pPhan_he' => $this->phanHe,
            'pLanguage' => 'vi-VN',
            'pStruct' => '0',
        ]);

        $rows = collect($rows)->map(static fn ($item) => (object) [
            'ma_ct' => $item->ma_ct ?? $item->MA_CT ?? '',
            'ten_ct' => $item->ten_ct ?? $item->TEN_CT ?? '',
            'phan_he' => $item->phan_he ?? $item->PHAN_HE ?? '',
            'ma_ct_me' => $item->ma_ct_me ?? $item->MA_CT_ME ?? '',
            'tk_no' => $item->tk_no ?? $item->TK_NO ?? '',
            'tk_co' => $item->tk_co ?? $item->TK_CO ?? '',
            'ma_nt' => $item->ma_nt ?? $item->MA_NT ?? '',
            'vn_prefix' => $item->vn_prefix ?? $item->VN_PREFIX ?? '',
            'vn_width' => $item->vn_width ?? $item->VN_WIDTH ?? '',
        ]);

        if ('' !== $this->search) {
            $s = mb_strtolower($this->search);

            return $rows->filter(static fn ($it) => str_contains(mb_strtolower((string) $it->ma_ct), $s) || str_contains(mb_strtolower((string) $it->ten_ct), $s))->values();
        }

        return $rows;
    }
}
