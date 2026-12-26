<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\So\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsARRptBCCN02;
use Illuminate\Contracts\View\View;

/**
 * Bảng cân đối phát sinh công nợ một tài khoản (ARRptBCCN02, menu 06.20.06).
 *
 * Giao diện SimbaERP (ảnh `arrptbccn02-bang-can-doi-phat-sinh-cong-no-loc.webp`
 * + form gốc `frmARRptBCCN02.cs`):
 *   Mẫu báo cáo `1. Bảng cân đối phát sinh công nợ một tài khoản`
 *   | Tiêu đề `BẢNG CÂN ĐỐI PHÁT SINH CÔNG NỢ MỘT TÀI KHOẢN`
 *   | Kỳ báo cáo (tháng 12 + 01/12–31/12/2026)
 *   | Tài khoản | Mã khách hàng | **P.Loại KH1** | **P.Loại KH2** | **P.Loại KH3**
 *   | **Thứ tự phân loại** (3 ô số: Order1/2/3) | Mã ngoại tệ + radio VND/Ngoại tệ
 *
 * 🔑 BUG ĐÃ SỬA (2026-12-26): filter có 2 ô **`pSysMsg1` / `pSysMsg2`** bind vào
 * property **không tồn tại** — chúng là **message SP** (`@pSysMsg1` = '#SMRpt_TC'
 * trong SP), không phải ô nhập liệu (bug im lặng: ô "nhập" vô dụng).
 * Đã xoá; thêm field theo ảnh.
 *
 * SP `asARRptBCCN02` (12 tham số): `@pGroup1/2/3 NVARCHAR(1)='0'` —
 * **phải là `0`/`1`**, nếu truyền `''` SP báo lỗi
 * `Invalid column name 'ma_plkh'` (SP ghép tên cột `'ma_plkh' + @pGroup1`).
 * `0/0/0` kỳ 2026 TK 131 → **310 dòng / 25 cột**.
 */
class Arrptbccn02 extends AbstractReport
{
    public string $pNgay1 = '';

    public string $pNgay2 = '';

    /** Tài khoản — mặc định 131 (SP default). */
    public string $pTk = '131';

    public string $pMa_kh = '';

    public string $pMa_plkh1 = '';

    public string $pMa_plkh2 = '';

    public string $pMa_plkh3 = '';

    public string $pMa_nt = '';

    /** Thứ tự phân loại 1 (0/1). */
    public string $pGroup1 = '0';

    /** Thứ tự phân loại 2 (0/1). */
    public string $pGroup2 = '0';

    /** Thứ tự phân loại 3 (0/1). */
    public string $pGroup3 = '0';

    /** Mẫu báo cáo (sysReportInfo.ma_mau). */
    public ?string $pMau = '01';

    /** Tiêu đề báo cáo — theo ảnh SimbaERP. */
    public string $pTieu_de = 'BẢNG CÂN ĐỐI PHÁT SINH CÔNG NỢ MỘT TÀI KHOẢN';

    /** Radio chọn loại tiền: 'VND' hoặc 'NT' — điều khiển ô Mã ngoại tệ. */
    public string $pLoaiNt = 'VND';

    protected function spClass(): string
    {
        return AsARRptBCCN02::class;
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
            'pTk' => trim($this->pTk),
            'pMa_kh' => trim($this->pMa_kh),
            'pMa_plkh1' => trim($this->pMa_plkh1),
            'pMa_plkh2' => trim($this->pMa_plkh2),
            'pMa_plkh3' => trim($this->pMa_plkh3),
            'pMa_nt' => trim($this->pMa_nt),
            // SP ghep ten cot 'ma_plkh' + @pGroupN -> BAT BUOC '0' hoac '1'
            'pGroup1' => '1' === $this->pGroup1 ? '1' : '0',
            'pGroup2' => '1' === $this->pGroup2 ? '1' : '0',
            'pGroup3' => '1' === $this->pGroup3 ? '1' : '0',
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

    /** Gioi han 300 dong — SP tra 310 dong / 25 cot. */
    public function submit(): void
    {
        parent::submit();

        if (count($this->rows) > 300) {
            $this->rows = array_slice($this->rows, 0, 300);
        }
    }

    public function render(): View
    {
        return view('catalog::so.rpt.arrptbccn02', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
