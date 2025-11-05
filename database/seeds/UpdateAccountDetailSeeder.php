<?php

use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\BillCommissionSettlementQuarter;
use App\Model\Accounting\DeclareDebtBeginning;
use App\Model\IncomeExpenditure\BillAdjustDept;
use App\Model\IncomeExpenditure\BillIncome;
use App\Model\IncomeExpenditure\BillIncomeReport;
use App\Model\IncomeExpenditure\BillPayment;
use App\Model\IncomeExpenditure\BillPaymentAuthorization;
use App\Model\IncomeExpenditure\BillProfit;
use App\Model\Sale\LiquidationRecord;
use App\Model\Sale\ServiceAccounting;
use App\Model\Sale\SettlementContract;
use App\Model\Warehouse\BorrowSell;
use App\Model\Warehouse\ProductExport;
use App\Model\Warehouse\ProductImport;
use Illuminate\Database\Seeder;

class UpdateAccountDetailSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $rows = AccountDetail::query()
            ->with('invoiceable')
            ->where('contract_type', 3)
            ->where('invoiceable_type', SettlementContract::class)
            ->whereNull('billable_type')
            ->get();
        foreach ($rows as $model) {
            if ($model->invoiceable) {
                if ($model->invoiceable->product_export_id) {
                    $model->billable_id = $model->invoiceable->product_export_id;
                    $model->billable_type = ProductExport::class;
                } elseif ($model->invoiceable->borrow_sell_id) {
                    $model->billable_id = $model->invoiceable->borrow_sell_id;
                    $model->billable_type = BorrowSell::class;
                }
                $model->save();
            }
        }
    }
}
