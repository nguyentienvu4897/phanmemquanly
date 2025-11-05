<?php

namespace App\Model\Tech;

use Illuminate\Database\Eloquent\Model;
use App\BaseModel;
use App\Employee;
use App\Model\Product\Unit;
use App\Product;
use Auth;
use DB;

class InstallEstimateProduct extends Model
{
    public function product() {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }

    public function unit() {
        return $this->belongsTo(Unit::class, 'unit_id', 'id');
    }

    public function model() {
        return $this->belongsTo(ProductModel::class, 'model_id', 'id');
    }
}
