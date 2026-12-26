<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsGLRptBCT02;
use Illuminate\Contracts\View\View;

/**
 * Bảng kê hoá đơn, chứng từ HHDV bán ra (GLRptBCT02, menu 02.40.05).
 *
 * Giao diện SimbaERP (ảnh `glrptbct02-bang-ke-hoa-don-ban-ra-loc.webp`
 * + form gốc `frmGLRptBCT02.cs`):
 *   Mẫu báo cáo `1. Bảng kê hoá đơn, chứng từ hàng hoá, dịch vụ bán ra`
 *   | Tiêu đề `BẢNG KÊ HOÁ ĐƠN, CHỨNG TỪ HÀNG HOÁ, DỊCH VỤ BÁN RA`
 *   | Kỳ báo cáo (tháng 12 + 01/12–31/12/2026)
 *   | **Thuế suất `0.00`** | **Tài khoản thuế `331`** | **Tài khoản đ/ư**
 *   | **Mã bộ phận**
 *
 * Tham số SP `asGLRptBCT02` — **6**: `@pMa_cty, @pNgay1, @pNgay2, @pThue_suat,
 * @pTk, @pTk_du`. Form gốc còn gửi `pMa_bp` + `cboMau_bc.SelectedIndex`, nhưng
 * **SP không có** 2 tham số đó (đã kiểm `INFORMATION_SCHEMA.PARAMETERS`) →
 * Portal giữ ô "Mã bộ phận" và "Mẫu báo cáo" là **UI-only**.
 *
 * ⚠️ Thuế suất mặc định **0.00** theo form gốc (`txtThue_suat.Text = "0.00"`)
 * + ảnh; trước đây component để `10` → sai mặc định.
 */
class Glrptbct02 extends AbstractReport
{
    public string $pNgay1 = '';

    public string $pNgay2 = '';

    /** Thuế suất — mặc định 0.00 theo ảnh + form gốc. */
    public float $pThue_suat = 0.0;

    /** Tài khoản thuế (SP `@pTk`) — mặc định 331 theo ảnh. */
    public string $pTk = '331';

    /** Tài khoản đ/ư (SP `@pTk_du`). */
    public string $pTk_du = '';

    /** Mã bộ phận — UI-only (SP không có tham số @pMa_bp). */
    public string $pMa_bp = '';

    /** Mẫu báo cáo (sysReportInfo.ma_mau). */
    public ?string $pMau = '01';

    /** Tiêu đề báo cáo — theo ảnh SimbaERP. */
    public string $pTieu_de = 'BẢNG KÊ HOÁ ĐƠN, CHỨNG TỪ HÀNG HOÁ, DỊCH VỤ BÁN RA';

    protected function spClass(): string
    {
        return AsGLRptBCT02::class;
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
            'pThue_suat' => $this->pThue_suat,
            'pTk' => trim($this->pTk),
            'pTk_du' => trim($this->pTk_du),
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

    public function render(): View
    {
        return view('catalog::gl.rpt.glrptbct02', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
