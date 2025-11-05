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
class AdditionAccountingRequestBusinessCoordination extends Model
{
    protected $fillable = [
        'parent_id',
        'revenue',
        'cost',
        'monthly_bonus',
        'quarterly_bonus',
        'risk_fund_amount'
    ];
}
