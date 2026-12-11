<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 * @author     Tran Ngoc Duc <caothu91@gmail.com>
 *
 * @lastupdate 2026-03-06 01:02:28
 */

namespace Diepxuan\Simba\SModel;

use Diepxuan\Simba\Traits\HasSimbaConnection;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * Class SModel.
 *
 * Base SModel class for all Simba database models with enhanced features.
 * This class overwrites legacy code with modern Laravel practices.
 */
class SModel extends Model
{
    use HasSimbaConnection;

    /*
     * Hằng số `CTY = '001'` đã được XOÁ (task 440).
     *
     * Lý do: nó là fallback hardcode cho `pMa_cty` ở mọi Stored Procedure
     * wrapper. Khi caller quên truyền mã công ty, wrapper lặng lẽ dùng '001'
     * -> đọc/ghi nhầm công ty mà không cảnh báo. Với dữ liệu kế toán đa công
     * ty đây là lỗi nghiêm trọng.
     *
     * Thay thế:
     * - SP wrapper: `Support\RequiredCompany::from($value, 'spName')` — ném
     *   InvalidArgumentException khi thiếu mã công ty (fail-fast).
     * - Tầng ứng dụng: `Catalog\Support\CompanyCode::current()` — đọc từ
     *   session/user, chuẩn hoá leading zero.
     *
     * `ma_cty` là NVARCHAR(3) (simba-docs/tables/sysCompany.md), luôn dùng
     * CHUỖI để bảo toàn '001'.
     */

    /**
     * Indicates if the model should be timestamped.
     * Overwrites legacy timestamp behavior.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * Indicates if the IDs are auto-incrementing.
     * Overwrites legacy auto-increment handling.
     *
     * SimbaERP KHÔNG dùng IDENTITY cho bất kỳ bảng nào (đã rà toàn bộ
     * simba-docs/tables: 0 kết quả cho IDENTITY). Khóa chính luôn là mã
     * nghiệp vụ kiểu NVARCHAR (stt_rec, ma_cty, ma_kho, ma_vt, code_name...).
     *
     * Đặt true (giá trị cũ) khiến Laravel cast khóa chính theo `$keyType`,
     * mà `$keyType` lại là 'int' -> mã chuỗi bị đổi thành 0 hoặc mất leading
     * zero ('001' -> 1, 'K2' -> 0). Đây là bug gốc của PR #440 (ma_cty).
     *
     * Đặt false để tắt cơ chế cast khóa chính; từng SModel vẫn có thể bật lại
     * nếu thực sự cần (hiện không có bảng nào như vậy).
     *
     * @var bool
     */
    public $incrementing = false;

    /**
     * The connection name for the model.
     * Overwrites legacy connection handling.
     *
     * @var string
     */
    protected $connection;

    /**
     * The primary key for the model.
     * Overwrites legacy primary key handling.
     *
     * @var string
     */
    protected $primaryKey = 'id';

    /**
     * The "type" of the primary key ID.
     * Overwrites legacy ID type handling.
     *
     * Khóa chính SimbaERP là NVARCHAR -> phải giữ dạng chuỗi để bảo toàn
     * leading zero ('001') và mã chữ ('K2', 'stt_rec dạng chuỗi').
     *
     * @var string
     */
    protected $keyType = 'string';

    /**
     * The attributes that are mass assignable.
     * Overwrites legacy mass assignment handling.
     *
     * @var array
     */
    protected $fillable = [];

    /**
     * The attributes that should be hidden for arrays.
     * Overwrites legacy hidden attributes handling.
     *
     * @var array
     */
    protected $hidden = [];

    /**
     * The attributes that should be cast.
     * Overwrites legacy casting handling.
     *
     * @var array
     */
    protected $casts = [];

