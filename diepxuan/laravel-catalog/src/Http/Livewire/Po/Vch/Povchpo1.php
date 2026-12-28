<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Po\Vch;

use Diepxuan\Simba\StoredProcedures\AsPOGetCT1;
use Diepxuan\Simba\StoredProcedures\AsPOGetPH1;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 065 + 582 — PO: Đơn đặt hàng mua `PO1` (menu 10.10.05).
 *
 * Truoc (task 065): `asPOGetPH1` wrapper ném "The active result for the query
 * contains no fields" (SP tạo temp table `#POPH1` rồi SELECT → ProcedureCaller
 * chỉ đọc result set đầu) → component phải **đọc trực tiếp bảng `POPH1`/`POCT1`**
 * bằng DB facade (trái AGENTS.md §2 "ưu tiên Stored Procedure gốc").
 *
 * Nay wrapper **`AsPOGetPH1`** đã sửa (đọc hết result set qua `nextRowset`) →
 * component dùng lại **SP gốc**:
 *  - `asPOGetPH1` (`@pMa_cty, @pStt_rec, @pMa_ct, @pStruct`) → **1 dòng cty 001**
 *    (36 cột: chon, ma_cty, stt_rec, ma_ct, ma_kh, ten_kh, dia_chi, nguoi_gd,
 *    dien_giai, so_ct, ngay_ct, ... t_tt, cdate, cuser, ldate, luser)
 *  - `asPOGetCT1` (`@pMa_cty, @pStt_rec, @pStt_rec0, @pStruct`) → **2 dòng** chi tiết
 *  - **SP trả TOP 1** (`select top 1 * into #POPH1 ... order by ngay_ct desc`)
 *    → danh sách chỉ có chứng từ mới nhất (giống ảnh SimbaERP luôn mở chứng từ
 *    cuối); cần danh sách đầy đủ thì lọc `pStt_rec` cụ thể.
 *
 * Ảnh `po1-don-hang-mua.webp`: header Mã NCC, Địa chỉ, Người bán, Ngày đơn hàng,
 * Số đơn hàng, Diễn giải, Trạng thái, Mã thanh toán, Tỷ giá; lưới chi tiết
 * Mã hàng, Tên hàng, Đvt, Kho, Vị trí, Tồn, Số lượng, Đơn giá VND, Thành tiền
 * VND, %VAT, VAT VND, Bộ phận, Phí, SPCT, Lô; nút **Mới · In · Sửa · Xoá**.
 */
class Povchpo1 extends Component
{
    public string $search = '';

    public ?string $selectedSttRec = null;

    public ?string $errorMessage = null;

    public function render(): View
    {
        try {
            $rows = AsPOGetPH1::call([
                'pMa_cty' => (string) \CatalogService::company()->id,
                'pStt_rec' => '',
                'pMa_ct' => 'PO1',
                'pStruct' => '0',
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được đơn đặt hàng: '.$e->getMessage();
        }

        $items = collect($rows)->map(static function ($r) {
            // Wrapper AsPOGetPH1 trả MẢNG (PDO FETCH_ASSOC) — không phải object.
            $a = is_array($r) ? $r : (array) $r;

            return (object) [
                'stt_rec' => $a['stt_rec'] ?? '',
                'so_ct' => $a['so_ct'] ?? '',
                'ngay_ct' => $a['ngay_ct'] ?? '',
                'ma_kh' => $a['ma_kh'] ?? '',
                'ten_kh' => $a['ten_kh'] ?? '',
                'nguoi_gd' => $a['nguoi_gd'] ?? '',
                'dien_giai' => $a['dien_giai'] ?? '',
                't_tien0' => $a['t_tien0'] ?? 0,
                't_thue' => $a['t_thue'] ?? 0,
                't_tt' => $a['t_tt'] ?? 0,
            ];
        });

        if ('' !== trim($this->search)) {
            $s = mb_strtolower($this->search);
            $items = $items->filter(static fn ($it) => str_contains(mb_strtolower((string) $it->so_ct), $s)
                || str_contains(mb_strtolower((string) $it->ma_kh), $s)
                || str_contains(mb_strtolower((string) $it->ten_kh), $s)
                || str_contains(mb_strtolower((string) $it->dien_giai), $s))->values();
        }

        // Chi tiết của chứng từ đang chọn (mặc định chứng từ đầu tiên)
        $chiTiet = collect();
        $sttRec = $this->selectedSttRec ?: ($items->first()->stt_rec ?? null);
        if (null !== $sttRec && '' !== $sttRec) {
            try {
                $chiTiet = collect(AsPOGetCT1::call([
                    'pMa_cty' => (string) \CatalogService::company()->id,
                    'pStt_rec' => $sttRec,
                    'pStt_rec0' => '',
                    'pStruct' => '0',
                ]))->map(static function ($r) {
                    $a = is_array($r) ? $r : (array) $r;

                    return (object) [
                        'stt_rec0' => $a['stt_rec0'] ?? '',
                        'ma_vt' => $a['ma_vt'] ?? '',
                        'ten_vt' => $a['ten_vt'] ?? '',
                        'dvt' => $a['dvt'] ?? '',
                        'ma_kho' => $a['ma_kho'] ?? '',
                        'so_luong' => $a['so_luong'] ?? 0,
                        'gia_nt0' => $a['gia_nt0'] ?? 0,
                        'tien0' => $a['tien0'] ?? 0,
                        'ts_gtgt' => $a['ts_gtgt'] ?? 0,
                        'thue_gtgt' => $a['thue_gtgt'] ?? 0,
                        'ma_bp' => $a['ma_bp'] ?? '',
                        'ma_phi' => $a['ma_phi'] ?? '',
                        'ma_spct' => $a['ma_spct'] ?? '',
                        'ma_lo' => $a['ma_lo'] ?? '',
                    ];
                });
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return view('catalog::po.vch.povchpo1', [
            'items' => $items,
            'total' => $items->count(),
            'chiTiet' => $chiTiet,
        ])->layout('catalog::layouts.app');
    }

    public function selectVoucher(string $sttRec): void
    {
        $this->selectedSttRec = $sttRec;
    }
}
