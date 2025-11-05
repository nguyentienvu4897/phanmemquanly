<?php

namespace App\Services\RootOrderRequests;

use App\Helpers\NotificationHelper;
use App\Model\Order\AssignDepartmentBallot\AssignHistory;
use App\Model\Order\BuyContract2;
use App\Model\Order\InlandBuyContractNew;
use App\Model\Order\InlandOrderNotification2;
use App\Model\Order\InlandOrderNotificationNew;
use App\Model\Order\InlandOrderRequest2;
use App\Model\Order\InlandOrderRequestNew;
use App\Model\Order\InlandPurchaseInvoice;
use App\Model\Order\Invoice2;
use App\Model\Order\OrderNotification2;
use App\Model\Order\OrderRequest2;
use App\Model\Order\PurchaseInvoice;
use App\Model\Order\RootOrderRequest;
use App\Model\Order\RootOrderRequestProduct;
use App\Model\Order\RootOrderRequestProductDetail;
use App\Model\Product\Manufacture;
use App\Model\Product\ManufactureConfigEmployee;
use App\Model\Product\Unit;
use App\Model\Sale\Customer;
use App\Product;
use Illuminate\Support\Carbon;

class RootOrderRequestService {

    public function __construct()
    {

    }

    public function syncProductSplits($object, $p) {
        $request_product = RootOrderRequestProduct::query()->where('parent_id', $object->id)
                        ->where('product_id', $p['product_id'])
                        ->where('unit_id', $p['unit_id'])
                        ->first();
        if (!$request_product) {
            $product = Product::findOrFail($p['product_id']);
            $unit = Unit::findOrFail($p['unit_id']);
            $order_product = new RootOrderRequestProduct();
            $order_product->product_id = $p['product_id'];
            $order_product->product_name = $product->name;
            $order_product->model_name = $product->model->name;
            $order_product->model_id = $product->model_id;
            $order_product->manufacture_name = $product->manufacture->name;
            $order_product->manufacture_id = $product->manufacture_id;
            $order_product->origin_name = $product->origin->name;
            $order_product->origin_id = $product->origin_id;
            $order_product->all_barcodes = $product->all_barcodes;
            $order_product->unit_id = $unit->id;
            $order_product->unit_name = $unit->name;
            $order_product->code = $product->code;
            $order_product->price = Product::getPriceByUnitAndType($order_product->product_id, $order_product->unit_id, 1)->price;
            $order_product->parent_id = $object->id;
            $order_product->qty = 0;
            $order_product->adjusted_qty = 0;
            $order_product->request_qty = 0;
            $order_product->note = isset($p['note']) ? $p['note'] : '';
            $order_product->is_split = $p['is_split'] ?? 0;
            $order_product->comment = $p['comment'] ?? null;
            $order_product->type_order_request = $p['type_order_request'];
            $order_product->notification_orderable_id = $p['notification_orderable_id'];

            if ($p['type_order_request'] == 1) $order_product->notification_orderable_type = InlandOrderNotificationNew::class;
            if ($p['type_order_request'] == 3) $order_product->notification_orderable_type = InlandOrderNotificationNew::class;
            if ($p['type_order_request'] == 2) $order_product->notification_orderable_type = OrderNotification2::class;

            if ($p['type_order_request'] == 5) {
                if ($p['stock_entry_flowable_type'] == 'purchase_invoice') $order_product->stock_entry_flowable_type = PurchaseInvoice::class;
                if ($p['stock_entry_flowable_type'] == 'buy_contract2') $order_product->stock_entry_flowable_type = BuyContract2::class;
                if ($p['stock_entry_flowable_type'] == 'invoice2') $order_product->stock_entry_flowable_type = Invoice2::class;
                if ($p['stock_entry_flowable_type'] == 'inland_purchase_invoice') $order_product->stock_entry_flowable_type = InlandPurchaseInvoice::class;
                if ($p['stock_entry_flowable_type'] == 'inland_buy_contract_new') $order_product->stock_entry_flowable_type = InlandBuyContractNew::class;
                $order_product->stock_entry_flowable_id = $p['stock_entry_flowable_id'];
                $order_product->stock_entry_flowable_code = $p['stock_entry_flowable_code'];
            }

            $order_product->splited = $p['splited'] ?? null;
            $order_product->order_company_qty = $p['order_company_qty'] ?? 0;
            $order_product->order_company_request_qty = $p['order_company_request_qty'] ?? 0;
            $order_product->save();
            $qty = 0;
            $request_qty = 0;
            if (isset($p['details'])) {
                foreach ($p['details'] as $detail) {
                    $customer = Customer::findOrFail($detail['customer_id']);
                    $d = new RootOrderRequestProductDetail();
                    $d->customer_id = $detail['customer_id'];
                    $d->customer_name = $customer->fullname;
                    $d->qty = $detail['qty'];
                    $d->adjusted_qty = $detail['qty'];
                    $d->request_qty = $detail['request_qty'];
                    $d->allocated_qty = 0;
                    $d->date_needed = $detail['date_needed'];
                    $d->note = $detail['note'] ?? '';
                    $d->parent_id = $order_product->id;
                    $d->root_order_request_id = $object->id;
                    $d->comment = $detail['comment'] ?? '';
                    $d->save();
                    $qty += $d->qty;
                    $request_qty += $d->request_qty;
                }
            }

            $order_product->qty = $qty;
            $order_product->request_qty = $request_qty;
            $order_product->adjusted_qty = $qty;
            $order_product->save();
        } else {
            $request_product->comment = $p['comment'] ?? '';
            $request_product->is_split = $p['is_split'] ?? 0;
            $request_product->type_order_request = $p['type_order_request'];
            $request_product->notification_orderable_id = $p['notification_orderable_id'];

            if ($p['type_order_request'] == 1) $request_product->notification_orderable_type = InlandOrderNotificationNew::class;
            if ($p['type_order_request'] == 3) $request_product->notification_orderable_type = InlandOrderNotificationNew::class;
            if ($p['type_order_request'] == 2) $request_product->notification_orderable_type = OrderNotification2::class;
            if ($p['type_order_request'] == 5) {
                if ($p['stock_entry_flowable_type'] == 'purchase_invoice') $request_product->stock_entry_flowable_type = PurchaseInvoice::class;
                if ($p['stock_entry_flowable_type'] == 'buy_contract2') $request_product->stock_entry_flowable_type = BuyContract2::class;
                if ($p['stock_entry_flowable_type'] == 'invoice2') $request_product->stock_entry_flowable_type = Invoice2::class;
                if ($p['stock_entry_flowable_type'] == 'inland_purchase_invoice') $request_product->stock_entry_flowable_type = InlandPurchaseInvoice::class;
                if ($p['stock_entry_flowable_type'] == 'inland_buy_contract_new') $request_product->stock_entry_flowable_type = InlandBuyContractNew::class;
                $request_product->stock_entry_flowable_id = $p['stock_entry_flowable_id'];
                $request_product->stock_entry_flowable_code = $p['stock_entry_flowable_code'];
            }

            $request_product->splited = $p['splited'] ?? '';

            $request_qty = 0;
            $qty = 0;
            if (isset($p['details'])) {
                foreach ($p['details'] as $detail) {
                    $product_detail = RootOrderRequestProductDetail::query()
                        ->where('parent_id', $request_product->id)
                        ->where('customer_id', $detail['customer_id'])->first();
                    if ($product_detail) {
                        $product_detail->request_qty = $detail['request_qty'];
                        $product_detail->qty = $detail['qty'];
                        $product_detail->adjusted_qty = $detail['qty'];
                        $product_detail->comment = $detail['comment'] ?? '';
                        $product_detail->save();
                    } else {
                        $customer = Customer::findOrFail($detail['customer_id']);
                        $d = new RootOrderRequestProductDetail();
                        $d->customer_id = $detail['customer_id'];
                        $d->customer_name = $customer->fullname;
                        $d->request_qty = $detail['request_qty'];
                        $d->qty = $detail['qty'];
                        $d->adjusted_qty = $detail['qty'];
                        $d->allocated_qty = 0;
                        $d->date_needed = $detail['date_needed'];
                        $d->note = $detail['note'];
                        $d->parent_id = $request_product->id;
                        $d->root_order_request_id = $object->id;
                        $d->comment = $detail['comment'] ?? '';
                        $d->save();

                    }
                    $request_qty += $detail['request_qty'];
                    $qty += $detail['qty'];
                }
            }

            $request_product->request_qty = $request_qty;
            $request_product->qty = $qty;
            $request_product->order_company_qty = $p['order_company_qty'] ?? 0;
            $request_product->order_company_request_qty = $p['order_company_request_qty'] ?? 0;
            $request_product->save();
        }
    }

