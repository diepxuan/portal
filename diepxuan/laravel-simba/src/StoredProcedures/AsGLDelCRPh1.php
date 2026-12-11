<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 * @author     Tran Ngoc Duc <caothu91@gmail.com>
 *
 * @lastupdate 2026-02-11 12:22:00
 */

namespace Diepxuan\Simba\StoredProcedures;

use Diepxuan\Simba\SModel\SModel;
use Illuminate\Support\Collection;
use Diepxuan\Simba\Helper\ParamHelper;
/**
 * Class AsGLDelCRPh1
 *
 * Stored procedure: asGLDelCRPh1
 * Purpose: Xoá một bản ghi của CRPH1 (phiếu công nợ?) và các bảng liên quan.
 *
 * Tham số:
 * - @pMa_cty (nvarchar(3)): Mã công ty. Bắt buộc.
 * - @pStt_rec (nvarchar(20)): Số tham chiếu. Bắt buộc.
 * - @pLUser (nvarchar(20)): Người dùng thực hiện. Bắt buộc.
 * - @pRet (int output): Tham số output trả về mã lỗi (0 nếu thành công, @@error nếu có lỗi).
 *
 * Giá trị mặc định:
 * - pMa_cty: mã công ty mặc định (SModel::CTY).
 * - pLUser: null (phải cung cấp).
 *
 * Kết quả trả về: Không có result set (chỉ thực hiện delete).
 *
 * Example call:
 * ```php
 * $params = [
 *     'pMa_cty' => '001',
 *     'pStt_rec' => 'CRPH2023001',
 *     'pLUser' => 'admin',
 * ];
 * $result = AsGLDelCRPh1::call($params);
 * ```
 */
class AsGLDelCRPh1
{
    public static function call(array $params): Collection
    {
        $paramObj = ParamHelper::fromArray($params);
        $connection = (new SModel())->getConnectionName();

        return ProcedureCaller::call('asGLDelCRPh1', [
            'pMa_cty'  => \Diepxuan\Simba\Support\RequiredCompany::from($paramObj->pMa_cty ?? null, 'AsGLDelCRPh1'),
            'pStt_rec' => $paramObj->pStt_rec ?? null,
            'pLUser'   => $paramObj->pLUser ?? null,
            // pRet là output parameter, không truyền vào.,
            'pRet' => ['type' => 'INT', 'output' => true],
        ], $connection);
    }
}
