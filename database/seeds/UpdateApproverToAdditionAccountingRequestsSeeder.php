<?php

use App\Model\IncomeExpenditure\AdditionAccountingRequest;
use App\Model\IncomeExpenditure\BillAdjustDept;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class UpdateApproverToAdditionAccountingRequestsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $requests = AdditionAccountingRequest::where('status', 3)->whereNull('approver_id')->get();
        foreach ($requests as $req) {
            $bill_adjust_dept = BillAdjustDept::where('addition_accounting_request_id', $req->id)->first();
            $req->approver_id = $bill_adjust_dept->created_by;
            $req->approver_time = $bill_adjust_dept->created_at;

            $req->save();
        }
    }
}
