<?php

use App\Contract;
use App\Model\IncomeExpenditure\BillAdjustDept;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Log;

class GetBillAdjustDeptError extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $bills = BillAdjustDept::query()->whereHas('details', function ($sql) {
            $sql->whereHas('contract', function ($sql) {
                $sql->where('type', Contract::HOP_DONG_NGUYEN_TAC);
            })->whereNull('exportable_id');
        })->whereNull('bill_adjust_dept_request_id')->pluck('code');
        Log::info(implode(' , ',$bills->toArray()));
    }
}
