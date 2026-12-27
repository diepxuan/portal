<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\In\Dict;

use Diepxuan\Simba\StoredProcedures\AsDoiMa;
use Diepxuan\Simba\StoredProcedures\AsINGetDMLO;
use Diepxuan\Simba\StoredProcedures\ProcedureCaller;
use Diepxuan\Simba\SModel\SModel;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 106 + 548 — IN: Danh mục lô hàng `InDmLo` (menu 14.90.20).
 *
 * Ảnh SimbaERP (`indmlo-danh-muc-lo.webp`, `...-lo-hang-moi.webp`,
 * `...-doi-ma.webp`): lưới **9 cột** (Mã lô, Tên lô, Hạn dùng, Trạng thái, KSD,
 * Ngày tạo, Người tạo, Ngày sửa cuối, Người sửa cuối) + **Mới/Sửa/Xoá/Đổi mã/In**.
 *
 * SP (sysDAOInfo table `INDMLO`):
 *  - đọc **`asINGetDMLO`** (3 `@pMa_cty, @pMa_lo, @pStruct`) →
 *    `SELECT a.ma_cty, a.ma_lo, a.ten_lo, a.han_dung, a.trang_thai, a.ksd,
 *     a.cdate, a.cuser, a.ldate, a.luser FROM INDMLO ...` → **4 dòng cty 001**
 *  - `asINInsDMLO` (8), `asINUpdDMLO` (8), `asINDelDMLO` (3)
 *  - đổi mã: `asDoiMa` (`code_name='MA_LO'`, `table_name='INDMLO'`)
 */
class Indmlo extends Component
{
    public string $search = '';

    public string $pMa_lo = '';

    public ?string $errorMessage = null;

    public ?string $statusMessage = null;

    /** @var array<string,mixed> */
    public array $form = ['ma_lo' => '', 'ten_lo' => '', 'han_dung' => '', 'trang_thai' => '', 'ksd' => false];

    public bool $showForm = false;

    public bool $isEditing = false;

    /** @var array<string,mixed> */
    public array $renameForm = ['old_ma_lo' => '', 'new_ma_lo' => ''];

    public bool $showRenameForm = false;

    public ?string $deleteMaLo = null;

    public bool $showDeleteConfirm = false;

