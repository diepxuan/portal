<div class="po-dmgiamua-container w-full">
    <x-head-title>{{ 'Giá mua - Mua hàng' }}</x-head-title>

    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                {{ 'Giá mua' }}
            </h2>
            <p class="text-sm text-gray-600">PODMGIA MUA — PODmGiaMua — menu 10.90.12</p>
        </div>
    </x-slot>

    {{-- Filter: SP Get chi co pMa_cty -> phai filter client-side --}}
    <div class="mt-4 flex flex-wrap items-end gap-3">
        <div class="w-full max-w-xs">
            <label class="block text-xs font-medium text-gray-600">Tìm kiếm</label>
            <input type="text" wire:model.live.debounce.300ms="search"
                placeholder="Mã VT, tên VT, mã NT..."
                class="mt-1 w-full rounded-md border-gray-300 py-2 pl-3 pr-10 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500" />
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600">Ngày áp dụng từ</label>
            <input type="date" wire:model.live="ngayAdFrom"
                class="mt-1 rounded-md border-gray-300 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500" />
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600">đến</label>
            <input type="date" wire:model.live="ngayAdTo"
                class="mt-1 rounded-md border-gray-300 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500" />
        </div>
        <button type="button" wire:click="resetFilter"
            class="rounded-md border border-gray-300 px-3 py-2 text-sm text-gray-700 hover:bg-gray-50">
            Bỏ lọc
        </button>
        <span class="ml-auto text-xs text-gray-500">
            {{ number_format($items->total(), 0, ',', '.') }} kết quả
        </span>
    </div>

    <div class="mt-4 overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500">#</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Mã vật tư</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Tên vật tư</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">ĐVT</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Ngày áp dụng</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Mã NT</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500">Giá NT 0</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $index => $item)
                    <tr class="hover:bg-sky-50" wire:key="podmgiamua-{{ $items->firstItem() + $index }}">
                        <td class="border-b border-gray-100 px-3 py-2 text-right text-gray-500">
                            {{ $items->firstItem() + $index }}
                        </td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->ma_vt }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-700">{{ $item->ten_vt }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->dvt }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->ngay_ad }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->ma_nt }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right font-mono tabular-nums">
                            {{ number_format((float) $item->gia_nt0, 0, ',', '.') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-3 py-8 text-center text-gray-500">
                            Không tìm thấy giá mua nào.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $items->links() }}
    </div>
</div>
