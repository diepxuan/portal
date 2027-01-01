<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 * @author     Tran Ngoc Duc <caothu91@gmail.com>
 *
 * @lastupdate 2026-02-13 00:03:49
 */

namespace Diepxuan\Simba\StoredProcedures;

use Diepxuan\Simba\SModel\SModel;
use Illuminate\Support\Collection;
use Diepxuan\Simba\Helper\ParamHelper;

class AsGLRptBCTCCDTf03A
{
    public static function call(array $params): Collection
    {
        $paramObj = ParamHelper::fromArray($params);
        $connection = (new SModel())->getConnectionName();

        return ProcedureCaller::call('asGLRptBCTCCDTf03A', [
            'pMa_cty' => $paramObj->pMa_cty ?? null,
            'pNgay1' => $paramObj->pNgay1 ?? null,
            'pNgay2' => $paramObj->pNgay2 ?? null,
            'pTk_xl' => $paramObj->pTk_xl ?? $paramObj->pTk_xaylap ?? '',
            'pTk_tb' => $paramObj->pTk_tb ?? $paramObj->pTk_Thietbi ?? '',
            'pTk_bt' => $paramObj->pTk_bt ?? $paramObj->pTk_boithuong ?? '',
            'pTk_ql' => $paramObj->pTk_ql ?? $paramObj->pTk_QLDA ?? '',
            'pTk_tv' => $paramObj->pTk_tv ?? $paramObj->pTk_TuVan ?? '',
            'pTk_khac' => $paramObj->pTk_khac ?? $paramObj->pTk_Khac ?? '',
            'pMa_spct' => $paramObj->pMa_spct ?? $paramObj->pMa_SPCT ?? ''
        ], $connection);
    }
}