    public function generateInland($object, $inland_orders, $type) {
        foreach($inland_orders as $notification_orderable_id => $products) {
            $inland = new InlandOrderRequestNew();
            $inland->root_order_request_id = $object->id;
            $inland->department_approver_id = $object->department_approver_id;
            $inland->approver_id = $object->approver_id;
            $inland->inland_order_notification_new_id = $notification_orderable_id;
            $inland->brand_id = $object->brand_id;
            $inland->code = randomString(16);
            $inland->note = $object->note;
            $inland->department_approved_time = $object->department_approved_time;
            $inland->department_received_time = $object->department_received_time;
            $inland->received_time = $object->received_time;
            $inland->approved_time = $object->approved_time;
            $inland->status = InlandOrderRequestNew::DA_DUYET;
            $inland->type = $type;
            $inland->created_by = $object->created_by;
            $inland->updated_by = $object->updated_by;
            $inland->company_id = $object->company_id;
            $inland->department_id = $object->department_id;
            $inland->save();

            $inland->generateCode();

            $inland->syncProducts($products);
        }
    }

    public function generateForeign($object, $foreign_orders) {
        foreach($foreign_orders as $notification_orderable_id => $products) {
            $foreign = new OrderRequest2();
            $foreign->root_order_request_id = $object->id;
            $foreign->department_approver_id = $object->department_approver_id;
            $foreign->approver_id = $object->approver_id;
            $foreign->order_notification2_id = $notification_orderable_id;
            $foreign->brand_id = $object->brand_id;
            $foreign->code = randomString(16);
            $foreign->note = $object->note;
            $foreign->department_approved_time = $object->department_approved_time;
            $foreign->department_received_time = $object->department_received_time;
            $foreign->received_time = $object->received_time;
            $foreign->approved_time = $object->approved_time;
            $foreign->status = OrderRequest2::DA_DUYET;
            $foreign->created_by = $object->created_by;
            $foreign->updated_by = $object->updated_by;
            $foreign->company_id = $object->company_id;
            $foreign->department_id = $object->department_id;
            $foreign->save();

            $foreign->generateCode();

            $foreign->syncProducts($products);
        }
    }

