<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;

class ProductImportRequestDetail extends Model
{
    protected $cast = ['qty' => 'integer'];

    public function product () {
        return $this->belongsTo('App\Product', 'product_id','id');
    }

    public function order_detail () {
        return $this->belongsTo('App\Model\Warehouse\OrderImportRequestProductDetail', 'order_import_detail_id','id');
    }

    public function order_import_product() {
        return $this->belongsTo(OrderImportRequestProduct::class, 'order_import_product_id', 'id');
    }

    public function inland_notify_detail () {
        return $this->belongsTo('App\Model\Order\InlandProductArrivedNotifyProductDetail', 'inland_notify_detail_id','id');
    }

    public function rule_inland_notify_detail () {
        return $this->belongsTo('App\Model\Order\RuleInlandProductArrivedNotifyProductDetail', 'rule_inland_notify_detail_id','id');
    }

    public function unit () {
        return $this->belongsTo('App\Model\Product\Unit', 'unit_id','id');
    }

    public function brand () {
        return $this->belongsTo('App\Model\Product\Brand', 'brand_id','id');
    }

    public function model () {
        return $this->belongsTo('App\Model\Product\ProductModel', 'model_id','id');
    }

    public function units() {
        return $this->hasMany('App\Model\Product\ProductUnit', 'product_id', 'product_id');
    }

    public function details () {
        return $this->hasMany(ProductImportRequestDetailCustomer::class, 'product_import_request_detail_id', 'id');
    }

    public function getDataForEditAttribute() {
        $product = $this->product;
        $result = $product->data;
        foreach ($this->toArray() as $key => $value) {
            if ($key == 'vat_percent') {
                $result[$key] = $value;
            }
           if (!isset($result[$key])) $result[$key] = $value;
        }

        return $result;
    }

    public function syncCustomers ($data) {
        ProductImportRequestDetailCustomer::query()->where('product_import_request_detail_id', $this->id)->delete();
        foreach ($data as $item) {
            $object = new ProductImportRequestDetailCustomer();
            $item['product_import_request_detail_id'] = $this->id;
            $object->fill($item);
            $object->save();
        }

    }
}
