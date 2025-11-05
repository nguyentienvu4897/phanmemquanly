<?php

use App\Model\Customers\WarrantyRepairHandleRequest;
use App\Model\Customers\WarrantyRepairRequest;
use App\Model\Customers\WrServiceContract;
use App\Model\Customers\WrServiceQuotation;
use App\Model\Sale\Customer;
use Illuminate\Database\Seeder;

class UpdateColumnCustomerTypeToWarrantyRepair extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $warranty_repair_requests = WarrantyRepairRequest::all();
        foreach ($warranty_repair_requests as $key => $query) {
            $customer_type = Customer::where('id', $query->customer_id)->first('customer_type');
            $query->customer_type = $customer_type->customer_type;
            $query->save();
        }

        $warranty_repair_handle_requests = WarrantyRepairHandleRequest::all();
        foreach ($warranty_repair_handle_requests as $key => $query) {
            $customer_type = Customer::where('id', $query->customer_id)->first('customer_type');
            $query->customer_type = $customer_type->customer_type;
            $query->save();
        }

        $wr_service_quotations = WrServiceQuotation::all();
        foreach ($wr_service_quotations as $key => $query) {
            $customer_type = Customer::where('id', $query->customer_id)->first('customer_type');
            $query->customer_type = $customer_type->customer_type;
            $query->save();
        }

        $wr_service_contracts = WrServiceContract::all();
        foreach ($wr_service_contracts as $key => $query) {
            $customer_type = Customer::where('id', $query->customer_id)->first('customer_type');
            $query->customer_type = $customer_type->customer_type;
            $query->save();
        }
    }
}
