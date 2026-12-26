{{-- Báo cáo chi tiết lãi lỗ theo mặt hàng — menu 06.20.20 (SORptBCPT03).
     Thứ tự field theo ảnh SimbaERP `sorptbcpt03-chi-tiet-lai-lo-mat-hang-loc.webp`
     + form gốc frmSORptBCPT03.cs. --}}

<div class="grid grid-cols-4 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mẫu báo cáo</label>
    <div class="col-span-3">
        <input type="text" class="w-full max-w-[120px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMau" placeholder="01" />
    </div>
</div>

<div class="grid grid-cols-4 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Tiêu đề</label>
    <div class="col-span-3">
        <input type="text" class="w-full max-w-[480px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pTieu_de" />
    </div>
</div>

<div class="grid grid-cols-4 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Kỳ báo cáo</label>
    <div class="col-span-3">
        @livewire('catalog::component.timer', key('sorptbcpt03062020-timer'))
        <x-input-error for="pNgay1" class="mt-1" />
        <x-input-error for="pNgay2" class="mt-1" />
    </div>
</div>

<h4 class="border-t border-gray-200 pt-2 text-sm font-semibold text-gray-800">Khách hàng</h4>

<div class="grid grid-cols-4 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Khách hàng</label>
    <div class="col-span-3"><livewire:catalog::component.input-khachhang wire:model="pMa_kh" /></div>
</div>
<div class="grid grid-cols-4 items-center gap-4">
    <label class="text-right text-sm text-gray-700">P.Loại 1</label>
    <div class="col-span-3"><input type="text" class="w-full max-w-[200px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_plkh1" /></div>
</div>
<div class="grid grid-cols-4 items-center gap-4">
    <label class="text-right text-sm text-gray-700">P.Loại 2</label>
    <div class="col-span-3"><input type="text" class="w-full max-w-[200px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_plkh2" /></div>
</div>
<div class="grid grid-cols-4 items-center gap-4">
    <label class="text-right text-sm text-gray-700">P.Loại 3</label>
    <div class="col-span-3"><input type="text" class="w-full max-w-[200px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_plkh3" /></div>
</div>

<h4 class="border-t border-gray-200 pt-2 text-sm font-semibold text-gray-800">Hợp đồng</h4>

<div class="grid grid-cols-4 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Hợp đồng</label>
    <div class="col-span-3"><input type="text" class="w-full max-w-[200px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_hd" /></div>
</div>
<div class="grid grid-cols-4 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Nhóm hợp đồng</label>
    <div class="col-span-3"><input type="text" class="w-full max-w-[200px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_nhhd" /></div>
</div>

<h4 class="border-t border-gray-200 pt-2 text-sm font-semibold text-gray-800">Vật tư và kho</h4>

<div class="grid grid-cols-4 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã vật tư</label>
    <div class="col-span-3"><livewire:catalog::component.input-indmvt wire:model="pMa_vt" /></div>
</div>
<div class="grid grid-cols-4 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Nhóm vật tư</label>
    <div class="col-span-3"><livewire:catalog::component.input-indmnhvt wire:model="pMa_nhvt" /></div>
</div>
<div class="grid grid-cols-4 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã kho</label>
    <div class="col-span-3"><livewire:catalog::component.input-indmkho wire:model="pMa_kho" /></div>
</div>
<div class="grid grid-cols-4 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã bộ phận</label>
    <div class="col-span-3"><livewire:catalog::component.input-bophan wire:model="pMa_bp" /></div>
</div>
<div class="grid grid-cols-4 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã NVKD</label>
    <div class="col-span-3"><input type="text" class="w-full max-w-[200px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_nvkd" /></div>
</div>

<h4 class="border-t border-gray-200 pt-2 text-sm font-semibold text-gray-800">Tài khoản chi phí</h4>

