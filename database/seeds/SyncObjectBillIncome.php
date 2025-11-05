<?php

use App\Model\IncomeExpenditure\BillIncomeDetailProductExportRequest;
use App\Model\IncomeExpenditure\BillIncomeRequestDetailProductExportRequest;
use App\Model\Warehouse\ProductExportRequest;
use Illuminate\Database\Seeder;

class SyncObjectBillIncome extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $bills = BillIncomeRequestDetailProductExportRequest::query()->get();
        foreach($bills as $bill) {
            $bill->objectable_id = $bill->product_export_request_id;
            $bill->objectable_type = ProductExportRequest::class;
            $bill->objectable_code = $bill->productExportRequest->code ?? null;
            $bill->save();
        }

        $bill2s = BillIncomeDetailProductExportRequest::query()->get();
        foreach ($bill2s as $bill) {
            $bill->objectable_id = $bill->product_export_request_id;
            $bill->objectable_type = ProductExportRequest::class;
            $bill->objectable_code = $bill->productExportRequest->code ?? null;
            $bill->save();
        }
    }
}
