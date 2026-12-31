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

class AsCOPostCp2GlCt
{
    public static function call(array $params): Collection
    {
        $paramObj = ParamHelper::fromArray($params);
        $connection = (new SModel())->getConnectionName();

        return ProcedureCaller::call('asCOPostCp2GlCt', [
            'pMa_cty' => $paramObj->pMa_cty ?? null,
            'pMa_cptt' => $paramObj->pMa_cptt ?? null,
            'pTen_cptt' => $paramObj->pTen_cptt ?? null,
            'pMa_ct' => $paramObj->pMa_ct ?? null,
            'pNgay_ct' => $paramObj->pNgay_ct ?? null,
            'pTk_cp' => $paramObj->pTk_cp ?? null,
            'pTk_cptt' => $paramObj->pTk_cptt ?? null,
            'pKhau_Hao' => $paramObj->pKhau_Hao ?? null,
            'pMa_phi' => $paramObj->pMa_phi ?? null,
            'pMa_spct' => $paramObj->pMa_spct ?? null,
        ], $connection);
    }
}
