<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 * @author     Tran Ngoc Duc <caothu91@gmail.com>
 *
 * @lastupdate 2026-02-11 11:12:00
 */

namespace Diepxuan\Simba\StoredProcedures;

use Diepxuan\Simba\SModel\SModel;
use Illuminate\Support\Collection;
use Diepxuan\Simba\Helper\ParamHelper;

class AsGLRptNKC01
{
    public static function call(array $params): Collection
    {
        $paramObj = ParamHelper::fromArray($params);
        $connection = (new SModel())->getConnectionName();

        return ProcedureCaller::call('asGLRptNKC01', [
            'pMa_Cty'        => \Diepxuan\Simba\Support\RequiredCompany::from($paramObj->pMa_Cty ?? null, 'AsGLRptNKC01'),
            'pNgay_Ct1'      => $paramObj->pNgay_Ct1 ?? null,
            'pNgay_Ct2'      => $paramObj->pNgay_Ct2 ?? null,
            'pTk'            => $paramObj->pTk ?? null,
            'pMa_Nt'         => $paramObj->pMa_Nt ?? '',
            'pStt_dong_nkc'  => $paramObj->pStt_dong_nkc ?? 1,
        ], $connection);
    }
}
