{{-- Nhóm sản phẩm công trình — CODMNHSPCT (task 041, menu 18.90.08).
     Cột: Mã nhóm SP · Tên nhóm SP (view có thụt cấp theo cap) · Cấp ·
     Nhóm mẹ · Tên nhóm mẹ · Công SL · Ghi chú · KSD · audit. --}}
<div class="co-codmnhspct-container w-full">
    <x-head-title>{{ 'Nhóm sản phẩm công trình' }}</x-head-title>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Nhóm sản phẩm công trình</h2>
            <p class="text-sm text-gray-600">CODMNHSPCT — menu 18.90.08</p>
        </div>
    </x-slot>

    <div class="mt-4 flex items-center gap-4">
        <input type="text" wire:model.live.debounce.300ms="pma_nhspct" placeholder="Mã / tên nhóm sản phẩm..."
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
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Mã nhóm SP</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Tên nhóm SP</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-center font-medium text-gray-500">Cấp</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Nhóm mẹ</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Tên nhóm mẹ</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-center font-medium text-gray-500">Công SL</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Ghi chú</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-center font-medium text-gray-500">KSD</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Ngày tạo</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Người tạo</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Ngày sửa cuối</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Người sửa cuối</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr class="hover:bg-sky-50" wire:key="codmnhspct-{{ $item->ma_nhspct }}">
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-500">{{ $loop->iteration }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->ma_nhspct }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-medium text-gray-900">{{ $item->ten_nhspct_view }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-center">{{ $item->cap }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->nhom_me }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->ten_nhom_me }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-center">{{ $item->cong_sl }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->ghi_chu }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-center">{{ $item->ksd ? 'x' : '' }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->cdate ? \Illuminate\Support\Carbon::parse($item->cdate)->format('d/m/Y') : '' }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->cuser }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->ldate ? \Illuminate\Support\Carbon::parse($item->ldate)->format('d/m/Y') : '' }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->luser }}</td>
                    </tr>
                @empty
                    <tr><td colspan="13" class="px-3 py-8 text-center text-gray-500">Không tìm thấy nhóm sản phẩm nào.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
