{{-- Sổ công cụ dụng cụ — FADMCC (task 515, menu 20.15.02).
     Nguồn: sysDictionaryComplexInfo MA_CC → FADMCC → asFaGetDMCC. --}}
<div class="fa-fadmcc-container w-full">
    <x-head-title>{{ 'Sổ công cụ dụng cụ' }}</x-head-title>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Sổ công cụ dụng cụ</h2>
            <p class="text-sm text-gray-600">FADMCC — menu 20.15.02</p>
        </div>
    </x-slot>

    <div class="mt-4 flex items-center gap-4">
        <input type="text" wire:model.live.debounce.300ms="pMa_cc" placeholder="Mã / tên công cụ..."
            class="w-full max-w-md rounded-md border-gray-300 py-2 pl-3 pr-10 text-sm shadow-sm" />
        <span class="text-xs text-gray-500">{{ $total }} kết quả</span>
    </div>

    @if ($errorMessage)
        <div class="mt-3 rounded border border-red-200 bg-red-50 p-3 text-sm text-red-700">{{ $errorMessage }}</div>
    @endif

    <div class="mt-4 overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">#</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Mã CC</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Số CT</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Ngày CT</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Tên công cụ</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">ĐVT</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500">Số lượng</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500">Nguyên giá</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500">GT còn lại</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr class="hover:bg-sky-50" wire:key="fadmcc-{{ $item->ma_cc }}-{{ $item->so_ct }}">
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-500">{{ $loop->iteration }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->ma_cc }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->so_ct }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->ngay_ct ? \Illuminate\Support\Carbon::parse($item->ngay_ct)->format('d/m/Y') : '' }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-medium text-gray-900">{{ $item->ten_cc }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->dvt }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right tabular-nums">{{ number_format((float) $item->so_luong, 2) }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right tabular-nums">{{ number_format((float) $item->ng_gia, 2) }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right tabular-nums">{{ number_format((float) $item->gt_cl, 2) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="px-3 py-8 text-center text-gray-500">Không có công cụ dụng cụ nào.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
