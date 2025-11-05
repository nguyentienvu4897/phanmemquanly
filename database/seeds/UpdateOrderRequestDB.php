<?php

use App\Model\Order\InlandOrderSummaryNewCustomerDetail;
use App\Model\Order\InlandOrderSummaryNewProduct;
use App\Model\Order\InlandOrderSummaryNewProductDetail;
use App\Model\Order\InlandPurchaseInvoiceProductDeliveryCustomer;
use App\Model\Order\OrderSummaryProduct2;
use App\Model\Order\OrderSummaryProductCustomerDetail2;
use App\Model\Order\OrderSummaryProductDetail2;
use App\Model\Order\PurchaseInvoiceProductDeliveryCustomer;
use Illuminate\Database\Seeder;

class UpdateOrderRequestDB extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // $data = InlandOrderSummaryNewProductDetail::query()->get();
        // foreach ($data as $item) {
        //     $customers = $item->customers;
        //     foreach ($customers as $customer) {
        //         $customer->parent_id = $item->parent_id;
        //         $customer->save();
        //     }
        // }

        // // lưu lại tồn kho vào bảng inland order summary new customer detail
        // $data_insert = [];
        // InlandOrderSummaryNewCustomerDetail::query()->where('type', 2)->delete();
        // $data = InlandOrderSummaryNewProduct::query()->with(['old_details'])->get();
        // foreach ($data as $item) {
        //     if ($item->order_company_qty > 0) {
        //         $details = $item->old_details;
        //         $insert_item = [
        //             'parent_id' => $item->id,
        //             'summary_id' => $item->parent_id,
        //             'inland_order_request_new_id' => $details[0]->inland_order_request_new_id,
        //             'qty' => $item->order_company_qty,
        //             'adjusted_qty' => $item->addition,
        //             'type' => 2
        //         ];
        //         array_push($data_insert, $insert_item);
        //     }
        // }
        // DB::table('inland_order_summary_new_customer_details')->insert($data_insert);

        // // update DB inland_purchase_invoice_product_delivery_customers
        // InlandPurchaseInvoiceProductDeliveryCustomer::query()->where('type_order_company', 1)->update([
        //     'type' => 2
        // ]);


        // // chạy lại dữ liệu cho luồng nhập khẩu
        // $data = OrderSummaryProductDetail2::query()->get();
        // foreach ($data as $item) {
        //     $customers = $item->customers;
        //     foreach ($customers as $customer) {
        //         $customer->parent_id = $item->parent_id;
        //         $customer->save();
        //     }
        // }
        // // lưu lại tồn kho vào bảng inland order summary new customer detail
        // $data_insert = [];
        // OrderSummaryProductCustomerDetail2::query()->where('type', 2)->delete();
        // $data = OrderSummaryProduct2::query()->with(['old_details'])->get();
        // foreach ($data as $item) {
        //     if ($item->order_company_qty > 0) {
        //         $details = $item->old_details;
        //         $insert_item = [
        //             'parent_id' => $item->id,
        //             'summary_id' => $item->parent_id,
        //             'order_request2_id' => $details[0]->order_request2_id,
        //             'qty' => $item->order_company_qty,
        //             'adjusted_qty' => $item->addition,
        //             'type' => 2
        //         ];
        //         array_push($data_insert, $insert_item);
        //     }
        // }
        // DB::table('order_summary_product_customer_detail2')->insert($data_insert);

        // // update DB PurchaseInvoiceProductDeliveryCustomer
        // PurchaseInvoiceProductDeliveryCustomer::query()->where('type_order_company', 1)->update([
        //     'type' => 2
        // ]);

        // TH đặt tồn kho thêm ở bước tạo PO
        //  viết seed cập nhập trường addtion có dữ liệu, order_company_qty không có dữ liêu
        // xóa dữ liệu trường order_company_qty khi

        $data = OrderSummaryProduct2::query()->get();
        foreach ($data as $item) {
            if ($item->order_company_qty > 0) {
                $item->order_company_qty = 0;
                $item->addition = 0;
                $item->save();
            }
        }

        $data = InlandOrderSummaryNewProduct::query()->get();
        foreach ($data as $item) {
            if ($item->order_company_qty > 0) {
                $item->order_company_qty = 0;
                $item->addition = 0;
                $item->save();
            }
        }


    }
}
