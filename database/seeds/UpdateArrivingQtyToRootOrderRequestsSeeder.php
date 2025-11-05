<?php

use App\Model\Order\BuyContractProductDetail2;
use App\Model\Order\InlandOrderRequestNewProduct;
use App\Model\Order\InlandOrderRequestNewProductDetail;
use App\Model\Order\InlandPurchaseInvoice;
use App\Model\Order\InlandPurchaseInvoiceProductDeliveryCustomer;
use App\Model\Order\InvoiceProductDetail2;
use App\Model\Order\OrderRequestProduct2;
use App\Model\Order\OrderRequestProductDetail2;
use App\Model\Order\PurchaseInvoice;
use App\Model\Order\PurchaseInvoiceProductDeliveryCustomer;
use App\Model\Warehouse\ProductImport;
use App\Model\Warehouse\ProductImportDetailCustomer;
use Illuminate\Database\Seeder;

class UpdateArrivingQtyToRootOrderRequestsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // PI nhập khẩu
        $purchase_invoice_ids = PurchaseInvoice::where('status', PurchaseInvoice::DA_DUYET)->pluck('id')->toArray();
        $purchase_invoice_product_delivery_customers = PurchaseInvoiceProductDeliveryCustomer::query()->whereIn('purchase_invoice_id', $purchase_invoice_ids)->get();
        foreach ($purchase_invoice_product_delivery_customers as $customer) {
            if ($customer->order_request_detail2_id && $customer->type == 1) {
                $order_request_detail2 = OrderRequestProductDetail2::query()->find($customer->order_request_detail2_id);
                $order_request_detail2->arriving_qty = $customer->qty;
                $order_request_detail2->save();

                $root_order_request_detail = $order_request_detail2->root_detail;
                $root_order_request_detail->arriving_qty = $customer->qty;
                $root_order_request_detail->save();
            }
            elseif ($customer->type == 2) {
                $order_request_product = OrderRequestProduct2::query()->where('parent_id', $customer->order_request2_id)
                ->where('product_id', $customer->product_id)->first();

                if ($order_request_product) {
                    $order_request_product->arriving_qty -= $customer->qty;
                    $order_request_product->save();
                    $root_order_request_product = $order_request_product->root_order_request_product;
                    if ($root_order_request_product) {
                        $root_order_request_product->arriving_qty -= $customer->qty;
                        $root_order_request_product->save();
                    }
                }
            }
        }

        // nhập tồn vào hợp đồng
        $buy_contract_product_detail2s = BuyContractProductDetail2::query()->from('buy_contract_product_detail2 as bcpd2')
        ->select(['bcpd2.*'])
        ->leftJoin('buy_contract2 as bc', 'bc.id', '=', 'bcpd2.buy_contract2_id')
        ->where('bc.status', 1)
        ->where('bcpd2.type', 1)->get();
        foreach ($buy_contract_product_detail2s as $detail) {
            $purchase_invoice_customer = PurchaseInvoiceProductDeliveryCustomer::where('id', $detail->purchase_invoice_customer_id)->first();
            if ($purchase_invoice_customer->type != $detail->type) {
                // cập nhật arriving về yêu cầu
                if ($detail->order_request_detail2_id) {
                    $order_request_detail2 = OrderRequestProductDetail2::query()->find($detail->order_request_detail2_id);
                    $order_request_detail2->arriving_qty = $detail->qty;
                    $order_request_detail2->save();

                    $root_order_request_detail = $order_request_detail2->root_detail;
                    $root_order_request_detail->arriving_qty = $detail->qty;
                    $root_order_request_detail->save();
                }

                // tìm bản ghi tồn kho của hợp đồng
                $buy_contract2_customer = BuyContractProductDetail2::query()
                ->where('type', 2)
                ->where('product_id', $detail->product_id)
                ->where('buy_contract2_id', $detail->buy_contract2_id)
                ->first();

                // trừ arriving của tồn kho ở yêu cầu
                $order_request_product = OrderRequestProduct2::query()->where('parent_id', $buy_contract2_customer->order_request2_id)
                ->where('product_id', $buy_contract2_customer->product_id)->first();

                if ($order_request_product) {
                    $order_request_product->arriving_qty -= $detail->qty;
                    $order_request_product->save();
                    $root_order_request_product = $order_request_product->root_order_request_product;
                    if ($root_order_request_product) {
                        $root_order_request_product->arriving_qty -= $detail->qty;
                        $root_order_request_product->save();
                    }
                }


            }
            $detail->save();
        }

        // nhập tồn invoice
        $invoice_product_detail2 = InvoiceProductDetail2::query()->where('type', 1)->get();
        foreach ($invoice_product_detail2 as $invoice_product_detail) {
            $buy_contract_detail2 = BuyContractProductDetail2::query()->find($invoice_product_detail->buy_contract_detail2_id);
            if ($buy_contract_detail2->type != $invoice_product_detail->type || !$invoice_product_detail->buy_contract_detail2_id) {
                // cập nhật SL đang về yêu cầu
                $order_request_detail2 = OrderRequestProductDetail2::query()->find($detail->order_request_detail2_id);
                if ($order_request_detail2) {
                    $order_request_detail2->arriving_qty = $detail->qty;
                    $order_request_detail2->save();
                    $root_order_request_detail = $order_request_detail2->root_detail;
                    $root_order_request_detail->arriving_qty = $detail->qty;
                    $root_order_request_detail->save();
                }

                $invoice2_customer = InvoiceProductDetail2::query()
                ->where('type', 2)
                ->where('product_id', $invoice_product_detail->product_id)
                ->where('invoice2_id', $invoice_product_detail->invoice2_id)
                ->first();

                $order_request_product = OrderRequestProduct2::query()->where('parent_id', $invoice2_customer->order_request2_id)
                ->where('product_id', $invoice_product_detail->product_id)->first();

                if ($order_request_product) {
                    $order_request_product->arriving_qty -= $detail->qty;
                    $order_request_product->save();
                    $root_order_request_product = $order_request_product->root_order_request_product;
                    if ($root_order_request_product) {
                        $root_order_request_product->arriving_qty -= $detail->qty;
                        $root_order_request_product->save();
                    }
                }
            }
        }


        $product_import_ids = ProductImport::where('status', 1)->where('type', ProductImport::MUA_HANG_NUOC_NGOAI_MOI)->pluck('id')->toArray();
        $product_import_detail_customers = ProductImportDetailCustomer::where('type', 1)->whereIn('product_import_id', $product_import_ids)->get();
        foreach ($product_import_detail_customers as $customer) {
            if ($customer->order_request2_id) {
                $order_request_product2_ids = OrderRequestProduct2::where('parent_id', $customer->order_request2_id)->where('product_id', $customer->parent->product_id)->pluck('id')->toArray();
                $order_request_product_detail2 = OrderRequestProductDetail2::whereIn('parent_id', $order_request_product2_ids)
                        ->where('order_request2_id', $customer->order_request2_id)
                        ->where('customer_id', $customer->customer_id)
                        ->first();
                $order_request_product_detail2->arrived_qty = $customer->qty;
                $order_request_product_detail2->arriving_qty -= $order_request_product_detail2->arrived_qty;
                $order_request_product_detail2->save();

                $root_order_request_detail = $order_request_product_detail2->root_detail;
                $root_order_request_detail->arrived_qty = $order_request_product_detail2->arrived_qty;
                $root_order_request_detail->arriving_qty -= $root_order_request_detail->arrived_qty;
                $root_order_request_detail->save();
            }
        }

        // PI trong nước
        $purchase_invoice_ids = InlandPurchaseInvoice::where('status', InlandPurchaseInvoice::DA_DUYET)->pluck('id')->toArray();
        $purchase_invoice_product_delivery_customers = InlandPurchaseInvoiceProductDeliveryCustomer::where('type', 1)->whereIn('inland_purchase_invoice_id', $purchase_invoice_ids)->get();
        foreach ($purchase_invoice_product_delivery_customers as $customer) {
            if ($customer->inland_order_request_new_detail_id && $customer->type == 1) {
                $order_request_detail2 = InlandOrderRequestNewProductDetail::query()->find($customer->inland_order_request_new_detail_id);
                $order_request_detail2->arriving_qty = $customer->qty;
                $order_request_detail2->save();

                $root_order_request_detail = $order_request_detail2->root_detail;
                $root_order_request_detail->arriving_qty = $customer->qty;
                $root_order_request_detail->save();
            } else if ($customer->type == 2) {
                $order_request_product = InlandOrderRequestNewProduct::query()->where('parent_id', $customer->inland_order_request_new_id)
                ->where('product_id', $customer->product_id)->first();

                if ($order_request_product) {
                    $order_request_product->arriving_qty -= $customer->qty;
                    $order_request_product->save();
                    $root_order_request_product = $order_request_product->root_order_request_product;
                    if ($root_order_request_product) {
                        $root_order_request_product->arriving_qty -= $customer->qty;
                        $root_order_request_product->save();
                    }
                }
            }
        }

        $product_import_ids = ProductImport::where('status', 1)->where('type', ProductImport::MUA_HANG_TRONG_NUOC_TU_DO)->pluck('id')->toArray();
        $product_import_detail_customers = ProductImportDetailCustomer::where('type', 1)->whereIn('product_import_id', $product_import_ids)->get();
        foreach ($product_import_detail_customers as $customer) {
            if ($customer->inland_order_request_new_id) {
                $inland_order_request_new_product_ids = InlandOrderRequestNewProduct::where('parent_id', $customer->inland_order_request_new_id)->where('product_id', $customer->parent->product_id)->pluck('id')->toArray();
                $inland_order_request_new_product_detail = InlandOrderRequestNewProductDetail::whereIn('parent_id', $inland_order_request_new_product_ids)
                        ->where('inland_order_request_new_id', $customer->inland_order_request_new_id)
                        ->where('customer_id', $customer->customer_id)
                        ->first();
                $inland_order_request_new_product_detail->arrived_qty = $customer->qty;
                $inland_order_request_new_product_detail->arriving_qty -= $inland_order_request_new_product_detail->arrived_qty;
                $inland_order_request_new_product_detail->save();

                $root_order_request_detail = $inland_order_request_new_product_detail->root_detail;
                $root_order_request_detail->arrived_qty = $inland_order_request_new_product_detail->arrived_qty;
                $root_order_request_detail->arriving_qty -= $root_order_request_detail->arrived_qty;
                $root_order_request_detail->save();
            }
        }
    }
}
