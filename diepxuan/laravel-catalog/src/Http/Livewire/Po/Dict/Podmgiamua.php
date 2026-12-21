<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 */

namespace Diepxuan\Catalog\Http\Livewire\Po\Dict;

use Diepxuan\Simba\StoredProcedures\AsPOGetDmGiaMua;
use Illuminate\Contracts\Pagination\LengthAwarePaginator as LengthAwarePaginatorContract;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Livewire\Component;
use Livewire\WithPagination;

/**
 * Task 431 — Danh mục giá mua (PODMGIA MUA), menu 10.90.12.
 *
 * Bảng `PODmGiaMua` — 13.858 dòng (cty 001), khoá chính phức hợp 4 cột
 * (ma_cty, ma_vt, ngay_ad, ma_nt).
 *
 * SP `asPOGetDmGiaMua` CHỈ có tham số `pMa_cty` -> trả toàn bộ. Phải filter
 * client-side + phân trang server-side để không load hết 13k dòng ra DOM.
 */
class Podmgiamua extends Component
{
    use WithPagination;

    public string $search = '';

    /** Ngày áp dụng từ — '' = không lọc. */
    public string $ngayAdFrom = '';

    /** Ngày áp dụng đến. */
    public string $ngayAdTo = '';

    protected int $perPage = 50;

    protected $queryString = [
        'search'     => ['except' => ''],
        'ngayAdFrom' => ['except' => ''],
        'ngayAdTo'   => ['except' => ''],
    ];

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedNgayAdFrom(): void
    {
        $this->resetPage();
    }

    public function updatedNgayAdTo(): void
    {
        $this->resetPage();
    }

    public function resetFilter(): void
    {
        $this->search     = '';
        $this->ngayAdFrom = '';
        $this->ngayAdTo   = '';
        $this->resetPage();
    }

    public function render(): View
    {
        return view('catalog::po.dict.podmgiamua', [
            'items' => $this->getItemsPaginated(),
        ])->layout('catalog::layouts.app');
    }

    protected function getItemsPaginated(): LengthAwarePaginatorContract
    {
        $results = AsPOGetDmGiaMua::call([
            'pMa_cty' => \Diepxuan\Catalog\Support\CompanyCode::current(),
        ]);

        $results = $this->normalizeRows($results);

        if ('' !== $this->search || '' !== $this->ngayAdFrom || '' !== $this->ngayAdTo) {
            $results = $this->filterResults($results);
        }

        return $this->paginateCollection($results);
    }

    protected function normalizeRows(Collection $results): Collection
    {
        return $results->map(static function ($item): object {
            $ngayAd = $item->ngay_ad ?? $item->NGAY_AD ?? null;
            $ngayAd = null === $ngayAd ? '' : (string) $ngayAd;
            $ngayAd = '' !== $ngayAd && str_contains($ngayAd, ' ') ? substr($ngayAd, 0, 10) : $ngayAd;

            return (object) [
                'ma_vt'    => $item->ma_vt ?? $item->MA_VT ?? '',
                'ten_vt'   => $item->ten_vt ?? $item->TEN_VT ?? '',
                'dvt'      => $item->dvt ?? $item->DVT ?? '',
                'ngay_ad'  => $ngayAd,
                'ma_nt'    => $item->ma_nt ?? $item->MA_NT ?? '',
                'gia_nt0'  => $item->gia_nt0 ?? $item->GIA_NT0 ?? 0,
            ];
        });
    }

    protected function filterResults(Collection $results): Collection
    {
        $search = mb_strtolower($this->search);

        return $results->filter(function ($item) use ($search): bool {
            if ('' !== $search) {
                $hit = false;
                foreach ([$item->ma_vt, $item->ten_vt, $item->ma_nt] as $field) {
                    if (str_contains(mb_strtolower((string) $field), $search)) {
                        $hit = true;

                        break;
                    }
                }
                if (!$hit) {
                    return false;
                }
            }

            if ('' !== $this->ngayAdFrom) {
                $itemDate = '' === $item->ngay_ad ? '' : substr((string) $item->ngay_ad, 0, 10);
                if ('' === $itemDate || $itemDate < $this->ngayAdFrom) {
                    return false;
                }
            }

            if ('' !== $this->ngayAdTo) {
                $itemDate = '' === $item->ngay_ad ? '' : substr((string) $item->ngay_ad, 0, 10);
                if ('' === $itemDate || $itemDate > $this->ngayAdTo) {
                    return false;
                }
            }

            return true;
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
