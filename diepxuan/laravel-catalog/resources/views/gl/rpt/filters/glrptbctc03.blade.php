{{-- Báo cáo kết quả hoạt động kinh doanh — GLRptBCTC03 (task 325).
     Nhãn theo ảnh SimbaERP `glrptbctc03-bao-cao-kqhd-kinh-doanh-loc.webp`:
     Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Kỳ trước | Mã bộ phận | Mã ngoại tệ.
     🔑 `pDest` KHÔNG có trên form (chỉ dùng nội bộ để ghi GlFinReportData) → ẩn. --}}

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mẫu báo cáo</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[120px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMau" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Tiêu đề</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[540px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pTieu_de" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Kỳ báo cáo</label>
    <div class="col-span-2 flex items-center gap-2">
        <x-input-date class="w-full max-w-[200px] px-2 py-1 text-sm" wire:model="pNgay_Ct1" />
        <span class="text-gray-500">-</span>
        <x-input-date class="w-full max-w-[200px] px-2 py-1 text-sm" wire:model="pNgay_Ct2" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Kỳ trước</label>
    <div class="col-span-2 flex items-center gap-2">
        <x-input-date class="w-full max-w-[200px] px-2 py-1 text-sm" wire:model="pNgay_Ct01" />
        <span class="text-gray-500">-</span>
        <x-input-date class="w-full max-w-[200px] px-2 py-1 text-sm" wire:model="pNgay_Ct02" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã bộ phận</label>
    <div class="col-span-2"><input type="text" class="w-full max-w-[160px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_bp" /></div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã ngoại tệ</label>
    <div class="col-span-2 flex items-center gap-3">
        <input type="text" class="w-full max-w-[120px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_Nt" />
        <span class="text-sm text-gray-600">VND / Ngoại tệ (radio — cột ma_nt)</span>
    </div>
</div>
