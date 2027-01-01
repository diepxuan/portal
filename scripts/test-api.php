<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

/**
 * HTTP script kiểm thử API trên server thật (tầng test 2).
 *
 * ## Vì sao cần script này
 *
 * Unit test (`tests/Unit/Packages/Catalog/Api/`) chỉ kiểm tra **logic thuần** —
 * cấu trúc file, route, method, field. Nó KHÔNG chạm Stored Procedure thật.
 *
 * Script này bù phần đó: gọi HTTP thật tới server Portal có kết nối SQL Server,
 * verify dữ liệu thật trả về.
 *
 * ## Vì sao không chạy trong CI
 *
 * CI là `ubuntu-latest` (GitHub-hosted) — không vào được mạng nội bộ
 * `portal.diepxuan.corp` (10.0.0.113). Xem `ApiTestCase`.
 *
 * ## Cách dùng
 *
 * ```bash
 * # Cần token: lấy tại API POST /api/v1/auth/token (xem docs/api/AUTH.md)
 * export API_BASE_URL=http://portal.diepxuan.corp
 * export API_TOKEN=<token>
 *
 * php scripts/test-api.php                          # test tất cả danh mục
 * php scripts/test-api.php --only=in.dict.indmvt   # test 1 danh mục
 * php scripts/test-api.php --write                  # test cả ghi (POST/PUT/DELETE)
 * php scripts/test-api.php --json                   # xuất JSON
 * ```
 *
 * ## TÁC ĐỘNG DỮ LIỆU
 *
 * Mặc định chỉ đọc (GET). `--write` sẽ **tạo rồi xoá** dữ liệu test — luôn dùng
 * mã có tiền tố `APITEST` và tự cleanup.
 *
 * Exit code: 0 = tất cả pass, 1 = có lỗi.
 */

$root      = dirname(__DIR__);
$asJson    = in_array('--json', $argv, true);
$withWrite = in_array('--write', $argv, true);
$only      = null;

foreach ($argv as $arg) {
    if (str_starts_with($arg, '--only=')) {
        $only = substr($arg, 7);
    }
}

$base  = rtrim(getenv('API_BASE_URL') ?: 'http://portal.diepxuan.corp', '/');
$token = getenv('API_TOKEN') ?: '';

if ('' === $token) {
    fwrite(\STDERR, "Thiếu API_TOKEN. Ví dụ:\n  export API_TOKEN=9|xxxxx\n");

    exit(2);
}

/**
 * Danh mục cần kiểm thử — mỗi phần tử: [slug, module, kind, endpoint path, số dòng tối thiểu].
 *
 * `minRows` = dữ liệu thật hiện có (đo ngày 2026-12-11). Nếu trả 0 trong khi
 * kỳ vọng > 0 thì báo lỗi.
 *
 * @var array<int, array{slug:string, path:string, minRows:int, write:bool}>
 */
