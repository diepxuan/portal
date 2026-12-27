<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Co\Dict;

use Diepxuan\Simba\StoredProcedures\AsCOGetDMPB;
use Diepxuan\Simba\StoredProcedures\AsCOGetDMPB1;
use Diepxuan\Simba\StoredProcedures\ProcedureCaller;
use Diepxuan\Simba\SModel\SModel;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 462 + 544 — CO: Bút toán phân bổ tự động (CODMPB), menu 18.90.20.
 *
 * Route: `co.dict.codmpb`.
 *
 * Ảnh SimbaERP (`codmpb-but-toan-phan-bo-tu-dong.webp` + `...-moi.webp`):
 * master-detail —
 *  - Lưới master **8 cột**: STT, Tên bút toán, TK phân bổ, Số ctừ, Theo SPCT,
 *    KSD, Người tạo, Người sửa cuối
 *  - Lưới detail: TK nhận phân bổ, Tên TK nhận phân bổ
 *  - Nút **Mới / Sửa / Xoá** (không có Đổi mã)
 *  - Modal Mới: "Thông tin tài khoản phân bổ" (Tên bút toán, TK phân bổ, Số thứ
 *    tự, Số chứng từ, checkbox "Theo sản phẩm công trình" + "Không sử dụng") và
 *    "Thông tin tài khoản nhận phân bổ" (TK nhận + nút Thêm/Xóa + lưới)
 *
 * SP (sysDAOInfo `CODMPB` / `CODMPB1`):
 *  - đọc master **`asCOGetDMPB`** (2: `pMa_cty, pModuleId`) → **2 dòng cty 002**
 *  - đọc detail **`asCOGetDMPB1`** (2) → `tk_nhan_pb`
 *  - thêm master `asCOInsDMPB` (12) — ⚠️ `@pRet` = **id mới** (0 = trùng)
 *  - sửa master `asCOUpdDMPB` (13)
 *  - xoá master `asCODelDMPB` (5: `pMa_cty, pId, pTk_pb, pMa_ct, pRet`) — `pMa_ct`
 *    lấy từ `sysMenu.par1` = **`CO2`** (menu 18.90.20); SP kiểm GLCT trước khi xoá
 *  - thêm detail `asCOInsDMPB1` (5), xoá detail `asCODelDMPB1` (5)
 */
class Codmpb extends Component
{
    public string $search = '';

    public string $pModuleId = 'CO';

    public ?string $errorMessage = null;

    public ?string $statusMessage = null;

    /** @var array<string,mixed> */
    public array $form = [
        'id' => '',
        'stt' => 1,
        'ten_bt' => '',
        'tk_pb' => '',
        'so_ct' => '',
        'ksd' => false,
        'TheoSPCT' => false,
        'TheoBP' => false,
        'TheoTKDU' => false,
    ];

    public bool $showForm = false;

    public bool $isEditing = false;

    /** @var list<array<string,mixed>> detail rows (TK nhận PB) */
    public array $detailRows = [];

    public string $newTk_nhan_pb = '';

    public ?string $deleteId = null;

    public ?string $deleteTk_pb = null;

    public bool $showDeleteConfirm = false;

    public ?string $selectedId = null;

