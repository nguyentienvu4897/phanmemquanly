<?php

namespace App\Model\Warehouse;

use App\Model\Order\BuyContractProductDetail2;
use App\Model\Order\FirmWarrantyRequests\FirmWarrantyRequest;
use App\Model\Order\InlandBuyContractNewProductDetail;
use App\Model\Order\InlandBuyContractProductDetail;
use App\Model\Order\InlandOrderRequest;
use App\Model\Order\InlandOrderRequestNew;
use App\Model\Order\InvoiceProductDetail2;
use App\Model\Order\OrderRequest2;
use App\Model\Sale\Customer;
use Illuminate\Database\Eloquent\Model;
use Tymon\JWTAuth\Claims\Custom;

class ProductImportDetailCustomer extends Model
{
    public function customer () {
        return $this->belongsTo(Customer::class, 'customer_id','id');
    }

    public function parent () {
        return $this->belongsTo(ProductImportDetail::class, 'parent_id','id');
    }

    public function order_detail () {
        return $this->belongsTo('App\Model\Warehouse\OrderImportRequestProductDetail', 'order_import_detail_id','id');
    }

    public function invoice_detail() {
        return $this->belongsTo(InvoiceProductDetail2::class, 'invoice_detail2_id', 'id');
    }

    public function contract_detail() {
        return $this->belongsTo(BuyContractProductDetail2::class, 'contract_detail2_id', 'id');
    }

    public function order_request() {
        return $this->belongsTo(OrderRequest2::class, 'order_request2_id', 'id');
    }

    public function inland_contract_detail_new () {
        return $this->belongsTo(InlandBuyContractNewProductDetail::class, 'inland_buy_contract_new_detail_id', 'id');
    }

    public function inland_order_request_new() {
        return $this->belongsTo(InlandOrderRequestNew::class, 'inland_order_request_new_id', 'id');
    }

    public function inland_order_request () {
        return $this->belongsTo(InlandOrderRequest::class, 'inland_order_request_id', 'id');
    }

    public function inland_contract_detail () {
        return $this->belongsTo(InlandBuyContractProductDetail::class, 'inland_contract_detail_id', 'id');
    }

    public function firm_warranty_request () {
        return $this->belongsTo(FirmWarrantyRequest::class, 'firm_warranty_request_id', 'id');
    }

}
