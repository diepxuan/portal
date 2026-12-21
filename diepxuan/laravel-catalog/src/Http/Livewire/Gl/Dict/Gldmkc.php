<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 */

namespace Diepxuan\Catalog\Http\Livewire\Gl\Dict;

use Diepxuan\Simba\StoredProcedures\AsGLGetDMKC;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 258 — Danh mục kết chuyển tự động `GlDmKc` (menu 02.90.05, moduleid GL).
 *
 * SP: asGLGetDMKC (pMa_cty, pModuleid, pStruct) → 13 dòng (module GL) /
 *     0 dòng (module CO).
 */
class Gldmkc extends Component
{
    public string $search = '';

    public string $moduleid = 'GL';

    public function render(): View
    {
        return view('catalog::gl.dict.gldmkc', [
            'items' => $this->getItems(),
        ])->layout('catalog::layouts.app');
    }

    protected function getItems()
    {
        $rows = AsGLGetDMKC::call([
            'pMa_cty' => \Diepxuan\Catalog\Support\CompanyCode::current(),
            'pModuleid' => $this->moduleid,
            'pStruct' => '0',
        ]);

        $rows = collect($rows)->map(static fn ($item) => (object) [
            'moduleid' => $item->moduleid ?? $item->MODULEID ?? '',
            'tk' => $item->tk ?? $item->TK ?? '',
            'tk_du' => $item->tk_du ?? $item->TK_DU ?? '',
            'stt' => $item->stt ?? $item->STT ?? '',
            'ten_bt' => $item->ten_bt ?? $item->TEN_BT ?? '',
            'loai_kc' => $item->loai_kc ?? $item->LOAI_KC ?? '',
            'ksd' => (bool) ($item->ksd ?? $item->KSD ?? false),
        ]);

        if ('' !== $this->search) {
            $s = mb_strtolower($this->search);
            return $rows->filter(static function ($it) use ($s): bool {
                foreach ([$it->tk, $it->tk_du, $it->ten_bt] as $f) {
                    if (str_contains(mb_strtolower((string) $f), $s)) return true;
                }
                return false;
            })->values();
        }

        return $rows;
    }
}
