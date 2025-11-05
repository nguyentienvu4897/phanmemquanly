<?php

namespace App\Model\Sale;

use Illuminate\Database\Eloquent\Model;
use \Carbon\Carbon;
use Auth;
use DB;

class CustomerRegister extends Model
{
    public function quotation() {
        return $this->belongsTo('App\Quotation','quotation_id','id');
    }

    public function employee() {
        return $this->belongsTo('App\Employee','employee_id','id');
    }

    public function customer() {
        return $this->belongsTo('App\Model\Sale\Customer','customer_id','id');
    }

    public function contact() {
        return $this->belongsTo('App\Model\Sale\CustomerContact','customer_contact_id','id');
    }

    public static function searchByFilter($filter) {
        $customer_registers = CustomerRegister::leftJoin('quotations as q', 'q.id', '=', 'customer_registers.quotation_id')
            ->leftJoin('firm_quotations as fq', 'fq.id', '=', 'customer_registers.firm_quotation_id')
            ->leftJoin('employees as e', 'e.id', '=', 'customer_registers.employee_id')
            ->leftJoin('customers as c', 'c.id', '=', 'customer_registers.customer_id')
            ->leftJoin('customer_contacts as ct', 'ct.id', '=', 'customer_registers.customer_contact_id')
            ->leftJoin('employee_infos as i', 'i.id', '=', 'e.employee_info_id')
            ->leftJoin('departments as d', 'd.id', '=', 'i.department_id');

        if ($filter->type == 'employee') {
            $customer_registers = $customer_registers->where('customer_registers.employee_id', Auth::user()->id)
                ->where('customer_registers.expired_date', '>=', Carbon::now());
        }

        if (!empty($filter->customer_name)) {
            $customer_registers = $customer_registers->where('c.fullname', 'like', '%'.$filter->customer_name.'%');
        }

        if (!empty($filter->status)) {
            if ($filter->status == "1") {
                $customer_registers = $customer_registers->where('customer_registers.expired_date', '>=', Carbon::now());
            } else {
                $customer_registers = $customer_registers->where('customer_registers.expired_date', '<', Carbon::now());
            }
        }

        if (!empty($filter->employee_name)) {
            $customer_registers = $customer_registers->where('i.fullname', 'like', '%'.$filter->employee_name.'%');
        }

        if (!empty($filter->employee)) {
            $customer_registers = $customer_registers->where('e.id', $filter->employee);
        }

        if (!empty($filter->quotation_code)) {
            $customer_registers = $customer_registers->where(function($q) use ($filter) {
                $q->where('q.code', 'like', '%'.$filter->quotation_code.'%')
                ->orWhere('fq.code', 'like', '%'.$filter->quotation_code.'%');
            });
        }

        if (empty($filter->order)) {
            $customer_registers = $customer_registers->orderBy('customer_registers.created_at', 'DESC');
        }

        $customer_registers = $customer_registers->select([
            'c.fullname as customer_name',
            'ct.fullname as contact_name',
            DB::raw('CONCAT(d.code, " - ", i.fullname) as employee_name'),
            'q.code as quotation_code',
            'fq.code as firm_quotation_code',
            'customer_registers.note',
            'customer_registers.expired_date',
            'customer_registers.created_at',
            'customer_registers.id',
            'customer_registers.employee_id'
        ]);

        return $customer_registers;
    }

    public function canCancel() {
        return $this->employee_id == Auth::user()->id && $this->expired_date >= Carbon::now();
    }
}
