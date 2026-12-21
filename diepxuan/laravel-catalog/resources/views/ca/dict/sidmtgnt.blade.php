<div class="ca-dmtgnt-container w-full">
    <x-head-title>{{ 'Tỷ giá ngoại tệ - Tiền mặt' }}</x-head-title>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Tỷ giá ngoại tệ</h2>
            <p class="text-sm text-gray-600">SiDmTgNt — menu 90.10.29</p>
        </div>
    </x-slot>

    <div class="mt-4 flex flex-wrap items-end gap-3">
        <div class="w-full max-w-xs">
            <label class="block text-xs font-medium text-gray-600">Tìm mã ngoại tệ</label>
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="CNY, EUR..."
                class="mt-1 w-full rounded-md border-gray-300 py-2 pl-3 pr-10 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500" />
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600">Ngày từ</label>
            <input type="date" wire:model.live="ngayFrom"
                class="mt-1 rounded-md border-gray-300 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500" />
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600">đến</label>
            <input type="date" wire:model.live="ngayTo"
                class="mt-1 rounded-md border-gray-300 py-2 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500" />
        </div>
        <button type="button" wire:click="resetFilter"
            class="rounded-md border border-gray-300 px-3 py-2 text-sm text-gray-700 hover:bg-gray-50">Bỏ lọc</button>
        <span class="ml-auto text-xs text-gray-500">{{ $items->count() }} kết quả</span>
    </div>

    <div class="mt-4 overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">#</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Mã NT</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Ngày tỷ giá</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500">Tỷ giá</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr class="hover:bg-sky-50" wire:key="sidmtgnt-{{ $item->ma_nt }}-{{ $item->ngay_tg }}">
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-500">{{ $loop->iteration }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->ma_nt }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->ngay_tg }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right font-mono tabular-nums">{{ number_format((float) $item->ty_gia, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-3 py-8 text-center text-gray-500">Không tìm thấy tỷ giá nào.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
