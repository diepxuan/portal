<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsGLRptBCTC01;
use Illuminate\Contracts\View\View;

/**
 * Task 323 — GL: Bảng cân đối số phát sinh (GLRptBCTC01).
 *
 * 🔑 RÀ SOÁT ẢNH `glrptbctc01-bang-can-do-so-phat-sinh-loc.webp` + form gốc
 * `frmGlRptBctc01.cs`:
 *   1. **Thiếu Mẫu báo cáo** + **Tiêu đề** ("BẢNG CÂN ĐỐI SỐ PHÁT SINH") —
 *      form gốc có `cboMau_bc` + `txtTieu_De`.
 *   2. Nhãn tiếng Việt: ảnh ghi **Kỳ báo cáo** (tháng + 01/12→31/12),
 *      **Tài khoản** (default 331), **In đến bậc** (default **9**),
 *      **Lên cho tk sổ cái** (checkbox), **Mã ngoại tệ** + radio VND/Ngoại tệ.
 *      Component trước dùng **tên tham số thô** (Ngay_ct1, Ngay_ct2, pBac_tk,
 *      pTk_sc...) và không có nhãn.
 *   3. 🔑 **`pTk_sc` = checkbox `chkTK_sc.Checked`** → boolean (`'1'`/`''`),
 *      KHÔNG phải chuỗi text; form gốc `LoadData()` gửi `chkTK_sc.Checked`.
 *   4. **`pBac_tk` default `'9'`** (ảnh: "In đến bậc" = 9).
 *
 * SP `asGLRptBCTC01` — **7 tham số**: `@pMa_cty, @Ngay_ct1, @Ngay_ct2, @pTk,
 * @pBac_tk, @pTk_sc, @pMa_nt` (wrapper đúng; default SP unclear).
 * `LoadData()` = (CompanyID, txtNgay1, txtNgay2, txtTk, txtBac, chkTK_sc.Checked,
 * txtMa_Nt).
 */
class Glrptbctc01 extends AbstractReport
{
    public ?string $Ngay_ct1 = null;

    public ?string $Ngay_ct2 = null;

    public ?string $pTk = null;

    public ?string $pBac_tk = null;

    public ?string $pTk_sc = null;

    public ?string $pMa_nt = null;

    /** Mẫu báo cáo (cboMau_bc). */
    public string $pMau = '01';

    /** Tiêu đề báo cáo (txtTieu_De). */
    public string $pTieu_de = 'BẢNG CÂN ĐỐI SỐ PHÁT SINH';

    protected function initialiseFilters(): void
    {
        $this->Ngay_ct1 ??= now()->startOfMonth()->toDateString();
        $this->Ngay_ct2 ??= now()->endOfMonth()->toDateString();
        $this->pTk ??= '331';
        $this->pBac_tk ??= '9';
        $this->pMa_nt ??= 'VND';
    }

    protected function spClass(): string
    {
        return AsGLRptBCTC01::class;
    }

    /**
     * @return array<string,mixed>
     */
    public function procedurePayload(): array
    {
        return [
            'pMa_cty' => (string) \CatalogService::company()->id,
            'Ngay_ct1' => $this->Ngay_ct1,
            'Ngay_ct2' => $this->Ngay_ct2,
            'pTk' => $this->pTk,
            'pBac_tk' => $this->pBac_tk,
            // chkTK_sc.Checked — form goc gui boolean True/False
            'pTk_sc' => (string) $this->pTk_sc,
            'pMa_nt' => $this->pMa_nt,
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
        return view('catalog::gl.rpt.glrptbctc01', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
