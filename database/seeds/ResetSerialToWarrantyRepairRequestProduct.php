<?php

use App\Model\Customers\WarrantyRepairHandleRequestProduct;
use App\Model\Customers\WarrantyRepairRequestProduct;
use App\Model\Customers\WrAssignTaskExtendProduct;
use App\Model\Customers\WrAssignTaskProduct;
use App\Model\Customers\WrImportResultProduct;
use App\Model\Customers\WrServiceContractExtendProduct;
use App\Model\Customers\WrServiceContractProduct;
use App\Model\Customers\WrServiceQuotationExtendProduct;
use App\Model\Customers\WrServiceQuotationProduct;
use Illuminate\Database\Seeder;

class ResetSerialToWarrantyRepairRequestProduct extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        WarrantyRepairRequestProduct::query()->update(['serial_id' => null]);
        WarrantyRepairHandleRequestProduct::query()->update(['serial_id' => null]);
        WrServiceQuotationProduct::query()->update(['serial_id' => null]);
        WrServiceQuotationExtendProduct::query()->update(['serial_id' => null]);
        // WrServiceContractExtendProduct::query()->update(['serial_id' => null]);
        // WrServiceContractProduct::query()->update(['serial_id' => null]);
        // WrAssignTaskProduct::query()->update(['serial_id' => null]);
        // WrAssignTaskExtendProduct::query()->update(['serial_id' => null]);
        // WrImportResultProduct::query()->update(['serial_id' => null]);
    }
}
