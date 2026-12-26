<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Rpt;

use Diepxuan\Catalog\Http\Livewire\Rpt\AbstractReport;
use Diepxuan\Simba\StoredProcedures\AsGLRptNKC07;
use Illuminate\Contracts\View\View;

/**
 * Sổ chữ T của một tài khoản (GLRptNKC07, menu 02.25.23).
 *
 * Giao diện SimbaERP (ảnh `glrptnkc07-so-chi-tiet-cua-mot-tai-khoan-loc.webp`):
 *   Mẫu báo cáo `1. Sổ chữ T của một tài khoản`
 *   | Tiêu đề `SỔ CHỮ T CỦA MỘT TÀI KHOẢN`
 *   | Kỳ báo cáo (tháng 12 + 01/12–31/12/2026)
 *   | Tài khoản `331` | Mã ngoại tệ + radio VND/Ngoại tệ
 *
 * ⚠️ KHÔNG có field "Nhóm TK" — SP `asGLRptNKC07` chỉ có **5 tham số**:
 * `pMa_Cty`, `Ngay_ct1`, `Ngay_ct2`, `pTk`, `pMa_nt`.
 * `@pNhom_tk` đã bị **comment trong SP** (`--@pNhom_tk nvarchar(1)`), dù
 * `procedures.md` vẫn ghi. Filter cũ bind `wire:model="pNhom_tk"` vào property
 * KHÔNG tồn tại → nhập liệu mất hút (Livewire bỏ qua), không lỗi 500.
 *
 * SP 5 tham số — wrapper + payload + UI khớp.
 */
class Glrptnkc07 extends AbstractReport
{
    public string $Ngay_ct1 = '';

    public string $Ngay_ct2 = '';

    /** Tài khoản — mặc định 331 theo ảnh SimbaERP. */
    public string $pTk = '331';

    public string $pMa_nt = '';

    /** Mẫu báo cáo (sysReportInfo.ma_mau). */
    public string $pMau = '01';

    /** Tiêu đề báo cáo — theo ảnh SimbaERP. */
    public string $pTieu_de = 'SỔ CHỮ T CỦA MỘT TÀI KHOẢN';

    /** Radio chọn loại tiền: 'VND' hoặc 'NT' — điều khiển ô Mã ngoại tệ. */
    public string $pLoaiNt = 'VND';

    protected function spClass(): string
    {
        return AsGLRptNKC07::class;
    }

    /**
     * @return array<string,mixed>
     */
    public function procedurePayload(): array
    {
        return [
            'pMa_Cty' => (string) \CatalogService::company()->id,
            'Ngay_ct1' => $this->Ngay_ct1,
            'Ngay_ct2' => $this->Ngay_ct2,
            'pTk' => trim($this->pTk),
            'pMa_nt' => trim($this->pMa_nt),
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

        $this->Ngay_ct1 = (string) ($timer['from'] ?? now()->startOfMonth()->toDateString());
        $this->Ngay_ct2 = (string) ($timer['to'] ?? now()->toDateString());
    }

    public function updatedPLoaiNt(string $value): void
    {
        if ('VND' === $value) {
            $this->pMa_nt = '';
        }
    }

    public function render(): View
    {
        return view('catalog::gl.rpt.glrptnkc07', [
            'rows' => $this->rows,
            'columns' => $this->columns,
        ]);
    }
}
