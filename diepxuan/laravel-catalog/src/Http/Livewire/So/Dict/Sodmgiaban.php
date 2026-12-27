<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\So\Dict;

use Diepxuan\Simba\StoredProcedures\AsSOGetdmgiaban;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 053 — SO: Danh mục giá bán (SODMGIABAN), menu 06.90.29 (active=1).
 *
 * Route: `so.dict.sodmgiaban`.
 *
 * 🔑 PHÁT HIỆN: menu active type=2 chưa có class Livewire → route metadata
 * (`so.dict.sodmgiaban`) đã sinh nhưng KHÔNG có route thật (auto-register chỉ
 * khi có class). Đây là **menu active dictionary cuối cùng** còn thiếu class.
 *
 * SP `asSOGetdmgiaban` — **1 tham số** `@pMa_cty` → cty 001: **0 dòng**
 * (bảng `SoDmGiaBan` = 0 dòng). Task 053 trước BLOCKED vì không có dữ liệu.
 *
 * Cột theo `OBJECT_DEFINITION`: `ma_cty, ma_vt, ten_vt, dvt, ngay_ad, ma_nt,
 * gia_nt2, cdate, cuser, ldate, luser`.
 *
 * SP CRUD có sẵn: `asSOInsDMgiaban`, `asSOUpddmgiaban`, `asSODeldmgiaban`.
 */
class Sodmgiaban extends Component
{
    public const MODULE_SLUG = 'so';

    public string $pMa_vt = '';

    public ?string $errorMessage = null;

    public function render(): View
    {
        try {
            $rows = AsSOGetdmgiaban::call([
                'pMa_cty' => \Diepxuan\Catalog\Support\CompanyCode::current(),
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được danh mục giá bán: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'ma_vt' => $item->ma_vt ?? '',
            'ten_vt' => $item->ten_vt ?? '',
            'dvt' => $item->dvt ?? '',
            'ngay_ad' => $item->ngay_ad ?? null,
            'ma_nt' => $item->ma_nt ?? '',
            'gia_nt2' => $item->gia_nt2 ?? 0,
            'cdate' => $item->cdate ?? null,
            'cuser' => $item->cuser ?? '',
            'ldate' => $item->ldate ?? null,
            'luser' => $item->luser ?? '',
        ]);

        if ('' !== $this->pMa_vt) {
            $s = mb_strtolower($this->pMa_vt);
            $items = $items->filter(static fn ($it) => str_contains(mb_strtolower((string) $it->ma_vt), $s)
                || str_contains(mb_strtolower((string) $it->ten_vt), $s))->values();
        }

        return view('catalog::so.dict.sodmgiaban', [
            'items' => $items,
            'total' => $items->count(),
        ])->layout('catalog::layouts.app');
    }
}
