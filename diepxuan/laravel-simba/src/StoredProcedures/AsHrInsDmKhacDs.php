<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 * @author     Tran Ngoc Duc <caothu91@gmail.com>
 *
 * @lastupdate 2026-02-11 11:17:00
 */

namespace Diepxuan\Simba\StoredProcedures;

use Diepxuan\Simba\SModel\SModel;
use Illuminate\Support\Collection;
use Diepxuan\Simba\Helper\ParamHelper;

class AsHrInsDmKhacDs
{
    public static function call(array $params): Collection
    {
        $paramObj = ParamHelper::fromArray($params);
        $connection = (new SModel())->getConnectionName();

        return ProcedureCaller::call('asHrInsDmKhacDs', [
            'pMa_cty'    => \Diepxuan\Simba\Support\RequiredCompany::from($paramObj->pMa_cty ?? null, 'AsHrInsDmKhacDs'),
            'pCode_name' => $paramObj->pCode_name ?? null,
            'pName'      => $paramObj->pName ?? null,
            'pStt'       => $paramObj->pStt ?? null,
            'pKsd'       => $paramObj->pKsd ?? null,
            'pCuser'     => $paramObj->pCuser ?? null,
        ], $connection);
    }
}
