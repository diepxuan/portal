<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 */

namespace Diepxuan\Catalog\Http\Livewire\So\Dict;

use Diepxuan\Simba\StoredProcedures\AsSIGetDMBP;
use Illuminate\Contracts\Pagination\LengthAwarePaginator as LengthAwarePaginatorContract;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Livewire\Component;
use Livewire\WithPagination;

/**
 * Task 430 — Danh mục bộ phận (SO).
 *
 * Menu 06.90.35 `SIDMBP` — dùng chung bảng `SiDmBp` với PO (10.90.11) và
 * GL (90.10.23); mỗi module có route riêng `{module}.dict.sidmbp`.
 *
 * SP: asSIGetDMBP / asSIInsDMBP / asSIUpdDMBP / asSIDelDMBP
 * (3 subclass mỏng ở Po\Dict\Sidmbp và Gl\Dict\Sidmbp dùng cùng logic).
 */
class Sidmbp extends Component
{
    use WithPagination;

    public string $search = '';

    protected int $perPage = 50;

    protected $queryString = [
        'search' => ['except' => ''],
    ];

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function render(): View
    {
        return view('catalog::so.dict.sidmbp', [
            'items' => $this->getItemsPaginated(),
            'moduleTitle' => $this->moduleTitle(),
        ])->layout('catalog::layouts.app');
    }

    /**
     * Tiêu đề theo module (override ở subclass PO/GL).
     */
    protected function moduleTitle(): string
    {
        return 'Bộ phận - Bán hàng';
    }

    protected function getItemsPaginated(): LengthAwarePaginatorContract
    {
        // pMa_bp='' -> lay tat ca (kiem chung: SP asSIGetDMBP voi pMa_bp='' tra du 11 dong).
        $results = AsSIGetDMBP::call([
            'pMa_cty' => \Diepxuan\Catalog\Support\CompanyCode::current(),
            'pMa_bp' => '',
            'pStruct' => '0',
        ]);

        $results = $this->normalizeRows($results);

        if ('' !== $this->search) {
            $results = $this->filterSearchResults($results);
        }

        return $this->paginateCollection($results);
    }

    protected function normalizeRows(Collection $results): Collection
    {
        return $results->map(static fn ($item) => (object) [
            'ma_bp'  => $item->ma_bp ?? $item->MA_BP ?? '',
            'ten_bp' => $item->ten_bp ?? $item->TEN_BP ?? '',
            'ksd'    => (bool) ($item->ksd ?? $item->KSD ?? false),
        ]);
    }

    protected function filterSearchResults(Collection $results): Collection
    {
        $search = mb_strtolower($this->search);

        return $results->filter(static function ($item) use ($search): bool {
            foreach ([$item->ma_bp, $item->ten_bp] as $field) {
                if (str_contains(mb_strtolower((string) $field), $search)) {
                    return true;
                }
            }

            return false;
        })->values();
    }

    protected function paginateCollection($items): LengthAwarePaginatorContract
    {
        $page   = Paginator::resolveCurrentPage();
        $total  = \count($items);
        $offset = ($page - 1) * $this->perPage;

        return new LengthAwarePaginator(
            collect($items)->slice($offset, $this->perPage)->values(),
            $total,
            $this->perPage,
            $page,
            ['path' => request()->url(), 'query' => request()->query()],
        );
    }
}
