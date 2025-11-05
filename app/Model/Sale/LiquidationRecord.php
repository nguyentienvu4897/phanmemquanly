<?php

namespace App\Model\Sale;

use App\BaseModel;
use App\Contract;
use App\Employee;
use App\Helpers\FilterDepartmentHelper;
use App\Helpers\NotificationHelper;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\Work;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\EmployeeManagePart;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Facades\Auth;

class LiquidationRecord extends BaseModel
{
    public const DANG_TAO = 1;
    public const CHO_DUYET = 2;
    public const DUYET = 3;
    public const TU_CHOI = 4;

    public const STATUSES = [
        [
            'id' => self::DANG_TAO,
            'name' => 'Đang tạo',
            'type' => 'danger'
        ],
        [
            'id' => self::CHO_DUYET,
            'name' => 'Chờ duyệt',
            'type' => 'warning'
        ],
        [
            'id' => self::DUYET,
            'name' => 'Đã duyệt',
            'type' => 'success'
        ],
        [
            'id' => self::TU_CHOI,
            'name' => 'Không duyệt',
            'type' => 'danger'
        ],
    ];

    public static function boot()
    {
        parent::boot();
        self::created(function ($model) {
            $employee_create = $model->contractable->employee_create;
            $info = $employee_create->info;
            $model->company_id = $info->company_id;
            $model->department_id = $info->department_id;
            $model->part_id = $info->part_id;
            $model->save();
        });
    }

    protected $fillable = [
        'code',
        'status',
        'contractable_id',
        'contractable_type',
        'contract_code',
        'customer_id',
        'customer_name',
        'identity_card_number',
        'customer_address',
        'customer_mobile',
        'employee_name',
        'department_name',
        'payed_cost',
        'total_amount_processed',
        'total_amount_paid',
        'amount_purchaser_fine',
        'amount_seller_fine',
        'amount_left_to_pay',
        'approver_id',
        'approved_time',
        'approved_comment',
        'note',
        'print_template_id',
        'print_template',
        'company_id',
        'department_id',
        'part_id'
    ];

    protected $dates = ['created_at', 'updated_at', 'approved_time'];

    /**
     * @return MorphTo
     */
    public function contractable()
    {
        return $this->morphTo();
    }

    /**
     * @return BelongsTo|Employee
     */
    public function approver()
    {
        return $this->belongsTo(Employee::class, 'approver_id', 'id');
    }

    /**
     * @return MorphMany
     */
    public function accounting()
    {
        return $this->morphMany(AccountDetail::class, 'invoiceable')
            ->where('money_value_exchange', '<>', 0)
            ->orderBy('group')
            ->orderBy('type');
    }

    /**
     * @return string
     */
    public static function generateCode()
    {
        $auth = auth()->user();
        $company_code = $auth->info->company->code ?? '';
        $prefix_code = "$company_code.BBTLHD.";
        return autoGenerateCode(5, $prefix_code, self::class);
    }

    /**
     * @return bool
     */
    public function canEdit()
    {
        return Auth::id() == $this->created_by && ($this->status == self::DANG_TAO || $this->status == self::TU_CHOI);
    }

    /**
     * @return bool
     */
    public function canDelete()
    {
        return $this->created_by == Auth::id() && in_array($this->status, [self::DANG_TAO , self::CHO_DUYET, self::TU_CHOI]);
    }

    /**
     * @return void
     */
    public function sendApprove(){
        $content = "Bạn có một biên bản thanh lý hợp đồng cần duyệt từ " . auth()->user()->fullname;
        $url = route("liquidationRecord.show", $this->id, false);
        NotificationHelper::sendNotifyWithPermission('Duyệt biên bản thanh lý hợp đồng', $url, $content, true);
    }