    public function stockEntryForeign($object, $item) {
        $foreign = new OrderRequest2();
        $foreign->root_order_request_id = $object->id;
        $foreign->department_approver_id = $object->department_approver_id;
        $foreign->approver_id = $object->approver_id;
        $foreign->order_notification2_id = null;
        $foreign->type = OrderRequest2::NHAP_TON_KHO_DANG_VE;
        $foreign->stock_entry_flowable_type = $item['stock_entry_flowable_type'];
        $foreign->stock_entry_flowable_code = $item['stock_entry_flowable_code'];
        $foreign->stock_entry_flowable_id = $item['stock_entry_flowable_id'];
        $foreign->brand_id = $object->brand_id;
        $foreign->code = randomString(16);
        $foreign->note = $object->note;
        $foreign->department_approved_time = $object->department_approved_time;
        $foreign->department_received_time = $object->department_received_time;
        $foreign->received_time = $object->received_time;
        $foreign->approved_time = $object->approved_time;
        $foreign->status = OrderRequest2::DA_DUYET;
        $foreign->created_by = $object->created_by;
        $foreign->updated_by = $object->updated_by;
        $foreign->company_id = $object->company_id;
        $foreign->department_id = $object->department_id;
        $foreign->save();

        $foreign->generateCode();

        $foreign->syncProducts($item['products']);
    }

    public function stockEntryInland($object, $item) {
        $type = '';
        if ($item['stock_entry_flowable_type'] == InlandPurchaseInvoice::class) {
            $inland_pi = InlandPurchaseInvoice::query()->where('id', $item['stock_entry_flowable_id'])->first();
            $type = $inland_pi->type;
        } else if ($item['stock_entry_flowable_type'] == InlandBuyContractNew::class) {
            $inland_contract = InlandBuyContractNew::query()->where('id', $item['stock_entry_flowable_id'])->first();
            if ($inland_contract->type == InlandBuyContractNew::HOP_DONG_HANG || $inland_contract->type == InlandBuyContractNew::DON_HANG) {
                $type = 2;
            } else {
                $type = 1;
            }
        }
        if (!$type) {
            dd('Có lỗi xảy ra!');
        }
        $inland = new InlandOrderRequestNew();
        $inland->root_order_request_id = $object->id;
        $inland->department_approver_id = $object->department_approver_id;
        $inland->approver_id = $object->approver_id;
        $inland->inland_order_notification_new_id = null;
        $inland->type = $type;
        $inland->stock_entry_flowable_type = $item['stock_entry_flowable_type'];
        $inland->stock_entry_flowable_code = $item['stock_entry_flowable_code'];
        $inland->stock_entry_flowable_id = $item['stock_entry_flowable_id'];
        $inland->brand_id = $object->brand_id;
        $inland->code = randomString(16);
        $inland->note = $object->note;
        $inland->department_approved_time = $object->department_approved_time;
        $inland->department_received_time = $object->department_received_time;
        $inland->received_time = $object->received_time;
        $inland->approved_time = $object->approved_time;
        $inland->status = InlandOrderRequestNew::DA_DUYET;
        $inland->created_by = $object->created_by;
        $inland->updated_by = $object->updated_by;
        $inland->company_id = $object->company_id;
        $inland->department_id = $object->department_id;
        $inland->type_order_import = 2;
        $inland->save();

        $inland->generateCode();

        $inland->syncProducts($item['products']);
    }

