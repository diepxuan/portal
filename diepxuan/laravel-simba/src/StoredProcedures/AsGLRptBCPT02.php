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

class AsGLRptBCPT02
{
    public static function call(array $params): Collection
    {
        $paramObj = ParamHelper::fromArray($params);
        $connection = (new SModel())->getConnectionName();

        // ⚠️ BUG ĐÃ SỬA (2026-12-27): wrapper chỉ gửi 1 tham số `pMa_cty`,
        // SP `asGLRptBCPT02` cần 5 tham số → SQL Server báo
        // "Procedure or function 'asGLRptBCPT02' expects parameter '@pTk',
        // which was not supplied".
        // Tham số thật: @pMa_cty, @pTk, @pNgay1, @pNgay2, @pMaNt
        // (nguồn: INFORMATION_SCHEMA.PARAMETERS + frmGLRptBCPT02.LoadData()).
        return ProcedureCaller::call('asGLRptBCPT02', [
            'pMa_cty' => $paramObj->pMa_cty ?? null,
            'pTk' => $paramObj->pTk ?? null,
            'pNgay1' => $paramObj->pNgay1 ?? null,
            'pNgay2' => $paramObj->pNgay2 ?? null,
            'pMaNt' => $paramObj->pMaNt ?? null,
        ], $connection);
    }
}
