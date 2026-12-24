<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 * @author     Tran Ngoc Duc <caothu91@gmail.com>
 *
 * @lastupdate 2026-02-15 00:37:04
 */

namespace Diepxuan\Simba\StoredProcedures;

use Diepxuan\Simba\SModel\SModel;
use Illuminate\Support\Collection;
use Diepxuan\Simba\Helper\ParamHelper;

class AsPOUpdDmGiaMua
{
    /**
     * Call stored procedure asPOUpdDmGiaMua
     *
     * @param array $params Procedure parameters
     * @return Collection
     */
    public static function call(array $params): Collection
    {
        $paramObj = ParamHelper::fromArray($params);
        $connection = (new SModel())->getConnectionName();

        return ProcedureCaller::call('asPOUpdDmGiaMua', [
            'pMa_cty' => \Diepxuan\Simba\Support\RequiredCompany::from($paramObj->pMa_cty ?? null, 'AsPOUpdDmGiaMua'),
            'pMa_vt' => $paramObj->pMa_vt ?? null,
            'pNgay_ad' => $paramObj->pNgay_ad ?? null,
            'pMa_nt' => $paramObj->pMa_nt ?? null,
            'pGia_nt0' => $paramObj->pGia_nt0 ?? null,
            'pLUser' => $paramObj->pLUser ?? null,
            // pRet là OUTPUT bắt buộc — không phải giá trị thường.
            'pRet' => ['type' => 'INT', 'output' => true]
        ], $connection);
    }

    /**
     * Call stored procedure asPOUpdDmGiaMua with named parameters
     *
     * @param string $Ma_cty
     * @param string $Ma_vt
     * @param string $Ngay_ad
     * @param string $Ma_nt
     * @param float $Gia_nt0
     * @param string $LUser
     * @param int $Ret
     * @return Collection
     */
    public static function callWithParams(string $Ma_cty = null, string $Ma_vt = null, string $Ngay_ad = null, string $Ma_nt = null, float $Gia_nt0 = null, string $LUser = null, int $Ret = null): Collection
    {
        $params = [
            'pMa_cty' => $Ma_cty,
            'pMa_vt' => $Ma_vt,
            'pNgay_ad' => $Ngay_ad,
            'pMa_nt' => $Ma_nt,
            'pGia_nt0' => $Gia_nt0,
            'pLUser' => $LUser,
            'pRet' => $Ret
        ];

        return self::call($params);
    }
}
