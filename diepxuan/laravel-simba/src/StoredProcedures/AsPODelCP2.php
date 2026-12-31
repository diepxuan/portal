<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 * @author     Tran Ngoc Duc <caothu91@gmail.com>
 *
 * @lastupdate 2026-02-26 11:46:31
 */

namespace Diepxuan\Simba\StoredProcedures;

use Diepxuan\Simba\SModel\SModel;
use Illuminate\Support\Collection;
use Diepxuan\Simba\Helper\ParamHelper;
/**
 * Class AsPoDelCp2.
 *
 * Stored procedure: asPODelCP2
 * Mục đích: Xóa dữ liệu chi tiết chứng từ POCP2 (Purchase Order - Chi tiết phụ?).
 * Procedure xóa các bản ghi trong bảng POCP2 dựa trên mã công ty và số tham chiếu.
 *
 * Tham số:
 * - @pMa_cty (string, bắt buộc): Mã công ty (3 ký tự).
 * - @pStt_rec (string, bắt buộc): Số tham chiếu (stt_rec) của chứng từ cần xóa.
 * - @pRet (int, output): Kết quả trả về: 0 nếu xóa thành công, khác 0 nếu có lỗi (thường là mã lỗi SQL).
 *
 * Giá trị trả về:
 * - Procedure không trả về resultset, chỉ thiết lập giá trị output parameter @pRet.
 * - Cần đọc giá trị @pRet sau khi gọi để kiểm tra thành công.
 *
 * Ví dụ gọi:
 * ```php
 * $result = AsPoDelCp2::call([
 *     'pMa_cty' => '001',
 *     'pStt_rec' => 'PO202500001',
 * ]);
 * // Lấy giá trị output parameter
 * $ret = $result['pRet'] ?? null;
 * if ($ret === 0) {
 *     // Xóa thành công
 * }
 * ```
 *
 * Lưu ý:
 * - Procedure này thực hiện DELETE trực tiếp, cần đảm bảo quyền và ràng buộc khóa ngoại.
 * - Giá trị @pRet được gán bằng @@error, nếu có lỗi sẽ khác 0.
 */
class AsPODelCP2 extends StoredProcedure
{
    public const NAME = 'asPODelCP2';

    /**
     * Gọi stored procedure asPODelCP2.
     *
     * @param array $params mảng tham số với các khóa tương ứng tên tham số (có thể có tiền tố '@' hoặc không)
     *
     * @return mixed kết quả trả về từ procedure (có thể chứa output parameter)
     */
    public static function call(array $params = []): Collection
    {
        $paramObj = ParamHelper::fromArray($params);
        return parent::call(array_merge([
            'pMa_cty'  => \Diepxuan\Simba\Support\RequiredCompany::from($paramObj->pMa_cty ?? null, 'AsPODelCP2'),
            'pStt_rec' => $paramObj->pStt_rec ?? null,
            'pRet'     => $paramObj->pRet ?? null,
        ], $params));
    }

    /**
     * Call stored procedure asPODelCP2 with named parameters.
     */
    public static function callWithParams(?string $Ma_cty = null, ?string $Stt_rec = null, ?int $Ret = null): Collection
    {
        $params = [
            'pMa_cty'  => $Ma_cty,
            'pStt_rec' => $Stt_rec,
            'pRet'     => $Ret,
        ];

        return self::call($params);
    }
}
