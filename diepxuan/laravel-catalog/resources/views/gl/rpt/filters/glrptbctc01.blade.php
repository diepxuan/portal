{{-- Bảng cân đối số phát sinh — GLRptBCTC01 (task 323).
     Nhãn + thứ tự theo ảnh SimbaERP
     `glrptbctc01-bang-can-do-so-phat-sinh-loc.webp` + form gốc
     `frmGlRptBctc01.cs`:
     Mẫu báo cáo | Tiêu đề | Kỳ báo cáo (01/.. → ../..) | Tài khoản (331) |
     In đến bậc (9) | Lên cho tk sổ cái (checkbox) | Mã ngoại tệ + VND/Ngoại tệ. --}}

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mẫu báo cáo</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[120px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMau" />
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
    <div class="col-span-2 flex items-center gap-2">
        <x-input-date class="w-full max-w-[200px] px-2 py-1 text-sm" wire:model="Ngay_ct1" />
        <span class="text-gray-500">-</span>
        <x-input-date class="w-full max-w-[200px] px-2 py-1 text-sm" wire:model="Ngay_ct2" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Tài khoản</label>
    <div class="col-span-2">
        <livewire:catalog::component.input-taikhoan wire:model="pTk" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">In đến bậc</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[100px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pBac_tk" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Lên cho tk sổ cái</label>
    <div class="col-span-2 flex items-center gap-2">
        <input type="checkbox" class="rounded border-gray-300" wire:model="pTk_sc" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã ngoại tệ</label>
    <div class="col-span-2 flex items-center gap-3">
        <input type="text" class="w-full max-w-[120px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_nt" />
        <span class="text-sm text-gray-600">VND / Ngoại tệ (radio — cột ma_nt)</span>
    </div>
</div>
