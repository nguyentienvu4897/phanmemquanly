<?php

namespace App\Model\Accounting;

use App\BaseModel;
use App\Contract;
use App\Employee;
use App\Jobs\SaveCommissionSettlementMonth;
use App\Model\Accounting\Account;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\AccountDetailRef;
use App\Model\Accounting\Currency;
use App\Model\Common\Department;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\Part;
use App\Model\Sale\Customer;
use App\Model\Sale\SettlementContract;
use App\Model\Sale\SettlementContractDepartment;
use App\Model\Sale\SettlementContractDetail;
use App\Model\Sale\SettlementContractEmployee;
use App\Model\Sale\SupportAccountingDepartment;
use App\Model\Sale\SupportAccountingEmployee;
use App\Model\Warehouse\BorrowSell;
use App\Model\Warehouse\ProductExport;
use App\Model\Warehouse\WarehouseExport;
use App\Model\Warehouse\WarehouseExportRequest;
use App\Services\Bill\BillCommissionSettlementMonthService;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

/**
 *
 *
 */
class BillCommissionSettlementMonth extends BaseModel
{
    protected $fillable = [
        'code',

        'sum_commission_month',
        'date_to',
        'date_accounting',
        'part_settlement_id',
        'department_settlement_id',
        'note',
        'attachments',
        'created_by',
        'updated_by',

        'status',
        'company_id',
        'department_id',
        'part_id',
    ];

    public static function boot()
    {
        parent::boot();
        self::created(function ($model) {
            $model->company_id = auth()->user()->info->company_id;
            $model->department_id = auth()->user()->info->department_id;
            $model->part_id = auth()->user()->info->part_id;
            $model->save();
        });
    }

    const STATUS_CREATING = 1;
    const STATUS_CREATED = 2;


    public const STATUSES = [
        [
            'id' => self::STATUS_CREATING,
            'name' => 'Đang tạo',
            'type' => 'danger'
        ],
        [
            'id' => self::STATUS_CREATED,
            'name' => 'Đã hạch toán',
            'type' => 'success'
        ],
    ];

    public const TYPE_OBJECTS = [
        1 => 'Nhân viên',
        2 => 'Lãnh đạo'
    ];

    public static function getTypeObjects() {
        $result = [];
        foreach(self::TYPE_OBJECTS as $key => $name) {
            $item = [
                'id' => $key,
                'name' => $name
            ];
            array_push($result, $item);
        }
        return $result;
    }

    public function employees()
    {
        return $this->hasMany(BillCommissionSettlementMonthEmployee::class, 'bill_commission_settlement_month_id', 'id');
    }

    public function approvedBy()
    {
        return $this->belongsTo(Employee::class, 'approved_by', 'id');
    }

    public function department_settlement()
    {
        return $this->belongsTo(Department::class, 'department_settlement_id', 'id');
    }

    public function part_settlement()
    {
        return $this->belongsTo(Part::class, 'part_settlement_id', 'id');
    }


