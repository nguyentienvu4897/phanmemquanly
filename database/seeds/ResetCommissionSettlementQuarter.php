<?php

use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\BillCommissionSettlementMonth;
use App\Model\Accounting\BillCommissionSettlementMonthEmployee;
use App\Model\Accounting\BillCommissionSettlementMonthEmployeeContract;
use App\Model\Accounting\BillCommissionSettlementQuarter;
use App\Model\Accounting\BillCommissionSettlementQuarterContract;
use App\Model\Accounting\BillCommissionSettlementQuarterEmployee;
use App\Model\Accounting\BillCommissionSettlementQuarterEmployeeCreateContract;
use Illuminate\Database\Seeder;

class ResetCommissionSettlementQuarter extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // $bills = BillCommissionSettlementQuarter::query()->whereIn('code', ['TPE.QTHHQ0123.00006'])->get();
        // foreach ($bills as $bill) {
        //     $employees = BillCommissionSettlementQuarterEmployee::query()->where('bill_commission_settlement_quarter_id', $bill->id)->get();
        //     foreach ($employees as $employee) {
        //         BillCommissionSettlementQuarterContract::query()->where('bill_commission_settlement_quarter_employee_id', $employee->id)->delete();
        //         BillCommissionSettlementQuarterEmployeeCreateContract::query()->where('bill_commission_settlement_quarter_employee_id', $employee->id)->delete();
        //         $employee->delete();
        //     }
        //     AccountDetail::query()->where([
        //         'invoiceable_type' => BillCommissionSettlementQuarter::class,
        //         'invoiceable_id' => $bill->id
        //     ])->delete();
        //     $bill->delete();
        // }

        $bills = BillCommissionSettlementMonth::query()->get();
        foreach ($bills as $bill) {
            $employees = BillCommissionSettlementMonthEmployee::query()->where('bill_commission_settlement_month_id', $bill->id)->get();
            foreach ($employees as $employee) {
                BillCommissionSettlementMonthEmployeeContract::query()->where('bill_commission_settlement_month_employee_id', $employee->id)->delete();
                $employee->delete();
            }
            AccountDetail::query()->where([
                'invoiceable_type' => BillCommissionSettlementMonth::class,
                'invoiceable_id' => $bill->id
            ])->delete();
            $bill->delete();
        }
    }
}
