<?php

use App\Model\Accounting\AccountDetail;
use App\Model\Sale\SettlementContract;
use App\Model\Warehouse\BorrowSell;
use App\Model\Warehouse\ProductExport;
use App\Model\Warehouse\ProductImport;
use Illuminate\Database\Seeder;

class UpdateAccountingRevenue extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // $ac_details = AccountDetail::query()
        // ->with(['account'])
        // ->get();
        // foreach ($ac_details as $ac) {
        //     $ac->identify_number = $ac->account->identify_number ?? '';
        //     $ac->save();
        // }
        $acs = AccountDetail::query()
        ->whereIn('account_id', [182, 183, 184, 185, 186, 187, 190, 191, 192])
        ->whereNull('employee_id')
        ->with(['contract_employee_create.info'])
        ->get();
        foreach ($acs as $ac) {
            if ($ac->contract_created_by) {
                $info = $ac->contract_employee_create->info;
                $ac->employee_id = $ac->contract_created_by;
                $ac->employee_company_id = $info->company_id;
                $ac->employee_department_id = $info->department_id;
                $ac->employee_part_id = $info->part_id;
                $ac->save();
            }
        }
    }
}
