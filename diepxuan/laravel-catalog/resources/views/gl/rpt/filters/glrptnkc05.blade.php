{{-- Sổ nhật ký mua hàng — menu 02.25.17 (GLRptNKC05).
     Thứ tự field theo ảnh SimbaERP (tab "Sổ nhật ký mua hàng"):
     Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | TK hàng hoá [156] | TK NVL [152]
     | TK kho khác [153,151] | TK phải trả [331,111,112]
     | Mã ngoại tệ + radio VND/Ngoại tệ. --}}

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mẫu báo cáo</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[120px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMau" placeholder="01" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Tiêu đề</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[460px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pTieu_de" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Kỳ báo cáo</label>
    <div class="col-span-2">
        @livewire('catalog::component.timer', key('glrptnkc05-timer'))
        <x-input-error for="pNgay_Ct1" class="mt-1" />
        <x-input-error for="pNgay_Ct2" class="mt-1" />
    </div>
</div>

<h4 class="border-t border-gray-200 pt-2 text-sm font-semibold text-gray-800">Tài khoản</h4>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">TK hàng hoá</label>
    <div class="col-span-2">
        <livewire:catalog::component.input-taikhoan wire:model="pDs_Tk_hh" multiple placeholder="Chọn tài khoản hàng hoá..." />
        <x-input-error for="pDs_Tk_hh" class="mt-1" />
    </div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">TK NVL</label>
    <div class="col-span-2">
        <livewire:catalog::component.input-taikhoan wire:model="pDs_Tk_Nvl" multiple placeholder="Chọn tài khoản nguyên vật liệu..." />
        <x-input-error for="pDs_Tk_Nvl" class="mt-1" />
    </div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">TK kho khác</label>
    <div class="col-span-2">
        <livewire:catalog::component.input-taikhoan wire:model="pDs_Tk_khac" multiple placeholder="Chọn tài khoản kho khác..." />
        <x-input-error for="pDs_Tk_khac" class="mt-1" />
    </div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">TK phải trả</label>
    <div class="col-span-2">
        <livewire:catalog::component.input-taikhoan wire:model="pDs_Tk_pt" multiple placeholder="Chọn tài khoản phải trả..." />
        <x-input-error for="pDs_Tk_pt" class="mt-1" />
    </div>
</div>

<h4 class="border-t border-gray-200 pt-2 text-sm font-semibold text-gray-800">Loại tiền</h4>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã ngoại tệ</label>
    <div class="col-span-2 flex flex-wrap items-center gap-4">
        <input type="text" class="w-full max-w-[120px] rounded-md border-gray-300 px-2 py-1 text-sm disabled:bg-gray-100 disabled:text-gray-400" wire:model="pMa_Nt" :disabled="$wire.pLoaiNt === 'VND'" />
        <span class="flex items-center gap-3 text-sm text-gray-700">
            <label class="inline-flex items-center gap-1">
                <input type="radio" wire:model.live="pLoaiNt" value="VND" class="text-blue-600" />
                VND
            </label>
            <label class="inline-flex items-center gap-1">
                <input type="radio" wire:model.live="pLoaiNt" value="NT" class="text-blue-600" />
                Ngoại tệ
            </label>
        </span>
    </div>
</div>