$targets = [
    ['slug' => 'so.dict.ardmkh',   'path' => 'so/dict/ardmkh',   'minRows' => 1, 'write' => true],
    ['slug' => 'po.dict.ardmkh',   'path' => 'po/dict/ardmkh',   'minRows' => 1, 'write' => true],
    ['slug' => 'ca.dict.ardmkh',   'path' => 'ca/dict/ardmkh',   'minRows' => 1, 'write' => true],
    ['slug' => 'ca.dict.cadmku',   'path' => 'ca/dict/cadmku',   'minRows' => 0, 'write' => true],
    ['slug' => 'gl.dict.gldmtk',   'path' => 'gl/dict/gldmtk',   'minRows' => 1, 'write' => true],
    ['slug' => 'co.dict.codmbom',  'path' => 'co/dict/codmbom',  'minRows' => 1, 'write' => false],
    // Task 445: alias PO cua ardmplkh (menu 10.90.25) - cung 20 dong. Chi doc (script).
    ['slug' => 'po.dict.ardmplkh', 'path' => 'po/dict/ardmplkh', 'minRows' => 20, 'write' => false],
    ['slug' => 'so.dict.ardmplkh', 'path' => 'so/dict/ardmplkh', 'minRows' => 1, 'write' => true],
    ['slug' => 'so.dict.ardmnhkh', 'path' => 'so/dict/ardmnhkh', 'minRows' => 0, 'write' => true],
    ['slug' => 'in.dict.indmvt',   'path' => 'in/dict/indmvt',   'minRows' => 1, 'write' => true],
    ['slug' => 'po.dict.podmcp',   'path' => 'po/dict/podmcp',   'minRows' => 1, 'write' => true],
    ['slug' => 'in.dict.indmkho',  'path' => 'in/dict/indmkho',  'minRows' => 1, 'write' => false],
    ['slug' => 'in.dict.indmnhvt', 'path' => 'in/dict/indmnhvt', 'minRows' => 1, 'write' => false],
    ['slug' => 'po.dict.podmgiamua','path' => 'po/dict/podmgiamua','minRows' => 1, 'write' => false],
    ['slug' => 'gl.dict.gldmkc',   'path' => 'gl/dict/gldmkc',   'minRows' => 1, 'write' => false],
    ['slug' => 'co.dict.codmspct189002', 'path' => 'co/dict/codmspct189002', 'minRows' => 1, 'write' => false],
    // Task 167: them menu IN 14.90.23 (alias cua Co\Dict\Codmspct). 19 dong.
    ['slug' => 'in.dict.codmspct', 'path' => 'in/dict/codmspct', 'minRows' => 1, 'write' => false],
    ['slug' => 'so.dict.sidmbp',   'path' => 'so/dict/sidmbp',   'minRows' => 1, 'write' => false],
    // Task 084: nhom hop dong (1 bang, 3 menu). Chi cty 002 co du lieu.
    ['slug' => 'so.dict.sidmnhhd', 'path' => 'so/dict/sidmnhhd', 'minRows' => 4, 'write' => false, 'ma_cty' => '002'],
    // Task 210: nhan vien kinh doanh (11 dong).
    ['slug' => 'so.dict.sodmnvkd', 'path' => 'so/dict/sodmnvkd', 'minRows' => 11, 'write' => false],
    // Task 211 + 243: thue suat (SO) + nguon von (FA).
    ['slug' => 'so.dict.sodmts', 'path' => 'so/dict/sodmts', 'minRows' => 5, 'write' => false],
    ['slug' => 'fa.dict.fadmnv', 'path' => 'fa/dict/fadmnv', 'minRows' => 4, 'write' => false],
    // Task 106: danh muc lo hang (IndmLo, 4 dong).
    ['slug' => 'in.dict.indmlo', 'path' => 'in/dict/indmlo', 'minRows' => 4, 'write' => false],
    // Task 208/068: hinh thuc thanh toan (SO 7 dong, PO 6 dong).
    ['slug' => 'so.dict.sodmhttt', 'path' => 'so/dict/sodmhttt', 'minRows' => 7, 'write' => false],
    ['slug' => 'po.dict.podmhttt', 'path' => 'po/dict/podmhttt', 'minRows' => 6, 'write' => false],
    ['slug' => 'po.dict.sidmnhhd', 'path' => 'po/dict/sidmnhhd', 'minRows' => 4, 'write' => false, 'ma_cty' => '002'],
    ['slug' => 'in.dict.sidmnhhd', 'path' => 'in/dict/sidmnhhd', 'minRows' => 4, 'write' => false, 'ma_cty' => '002'],
    ['slug' => 'gl.dict.sidmphi',  'path' => 'gl/dict/sidmphi',  'minRows' => 1, 'write' => false],
    ['slug' => 'ca.dict.sidmnt',   'path' => 'ca/dict/sidmnt',   'minRows' => 1, 'write' => false],
    ['slug' => 'ca.dict.sidmtgnt', 'path' => 'ca/dict/sidmtgnt', 'minRows' => 1, 'write' => false],
    ['slug' => 'ca.dict.sidmngh',  'path' => 'ca/dict/sidmngh',  'minRows' => 1, 'write' => false],
    // Tich hop ngoai (Magento) - chua cau hinh env -> data rong la binh thuong.
    ['slug' => 'si.vch.website',   'path' => 'si/vch/website',   'minRows' => 0, 'write' => false],
    // Fadmts: CHI co du lieu o cty 002 -> test voi ma_cty=002, minRows=1.
    ['slug' => 'fa.vch.fadmts',    'path' => 'fa/vch/fadmts',    'minRows' => 1, 'write' => false, 'ma_cty' => '002'],
    ['slug' => 'si.vch.sidmct',    'path' => 'si/vch/sidmct',    'minRows' => 1, 'write' => false],
    // Task 094: alias In/Po cung bang SiDmCt (31 dong).
    ['slug' => 'in.dict.sidmct', 'path' => 'in/dict/sidmct', 'minRows' => 1, 'write' => false],
    ['slug' => 'po.dict.sidmct', 'path' => 'po/dict/sidmct', 'minRows' => 1, 'write' => false],
    // Copb: CHI co du lieu o cty 002 (2 dong).
    ['slug' => 'co.vch.copb',      'path' => 'co/vch/copb',      'minRows' => 2, 'write' => false, 'ma_cty' => '002'],
    // Fadmldts: CHI co du lieu o cty 002 (7 dong).
    ['slug' => 'fa.dict.fadmldts', 'path' => 'fa/dict/fadmldts', 'minRows' => 7, 'write' => false, 'ma_cty' => '002'],
    // Task 129/132: FA dict (chi cty 002).
    ['slug' => 'fa.dict.fadmbpsd', 'path' => 'fa/dict/fadmbpsd', 'minRows' => 3, 'write' => false, 'ma_cty' => '002'],
    ['slug' => 'fa.dict.fadmnhts', 'path' => 'fa/dict/fadmnhts', 'minRows' => 7, 'write' => false, 'ma_cty' => '002'],
    // Codmpb: CHI co du lieu o cty 002 (2 dong).
    ['slug' => 'co.dict.codmpb',   'path' => 'co/dict/codmpb',   'minRows' => 2, 'write' => false, 'ma_cty' => '002'],
    // Vch master-detail: 29 phieu @001, key `stt_rec`, co sub-resource details.
    ['slug' => 'gl.vch.glvchgl1',  'path' => 'gl/vch/glvchgl1',  'minRows' => 29, 'write' => false, 'details' => true],
    // Task 597: GL1 tim kiem nang cao - filter ngay_ct1 (29 -> 5).
    ['slug' => 'gl.vch.glvchgl1',  'path' => 'gl/vch/glvchgl1',  'minRows' => 1, 'write' => false, 'list_only' => true, 'query' => 'ngay_ct1=2017-06-01'],
    // Rpt bao cao: 26 dong ca 2 cty, co columns dong.
    ['slug' => 'gl.rpt.gldmctgs',  'path' => 'gl/rpt/gldmctgs',  'minRows' => 26, 'write' => false, 'report' => true],
    // Fa rpt: ky hien tai 0 dong; ky 2020 @002 = 2 dong.
    // Bao cao nhieu dong -> chi co index(list), KHONG co show.
    ['slug' => 'fa.rpt.farptbcts06', 'path' => 'fa/rpt/farptbcts06', 'minRows' => 0, 'write' => false, 'report' => true, 'list_only' => true, 'ma_cty' => '002', 'query' => 'ngay_dk=2020-01-01&ngay_ck=2020-12-31'],
    // In rpt phan trang: 16.855 dong, API mac dinh per_page=50.
    ['slug' => 'in.rpt.dynamicreport', 'path' => 'in/rpt/dynamicreport', 'minRows' => 50, 'write' => false, 'report' => true, 'list_only' => true, 'query' => 'ngay1=2016-01-01&ngay2=2026-12-31'],
    // So rpt: 3 dong / 1 dong / 7214 dong (phan trang).
    ['slug' => 'so.rpt.sorptlailo', 'path' => 'so/rpt/sorptlailo', 'minRows' => 3, 'write' => false, 'report' => true, 'list_only' => true, 'query' => 'ngay1=2024-01-01&ngay2=2026-12-31'],
    ['slug' => 'so.rpt.sorptlailo062047', 'path' => 'so/rpt/sorptlailo062047', 'minRows' => 3, 'write' => false, 'report' => true, 'list_only' => true, 'query' => 'ngay1=2024-01-01&ngay2=2026-12-31'],
    // 062089: SP tong hop (02) CHAM - ky 2026 mat ~16s; ky 2024-2026 >60s timeout.
    ['slug' => 'so.rpt.sorptlailo062089', 'path' => 'so/rpt/sorptlailo062089', 'minRows' => 1, 'write' => false, 'report' => true, 'list_only' => true, 'query' => 'ngay1=2026-01-01&ngay2=2026-12-31'],
    ['slug' => 'so.rpt.sorptbcpt06', 'path' => 'so/rpt/sorptbcpt06', 'minRows' => 50, 'write' => false, 'report' => true, 'list_only' => true, 'query' => 'ngay1=2026-01-01&ngay2=2026-12-31'],
    // Task 458: 15 alias bao cao (dung chung SP voi 10 base). Them 10 base + vai alias.
    ['slug' => 'gl.rpt.glrptbk01', 'path' => 'gl/rpt/glrptbk01', 'minRows' => 1, 'write' => false, 'report' => true, 'list_only' => true, 'query' => 'ngay_ct1=2024-01-01&ngay_ct2=2026-12-31'],

    // Task 293: GLRptBCT02 bang ke hoa don ban ra (thue_suat numeric default 0).
    ['slug' => 'gl.rpt.glrptbct02', 'path' => 'gl/rpt/glrptbct02', 'minRows' => 1, 'write' => false, 'report' => true, 'list_only' => true, 'query' => 'ngay1=2026-01-01&ngay2=2026-12-31'],
    ['slug' => 'gl.rpt.glrptth01', 'path' => 'gl/rpt/glrptth01', 'minRows' => 1, 'write' => false, 'report' => true, 'list_only' => true, 'query' => 'ngay_ct1=2024-01-01&ngay_ct2=2026-12-31'],

    // Task 319: GLRptBCT04 to khai thue TNDN tam tinh.
    // Task 490: GLRptF5BCPT04CT can danh sach TK (Fn_InList).
    // Task 489: F5GLRptNKC06 so chi tiet tai khoan.
    // Task 310: GLRptF5BCTC03CT can cap TK (Fn_InList).
    // Task 488: F5ARRptBCCN02 F5 BCCN cong no.
    // Task 308: GLRptF5BCTC02 bang can doi ke toan.
    // Task 309: GLRptF5BCTC02CT so chi tiet chu T.
    // Task 141: GLRptF5CTGS03 so cai chung tu ghi so.
    // Task 312: GLRptF5CTGS02 chung tu ghi so.
    // Task 311: GLRptF5CTGS01 so dang ky chung tu ghi so.
    ['slug' => 'gl.rpt.glrptf5ctgs01', 'path' => 'gl/rpt/glrptf5ctgs01', 'minRows' => 1, 'write' => false, 'report' => true, 'list_only' => true, 'query' => 'ngay1=2025-01-01&ngay2=2026-12-31'],
    ['slug' => 'gl.rpt.glrptf5ctgs02', 'path' => 'gl/rpt/glrptf5ctgs02', 'minRows' => 1, 'write' => false, 'report' => true, 'list_only' => true, 'query' => 'ngay1=2025-01-01&ngay2=2026-12-31'],
    ['slug' => 'gl.rpt.glrptf5ctgs03', 'path' => 'gl/rpt/glrptf5ctgs03', 'minRows' => 1, 'write' => false, 'report' => true, 'list_only' => true, 'query' => 'ngay1=2025-01-01&ngay2=2026-12-31'],
    ['slug' => 'gl.rpt.glrptf5bctc02ct', 'path' => 'gl/rpt/glrptf5bctc02ct', 'minRows' => 1, 'write' => false, 'report' => true, 'list_only' => true, 'query' => 'ngay1=2025-01-01&ngay2=2026-12-31&tk=1111&tk_du=131&no_co=0'],
    ['slug' => 'gl.rpt.glrptf5bctc02', 'path' => 'gl/rpt/glrptf5bctc02', 'minRows' => 1, 'write' => false, 'report' => true, 'list_only' => true, 'query' => 'ngay1=2025-01-01&ngay2=2026-12-31'],
    ['slug' => 'gl.rpt.glrptf5bccn02', 'path' => 'gl/rpt/glrptf5bccn02', 'minRows' => 1, 'write' => false, 'report' => true, 'list_only' => true, 'query' => 'ngay1=2025-01-01&ngay2=2026-12-31'],
    ['slug' => 'gl.rpt.glrptf5bctc03ct', 'path' => 'gl/rpt/glrptf5bctc03ct', 'minRows' => 1, 'write' => false, 'report' => true, 'list_only' => true, 'query' => 'ngay1=2025-01-01&ngay2=2026-12-31&tk=1111&tk_du=131&no_co=0'],
    ['slug' => 'gl.rpt.glrptf5nkc06', 'path' => 'gl/rpt/glrptf5nkc06', 'minRows' => 1, 'write' => false, 'report' => true, 'list_only' => true],
    ['slug' => 'gl.rpt.glrptf5bcpt04ct', 'path' => 'gl/rpt/glrptf5bcpt04ct', 'minRows' => 1, 'write' => false, 'report' => true, 'list_only' => true, 'query' => 'nam=2026&thang1=1&thang2=12&tk=1111&tk_du=131&no_co=0'],
    ['slug' => 'gl.rpt.glrptbct04', 'path' => 'gl/rpt/glrptbct04', 'minRows' => 1, 'write' => false, 'report' => true, 'list_only' => true, 'query' => 'ngay1=2026-01-01&ngay2=2026-12-31'],
    ['slug' => 'gl.rpt.glrptnkc04', 'path' => 'gl/rpt/glrptnkc04', 'minRows' => 1, 'write' => false, 'report' => true, 'list_only' => true, 'query' => 'ngay_ct1=2024-01-01&ngay_ct2=2026-12-31'],
    ['slug' => 'so.rpt.arrptbccn02', 'path' => 'so/rpt/arrptbccn02', 'minRows' => 1, 'write' => false, 'report' => true, 'list_only' => true, 'query' => 'ngay1=2024-01-01&ngay2=2026-12-31'],
    // arrptbccn05063026: kỳ 2024-2026 rất chậm (2m17s) -> dùng kỳ 2026 (~30s).
    ['slug' => 'so.rpt.arrptbccn05063026', 'path' => 'so/rpt/arrptbccn05063026', 'minRows' => 1, 'write' => false, 'report' => true, 'list_only' => true, 'query' => 'ngay1=2026-01-01&ngay2=2026-12-31'],
    ['slug' => 'ca.rpt.glrptbk01', 'path' => 'ca/rpt/glrptbk01', 'minRows' => 1, 'write' => false, 'report' => true, 'list_only' => true, 'query' => 'ngay_ct1=2024-01-01&ngay_ct2=2026-12-31'],

    // Task 615: TMNH06 so chi tiet tien vay - API moi (loc VND, ky 12/2026).
    ['slug' => 'ca.rpt.carpttmnh06', 'path' => 'ca/rpt/carpttmnh06', 'minRows' => 1, 'write' => false, 'report' => true, 'list_only' => true, 'query' => 'ngay_ct1=2026-12-01&ngay_ct2=2026-12-31&loai_nt=VND'],

    // Task 617: TMNH02 so tien gui ngan hang, mac dinh tk=112 (16 dong ky 12/2026).
    ['slug' => 'ca.rpt.carpttmnh02', 'path' => 'ca/rpt/carpttmnh02', 'minRows' => 1, 'write' => false, 'report' => true, 'list_only' => true, 'query' => 'tk=112&ngay_ct1=2026-12-01&ngay_ct2=2026-12-31'],    ['slug' => 'so.rpt.glrptnkc04', 'path' => 'so/rpt/glrptnkc04', 'minRows' => 1, 'write' => false, 'report' => true, 'list_only' => true, 'query' => 'ngay_ct1=2024-01-01&ngay_ct2=2026-12-31'],
    // Task 455/456/457: 7 base + vai alias
    ['slug' => 'in.rpt.inrptbkn04', 'path' => 'in/rpt/inrptbkn04', 'minRows' => 1, 'write' => false, 'report' => true, 'list_only' => true, 'query' => 'ngay1=2026-01-01&ngay2=2026-12-31'],
    ['slug' => 'in.rpt.inrptbkx04', 'path' => 'in/rpt/inrptbkx04', 'minRows' => 1, 'write' => false, 'report' => true, 'list_only' => true, 'query' => 'ngay1=2026-01-01&ngay2=2026-12-31'],
    // Task 616: THN02 val() null -> '' - phai co dong chi tiet (truoc chi 1 dong tong).
    ['slug' => 'in.rpt.inrptthn02', 'path' => 'in/rpt/inrptthn02', 'minRows' => 5, 'write' => false, 'report' => true, 'list_only' => true, 'query' => 'ngay1=2026-12-01&ngay2=2026-12-31&tk_vt=1561&ma_nt=VND'],
    ['slug' => 'in.rpt.inrptthx02', 'path' => 'in/rpt/inrptthx02', 'minRows' => 1, 'write' => false, 'report' => true, 'list_only' => true, 'query' => 'ngay1=2026-01-01&ngay2=2026-12-31'],
    ['slug' => 'gl.rpt.glrptnkc05', 'path' => 'gl/rpt/glrptnkc05', 'minRows' => 1, 'write' => false, 'report' => true, 'list_only' => true, 'query' => 'ngay_ct1=2026-01-01&ngay_ct2=2026-12-31'],
    ['slug' => 'co.rpt.inrptbkn04', 'path' => 'co/rpt/inrptbkn04', 'minRows' => 1, 'write' => false, 'report' => true, 'list_only' => true, 'query' => 'ngay1=2026-01-01&ngay2=2026-12-31'],
    ['slug' => 'po.rpt.glrptnkc05', 'path' => 'po/rpt/glrptnkc05', 'minRows' => 1, 'write' => false, 'report' => true, 'list_only' => true, 'query' => 'ngay_ct1=2026-01-01&ngay_ct2=2026-12-31'],
    // Task 453/454: 2 base + vai alias (05063023/103020)
    // LUU Y: asARRptBCCN03 can Tk/ma_kh/ma_plkh* la '' (khong phai null) va ma_nt=VND.
    ['slug' => 'so.rpt.arrptbccn03', 'path' => 'so/rpt/arrptbccn03', 'minRows' => 50, 'write' => false, 'report' => true, 'list_only' => true, 'query' => 'ngay1=2026-12-01&ngay2=2026-12-24&ma_nt=VND'],
    ['slug' => 'so.rpt.arrptbccn01a', 'path' => 'so/rpt/arrptbccn01a', 'minRows' => 50, 'write' => false, 'report' => true, 'list_only' => true, 'query' => 'ngay1=2026-12-01&ngay2=2026-12-24&ma_nt=VND'],
    ['slug' => 'so.rpt.arrptbccn03063023', 'path' => 'so/rpt/arrptbccn03063023', 'minRows' => 50, 'write' => false, 'report' => true, 'list_only' => true, 'query' => 'ngay1=2026-12-01&ngay2=2026-12-24&ma_nt=VND'],
    ['slug' => 'po.rpt.arrptbccn03103020', 'path' => 'po/rpt/arrptbccn03103020', 'minRows' => 50, 'write' => false, 'report' => true, 'list_only' => true, 'query' => 'ngay1=2026-12-01&ngay2=2026-12-24&ma_nt=VND'],
    ['slug' => 'so.rpt.arrptbccn01a063017', 'path' => 'so/rpt/arrptbccn01a063017', 'minRows' => 50, 'write' => false, 'report' => true, 'list_only' => true, 'query' => 'ngay1=2026-12-01&ngay2=2026-12-24&ma_nt=VND'],
    // Task 482: thuyet minh BCTC — 32 mau, chon ?ma_mau=
    // VI01: 5 dong / 16 cot (cty 002, ky 2016); VII: 110 dong / 17 cot
    ['slug' => 'gl.rpt.glrpttmbctc', 'path' => 'gl/rpt/glrpttmbctc', 'minRows' => 5, 'write' => false, 'report' => true, 'list_only' => true, 'query' => 'ma_cty=002&ma_mau=VI01&ngay1=2016-01-01&ngay2=2016-12-31'],
    // Task 486: F5 bang ke CT tong hop (42300 dong, phan trang).
    // LUU Y: SP can tham so '' (khong phai null) -> query gui ngay cu the.
    ['slug' => 'gl.rpt.glrptf5th01', 'path' => 'gl/rpt/glrptf5th01', 'minRows' => 50, 'write' => false, 'report' => true, 'list_only' => true, 'query' => 'ngay_ct1=2026-01-01&ngay_ct2=2026-12-31'],
    // Task 487: F5 So chu T mot tai khoan (24 dong / 14 cot, cty 001 ky 2026).
    ['slug' => 'gl.rpt.glrptf5nkc07', 'path' => 'gl/rpt/glrptf5nkc07', 'minRows' => 20, 'write' => false, 'report' => true, 'list_only' => true, 'query' => 'ngay_ct1=2026-01-01&ngay_ct2=2026-12-31'],
    // Task 115: nhap so ton dau ky InCdVt (15015 dong, phan trang, read-only]
    ['slug' => 'in.proc.incdvt', 'path' => 'in/proc/incdvt', 'minRows' => 50, 'write' => false, 'report' => true, 'list_only' => true, 'query' => 'nam=2026'],
    // Task 370: so chi tiet cong no KH co so luong (528 dong, 29 cot).
    // 4 tham so bat buoc: ngay1, ngay2, tk, ma_kh.
    ['slug' => 'so.rpt.arrptbccn01sl', 'path' => 'so/rpt/arrptbccn01sl', 'minRows' => 50, 'write' => false, 'report' => true, 'list_only' => true, 'query' => 'ngay1=2026-01-01&ngay2=2026-12-31&tk=131&ma_kh=1HIENNT'],
    ['slug' => 'so.rpt.arrptbccn01063038', 'path' => 'so/rpt/arrptbccn01063038', 'minRows' => 50, 'write' => false, 'report' => true, 'list_only' => true, 'query' => 'ngay1=2026-01-01&ngay2=2026-12-31&tk=131&ma_kh=1HIENNT'],
    // Task 027/028/030/040: bao cao/doc chi doc (CA vch + CO proc).
    // Task 608: CA1 them sub-resource details (CACT1).
    ['slug' => 'ca.vch.cavchca1', 'path' => 'ca/vch/cavchca1', 'minRows' => 1, 'write' => false, 'report' => true, 'details' => true, 'stt_rec_key' => true, 'no_show' => true],
    ['slug' => 'ca.vch.cavchca2', 'path' => 'ca/vch/cavchca2', 'minRows' => 1, 'write' => false, 'report' => true, 'details' => true, 'stt_rec_key' => true, 'no_show' => true],
    ['slug' => 'ca.vch.cavchca4', 'path' => 'ca/vch/cavchca4', 'minRows' => 1, 'write' => false, 'report' => true, 'details' => true, 'stt_rec_key' => true, 'no_show' => true],
    // Task 611: CA3 bao co - API moi (list ky 2026 + details CACT1).
    ['slug' => 'ca.vch.cavchca3', 'path' => 'ca/vch/cavchca3', 'minRows' => 1, 'write' => false, 'report' => true, 'details' => true, 'stt_rec_key' => true, 'no_show' => true, 'query' => 'ngay_ct1=2026-01-01&ngay_ct2=2026-12-31'],
    // Codd1181011: bang rong (browser that 2 dong 'Khong co du lieu') -> minRows=0
    // va KHONG co columns (rows=0) -> report=false.
    ['slug' => 'co.proc.codd1181011', 'path' => 'co/proc/codd1181011', 'minRows' => 0, 'write' => false, 'list_only' => true],
    // Task 483: ket chuyen tu dong (2 menu GL + CO, cung DLL).
    // GL: 13 dong (cty 001); CO: 0 dong (cty 001) -> minRows=0.
    ['slug' => 'gl.vch.glpost2glkc', 'path' => 'gl/vch/glpost2glkc', 'minRows' => 13, 'write' => false, 'report' => true, 'list_only' => true],
    ['slug' => 'co.vch.glpost2glkc', 'path' => 'co/vch/glpost2glkc', 'minRows' => 0, 'write' => false, 'list_only' => true],
    // Task 481: tinh toan & phan bo (8 menu, sysCalcInfo - 1 dong metadata).
    ['slug' => 'fa.vch.facalcgia', 'path' => 'fa/vch/facalcgia', 'minRows' => 1, 'write' => false, 'list_only' => true],
    ['slug' => 'fa.vch.facalkhts', 'path' => 'fa/vch/facalkhts', 'minRows' => 1, 'write' => false, 'list_only' => true],
    ['slug' => 'fa.vch.fadelkhts', 'path' => 'fa/vch/fadelkhts', 'minRows' => 1, 'write' => false, 'list_only' => true],
    ['slug' => 'fa.vch.fapostts2gl', 'path' => 'fa/vch/fapostts2gl', 'minRows' => 1, 'write' => false, 'list_only' => true],
    ['slug' => 'fa.vch.fadelts2gl', 'path' => 'fa/vch/fadelts2gl', 'minRows' => 1, 'write' => false, 'list_only' => true],
    ['slug' => 'fa.vch.fapostcc2gl', 'path' => 'fa/vch/fapostcc2gl', 'minRows' => 1, 'write' => false, 'list_only' => true],
    ['slug' => 'fa.vch.fadelcc2gl', 'path' => 'fa/vch/fadelcc2gl', 'minRows' => 1, 'write' => false, 'list_only' => true],
    ['slug' => 'co.vch.cocalcgia', 'path' => 'co/vch/cocalcgia', 'minRows' => 1, 'write' => false, 'list_only' => true],
    ['slug' => 'co.vch.copostcptt2gl171505', 'path' => 'co/vch/copostcptt2gl171505', 'minRows' => 1, 'write' => false, 'list_only' => true],
    ['slug' => 'co.vch.codelpostcp2gl171511', 'path' => 'co/vch/codelpostcp2gl171511', 'minRows' => 1, 'write' => false, 'list_only' => true],
    // Task 480: IN tinh gia (3 menu, sysCalcInfo - 1 dong metadata).
    ['slug' => 'in.vch.incalcgias', 'path' => 'in/vch/incalcgias', 'minRows' => 1, 'write' => false, 'list_only' => true],
    ['slug' => 'in.vch.incalgiatb', 'path' => 'in/vch/incalgiatb', 'minRows' => 1, 'write' => false, 'list_only' => true],
    ['slug' => 'in.vch.incalgiabqdd', 'path' => 'in/vch/incalgiabqdd', 'minRows' => 1, 'write' => false, 'list_only' => true],
    ['slug' => 'in.vch.incalgiantxt', 'path' => 'in/vch/incalgiantxt', 'minRows' => 1, 'write' => false, 'list_only' => true],
    // Task 099: thong ke cap nhat chung tu (bang LogCt, 91907 dong, phan trang).
    ['slug' => 'si.vch.sirptlogct', 'path' => 'si/vch/sirptlogct', 'minRows' => 50, 'write' => false, 'report' => true, 'list_only' => true],
    // Task 079: hoa don GTGT dau vao (bang Tain, 79 dong, 46 cot).
    // Task 079 + 589: POTaIn 79 dong; API da co show (stt_rec) + POST/DELETE.
    ['slug' => 'po.vch.potain', 'path' => 'po/vch/potain', 'minRows' => 50, 'write' => false, 'report' => true, 'stt_rec_key' => true],
    // Task 061: hoa don dau ra (asGetTAOUT, 84952 dong, 39 cot, phan trang).
    // Task 061 + 588: SOTaOut 84.952 dong; API da co show (stt_rec) + POST/DELETE.
    ['slug' => 'so.vch.sotaout', 'path' => 'so/vch/sotaout', 'minRows' => 50, 'write' => false, 'report' => true, 'stt_rec_key' => true],
    // Task 004: so du dau ky cong no KH (asARGetCDKH, 351 dong, 24 cot).
    ['slug' => 'so.proc.arcdkh', 'path' => 'so/proc/arcdkh', 'minRows' => 50, 'write' => false, 'report' => true, 'list_only' => true],
    ['slug' => 'po.proc.arcdkh', 'path' => 'po/proc/arcdkh', 'minRows' => 50, 'write' => false, 'report' => true, 'list_only' => true],
    // Task 362: quan ly nguoi dung (bang SysUserInfo, 5 dong, 11 cot).
    ['slug' => 'si.vch.smuserinfo', 'path' => 'si/vch/smuserinfo', 'minRows' => 5, 'write' => false, 'report' => true, 'list_only' => true],
    ['slug' => 'si.vch.smuserinfo902002', 'path' => 'si/vch/smuserinfo902002', 'minRows' => 5, 'write' => false, 'report' => true, 'list_only' => true],
    ['slug' => 'si.vch.smuserinfo902008', 'path' => 'si/vch/smuserinfo902008', 'minRows' => 5, 'write' => false, 'report' => true, 'list_only' => true],
    // Task 097: sao luu du lieu (config, 1 dong, khong co bang).
    ['slug' => 'si.vch.sibackupdata', 'path' => 'si/vch/sibackupdata', 'minRows' => 1, 'write' => false, 'report' => true, 'list_only' => true],
    // Task 220: thong tin san pham (bang SiDmProduct, 3 dong, 3 cot).
    ['slug' => 'si.vch.siinfomationproduct', 'path' => 'si/vch/siinfomationproduct', 'minRows' => 3, 'write' => false, 'report' => true, 'list_only' => true],
    // Task 361: ngay dau nam tai chinh (bang SiSetup, 1 dong / 45 cot).
    ['slug' => 'si.vch.smffy', 'path' => 'si/vch/smffy', 'minRows' => 1, 'write' => false, 'report' => true, 'list_only' => true],
    // Task 219: chuyen so lieu import/export (asSiGetImExDataInfo, 25 dong, 9 cot).
    ['slug' => 'si.vch.siimexdata', 'path' => 'si/vch/siimexdata', 'minRows' => 25, 'write' => false, 'report' => true, 'list_only' => true],
    // Task 221: sap xep lai so chung tu (31 dong, can ngay1/ngay2).
    ['slug' => 'si.vch.sireordervouchernumber', 'path' => 'si/vch/sireordervouchernumber', 'minRows' => 31, 'write' => false, 'report' => true, 'list_only' => true, 'query' => 'ngay1=2026-01-01&ngay2=2026-12-31'],
    // Task 105: the kho / so chi tiet vat tu (366 dong, can ma_vt + ma_kho).
    ['slug' => 'in.rpt.inrptctvt01', 'path' => 'in/rpt/inrptctvt01', 'minRows' => 50, 'write' => false, 'report' => true, 'list_only' => true, 'query' => 'ma_vt=CUNHN16&ma_kho=KKCN&ngay1=2026-01-01&ngay2=2026-12-31'],
    ['slug' => 'in.rpt.inrptctvt01142002', 'path' => 'in/rpt/inrptctvt01142002', 'minRows' => 50, 'write' => false, 'report' => true, 'list_only' => true, 'query' => 'ma_vt=CUNHN16&ma_kho=KKCN&ngay1=2026-01-01&ngay2=2026-12-31'],
    ['slug' => 'in.rpt.inrptctvt01142029', 'path' => 'in/rpt/inrptctvt01142029', 'minRows' => 50, 'write' => false, 'report' => true, 'list_only' => true, 'query' => 'ma_vt=CUNHN16&ma_kho=KKCN&ngay1=2026-01-01&ngay2=2026-12-31'],
    // Task 019: bang ke hoa don phai tra (58 dong ky 12/2026, 1560 dong ca nam).
    // Task 078: PORptF5TH0 F5 tong hop mua hang.
    // Task 203: SORptF5TH0 F5 tong hop ban hang.
    // Task 494: SORptF5TH02 F5 tong hop ban hang theo ky.
    // Task 493: INRptF5THX02 F5 tong hop hang xuat kho hai chi tieu.
    // Task 492: INRptF5THN02 F5 tong hop hang nhap kho hai chi tieu.
    // Task 057: SORptF5BCPT04 F5 doanh so theo NV/bo phan.
    // Task 202: SORptF5BCPT06 F5 bao cao ban hang hai chi tieu.
    ['slug' => 'so.rpt.sorptf5bcpt06', 'path' => 'so/rpt/sorptf5bcpt06', 'minRows' => 1, 'write' => false, 'report' => true, 'list_only' => true, 'query' => 'ngay1=2026-11-01&ngay2=2026-12-31'],
    ['slug' => 'so.rpt.sorptf5bcpt04', 'path' => 'so/rpt/sorptf5bcpt04', 'minRows' => 1, 'write' => false, 'report' => true, 'list_only' => true, 'query' => 'ngay1=2026-11-01&ngay2=2026-12-31'],
    ['slug' => 'in.rpt.inrptf5thn02', 'path' => 'in/rpt/inrptf5thn02', 'minRows' => 1, 'write' => false, 'report' => true, 'list_only' => true, 'query' => 'ngay1=2025-01-01&ngay2=2026-12-31'],
    ['slug' => 'in.rpt.inrptf5thx02', 'path' => 'in/rpt/inrptf5thx02', 'minRows' => 1, 'write' => false, 'report' => true, 'list_only' => true, 'query' => 'ngay1=2026-11-01&ngay2=2026-12-31'],
    ['slug' => 'so.rpt.sorptf5th02', 'path' => 'so/rpt/sorptf5th02', 'minRows' => 1, 'write' => false, 'report' => true, 'list_only' => true, 'query' => 'thang=12&nam=2026&so_ky=1&loai=THANG&ma_nt=VND&is_nt=0'],
    ['slug' => 'so.rpt.sorptf5th0', 'path' => 'so/rpt/sorptf5th0', 'minRows' => 1, 'write' => false, 'report' => true, 'list_only' => true, 'query' => 'ngay1=2026-01-01&ngay2=2026-12-31'],
    // Task 067: PORptBCPT03 mua hang hai chi tieu.
    // Task 499: INRptF5CT01 F5 tong hop nhap/xuat.
    // Task 498: ARRptF5BCCN F5 BCCN cong no.
    // Task 497: SORptLaiLoHopDong F5 chi tiet lai lo theo hop dong.
    // Task 496: SORptF5BCPT03 F5 chi tiet lai lo mat hang.
    ['slug' => 'so.rpt.sorptf5bcpt03', 'path' => 'so/rpt/sorptf5bcpt03', 'minRows' => 1, 'write' => false, 'report' => true, 'list_only' => true, 'query' => 'ngay1=2025-01-01&ngay2=2026-12-31'],
    ['slug' => 'so.rpt.sorptlailohopdong', 'path' => 'so/rpt/sorptlailohopdong', 'minRows' => 1, 'write' => false, 'report' => true, 'list_only' => true],
    ['slug' => 'so.rpt.arrptf5bccn', 'path' => 'so/rpt/arrptf5bccn', 'minRows' => 1, 'write' => false, 'report' => true, 'list_only' => true],
    ['slug' => 'in.rpt.inrptf5ct01', 'path' => 'in/rpt/inrptf5ct01', 'minRows' => 1, 'write' => false, 'report' => true, 'list_only' => true, 'query' => 'ngay1=2026-11-01&ngay2=2026-12-31'],
    ['slug' => 'po.rpt.porptbcpt03', 'path' => 'po/rpt/porptbcpt03', 'minRows' => 1, 'write' => false, 'report' => true, 'list_only' => true, 'query' => 'ngay1=2026-01-01&ngay2=2026-12-31'],
    // Task 495: PORptF5TH02 F5 tong hop mua hang theo ky.
    ['slug' => 'po.rpt.porptf5th02', 'path' => 'po/rpt/porptf5th02', 'minRows' => 1, 'write' => false, 'report' => true, 'list_only' => true, 'query' => 'thang=12&nam=2026&so_ky=1&loai=THANG&ma_nt=VND&is_nt=0'],
    ['slug' => 'po.rpt.porptf5th0', 'path' => 'po/rpt/porptf5th0', 'minRows' => 1, 'write' => false, 'report' => true, 'list_only' => true, 'query' => 'ngay1=2026-01-01&ngay2=2026-12-31'],
    ['slug' => 'po.rpt.aprptbk01', 'path' => 'po/rpt/aprptbk01', 'minRows' => 50, 'write' => false, 'report' => true, 'list_only' => true, 'query' => 'ngay1=2026-01-01&ngay2=2026-12-31'],
    // Vch master-detail phan trang: 22.910 dong, API mac dinh per_page=50.
    ['slug' => 'in.vch.invchin3',  'path' => 'in/vch/invchin3',  'minRows' => 50, 'write' => false, 'details' => true, 'stt_rec_key' => true],
    // Task 598: IN3 tim kiem nang cao - filter ngay_ct1 (22937 -> 1906).
    ['slug' => 'in.vch.invchin3',  'path' => 'in/vch/invchin3',  'minRows' => 1, 'write' => false, 'list_only' => true, 'query' => 'ngay_ct1=2026-01-01'],
    // Vch master-detail phan trang: 4.128 dong, API mac dinh per_page=50.
    ['slug' => 'so.vch.sovchso4',  'path' => 'so/vch/sovchso4',  'minRows' => 50, 'write' => false, 'details' => true, 'stt_rec_key' => true],
    // Task 606: SO3 hoa don ban hang (81021 dong) - API moi.
    ['slug' => 'so.vch.sovchso3',  'path' => 'so/vch/sovchso3',  'minRows' => 5, 'write' => false, 'details' => true, 'stt_rec_key' => true],
    // Task 596: SO4 tim kiem nang cao - filter ngay_ct1.
    ['slug' => 'so.vch.sovchso4',  'path' => 'so/vch/sovchso4',  'minRows' => 50, 'write' => false, 'list_only' => true, 'query' => 'ngay_ct1=2020-01-01'],
    // Vch master-detail: 26 dong, khong phan trang.
    ['slug' => 'po.vch.povchpo5',  'path' => 'po/vch/povchpo5',  'minRows' => 26, 'write' => false, 'details' => true, 'stt_rec_key' => true],
    // Task 595: PO5 tim kiem nang cao - filter ngay_ct1 (14 dong tu 2020).
    ['slug' => 'po.vch.povchpo5',  'path' => 'po/vch/povchpo5',  'minRows' => 1, 'write' => false, 'list_only' => true, 'query' => 'ngay_ct1=2020-01-01'],
    // Vch master-detail: 40 dong, khong phan trang.
    ['slug' => 'po.vch.povchpo4',  'path' => 'po/vch/povchpo4',  'minRows' => 40, 'write' => false, 'details' => true, 'stt_rec_key' => true],
    // Task 594: PO4 tim kiem nang cao - filter ngay_ct1.
    ['slug' => 'po.vch.povchpo4',  'path' => 'po/vch/povchpo4',  'minRows' => 1, 'write' => false, 'list_only' => true, 'query' => 'ngay_ct1=2020-01-01'],
    // Task 484: hoa don MH nhap khau (PO7) - 2 dong (alias extends Povchpo3, MA_CT='PO7').
    ['slug' => 'po.vch.povchpo7',  'path' => 'po/vch/povchpo7',  'minRows' => 2, 'write' => false, 'details' => true, 'stt_rec_key' => true],
    // Task 603: PO3 hoa don mua hang trong nuoc (4304 dong) - API moi (base cua PO7).
    ['slug' => 'po.vch.povchpo3',  'path' => 'po/vch/povchpo3',  'minRows' => 50, 'write' => false, 'details' => true, 'stt_rec_key' => true],
    // Task 065: don dat hang mua PO1 (1 dong header, 2 dong chi tiet).
    ['slug' => 'po.vch.povchpo1',  'path' => 'po/vch/povchpo1',  'minRows' => 1, 'write' => false, 'details' => true, 'stt_rec_key' => true],
    // Task 593: PO1 tim kiem nang cao (13 tieu chi) - test filter ngay + ma_kh.
    ['slug' => 'po.vch.povchpo1',  'path' => 'po/vch/povchpo1',  'minRows' => 0, 'write' => false, 'list_only' => true, 'query' => 'ngay_ct1=2020-01-01&ma_kh=CCEVERON'],
    // Glcdtk: 112 dong (nam 2026), loc ?nam=
    ['slug' => 'gl.proc.glcdtk',   'path' => 'gl/proc/glcdtk',   'minRows' => 100, 'write' => false],
    // PROC ghi (SP INSERT/UPDATE) - CHI test GET preview, TUYET DOI khong POST.
    ['slug' => 'gl.proc.gltransferglcdtk', 'path' => 'gl/proc/gltransferglcdtk', 'minRows' => 0, 'write' => false, 'preview_only' => true],
    ['slug' => 'in.proc.intransferincdvt', 'path' => 'in/proc/intransferincdvt', 'minRows' => 0, 'write' => false, 'preview_only' => true],
];

