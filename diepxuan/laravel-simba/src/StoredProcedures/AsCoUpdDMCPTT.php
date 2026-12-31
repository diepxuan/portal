<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 * @author     Tran Ngoc Duc <caothu91@gmail.com>
 *
 * @lastupdate 2026-02-12 13:15:00
 */

namespace Diepxuan\Simba\StoredProcedures;

use Diepxuan\Simba\SModel\SModel;
use Illuminate\Support\Collection;
use Diepxuan\Simba\Helper\ParamHelper;

class AsCoUpdDMCPTT
{
    public static function call(array $params): Collection
    {
        $paramObj = ParamHelper::fromArray($params);
        $connection = (new SModel())->getConnectionName();

        return ProcedureCaller::call('asCoUpdDMCPTT', [
            'pMa_cty' => $paramObj->pMa_cty ?? null,
            'pModuleid' => $paramObj->pModuleid ?? null,
            'pID' => $paramObj->pID ?? null,
            'pMa_cptt' => $paramObj->pMa_cptt ?? null,
            'pSo_ct' => $paramObj->pSo_ct ?? null,
            'pNgay_ct' => $paramObj->pNgay_ct ?? null,
            'pTen_cptt' => $paramObj->pTen_cptt ?? null,
            'pDvt' => $paramObj->pDvt ?? null,
            'pSo_luong' => $paramObj->pSo_luong ?? null,
            'pDon_gia' => $paramObj->pDon_gia ?? null,
            'pNg_gia' => $paramObj->pNg_gia ?? null,
            'pGt_da_kh' => $paramObj->pGt_da_kh ?? null,
            'pGt_cl' => $paramObj->pGt_cl ?? null,
            'pKy_pb' => $paramObj->pKy_pb ?? null,
            'pSo_ky' => $paramObj->pSo_ky ?? null,
            'pKh_ky' => $paramObj->pKh_ky ?? null,
            'pNgay_bdkh' => $paramObj->pNgay_bdkh ?? null,
            'pNgay_gt_cl' => $paramObj->pNgay_gt_cl ?? null,
            'pTk_cptt' => $paramObj->pTk_cptt ?? null,
            'pTk_cp' => $paramObj->pTk_cp ?? null,
            'pMa_bpsd' => $paramObj->pMa_bpsd ?? null,
            'pMa_spct' => $paramObj->pMa_spct ?? null,
            'pMa_phi' => $paramObj->pMa_phi ?? null,
            'pTinh_kh' => $paramObj->pTinh_kh ?? null,
            'pSua_kh' => $paramObj->pSua_kh ?? null,
            'pCUser' => $paramObj->pCUser ?? null,
            'pRet' => ['type' => 'INT', 'output' => true],
        ], $connection);
    }
}
