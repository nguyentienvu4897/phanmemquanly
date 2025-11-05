<?php

namespace App\Model\Sale;

use App\Employee;
use App\Helpers\FilterDepartmentHelper;
use App\Helpers\NotificationHelper;
use App\Model\Common\Department;
use App\Model\Warehouse\BorrowSellRequest;
use App\Model\Warehouse\ProductExportRequest;
use App\Services\Sale\ContractWaitingMonthlyAccountingService;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;

class MonthlyCommissionAccountingRequest extends Model
{
    public const DANG_TAO = 1;
    public const CHO_DUYET = 2;
    public const DANG_DUYET = 3;
    public const DA_HACH_TOAN = 4;
    public const KHONG_DUYET = 5;

    public const STATUSES = [
        [
            'id' => self::DANG_TAO,
            'name' => 'Đang tạo',
            'type' => 'primary'
        ],
        [
            'id' => self::CHO_DUYET,
            'name' => 'Chờ duyệt',
            'type' => 'warning'
        ],
        [
            'id' => self::DANG_DUYET,
            'name' => 'Đang duyệt',
            'type' => 'warning'
        ],
        [
            'id' => self::DA_HACH_TOAN,
            'name' => 'Đã duyệt',
            'type' => 'success'
        ],
        [
            'id' => self::KHONG_DUYET,
            'name' => 'Không duyệt',
            'type' => 'danger'
        ],
    ];

    public static function boot()
    {
        parent::boot();
        self::created(function ($model) {
            $user_logged = Auth::user();
            $info = $user_logged->info;
            $model->company_id = $info->company_id;
            $model->department_id = $info->department_id;
            $model->part_id = $info->part_id;
            $model->employee_id = $user_logged->id;
            $model->save();
        });
    }

    protected $fillable = [
        'code',
        'note',
        'amount',
        'approver_id',
        'approved_time',
        'status',
        'company_id',
        'department_id',
        'part_id',
        'employee_id'
    ];

    protected $dates = ['created_at', 'updated_at', 'approved_time'];

    /**
     * @return string
     */
    public function generateCode()
    {
        $auth = auth()->user();
        $company_code = $auth->info->company->code ?? '';
        $prefix_code = "$company_code.YCHTHH" . Carbon::now()->format('my') . ".";
        $this->code = autoGenerateCode(5, $prefix_code, self::class);
    }

    /**
     * @return BelongsTo|Employee
     */
    public function approver()
    {
        return $this->belongsTo(Employee::class, 'approver_id', 'id');
    }

