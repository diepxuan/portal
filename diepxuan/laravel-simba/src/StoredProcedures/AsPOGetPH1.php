<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 * @author     Tran Ngoc Duc <caothu91@gmail.com>
 *
 * @lastupdate 2026-02-15 00:37:14
 */

namespace Diepxuan\Simba\StoredProcedures;

use Diepxuan\Simba\SModel\SModel;
use Illuminate\Support\Collection;
use Diepxuan\Simba\Helper\ParamHelper;

class AsPOGetPH1
{
    /**
     * Call stored procedure asPOGetPH1
     *
     * @param array $params Procedure parameters
     * @return Collection
     */
    public static function call(array $params): Collection
    {
        $paramObj = ParamHelper::fromArray($params);
        $connection = (new SModel())->getConnectionName();

        // SP `asPOGetPH1` build temp table #POPH1 (SELECT TOP 1 ... INTO #POPH1)
        // rồi SELECT tiếp. PDO/ODBC của ProcedureCaller (chỉ đọc result set đầu,
        // không nextRowset) ném "The active result for the query contains no
        // fields" → đọc result set cuối bằng PDO prepare/execute + nextRowset.
        $sql = 'SET NOCOUNT ON;' . "\n" . 'EXEC [dbo].[asPOGetPH1]' . "\n"
            . "    @pMa_cty = " . ProcedureCaller::toUnicodeLiteral($paramObj->pMa_cty ?? null) . ",\n"
            . "    @pStt_rec = " . ProcedureCaller::toUnicodeLiteral($paramObj->pStt_rec ?? null) . ",\n"
            . "    @pMa_ct = " . ProcedureCaller::toUnicodeLiteral($paramObj->pMa_ct ?? null) . ",\n"
            . "    @pStruct = " . ProcedureCaller::toUnicodeLiteral($paramObj->pStruct ?? null);

        $pdo  = \Illuminate\Support\Facades\DB::connection($connection)->getPdo();
        $stmt = $pdo->prepare($sql);
        $stmt->execute();

        $rows = [];
        do {
            if ($stmt->columnCount() > 0) {
                $fetched = $stmt->fetchAll(\PDO::FETCH_ASSOC);
                if ([] !== $fetched) {
                    $rows = $fetched;
                }
            }
        } while ($stmt->nextRowset());

        try {
            $stmt->closeCursor();
        } catch (\Throwable) {
            // bỏ qua lỗi closeCursor sau khi đã đọc hết
        }

        return collect($rows);
    }

    /**
     * Call stored procedure asPOGetPH1 with named parameters
     *
     * @param string $Ma_cty
     * @param string $Stt_rec
     * @param string $Ma_ct
     * @param string $Struct
     * @return Collection
     */
    public static function callWithParams(string $Ma_cty = null, string $Stt_rec = null, string $Ma_ct = null, string $Struct = null): Collection
    {
        $params = [
            'pMa_cty' => $Ma_cty,
            'pStt_rec' => $Stt_rec,
            'pMa_ct' => $Ma_ct,
            'pStruct' => $Struct
        ];

        return self::call($params);
    }
}
