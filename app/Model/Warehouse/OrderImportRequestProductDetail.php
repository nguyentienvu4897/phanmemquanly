<?php

namespace App\Model\Warehouse;

use App\Model\Order\OrderRequestProductDetail2;
use App\Model\Sale\Customer;
use Illuminate\Database\Eloquent\Model;

class OrderImportRequestProductDetail extends Model
{

    public function customer(){
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }

    public function contract_detail() {
        return $this->belongsTo( 'App\Model\Order\BuyContractProductDetail2', 'contract_detail2_id', 'id' );
    }

    public function notify_detail() {
        return $this->belongsTo( 'App\Model\Order\ProductArrivedNotifyProductDetail2', 'notify_detail_id', 'id' );
    }

    public function parent() {
        return $this->belongsTo( 'App\Model\Warehouse\OrderImportRequestProduct', 'parent_id', 'id' );
    }

    public function contract() {
        return $this->belongsTo( 'App\Model\Order\BuyContract2', 'buy_contract2_id', 'id' );
    }

    public function order_import_request() {
        return $this->belongsTo( OrderImportRequest::class, 'order_import_request_id', 'id' );
    }

    public function product() {
        return $this->belongsTo( 'App\Product', 'product_id', 'id' );
    }

    public function order_request_detail2()
    {
        return $this->belongsTo(OrderRequestProductDetail2::class, 'order_request_detail2_id', 'id');
    }

    public function custom_declaration_product_detail () {
        return $this->belongsTo(CustomDeclarationProductDetail::class, 'custom_declaration_product_detail_id', 'id');
    }

    public function getExchangedPriceAttribute() {
        return $this->supplier_price * $this->parent->parent->exchange_rate;
    }

    public function getTotalExchangedPriceAttribute() {
        return $this->exchanged_price * $this->qty;
    }

    public function getTotalExchangedPriceWithSupplierAttribute() {
        return $this->total_exchanged_price + $this->supplier_allocation;
    }

    public function getForeignAllocationWithTaxAttribute() {
        return $this->parent->parent->each_foreign_allocation_with_tax * $this->total_exchanged_price_with_supplier;
    }

    public function getForeignAllocationWithoutTaxAttribute() {
        return $this->parent->parent->each_foreign_allocation_without_tax * $this->total_exchanged_price_with_supplier;
    }

    public function getSupplierAllocationAttribute() {
        return $this->contract_cost->each_supplier_allocation * $this->total_exchanged_price;
    }

    public function getTotalPriceForTaxAttribute() {
        return $this->total_exchanged_price + $this->foreign_allocation_with_tax + $this->supplier_allocation;
    }

    public function getContractCostAttribute() {
        return OrderImportContract::where('order_import_request_id', $this->order_import_request_id)->where('buy_contract2_id', $this->buy_contract2_id)->first();
    }
}
