<?php

namespace App\Traits;

use App\Model\Accounting\AccountDetail;

/**
 * ImplementDepartmentTrait
 */
trait AccountDetailTrait
{
    public function accountDetails()
    {
        return $this->morphMany(AccountDetail::class, 'contractable');
    }

    public function bills()
    {
        return $this->morphMany(AccountDetail::class, 'billable');
    }
}
