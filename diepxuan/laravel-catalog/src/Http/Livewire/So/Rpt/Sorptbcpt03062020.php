<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\So\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsSORptBCPT03;
use Illuminate\Contracts\View\View;

/**
 * Báo cáo chi tiết lãi lỗ theo mặt hàng (SORptBCPT03, menu 06.20.20).
 *
 * Giao diện SimbaERP (ảnh `sorptbcpt03-chi-tiet-lai-lo-mat-hang-loc.webp`
 * + form gốc `frmSORptBCPT03.cs`):
 *   Mẫu báo cáo `1. Báo cáo chi tiết lãi lỗ theo mặt hàng`
 *   | Tiêu đề `BÁO CÁO CHI TIẾT LÃI LỖ THEO MẶT HÀNG`
 *   | Kỳ báo cáo (tháng 12 + 01/12–31/12/2026)
 *   | Khách hàng | P.Loại 1/2/3 | Hợp đồng | Nhóm hợp đồng
 *   | Mã vật tư | Nhóm vật tư | Mã kho | Mã bộ phận | Mã NVKD
 *   | **TK CP bán hàng** [641] + radio Nợ/Có | **TK DƯ** 
 *   | **TK CP QLDN** [642] + radio Nợ/Có | **TK DƯ**
 *   | **Trừ** [x] Hàng bán trả lại | Mã ngoại tệ + radio VND/Ngoại tệ
 *
 * 🔑 BUG ĐÃ SỬA (2026-12-26): wrapper `AsSORptBCPT03` gửi **24/29** tham số —
 * thiếu `pTkCP_QL, pPsNc_BH, pPsNc_QL, pTKCP_BH_DU, pTKCP_QL_DU`; component chỉ
 * khai báo 24 property, filter bind thêm **8 property không tồn tại**
 * (`pTkCP_QL`, `pPsNc_BH`, `pPsNc_QL`, `pTKCP_BH_DU`, `pTKCP_QL_DU`,
 * `pSysMsg1`, `pSysMsg2`, `ParamDefines`, `pKhuyen_mai`, `pTong_Dt`,
 * `p641`, `p642`) → nhiều ô lọc vô dụng.
 *
 * SP `asSORptBCPT03` (29 tham số) — thứ tự khớp `LoadData()` form gốc.
 * `@pPsNc_BH`/`@pPsNc_QL` là cờ Nợ/Có (BIT) cho 2 TK chi phí.
 * ⚠️ `@pkhuyen_mai, @pTra_ck, @pHang_ban, @pTra_lai` là **checkbox BIT**
 * (form gốc `ChkKhuyen_mai.Checked`…).
 */
class Sorptbcpt03062020 extends AbstractReport
{
    public string $pNgay1 = '';

    public string $pNgay2 = '';

    public string $pMa_kh = '';

    public string $pMa_nhkh = '';

    public string $pMa_vt = '';

    public string $pMa_nhvt = '';

    public string $pMa_kho = '';

    public string $pMa_bp = '';

    public string $pMa_nvkd = '';

    public string $pMa_hd = '';

    public string $pMa_nhhd = '';

    public string $pMa_plkh1 = '';

    public string $pMa_plkh2 = '';

    public string $pMa_plkh3 = '';

    public string $pMa_plvt1 = '';

    public string $pMa_plvt2 = '';

    public string $pMa_plvt3 = '';

    /** Khuyến mãi (checkbox BIT). */
    public string $pkhuyen_mai = '0';

    /** Trả chứng khoán (checkbox BIT). */
    public string $pTra_ck = '0';

    /** Hàng bán (checkbox BIT). */
    public string $pHang_ban = '0';

    /** Hàng bán trả lại (checkbox BIT). */
    public string $pTra_lai = '0';

    public string $pMa_nt = '';

    /** TK chi phí bán hàng — mặc định 641 theo ảnh. */
    public string $pTkCP_BH = '641';

    /** TK chi phí QLDN — mặc định 642 theo ảnh. */
    public string $pTkCP_QL = '642';

    /** Cờ Nợ/Có cho TK CP bán hàng (radio Nợ / Có). */
    public string $pPsNc_BH = '0';

    /** Cờ Nợ/Có cho TK CP QLDN (radio Nợ / Có). */
    public string $pPsNc_QL = '0';

    /** TK DƯ chi phí bán hàng. */
    public string $pTKCP_BH_DU = '';

    /** TK DƯ chi phí QLDN. */
    public string $pTKCP_QL_DU = '';

    /** Mẫu báo cáo (sysReportInfo.ma_mau). */
    public ?string $pMau = '01';

    /** Tiêu đề báo cáo — theo ảnh SimbaERP. */
    public string $pTieu_de = 'BÁO CÁO CHI TIẾT LÃI LỖ THEO MẶT HÀNG';

    /** Radio chọn loại tiền: 'VND' hoặc 'NT' — điều khiển ô Mã ngoại tệ. */
    public string $pLoaiNt = 'VND';

    protected function spClass(): string
    {
        return AsSORptBCPT03::class;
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
            'pMa_kh' => trim($this->pMa_kh),
            'pMa_nhkh' => trim($this->pMa_nhkh),
            'pMa_vt' => trim($this->pMa_vt),
            'pMa_nhvt' => trim($this->pMa_nhvt),
            'pMa_kho' => trim($this->pMa_kho),
            'pMa_bp' => trim($this->pMa_bp),
            'pMa_nvkd' => trim($this->pMa_nvkd),
            'pMa_hd' => trim($this->pMa_hd),
            'pMa_nhhd' => trim($this->pMa_nhhd),
            'pMa_plkh1' => trim($this->pMa_plkh1),
            'pMa_plkh2' => trim($this->pMa_plkh2),
            'pMa_plkh3' => trim($this->pMa_plkh3),
            'pMa_plvt1' => trim($this->pMa_plvt1),
            'pMa_plvt2' => trim($this->pMa_plvt2),
            'pMa_plvt3' => trim($this->pMa_plvt3),
            'pkhuyen_mai' => '1' === $this->pkhuyen_mai ? 1 : 0,
            'pTra_ck' => '1' === $this->pTra_ck ? 1 : 0,
            'pHang_ban' => '1' === $this->pHang_ban ? 1 : 0,
            'pTra_lai' => '1' === $this->pTra_lai ? 1 : 0,
            'pMa_nt' => trim($this->pMa_nt),
            'pTkCP_BH' => trim($this->pTkCP_BH),
            'pTkCP_QL' => trim($this->pTkCP_QL),
            'pPsNc_BH' => '1' === $this->pPsNc_BH ? 1 : 0,
            'pPsNc_QL' => '1' === $this->pPsNc_QL ? 1 : 0,
            'pTKCP_BH_DU' => trim($this->pTKCP_BH_DU),
            'pTKCP_QL_DU' => trim($this->pTKCP_QL_DU),
        ];
    }

    public function mount(?string $module = null, ?string $kind = null, ?string $slug = null): void
    {
        parent::mount($module, $kind, $slug);

        $this->syncTimer();
    }

    /**
     * Dong bo ky bao cao tu bo chon ky (component.timer).
     */
    private function syncTimer(): void
    {
        $timer = \CatalogService::timer();

        $this->pNgay1 = (string) ($timer['from'] ?? now()->startOfMonth()->toDateString());
        $this->pNgay2 = (string) ($timer['to'] ?? now()->toDateString());
    }

    public function updatedPLoaiNt(string $value): void
    {
        if ('VND' === $value) {
            $this->pMa_nt = '';
        }
    }

    public function render(): View
    {
        return view('catalog::so.rpt.sorptbcpt03062020', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
