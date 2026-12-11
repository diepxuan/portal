<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 * @author     Tran Ngoc Duc <caothu91@gmail.com>
 *
 * @lastupdate 2026-02-12 09:16:00
 */

namespace Diepxuan\Simba\StoredProcedures;

use Diepxuan\Simba\SModel\SModel;
use Illuminate\Support\Collection;
use Diepxuan\Simba\Helper\ParamHelper;

class AsARDelDMKH
{
    public static function call(array $params): Collection
    {
        $paramObj = ParamHelper::fromArray($params);
        $connection = (new SModel())->getConnectionName();

        return ProcedureCaller::call('asARDelDMKH', [
            'pMa_cty' => $paramObj->pMa_cty ?? null,
            'pMa_kh'  => $paramObj->pMa_kh ?? null,
            // SP khai bao @pRet la OUTPUT bat buoc (xem asAPDelCT1 cung pattern).
            // simba-docs/procedures/AR/procedures.md ghi thieu tham so nay —
            // SQL Server bao "expects parameter '@pRet', which was not supplied".
            'pRet'    => ['type' => 'INT', 'output' => true],
        ], $connection);
    }
}
