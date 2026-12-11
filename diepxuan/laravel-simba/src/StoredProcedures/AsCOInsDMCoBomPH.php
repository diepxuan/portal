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

class AsCOInsDMCoBomPH
{
    public static function call(array $params): Collection
    {
        $paramObj = ParamHelper::fromArray($params);
        $connection = (new SModel())->getConnectionName();

        return ProcedureCaller::call('asCOInsDMCoBomPH', [
            'pUser' => $paramObj->pUser ?? null,
            'pGhi_chu' => $paramObj->pGhi_chu ?? null,
            'pDon_gia_luong' => $paramObj->pDon_gia_luong ?? null,
            'pNgay2' => $paramObj->pNgay2 ?? null,
            'pNgay1' => $paramObj->pNgay1 ?? null,
            'pMa_spct' => $paramObj->pMa_spct ?? null,
            'pMa_cty' => $paramObj->pMa_cty ?? null,
            'pRet' => ['type' => 'INT', 'output' => true],
        ], $connection);
    }
}