    /**
     * @param $request
     * @return Builder
     */
    public static function searchByFilter($request)
    {
        $query = self::with([
            'contractable.customer',
            'employee_create' => withInfo(),
            'approver' => withInfo(),
        ]);

        $permissions = [
            'is_all_company' => Auth::user()->can('Xem biên bản thanh lý hợp đồng theo tổng công ty'),
            'is_company' => Auth::user()->can('Xem biên bản thanh lý hợp đồng theo công ty'),
            'is_department' => Auth::user()->can('Xem biên bản thanh lý hợp đồng theo phòng ban'),
            'is_part' => Auth::user()->can('Xem biên bản thanh lý hợp đồng theo bộ phận'),
        ];
        $logged_user = Auth::user();
        if ($request->type == 'all') {
            if ($permissions['is_all_company']) {
            } else if ($permissions['is_company']) {
                $query->where('company_id', auth()->user()->info->company_id);
            } else if ($permissions['is_department']) {
                $department_ids = EmployeeManageDepartment::query()
                    ->where('employee_id', auth()->user()->id)
                    ->where('company_id', auth()->user()->info->company_id)
                    ->pluck('department_id')
                    ->toArray();
                $query->whereIn('department_id', $department_ids);
            } else if ($permissions['is_part']) {
                $part_ids = EmployeeManagePart::query()
                    ->where('employee_id', auth()->user()->id)
                    ->where('company_id', auth()->user()->info->company_id)
                    ->pluck('part_id')
                    ->toArray();
                $query->whereIn('part_id', $part_ids);
            } else {
                $query->where('created_by', auth()->user()->id);
            }
            $query->where(function ($q) {
                $q->where('status', '!=', self::DANG_TAO)->orWhere(function ($q1) {
                    $q1->where('status', self::DANG_TAO)->where('created_by', auth()->user()->id);
                });
            });
        } elseif ($request->type == 'waiting' && $logged_user->can('Duyệt biên bản thanh lý hợp đồng')) {
            $query->where('status', '=', self::CHO_DUYET)
                ->whereIn('created_by', $logged_user->department_members)
                ->where('company_id', $logged_user->info->company_id);
        } else {
            $query->where('created_by', '=', Auth::id());
        }

        if (!empty($request->startDate)) {
            $query->where('created_at', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $query->where('created_at', '<=', addDay($request->endDate));
        }

        if (!empty($request->code)) {
            $query->where('code', 'like', '%' . $request->code . '%');
        }

        if (!empty($request->status)) {
            $query->where('status', $request->status);
        }

        if (!empty($request->company)) {
            $query->where('company_id', $request->company);
        }

        if (!empty($request->department)) {
            $query->where('department_id', $request->department);
        }

        if (!empty($request->contract_code)) {
            $query->whereHasMorph('contractable', [ServiceContract::class, Contract::class], function ($q) use ($request) {
                $q->where('code', 'like', '%' . $request->contract_code . '%');
            });
        }

        if (empty($request->get('order'))) {
            $query->orderBy('created_at', 'DESC');
        }


        if ($customer = $request->customer) {
            $query->whereHasMorph('contractable', [ServiceContract::class, Contract::class], function ($q) use ($customer) {
                $q->whereHas('customer', function ($q) use ($customer) {
                    $q->where('customer_id', $customer);
                });
            });
        }

        if ($request->approver_id) {
            $query->where('approver_id', $request->approver_id);
        }

        if ($request->created_by) {
            $query->where('created_by', $request->created_by);
        }

        return $query;
    }

    /**
     * @return array
     */
    public function getDataCreateDept()
    {
        $accounts = [];
        $group = 1;

        // Phạt bên mua
        if (floatval($this->amount_purchaser_fine)) {
            AccountDetail::createDataSaveDept($accounts, 1311, $this->amount_purchaser_fine, AccountDetail::TYPE_DEPT, [711], [Customer::class => $this->customer_id, 'group' => $group]);
            AccountDetail::createDataSaveDept($accounts, 711, $this->amount_purchaser_fine, AccountDetail::TYPE_HAS, [1311], [Work::class => 7, 'group' => $group]);
        }

        // Phạt bên bán
        if (floatval($this->amount_seller_fine)) {
            $group = $group + 1;
            AccountDetail::createDataSaveDept($accounts, 811, $this->amount_seller_fine, AccountDetail::TYPE_DEPT, [1311], [Work::class => 7, 'group' => $group]);
            AccountDetail::createDataSaveDept($accounts, 1311, $this->amount_seller_fine, AccountDetail::TYPE_HAS, [811], [Customer::class => $this->customer_id, 'group' => $group]);
        }
        return $accounts;
    }
}
