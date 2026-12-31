<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 * @author     Tran Ngoc Duc <caothu91@gmail.com>
 *
 * @lastupdate 2026-02-25 23:41:59
 */

namespace Diepxuan\Simba\StoredProcedures;

use Diepxuan\Simba\SModel\SModel;
use Illuminate\Support\Collection;
use Diepxuan\Simba\Helper\ParamHelper;
/**
 * Class AsFADelDMBPSD.
 *
 * Stored procedure: asFADelDMBPSD
 * Mục đích: Xóa danh mục Bộ phận sử dụng (BPSD) trong module Tài sản cố định.
 * Procedure thực hiện kiểm tra xem mã BPSD có tồn tại trong bảng FADMBPSD không thông qua procedure afChkExistsCodeDict.
 * Nếu không tồn tại (afChkExistsCodeDict trả về khác 0), sẽ trả về mã lỗi 50004.
 * Nếu tồn tại (afChkExistsCodeDict trả về 0), tiến hành xóa bản ghi trong bảng FADMBPSD và trả về @@error.
 *
 * Tham số:
 * - @pMa_cty (string, bắt buộc): Mã công ty (3 ký tự).
 * - @pMa_bpsd (string, bắt buộc): Mã bộ phận sử dụng (8 ký tự).
 * - @pRet (int, output): Kết quả trả về: 0 - Được phép xóa và xóa thành công, <>0 - Không được phép xóa hoặc có lỗi.
 *   - 50004: Mã BPSD không tồn tại (theo kiểm tra của afChkExistsCodeDict).
 *   - Giá trị khác: Lỗi SQL từ @@error sau khi DELETE.
 *
 * Giá trị trả về:
 * - Procedure không trả về resultset, chỉ thiết lập giá trị output parameter @pRet.
 * - Cần đọc giá trị @pRet sau khi gọi để kiểm tra.
 *
 * Ví dụ gọi:
 * ```php
 * $result = AsFADelDMBPSD::call([
 *     'pMa_cty' => '001',
 *     'pMa_bpsd' => 'BP001',
 * ]);
 * // Lấy giá trị output parameter
 * $ret = $result['pRet'] ?? null;
 * if ($ret === 0) {
 *     // Xóa thành công
 * } else {
 *     // Xóa thất bại, mã lỗi: $ret
 * }
 * ```
 *
 * Lưu ý:
 * - Procedure này sử dụng một stored procedure hệ thống khác (afChkExistsCodeDict) để kiểm tra tồn tại mã.
 * - Mã lỗi 50004 có thể là mã lỗi quy ước trong hệ thống Simba.
 * - Nếu xóa thành công, @@error thường là 0 (trừ khi có lỗi trigger hoặc ràng buộc).
 * - Cần đảm bảo quyền DELETE trên bảng FADMBPSD.
 */
class AsFADelDMBPSD
{
    /**
     * Gọi stored procedure asFADelDMBPSD.
     *
     * @param array $params mảng tham số với các khóa tương ứng tên tham số (có thể có tiền tố '@' hoặc không)
     *
     * @return mixed kết quả trả về từ procedure (có thể chứa output parameter)
     */
    public static function call(array $params): Collection
    {
        $paramObj = ParamHelper::fromArray($params);
        $connection = (new SModel())->getConnectionName();

        return ProcedureCaller::call('asFADelDMBPSD', [
            'pMa_cty'  => $paramObj->pMa_cty ?? null,
            'pMa_bpsd' => $paramObj->pMa_bpsd ?? null,
            'pRet' => ['type' => 'INT', 'output' => true],
        ], $connection);
    }
}
