<?php

namespace App\Model\Accounting;

use App\BaseModel;
use App\Employee;
use App\Model\Common\Company;
use App\Model\Common\Department;
use App\Model\Common\Part;
use App\Model\IncomeExpenditure\BillPaymentRequest;
use App\Model\Sale\Customer;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class OpeningContract extends BaseModel
{
    protected $fillable = ['code', 'sign_day', 'customer_id', 'note', 'created_by', 'updated_by'];
    protected $dates = ['created_at', 'updated_at'];

    protected $table = 'opening_contracts';

    public function declareDebtBeginning()
    {
        return $this->morphOne(DeclareDebtBeginning::class, 'deptable');
    }

    public static function searchByFilter($request)
    {
        $result = self::select('*', 'sign_day as approved_date');

        if ($request->type == 'all') {
            if(auth()->user()->can('Xem hợp đồng bán đầu kỳ theo tổng công ty')) {
            } else if(auth()->user()->can('Xem hợp đồng bán đầu kỳ theo công ty')) {
                $result = $result->whereIn('created_by', Company::getMembers(auth()->user()->info->company_id));
            } else if(auth()->user()->can('Xem hợp đồng bán đầu kỳ theo phòng ban')) {
                $result = $result->whereIn('created_by', Department::getMembers(auth()->user()->info->department_id));
            } elseif (auth()->user()->can('Xem hợp đồng bán đầu kỳ theo bộ phận')) {
                $result = $result->whereIn('created_by', Part::getMembers(auth()->user()->info->part_id));
            } else {
                $result->where('created_by', Auth::id());
            }
        } else {
            $result->where('created_by', Auth::id());
        }


        if ($request->type == 'create_bill') {
            $result->where('created_by', Auth::id());
        }

        if ($request->code) {
            $result = $result->where('code', 'like', '%' . $request->code . '%');
        }

        if ($request->startDate) {
            $result = $result->where('sign_day', '>=', $request->startDate);
        }

        if ($request->endDate) {
            $result = $result->where('sign_day', '<', $request->endDate);
        }

        if ($request->customer) {
            $result = $result->where('customer_id', $request->customer);
        }

        if ($request->created_by) {
            $result = $result->where('created_by', $request->created_by);
        }

        if ($request->created_by_name) {
            $result->whereHas('employee_create.info', function ($sql) use ($request) {
                $sql->where('fullname', 'like', "%$request->created_by_name%");
            });
        }

        if ($request->department_name) {
            $result->whereHas('employee_create.info.department', function ($sql) use ($request) {
                $sql->where('name', 'like', "%$request->department_name%");
            });
        }

        return $result;
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function createBy()
    {
        return $this->belongsTo(Employee::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(Employee::class, 'updated_by');
    }

    public function getLinkAttribute()
    {
        return '<a href="' . route('openingContracts.show', $this->id) . '" title="Xem">' . $this->code . '</a>';
    }


    /**
     * @param $type
     * @return array|void
     */
    public function getDataForBillPaymentRequest($type, $request)
    {
        $message = '';
        if ($type == BillPaymentRequest::CHI_HOA_HONG_KHACH_HANG) {
            list($status, $result) = AccountDetail::getDataForBillPaymentRequest(3351, $this->id, self::class, $request);
            return [true, '', $result];
        }

        if ($type == BillPaymentRequest::CHI_TRA_LAI_KHACH_HANG) {
            list($status, $result) = AccountDetail::getDataForBillPaymentRequest(1311, $this->id, self::class, $request);
            if (!$status) {
                $message = 'Hợp đồng không có nợ phải trả khách hàng!';
            }
            return [$status, $message, $result];
        }

        if ($type == BillPaymentRequest::CHI_CHO_THUC_HIEN_HOP_DONG) {
            list($status, $result) = AccountDetail::getDataForBillPaymentRequest(3351, $this->id, self::class, $request);
            // if (!$status) {
            //     $message = 'Hợp đồng không có nợ phải trả!';
            // }
            return [true, $message, $result];
        }
    }

    public static function getDataForBillAdjustDeptRequest($id)
    {
        $data = self::query()->where('id', $id)->with(['employee_create'])
            ->select('id', 'code', 'created_by')->first();
        $data->contract_created_by = $data->employee_create->info->fullname;
        return $data;
    }
}
