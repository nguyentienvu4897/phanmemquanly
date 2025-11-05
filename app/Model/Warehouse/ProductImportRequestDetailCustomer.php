<?php

namespace App\Model\Warehouse;

use App\Model\Order\InlandBuyContractNewProductDetail;
use App\Model\Order\InlandOrderRequest;
use App\Model\Order\InlandOrderRequestNew;
use App\Model\Order\InlandProductArrivedNewProductDetail;
use App\Model\Sale\Customer;
use Illuminate\Database\Eloquent\Model;

class ProductImportRequestDetailCustomer extends Model
{

    protected $fillable = [
        'product_import_request_detail_id',
        'inland_buy_contract_new_detail_id',
        'inland_order_request_new_id',
        'inland_product_arrived_new_detail_id',
        'product_id',
        'unit_id',
        'customer_id',
        'customer_name',
        'type',
        'qty',
        'price',
    ];

    public function inland_contract_detail_new () {
        return $this->belongsTo(InlandBuyContractNewProductDetail::class, 'inland_buy_contract_new_detail_id', 'id');
    }

    public function inland_order_request_new () {
        return $this->belongsTo(InlandOrderRequestNew::class, 'inland_order_request_new_id', 'id');
    }

    public function inland_product_arrived_new_detail() {
        return $this->belongsTo(InlandProductArrivedNewProductDetail::class, 'inland_product_arrived_new_detail_id', 'id');
    }

    public function customer () {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }
}
