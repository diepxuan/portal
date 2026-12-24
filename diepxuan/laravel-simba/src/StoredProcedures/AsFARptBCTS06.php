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

class AsFARptBCTS06
{
    public static function call(array $params): Collection
    {
        $paramObj = ParamHelper::fromArray($params);
        $connection = (new SModel())->getConnectionName();

        return ProcedureCaller::call('asFARptBCTS06', [
            'pMa_Cty' => $paramObj->pMa_Cty ?? null,
            'pNgay_Dk' => $paramObj->pNgay_Dk ?? null,
            'pNgay_Ck' => $paramObj->pNgay_Ck ?? null,
            'pMa_bpsd' => $paramObj->pMa_bpsd ?? null,
            'pMa_phi' => $paramObj->pMa_phi ?? null,
            'pMa_spct' => $paramObj->pMa_spct ?? null,
        ], $connection);
    }

    /**
     * Goi asFARptBCTS06 va tra ve TAT CA result set.
     *
     * SP tra 2 result set, rowset dau **0 cot** (temporary table #Kq) ->
     * goi bang DB::select() se loi "The active result for the query contains
     * no fields". Dung PDO rowset loop de doc het.
     *
     * @return array{kq: Collection, all: array<int, array<int, array<string,mixed>>>}
     */
    public static function callWithDataSets(array $params): array
    {
        $paramObj = ParamHelper::fromArray($params);
        $connection = (new SModel())->getConnectionName();

        $execParts = [];
        foreach ([
            'pMa_Cty' => $paramObj->pMa_Cty ?? null,
            'pNgay_Dk' => $paramObj->pNgay_Dk ?? null,
            'pNgay_Ck' => $paramObj->pNgay_Ck ?? null,
            'pMa_bpsd' => $paramObj->pMa_bpsd ?? null,
            'pMa_phi' => $paramObj->pMa_phi ?? null,
            'pMa_spct' => $paramObj->pMa_spct ?? null,
        ] as $key => $value) {
            $execParts[] = '@'.$key.' = '.ProcedureCaller::toUnicodeLiteral($value);
        }

        $sql = "SET NOCOUNT ON;\nEXECUTE [dbo].[asFARptBCTS06]\n    ".implode(",\n    ", $execParts);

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

        // Bao cao 1 bang: gop tat ca rowset co du lieu thanh 'ph'.
        $rows = [];
        foreach ($sets as $set) {
            foreach ($set as $r) {
                $rows[] = $r;
            }
        }

        return [
            'ph' => collect($rows),
            'ct' => collect([]),
        ];
    }
}
