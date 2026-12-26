<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsGLRptBCPT03;
use Illuminate\Contracts\View\View;

/**
 * Bảng cân đối kế toán theo kỳ (GLRptBCPT03, menu 02.50.15).
 *
 * Giao diện SimbaERP (ảnh `glrptbcpt03-bang-can-doi-ke-toan-theo-ky-loc.webp`):
 *   Mẫu báo cáo `1. Bảng cân đối kế toán theo kỳ`
 *   | Tiêu đề `BẢNG CÂN ĐỐI KẾ TOÁN THEO THÁNG`
 *   | **Loại** (`Theo tháng` → `THANG`) | **Từ tháng** [1] | **Số kỳ** [1]
 *
 * KHÔNG có field "Nhóm" (`pGroup`) — filter cũ bind `wire:model="pGroup"` vào
 * property không tồn tại → **đã xoá** (SP cũng không có tham số đó).
 *
 * SP `asGLRptBCPT03` (6 tham số): `@pmau, @pma_cty, @pThang, @pNam, @pSo_ky, @pLoai`.
 * `@pLoai`: `'THANG'` theo tháng · `'QUY'` theo quý · `'NAM'` theo năm.
 *
 * ⚠️ Nguồn dữ liệu: bảng `glfinreportdata` **0 dòng** → báo cáo luôn 0 dòng
 * (không phải bug code). `glmaubctc02` có 524 dòng (khai báo mẫu).
 */
class Glrptbcpt03 extends AbstractReport
{
    /** Loại kỳ báo cáo: THANG | QUY | NAM. */
    public string $pLoai = 'THANG';

    /** Từ tháng. */
    public string $pThang = '1';

    /** Năm báo cáo. */
    public string $pNam = '';

    /** Số kỳ. */
    public string $pSo_ky = '1';

    /** Mẫu báo cáo (sysReportInfo.ma_mau). */
    public string $pMau = '01';

    /** Tiêu đề báo cáo — theo ảnh SimbaERP. */
    public string $pTieu_de = 'BẢNG CÂN ĐỐI KẾ TOÁN THEO THÁNG';

    protected function spClass(): string
    {
        return AsGLRptBCPT03::class;
    }

    /**
     * @return array<string,mixed>
     */
    public function procedurePayload(): array
    {
        return [
            'pmau' => $this->pMau,
            'pma_cty' => (string) \CatalogService::company()->id,
            'pThang' => (int) $this->pThang,
            'pNam' => (int) ('' !== trim($this->pNam) ? $this->pNam : now()->year),
            'pSo_ky' => (int) $this->pSo_ky,
            'pLoai' => $this->pLoai,
        ];
    }

    public function mount(?string $module = null, ?string $kind = null, ?string $slug = null): void
    {
        parent::mount($module, $kind, $slug);

        $this->pNam = (string) now()->year;
    }

    public function updatedPLoai(string $value): void
    {
        $this->pTieu_de = match ($value) {
            'QUY' => 'BẢNG CÂN ĐỐI KẾ TOÁN THEO QUÝ',
            'NAM' => 'BẢNG CÂN ĐỐI KẾ TOÁN THEO NĂM',
            default => 'BẢNG CÂN ĐỐI KẾ TOÁN THEO THÁNG',
        };
    }

    public function render(): View
    {
        return view('catalog::gl.rpt.glrptbcpt03', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
