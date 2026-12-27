{{-- Sổ chi tiết tài khoản — GLRptNKC06 (task 336).
     Nhãn + thứ tự theo ảnh SimbaERP `glrptnkc06-so-chi-tiet-tai-khoan-loc.webp`
     + form gốc `frmGlRptNkc06.cs`:
     Mẫu báo cáo | Tiêu đề ("SỔ CHI TIẾT TÀI KHOẢN") | Kỳ báo cáo | Tài khoản
     | Mã ngoại tệ (VND/Ngoại tệ).
     ⚠️ `Tài khoản` BẮT BUỘC — form gốc ValidData() = ChkEmtyTextBox(txtTk). --}}

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mẫu báo cáo</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[120px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMau" />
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
    <div class="col-span-2 flex items-center gap-2">
        <x-input-date class="w-full max-w-[200px] px-2 py-1 text-sm" wire:model="pNgay_ct1" />
        <span class="text-gray-500">-</span>
        <x-input-date class="w-full max-w-[200px] px-2 py-1 text-sm" wire:model="pNgay_ct2" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Tài khoản</label>
    <div class="col-span-2">
        <livewire:catalog::component.input-taikhoan wire:model="pTk" />
        <x-input-error for="pTk" class="mt-1" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã ngoại tệ</label>
    <div class="col-span-2 flex items-center gap-3">
        <input type="text" class="w-full max-w-[120px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_Nt" />
        <span class="text-sm text-gray-600">VND / Ngoại tệ (radio — cột ma_nt)</span>
    </div>
</div>
