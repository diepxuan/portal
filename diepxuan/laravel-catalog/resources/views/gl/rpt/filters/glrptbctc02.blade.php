{{-- Bảng cân đối kế toán — GLRptBCTC02 (task 324).
     Nhãn theo ảnh SimbaERP `glrptbctc02-bang-can-doi-ke-toan-loc.webp`:
     Mẫu báo cáo | Tiêu đề ("BẢNG CÂN ĐỐI KẾ TOÁN") | Kỳ báo cáo (1 ngày) |
     "Chỉ lên cho các chỉ tiêu có số liệu".
     🔑 `pDest` KHÔNG có trên form (chỉ dùng nội bộ để ghi GLFinReportData) → ẩn. --}}

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mẫu báo cáo</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[120px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMau" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Tiêu đề</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[520px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pTieu_de" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Kỳ báo cáo</label>
    <div class="col-span-2">
        <x-input-date class="w-full max-w-[200px] px-2 py-1 text-sm" wire:model="pNgay" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Chỉ lên cho các chỉ tiêu có số liệu</label>
    <div class="col-span-2">
        <input type="checkbox" class="rounded border-gray-300" wire:model="pChiTieuCoSoLieu" />
    </div>
</div>
