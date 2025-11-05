<?php

namespace App\Model\Order;

use Illuminate\Database\Eloquent\Model;

class InvoiceCost2 extends Model
{
    protected $table = 'invoice_cost2';

    public function getAnnexAdditionJsonAttribute($value)
    {
        return $value ? json_decode($value) : null;
    }

}
