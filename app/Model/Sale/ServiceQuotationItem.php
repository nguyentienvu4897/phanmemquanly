<?php

namespace App\Model\Sale;
use Illuminate\Database\Eloquent\Model;

class ServiceQuotationItem extends Model
{
    public function products() {
        return $this->hasMany('App\Model\Sale\ServiceQuotationItemProduct', 'parent_id', 'id');
    }

    public function service() {
        return $this->belongsTo(Service::class, 'service_id', 'id' )
            ->with('related_products', 'related_products.group', 'service_levels', 'service_levels.level');
    }

    public function service_level() {
        return $this->belongsTo(ServiceLevel::class, 'service_level_id', 'id');
    }

    public function service_levels() {
        return $this->hasMany(ServiceLevel::class, 'service_id', 'service_id');
    }

    public function getDataForQuotationEdit($customer_id = null) {
        $service = $this->service;
        $service->product_id = $this->product_id;
        $service->product_code = $this->product_code;
        $service->product_name = $this->product_name;
        $service->service_level_id = $this->service_level_id;
        $service->service_level_name = $this->service_level->level->name ?? '' ;
        $service->note = $this->note;
        $service->qty = $this->qty;
        $service->price = $this->price;
        $service->discount = $this->discount;
        $service->origin_price = $this->origin_price;
        $service->is_tp_product = $this->is_tp_product;

        $products = [];
        foreach($this->products as $p) {
            array_push($products, $p->getDataForQuotationEdit());
        }
        $service->products = $products;

        return $service->getDataForEditServiceQuotation($customer_id);
    }
}