    public function openCreate(): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $this->form = ['ma_lo' => '', 'ten_lo' => '', 'han_dung' => '', 'trang_thai' => '', 'ksd' => false];
        $this->isEditing = false;
        $this->showForm = true;
    }

    public function openEdit(string $maLo): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $row = $this->findRow($maLo);
        if (null === $row) {
            $this->errorMessage = 'Không tìm thấy lô '.$maLo.'.';

            return;
        }

        $this->form = [
            'ma_lo' => (string) ($row['ma_lo'] ?? ''),
            'ten_lo' => (string) ($row['ten_lo'] ?? ''),
            'han_dung' => isset($row['han_dung']) ? substr((string) $row['han_dung'], 0, 10) : '',
            'trang_thai' => (string) ($row['trang_thai'] ?? ''),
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
            'form.ma_lo' => ['required', 'string', 'max:20'],
            'form.ten_lo' => ['required', 'string', 'max:255'],
        ], [
            'form.ma_lo.required' => 'Mã lô không được rỗng.',
            'form.ten_lo.required' => 'Tên lô không được rỗng.',
        ]);

        $maLo = trim((string) $this->form['ma_lo']);
        $payload = [
            'pMa_cty' => $this->companyId(),
            'pMa_lo' => $maLo,
            'pTen_lo' => trim((string) $this->form['ten_lo']),
            'pHan_dung' => (string) $this->form['han_dung'],
            'pTrang_thai' => trim((string) $this->form['trang_thai']),
            'pKsd' => (bool) $this->form['ksd'],
            'pLUser' => $this->lUser(),
        ];

        try {
            $procedure = $this->isEditing ? 'asINUpdDMLO' : 'asINInsDMLO';
            $this->callWriteProcedure($procedure, $payload);
            $this->statusMessage = $this->isEditing
                ? "Đã cập nhật lô hàng {$maLo}."
                : "Đã thêm lô hàng {$maLo}.";
            $this->showForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function confirmDelete(string $maLo): void
    {
        $this->deleteMaLo = $maLo;
        $this->showDeleteConfirm = true;
        $this->errorMessage = null;
        $this->statusMessage = null;
    }

    public function cancelDelete(): void
    {
        $this->deleteMaLo = null;
        $this->showDeleteConfirm = false;
    }

    public function deleteItem(): void
    {
        if (null === $this->deleteMaLo || '' === trim($this->deleteMaLo)) {
            return;
        }

        try {
            $this->callWriteProcedure('asINDelDMLO', [
                'pMa_cty' => $this->companyId(),
                'pMa_lo' => $this->deleteMaLo,
            ]);
            $this->statusMessage = "Đã xóa lô hàng {$this->deleteMaLo}.";
            $this->deleteMaLo = null;
            $this->showDeleteConfirm = false;
            $this->showForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function openRename(string $maLo): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $this->renameForm = ['old_ma_lo' => $maLo, 'new_ma_lo' => $maLo];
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
            'renameForm.old_ma_lo' => ['required', 'string'],
            'renameForm.new_ma_lo' => ['required', 'string', 'max:20'],
        ]);

        $old = trim((string) $this->renameForm['old_ma_lo']);
        $new = trim((string) $this->renameForm['new_ma_lo']);
        if ($old === $new) {
            $this->showRenameForm = false;

            return;
        }

        try {
            AsDoiMa::call([
                'pMa_Cty' => $this->companyId(),
                'pCode_name' => 'MA_LO',
                'pOldValue' => $old,
                'pNewValue' => $new,
                'pTable_name' => 'INDMLO',
            ]);
            $this->statusMessage = "Đã đổi mã lô {$old} thành {$new}.";
            $this->showRenameForm = false;
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function render(): View
    {
        return view('catalog::in.dict.indmlo', [
            'items' => $this->getItems(),
        ])->layout('catalog::layouts.app');
    }

    protected function getItems()
    {
        try {
            $rows = AsINGetDMLO::call([
                'pMa_cty' => $this->companyId(),
                'pMa_lo' => $this->pMa_lo,
                'pStruct' => '0',
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được danh mục lô: '.$e->getMessage();
        }

        $rows = collect($rows)->map(static fn ($item) => (object) [
            'ma_lo' => $item->ma_lo ?? $item->MA_LO ?? '',
            'ten_lo' => $item->ten_lo ?? $item->TEN_LO ?? '',
            'han_dung' => $item->han_dung ?? $item->HAN_DUNG ?? null,
            'trang_thai' => $item->trang_thai ?? $item->TRANG_THAI ?? '',
            'ksd' => (bool) ($item->ksd ?? $item->KSD ?? false),
            'cdate' => $item->cdate ?? $item->CDATE ?? null,
            'cuser' => $item->cuser ?? $item->CUSER ?? '',
            'ldate' => $item->ldate ?? $item->LDATE ?? null,
            'luser' => $item->luser ?? $item->LUSER ?? '',
        ]);

        $needle = '' !== $this->pMa_lo ? $this->pMa_lo : $this->search;
        if ('' !== $needle) {
            $s = mb_strtolower($needle);
            return $rows->filter(static fn ($it) => str_contains(mb_strtolower((string) $it->ma_lo), $s) || str_contains(mb_strtolower((string) $it->ten_lo), $s))->values();
        }

        return $rows;
    }

    /** @return array<string,mixed>|null */
    private function findRow(string $maLo): ?array
    {
        $rows = AsINGetDMLO::call([
            'pMa_cty' => $this->companyId(),
            'pMa_lo' => $maLo,
            'pStruct' => '0',
        ]);

        foreach ($rows as $row) {
            $arr = (array) $row;
            if ((string) ($arr['ma_lo'] ?? '') === $maLo) {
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
