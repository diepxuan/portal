{{-- Điều chỉnh khấu hao tài sản — FAAdjustKHTS (task 514, menu 20.10.26).
     Nguồn: sysDictionaryComplexInfo MA_FADCKH → FAKHTS → asFAGetKhTs. --}}
<div class="fa-faadjustkhts-container w-full">
    <x-head-title>{{ 'Điều chỉnh khấu hao tài sản' }}</x-head-title>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Điều chỉnh khấu hao tài sản</h2>
            <p class="text-sm text-gray-600">FAAdjustKHTS — menu 20.10.26</p>
        </div>
    </x-slot>

    <div class="mt-4 flex flex-wrap items-end gap-3">
        <div class="w-full max-w-xs">
            <label class="block text-xs font-medium text-gray-600">Mã tài sản</label>
            <input type="text" wire:model.live.debounce.300ms="pMa_ts" placeholder="TS001..."
                class="mt-1 w-full rounded-md border-gray-300 py-2 pl-3 text-sm shadow-sm" />
        </div>
        <div class="w-24">
            <label class="block text-xs font-medium text-gray-600">Năm</label>
            <input type="number" wire:model.live.debounce.300ms="pNam"
                class="mt-1 w-full rounded-md border-gray-300 py-2 pl-3 text-sm shadow-sm" />
        </div>
        <div class="w-24">
            <label class="block text-xs font-medium text-gray-600">Tháng</label>
            <input type="number" wire:model.live.debounce.300ms="pThang" min="1" max="12"
                class="mt-1 w-full rounded-md border-gray-300 py-2 pl-3 text-sm shadow-sm" />
        </div>
        <span class="ml-auto text-xs text-gray-500">{{ $total }} kết quả</span>
    </div>

    @if ($errorMessage)
        <div class="mt-3 rounded border border-red-200 bg-red-50 p-3 text-sm text-red-700">{{ $errorMessage }}</div>
    @endif

    <div class="mt-4 overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">#</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Mã TS</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Tên tài sản</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Mã đánh giá</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500">Nguyên giá</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500">KH tháng</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500">GT đã KH</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500">GT còn lại</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-center font-medium text-gray-500">Sửa KH</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr class="hover:bg-sky-50" wire:key="faadjustkhts-{{ $item->ma_ts }}-{{ $item->ma_ts_tgng }}-{{ $item->nam }}-{{ $item->thang }}">
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-500">{{ $loop->iteration }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->ma_ts }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-medium text-gray-900">{{ $item->ten_ts }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->ma_ts_tgng }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right tabular-nums">{{ number_format((float) $item->t_ng_gia, 2) }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right tabular-nums">{{ number_format((float) $item->t_kh_th, 2) }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right tabular-nums">{{ number_format((float) $item->t_gt_da_kh, 2) }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right tabular-nums">{{ number_format((float) $item->t_gt_cl, 2) }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-center">{{ $item->sua_kh ? 'x' : '' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="px-3 py-8 text-center text-gray-500">Không có điều chỉnh khấu hao nào.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
