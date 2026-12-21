<div class="gl-cdtk-container w-full">
    <x-head-title>{{ 'Số dư đầu kỳ các tài khoản' }}</x-head-title>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Số dư đầu kỳ các tài khoản</h2>
            <p class="text-sm text-gray-600">GlCdTk — menu 02.10.14</p>
        </div>
    </x-slot>

    <div class="mt-4 flex flex-wrap items-end gap-3">
        <div>
            <label class="block text-xs font-medium text-gray-600">Năm</label>
            <input type="number" wire:model.live.debounce.300ms="pNam" min="2000" max="2100"
                class="mt-1 w-28 rounded-md border-gray-300 py-2 text-sm shadow-sm" />
        </div>
        <div class="w-full max-w-xs">
            <label class="block text-xs font-medium text-gray-600">Tài khoản</label>
            <input type="text" wire:model.live.debounce.300ms="pTk" placeholder="Nhập TK (vd: 111)"
                class="mt-1 w-full rounded-md border-gray-300 py-2 pl-3 pr-10 text-sm shadow-sm" />
        </div>
        <div class="w-full max-w-xs">
            <label class="block text-xs font-medium text-gray-600">Tìm kiếm</label>
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Tìm theo mã TK..."
                class="mt-1 w-full rounded-md border-gray-300 py-2 pl-3 pr-10 text-sm shadow-sm" />
        </div>
        <span class="ml-auto text-xs text-gray-500">{{ number_format($total, 0, ',', '.') }} kết quả</span>
    </div>

    <div class="mt-4 overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">#</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">TK</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Mã NT</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500">Năm</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500">Dư nợ đầu năm</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500">Dư có đầu năm</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500">Dư nợ</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500">Dư có</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr class="hover:bg-sky-50" wire:key="cdtk-{{ $item->tk }}-{{ $item->nam }}">
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-500">{{ $loop->iteration }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->tk }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->ma_nt }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right tabular-nums">{{ $item->nam }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right font-mono tabular-nums">{{ number_format((float) $item->du_no00, 0, ',', '.') }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right font-mono tabular-nums">{{ number_format((float) $item->du_co00, 0, ',', '.') }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right font-mono tabular-nums">{{ number_format((float) $item->du_no, 0, ',', '.') }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right font-mono tabular-nums">{{ number_format((float) $item->du_co, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="px-3 py-8 text-center text-gray-500">Không có số dư đầu kỳ nào.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
