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

class AsGLRptNKC03
{
    public static function call(array $params): Collection
    {
        $paramObj = ParamHelper::fromArray($params);
        $connection = (new SModel())->getConnectionName();

        return ProcedureCaller::call('asGLRptNKC03', [
            'pMa_Cty'    => \Diepxuan\Simba\Support\RequiredCompany::from($paramObj->pMa_Cty ?? null, 'AsGLRptNKC03'),
            'pNgay_Ct1'  => $paramObj->pNgay_Ct1 ?? '',
            'pNgay_Ct2'  => $paramObj->pNgay_Ct2 ?? '',
            'pTk_List'   => $paramObj->pTk_List ?? '111,112',
            'pTkdu_List' => $paramObj->pTkdu_List ?? '',
            'pMa_Bp'     => $paramObj->pMa_Bp ?? '',
            'pMa_Nt'     => $paramObj->pMa_Nt ?? 'VND',
        ], $connection);
    }
}
