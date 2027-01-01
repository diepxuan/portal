<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 * @author     Tran Ngoc Duc <caothu91@gmail.com>
 *
 * @lastupdate 2026-02-13 00:00:12
 */

namespace Diepxuan\Simba\StoredProcedures;

use Diepxuan\Simba\SModel\SModel;
use Illuminate\Support\Collection;
use Diepxuan\Simba\Helper\ParamHelper;

class AsFAUpdDMNHTS
{
    public static function call(array $params): Collection
    {
        $paramObj = ParamHelper::fromArray($params);
        $connection = (new SModel())->getConnectionName();

        return ProcedureCaller::call('asFAUpdDMNHTS', [
            'pMa_cty' => $paramObj->pMa_cty ?? null,
            'pMa_nhts' => $paramObj->pMa_nhts ?? null,
            'pLoai_nh' => $paramObj->pLoai_nh ?? null,
            'pTen_nhts' => $paramObj->pTen_nhts ?? null,
            'pKsd' => $paramObj->pKsd ?? null,
            'pLUser' => $paramObj->pLUser ?? null,
            'pRet' => ['type' => 'INT', 'output' => true],
        ], $connection);
    }
}
