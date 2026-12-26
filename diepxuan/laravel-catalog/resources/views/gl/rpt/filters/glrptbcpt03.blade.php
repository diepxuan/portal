{{-- Bảng cân đối kế toán theo kỳ — menu 02.50.15 (GLRptBCPT03).
     Thứ tự field theo ảnh SimbaERP frmGlRptBcpt03:
     Mẫu báo cáo | Tiêu đề | Loại (Theo tháng/quý/năm) | Từ tháng | Số kỳ.
     KHÔNG có field "Nhóm" (pGroup) — SP chỉ 6 tham số. --}}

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
    <label class="text-right text-sm text-gray-700">Loại</label>
    <div class="col-span-2">
        <select wire:model.live="pLoai" class="w-full max-w-[200px] rounded-md border-gray-300 py-1 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
            <option value="THANG">Theo tháng</option>
            <option value="QUY">Theo quý</option>
            <option value="NAM">Theo năm</option>
        </select>
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Từ tháng</label>
    <div class="col-span-2">
        <input type="number" min="1" max="12" class="w-full max-w-[100px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pThang" />
    </div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Năm</label>
    <div class="col-span-2">
        <input type="number" min="2000" max="2100" class="w-full max-w-[120px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pNam" />
    </div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Số kỳ</label>
    <div class="col-span-2">
        <input type="number" min="1" max="99" class="w-full max-w-[100px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pSo_ky" />
    </div>
</div>
