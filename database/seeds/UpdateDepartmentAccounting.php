<?php

use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\ClosingEntry;
use App\Model\Warehouse\OtherDeliveryTripAccounting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UpdateDepartmentAccounting extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        AccountDetail::query()->whereNotNull('employee_id')
        ->whereIn('account_id', [117, 148])
        ->whereRaw('department_id != employee_department_id')
        ->whereNotIn('invoiceable_type', [ClosingEntry::class, OtherDeliveryTripAccounting::class])
        ->update([
            'employee_department_id' => DB::raw('department_id')
        ]);
    }
}
