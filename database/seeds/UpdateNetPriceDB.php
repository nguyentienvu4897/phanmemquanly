<?php

use App\Model\Sale\ContractProduct;
use App\Model\Sale\ContractPromotion;
use App\Model\Sale\ServiceContractItemProduct;
use App\Model\Warehouse\BorrowSellRequestProduct;
use App\Model\Warehouse\ProductExportRequest;
use App\Model\Warehouse\ProductExportRequestDetail;
use Illuminate\Database\Seeder;

class UpdateNetPriceDB extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $contract_products = ContractProduct::query()->get();

        foreach ($contract_products as $contract_product) {
            if ($contract_product->adjusted_price && !$contract_product->allocated_price) {
                $contract_product->allocated_price = $contract_product->adjusted_price;
            }
            $contract_product->net_price = $contract_product->price - ($contract_product->price * $contract_product->sale_max_percent / 100);
            $contract_product->liquidation_net_price = $contract_product->price - ($contract_product->price * $contract_product->liquidation_sale_max_percent / 100);
            $contract_product->save();
        }

        $service_contract_products = ServiceContractItemProduct::query()->get();

        foreach ($service_contract_products as $service_contract_product) {
            $service_contract_product->net_price = $service_contract_product->price - ($service_contract_product->price * $service_contract_product->sale_max_percent / 100);
            $service_contract_product->save();
        }

        $contract_promotions = ContractPromotion::query()->get();
        foreach ($contract_promotions as $contract_promotion) {
            $contract_promotion->net_price = $contract_promotion->price - ($contract_promotion->price * $contract_promotion->sale_max_percent / 100);
            $contract_promotion->save();
        }


        $product_export_request_details = ProductExportRequestDetail::query()->with(['parent'])
            ->whereHas('parent', function ($sql) {
            $sql->whereIn('type', [
                ProductExportRequest::XUAT_HANG_THUONG,
                ProductExportRequest::XUAT_HANG_KM,
                ProductExportRequest::XUAT_BAN_DICH_VU,
                ProductExportRequest::XUAT_BAN_DU_AN
            ])->where('status', 5);
        })->get();

        foreach ($product_export_request_details as $product_export_request_detail) {
            if ($product_export_request_detail->parent->type == ProductExportRequest::XUAT_BAN_DICH_VU) {
                $service_contract_product = ServiceContractItemProduct::query()->where('product_id', $product_export_request_detail->product_id)
                    ->where('service_contract_id', $product_export_request_detail->parent->service_contract_id)
                    ->first();
                $product_export_request_detail->net_price = $service_contract_product->net_price;

            } else if ($product_export_request_detail->parent->type == ProductExportRequest::XUAT_HANG_KM) {
                $contract_promotion = ContractPromotion::query()->where('product_id', $product_export_request_detail->product_id)
                    ->where('contract_id', $product_export_request_detail->parent->contract_id)
                    ->first();
                $product_export_request_detail->net_price = $contract_promotion->net_price ?? null;
            } else {
                $contract_product = ContractProduct::query()->where('product_id', $product_export_request_detail->product_id)
                    ->where('contract_id', $product_export_request_detail->parent->contract_id)
                    ->first();
                $product_export_request_detail->net_price = $contract_product->net_price ?? null;
                $product_export_request_detail->allocated_price = $contract_product->allocated_price ?? null;
            }
            $product_export_request_detail->save();
        }

        $borrow_sell_request_products = BorrowSellRequestProduct::query()->with(['objectable', 'parent', 'contract_promotion'])->get();
        foreach ($borrow_sell_request_products as $borrow_sell_request_product) {
            if ($borrow_sell_request_product->parent->type == 1) {
                $borrow_sell_request_product->net_price = $borrow_sell_request_product->objectable->net_price ?? 0;
                $borrow_sell_request_product->allocated_price = $borrow_sell_request_product->objectable->allocated_price ?? 0;
            } else {
                $borrow_sell_request_product->net_price = $borrow_sell_request_product->contract_promotion->net_price ?? 0;
            }
            $borrow_sell_request_product->save();

        }

    }
}
