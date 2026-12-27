{{-- Điều chuyển tài sản — FAChuyenTS (task 516, menu 20.10.17).
     Nguồn: sysDictionaryComplexInfo FAChuyenTS → FADTSD → asFAGetDTSD. --}}
<div class="fa-fachuyents-container w-full">
    <x-head-title>{{ 'Điều chuyển tài sản' }}</x-head-title>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Điều chuyển tài sản</h2>
            <p class="text-sm text-gray-600">FAChuyenTS — menu 20.10.17</p>
        </div>
    </x-slot>

    <div class="mt-4 flex items-center gap-4">
        <input type="text" wire:model.live.debounce.300ms="pMa_ts" placeholder="Mã tài sản / loại chuyển..."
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
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Mã TS</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Ngày chuyển</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Loại chuyển</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Mã BPSD</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Mã SPCT</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Mã phi</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">TK TS</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">TK KH</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">TK CP</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr class="hover:bg-sky-50" wire:key="fachuyents-{{ $item->ma_ts }}-{{ $item->ngay }}">
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-500">{{ $loop->iteration }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->ma_ts }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->ngay ? \Illuminate\Support\Carbon::parse($item->ngay)->format('d/m/Y') : '' }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->loai_dt }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->ma_bpsd }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->ma_spct }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->ma_phi }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->tk_ts }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->tk_kh }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->tk_cp }}</td>
                    </tr>
                @empty
                    <tr><td colspan="10" class="px-3 py-8 text-center text-gray-500">Không có chuyển tài sản nào.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
