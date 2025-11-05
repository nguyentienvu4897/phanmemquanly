<?php

namespace App\Model\Sale;

use Illuminate\Database\Eloquent\Model;

class MonthlyCommissionAccountingRequestDetailEmployee extends Model
{
    protected $fillable = [
        'request_detail_id',
        'employee_id',
        'employee_code',
        'fullname',
        'debt'
    ];
}
