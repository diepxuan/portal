<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsGLRptBCPT08;
use Illuminate\Contracts\View\View;

/**
 * Task 322 — GL: Phân tích các chỉ tiêu tài chính (GLRptBCPT08).
 *
 * 🔑 RÀ SOÁT ẢNH `glrptbcpt08-phan-tich-chi-tieu-tai-chinh-loc.webp` + form gốc
 * `frmGlRptBcpt08.cs`:
 *   1. **Thiếu Mẫu báo cáo + Tiêu đề** ("BÁO CÁO PHÂN TÍCH CHỈ TIÊU TÀI CHÍNH").
 *   2. Nhãn tiếng Việt: ảnh ghi **Kỳ báo cáo** (tháng + 01/01→31/01).
 *      Component trước dùng tên tham số thô (pNgay1, pNgay2).
 *   3. Form gốc có nút **KB Công thức** (cmdBS — chưa port, xem KB Công thức plan).
 *
 * ⚠️ Form gốc `LoadData()` gửi 5 giá trị (CompanyID, txtNgay1, txtNgay2,
 * `ma_mau`, `txtMa_Nt`) nhưng SP `asGLRptBCPT08` chỉ khai báo **3 tham số**
 * (`@pma_cty, @pNgay1, @pNgay2`) → **form .NET cũng sẽ lỗi thừa tham số** nếu gọi
 * trực tiếp; có thể bản cũ hơn của SP. Portal giữ đúng 3 tham số SP thật.
 */
class Glrptbcpt08 extends AbstractReport
{
    public ?string $pNgay1 = null;

    public ?string $pNgay2 = null;

    /** Mẫu báo cáo (cboMau_bc). */
    public string $pMau = '01';

    /** Tiêu đề báo cáo (txtTieu_De). */
    public string $pTieu_de = 'BÁO CÁO PHÂN TÍCH CHỈ TIÊU TÀI CHÍNH';

    protected function initialiseFilters(): void
    {
        $this->pNgay1 ??= now()->startOfMonth()->toDateString();
        $this->pNgay2 ??= now()->endOfMonth()->toDateString();
    }

    protected function spClass(): string
    {
        return AsGLRptBCPT08::class;
    }

    /**
     * @return array<string,mixed>
     */
    public function procedurePayload(): array
    {
        return [
            'pma_cty' => (string) \CatalogService::company()->id,
            'pNgay1' => $this->pNgay1,
            'pNgay2' => $this->pNgay2,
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
        return view('catalog::gl.rpt.glrptbcpt08', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
