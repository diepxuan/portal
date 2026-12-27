<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsGLRptBCTC02;
use Illuminate\Contracts\View\View;

/**
 * Bảng cân đối kế toán 02 (GLRptBCTC02) — 6 tham so, docs va wrapper khop.
 */
/**
 * Task 324 — GL: Bảng cân đối kế toán (GLRptBCTC02).
 *
 * 🔑 RÀ SOÁT ẢNH `glrptbctc02-bang-can-doi-ke-toan-loc.webp` + form gốc
 * `frmGlRptBctc02.cs` `LoadData()`:
 *   (CompanyID, **Qd_cdkt**, **txtNgay2**, **chkChiTieuCoSoLieu.Checked**,
 *    **MyReportInfo.ma_mau**) — **CHỈ 5 tham số**; `pDest` **KHÔNG gửi từ form**.
 *
 * 🔑 `pDest` là ĐÍCH GHI: nếu `pDest <> ''` SP **INSERT vào `GLFinReportData`**
 * (Id=@pDest, Rep_id='CDKT') thay vì trả result set → thấy **1 dòng / 1 cột**.
 * Phải giữ `pDest = ''` để **chỉ ĐỌC** báo cáo.
 *
 * Ảnh: Mẫu báo cáo | Tiêu đề ("BẢNG CÂN ĐỐI KẾ TOÁN") | Kỳ báo cáo (1 ngày) |
 * checkbox "Chỉ lên cho các chỉ tiêu có số liệu" + nút **KB Công thức**.
 *
 * SP `asGLRptBCTC02` — **6 tham số**: `@pma_cty, @pQd_cdkt, @pNgay,
 * @pChiTieuCoSoLieu (bit), @pMau, @pDest` (SP tự set `@pMau='01'`).
 * Default SP: `pma_cty='111'`, `pQd_cdkt='200'`, `pNgay='20151231'`,
 * `pChiTieuCoSoLieu=0`, `pMau='01'`, `pDest=''`.
 *
 * Dữ liệu thật (cty 001, `pQd_cdkt='48'` = `CompanyInformations.Qd_cdkt`,
 * `pNgay='2026-12-31'`, `pDest=''`, `pMau='01'`):
 *   - `pChiTieuCoSoLieu=0` → **94 dòng / 16 cột**
 *   - `pChiTieuCoSoLieu=1` → **42 dòng / 16 cột**
 *   - `pDest='X'` → 1 dòng / 1 cột (chế độ INSERT — KHÔNG dùng cho đọc)
 */
class Glrptbctc02 extends AbstractReport
{
    public ?string $pQd_cdkt = null;

    public ?string $pNgay = null;

    public ?string $pChiTieuCoSoLieu = null;

    public ?string $pMau = null;

    public ?string $pDest = null;

    /** Tiêu đề báo cáo. */
    public string $pTieu_de = 'BẢNG CÂN ĐỐI KẾ TOÁN';

    protected function initialiseFilters(): void
    {
        $this->pNgay ??= now()->toDateString();
        $this->pMau ??= '01';
        $this->pQd_cdkt ?: $this->pQd_cdkt = (string) (\CatalogService::company()?->qd_cdkt ?? '');
        $this->pDest ??= '';
        $this->pChiTieuCoSoLieu ??= '0';
    }

    protected function spClass(): string
    {
        return AsGLRptBCTC02::class;
    }

    /**
     * @return array<string,mixed>
     */
    public function procedurePayload(): array
    {
        return [
            'pma_cty' => (string) \CatalogService::company()->id,
            'pQd_cdkt' => $this->pQd_cdkt,
            'pNgay' => $this->pNgay,
            // chkChiTieuCoSoLieu.Checked — form goc gui boolean True/False
            'pChiTieuCoSoLieu' => (string) $this->pChiTieuCoSoLieu,
            'pMau' => $this->pMau,
            'pDest' => $this->pDest,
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
        return view('catalog::gl.rpt.glrptbctc02', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
