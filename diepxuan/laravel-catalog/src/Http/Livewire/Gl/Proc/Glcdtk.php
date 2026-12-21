<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Proc;

use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 147 — GL: Số dư đầu kỳ các tài khoản (GLCDTK), menu 02.10.14 (type=6).
 *
 * Route: `gl.proc.glcdtk`.
 *
 * SP `asGLGetCdTk` (pMa_cty, pNam) CÓ STATEMENT GHI DỮ LIỆU (insert/update/
 * delete vào GlCdTk) — KHÔNG dùng cho hiển thị. Màn hình này đọc trực tiếp
 * bảng `GlCdTk` (theo ma_cty + nam), đúng dữ liệu mà SP trả về sau cùng.
 */
class Glcdtk extends Component
{
    public ?string $pNam = null;

    public string $pTk = '';

    public string $pMa_nt = '';

    public string $search = '';

    public function mount(): void
    {
        $this->pNam = (string) now()->year;
    }

    public function render(): View
    {
        $maCty = (string) \CatalogService::company()->id;

        $q = DB::connection('sqlsrv')->table('GlCdTk')
            ->where('ma_cty', $maCty);

        if ('' !== (string) $this->pNam) {
            $q->where('nam', (int) $this->pNam);
        }
        if ('' !== $this->pTk) {
            $q->where('tk', 'like', $this->pTk.'%');
        }
        if ('' !== $this->pMa_nt) {
            $q->where('ma_nt', $this->pMa_nt);
        }

        $items = $q->orderBy('tk')->get();

        if ('' !== $this->search) {
            $s = mb_strtolower($this->search);
            $items = $items->filter(static fn ($it) => str_contains(mb_strtolower((string) $it->tk), $s))->values();
        }

        return view('catalog::gl.proc.glcdtk', [
            'items' => $items,
            'total' => $items->count(),
        ])->layout('catalog::layouts.app');
    }
}
