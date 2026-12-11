<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 * @author     Tran Ngoc Duc <caothu91@gmail.com>
 *
 * @lastupdate 2026-02-15 00:19:34
 */

namespace Diepxuan\Simba\StoredProcedures;

use Diepxuan\Simba\SModel\SModel;
use Illuminate\Support\Collection;
use Diepxuan\Simba\Helper\ParamHelper;

class AsPOInsDMCP
{
    /**
     * Call stored procedure asPOInsDMCP
     *
     * @param array $params Procedure parameters
     * @return Collection
     */
    public static function call(array $params): Collection
    {
        $paramObj = ParamHelper::fromArray($params);
        $connection = (new SModel())->getConnectionName();

        // Bug cu: truyen thang $params tho va pRet khong phai output param
        // -> SQL Server bao 'expects parameter @pRet, which was not supplied'.
        return ProcedureCaller::call('asPOInsDMCP', [
            'pMa_cty' => $paramObj->pMa_cty ?? null,
            'pMa_cp'  => $paramObj->pMa_cp ?? null,
            'pTen_cp' => $paramObj->pTen_cp ?? null,
            'pTt_pb'  => $paramObj->pTt_pb ?? null,
            'pKsd'    => $paramObj->pKsd ?? 0,
            'pLUser'  => $paramObj->pLUser ?? null,
            'pRet'    => ['type' => 'INT', 'output' => true],
        ], $connection);
    }

    /**
     * Call stored procedure asPOInsDMCP with named parameters
     *
     * @param string $Ma_cty
     * @param string $Ma_cp
     * @param string $Ten_cp
     * @param string $Tt_pb
     * @param bool $Ksd
     * @param string $LUser
     * @param int $Ret
     * @return Collection
     */
    public static function callWithParams(string $Ma_cty = null, string $Ma_cp = null, string $Ten_cp = null, string $Tt_pb = null, bool $Ksd = null, string $LUser = null, int $Ret = null): Collection
    {
        $params = [
            'pMa_cty' => $Ma_cty,
            'pMa_cp' => $Ma_cp,
            'pTen_cp' => $Ten_cp,
            'pTt_pb' => $Tt_pb,
            'pKsd' => $Ksd,
            'pLUser' => $LUser,
            'pRet' => $Ret
        ];

        return self::call($params);
    }
}
