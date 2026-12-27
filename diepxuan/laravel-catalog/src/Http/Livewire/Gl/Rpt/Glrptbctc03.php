<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsGLRptBCTC03;
use Illuminate\Contracts\View\View;

/**
 * Task 325 — GL: Báo cáo kết quả hoạt động kinh doanh (GLRptBCTC03).
 *
 * 🔑 RÀ SOÁT ẢNH `glrptbctc03-bao-cao-kqhd-kinh-doanh-loc.webp` + form gốc
 * `frmGlRptBctc03.cs` `LoadData()`: 9 tham số — (CompanyID, Qd_cdkt, txtNgay1,
 * txtNgay2, txtNgay01, txtNgay02, MyReportInfo.ma_mau, txtMa_Bp, txtMa_Nt);
 * **`pDest` KHÔNG gửi từ form**.
 *
 * Ảnh: Mẫu báo cáo | Tiêu đề ("BÁO CÁO KẾT QUẢ HOẠT ĐỘNG KINH DOANH") |
 * Kỳ báo cáo (tháng + 01/01→31/01) | **Kỳ trước** (tháng + 01/01→31/01 năm
 * trước) | Mã bộ phận | Mã ngoại tệ + radio VND/Ngoại tệ.
 *
 * SP `asGLRptBCTC03` — **10 tham số**: `@pMa_Cty, @pQd_cdkt, @pNgay_Ct1,
 * @pNgay_Ct2, @pNgay_Ct01, @pNgay_Ct02, @pMau, @pMa_bp, @pMa_Nt, @pDest`.
 * `pDest` = đích ghi vào bảng `GlFinReportData` (bỏ rỗng để CHỈ ĐỌC).
 */
class Glrptbctc03 extends AbstractReport
{
    public ?string $pQd_cdkt = null;

    public ?string $pNgay_Ct1 = null;

    public ?string $pNgay_Ct2 = null;

    public ?string $pNgay_Ct01 = null;

    public ?string $pNgay_Ct02 = null;

    public ?string $pMau = null;

    public ?string $pMa_bp = null;

    public ?string $pMa_Nt = null;

    public ?string $pDest = null;

    /** Tiêu đề báo cáo. */
    public string $pTieu_de = 'BÁO CÁO KẾT QUẢ HOẠT ĐỘNG KINH DOANH';

    protected function initialiseFilters(): void
    {
        $this->pNgay_Ct1 ??= now()->startOfMonth()->toDateString();
        $this->pNgay_Ct2 ??= now()->endOfMonth()->toDateString();
        $this->pNgay_Ct01 ??= now()->subYear()->startOfMonth()->toDateString();
        $this->pNgay_Ct02 ??= now()->subYear()->endOfMonth()->toDateString();
        $this->pMau ??= '01';
        $this->pMa_Nt ??= 'VND';
        $this->pQd_cdkt ?: $this->pQd_cdkt = (string) (\CatalogService::company()?->qd_cdkt ?? '');
        $this->pDest ??= '';
    }

    protected function spClass(): string
    {
        return AsGLRptBCTC03::class;
    }

    /**
     * @return array<string,mixed>
     */
    public function procedurePayload(): array
    {
        return [
            'pMa_Cty' => (string) \CatalogService::company()->id,
            'pQd_cdkt' => $this->pQd_cdkt,
            'pNgay_Ct1' => $this->pNgay_Ct1,
            'pNgay_Ct2' => $this->pNgay_Ct2,
            'pNgay_Ct01' => $this->pNgay_Ct01,
            'pNgay_Ct02' => $this->pNgay_Ct02,
            'pMau' => $this->pMau,
            'pMa_bp' => $this->pMa_bp,
            'pMa_Nt' => $this->pMa_Nt,
            // pDest: KHONG co tren form — de '' de CHI DOC (khac rong -> INSERT)
            'pDest' => (string) ($this->pDest ?? ''),
        ];
    }

    /**
     * Gioi han 300 dong (nhat quan cac report khac).
     */
    public function submit(): void
    {
        parent::submit();

        if (count($this->rows) > 300) {
            $this->rows = array_slice($this->rows, 0, 300);
        }
    }

    public function render(): View
    {
        return view('catalog::gl.rpt.glrptbctc03', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
