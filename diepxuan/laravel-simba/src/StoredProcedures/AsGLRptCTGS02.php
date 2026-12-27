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

class AsGLRptCTGS02
{
    public static function call(array $params): Collection
    {
        $paramObj = ParamHelper::fromArray($params);
        $connection = (new SModel())->getConnectionName();

        return ProcedureCaller::call('asGLRptCTGS02', [
            'pMa_cty' => $paramObj->pMa_cty ?? null,
            'pNgay_ct1' => $paramObj->pNgay_ct1 ?? null,
            'pNgay_ct2' => $paramObj->pNgay_ct2 ?? null,
            'pCtu1' => $paramObj->pCtu1 ?? null,
            // ⚠️ BUG ĐÃ SỬA (2026-12-27): thiếu 'pCtu2' → SP asGLRptCTGS02 có
            // 5 tham số (@pMa_cty, @pNgay_ct1, @pNgay_ct2, @pCtu1, @pCtu2);
            // thiếu pCtu2 → SQL Server lỗi "expects parameter '@pCtu2'".
            'pCtu2' => $paramObj->pCtu2 ?? null,
        ], $connection);
    }
}
