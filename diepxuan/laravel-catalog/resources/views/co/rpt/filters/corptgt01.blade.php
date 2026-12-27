{{-- Thẻ giá thành — CORptGt01 (task 521).
     Nhãn + thứ tự theo ảnh SimbaERP `corptgt01-the-gia-thanh-loc.webp` + form gốc
     `frmCORptGt01.cs`: Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Tài khoản (154) |
     Mã SPCT | Chi tiết theo VT (checkbox). --}}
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
        <x-input-date class="w-full max-w-[200px] px-2 py-1 text-sm" wire:model="pNgay1" />
        <span class="text-gray-500">-</span>
        <x-input-date class="w-full max-w-[200px] px-2 py-1 text-sm" wire:model="pNgay2" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Tài khoản</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[260px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pTk154" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã SPCT</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[260px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_SPCT" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Chi tiết theo VT</label>
    <div class="col-span-2 flex items-center gap-2">
        <input type="checkbox" class="rounded border-gray-300" wire:model="pCt_vt" />
    </div>
</div>
