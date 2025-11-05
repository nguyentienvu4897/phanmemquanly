<?php

namespace App\Model\Accounting;

use App\BaseModel;
use App\Contract;
use App\Model\Common\Config;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\EmployeeManagePart;
use App\Model\Contract\BuyDebtContractBeginning;
use App\Model\Order\BuyContract2;
use App\Model\Order\InlandBuyContract;
use App\Model\Order\InlandBuyContract2;
use App\Model\Order\InlandBuyContractNew;
use App\Model\Sale\Customer;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\ServiceContract;
use App\Model\Sale\Supplier;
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
class DeclareDebtSupplierBeginning extends BaseModel
{

    protected $fillable = [
        'account_id',
        'customer_id',
        'deptable_id',
        'deptable_type',
        'dept_value',
        'type_dept',
        'created_by',
        'updated_by',
        'supplier_id',
        'currency_id',
        'debt_calculation_date',
        'contractable_employee_name',
        'contractable_employee_code',
        'contractable_employee_id',
        'exchange_rate'
    ];

    public static function boot()
    {
        parent::boot();
        self::created(function ($model) {
            $config = Config::getConfig();
            $model->debt_calculation_date = $config->debt_calculation_date;
            $info = $model->deptable->employee_create->info;
            $model->company_id = $info->company_id;
            $model->department_id = $info->department_id;
            $model->part_id = $info->part_id;
            $model->save();
        });
    }

    protected $dates = ['created_at', 'updated_at', 'debt_calculation_date'];

    /**
     * @return BelongsTo
     */
    public function customer()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

     /**
     * @return BelongsTo
     */
    public function currency()
    {
        return $this->belongsTo(Currency::class, 'currency_id');
    }

    public function getCustomer($customer_id)
    {
        $customer = DB::table('customers')->find($customer_id);

        return $customer ?? null;
    }

    public function getLinkAttribute()
    {
        return '<a href="' . route('declareDebtSupplierBeginning.show', $this->id) . '" target="_blank">' . $this->code . '</a>';
    }


    public function canEdit() {
        $account_id = AccountDetail::where([
            'contractable_id' => $this->deptable_id,
            'account_id' => $this->account_id,
            'contractable_type' => $this->deptable_type,
        ])->where('invoiceable_type', '!=', DeclareDebtSupplierBeginning::class)
        ->first();
        if ($account_id) {
            return false;
        }

        if (auth()->user()->can('Khai báo sửa công nợ đầu kỳ nhà cung cấp')) return true;
        return false;
    }

    public function canDelete() {
        $account_id = AccountDetail::where([
            'contractable_id' => $this->deptable_id,
            'account_id' => $this->account_id,
            'contractable_type' => $this->deptable_type,
        ])->where('invoiceable_type', '!=', DeclareDebtSupplierBeginning::class)
        ->first();
        if ($account_id) {
            return false;
        }
        if (auth()->user()->can('Khai báo xoá công nợ đầu kỳ nhà cung cấp')) return true;
        return false;
    }

    /**
     * @return BelongsTo
     */
    public function account()
    {
        return $this->belongsTo(Account::class, 'account_id');
    }

    /**
     * @return MorphTo
     */
    public function deptable()
    {
        return $this->morphTo();
    }

    /**
     * @return string
     */
    public static function generateCode()
    {
        $auth = auth()->user();
        $company_code = $auth->info->company->code ?? '';
        $prefix_code = $company_code ."_DKNCC_";
        return autoGenerateCode(5, $prefix_code, self::class);
    }

