<?php

namespace App\Model\Order;

use App\Model\Product\Unit;
use App\Product;
use Illuminate\Database\Eloquent\Model;

class Invoice2Promotion extends Model
{

    public function product() {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }

    public function getAnnexAdditionJsonAttribute($value)
    {
        return $value ? json_decode($value) : null;
    }

    public function unit () {
        return $this->belongsTo(Unit::class, 'unit_id', 'id');
    }
}
