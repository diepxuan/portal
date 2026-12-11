<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 * @author     Tran Ngoc Duc <caothu91@gmail.com>
 *
 * @lastupdate 2026-02-11 13:40:00
 */

namespace Diepxuan\Simba\StoredProcedures;

use Diepxuan\Simba\SModel\SModel;
use Illuminate\Support\Collection;
use Diepxuan\Simba\Helper\ParamHelper;
/**
 * Class AsInDelDMPLVT
 *
 * Stored procedure: asINDelDMPLVT
 * Purpose: Xóa bản ghi trong bảng INDMPLVT (danh mục phân loại vật tư) dựa trên mã công ty, mã phân loại và loại. Kiểm tra tồn tại trước khi xóa.
 *
 * Tham số:
 * - @pMa_cty (nvarchar(3)): Mã công ty. Bắt buộc.
 * - @pMa_plvt (nvarchar(8)): Mã phân loại vật tư. Bắt buộc.
 * - @pLoai (nvarchar(1)): Loại. Bắt buộc.
 * - @pRet (int output): Tham số output trả về mã lỗi (0 nếu thành công, 50004 nếu đã tồn tại, @@error nếu có lỗi).
 *
 * Giá trị mặc định:
 * - pMa_cty: mã công ty mặc định (SModel::CTY).
 *
 * Kết quả trả về: Không có result set (chỉ thực hiện delete).
 *
 * Example call:
 * ```php
 * $params = [
 *     'pMa_cty' => '001',
 *     'pMa_plvt' => 'PLVT01',
 *     'pLoai' => '1',
 * ];
 * $result = AsInDelDMPLVT::call($params);
 * ```
 */
class AsInDelDMPLVT
{
    public static function call(array $params): Collection
    {
        $paramObj = ParamHelper::fromArray($params);
        $connection = (new SModel())->getConnectionName();

        return ProcedureCaller::call('asINDelDMPLVT', [
            'pMa_cty'   => \Diepxuan\Simba\Support\RequiredCompany::from($paramObj->pMa_cty ?? null, 'AsInDelDMPLVT'),
            'pMa_plvt'  => $paramObj->pMa_plvt ?? null,
            'pLoai'     => $paramObj->pLoai ?? null,
            // pRet là output parameter, không truyền vào.,
            'pRet' => ['type' => 'INT', 'output' => true],
        ], $connection);
    }
}
