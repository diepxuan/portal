<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 * @author     Tran Ngoc Duc <caothu91@gmail.com>
 *
 * @lastupdate 2026-02-12 11:36:13
 */

namespace Diepxuan\Simba\StoredProcedures;

use Diepxuan\Simba\SModel\SModel;
use Illuminate\Support\Collection;
use Diepxuan\Simba\Helper\ParamHelper;
/**
 * Class AsGLRptBCTCTMVI15a
 *
 * Stored procedure: asGLRptBCTCTMVI15a
 * Purpose: (SP that chi co 4 tham so: @pMa_cty, @pMau, @pNgay1, @pNgay2;
 * @pTk_01 bi comment trong SP → KHONG phai tham so).
 *
 * Tham số:
 * - @pMa_cty (NVARCHAR(3)): Tham số đầu vào.
 * - @pMau (NVARCHAR(10)): Tham số đầu vào.
 * - @pNgay1 (SMALLDATETIME): Tham số đầu vào.
 * - @pNgay2 (SMALLDATETIME): Tham số đầu vào.
 *
 * Giá trị mặc định: Không có.
 *
 * Kết quả trả về: Collection kết quả truy vấn.
 *
 * Example call:
 * ```php
 * $params = [
            'pMa_cty' => '',
            'pMau' => '',
            'pNgay1' => '',
            'pNgay2' => '',
 * ];
 * $result = AsGLRptBCTCTMVI15a::call($params);
 * ```
 */
class AsGLRptBCTCTMVI15a
{
    public static function call(array $params): Collection
    {
        $paramObj = ParamHelper::fromArray($params);
        $connection = (new SModel())->getConnectionName();

        return ProcedureCaller::call('asGLRptBCTCTMVI15a', [
            'pMa_cty' => $paramObj->pMa_cty ?? null,
            'pMau' => $paramObj->pMau ?? null,
            'pNgay1' => $paramObj->pNgay1 ?? null,
            'pNgay2' => $paramObj->pNgay2 ?? null,
            // ⚠️ BUG ĐÃ SỬA (2026-12-27): BỎ 'pTk_01' — SP `asGLRptBCTCTMVI15a`
            // chỉ có **4 tham số** (@pMa_cty, @pMau, @pNgay1, @pNgay2);
            // `--@pTk_01 NVARCHAR(20)='311'` bị COMMENT OUT trong SP →
            // gửi pTk_01 gây SQL Server "has too many arguments specified"
            // → mẫu VI.15a KHÔNG chạy được.
        ], $connection);
    }
}
