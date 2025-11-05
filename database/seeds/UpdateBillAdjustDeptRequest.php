<?php

use App\Model\IncomeExpenditure\BillAdjustDeptDetail;
use App\Model\IncomeExpenditure\BillAdjustDeptRequestDetail;
use App\Model\IncomeExpenditure\BillAdjustDeptRequestDetailItem;
use App\Model\Warehouse\ProductExportRequest;
use Illuminate\Database\Seeder;

class UpdateBillAdjustDeptRequest extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        BillAdjustDeptRequestDetail::query()
            ->whereNotNull('exportable_id')->update([
                'exportable_type' =>  ProductExportRequest::class
            ]);
        BillAdjustDeptRequestDetailItem::query()
            ->whereNotNull('exportable_id')->update([
                'exportable_type' => ProductExportRequest::class
            ]);
        BillAdjustDeptDetail::query()->whereNotNull('exportable_id')
            ->update([
                'exportable_type' => ProductExportRequest::class
            ]);
    }
}
