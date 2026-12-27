<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\In\Dict;

use Diepxuan\Simba\StoredProcedures\AsDoiMa;
use Diepxuan\Simba\StoredProcedures\ProcedureCaller;
use Diepxuan\Simba\SModel\SModel;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 134 + 547 — IN: Kho hàng (INDMKHO), menu 14.90.14.
 *
 * Ảnh SimbaERP (`indmkho-danh-muc-kho.webp`, `...-kho-hang-moi.webp`,
 * `...-doi-ma.webp`): lưới **15 cột** (Mã kho, Tên kho, Kho Đại lý, TK đại lý,
 * Địa chỉ, Người liên hệ, ĐT, Fax, Email, STT NTXT, KSD, Ngày tạo, Người tạo,
 * Ngày sửa cuối, Người sửa cuối) + **Mới/Sửa/Xoá/Đổi mã/In/Thoát** + lọc
 * "Tên chứa".
 *
 * SP (sysDAOInfo table `INDMKHO`):
 *  - đọc **`asINGetDMKHO`** (3 `pMa_cty, pMa_kho, pStruct`) →
 *    `SELECT a.ma_cty, a.ma_kho, a.ten_kho, a.kho_dl, a.tk_dl, a.stt_ntxt,
 *     a.dia_chi, a.nguoi_lh, a.tel, a.fax, a.email, a.ksd, a.cdate, a.cuser,
 *     a.ldate, a.luser FROM INDMKHO ...` → **19 dòng cty 001 / 2 dòng cty 002**
 *  - `asINInsDMKHO` (14), `asINUpdDMKHO` (14), `asINDelDMKHO` (3)
 *  - đổi mã: `asDoiMa` (`code_name='MA_KHO'`, `table_name='INDMKHO'`)
 *
 * Vẫn dùng chung `IndmkhoQuery` cho API (giữ nguyên contract read-only).
 */
class Indmkho extends Component
{
    public string $pMa_kho = '';

    public ?string $errorMessage = null;

    public ?string $statusMessage = null;

    /** @var array<string,mixed> */
    public array $form = [
        'ma_kho' => '',
        'ten_kho' => '',
        'kho_dl' => false,
        'tk_dl' => '',
        'stt_ntxt' => 0,
        'dia_chi' => '',
        'nguoi_lh' => '',
        'tel' => '',
        'fax' => '',
        'email' => '',
        'ksd' => false,
    ];

    public bool $showForm = false;

    public bool $isEditing = false;

    /** @var array<string,mixed> */
    public array $renameForm = ['old_ma_kho' => '', 'new_ma_kho' => ''];

    public bool $showRenameForm = false;

    public ?string $deleteMaKho = null;

    public bool $showDeleteConfirm = false;

