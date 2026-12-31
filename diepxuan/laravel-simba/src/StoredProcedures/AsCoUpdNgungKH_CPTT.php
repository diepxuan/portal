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

class AsCoUpdNgungKH_CPTT
{
    public static function call(array $params): Collection
    {
        $paramObj = ParamHelper::fromArray($params);
        $connection = (new SModel())->getConnectionName();

        return ProcedureCaller::call('asCoUpdNgungKH_CPTT', [
            'pMa_cty' => $paramObj->pMa_cty ?? null,
            'pMa_cptt' => $paramObj->pMa_cptt ?? null,
            'pNgay_tkh' => $paramObj->pNgay_tkh ?? null,
            'pKh_so_du' => $paramObj->pKh_so_du ?? null,
            'pIsUpd' => $paramObj->pIsUpd ?? null,
            'pRet' => ['type' => 'INT', 'output' => true],
        ], $connection);
    }
}
