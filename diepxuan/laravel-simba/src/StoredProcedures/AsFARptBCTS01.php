<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 * @author     Tran Ngoc Duc <caothu91@gmail.com>
 *
 * @lastupdate 2026-02-13 00:00:12
 */

namespace Diepxuan\Simba\StoredProcedures;

use Diepxuan\Simba\SModel\SModel;
use Illuminate\Support\Collection;
use Diepxuan\Simba\Helper\ParamHelper;

class AsFARptBCTS01
{
    public static function call(array $params): Collection
    {
        $paramObj = ParamHelper::fromArray($params);
        $connection = (new SModel())->getConnectionName();

        return ProcedureCaller::call('asFARptBCTS01', [
            'pMa_Cty' => $paramObj->pMa_Cty ?? null,
            'pNgay' => $paramObj->pNgay ?? null,
            'pMa_ts' => $paramObj->pMa_ts ?? null,
            'pMa_ts_all' => $paramObj->pMa_ts_all ?? null,
        ], $connection);
    }

    /**
     * Goi SP doc het cac result set (Master-Detail).
     *
     * SP `asFARptBCTS01` tra **2 result set**:
     *   - rowset 0: bien dong tai san (CtSource - Tables[0])
     *   - rowset 1: danh sach tai san co cot `tag` (PhSource - Tables[1])
     *
     * Form goc: `set_MyDGVPhSource(Tables[1])`, `set_MyDGVCtSource(Tables[0])`.
     * `ProcedureCaller` (DB::select) chi doc rowset dau -> mat danh sach tai san.
     * Dung PDO rowset loop doc het.
     *
     * @return array{ph: Collection, ct: Collection}
     */
    public static function callWithDataSets(array $params): array
    {
        $paramObj = ParamHelper::fromArray($params);
        $connection = (new SModel())->getConnectionName();

        $execParts = [];
        foreach ([
            'pMa_Cty' => $paramObj->pMa_Cty ?? null,
            'pNgay' => $paramObj->pNgay ?? null,
            'pMa_ts' => $paramObj->pMa_ts ?? null,
            'pMa_ts_all' => $paramObj->pMa_ts_all ?? null,
        ] as $key => $value) {
            $execParts[] = '@'.$key.' = '.ProcedureCaller::toUnicodeLiteral($value);
        }

        $sql = "SET NOCOUNT ON;\nEXECUTE [dbo].[asFARptBCTS01]\n    ".implode(",\n    ", $execParts);

        $pdo = \Illuminate\Support\Facades\DB::connection($connection)->getPdo();
        $stmt = $pdo->prepare($sql);
        $stmt->execute();

        $sets = [];
        do {
            if ($stmt->columnCount() > 0) {
                $sets[] = $stmt->fetchAll(\PDO::FETCH_ASSOC) ?: [];
            }
        } while ($stmt->nextRowset());

        try {
            $stmt->closeCursor();
        } catch (\Throwable) {
            // Bo qua loi closeCursor sau khi da doc het result set.
        }

        // Form goc: Tables[1] = danh sach tai san (master, co cot `tag`),
        //           Tables[0] = bien dong (detail).
        $master = $sets[1] ?? [];
        $detail = $sets[0] ?? [];

        return [
            'ph' => collect($master),
            'ct' => collect($detail),
        ];
    }
}