    /**
     * @return BelongsTo|Employee
     */
    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id', 'id');
    }

    /**
     * @return BelongsTo|Employee
     */
    public function employee_create()
    {
        return $this->belongsTo(Employee::class, 'employee_id', 'id');
    }

    /**
     * @return BelongsTo
     */
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * @return HasMany|MonthlyCommissionAccountingRequestDetail[]
     */
    public function details()
    {
        return $this->hasMany(MonthlyCommissionAccountingRequestDetail::class, 'parent_id');
    }

    /**
     * @return bool
     */
    public function canEdit()
    {
        return Auth::id() == $this->employee_id && ($this->status == self::DANG_TAO || $this->status == self::KHONG_DUYET);
    }

    /**
     * @return bool
     */
    public function canDelete()
    {
        return $this->employee_id == Auth::id() && in_array($this->status, [self::DANG_TAO, self::KHONG_DUYET]);
    }

    /**
     * @return void
     */
    public function sendApprove()
    {
        $content = "Bạn có một yêu cầu hạch toán hoa hồng tháng cần duyệt từ " . $this->employee_create->info->fullname;
        $url = route("settlementContract.show", $this->id, false);
        NotificationHelper::sendNotifyWithPermission("Duyệt yêu cầu hạch toán hoa hồng tháng", $url, $content);
    }

    /**
     * @param $request
     * @return Builder
     */
    public static function searchByFilter($request)
    {
        $query = self::query()->with([
            'details',
            'employee_create.info',
            'department'
        ]);
        $logged_user = Auth::user();
        if ($request->type == 'all' || $request->type == 'waiting') {
            $query->where('status', '!=', self::DANG_TAO);
            $user = Auth::user();

            if ($user->can('Xem tất cả phiếu')) {

            } elseif ($user->can('Xem tất cả phiếu của công ty')) {
                $query->where('company_id', $user->info->company_id);
            } elseif ($user->can('Xem tất cả phiếu của phòng ban')) {
                $query->where('department_id', $user->info->department_id);
            } else {
                $query->where('employee_id', $user->id);
            }

            if (!empty($request->company)) {
                $query->where('company_id', $request->company);
            }

            if (!empty($request->department)) {
                $query->where('department_id', $request->department);
            }

            if (!empty($request->part)) {
                $query->whereHas('employee.info', function ($sql) use ($request) {
                    $sql->where('part_id', $request->part);
                });
            }
        } elseif ($request->type == 'waiting' && $logged_user->can('Duyệt yêu cầu hạch toán hoa hồng tháng')) {
            $query->where('status', '=', self::CHO_DUYET)
                ->where('company_id', $logged_user->info->company_id);
        } else {
            $query->where('employee_id', '=', Auth::id());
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

        if (!empty($request->contractable_code)) {
            $query->whereHas('details', function ($q) use ($request) {
                $q->where('contractable_code', $request->contractable_code);
            });
        }

        if (!empty($request->customer)) {
            $query->whereHas('details', function ($q) use ($request) {
                $q->where('customer_id', $request->customer);
            });
        }

        if (empty($request->get('order'))) {
            $query->orderBy('created_at', 'DESC');
        }

        if ($request->employee_create) {
            $query->where('employee_id', $request->employee_create);
        }

        if ($request->approver) {
            $query->where('approver_id', $request->approver);
        }

        return $query;
    }

    /**
     * @return array
     */
    public function getDataForEdit()
    {
        $contracts = ContractWaitingMonthlyAccountingService::getListByCurrentEmployee([]);
        $request_ids = $this->details()->pluck('request_id')->toArray();

        foreach ($contracts as $contract) {
            if (in_array($contract->id, $request_ids)) {
                $contract->checked = true;
            } else {
                $contract->checked = false;
            }
        }
        $data = $this->toArray();
        $data['details'] = $contracts;
        return $data;
    }

    /**
     * @return void
     */
    public function getDataForShow()
    {
        if ($this->status != self::DA_HACH_TOAN) {
            $this->details = MonthlyCommissionAccountingRequestDetail::query()
                ->select(ContractWaitingMonthlyAccountingService::getSelectRaw("monthly_commission_accounting_request_details"))
                ->where('parent_id', $this->id)
                ->get()
                ->map(function ($row) {
                    $row->checked = true;
                    $row->can_request = true;
                    $row->employees = ContractWaitingMonthlyAccountingService::getContractEmployeeDebt3524($row->contractable_type, $row->contractable_id, $row->product_export_id, $row->borrow_sell_id);
                    return $row;
                });
        } else {
            $this->details->map(function ($row) {
                $row->employees;
                $row->checked = true;
                $row->can_request = true;
                return $row;
            });
        }
    }

    /**
     * @param $request_ids
     * @return void
     */
    public function syncDetails($request_ids)
    {
        $details = $this->details;
        foreach ($details as $detail) {
            $detail->employees()->delete();
        }
        $this->details()->delete();
        $rows = ContractWaitingMonthlyAccountingService::getListByCurrentEmployee($request_ids, true, $this->id);
        foreach ($rows as $row) {
            if ($row->can_request) {
                $detail = new MonthlyCommissionAccountingRequestDetail();
                $detail->fill($row->toArray());
                $detail->parent_id = $this->id;
                $detail->request_id = $row->id;
                $detail->save();

                foreach ($row->employees as $employee) {
                    if (!$employee['id']) continue;
                    $de = new MonthlyCommissionAccountingRequestDetailEmployee();
                    $de->fill([
                        'request_detail_id' => $detail->id,
                        'employee_id' => $employee['id'],
                        'employee_code' => $employee['code'],
                        'fullname' => $employee['fullname'],
                        'debt' => $employee['debt']
                    ]);
                    $de->save();
                }
            }
        }
    }

    /**
     * @return array
     */
    public function getDataForBillAdjustDept()
    {
        $rows = MonthlyCommissionAccountingRequestDetail::query()
            ->where('parent_id', $this->id)
            ->get();
        $details = [];
        $row_delete_ids = [];
        $key = 0;
        foreach ($rows as $row) {
            $row->employees = ContractWaitingMonthlyAccountingService::getContractEmployeeDebt3524($row->contractable_type, $row->contractable_id, $row->product_export_id, $row->borrow_sell_id);
            foreach ($row->employees as $employee) {
                if (round($employee['debt']) == 0) {
                    $row_delete_ids[] = $row->id;
                    continue;
                };
                $key += 1;
                $detail = array_merge($row->toArray(), [
                    'account_id' => 148,
                    'objectable_id' => $employee['id'],
                    'objectable_code' => $employee['code'],
                    'objectable_name' => $employee['fullname'],
                    'objectable_type' => Employee::class,
                    'money_value_dept' => $employee['debt'],
                    'note' => 'Hạch toán hoa hồng tháng',
                    'contract_code' => $row->contractable_code,
                    'contract_created_by' => $this->employee->info->fullname,
                    'work_id' => 4,
                    'group_record' => $key
                ]);

                if ($row->product_export_request_id) {
                    $detail['exportable_id'] = $row->product_export_request_id;
                    $detail['exportable_type'] = ProductExportRequest::class;
                    $detail['exportable_code'] = $row->product_export_request_code;
                    $detail['contract_type'] = 3;
                } elseif ($row->borrow_sell_request_id) {
                    $detail['exportable_id'] = $row->borrow_sell_request_id;
                    $detail['exportable_type'] = BorrowSellRequest::class;
                    $detail['exportable_code'] = $row->borrow_sell_request_code;
                    $detail['contract_type'] = 3;
                }
                // 35241
                $details[] = $detail;

                // 3351
                $detail['group_record'] = $key;
                $detail['account_id'] = 117;
                $detail['money_value_has'] = $employee['debt'];
                $detail['money_value_dept'] = 0;
                $details[] = $detail;
            }
        }
        $data = $this->toArray();
        $data['details'] = $details;
        // xóa các bản ghi có số dư là 0
        if (count($row_delete_ids)) {
            MonthlyCommissionAccountingRequestDetail::query()
                ->whereIn('id', $row_delete_ids)
                ->delete();
        }
        return $data;
    }

    /**
     * @return string
     */
    public function printCustomers()
    {
        $customers = $this->details->map(function ($d) {
            return "<tr><td>" . $d->customer_code . " - " . $d->customer_name . "</td></tr>";
        });
        return "<table class='table p-0 mb-0'>" . implode($customers->toArray()) . "</table>";
    }

    /**
     * @return string
     */
    public function printContracts()
    {
        $contracts = $this->details->map(function ($d) {
            return "<tr><td>" . $d->contractable_code . "</td></tr>";
        });
        return "<table class='table p-0 mb-0'>" . implode($contracts->toArray()) . "</table>";
    }

    /**
     * @return string
     */
    public function printMonthlyCommissionBalance()
    {

        if ($this->status == self::DA_HACH_TOAN) {
            $rows_ = $this->details->map(function ($d) {
                return "<tr><td>" . number_format($d->monthly_commission_balance) . "</td></tr>";
            });
            $rows_ = $rows_->toArray();
        } else {
            $this->amount = 0;
            $rows = MonthlyCommissionAccountingRequestDetail::query()
                ->select(ContractWaitingMonthlyAccountingService::getSelectRaw("monthly_commission_accounting_request_details"))
                ->where('parent_id', $this->id)
                ->get();
            $rows_ = [];
            $amount = 0;
            foreach ($rows as $row) {
                $monthly_commission_balance = ($row->sum_has_3524 - $row->sum_debt_3524);
                $amount += $monthly_commission_balance;
                $rows_[] = "<tr><td>" . number_format($monthly_commission_balance) . "</td></tr>";
            }
            $this->amount = $amount;
        }
        return "<table class='table p-0 mb-0'>" . implode($rows_) . "</table>";
    }

    /**
     * @param $rows
     * @return void
     */
    public function processAccounting($rows)
    {
        $amount = 0;
        foreach ($rows as $row) {
            if ($row->account_id == 148) {
                $amount += $row->money_value_dept_exchange;
                MonthlyCommissionAccountingRequestDetail::query()
                    ->where([
                        'parent_id' => $this->id,
                        'contractable_id' => $row->contractable_id,
                        'contractable_type' => $row->contractable_type,
                    ])
                    ->increment('monthly_commission_balance', $row->money_value_dept_exchange);
            }
        }
        $this->amount = $amount;
        $this->status = self::DA_HACH_TOAN;
        $this->save();
    }
}
