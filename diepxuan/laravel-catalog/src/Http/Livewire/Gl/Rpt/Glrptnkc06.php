<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsGLRptNKC06;
use Illuminate\Contracts\View\View;

/**
 * Task 336 — GL: Sổ chi tiết tài khoản (GLRptNKC06).
 *
 * 🔑 RÀ SOÁT ẢNH `glrptnkc06-so-chi-tiet-tai-khoan-loc.webp` + form gốc
 * `frmGlRptNkc06.cs`:
 *   1. **Thiếu Mẫu báo cáo + Tiêu đề** ("SỔ CHI TIẾT TÀI KHOẢN").
 *   2. Nhãn tiếng Việt: ảnh ghi **Kỳ báo cáo** (tháng + 01/12→31/12),
 *      **Tài khoản**, **Mã ngoại tệ** + radio VND/Ngoại tệ.
 *      Component trước dùng tên tham số thô (pNgay_ct1, pTk, pMa_Nt...).
 *   3. 🔑 **`Tài khoản` (pTk) BẮT BUỘC** — form gốc `ValidData()` =
 *      `ChkEmtyTextBox(txtTk)` → không nhập TK thì form không chạy.
 *      Portal trước đây không validate → nên thêm `validateReport()`.
 *
 * SP `asGLRptNKC06` — **5 tham số**: `@pMa_cty, @pNgay_ct1, @pNgay_ct2, @pTk,
 * @pMa_Nt`.
 * `LoadData()` = (CompanyID, txtNgay1, txtNgay2, txtTk, txtMa_Nt).
 */
class Glrptnkc06 extends AbstractReport
{
    public ?string $pNgay_ct1 = null;

    public ?string $pNgay_ct2 = null;

    public ?string $pTk = null;

    public ?string $pMa_Nt = null;

    /** Mẫu báo cáo (cboMau_bc). */
    public string $pMau = '01';

    /** Tiêu đề báo cáo (txtTieu_De). */
    public string $pTieu_de = 'SỔ CHI TIẾT TÀI KHOẢN';

    protected function initialiseFilters(): void
    {
        $this->pNgay_ct1 ??= now()->startOfMonth()->toDateString();
        $this->pNgay_ct2 ??= now()->endOfMonth()->toDateString();
        $this->pMa_Nt ??= 'VND';
    }

    /**
     * Form gốc ValidData(): Tài khoản BẮT BUỘC (ChkEmtyTextBox(txtTk)).
     */
    protected function validateReport(): void
    {
        $this->validate([
            'pTk' => ['required', 'string', 'max:20'],
        ], [
            'pTk.required' => 'Phải nhập Tài khoản.',
        ]);
    }

    protected function spClass(): string
    {
        return AsGLRptNKC06::class;
    }

    /**
     * @return array<string,mixed>
     */
    public function procedurePayload(): array
    {
        return [
            'pMa_cty' => (string) \CatalogService::company()->id,
            'pNgay_ct1' => $this->pNgay_ct1,
            'pNgay_ct2' => $this->pNgay_ct2,
            'pTk' => $this->pTk,
            'pMa_Nt' => $this->pMa_Nt,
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
        return view('catalog::gl.rpt.glrptnkc06', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
