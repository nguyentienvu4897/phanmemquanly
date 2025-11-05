<?php

use Illuminate\Database\Seeder;
use App\Model\Order\InlandBuyContractProductDetail;
use App\Model\Order\InlandOrderRequestProductBuyer;
use App\Model\Order\ProductArrivedNotifyProduct;
use App\Model\Order\ProductArrivedNotifyProductDetail;
use Illuminate\Support\Facades\DB;

class SynchInlandContractRequestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::beginTransaction();
        try {
            // Synch contract
            // Get contract product detail
            $productdetail = InlandBuyContractProductDetail::all();
            foreach ($productdetail as $key => $detail) {
                $productDetail = [];
                $contractProduct = $detail->contract_product;
                $productId = $contractProduct->product_id;
                $buyerGroup = InlandOrderRequestProductBuyer::where('buyer_group_id', $detail->buyer_group_id)
                    ->with(['product' =>function ($q) {
                        $q->with('product_detail');
                    }])
                    ->whereHas('product', function ($q) use ($productId) {
                        $q->where('product_id', $productId);
                    })
                    ->get();
                foreach ($buyerGroup as $group) {
                    $groupDetail = object_get($group, 'product.product_detail');
                    foreach ($groupDetail as $g_detail) {
                        $productDetail[] = [
                            'contract_product_id' => $contractProduct->id,
                            'buyer_group_id' => $group->buyer_group_id,
                            'qty' => $g_detail->qty,
                            'customer_code' => $g_detail->customer->code,
                            'customer_name' => $g_detail->customer_name,
                            'date_needed' => $g_detail->date_needed,
                            'request_note' => $g_detail->note,
                            'inland_order_request_product_detail_id' => $g_detail->id,
                            'customer_id' => $g_detail->customer_id,
                        ];
                    }
                }
                // Detail inland_buy_contract_product_details
                InlandBuyContractProductDetail::where('contract_product_id', $contractProduct->id)
                    ->where('buyer_group_id', $detail->buyer_group_id)
                    ->delete();
                InlandBuyContractProductDetail::insert($productDetail);
            }
            $productArrivedDetail = [];
            // Get product detail arrvied
            $product_arrived = ProductArrivedNotifyProduct::all();
            foreach ($product_arrived as $product) {
                $inlandContractDetail = InlandBuyContractProductDetail::where('contract_product_id', $product->inland_buy_contract_product_id)->get();
                foreach ($inlandContractDetail as $contractDetail) {
                    $productArrivedDetail[] = [
                        'product_arrived_notify_product_id' => $product->id,
                        'product_arrived_notify_id' => $product->product_arrived_notify_id,
                        'inland_buy_contract_detail_id' => $contractDetail->id,
                        'qty' => $contractDetail->qty,
                        'qty_arrvied' => $contractDetail->qty,
                        'customer_code' => $contractDetail->customer_code,
                        'customer_name' => $contractDetail->customer_name,
                        'date_needed' => $contractDetail->date_needed,
                        'request_note' => $contractDetail->request_note,
                        'customer_id' => $contractDetail->customer_id,
                        'status' => 0
                    ];
                }
                ProductArrivedNotifyProductDetail::where('product_arrived_notify_product_id', $product->id)->delete();
            }
            ProductArrivedNotifyProductDetail::insert($productArrivedDetail);
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }
}