    public function openCreate(): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $this->form = [
            'id' => '',
            'stt' => 1,
            'ten_bt' => '',
            'tk_pb' => '',
            'so_ct' => '',
            'ksd' => false,
            'TheoSPCT' => false,
            'TheoBP' => false,
            'TheoTKDU' => false,
        ];
        $this->detailRows = [];
        $this->newTk_nhan_pb = '';
        $this->isEditing = false;
        $this->showForm = true;
    }

    public function openEdit(string $id): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $row = $this->findMasterRow($id);
        if (null === $row) {
            $this->errorMessage = 'Không tìm thấy bút toán phân bổ id '.$id.'.';

            return;
        }

        $this->form = [
            'id' => (string) ($row['id'] ?? ''),
            'stt' => (int) ($row['stt'] ?? 0),
            'ten_bt' => (string) ($row['ten_bt'] ?? ''),
            'tk_pb' => (string) ($row['tk_pb'] ?? ''),
            'so_ct' => (string) ($row['so_ct'] ?? ''),
            'ksd' => (bool) ($row['ksd'] ?? false),
            'TheoSPCT' => (bool) ($row['TheoSPCT'] ?? $row['theospct'] ?? false),
            'TheoBP' => (bool) ($row['TheoBP'] ?? false),
            'TheoTKDU' => (bool) ($row['TheoTKDU'] ?? false),
        ];
        $this->detailRows = $this->loadDetailRows((string) $row['id']);
        $this->newTk_nhan_pb = '';
        $this->isEditing = true;
        $this->showForm = true;
    }

    public function cancelForm(): void
    {
        $this->showForm = false;
        $this->errorMessage = null;
    }

    public function addDetailRow(): void
    {
        $this->errorMessage = null;
        $tk = trim($this->newTk_nhan_pb);
        if ('' === $tk) {
            $this->errorMessage = 'TK nhận phân bổ không được rỗng.';

            return;
        }

        // Nếu đang sửa: thêm ngay vào DB; nếu đang thêm mới: giữ trong bản nháp.
        if ($this->isEditing) {
            try {
                ProcedureCaller::call('asCOInsDMPB1', [
                    'pMa_cty' => $this->companyId(),
                    'pId' => (int) $this->form['id'],
                    'pTk_nhan_pb' => $tk,
                    'pModuleId' => $this->pModuleId,
                ], (new SModel())->getConnectionName());
                $this->detailRows = $this->loadDetailRows((string) $this->form['id']);
                $this->statusMessage = "Đã thêm TK nhận phân bổ {$tk}.";
                $this->newTk_nhan_pb = '';
            } catch (\Throwable $e) {
                $this->errorMessage = $e->getMessage();
            }

            return;
        }

        $this->detailRows[] = ['tk_nhan_pb' => $tk];
        $this->newTk_nhan_pb = '';
    }

    public function removeDetailRow(int $index): void
    {
        if (!isset($this->detailRows[$index])) {
            return;
        }
        unset($this->detailRows[$index]);
        $this->detailRows = array_values($this->detailRows);
    }

    public function save(): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;

        $this->validate([
            'form.stt' => ['required', 'integer', 'min:1'],
            'form.ten_bt' => ['required', 'string', 'max:50'],
            'form.tk_pb' => ['required', 'string', 'max:20'],
            'form.so_ct' => ['nullable', 'string', 'max:12'],
        ], [
            'form.ten_bt.required' => 'Tên bút toán không được rỗng.',
            'form.tk_pb.required' => 'TK phân bổ không được rỗng.',
            'form.stt.required' => 'Số thứ tự không được rỗng.',
        ]);

        $payload = [
            'pMa_cty' => $this->companyId(),
            'pStt' => (int) $this->form['stt'],
            'pTen_bt' => trim((string) $this->form['ten_bt']),
            'pTk_pb' => trim((string) $this->form['tk_pb']),
            'pSo_ct' => trim((string) $this->form['so_ct']),
            'pKsd' => $this->form['ksd'] ? '1' : '0',
            'pUser' => $this->lUser(),
            'pTheoSPCT' => (bool) $this->form['TheoSPCT'],
            'pTheoBP' => (bool) $this->form['TheoBP'],
            'pTheoTKDU' => (bool) $this->form['TheoTKDU'],
            'pModuleId' => $this->pModuleId,
        ];

        try {
            if ($this->isEditing) {
                $payload['pID'] = (int) $this->form['id'];
                ProcedureCaller::call('asCOUpdDMPB', $payload, (new SModel())->getConnectionName());
                $this->statusMessage = "Đã cập nhật bút toán phân bổ {$payload['pTen_bt']}.";
            } else {
                $result = ProcedureCaller::call('asCOInsDMPB', $payload, (new SModel())->getConnectionName());
                $newId = (int) ($result->first()->pRet ?? 0);
                if ($newId <= 0) {
                    $this->errorMessage = 'Không thêm được bút toán phân bổ (TK phân bổ đã tồn tại?).';

                    return;
                }
                $this->form['id'] = (string) $newId;
                $this->statusMessage = "Đã thêm bút toán phân bổ {$payload['pTen_bt']} (id {$newId}).";
            }

            // Ghi các dòng detail bản nháp (khi thêm mới)
            if ('' !== (string) $this->form['id']) {
                foreach ($this->detailRows as $detail) {
                    $tk = trim((string) ($detail['tk_nhan_pb'] ?? ''));
                    if ('' === $tk) {
                        continue;
                    }
                    ProcedureCaller::call('asCOInsDMPB1', [
                        'pMa_cty' => $this->companyId(),
                        'pId' => (int) $this->form['id'],
                        'pTk_nhan_pb' => $tk,
                        'pModuleId' => $this->pModuleId,
                    ], (new SModel())->getConnectionName());
                }
                $this->detailRows = $this->loadDetailRows((string) $this->form['id']);
            }

            $this->showForm = false;
            $this->selectedId = (string) $this->form['id'];
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function confirmDelete(string $id, string $tkPb): void
    {
        $this->deleteId = $id;
        $this->deleteTk_pb = $tkPb;
        $this->showDeleteConfirm = true;
        $this->errorMessage = null;
        $this->statusMessage = null;
    }

    public function cancelDelete(): void
    {
        $this->deleteId = null;
        $this->deleteTk_pb = null;
        $this->showDeleteConfirm = false;
    }

    public function deleteItem(): void
    {
        if (null === $this->deleteId) {
            return;
        }

        try {
            $result = ProcedureCaller::call('asCODelDMPB', [
                'pMa_cty' => $this->companyId(),
                'pId' => (int) $this->deleteId,
                'pTk_pb' => (string) $this->deleteTk_pb,
                'pMa_ct' => 'CO2', // sysMenu 18.90.20.par1 = CO2
            ], (new SModel())->getConnectionName());
            $ret = (int) ($result->first()->pRet ?? 0);
            if (0 !== $ret) {
                $this->errorMessage = 'Không thể xóa: bút toán đã phát sinh chứng từ GLCT.';

                return;
            }
            $this->statusMessage = 'Đã xóa bút toán phân bổ id '.$this->deleteId.'.';
            $this->deleteId = null;
            $this->deleteTk_pb = null;
            $this->showDeleteConfirm = false;
            $this->showForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function render(): View
    {
        try {
            $rows = AsCOGetDMPB::call([
                'pMa_cty' => $this->companyId(),
                'pModuleId' => $this->pModuleId,
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được bút toán phân bổ: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'id' => $item->id ?? '',
            'stt' => $item->stt ?? '',
            'ten_bt' => $item->ten_bt ?? '',
            'tk_pb' => $item->tk_pb ?? '',
            'so_ct' => $item->so_ct ?? '',
            'ksd' => (bool) ($item->ksd ?? false),
            'theospct' => (bool) ($item->theospct ?? $item->TheoSPCT ?? false),
            'TheoBP' => (bool) ($item->TheoBP ?? false),
            'TheoTKDU' => (bool) ($item->TheoTKDU ?? false),
            'tien_pb' => $item->tien_pb ?? 0,
            'cuser' => $item->cuser ?? '',
            'luser' => $item->luser ?? '',
        ]);

        if ('' !== $this->search) {
            $s = mb_strtolower($this->search);
            $items = $items->filter(static fn ($it) => str_contains(mb_strtolower((string) $it->ten_bt), $s)
                || str_contains(mb_strtolower((string) $it->tk_pb), $s)
                || str_contains(mb_strtolower((string) $it->so_ct), $s))->values();
        }

        $detailByRow = [];
        foreach ($items as $it) {
            $detailByRow[(string) $it->id] = $it->id !== '' ? $this->loadDetailRows((string) $it->id) : [];
        }

        return view('catalog::co.dict.codmpb', [
            'items' => $items,
            'total' => $items->count(),
            'detailByRow' => $detailByRow,
        ])->layout('catalog::layouts.app');
    }

    /** @return list<array<string,mixed>> */
    private function loadDetailRows(string $id): array
    {
        try {
            $rows = AsCOGetDMPB1::call([
                'pMa_cty' => $this->companyId(),
                'pModuleId' => $this->pModuleId,
            ]);
        } catch (\Throwable) {
            return [];
        }

        $out = [];
        foreach ($rows as $r) {
            $arr = (array) $r;
            if ((string) ($arr['id'] ?? '') === $id) {
                $out[] = [
                    'tk_nhan_pb' => (string) ($arr['tk_nhan_pb'] ?? ''),
                ];
            }
        }

        return $out;
    }

    /** @return array<string,mixed>|null */
    private function findMasterRow(string $id): ?array
    {
        $rows = AsCOGetDMPB::call([
            'pMa_cty' => $this->companyId(),
            'pModuleId' => $this->pModuleId,
        ]);

        foreach ($rows as $row) {
            $arr = (array) $row;
            if ((string) ($arr['id'] ?? '') === $id) {
                return $arr;
            }
        }

        return null;
    }

    private function companyId(): string
    {
        return (string) \CatalogService::company()->id;
    }

    private function lUser(): string
    {
        try {
            return (string) (\CatalogService::simbaUser()->username ?? auth()->user()->name ?? 'SYSTEM');
        } catch (\Throwable) {
            return 'SYSTEM';
        }
    }
}
