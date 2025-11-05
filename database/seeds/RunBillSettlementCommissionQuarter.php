<?php

use App\Employee;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\BillCommissionSettlementQuarter;
use App\Model\Accounting\Work;
use Illuminate\Database\Seeder;

class RunBillSettlementCommissionQuarter extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        AccountDetail::query()->where('invoiceable_type', BillCommissionSettlementQuarter::class)->delete();

        // luu lai hach toan
        $bills = BillCommissionSettlementQuarter::query()->where('status', BillCommissionSettlementQuarter::STATUS_CREATED)->get();
        foreach ($bills as $bill) {
            foreach ($bill->employees as $employee) {
                foreach ($employee->contracts as $contract) {
                    $accounts = [];
                    AccountDetail::createDataSaveDept($accounts, 6411, $contract->commission_bonus_employee, AccountDetail::TYPE_DEPT, [3351]);
                    AccountDetail::createDataSaveDept($accounts, 3351, $contract->commission_bonus_employee, AccountDetail::TYPE_HAS, [6411], [Employee::class => $employee->employee_id, Work::class => 9]);
                    AccountDetail::saveAccountDetail($accounts, $bill->id, BillCommissionSettlementQuarter::class, $contract->contractable_id, $contract->contractable_type, null, null, $bill->updated_at);
                }
            }
        }

    }
}
