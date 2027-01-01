<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 * @author     Tran Ngoc Duc <caothu91@gmail.com>
 *
 * @lastupdate 2026-02-12 13:15:00
 */

namespace Diepxuan\Simba\StoredProcedures;

use Diepxuan\Simba\SModel\SModel;
use Illuminate\Support\Collection;
use Diepxuan\Simba\Helper\ParamHelper;

class AsCoCalcCost_GD
{
    public static function call(array $params): Collection
    {
        $paramObj = ParamHelper::fromArray($params);
        $connection = (new SModel())->getConnectionName();

        return ProcedureCaller::call('asCoCalcCost_GD', [
            'pMa_cty' => $paramObj->pMa_cty ?? null,
            'pNam' => $paramObj->pNam ?? null,
            'pThang1' => $paramObj->pThang1 ?? null,
            'pThang2' => $paramObj->pThang2 ?? null,
            'pTk_154' => $paramObj->pTk_154 ?? null,
            'pTk_621' => $paramObj->pTk_621 ?? null,
            'pTk_622' => $paramObj->pTk_622 ?? null,
            'pTk_627' => $paramObj->pTk_627 ?? null,
            'pAction' => $paramObj->pAction ?? null,
        ], $connection);
    }
}
