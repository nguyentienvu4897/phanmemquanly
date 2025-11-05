<?php

use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\ClosingEntry;
use App\Model\IncomeExpenditure\BillAdjustDept;
use App\Model\IncomeExpenditure\BillPayment;
use App\Model\IncomeExpenditure\BillPaymentAuthorization;
use App\Model\Sale\SupportAccountingEmployee;
use Illuminate\Database\Seeder;

class UpdateAccountDetailContractCreatedBy extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $ads = AccountDetail::query()->with(['contractable', 'obj_employee.info', 'invoiceable'])->get();
        foreach ($ads as $ad) {
            $contractable = $ad->contractable;
            $ad->contract_created_by = $contractable->created_by ?? null;
            $ad->contract_customer_id = $contractable->customer_id ?? null;
            $ad->save();

//            $sup_employee  = SupportAccountingEmployee::query()->with(['support_accounting_department.department_root'])
//                ->where([
//                    'employee_id' => $ad->employee_id,
//                    'contractable_id' => $ad->contractable_id
//                ])->first();
//            if ($sup_employee) {
//                $department = $sup_employee->support_accounting_department;
//                $ad->employee_company_id = $department->department_root->company_id ?? null;
//                $ad->employee_department_id = $department->department_id;
//                $ad->employee_part_id = $sup_employee->part_id ?? null;
//            } else {
//                $ad->employee_company_id = $ad->company_id ?? null;
//                $ad->employee_department_id = $ad->department_id ?? null;
//                $ad->employee_part_id = $ad->part_id ?? null;
//            }
//            if ($ad->invoiceable_type == ClosingEntry::class ) {
//                $invoiceable = $ad->invoiceable;
//                $ad->employee_department_id = $invoiceable->department_id;
//            }
            // if ($ad->invoiceable_type == BillPayment::class || $ad->invoiceable_type == BillPaymentAuthorization::class) {
            //     $invoiceable = $ad->invoiceable;
            //     if ($invoiceable->type == 4) {
            //         $ad->employee_department_id = $invoiceable->payment_department_id;
            //     }
            // }
//            $employee_info = $ad->obj_employee->info;
//            $ad->employee_company_id = $employee_info->company_id ?? null;
//            $ad->employee_department_id = $employee_info->department_id ?? null;
//            $ad->employee_part_id = $employee_info->part_id ?? null;
//            $ad->save();
//        }

        // AccountDetail::query()->with(['contractable'])
        //     ->where('invoiceable_type', BillAdjustDept::class)
        //     ->whereIn('account_id', [117, 148])
        //     ->whereNotNull('customer_id')
        //     ->where('work_id', 4)
        //     ->delete();
    }
    }

}
