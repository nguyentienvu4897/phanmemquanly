<?php

namespace App\Model\Sale;

use App\Model\Common\EmployeeInfo;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\EmployeeManagePart;
use App\Quotation;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class NormalQuotation extends Quotation
{
    protected $table = 'quotations';

    public function newQuery()
    {
        $query = parent::newQuery();
        $query->whereIn('quotation_type',  [self::THUONG, self::SUA_CHUA]);
        return $query;
    }
}
