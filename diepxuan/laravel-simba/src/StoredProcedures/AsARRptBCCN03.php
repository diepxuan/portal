<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 * @author     Tran Ngoc Duc <caothu91@gmail.com>
 *
 * @lastupdate 2026-02-15 00:36:50
 */

namespace Diepxuan\Simba\StoredProcedures;

use Diepxuan\Simba\SModel\SModel;
use Illuminate\Support\Collection;
use Diepxuan\Simba\Helper\ParamHelper;

class AsARRptBCCN03
{
    /**
     * Call stored procedure asARRptBCCN03
     *
     * @param array $params Procedure parameters
     * @return Collection
     */
    public static function call(array $params): Collection
    {
        $paramObj = ParamHelper::fromArray($params);
        $connection = (new SModel())->getConnectionName();

        return ProcedureCaller::call('asARRptBCCN03', [
            'ma_cty' => $paramObj->ma_cty ?? null,
            'Ngay1' => $paramObj->Ngay1 ?? null,
            'Ngay2' => $paramObj->Ngay2 ?? null,
            'Tk' => $paramObj->Tk ?? null,
            'ma_kh' => $paramObj->ma_kh ?? null,
            'ma_plkh1' => $paramObj->ma_plkh1 ?? null,
            'ma_plkh2' => $paramObj->ma_plkh2 ?? null,
            'ma_plkh3' => $paramObj->ma_plkh3 ?? null,
            'ma_nt' => $paramObj->ma_nt ?? null,
        ], $connection);
    }

    /**
     * Call stored procedure asARRptBCCN03 with named parameters
     *
     * @param string $SysMsg1
     * @return Collection
     */
    public static function callWithParams(string $SysMsg1 = null): Collection
    {
        $params = [
            'pSysMsg1' => $SysMsg1
        ];

        return self::call($params);
    }
}
