<?php
namespace App\Model\Common;
use App\BaseModel;
use App\Product;
use Illuminate\Database\Eloquent\Model;

class VehicleModelHasLife extends Model
{
    protected $table = 'product_vehicle_model_has_life';

    public function product ()
    {
        return $this->belongsTo(Product::class,'product_id');
    }

    public function model ()
    {
        return $this->belongsTo(VehicleModel::class,'model_id');
    }

    public function life() {
        return $this->belongsTo(VehicleLife::class,'life_id');
    }
}
