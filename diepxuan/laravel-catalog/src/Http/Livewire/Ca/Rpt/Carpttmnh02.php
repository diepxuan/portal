<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Ca\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsCARptTMNH02;
use Illuminate\Contracts\View\View;

/**
 * Sổ tiền gửi ngân hàng (CARptTMNH02) — menu 04.20.05.
 *
 * Nguồn: sysReportInfo menuid=04.20.05, ma_mau=01, sp=asCARptTMNH02,
 *        rpt=CATMNH021.rpt. 5 tham số SP: pMa_Cty, pTk, pNgay1, pNgay2, pMaNt.
 *
 * Giao diện SimbaERP (ảnh `carpttmnh02-so-tien-gui-ngan-hang.webp` + form gốc
 * frmCARptTMNH02):
 *   Mẫu báo cáo `1. Sổ tiền gửi ngân hàng` | Tiêu đề `SỔ TIỀN GỬI NGÂN HÀNG`
 *   | Kỳ báo cáo (tháng 1 + 01/01–31/01/2026)
 *   | **Tài khoản `112`** | **Mã ngoại tệ** + radio VND/Ngoại tệ.
 *
 * ⚠️ BUG ĐÃ SỬA (2026-12-26):
 *   - `pTk` mặc định **`331` (SAI — TK phải trả)** → phải **`112`** (TK tiền gửi
 *     ngân hàng) theo **`sysMenu.par2`** của menu 04.20.05 = **`112`** + ảnh.
 *     (Form gốc `frmCARptTMNH01` dòng 240: `txtTk.Text = MyMenuInfo.par2` cũng
 *     xác nhận mẫu số này — 04.20.02 par2=111, 04.20.05 par2=112.)
 *   - `pNgay1`/`pNgay2` để `null` → SP **SQL ERROR**:
 *     *"Cannot insert the value NULL into column 'Ngay_ct', table 'tempdb.dbo....'"*
 *   - thiếu Mẫu báo cáo / Tiêu đề / `component.timer`
 *   - Dữ liệu thật (cty 001, kỳ 2026-01): `pTk='112'` → 81 dòng; `''` → 5245
 *     → cap 300.
 */
class Carpttmnh02 extends AbstractReport
{
    /** Tài khoản — mặc định 112 theo `sysMenu.par2` (menu 04.20.05) + ảnh. */
    public string $pTk = '112';

    public string $pNgay1 = '';

    public string $pNgay2 = '';

    public string $pMa_Nt = 'VND';

    /** Radio chọn loại tiền: 'VND' hoặc 'NT' — điều khiển ô Mã ngoại tệ. */
    public string $pLoaiNt = 'VND';

    /** Mẫu báo cáo (sysReportInfo.ma_mau). */
    public ?string $pMau = '01';

    /** Tiêu đề báo cáo — theo ảnh SimbaERP. */
    public string $pTieu_de = 'SỔ TIỀN GỬI NGÂN HÀNG';

    protected function spClass(): string
    {
        return AsCARptTMNH02::class;
    }

    /**
     * @return array<string,mixed>
     */
    public function procedurePayload(): array
    {
        return [
            'pMa_Cty' => (string) \CatalogService::company()->id,
            'pTk' => trim($this->pTk),
            'pNgay1' => $this->pNgay1,
            'pNgay2' => $this->pNgay2,
            'pMaNt' => trim($this->pMa_Nt),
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
        // Chọn VND -> khoá ô mã ngoại tệ và đặt 'VND'.
        // Chọn Ngoại tệ -> mở ô để nhập mã (giữ nguyên nếu đã nhập).
        if ('VND' === $value) {
            $this->pMa_Nt = 'VND';
        } elseif ('VND' === $this->pMa_Nt) {
            $this->pMa_Nt = '';
        }
    }

    /**
     * SP tra 5245 dong (pTk='') -> gioi han 300 dong cho UI.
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
        return view('catalog::ca.rpt.carpttmnh02', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
