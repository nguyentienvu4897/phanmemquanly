<?php

namespace App\Model\IncomeExpenditure;

use App\BaseModel;
use App\Contract;
use App\Model\Accounting\Account;
use App\Model\Accounting\Bank;
use App\Model\Accounting\CostDebt;
use App\Model\Accounting\Work;
use App\Model\Sale\Customer;

use Illuminate\Database\Eloquent\Model;

/**
 *
 */
class AdditionAccountingRequestDetail extends Model
{
    protected $fillable = [
        'parent_id',
        'objectable_id',
        'objectable_type',
        'objectable_code',
        'objectable_name',
        'contractable_id',
        'contractable_type',
        'contractable_code',
        'note',
        'money',
    ];



    public function contractable()
    {
        return $this->morphTo();
    }

    public function objectable()
    {
        return $this->morphTo();
    }
}