    public function openCreate(): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $this->form = [
            'ma_kho' => '', 'ten_kho' => '', 'kho_dl' => false, 'tk_dl' => '',
            'stt_ntxt' => 0, 'dia_chi' => '', 'nguoi_lh' => '', 'tel' => '',
            'fax' => '', 'email' => '', 'ksd' => false,
        ];
        $this->isEditing = false;
        $this->showForm = true;
    }

    public function openEdit(string $maKho): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $row = $this->findRow($maKho);
        if (null === $row) {
            $this->errorMessage = 'Không tìm thấy kho hàng '.$maKho.'.';

            return;
        }

        $this->form = [
            'ma_kho' => (string) ($row['ma_kho'] ?? ''),
            'ten_kho' => (string) ($row['ten_kho'] ?? ''),
            'kho_dl' => (bool) ($row['kho_dl'] ?? false),
            'tk_dl' => (string) ($row['tk_dl'] ?? ''),
            'stt_ntxt' => (int) ($row['stt_ntxt'] ?? 0),
            'dia_chi' => (string) ($row['dia_chi'] ?? ''),
            'nguoi_lh' => (string) ($row['nguoi_lh'] ?? ''),
            'tel' => (string) ($row['tel'] ?? ''),
            'fax' => (string) ($row['fax'] ?? ''),
            'email' => (string) ($row['email'] ?? ''),
            'ksd' => (bool) ($row['ksd'] ?? false),
        ];
        $this->isEditing = true;
        $this->showForm = true;
    }

    public function cancelForm(): void
    {
        $this->showForm = false;
        $this->errorMessage = null;
    }

    public function save(): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;

        $this->validate([
            'form.ma_kho' => ['required', 'string', 'max:20'],
            'form.ten_kho' => ['required', 'string', 'max:255'],
        ], [
            'form.ma_kho.required' => 'Mã kho không được rỗng.',
            'form.ten_kho.required' => 'Tên kho không được rỗng.',
        ]);

        $maKho = trim((string) $this->form['ma_kho']);
        $payload = [
            'pMa_cty' => $this->companyId(),
            'pMa_kho' => $maKho,
            'pTen_kho' => trim((string) $this->form['ten_kho']),
            'pKho_dl' => (bool) $this->form['kho_dl'],
            'pTk_dl' => trim((string) $this->form['tk_dl']),
            'pStt_ntxt' => (int) $this->form['stt_ntxt'],
            'pDia_chi' => trim((string) $this->form['dia_chi']),
            'pNguoi_lh' => trim((string) $this->form['nguoi_lh']),
            'pTel' => trim((string) $this->form['tel']),
            'pFax' => trim((string) $this->form['fax']),
            'pEmail' => trim((string) $this->form['email']),
            'pKsd' => (bool) $this->form['ksd'],
            'pLUser' => $this->lUser(),
        ];

        try {
            $procedure = $this->isEditing ? 'asINUpdDMKHO' : 'asINInsDMKHO';
            $this->callWriteProcedure($procedure, $payload);
            $this->statusMessage = $this->isEditing
                ? "Đã cập nhật kho hàng {$maKho}."
                : "Đã thêm kho hàng {$maKho}.";
            $this->showForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function confirmDelete(string $maKho): void
    {
        $this->deleteMaKho = $maKho;
        $this->showDeleteConfirm = true;
        $this->errorMessage = null;
        $this->statusMessage = null;
    }

    public function cancelDelete(): void
    {
        $this->deleteMaKho = null;
        $this->showDeleteConfirm = false;
    }

    public function deleteItem(): void
    {
        if (null === $this->deleteMaKho || '' === trim($this->deleteMaKho)) {
            return;
        }

        try {
            $this->callWriteProcedure('asINDelDMKHO', [
                'pMa_cty' => $this->companyId(),
                'pMa_kho' => $this->deleteMaKho,
            ]);
            $this->statusMessage = "Đã xóa kho hàng {$this->deleteMaKho}.";
            $this->deleteMaKho = null;
            $this->showDeleteConfirm = false;
            $this->showForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function openRename(string $maKho): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $this->renameForm = ['old_ma_kho' => $maKho, 'new_ma_kho' => $maKho];
        $this->showRenameForm = true;
    }

    public function cancelRename(): void
    {
        $this->showRenameForm = false;
        $this->errorMessage = null;
    }

    public function renameItem(): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;

        $this->validate([
            'renameForm.old_ma_kho' => ['required', 'string'],
            'renameForm.new_ma_kho' => ['required', 'string', 'max:20'],
        ]);

        $old = trim((string) $this->renameForm['old_ma_kho']);
        $new = trim((string) $this->renameForm['new_ma_kho']);
        if ($old === $new) {
            $this->showRenameForm = false;

            return;
        }

        try {
            AsDoiMa::call([
                'pMa_Cty' => $this->companyId(),
                'pCode_name' => 'MA_KHO',
                'pOldValue' => $old,
                'pNewValue' => $new,
                'pTable_name' => 'INDMKHO',
            ]);
            $this->statusMessage = "Đã đổi mã kho {$old} thành {$new}.";
            $this->showRenameForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function render(): View
    {
        $rows = $this->queryRows();

        return view('catalog::in.dict.indmkho', [
            'inDmKhos' => $rows,
            'total' => $rows->count(),
        ])->layout('catalog::layouts.app');
    }

    /** @return \Illuminate\Support\Collection<int,object> */
    private function queryRows()
    {
        try {
            $rows = \Diepxuan\Simba\StoredProcedures\AsINGetDMKHO::call([
                'pMa_cty' => $this->companyId(),
                'pMa_kho' => $this->pMa_kho,
                'pStruct' => '0',
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được danh mục kho: '.$e->getMessage();
        }

        return collect($rows)->map(static fn ($item) => (object) [
            'ma_kho' => $item->ma_kho ?? '',
            'ten_kho' => $item->ten_kho ?? '',
            'kho_dl' => (bool) ($item->kho_dl ?? false),
            'tk_dl' => $item->tk_dl ?? '',
            'stt_ntxt' => $item->stt_ntxt ?? 0,
            'dia_chi' => $item->dia_chi ?? '',
            'nguoi_lh' => $item->nguoi_lh ?? '',
            'tel' => $item->tel ?? '',
            'fax' => $item->fax ?? '',
            'email' => $item->email ?? '',
            'ksd' => (bool) ($item->ksd ?? false),
            'cdate' => $item->cdate ?? null,
            'cuser' => $item->cuser ?? '',
            'ldate' => $item->ldate ?? null,
            'luser' => $item->luser ?? '',
        ])->values();
    }

    /** @return array<string,mixed>|null */
    private function findRow(string $maKho): ?array
    {
        $rows = \Diepxuan\Simba\StoredProcedures\AsINGetDMKHO::call([
            'pMa_cty' => $this->companyId(),
            'pMa_kho' => $maKho,
            'pStruct' => '0',
        ]);

        foreach ($rows as $row) {
            $arr = (array) $row;
            if ((string) ($arr['ma_kho'] ?? '') === $maKho) {
                return $arr;
            }
        }

        return null;
    }

    /** @param array<string,mixed> $params */
    private function callWriteProcedure(string $procedure, array $params): void
    {
        $result = ProcedureCaller::call($procedure, $params, (new SModel())->getConnectionName());
        $ret = $result->first()->pRet ?? null;
        if (null !== $ret && 0 !== (int) $ret) {
            throw new \RuntimeException("{$procedure} trả pRet={$ret}.");
        }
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
