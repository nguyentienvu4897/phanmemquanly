<?php

use App\Model\Customers\WrServiceContract;
use App\Model\Customers\WrServiceContractCost;
use App\Model\Customers\WrServiceQuotation;
use App\Model\Customers\WrServiceQuotationCost;
use Illuminate\Database\Seeder;

class UpdateCostInWrServiceQuotationsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //quotations
        $quotation_ids = WrServiceQuotation::where(['parent_id'=>null, 'warranty_repair_request_id'=>null, 'warranty_repair_handle_request_id'=>null])
                                                    ->pluck('id')->toArray();
        $wr_service_quotation_ids = WrServiceQuotationCost::pluck('wr_service_quotation_id')->toArray();
        $arr_quotations = array_diff($quotation_ids, $wr_service_quotation_ids);
        foreach ($arr_quotations as $key => $item) {
            for ($i=1; $i <= 5; $i++) {
                $cost = new WrServiceQuotationCost();
                $cost->wr_service_quotation_id = $item;
                $cost->cost_id = $i;
                $cost->price = 0;
                $cost->warranty_price = 0;
                $cost->free_price = 0;
                $cost->not_free_price = 0;
                $cost->total_price = 0;
                $cost->note = null;
                $cost->save();
            }
        }

        //contracts
        $contract_ids = WrServiceContract::where(['wr_information_id'=>null, 'warranty_repair_request_id'=>null, 'warranty_repair_handle_request_id'=>null])
                                                    ->pluck('id')->toArray();
        $wr_service_contract_ids = WrServiceContractCost::pluck('wr_service_contract_id')->toArray();
        $arr_contracts = array_diff($contract_ids, $wr_service_contract_ids);
        foreach ($arr_contracts as $key => $item) {
            for ($i=1; $i <= 5; $i++) {
                $cost = new WrServiceContractCost();
                $cost->wr_service_contract_id = $item;
                $cost->cost_id = $i;
                $cost->price = 0;
                $cost->warranty_price = 0;
                $cost->free_price = 0;
                $cost->not_free_price = 0;
                $cost->repair_price = 0;
                $cost->total_price = 0;
                $cost->repair_price_extra = 0;
                $cost->discount_value_repair = 0;
                $cost->repair_price_before_vat = 0;
                $cost->repair_price_annex = 0;
                $cost->note = null;
                $cost->save();
            }
        }
    }
}