    public function switchApprove($object, $switch_approves) {
        foreach ($switch_approves as $key_switch => $products) {
            $parts = explode('-', $key_switch);
            $brand_id = $parts[0];
            $manufacture_id = $parts[1];
            $new_object = new RootOrderRequest();
            // $new_object->approver_id = $manufactureConfigEmployee->deputy_id;
            $new_object->brand_id = $brand_id;
            $new_object->code = randomString(16);
            $new_object->status = RootOrderRequest::CHO_DUYET;
            $new_object->note = $object->note;
            $new_object->send_company_id = $object->send_company_id;
            $new_object->manufacture_id = $manufacture_id;
            $new_object->department_received_time = $object->department_received_time;
            $new_object->department_approver_comment = $object->department_approver_comment;
            $new_object->department_approver_id = $object->department_approver_id;
            $new_object->department_approved_time = $object->department_approved_time;
            $new_object->received_time = Carbon::now();
            $new_object->parent_id = $object->id;
            $new_object->created_by = $object->created_by;
            $new_object->updated_by = $object->department_approver_id;
            $new_object->company_id = $object->company_id;
            $new_object->department_id = $object->department_id;
            $new_object->save();

            $new_object->generateCode();

            foreach ($products as $p) {
                $product = Product::findOrFail($p['product_id']);
                $unit = Unit::findOrFail($p['unit_id']);
                $order_product = new RootOrderRequestProduct();
                $order_product->product_id = $p['product_id'];
                $order_product->product_name = $product->name;
                $order_product->model_name = $product->model->name;
                $order_product->model_id = $product->model_id;
                $order_product->manufacture_name = $product->manufacture->name;
                $order_product->manufacture_id = $product->manufacture_id;
                $order_product->origin_name = $product->origin->name;
                $order_product->origin_id = $product->origin_id;
                $order_product->all_barcodes = $product->all_barcodes;
                $order_product->unit_id = $unit->id;
                $order_product->unit_name = $unit->name;
                $order_product->code = $product->code;
                $order_product->price = Product::getPriceByUnitAndType($order_product->product_id, $order_product->unit_id, 1)->price;
                $order_product->parent_id = $new_object->id;
                $order_product->request_qty = 0;
                $order_product->qty = 0;
                $order_product->adjusted_qty = 0;
                $order_product->note = isset($p['note']) ? $p['note'] : '';
                $order_product->is_root = 1;
                $order_product->order_company_request_qty = $p['order_company_request_qty'] ?? 0;
                $order_product->root_order_company_request_qty = $p['order_company_request_qty'] ?? 0;
                $order_product->save();
                $request_qty = 0;
                $qty = 0;
                if (isset($p['details'])) {
                    foreach ($p['details'] as $detail) {
                        $customer = Customer::findOrFail($detail['customer_id']);
                        $d = new RootOrderRequestProductDetail();
                        $d->customer_id = $detail['customer_id'];
                        $d->customer_name = $customer->fullname;
                        $d->customer_code = $customer->code;
                        $d->request_qty = $detail['request_qty'];
                        $d->qty = $detail['qty'];
                        $d->adjusted_qty = $detail['qty'];
                        $d->allocated_qty = 0;
                        $d->date_needed = $detail['date_needed'];
                        $d->note = $detail['note'] ?? '';
                        $d->parent_id = $order_product->id;
                        $d->root_order_request_id = $new_object;
                        $d->root_request_qty = $detail['request_qty'];
                        $d->save();
                        $request_qty += $d->request_qty;
                        $qty += $d->qty;

                    }
                }

                $order_product->qty = $qty;
                $order_product->request_qty = $request_qty;
                $order_product->root_request_qty = $request_qty;
                $order_product->save();

                // lưu id phiếu yc mới sinh về phiếu cha của nó
                $p->root_order_request_switch_id = $new_object->id;
                $p->save();
            }

            $assign_history = AssignHistory::where([
                'company_id' => $new_object->send_company_id,
                'brand_id' => $new_object->brand_id,
                'manufactures_id'=> $new_object->manufacture_id
                ])->whereNull('employee_date_to')->orderBy('created_at', 'desc')->first();
            $url = route("rootOrderRequest.show", $new_object->id, false);
            $employee_create = $new_object->employee_create->info->fullname;
            $content = "Bạn có một yêu cầu đặt hàng cần duyệt từ " . $employee_create;
            NotificationHelper::sendNotify($assign_history->buy_employee_id, $url, $content, $new_object->employee_create->id);

        }
    }




}
