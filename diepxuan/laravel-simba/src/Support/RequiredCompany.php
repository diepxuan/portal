<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-11-29
 */

namespace Diepxuan\Simba\Support;

use InvalidArgumentException;

/**
 * Lấy mã công ty bắt buộc cho lời gọi Stored Procedure.
 *
 * TRƯỚC ĐÂY các wrapper `StoredProcedures/*.php` dùng:
 *
 *     'pMa_cty' => $paramObj->pMa_cty ?? SModel::CTY,   // '001'
 *
 * nghĩa là nếu caller quên truyền `pMa_cty`, wrapper **lặng lẽ** dùng công ty
 * `'001'`. Với dữ liệu kế toán đa công ty, đây là lỗi nguy hiểm: đọc/ghi nhầm
 * công ty mà không có bất kỳ cảnh báo nào.
 *
 * Nay dùng helper này để **fail-fast**: thiếu `pMa_cty` → ném exception ngay,
 * buộc caller sửa. Thà lộ lỗi còn hơn ghi nhầm sổ sách.
 *
 * `ma_cty` là `NVARCHAR(3)` (simba-docs/tables/sysCompany.md) nên luôn trả về
 * CHUỖI, bảo toàn leading zero (`'001'` không thành `1`).
 */
final class RequiredCompany
{
    /**
     * Lấy mã công ty từ tham số, ném lỗi nếu thiếu.
     *
     * @param mixed  $value    Giá trị caller truyền (có thể null/'' thiếu)
     * @param string $spName   Tên SP — dùng trong thông báo lỗi để dễ tra
     *
     * @throws InvalidArgumentException Khi không có mã công ty
     */
    public static function from(mixed $value, string $spName = ''): string
    {
        $code = null === $value ? '' : trim((string) $value);

        if ('' === $code) {
            $suffix = '' === $spName ? '' : " khi gọi SP `{$spName}`";

            throw new InvalidArgumentException(
                'Thiếu tham số `pMa_cty`' . $suffix . '. '
                . 'Mã công ty là bắt buộc (NVARCHAR(3), vd \'001\') — '
                . 'không còn fallback về \'001\'. '
                . 'Sửa caller: truyền `pMa_cty` (thường là CompanyCode::current()).'
            );
        }

        // Bảo toàn leading zero theo cột NVARCHAR(3): '1' -> '001'.
        if (ctype_digit($code) && \strlen($code) < 3) {
            $code = str_pad($code, 3, '0', STR_PAD_LEFT);
        }

        return $code;
    }
}
