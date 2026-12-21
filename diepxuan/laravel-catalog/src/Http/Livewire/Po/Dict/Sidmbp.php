<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 */

namespace Diepxuan\Catalog\Http\Livewire\Po\Dict;

use Diepxuan\Catalog\Http\Livewire\So\Dict\Sidmbp as BaseSidmbp;

/**
 * Task 430 — Danh mục bộ phận (PO), menu 10.90.11.
 * Dùng chung bảng `SiDmBp` + SP asSIGet/Ins/Upd/DelDMBP với 2 module kia.
 */
class Sidmbp extends BaseSidmbp
{
    protected function moduleTitle(): string
    {
        return 'Bộ phận - Mua hàng';
    }
}
