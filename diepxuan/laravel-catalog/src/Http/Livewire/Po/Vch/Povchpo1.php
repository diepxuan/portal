<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Po\Vch;

use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 065 — PO: Đơn đặt hàng mua (POVchPO1), menu 10.10.05.
 *
 * Route: `po.vch.povchpo1`.
 *
 * SP `asPOGetPH1` (pMa_cty, pStt_rec, pMa_ct, pStruct) **NÉM LỖI**
 * `The active result for the query contains no fields` (bảng POPH1 rỗng
 * KHÔNG trả cột — cùng bug task 127) → KHÔNG dùng được.
 *
 * → Màn hình đọc trực tiếp bảng `POPH1` (1 dòng cty 001) + `POCT1`
 *   (2 dòng chi tiết), đúng dữ liệu SP nhắm tới.
 */
class Povchpo1 extends Component
{
    public string $search = '';

    public ?string $selectedSttRec = null;

    public ?string $errorMessage = null;

    public function render(): View
    {
        try {
            $q = DB::connection('sqlsrv')->table('POPH1')->where('ma_cty', (string) \CatalogService::company()->id);
            if ('' !== $this->search) {
                $s = $this->search;
                $q->where(static function ($w) use ($s): void {
                    $w->where('so_ct', 'like', "%{$s}%")
                        ->orWhere('ma_kh', 'like', "%{$s}%")
                        ->orWhere('dien_giai', 'like', "%{$s}%");
                });
            }
            $rows = $q->orderByDesc('ngay_ct')->get();
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được đơn đặt hàng: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($r) => (object) [
            'stt_rec' => $r->stt_rec ?? '',
            'ma_ct' => $r->ma_ct ?? 'PO1',
            'so_ct' => $r->so_ct ?? '',
            'ngay_ct' => isset($r->ngay_ct) ? substr((string) $r->ngay_ct, 0, 10) : '',
            'ma_kh' => $r->ma_kh ?? '',
            'nguoi_gd' => $r->nguoi_gd ?? '',
            'dien_giai' => $r->dien_giai ?? '',
            'ma_nt' => $r->ma_nt ?? '',
            't_tien0' => $r->t_tien0 ?? 0,
            't_thue' => $r->t_thue ?? 0,
            't_tt' => $r->t_tt ?? 0,
        ]);

        // Chi tiết của chứng từ đang chọn (mặc định chứng từ đầu tiên)
        $chiTiet = collect();
        $sttRec = $this->selectedSttRec ?: ($items->first()->stt_rec ?? null);
        if (null !== $sttRec && '' !== $sttRec) {
            try {
                // Task 600 — ảnh `po1-don-hang-mua.webp` có lưới chi tiết **16 cột**:
                // Mã hàng, Tên hàng, Đvt, Kho, Vị trí, Tồn, Số lượng, Đơn giá VND,
                // Thành tiền VND, %VAT, VAT VND, Bộ phận, Phí, SPCT, Lô, Hợp đồng.
                // `asPOGetCT1` trả đủ các cột này (ton_kho từ Indmvt, ten_kho/ten_vitri/
                // ten_lo/ten_bp/ten_phi/ten_spct/ten_hd join sẵn). Ở đây đọc bảng POCT1
                // + join Indmvt để có ton_kho (wrapper `AsPOGetCt1` chưa dùng được do bug
                // `$paramObj` chưa khởi tạo — đã fix ở PR #777 task 584).
                $chiTiet = DB::connection('sqlsrv')->table('POCT1 as c')
                    ->where('c.ma_cty', (string) \CatalogService::company()->id)
                    ->where('c.stt_rec', $sttRec)
                    ->leftJoin('Indmvt as v', function ($j) {
                        $j->on('v.ma_cty', '=', 'c.ma_cty')->on('v.ma_vt', '=', 'c.ma_vt');
                    })
                    ->orderBy('c.stt_rec0')
                    ->select('c.*', 'v.ton_kho as v_ton_kho')
                    ->get()
                    ->map(static fn ($r) => (object) [
                        'stt_rec0' => $r->stt_rec0 ?? '',
                        'ma_vt' => $r->ma_vt ?? '',
                        'ten_vt' => $r->ten_vt ?? '',
                        'dvt' => $r->dvt ?? '',
                        'ma_kho' => $r->ma_kho ?? '',
                        'ma_vitri' => $r->ma_vitri ?? '',
                        'ton_kho' => $r->v_ton_kho ?? 0,
                        'so_luong' => $r->so_luong ?? 0,
                        'gia_nt0' => $r->gia_nt0 ?? 0,
                        'gia0' => $r->gia0 ?? 0,
                        'tien0' => $r->tien0 ?? 0,
                        'ts_gtgt' => $r->ts_gtgt ?? 0,
                        'thue_gtgt' => $r->thue_gtgt ?? 0,
                        'ma_bp' => $r->ma_bp ?? '',
                        'ma_phi' => $r->ma_phi ?? '',
                        'ma_spct' => $r->ma_spct ?? '',
                        'ma_lo' => $r->ma_lo ?? '',
                        'ma_hd' => $r->ma_hd ?? '',
                    ]);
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
