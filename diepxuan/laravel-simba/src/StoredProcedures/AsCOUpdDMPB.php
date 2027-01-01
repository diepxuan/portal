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

class AsCOUpdDMPB
{
    public static function call(array $params): Collection
    {
        $paramObj = ParamHelper::fromArray($params);
        $connection = (new SModel())->getConnectionName();

        return ProcedureCaller::call('asCOUpdDMPB', [
            'pMa_cty' => $paramObj->pMa_cty ?? null,
            'pID' => $paramObj->pID ?? null,
            'pStt' => $paramObj->pStt ?? null,
            'pModuleId' => $paramObj->pModuleId ?? null,
            'pTen_bt' => $paramObj->pTen_bt ?? null,
            'pTk_pb' => $paramObj->pTk_pb ?? null,
            'pSo_ct' => $paramObj->pSo_ct ?? null,
            'pKsd' => $paramObj->pKsd ?? null,
            'pUser' => $paramObj->pUser ?? null,
            'pTheoSPCT' => $paramObj->pTheoSPCT ?? null,
            'pTheoBP' => $paramObj->pTheoBP ?? null,
            'pTheoTKDU' => $paramObj->pTheoTKDU ?? null,
            'pRet' => ['type' => 'INT', 'output' => true],
        ], $connection);
    }
}
