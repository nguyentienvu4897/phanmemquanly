<?php

namespace App\Model\ProductInfo;

use Illuminate\Database\Eloquent\Model;
use App\Product;
use App\Model\Product\TmpProduct;
use App\Model\Accounting\Cost;
use App\Employee;

class PIManufactureCost extends Model
{
    protected $table = 'pi_manufacture_costs';

    public function cost() {
        return $this->belongsTo(Cost::class, 'cost_id', 'id');
    }
}
