<?php

namespace App\Model\IncomeExpenditure;

use App\BaseModel;
use App\Contract;
use App\Employee;
use App\Model\Accounting\Account;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\AccountDetailRef;
use App\Model\Accounting\Currency;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\EmployeeManagePart;
use App\Model\Sale\Customer;
use App\Model\Warehouse\ProductExport;
use App\Model\Warehouse\WarehouseExport;
use App\Model\Warehouse\WarehouseExportRequest;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

/**
 *
 *
 */
class BillProfit extends BaseModel
{
    protected $fillable = [
        'code',
        'customer_id',
        'customer_code',
        'customer_name',
        'employee_id',
        'employee_code',
        'employee_name',
        'date_accounting',
        'account_dept',
        'account_has',
        'description',
        'to_date',
        'interest_rate',
        'created_by',
        'updated_by',
        'department_id',
        'company_id',
        'part_id',
        'sum_money_debt',
        'sum_money_has',
        'sum_money_interest',
        'money_calculate_interest_begin',
        'money_interest_begin',
        'status',
        'type_calculate_interest',
        'type_calculate_interest_name',
        'limit_interest_bearing_debt'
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

    public function details()
    {
        return $this->hasMany(BillProfitDetail::class, 'bill_profit_id', 'id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }

    public function employee_business()
    {
        return $this->belongsTo(Employee::class, 'employee_id', 'id');
    }

    public function objectable()
    {
        return $this->morphTo();
    }

    /**
     * @param $value
     */
    public function setToDateAttribute($value)
    {
        $this->attributes['to_date'] = Carbon::createFromFormat('d/m/Y', $value)->format('Y-m-d');
    }

    /**
     * @param $value
     * @return string
     */
    public function getToDateAttribute($value) {
        return Carbon::parse($value)->format('d/m/Y');
    }

    /**
     * @param $value
     */
    public function setDateAccountingAttribute($value)
    {
        $this->attributes['date_accounting'] = Carbon::createFromFormat('d/m/Y', $value)->format('Y-m-d');
    }

    /**
     * @param $value
     * @return string
     */
    public function getDateAccountingAttribute($value) {
        return Carbon::parse($value)->format('d/m/Y');
    }

    public function saveAccountDetails() {
        if ($this->money_interest > 0) {
            $account_detail_dept = AccountDetail::create([
                'account_id' => $this->account_dept,
                'customer_id' => $this->customer_id ?? null,
                'employee_id' => $this->employee_id ?? null,
                'money_value' => $this->money_interest,
                'money_value_exchange' => $this->money_interest,
                'type' => AccountDetail::TYPE_DEPT,
                'currency_id' => 1,
                'exchange_rate' => 1,
                'invoiceable_id' => $this->id,
                'invoiceable_type' => self::class,
            ]);

            AccountDetailRef::create([
                'account_detail_id' => $account_detail_dept->id,
                'account_ref_id' => $this->account_has
            ]);

            $account_detail_has = AccountDetail::create([
                'account_id' => $this->account_has,
                'customer_id' => $this->customer_id ?? null,
                'employee_id' => $this->employee_id ?? null,
                'money_value' => $this->money_interest,
                'money_value_exchange' => $this->money_interest,
                'type' => AccountDetail::TYPE_HAS,
                'currency_id' => 1,
                'exchange_rate' => 1,
                'invoiceable_id' => $this->id,
                'invoiceable_type' => self::class,
            ]);

            AccountDetailRef::create([
                'account_detail_id' => $account_detail_has->id,
                'account_ref_id' => $this->account_dept
            ]);
        }
    }

    /**
     * @param $request
     * @return Builder[]|Collection
     */
    public static function searchByFilter($request)
    {
        $query = BillProfit::query();
        $user = auth()->user();
        if ($request->_type == 'all') {
            if ($user->hasPermissionTo('Xem tất cả phiếu tính lãi của tổng công ty')) {
            } else if ($user->hasPermissionTo('Xem tất cả phiếu tính lãi của công ty')) {
                $query->where('company_id', $user->info->company_id);
            } else if ($user->hasPermissionTo('Xem tất cả phiếu tính lãi của phòng ban')) {
                $department_ids = EmployeeManageDepartment::query()
                    ->where('company_id', $user->info->company_id)
                    ->where('employee_id', $user->id)
                    ->pluck('department_id')->toArray();
                $query->whereIn('department_id', $department_ids);
            } else if ($user->hasPermissionTo('Xem tất cả phiếu tính lãi của bộ phận')) {
                $part_ids = EmployeeManagePart::query()
                    ->where('company_id', $user->info->company_id)
                    ->where('employee_id', $user->id)
                    ->pluck('part_id')->toArray();
                $query->whereIn('part_id', $part_ids);
            } else {
                $query->where('created_by', $user->id);
            }
            $query->where(function ($q) {
                $q->where('status', '!=', self::STATUS_CREATING)->orWhere(function ($q1) {
                    $q1->where('status', self::STATUS_CREATING)->where('created_by', auth()->user()->id);
                });
            });
        }else {
            $query->where('created_by', auth()->user()->id);
        }

        if ($request->_type == 'approved') {
            $query->where('approved_id', auth()->user()->id);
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

        if ($request->customer_id) {
            $query->where('customer_id', $request->customer_id);
        }

        if ($request->employee_id) {
            $query->where('employee_id', $request->employee_id);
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

        if ($request->money_interest_from) {
            $query->where('sum_money_interest', '>', str_replace(',', '', $request->money_interest_from));
        }

        if ($request->money_interest_to) {
            $query->where('sum_money_interest', '<', str_replace(',', '', $request->money_interest_to));
        }

        if ($request->to_date) {
            $to_date = Carbon::createFromFormat('d/m/Y', $request->to_date)->format('Y-m-d');
            $query->where('to_date', '<=', $to_date);
        }

        if ($request->interest_rate) {
            $query->where('interest_rate', $request->interest_rate);
        }


        if (empty($request->get('order'))) {
            $query->orderBy('created_at', 'DESC');
        }

        return $query->get();
    }

    /**
     * @param $id
     * @return BillProfit
     */
    public static function getDataForEdit($id)
    {
        /** @var BillProfit $data */
        $data = BillProfit::query()->where('id', $id)->with([
            'employee_business',
            'employee_create.info.department',
            'details'
        ])->first();
        $data->created_by_name = $data->employee_create->fullname;
        $data->department_name = $data->employee_business->info->department->name;
        foreach($data->details as $detail) {
            $detail->link = $detail->objectable->link ?? null;
        }
        return $data;
    }

    public function syncDetails($details)
    {
        BillProfitDetail::query()->where('bill_profit_id', $this->id)->delete();
        foreach ($details as $detail) {
            BillProfitDetail::create([
                'bill_profit_id' => $this->id,
                'date' => $detail['date'],
                'objectable_id' => $detail['objectable_id'] ?? null,
                'objectable_type' => $detail['objectable_type'] ?? null,
                'objectable_code' => $detail['objectable_code'] ?? null,
                'money_debt' => $detail['money_debt'] ?? null,
                'money_has' => $detail['money_has'] ?? null,
                'money_calculate_interest' => $detail['money_calculate_interest'] ?? null,
                'money_interest' => $detail['money_interest'] ?? null,
            ]);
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

    public static function generateCode()
    {
        $auth = auth()->user();
        $company_code = $auth->info->company->code ?? '';
        $now = Carbon::now();
        $prefix_code = $company_code . '.' . 'PTL' . $now->format('my') . '.';
        return autoGenerateCode(5, $prefix_code, BillProfit::class);
    }

    public static function getPrintData($data) {
        $table = '';

        foreach ($data->details as $index => $item) {
            $table .= '<tr>';
            $table .= '<td style=" border: 1px solid black">' . ($index + 1) . '</td>';
            $table .= '<td style=" border: 1px solid black">' . $item->date . '</td>';
            $table .= '<td style=" border: 1px solid black">' . $item->objectable_code . '</td>';
            $table .= '<td style="text-align: right; border: 1px solid black">' . number_format($item->money_debt) . '</td>';
            $table .= '<td style="text-align: right;  border: 1px solid black">' . number_format($item->money_has)  . '</td>';
            $table .= '<td style="text-align: right;  border: 1px solid black">' . number_format($item->money_calculate_interest)  . '</td>';
            $table .= '<td style="text-align: right;  border: 1px solid black">' . number_format($item->money_interest)  . '</td>';
            $table .= '</tr>';
        }

        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="text-align: center; width: 8px; border: 1px solid black" ><b>STT</b></td>
                    <td style="text-align: center; width: 25px; border: 1px solid black" ><b>Thời gian</b></td>
                    <td style="text-align: center; width: 25px; border: 1px solid black" ><b>Số chứng từ</b></td>
                    <td style="text-align: center; width: 25px; border: 1px solid black" ><b>Phát sinh nợ</b></td>
                    <td style="text-align: center; width: 25px; border: 1px solid black" ><b>Phát sinh có</b></td>
                    <td style="text-align: center; width: 25px; border: 1px solid black" ><b>Số dư tính lãi</b></td>
                    <td style="text-align: center; width: 25px; border: 1px solid black" ><b>Tiền lãi</b></td>
                </tr>
                <tr>
                    <td style="text-align: center; border: 1px solid black" colspan="5"><b>Số dư đầu kỳ</b></td>
                    <td style="text-align: right;  border: 1px solid black" ><b>'.number_format($data->money_calculate_interest_begin).'</b></td>
                    <td style="text-align: right;  border: 1px solid black" ><b>'.number_format($data->money_interest_begin).'</b></td>
                </tr>
            </thead>
            <tbody>'
            . $table .
            '
            <tr>
                    <td style="text-align: center; border: 1px solid black" colspan="3"><b>Tổng cộng</b></td>
                    <td style="text-align: right; border: 1px solid black" ><b>'.number_format($data->sum_money_debt).'</b></td>
                    <td style="text-align: right;  border: 1px solid black" ><b>'.number_format($data->sum_money_has).'</b></td>
                    <td style="text-align: center;  border: 1px solid black" ></td>
                    <td style="text-align: right;  border: 1px solid black" ><b>'.number_format($data->sum_money_interest).'</b></td>
            </tr>
            </tbody>
        </table>';

        return $result;
    }

}