    public static function searchByFilter($request)
    {
        $query = self::query()->with(['customer', 'employee_create', 'employee_update', 'deptable', 'account', 'currency']);
        $auth_user = auth()->user();
        $auth_user_info = $auth_user->info;
        if ($auth_user->can('Xem tất cả công nợ đầu kỳ')) {

        } elseif ($auth_user->can('Xem tất cả công nợ đầu kỳ của công ty')) {
            $query->where('company_id', $auth_user_info->company_id);
        } elseif ($auth_user->can('Xem tất cả công nợ đầu kỳ của phòng ban')) {
            $department_ids = EmployeeManageDepartment::where('employee_id', $auth_user->id)
                ->pluck('department_id')->toArray();
            $query->whereIn('department_id', $department_ids);
        } elseif ($auth_user->can('Xem tất cả công nợ đầu kỳ của bộ phận')) {
            $part_ids = EmployeeManagePart::where('employee_id', $auth_user->id)->pluck('part_id')->toArray();
            $query->whereIn('part_id', $part_ids);
        } else {
            $query->where('created_by', $auth_user->id);
        }

        if ($request->company) {
            $query->where('company_id', $request->company);
        }

        if ($request->department) {
            $query->where('department_id', $request->department);
        }

        if ($request->customer) {
            $query->where('supplier_id', $request->customer);
        }

        if ($request->customer_code) {
            $query->whereHas('customer', function ($sql) use ($request) {
                $sql->where('code', 'like', "%$request->customer_code%");
            });
        }

        if ($request->account_id) {
            $query->where('account_id', $request->account_id);
        }

        if ($request->employee_create) {
            $query->where('created_by', $request->employee_create);
        }

        if ($request->contractable_employee_id) {
            $query->where('contractable_employee_id', $request->contractable_employee_id);
        }

        if ($request->employee_update) {
            $query->where('updated_by', $request->employee_update);
        }

        if ($request->money_from) {
            $query->where('dept_value', '>=', floatValue($request->money_from));
        }

        if ($request->money_to) {
            $query->where('dept_value', '<=', floatValue($request->money_to));
        }

        if ($request->startDate) {
            $query->whereDate('created_at', '>=', $request->startDate);
        }

        if ($request->endDate) {
            $query->whereDate('created_at', '<=', $request->endDate);
        }

        if ($request->contract_code) {
            $query->where(function ($sql) use ($request) {
                $sql->whereHasMorph('deptable', [Contract::class, OpeningContract::class, FirmContract::class,
                    BuyContract2::class, InlandBuyContract2::class, InlandBuyContract::class
                ], function ($sql) use ($request) {
                    $sql->where('code', 'like', "%$request->contract_code%");
                });
            });
        }

        if (empty($request->get('order'))) {
            $query->orderBy('created_at', 'DESC');
        }

        return $query;
    }

    public static function getDeptAbleType($object)
    {
        $deptable_type = $object->deptable_type;
        $deptable_id = $object->deptable_id;

        if ($deptable_type == Contract::class) {
            $deptable = $object->deptable;
            $link = $deptable->link;
            $link = preg_replace('/<a\s+href=/i', '<a target="_blank" href=', $link);
            $object_type = $deptable->type;
            $type = '';
            if ($object_type == Contract::HOP_DONG) {
                $type = 'Hợp đồng';
            } elseif ($object_type == Contract::DON_HANG) {
                $type = 'Đơn hàng';
            } elseif ($object_type == Contract::HOP_DONG_NGUYEN_TAC) {
                $type = 'Hợp đồng nguyên tắc';
            } elseif ($object_type == Contract::HOP_DONG_THANH_LY) {
                $type = 'Hợp đồng thanh lý';
            } elseif ($object_type == Contract::DON_HANG_THANH_LY) {
                $type = 'Đơn hàng thanh lý';
            } elseif ($object_type == Contract::PL_BO_SUNG) {
                $type = 'Phụ lục bổ sung';
            } elseif ($object_type == Contract::PL_HDNT) {
                $type = 'Phụ lục hợp đồng nguyên tắc';
            }
        } else if ($deptable_type == OpeningContract::class) {
            $link = '<a target="_blank" href="' . route('openingContracts.index', $deptable_id) . '">' .  $object->deptable->code . '</a>';
            $type = 'Hợp đồng đầu kỳ';
        } else if ($deptable_type == ServiceContract::class) {
            $link = '<a target="_blank" href="' . route('serviceContract.index', $deptable_id) . '">' . $object->deptable->code . '</a>';
            $type = 'Hợp đồng gói dịch vụ';
        } else if ($deptable_type == FirmContract::class) {
            $link = '<a target="_blank" href="' . route('firmContract.show', $deptable_id) . '">' . $object->deptable->code . '</a>';
            if (in_array($object->deptable->type, [FirmContract::HOP_DONG, FirmContract::PL_BO_SUNG, FirmContract::PL_GIAM])) {
                $type = 'Hợp đồng hãng';
            } else {
                $type = 'Hợp đồng dự án';
            }
        } else if ($deptable_type == BuyContract2::class) {
            $link = '<a target="_blank" href="' . route('buyContract2.show', $deptable_id) . '">' . $object->deptable->code . '</a>';
            $type = 'Hợp đồng mua nước ngoài';
        } else if ($deptable_type == InlandBuyContract::class) {
            $link = '<a target="_blank" href="' . route('inlandBuyContract.show', $deptable_id) . '">' . $object->deptable->code . '</a>';
            $type = 'Hợp đồng mua ngoài';
        } else if ($deptable_type == InlandBuyContractNew::class) {
            $link = '<a target="_blank" href="' . route('inlandBuyContractNew.show', $deptable_id) . '">' . $object->deptable->code . '</a>';
            $type = 'Hợp đồng mua trong nước';
        } else if ($deptable_type == BuyDebtContractBeginning::class) {
            $link = '<a target="_blank" href="' . route('buyDebtBeginning.show', $deptable_id) . '">' . $object->deptable->code . '</a>';
            $type = 'Hợp đồng mua đầu kỳ';
        } else {
            $link = '';
            $type = '';
        }
        return [
            'link' => $link,
            'type' => $type
        ];

    }
}
