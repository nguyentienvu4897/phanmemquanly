<?php

namespace App\Model\Warehouse;

use App\Model\Order\BuyContractProductDetail2;
use App\Model\Order\InlandBuyContractProductDetail;
use App\Model\Order\InlandOrderRequest;
use Illuminate\Database\Eloquent\Model;

class ProductImportDetail extends Model
{
    public function product () {
        return $this->belongsTo('App\Product', 'product_id','id');
    }

    public function product_import_request_detail () {
        return $this->belongsTo(ProductImportRequestDetail::class, 'product_import_request_detail_id', 'id');
    }

    public function lot () {
        return $this->belongsTo('App\Model\Warehouse\WarehouseImportLot', 'lot_id','id');
    }

    public function parent () {
        return $this->belongsTo('App\Model\Warehouse\ProductImport', 'parent_id','id');
    }

    public function order_detail () {
        return $this->belongsTo('App\Model\Warehouse\OrderImportRequestProductDetail', 'order_import_detail_id','id');
    }

    public function inland_notify_detail () {
        return $this->belongsTo('App\Model\Order\InlandProductArrivedNotifyProductDetail', 'inland_notify_detail_id','id');
    }

    public function rule_inland_notify_detail () {
        return $this->belongsTo('App\Model\Order\RuleInlandProductArrivedNotifyProductDetail', 'rule_inland_notify_detail_id','id');
    }

    public function contract_detail() {
        return $this->belongsTo(BuyContractProductDetail2::class, 'contract_detail2_id', 'id');
    }

    public function inland_order_request () {
        return $this->belongsTo(InlandOrderRequest::class, 'inland_order_request_id', 'id');
    }

    public function inland_contract_detail () {
        return $this->belongsTo(InlandBuyContractProductDetail::class, 'inland_contract_detail_id', 'id');
    }

    public function getTotalExchangedPriceAttribute() {
        return $this->supplier_price * $this->qty * $this->parent->exchange_rate;
    }

    public function customers() {
        return $this->hasMany(ProductImportDetailCustomer::class, 'parent_id', 'id');
    }

    public function acc_warehouses () {
        return $this->hasMany(ProductImportDetailAccounting::class, 'product_import_detail_id', 'id');
    }
}
