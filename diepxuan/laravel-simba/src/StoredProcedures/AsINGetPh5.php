<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 * @author     Tran Ngoc Duc <caothu91@gmail.com>
 *
 * @lastupdate 2026-02-11 10:57:00
 */

namespace Diepxuan\Simba\StoredProcedures;

use Diepxuan\Simba\SModel\SModel;
use Illuminate\Support\Collection;
use Diepxuan\Simba\Helper\ParamHelper;

class AsINGetPh5
{
    public static function call(array $params): Collection
    {
        $paramObj = ParamHelper::fromArray($params);
        $connection = (new SModel())->getConnectionName();

        return ProcedureCaller::call('asINGetPh5', [
            'pMa_cty'  => \Diepxuan\Simba\Support\RequiredCompany::from($paramObj->pMa_cty ?? null, 'AsINGetPh5'),
            'pStt_rec' => $paramObj->pStt_rec ?? '%',
            'pMa_ct'   => $paramObj->pMa_ct ?? '',
            'pStruct'  => $paramObj->pStruct ?? '0',
        ], $connection);
    }
}
