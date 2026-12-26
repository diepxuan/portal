{{-- Bảng kê hoá đơn, chứng từ HHDV bán ra — menu 02.40.05 (GLRptBCT02).
     Thứ tự field theo ảnh SimbaERP `glrptbct02-bang-ke-hoa-don-ban-ra-loc.webp`
     + form gốc frmGLRptBCT02.cs:
     Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Thuế suất | Tài khoản thuế
     | Tài khoản đ/ư | Mã bộ phận.
     Mã bộ phận là UI-only — SP asGLRptBCT02 không có tham số @pMa_bp. --}}

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mẫu báo cáo</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[120px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMau" placeholder="01" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Tiêu đề</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[560px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pTieu_de" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Kỳ báo cáo</label>
    <div class="col-span-2">
        @livewire('catalog::component.timer', key('glrptbct02-timer'))
        <x-input-error for="pNgay1" class="mt-1" />
        <x-input-error for="pNgay2" class="mt-1" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Thuế suất</label>
    <div class="col-span-2">
        <input type="number" step="0.01" class="w-full max-w-[100px] rounded-md border-gray-300 px-2 py-1 text-right text-sm" wire:model="pThue_suat" />
    </div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Tài khoản thuế</label>
    <div class="col-span-2">
        <livewire:catalog::component.input-taikhoan wire:model="pTk" />
        <x-input-error for="pTk" class="mt-1" />
    </div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Tài khoản đ/ư</label>
    <div class="col-span-2">
        <livewire:catalog::component.input-taikhoan wire:model="pTk_du" />
        <x-input-error for="pTk_du" class="mt-1" />
    </div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã bộ phận</label>
    <div class="col-span-2">
        <livewire:catalog::component.input-bophan wire:model="pMa_bp" />
    </div>
</div>
