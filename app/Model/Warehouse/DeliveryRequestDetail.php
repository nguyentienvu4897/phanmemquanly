<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $code
 *
 *
 */
class DeliveryRequestDetail extends Model
{
    protected $fillable = [
        'delivery_request_id',
        'product_id',
        'product_name',
        'product_code',
        'model_id',
        'model_name',
        'unit_name',
        'qty',
        'box_number',
    ];




}