<div class="grid grid-cols-4 items-center gap-4">
    <label class="text-right text-sm text-gray-700">TK CP bán hàng</label>
    <div class="col-span-3 flex flex-wrap items-center gap-4">
        <livewire:catalog::component.input-taikhoan wire:model="pTkCP_BH" />
        <span class="flex items-center gap-3 text-sm text-gray-700">
            <label class="inline-flex items-center gap-1"><input type="radio" wire:model.live="pPsNc_BH" value="1" class="text-blue-600" /> Nợ</label>
            <label class="inline-flex items-center gap-1"><input type="radio" wire:model.live="pPsNc_BH" value="0" class="text-blue-600" /> Có</label>
        </span>
    </div>
</div>
<div class="grid grid-cols-4 items-center gap-4">
    <label class="text-right text-sm text-gray-700">TK DƯ</label>
    <div class="col-span-3"><livewire:catalog::component.input-taikhoan wire:model="pTKCP_BH_DU" /></div>
</div>
<div class="grid grid-cols-4 items-center gap-4">
    <label class="text-right text-sm text-gray-700">TK CP QLDN</label>
    <div class="col-span-3 flex flex-wrap items-center gap-4">
        <livewire:catalog::component.input-taikhoan wire:model="pTkCP_QL" />
        <span class="flex items-center gap-3 text-sm text-gray-700">
            <label class="inline-flex items-center gap-1"><input type="radio" wire:model.live="pPsNc_QL" value="1" class="text-blue-600" /> Nợ</label>
            <label class="inline-flex items-center gap-1"><input type="radio" wire:model.live="pPsNc_QL" value="0" class="text-blue-600" /> Có</label>
        </span>
    </div>
</div>
<div class="grid grid-cols-4 items-center gap-4">
    <label class="text-right text-sm text-gray-700">TK DƯ</label>
    <div class="col-span-3"><livewire:catalog::component.input-taikhoan wire:model="pTKCP_QL_DU" /></div>
</div>

<h4 class="border-t border-gray-200 pt-2 text-sm font-semibold text-gray-800">Điều kiện khác</h4>

<div class="grid grid-cols-4 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Trừ</label>
    <div class="col-span-3 flex flex-wrap items-center gap-4">
        <label class="inline-flex items-center gap-2 text-sm text-gray-700">
            <input type="checkbox" wire:model="pTra_lai" value="1" class="rounded text-blue-600" />
            Hàng bán trả lại
        </label>
        <label class="inline-flex items-center gap-2 text-sm text-gray-700">
            <input type="checkbox" wire:model="pTra_ck" value="1" class="rounded text-blue-600" />
            Trả chứng khoán
        </label>
        <label class="inline-flex items-center gap-2 text-sm text-gray-700">
            <input type="checkbox" wire:model="pkhuyen_mai" value="1" class="rounded text-blue-600" />
            Khuyến mãi
        </label>
        <label class="inline-flex items-center gap-2 text-sm text-gray-700">
            <input type="checkbox" wire:model="pHang_ban" value="1" class="rounded text-blue-600" />
            Hàng bán
        </label>
    </div>
</div>
<div class="grid grid-cols-4 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã ngoại tệ</label>
    <div class="col-span-3 flex flex-wrap items-center gap-4">
        <input type="text" class="w-full max-w-[100px] rounded-md border-gray-300 px-2 py-1 text-sm disabled:bg-gray-100 disabled:text-gray-400" wire:model="pMa_nt" :disabled="$wire.pLoaiNt === 'VND'" />
        <span class="flex items-center gap-3 text-sm text-gray-700">
            <label class="inline-flex items-center gap-1"><input type="radio" wire:model.live="pLoaiNt" value="VND" class="text-blue-600" /> VND</label>
            <label class="inline-flex items-center gap-1"><input type="radio" wire:model.live="pLoaiNt" value="NT" class="text-blue-600" /> Ngoại tệ</label>
        </span>
    </div>
</div>