    /**
     * @param $request
     * @return Builder[]|Collection
     */
    public static function searchByFilter($request)
    {
        $query = BillCommissionSettlementMonth::query();
        $user = auth()->user();
        if ($request->_type == 'all') {
            if ($user->hasPermissionTo('Xem tất cả quyết toán hoa hồng tháng của tổng công ty')) {
            } else if ($user->hasPermissionTo('Xem tất cả quyết toán hoa hồng tháng của công ty')) {
                $query->where('company_id', $user->info->company_id);
            } else if ($user->hasPermissionTo('Xem tất cả quyết toán hoa hồng tháng của phòng ban')) {
                $department_ids = EmployeeManageDepartment::query()
                    ->where('company_id', $user->info->company_id)
                    ->where('employee_id', $user->id)
                    ->pluck('department_id')->toArray();
                $query->whereIn('department_id', $department_ids);
            } else {
                $query->where('created_by', $user->id);
            }
            $query->where(function ($q) {
                $q->where('status', '!=', self::STATUS_CREATING)->orWhere(function ($q1) {
                    $q1->where('status', self::STATUS_CREATING)->where('created_by', auth()->user()->id);
                });
            });
        }

        if ($request->_type == 'index') {
            $query->where('created_by', auth()->user()->id);
        }

        if ($request->company) {
            $query->where('company_id', $request->company);
        }

        if ($request->department) {
            $query->where('department_id', $request->department);
        }

        if ($request->part) {
            $query->where('part_id', $request->part);
        }

        if ($request->created_by) {
            $query->where('created_by', $request->created_by);
        }

        if ($request->code) {
            $query->where('code', 'like',  "%$request->code%");
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->startDate) {
            $query->where('created_at', '>', $request->startDate);
        }

        if ($request->endDate) {
            $query->where('created_at', '<', $request->endDate);
        }


        $column = 'sum_commission_month';
        if ($request->money_from) {
            if ($column) {
                $money_from = str_replace(',', '', $request->money_from);
                $query->where($column, '>=', $money_from);
            }
        }
        if ($request->money_to) {
            if ($column) {
                $money_to = str_replace(',', '', $request->money_to);
                $query->where($column, '<=', $money_to);
            }
        }
        if ($request->to_date) {
            $to_date = Carbon::createFromFormat('d/m/Y', $request->to_date)->format('Y-m-d');
            $query->where('to_date', '<=', $to_date);
        }

        if ($request->contract_code) {
            $ids = BillCommissionSettlementMonthEmployeeContract::query()->where('contractable_code', 'like', "$request->contract_code")->pluck('bill_commission_settlement_month_id');
            $query->whereIn('id', $ids);
        }

        if ($request->exportable_code) {
            $ids = BillCommissionSettlementMonthEmployeeContract::query()->where('exportable_code', 'like', "$request->exportable_code")->pluck('bill_commission_settlement_month_id');
            $query->whereIn('id', $ids);
        }

        if ($request->customer_id) {
            $ids = BillCommissionSettlementMonthEmployeeContract::query()->where('customer_id', $request->customer_id)->pluck('bill_commission_settlement_month_id');
            $query->whereIn('id', $ids);
        }


        if (empty($request->get('order'))) {
            $query->orderBy('created_at', 'DESC');
        }

        return $query->get();
    }

    /**
     * @param $id
     * @return BillCommissionSettlementMonth
     */
    public static function getDataForEdit($id)
    {
        /** @var BillCommissionSettlementMonth $data */
        $data = BillCommissionSettlementMonth::query()->where('id', $id)->with([
            'employees.contracts',
            'employee_create.info'
        ])->firstOrFail();

        return $data;
    }

    public function syncEmployees($request)
    {
        $bills = BillCommissionSettlementMonthEmployee::query()->where('bill_commission_settlement_month_id', $this->id)->get();
        foreach ($bills as $bill) {
            BillCommissionSettlementMonthEmployeeContract::query()->where('bill_commission_settlement_month_employee_id', $bill->id)->delete();
            $bill->delete();
        }
        $employees = json_decode($request->employees, true);
        foreach ($employees as $employee) {
            $e = new BillCommissionSettlementMonthEmployee();
            $employee['bill_commission_settlement_month_id'] = $this->id;
            $e->fill($employee);
            $e->save();

            if (isset($employee['contracts']) && count($employee['contracts']) > 0) {
                foreach ($employee['contracts'] as $contract) {
                    $c = new BillCommissionSettlementMonthEmployeeContract();
                    $contract['bill_commission_settlement_month_id'] = $this->id;
                    $contract['bill_commission_settlement_month_employee_id'] = $e->id;
                    $c->fill($contract);
                    $c->save();
                }
            }
        }
    }


    public function canEdit()
    {
        if ($this->status == self::STATUS_CREATING && auth()->user()->id == $this->created_by) {
            return true;
        }
        return false;
    }

    public function canDelete()
    {
        if ($this->status == self::STATUS_CREATING && auth()->user()->id == $this->created_by) {
            return true;
        }
        return false;
    }

    public function canApprove()
    {
        if ($this->status == self::STATUS_WAITING_APPROVE && auth()->user()->can('Duyệt quyết toán hoa hồng quý')) {
            return true;
        }
        return false;
    }

    public static function generateCode()
    {
        $auth = auth()->user();
        $company_code = $auth->info->company->code ?? '';
        $now = Carbon::now();
        $prefix_code = $company_code . '.' . 'QTHHT' . $now->format('my') . '.';
        return autoGenerateCode(5, $prefix_code, BillCommissionSettlementMonth::class);
    }



}
