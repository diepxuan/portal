<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\So\Dict;

use Diepxuan\Simba\StoredProcedures\AsSIGetDMHD;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 502 — SIDMHD: Danh mục hợp đồng (3 menu active type=2: SO 06.90.32,
 * PO 10.90.08, IN 14.90.26).
 *
 * Route: `so.dict.sidmhd` (+ `po.dict.sidmhd`, `in.dict.sidmhd`).
 *
 * 🔑 PHÁT HIỆN: 3 menu active (type=2 "Hợp đồng") đã có metadata route
 * (`SimbaMenuRouteMetadata` → `so.dict.sidmhd` ...) nhưng **chưa có component
 * Livewire** → route KHÔNG được đăng ký (auto-register chỉ khi có class).
 * Tạo component này → route xuất hiện.
 *
 * SP `asSIGetDMHD` (pMa_cty, pMa_hd, pStruct) — **3 tham số**, cty 001:
 * **0 dòng** (ảnh `si/sidmhd-hop-dong.webp` cũng trống).
 *
 * Cột (ảnh, 9 cột): Loại HĐ · Mã HĐ · Số HĐ · Tên HĐ · Mã KH · Ngày HĐ ·
 * Ngày hết hạn · Nội dung · Giá trị (cột cuối bị cắt) — + cột HĐ từ SP:
 * `ma_cty, ma_hd, so_hd, loai, ngay_hd, ngay_hh, ten_hd, ma_kh, noi_dung, ma_nt`.
 *
 * Cột audit (ảnh không hiện): `cdate, cuser, ldate, luser`.
 */
class Sidmhd extends Component
{
    public const MODULE_SLUG = 'so';

    public string $pMa_hd = '';

    public ?string $errorMessage = null;

    public function render(): View
    {
        try {
            $rows = AsSIGetDMHD::call([
                'pMa_cty' => \Diepxuan\Catalog\Support\CompanyCode::current(),
                'pMa_hd' => $this->pMa_hd,
                'pStruct' => '0',
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được danh mục hợp đồng: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'ma_hd' => $item->ma_hd ?? '',
            'so_hd' => $item->so_hd ?? '',
            'ten_hd' => $item->ten_hd ?? '',
            'loai' => $item->loai ?? '',
            'ma_kh' => $item->ma_kh ?? '',
            'ngay_hd' => $item->ngay_hd ?? null,
            'ngay_hh' => $item->ngay_hh ?? null,
            'noi_dung' => $item->noi_dung ?? '',
            'ma_nt' => $item->ma_nt ?? '',
            // audit (SP tra du neu co)
            'cdate' => $item->cdate ?? null,
            'cuser' => $item->cuser ?? '',
            'ldate' => $item->ldate ?? null,
            'luser' => $item->luser ?? '',
        ]);

        if ('' !== $this->pMa_hd) {
            $s = mb_strtolower($this->pMa_hd);
            $items = $items->filter(static fn ($it) => str_contains(mb_strtolower((string) $it->ma_hd), $s)
                || str_contains(mb_strtolower((string) $it->ten_hd), $s))->values();
        }

        return view('catalog::so.dict.sidmhd', [
            'items' => $items,
            'total' => $items->count(),
        ])->layout('catalog::layouts.app');
    }
}
