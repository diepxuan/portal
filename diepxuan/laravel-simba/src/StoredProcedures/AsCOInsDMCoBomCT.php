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

class AsCOInsDMCoBomCT
{
    public static function call(array $params): Collection
    {
        $paramObj = ParamHelper::fromArray($params);
        $connection = (new SModel())->getConnectionName();

        return ProcedureCaller::call('asCOInsDMCoBomCT', [
            'pUser' => $paramObj->pUser ?? null,
            'pSo_luong' => $paramObj->pSo_luong ?? null,
            'pvt_chinh' => $paramObj->pvt_chinh ?? null,
            'pMa_vt' => $paramObj->pMa_vt ?? null,
            'pMa_spct' => $paramObj->pMa_spct ?? null,
            'pMa_cty' => $paramObj->pMa_cty ?? null,
            'pRet' => ['type' => 'INT', 'output' => true],
        ], $connection);
    }
}
