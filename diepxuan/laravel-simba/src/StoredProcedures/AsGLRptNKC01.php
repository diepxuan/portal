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

/**
 * asGLRptNKC01 — Sổ cái tài khoản (mẫu 01).
 *
 * ⚠️ SP này `IF ... EXEC asGLRptNKC011 / asGLRptNKC012` -> khi gọi qua
 * ProcedureCaller (chỉ đọc 1 result set dau) se bao
 * "The active result for the query contains no fields".
 * => `call()` doc het cac rowset bang PDO (do..while nextRowset) roi gop lai.
 */
class AsGLRptNKC01
{
    public static function call(array $params): Collection
    {
        $paramObj = ParamHelper::fromArray($params);
        $connection = (new SModel())->getConnectionName();

        $execParts = [];
        foreach ([
            'pMa_Cty'        => \Diepxuan\Simba\Support\RequiredCompany::from($paramObj->pMa_Cty ?? null, 'AsGLRptNKC01'),
            'pNgay_Ct1'      => $paramObj->pNgay_Ct1 ?? null,
            'pNgay_Ct2'      => $paramObj->pNgay_Ct2 ?? null,
            'pTk'            => $paramObj->pTk ?? null,
            'pMa_Nt'         => $paramObj->pMa_Nt ?? '',
            'pStt_dong_nkc'  => $paramObj->pStt_dong_nkc ?? 1,
        ] as $key => $value) {
            $execParts[] = '@'.$key.' = '.ProcedureCaller::toUnicodeLiteral($value);
        }

        $sql = "SET NOCOUNT ON;\nEXECUTE [dbo].[asGLRptNKC01]\n    ".implode(",\n    ", $execParts);
        $pdo = \Illuminate\Support\Facades\DB::connection($connection)->getPdo();
        $stmt = $pdo->prepare($sql);
        $stmt->execute();

        $rows = [];
        do {
            if ($stmt->columnCount() > 0) {
                foreach ($stmt->fetchAll(\PDO::FETCH_ASSOC) ?: [] as $r) {
                    $rows[] = $r;
                }
            }
        } while ($stmt->nextRowset());

        try {
            $stmt->closeCursor();
        } catch (\Throwable) {
            // Bo qua loi closeCursor sau khi da doc het result set.
        }

        return collect($rows);
    }
}
