<?php

namespace App\Model\Accounting;

use App\BaseModel;
use App\Contract;
use App\Model\Common\Company;
use App\Model\Common\Config;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\EmployeeManagePart;
use App\Model\Order\BuyContract2;
use App\Model\Order\InlandBuyContract;
use App\Model\Order\InlandBuyContract2;
use App\Model\Sale\Customer;
use App\Model\Sale\ProjectContract;
use App\Model\Sale\ServiceContract;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Facades\DB;

/**
 * @property int $customer_id
 * @property float $dept_value
 * @property int $created_by
 * @property int $update_by
 * @property int $deptable_id
 * @property string $deptable_type
 * @property int $account_id
 * @property int $type_dept
 *
 * @property-read Customer $customer
 * @property-read Account $account
 */
class DeclareLimitDebt extends BaseModel
{
    protected $fillable = [
        'customer_id',
        'company_id',
        'type_calculate_interest',
        'limit_debt_interest',
        'limit_debt_export',
        'created_by',
        'updated_by',
    ];

    public static function boot()
    {
        parent::boot();
        self::created(function ($model) {

        });
    }

    /**
     * @return BelongsTo
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    /**
     * @return BelongsTo
     */
    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id');
    }


}
