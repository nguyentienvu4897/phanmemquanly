<?php

use App\Contract;
use App\Model\Sale\ContractProduct;
use App\Model\Sale\ServiceContract;
use App\Model\Sale\ServiceContractItemProduct;
use App\Model\Warehouse\BorrowSellRequestProduct;
use App\Model\Warehouse\ProductExportRequestDetail;
use Illuminate\Database\Seeder;

class UpdateReturnQtyContract extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $productExportRequestDetails = ProductExportRequestDetail::query()->whereHas('parent', function ($sql) {
            $sql->where('type', 1)->whereIn('status', [5,12,13]);
        })->get();
        $contract_products = [];
        $service_contract_products = [];
        foreach ($productExportRequestDetails as $productExportRequestDetail) {
            if ($productExportRequestDetail->parent->contract_id) {
                $key = $productExportRequestDetail->parent->contract_id.'-'.Contract::class.'-'.$productExportRequestDetail->product_id;
                if (isset($contract_products[$key])) {
                    $contract_products[$key]['returned_qty'] += $productExportRequestDetail->returned_qty;
                } else {
                    $contract_products[$key]['returned_qty'] = $productExportRequestDetail->returned_qty;
                    $contract_products[$key]['contract_id'] = $productExportRequestDetail->parent->contract_id;
                    $contract_products[$key]['product_id'] = $productExportRequestDetail->product_id;
                }
            } else if ($productExportRequestDetail->parent->service_contract_id) {
                $key = $productExportRequestDetail->parent->service_contract_id.'-'.ServiceContract::class.'-'.$productExportRequestDetail->product_id;
                if (isset($service_contract_products[$key])) {
                    $service_contract_products[$key]['returned_qty'] += $productExportRequestDetail->returned_qty;
                } else {
                    $service_contract_products[$key]['returned_qty'] = $productExportRequestDetail->returned_qty;
                    $service_contract_products[$key]['service_contract_id'] = $productExportRequestDetail->parent->service_contract_id;
                    $service_contract_products[$key]['product_id'] = $productExportRequestDetail->product_id;
                }
            }  else {
                break;
            }
        }

        // phieu xuat ban hang muon
        $borrow_sell_request_products = BorrowSellRequestProduct::query()->whereHas('parent', function ($sql) {
            $sql->whereIn('status', [1,12,13]);
        })->get();

        foreach ($borrow_sell_request_products as $borrow_sell_request_product) {
            if ($borrow_sell_request_product->parent->contractable_type == Contract::class) {
                $key = $borrow_sell_request_product->parent->contractable_id.'-'.Contract::class.'-'.$borrow_sell_request_product->product_id;
                if (isset($contract_products[$key])) {
                    $contract_products[$key]['returned_qty'] += $borrow_sell_request_product->returned_qty;
                } else {
                    $contract_products[$key]['returned_qty'] = $borrow_sell_request_product->returned_qty;
                    $contract_products[$key]['contract_id'] = $borrow_sell_request_product->parent->contractable_id;
                    $contract_products[$key]['product_id'] = $borrow_sell_request_product->product_id;
                }
            } else if ($borrow_sell_request_product->parent->contractable_type == ServiceContract::class) {
                $key = $borrow_sell_request_product->parent->contractable_id.'-'.ServiceContract::class.'-'.$borrow_sell_request_product->product_id;
                if (isset($service_contract_products[$key])) {
                    $service_contract_products[$key]['returned_qty'] += $borrow_sell_request_product->returned_qty;
                } else {
                    $service_contract_products[$key]['returned_qty'] = $borrow_sell_request_product->returned_qty;
                    $service_contract_products[$key]['service_contract_id'] = $borrow_sell_request_product->parent->contractable_id;
                    $service_contract_products[$key]['product_id'] = $borrow_sell_request_product->product_id;
                }
            }  else {
                break;
            }
        }

        foreach ($contract_products as $contract_product) {
            ContractProduct::query()->where([
                ['contract_id', $contract_product['contract_id']],
                ['product_id', $contract_product['product_id']]
            ])->update(['returned_qty' => $contract_product['returned_qty']]);
        }

        foreach ($service_contract_products as $service_contract_product) {
            ServiceContractItemProduct::query()->where([
                ['service_contract_id', $service_contract_product['service_contract_id']],
                ['product_id', $service_contract_product['product_id']]
            ])->update(['returned_qty' => $service_contract_product['returned_qty']]);
        }

    }
}
