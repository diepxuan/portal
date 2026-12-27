{{-- Danh mục hợp đồng — SIDMHD (task 502, menu SO 06.90.32 / PO 10.90.08 /
     IN 14.90.26 — ảnh `si/sidmhd-hop-dong.webp`).
     9 cột theo ảnh: Loại HĐ | Mã HĐ | Số HĐ | Tên HĐ | Mã KH | Ngày HĐ |
     Ngày hết hạn | Nội dung | Giá trị. --}}
<div class="sidmhd-container w-full">
    <x-head-title>{{ 'Hợp đồng' }}</x-head-title>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Hợp đồng</h2>
            <p class="text-sm text-gray-600">SIDMHD — menu 06.90.32 / 10.90.08 / 14.90.26</p>
        </div>
    </x-slot>

    <div class="mt-4 flex items-center gap-4">
        <input type="text" wire:model.live.debounce.300ms="pMa_hd" placeholder="Mã / tên hợp đồng..."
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
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Loại HĐ</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Mã HĐ</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Số HĐ</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Tên HĐ</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Mã KH</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Ngày HĐ</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Ngày hết hạn</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Nội dung</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Mã NT</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr class="hover:bg-sky-50" wire:key="sidmhd-{{ $item->ma_hd }}">
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-500">{{ $loop->iteration }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->loai }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->ma_hd }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->so_hd }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-medium text-gray-900">{{ $item->ten_hd }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->ma_kh }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->ngay_hd ? \Illuminate\Support\Carbon::parse($item->ngay_hd)->format('d/m/Y') : '' }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->ngay_hh ? \Illuminate\Support\Carbon::parse($item->ngay_hh)->format('d/m/Y') : '' }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->noi_dung }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs text-gray-600">{{ $item->ma_nt }}</td>
                    </tr>
                @empty
                    <tr><td colspan="10" class="px-3 py-8 text-center text-gray-500">Không tìm thấy hợp đồng nào.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