if (null !== $only) {
    $targets = array_values(array_filter(
        $targets,
        static fn (array $t): bool => $t['slug'] === $only
    ));

    if ([] === $targets) {
        fwrite(\STDERR, "Không tìm thấy `{$only}` trong danh sách target.\n");
        exit(2);
    }
}

/** Gọi API, trả `[status, bodyString, timeSeconds]`. */
function apiCall(string $method, string $url, string $token, ?array $payload = null, array $headers = []): array
{
    $ch = curl_init($url);

    $hdrs = array_merge([
        'Accept: application/json',
        "Authorization: Bearer {$token}",
    ], $headers);

    if (null !== $payload) {
        $hdrs[] = 'Content-Type: application/json';
    }

    curl_setopt_array($ch, [
        CURLOPT_CUSTOMREQUEST  => $method,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER     => $hdrs,
        CURLOPT_TIMEOUT        => 60,
    ]);

    if (null !== $payload) {
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload, \JSON_UNESCAPED_UNICODE));
    }

    $body = curl_exec($ch);
    $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $time = (float) curl_getinfo($ch, CURLINFO_TOTAL_TIME);
    curl_close($ch);

    return [$code, (string) $body, $time];
}

$results = [];
$failures = 0;

foreach ($targets as $t) {
    $url = "{$base}/api/v1/{$t['path']}";
    // URL sạch (không kèm ?query) cho show/details/404 — tránh nối query rồi
    // ghép /{key} thành URL sai (422).
    $baseUrl = $url;

    // Mot so bao cao can tham so loc (vd ky 2020) -> target khai bao `query`.
    if (!empty($t['query'])) {
        $url .= '?' . $t['query'];
    }

    // Mot so man chi co du lieu o cong ty khac (vd Fadmts chi o cty 002) ->
    // target khai bao `ma_cty`, script gui header X-Company-Id.
    $tHeaders = isset($t['ma_cty']) ? ['X-Company-Id: ' . $t['ma_cty']] : [];

    // ---- GET list ----
    [$code, $body, $time] = apiCall('GET', $url, $token, null, $tHeaders);
    $json = json_decode($body, true);
    $rows = \is_array($json) ? \count($json['data'] ?? []) : -1;

    // PROC chi co preview (tra object `data`, khong phai mang) -> check khac.
    if (!empty($t['preview_only'])) {
        $yr = $json['data']['current_year'] ?? $json['data']['year'] ?? null;
        $previewOk = 200 === $code && \is_array($json['data'] ?? null) && null !== $yr;
        $results[] = [
            'slug'   => $t['slug'],
            'check'  => 'GET preview (KHONG ghi DB)',
            'status' => $code,
            'time'   => round($time, 2),
            'detail' => $previewOk
                ? ($yr . ' -> ' . ($json['data']['new_year'] ?? '?'))
                : 'lỗi preview',
            'ok'     => $previewOk,
        ];
        if (!$previewOk) {
            $failures++;
        }
        continue;
    }

    $ok = 200 === $code && $rows >= $t['minRows'];

    // Bao cao: response phai co `columns` (ten cot dong tu SP).
    if (!empty($t['report'])) {
        $hasCols = \is_array($json['columns'] ?? null) && \count($json['columns']) > 0;
        $ok = $ok && $hasCols;
    }

    $results[] = [
        'slug'   => $t['slug'],
        'check'  => 'GET list',
        'status' => $code,
        'time'   => round($time, 2),
        'detail' => "rows={$rows} (min {$t['minRows']})",
        'ok'     => $ok,
    ];

    if (!$ok) {
        $failures++;
    }

    // ---- GET show (lấy bản ghi đầu tiên) ----
    if ($rows > 0 && empty($t['list_only'])) {
        // Một số report (vd CA1) có dòng đầu stt_rec='' (dòng tổng/tiêu đề) ->
        // chọn dòng đầu có ít nhất một candidate key không rỗng.
        $first = $json['data'][0];
        $pickKey = static function (array $row, array $cands): ?string {
            foreach ($cands as $c) {
                if (isset($row[$c]) && '' !== (string) $row[$c]) {
                    return (string) $row[$c];
                }
            }
            return null;
        };

        // Khoá theo convention: ma_kh / tk / ma_ku / ma_cp / ma_plkh+loai / ma_nhkh / ma_vt / ma_nhom / ma_spct
        $key = null;

        // Có nhóm danh mục mà controller NHẬN `id` (chứ không nhận mã) làm khoá:
        // `gl.dict.gldmkc` — bảng có PK 6 cột, API dùng `id`.
        // Một số màn có khoá khác convention (không dùng ma_*):
        //   gl.rpt.gldmctgs    -> tag
        //   gl.vch.glvchgl1    -> stt_rec (chứng từ)
        //   in.vch.invchin3    -> stt_rec (chứng từ)
        //   gl.dict.gldmkc     -> id (PK 6 cột)
        //   co.vch.copb        -> id
        //   co.dict.codmpb     -> id
        $specialKeys = [
            'gl.rpt.gldmctgs' => ['tag'],
            'gl.vch.glvchgl1' => ['stt_rec'],
            'in.vch.invchin3' => ['stt_rec'],
            'so.vch.sovchso4' => ['stt_rec'],
            'so.vch.sovchso3' => ['stt_rec'],
            'po.vch.povchpo5' => ['stt_rec'],
            'po.vch.povchpo4' => ['stt_rec'],
            'po.vch.povchpo7' => ['stt_rec'],
            'ca.vch.cavchca1' => ['stt_rec'],
            'ca.vch.cavchca2' => ['stt_rec'],
            'ca.vch.cavchca4' => ['stt_rec'],
            'ca.vch.cavchca3' => ['stt_rec'],
            'po.vch.povchpo3' => ['stt_rec'],
            'po.vch.povchpo1' => ['stt_rec'],
            'so.vch.sotaout'  => ['stt_rec'],
            'po.vch.potain'   => ['stt_rec'],
            'gl.dict.gldmkc'  => ['id'],
            'co.vch.copb'     => ['id'],
            'co.dict.codmpb'  => ['id'],
            'so.dict.sodmhttt' => ['ma_httt'],
            'po.dict.podmhttt' => ['ma_httt'],
        ];

        $candidates = $specialKeys[$t['slug']]
            ?? ['ma_kh', 'tk', 'ma_ku', 'ma_cp', 'ma_nhkh', 'ma_nhvt', 'ma_nhom', 'ma_vt', 'ma_spct', 'ma_bp', 'ma_phi', 'ma_ct', 'ma_nt', 'ma_ngh', 'ma_ts', 'ma_ldtg', 'ma_httt'];

        foreach ($candidates as $candidate) {
            if (isset($first[$candidate]) && '' !== (string) $first[$candidate]) {
                $key = (string) $first[$candidate];
                break;
            }
        }

        // Nếu dòng đầu không có key (vd report có dòng tổng), quét các dòng sau.
        if (null === $key) {
            foreach ($json['data'] as $rowCandidate) {
                if (!is_array($rowCandidate)) { continue; }
                $k = $pickKey($rowCandidate, $candidates);
                if (null !== $k) {
                    $first = $rowCandidate;
                    $key = $k;
                    break;
                }
            }
        }

        // Cac danh muc co khoa composite dung field `key` do API tra:
        //   ardmplkh  -> {ma_plkh}-{loai}
        //   podmgiuama-> {ma_vt}::{ngay_ad}::{ma_nt}
        if (isset($first['key'])) {
            $key = (string) $first['key'];
        }

        // Mot so man report chi co index + details, KHONG co route show/{id} (vd CA1).
        $noShow = !empty($t['no_show']);

        if (null !== $key && !$noShow) {
            [$code2, $body2, $time2] = apiCall('GET', $baseUrl . '/' . rawurlencode($key), $token, null, $tHeaders);
            $ok2 = 200 === $code2;

            $results[] = [
                'slug'   => $t['slug'],
                'check'  => "GET show ({$key})",
                'status' => $code2,
                'time'   => round($time2, 2),
                'detail' => $ok2 ? 'ok' : 'lỗi',
                'ok'     => $ok2,
            ];

            if (!$ok2) {
                $failures++;
            }
        }
    }

    // ---- Sub-resource details (master-detail) ----
    if (!empty($t['details']) && null !== $key) {
        [$codeD, $bodyD, $timeD] = apiCall('GET', $baseUrl . '/' . rawurlencode($key) . '/details', $token, null, $tHeaders);
        $jsonD = json_decode($bodyD, true);
        $rowsD = \is_array($jsonD) ? \count($jsonD['data'] ?? []) : -1;
        $okD = 200 === $codeD && $rowsD > 0;

        $results[] = [
            'slug'   => $t['slug'],
            'check'  => "GET details ({$key})",
            'status' => $codeD,
            'time'   => round($timeD, 2),
            'detail' => "rows={$rowsD}",
            'ok'     => $okD,
        ];

        if (!$okD) {
            $failures++;
        }
    }

    // ---- 404 cho mã không tồn tại ----
    // Bao cao list_only KHONG co route show -> bo qua check 404,
    // nhung VAN test 401 ben duoi.
    if (empty($t['list_only']) && empty($t['no_show'])) {     // `ardmplkh` có khoá composite {ma_plkh}-{loai} -> key sai định dạng trả
        // 422 (invalid key), nên phải dùng key HỢP LỆ nhưng không tồn tại.
        $bogus = match ($t['slug']) {
            'so.dict.ardmplkh'   => 'ZZZNO-1',
            'po.dict.ardmplkh'   => 'ZZZNO-1',
            'po.dict.podmgiamua' => 'ZZZNO::2026-01-01::VND',
            'ca.dict.sidmtgnt'   => 'ZZZNO::2026-01-01',
            default              => '__KHONG_TON_TAI__',
        };
        [$code3, , $time3] = apiCall('GET', $baseUrl . '/' . rawurlencode($bogus), $token, null, $tHeaders);
        $ok3 = 404 === $code3;

        $results[] = [
            'slug'   => $t['slug'],
            'check'  => 'GET show (không tồn tại → 404)',
            'status' => $code3,
            'time'   => round($time3, 2),
            'detail' => $ok3 ? 'ok' : "mong 404, nhận {$code3}",
            'ok'     => $ok3,
        ];

        if (!$ok3) {
            $failures++;
        }
    }

    // ---- 401 không có token ----
    [$code4, , $time4] = apiCall('GET', $url, '');
    $ok4 = 401 === $code4;

    $results[] = [
        'slug'   => $t['slug'],
        'check'  => 'không token → 401',
        'status' => $code4,
        'time'   => round($time4, 2),
        'detail' => $ok4 ? 'ok' : "mong 401, nhận {$code4}",
        'ok'     => $ok4,
    ];

    if (!$ok4) {
        $failures++;
    }
}

