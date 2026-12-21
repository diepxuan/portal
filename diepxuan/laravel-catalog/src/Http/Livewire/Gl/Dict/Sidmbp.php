<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 */

namespace Diepxuan\Catalog\Http\Livewire\Gl\Dict;

use Diepxuan\Catalog\Http\Livewire\So\Dict\Sidmbp as BaseSidmbp;

/**
 * Task 430 — Danh mục bộ phận (GL), menu 90.10.23.
 * Dùng chung bảng `SiDmBp` + SP asSIGet/Ins/Upd/DelDMBP với 2 module kia.
 */
class Sidmbp extends BaseSidmbp
{
    protected function moduleTitle(): string
    {
        return 'Bộ phận - Tổng hợp';
    }
}
