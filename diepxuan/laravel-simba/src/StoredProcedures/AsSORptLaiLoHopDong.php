<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 * @author     Tran Ngoc Duc <caothu91@gmail.com>
 *
 * @lastupdate 2026-02-12 00:00:00
 */

namespace Diepxuan\Simba\StoredProcedures;

use Diepxuan\Simba\SModel\SModel;
use Illuminate\Support\Collection;
use Diepxuan\Simba\Helper\ParamHelper;

class AsSORptLaiLoHopDong
{
    public static function call(array $params): Collection
    {
        $paramObj = ParamHelper::fromArray($params);
        $connection = (new SModel())->getConnectionName();

        return ProcedureCaller::call('asSORptLaiLoHopDong', [
            'pMa_cty'  => $paramObj->pMa_cty ?? null,
            'pNgay1'   => $paramObj->pNgay1 ?? null,
            'pNgay2'   => $paramObj->pNgay2 ?? null,
            'pMa_hd'   => $paramObj->pMa_hd ?? null,
            'pMa_kh'   => $paramObj->pMa_kh ?? null,
            'pTk_DT'   => $paramObj->pTk_DT ?? null,
            'pTkDu_DT' => $paramObj->pTkDu_DT ?? null,
            'pPsNc_DT' => $paramObj->pPsNc_DT ?? null,
            'pTk_CP'   => $paramObj->pTk_CP ?? null,
            'pTkDu_CP' => $paramObj->pTkDu_CP ?? null,
            'pPsNc_CP' => $paramObj->pPsNc_CP ?? null,
        ], $connection);
    }
}
