<?php

use App\Model\Accounting\AccountDetail;
use App\Model\Warehouse\ProductExport;
use Illuminate\Database\Seeder;

class RemoveInvoiceDouble extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        AccountDetail::query()->where('invoiceable_id', 39561)->where('invoiceable_type', ProductExport::class)->delete();
    }
}