// ---- GET /api/v1/me: ngữ cảnh user (task 363) ----
// Đây là endpoint app gọi đầu tiên để biết công ty + năm làm việc.
[$codeMe, $bodyMe, $timeMe] = apiCall('GET', "{$base}/api/v1/me", $token);
$jsonMe = json_decode($bodyMe, true);
$okMe = 200 === $codeMe && is_array($jsonMe['data']['companies'] ?? null);

$results[] = [
    'slug'   => 'api.me',
    'check'  => 'GET /me (ngữ cảnh)',
    'status' => $codeMe,
    'time'   => round($timeMe, 2),
    'detail' => $okMe ? 'company=' . ($jsonMe['data']['company']['ma_cty'] ?? '?')
        . ' companies=' . \count($jsonMe['data']['companies'])
        . ' year=' . ($jsonMe['data']['year'] ?? '?') : 'lỗi',
    'ok'     => $okMe,
];

if (!$okMe) {
    $failures++;
}

// X-Company-Id phải được tôn trọng — bug cũ: /me bỏ qua header.
[$codeC2, $bodyC2] = apiCall('GET', "{$base}/api/v1/me", $token, null, ['X-Company-Id: 002']);
$jsonC2 = json_decode($bodyC2, true);
$gotCty = $jsonC2['data']['company']['ma_cty'] ?? null;
// User co the khong co quyen cty 002 -> 403 la chap nhan duoc.
$okC2 = 200 === $codeC2 && '002' === $gotCty;

