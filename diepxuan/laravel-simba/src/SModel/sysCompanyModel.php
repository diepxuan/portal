<?php

namespace Diepxuan\Simba\SModel;

use Illuminate\Database\Eloquent\Model;
use Diepxuan\Simba\SModel\SModel;

class sysCompanyModel extends SModel
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'sysCompany';

    /**
     * The primary key for the model.
     *
     * @var string
     */
    protected $primaryKey = 'ma_cty';

    /**
     * Indicates if the IDs are auto-incrementing.
     *
     * `ma_cty` là NVARCHAR(3) trong sysCompany (simba-docs/tables/sysCompany.md),
     * KHÔNG phải identity. SModel cha mặc định `incrementing = true` nên Laravel
     * tự cast khóa chính theo `$keyType = 'int'` -> '001' bị đổi thành 1, mất
     * leading zero và sai mã công ty. Đặt false để tắt cơ chế cast này.
     *
     * @var bool
     */
    public $incrementing = false;

    /**
     * The "type" of the primary key ID.
     *
     * Giữ nguyên chuỗi để bảo toàn mã '001'. Thiếu dòng này, mọi truy cập
     * `$company->ma_cty` sẽ trả int 1 thay vì '001'.
     *
     * @var string
     */
    protected $keyType = 'string';

    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'ma_cty',
        'ten_tcty',
        'ten_cty',
        'dia_chi',
        'giam_doc',
        'ktt',
        'ma_thue',
        'Tel',
        'fax',
        'email',
        'ten_nh',
        'so_tk_nh',
        'tinh_tp_nh',
        'ten_qd_cdkt',
        'qd_cdkt',
        'dbname',
        'active'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'active' => 'boolean',
    ];
}