    /**
     * Create a new Eloquent model instance.
     * Overwrites legacy constructor with connection setup.
     */
    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
        $this->connection = $this->getSimbaConnectionName();
    }

    /**
     * Get the table name.
     * Overwrites legacy table name handling.
     *
     * @return string
     */
    public function getTable()
    {
        if (isset($this->table)) {
            return $this->table;
        }

        return $this->table = str_replace('\\', '', Str::snake(Str::plural(class_basename($this))));
    }

    /**
     * Create a new instance of the model with legacy compatibility.
     * Overwrites legacy instantiation.
     *
     * @param array $attributes
     * @param mixed $exists
     *
     * @return static
     */
    public function newInstance($attributes = [], $exists = false)
    {
        $model = parent::newInstance($attributes, $exists);

        // Apply legacy compatibility settings
        $model->setConnection($this->connection);

        return $model;
    }

    /**
     * Begin querying the model with legacy table prefix.
     * Overwrites legacy query building.
     *
     * @return Builder
     */
    public static function query()
    {
        return (new static())->newQuery();
    }

    /**
     * Get all models with legacy data handling.
     * Overwrites legacy data retrieval.
     *
     * @param array|string $columns
     *
     * @return Collection|static[]
     */
    public static function all($columns = ['*'])
    {
        $instance = new static();

        // Apply legacy filters if any
        if (method_exists($instance, 'applyLegacyFilters')) {
            $instance->applyLegacyFilters();
        }

        return $instance->newQuery()->get(
            \is_array($columns) ? $columns : \func_get_args()
        );
    }

    /**
     * Save the model to the database with legacy compatibility.
     * Overwrites legacy save behavior.
     *
     * @return bool
     */
    public function save(array $options = [])
    {
        // Apply legacy validation if exists
        if (method_exists($this, 'validateLegacyRules')) {
            $this->validateLegacyRules();
        }

        return parent::save($options);
    }

    /**
     * Delete the model from the database with legacy compatibility.
     * Overwrites legacy delete behavior.
     *
     * @return null|bool
     */
    public function delete()
    {
        // Apply legacy deletion rules if exists
        if (method_exists($this, 'beforeLegacyDelete')) {
            $this->beforeLegacyDelete();
        }

        $result = parent::delete();

        if (method_exists($this, 'afterLegacyDelete')) {
            $this->afterLegacyDelete();
        }

        return $result;
    }

    /**
     * Convert the model instance to an array with legacy compatibility.
     * Overwrites legacy array conversion.
     *
     * @return array
     */
    public function toArray()
    {
        $array = parent::toArray();

        // Add legacy fields if needed
        if (method_exists($this, 'addLegacyFieldsToArray')) {
            $array = $this->addLegacyFieldsToArray($array);
        }

        return $array;
    }

    /**
     * The scope check this model is enable.
     *
     * @param mixed $query
     *
     * @return mixed
     */
    public function scopeIsEnable($query)
    {
        return $query;

        return $query->where('ksd', 0);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            ...parent::casts(),
            ...$this->casts,
        ];
    }

    /*
     * KHÔNG còn global scope `onlyFirstCompany` (đã bỏ).
     *
     * Lý do: scope này tự động thêm `where ma_cty = <công ty trong session>`
     * vào MỌI truy vấn Eloquent trên 445 model kế thừa `SModel`. Hệ quả:
     *
     * 1. **Ẩn ngữ nghĩa**: người đọc code không thấy điều kiện lọc công ty —
     *    truy vấn trông như lấy toàn bộ nhưng thực tế chỉ lấy 1 công ty.
     * 2. **Sai khi cần đa công ty**: mọi chỗ muốn truy vấn nhiều công ty phải
     *    gọi `withoutGlobalScope('onlyFirstCompany')` để bỏ — đã có 4 chỗ như
     *    vậy, và mỗi lần quên là lỗi âm thầm.
     * 3. **Không fallback mà cũng không báo lỗi**: thiếu công ty trong session
     *    thì scope im lặng không thêm `where` → trả toàn bộ dữ liệu mọi công ty.
     *    Đây là hành vi nguy hiểm hơn cả việc báo lỗi.
     *
     * CHÍNH SÁCH MỚI — **bắt buộc truyền mã công ty tường minh**:
     *
     * - Mọi truy vấn Eloquent phải tự thêm `->where('ma_cty', $maCty)`.
     * - Mã công ty lấy từ `Support\CompanyCode::current()` (đọc header
     *   `X-Company-Id` / session) hoặc từ tham số caller.
     * - Tầng SP wrapper đã bắt buộc qua `Simba\Support\RequiredCompany` nên
     *   không bị ảnh hưởng.
     *
     * Vì sao KHÔNG thêm `where` tự động ở đây thay vì bỏ hẳn: đó chính là
     * global scope — cùng một vấn đề. Tường minh là lựa chọn có chủ đích.
     */
}
