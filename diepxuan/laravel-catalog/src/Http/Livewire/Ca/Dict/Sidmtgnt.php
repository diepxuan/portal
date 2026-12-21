<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 */

namespace Diepxuan\Catalog\Http\Livewire\Ca\Dict;

use Diepxuan\Simba\StoredProcedures\AsSIGetDMTGNT;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 089 — Danh mục tỷ giá ngoại tệ `SiDmTgNt` (menu 90.10.29, module CA).
 *
 * SP: asSIGetDMTGNT (chỉ pMa_cty) / asSIInsDMTGNT / asSIUpdDMTGNT /
 *     asSIDelDMTGNT.
 *
 * Trả 29 dòng (cty 001). Filter client-side theo mã NT + ngày.
 */
class Sidmtgnt extends Component
{
    public string $search = '';

    public string $ngayFrom = '';

    public string $ngayTo = '';

    protected $queryString = [
        'search'   => ['except' => ''],
        'ngayFrom' => ['except' => ''],
        'ngayTo'   => ['except' => ''],
    ];

    public function resetFilter(): void
    {
        $this->search = '';
        $this->ngayFrom = '';
        $this->ngayTo = '';
    }

    public function render(): View
    {
        return view('catalog::ca.dict.sidmtgnt', [
            'items' => $this->getItems(),
        ])->layout('catalog::layouts.app');
    }

    protected function getItems()
    {
        $rows = AsSIGetDMTGNT::call([
            'pMa_cty' => \Diepxuan\Catalog\Support\CompanyCode::current(),
        ]);

        $rows = collect($rows)->map(static function ($item): object {
            $ngay = $item->ngay_tg ?? $item->NGAY_TG ?? null;
            $ngay = null === $ngay ? '' : (string) $ngay;
            $ngay = '' !== $ngay && str_contains($ngay, ' ') ? substr($ngay, 0, 10) : $ngay;

            return (object) [
                'ma_nt'   => $item->ma_nt ?? $item->MA_NT ?? '',
                'ngay_tg' => $ngay,
                'ty_gia'  => $item->ty_gia ?? $item->TY_GIA ?? 0,
            ];
        });

        $s = mb_strtolower($this->search);
        return $rows->filter(function ($it) use ($s): bool {
            if ('' !== $s && !str_contains(mb_strtolower((string) $it->ma_nt), $s)) {
                return false;
            }
            if ('' !== $this->ngayFrom && ('' === $it->ngay_tg || $it->ngay_tg < $this->ngayFrom)) {
                return false;
            }
            if ('' !== $this->ngayTo && ('' === $it->ngay_tg || $it->ngay_tg > $this->ngayTo)) {
                return false;
            }
            return true;
        })->values();
    }
}
