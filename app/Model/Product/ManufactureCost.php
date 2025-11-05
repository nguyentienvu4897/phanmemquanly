<?php

namespace App\Model\Product;

use Illuminate\Database\Eloquent\Model;
use App\Product;
use App\Model\Product\TmpProduct;
use App\Model\Accounting\Cost;
use App\Employee;

class ManufactureCost extends Model
{
    public function cost() {
        return $this->belongsTo(Cost::class, 'cost_id', 'id');
    }
}
