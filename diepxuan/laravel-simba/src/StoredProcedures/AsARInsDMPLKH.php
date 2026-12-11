<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 * @author     Tran Ngoc Duc <caothu91@gmail.com>
 *
 * @lastupdate 2026-02-12 12:47:00
 */

namespace Diepxuan\Simba\StoredProcedures;

use Diepxuan\Simba\SModel\SModel;
use Illuminate\Support\Collection;
use Diepxuan\Simba\Helper\ParamHelper;

class AsARInsDMPLKH
{
    public static function call(array $params): Collection
    {
        $paramObj = ParamHelper::fromArray($params);
        $connection = (new SModel())->getConnectionName();

        return ProcedureCaller::call('asARInsDMPLKH', [
            'pMa_cty'    => $paramObj->pMa_cty ?? null,
            'pMa_plkh'   => $paramObj->pMa_plkh ?? null,
            'pTen_plkh'  => $paramObj->pTen_plkh ?? null,
            'pLoai'      => $paramObj->pLoai ?? null,
            'pKsd'       => $paramObj->pKsd ?? null,
            'pLUser'     => $paramObj->pLUser ?? null,
            'pRet' => ['type' => 'INT', 'output' => true],
        ], $connection);
    }
}
