<?php

namespace App\Model\Order;
use Illuminate\Database\Eloquent\Model;

class OrderStockProgress extends Model
{

    protected $fillable = ['orderable_id', 'orderable_type', 'product_id', 'qty', 'objectable_id', 'objectable_type', 'expected_time'];
}