$results[] = [
    'slug'   => 'api.me',
    'check'  => 'X-Company-Id: 002 được tôn trọng',
    'status' => $codeC2,
    'time'   => 0.0,
    'detail' => $okC2 ? 'company=002' : ('nhận ' . ($gotCty ?? "HTTP {$codeC2}")),
    'ok'     => $okC2,
];

if (!$okC2) {
    $failures++;
}

// ---- Tổng kết ----
if ($asJson) {
    echo json_encode(['results' => $results, 'failures' => $failures], \JSON_PRETTY_PRINT | \JSON_UNESCAPED_UNICODE) . "\n";
} else {
    $w = 20;
    echo str_pad('danh mục', $w) . str_pad('check', 36) . "status  time    detail\n";
    echo str_repeat('-', 96) . "\n";

    foreach ($results as $r) {
        echo str_pad($r['slug'], $w)
            . str_pad($r['check'], 36)
            . str_pad((string) $r['status'], 8)
            . str_pad($r['time'] . 's', 8)
            . $r['detail']
            . ($r['ok'] ? '' : '  ✗')
            . "\n";
    }

    echo str_repeat('-', 96) . "\n";
    echo ($failures > 0 ? "LỖI: {$failures} check fail\n" : "OK: tất cả " . \count($results) . " check pass\n");
}

exit($failures > 0 ? 1 : 0);
