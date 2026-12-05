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

    /**
     * Default company code constant.
     * Used as default value for pMa_cty parameters in stored procedures.
     *
     * @var string
     */
    public const CTY = '001';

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

    /**
     * The "booted" method of the model.
     */
    protected static function booted(): void
    {
        static::addGlobalScope('onlyFirstCompany', static function (Builder $builder): void {
            $tableName  = (new static())->getTable();
            $connection = (new static())->getSimbaConnectionName();

            if (!Schema::connection($connection)->hasColumn($tableName, 'ma_cty')) {
                return; // Không có cột ma_cty thì không thêm where
            }

            $column = $tableName ? $tableName . '.ma_cty' : 'ma_cty';
            $maCty  = static::CTY;

            if (class_exists(\CatalogService::class) && method_exists(\CatalogService::class, 'company')) {
                $maCty = \CatalogService::company()?->ma_cty ?? $maCty;
            }

            if (null !== $maCty) {
                $builder->where($column, $maCty);
            }
        });
    }
}
