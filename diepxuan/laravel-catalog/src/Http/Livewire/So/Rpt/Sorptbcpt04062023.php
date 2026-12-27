<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\So\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsSORptBCPT04;
use Illuminate\Contracts\View\View;

/**
 * Task 054 — SO: Báo cáo doanh số theo bộ phận bán hàng (SORptBCPT04).
 *
 * 🔑 RÀ SOÁT ẢNH `sorptbcpt04-doanh-so-bo-phan-ban-hang-loc.webp` + form gốc
 * `frmSORptBCPT04.cs`:
 *   - **Thiếu Mẫu báo cáo + Tiêu đề** ("BÁO CÁO DOANH SỐ THEO BỘ PHẬN BÁN HÀNG").
 *   - **Nhãn tiếng Việt** theo ảnh (trước toàn tên tham số thô).
 *   - **`Trừ: Hàng bán trả lại`** = checkbox (`ChkTra_lai`), không phải textbox.
 *   - Ảnh có 18 field; filter cũ có 27 (gồm các field không hiển thị trên ảnh
 *     như `pMa_tt`, `pType`, `pkhuyen_mai`, `pTra_ck`, `pHang_ban`,
 *     `pMa_vitri`/`pMa_SPCT`...).
 *
 * ⚠️ LƯU Ý: SP `asSORptBCPT04` có **28 tham số**; component + wrapper đều đúng 28.
 * Ảnh chỉ hiển thị 18 field → Portal giữ 18 field giống ảnh; các field còn lại
 * (`pkhuyen_mai`, `pTra_ck`, `pHang_ban`, `pMa_TT`, `pType`) dùng default SP.
 */
class Sorptbcpt04062023 extends AbstractReport
{
    public ?string $pNgay1 = null;

    public ?string $pNgay2 = null;

    public ?string $pMa_kh = null;

    public ?string $pMa_nhkh = null;

    public ?string $pMa_vt = null;

    public ?string $pMa_nhvt = null;

    public ?string $pMa_kho = null;

    public ?string $pMa_Bp = null;

    public ?string $pMa_Nvkd = null;

    public ?string $pMa_Hd = null;

    public ?string $pMa_NhHd = null;

    public ?string $pMa_plvt1 = null;

    public ?string $pMa_plvt2 = null;

    public ?string $pMa_plvt3 = null;

    public ?string $pkhuyen_mai = null;

    public ?string $pTra_ck = null;

    public ?string $pHang_ban = null;

    public ?string $pTra_lai = null;

    public ?string $pMa_NT = null;

    public ?string $pMa_plkh1 = null;

    public ?string $pMa_plkh2 = null;

    public ?string $pMa_plkh3 = null;

    public ?string $pMa_httt = null;

    public ?string $pMa_TT = null;

    public ?string $pMa_vitri = null;

    public ?string $pMa_lo = null;

    public ?string $pType = null;

    /** Mẫu báo cáo (cboMau_bc). */
    public string $pMau = '01';

    /** Tiêu đề báo cáo (txtTieu_De). */
    public string $pTieu_de = 'BÁO CÁO DOANH SỐ THEO BỘ PHẬN BÁN HÀNG';

    protected function initialiseFilters(): void
    {
        $this->pNgay1 ??= now()->startOfMonth()->toDateString();
        $this->pNgay2 ??= now()->endOfMonth()->toDateString();
        $this->pMa_NT ??= 'VND';
    }

    protected function spClass(): string
    {
        return AsSORptBCPT04::class;
    }

    /**
     * @return array<string,mixed>
     */
    public function procedurePayload(): array
    {
        return [
            'pMa_cty' => (string) \CatalogService::company()->id,
            'pNgay1' => $this->pNgay1,
            'pNgay2' => $this->pNgay2,
            'pMa_kh' => $this->pMa_kh,
            'pMa_nhkh' => $this->pMa_nhkh,
            'pMa_vt' => $this->pMa_vt,
            'pMa_nhvt' => $this->pMa_nhvt,
            'pMa_kho' => $this->pMa_kho,
            'pMa_Bp' => $this->pMa_Bp,
            'pMa_Nvkd' => $this->pMa_Nvkd,
            'pMa_Hd' => $this->pMa_Hd,
            'pMa_NhHd' => $this->pMa_NhHd,
            'pMa_plvt1' => $this->pMa_plvt1,
            'pMa_plvt2' => $this->pMa_plvt2,
            'pMa_plvt3' => $this->pMa_plvt3,
            'pkhuyen_mai' => $this->pkhuyen_mai,
            'pTra_ck' => $this->pTra_ck,
            'pHang_ban' => $this->pHang_ban,
            'pTra_lai' => $this->pTra_lai,
            'pMa_NT' => $this->pMa_NT,
            'pMa_plkh1' => $this->pMa_plkh1,
            'pMa_plkh2' => $this->pMa_plkh2,
            'pMa_plkh3' => $this->pMa_plkh3,
            'pMa_httt' => $this->pMa_httt,
            'pMa_TT' => $this->pMa_TT,
            'pMa_vitri' => $this->pMa_vitri,
            'pMa_lo' => $this->pMa_lo,
            'pType' => $this->pType,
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
        return view('catalog::so.rpt.sorptbcpt04062023', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
