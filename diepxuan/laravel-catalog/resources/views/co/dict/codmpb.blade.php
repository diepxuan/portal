{{-- CODMPB — Bút toán phân bổ tự động (task 462 + 544). Menu 18.90.20.
     Ảnh SimbaERP: master-detail — master 8 cột (STT, Tên bút toán, TK phân bổ,
     Số ctừ, Theo SPCT, KSD, Người tạo, Người sửa cuối); detail (TK nhận phân bổ);
     nút Mới/Sửa/Xoá (KHÔNG Đổi mã).
     SP asCOGetDMPB/asCOGetDMPB1/asCOInsDMPB/asCOUpdDMPB/asCODelDMPB(pMa_ct=CO2)/
     asCOInsDMPB1/asCODelDMPB1. --}}
<div class="co-codmpb-container w-full">
    <x-head-title>{{ 'Bút toán phân bổ tự động' }}</x-head-title>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Bút toán phân bổ tự động</h2>
            <p class="text-sm text-gray-600">CODMPB — menu 18.90.20</p>
        </div>
    </x-slot>

    <div class="mt-4 flex flex-wrap items-end gap-3">
        <div>
            <label class="block text-xs font-medium text-gray-600">Module</label>
            <input type="text" wire:model.live.debounce.300ms="pModuleId"
                class="mt-1 w-28 rounded-md border-gray-300 py-2 text-sm shadow-sm" />
        </div>
        <div class="w-full max-w-md">
            <label class="block text-xs font-medium text-gray-600">Tìm kiếm</label>
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Tìm theo tên bút toán, TK, số CT..."
                class="mt-1 w-full rounded-md border-gray-300 py-2 pl-3 pr-10 text-sm shadow-sm" />
        </div>
        <span class="ml-auto text-xs text-gray-500">{{ $total }} kết quả</span>
        <div class="flex items-center gap-2">
            <button type="button" wire:click="openCreate"
                class="rounded-md bg-blue-600 px-3 py-2 text-sm font-medium text-white hover:bg-blue-700">Mới</button>
        </div>
    </div>

    @if ($statusMessage)
        <div class="mt-3 rounded border border-green-200 bg-green-50 p-3 text-sm text-green-700">{{ $statusMessage }}</div>
    @endif
    @if ($errorMessage)
        <div class="mt-3 rounded border border-red-200 bg-red-50 p-3 text-sm text-red-700">{{ $errorMessage }}</div>
    @endif

    <div class="mt-4 overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">STT</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Tên bút toán</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">TK phân bổ</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Số ctừ</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-center font-medium text-gray-500">Theo SPCT</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-center font-medium text-gray-500">KSD</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Người tạo</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Người sửa cuối</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr class="hover:bg-sky-50" wire:key="codmpb-{{ $item->id }}">
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->stt }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-medium text-gray-900">{{ $item->ten_bt }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->tk_pb }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->so_ct }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-center">{{ $item->theospct ? 'x' : '' }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-center">{{ $item->ksd ? 'x' : '' }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->cuser }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->luser }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right">
                            <div class="inline-flex gap-1">
                                <button type="button" wire:click="openEdit('{{ $item->id }}')"
                                    class="rounded border border-gray-300 px-2 py-1 text-xs text-gray-700 hover:bg-gray-50">Sửa</button>
                                <button type="button" wire:click="confirmDelete('{{ $item->id }}','{{ $item->tk_pb }}')"
                                    class="rounded border border-red-300 px-2 py-1 text-xs text-red-700 hover:bg-red-50">Xoá</button>
                            </div>
                        </td>
                    </tr>
                    <tr wire:key="codmpb-detail-{{ $item->id }}">
                        <td colspan="9" class="border-b border-gray-100 bg-gray-50/50 px-6 py-2">
                            <div class="text-xs text-gray-500">TK nhận phân bổ:</div>
                            @php($det = $detailByRow[(string) $item->id] ?? [])
                            @if (count($det))
                                <div class="mt-1 flex flex-wrap gap-2">
                                    @foreach ($det as $d)
                                        <span class="rounded bg-white px-2 py-0.5 font-mono text-xs text-gray-700 shadow-sm">{{ $d['tk_nhan_pb'] }}</span>
                                    @endforeach
                                </div>
                            @else
                                <span class="text-xs text-gray-400">—</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="px-3 py-8 text-center text-gray-500">Không có bút toán phân bổ nào.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($showForm)
        <div class="fixed inset-0 z-50 flex items-start justify-center overflow-y-auto bg-black/40 p-6">
            <div class="w-full max-w-3xl rounded-lg border border-gray-200 bg-white p-4 shadow-xl">
                <h3 class="text-base font-semibold text-gray-900">{{ $isEditing ? 'Bút toán phân bổ tự động [Sửa]' : 'Bút toán phân bổ tự động [Mới]' }}</h3>
                <div class="mt-3 rounded border border-gray-200 p-3">
                    <div class="text-sm font-medium text-gray-700">Thông tin tài khoản phân bổ</div>
                    <div class="mt-3 grid gap-3 sm:grid-cols-2">
                        <label class="block text-sm sm:col-span-2">
                            <span class="text-gray-600">Tên bút toán</span>
                            <input type="text" wire:model="form.ten_bt"
                                class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                            @error('form.ten_bt') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
                        </label>
                        <label class="block text-sm">
                            <span class="text-gray-600">TK phân bổ</span>
                            <input type="text" wire:model="form.tk_pb"
                                class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                            @error('form.tk_pb') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
                        </label>
                        <label class="block text-sm">
                            <span class="text-gray-600">Số thứ tự</span>
                            <input type="number" wire:model="form.stt"
                                class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                            @error('form.stt') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
                        </label>
                        <label class="block text-sm">
                            <span class="text-gray-600">Số chứng từ</span>
                            <input type="text" wire:model="form.so_ct"
                                class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                        </label>
                        <div class="flex items-center gap-4 text-sm text-gray-700 sm:col-span-2">
                            <label class="inline-flex items-center">
                                <input type="checkbox" wire:model="form.TheoSPCT" class="rounded border-gray-300" />
                                <span class="pl-2">Theo sản phẩm công trình</span>
                            </label>
                            <label class="inline-flex items-center">
                                <input type="checkbox" wire:model="form.ksd" class="rounded border-gray-300" />
                                <span class="pl-2">Không sử dụng</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="mt-3 rounded border border-gray-200 p-3">
                    <div class="text-sm font-medium text-gray-700">Thông tin tài khoản nhận phân bổ</div>
                    <div class="mt-2 flex items-end gap-2">
                        <label class="block text-sm">
                            <span class="text-gray-600">TK nhận</span>
                            <input type="text" wire:model="newTk_nhan_pb"
                                class="mt-1 w-40 rounded-md border-gray-300 text-sm shadow-sm" />
                        </label>
                        <button type="button" wire:click="addDetailRow"
                            class="rounded-md border border-gray-300 bg-white px-3 py-1.5 text-sm text-gray-700 hover:bg-gray-50">Thêm</button>
                    </div>
                    <table class="mt-3 w-full text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="border-b border-gray-200 px-3 py-1 text-left font-medium text-gray-500">TK nhận PB</th>
                                <th class="border-b border-gray-200 px-3 py-1 text-right font-medium text-gray-500"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($detailRows as $idx => $d)
                                <tr wire:key="detail-row-{{ $idx }}">
                                    <td class="border-b border-gray-100 px-3 py-1 font-mono text-xs">{{ $d['tk_nhan_pb'] }}</td>
                                    <td class="border-b border-gray-100 px-3 py-1 text-right">
                                        <button type="button" wire:click="removeDetailRow({{ $idx }})"
                                            class="rounded border border-red-300 px-2 py-0.5 text-xs text-red-700 hover:bg-red-50">Xóa</button>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="2" class="px-3 py-4 text-center text-xs text-gray-400">Chưa có TK nhận phân bổ.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4 flex gap-2 border-t border-gray-100 pt-3">
                    <button type="button" wire:click="save"
                        class="rounded-md bg-blue-600 px-3 py-2 text-sm font-medium text-white hover:bg-blue-700">Nhận</button>
                    <button type="button" wire:click="cancelForm"
                        class="rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-700 hover:bg-gray-50">Huỷ bỏ</button>
                </div>
            </div>
        </div>
    @endif

    @if ($showDeleteConfirm)
        <div class="mt-4 max-w-xl rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-800">
            <p>Xóa bút toán phân bổ id <strong>{{ $deleteId }}</strong> (TK phân bổ {{ $deleteTk_pb }})?</p>
            <div class="mt-3 flex gap-2">
                <button type="button" wire:click="deleteItem"
                    class="rounded-md bg-red-600 px-3 py-2 text-sm font-medium text-white hover:bg-red-700">Xoá</button>
                <button type="button" wire:click="cancelDelete"
                    class="rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-700 hover:bg-gray-50">Huỷ bỏ</button>
            </div>
        </div>
    @endif
</div>
