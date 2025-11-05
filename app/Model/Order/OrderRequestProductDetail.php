<?php

namespace App\Model\Order;
use App\BaseModel;

class OrderRequestProductDetail extends BaseModel
{
    protected $cast = ['qty' => 'float'];
}
