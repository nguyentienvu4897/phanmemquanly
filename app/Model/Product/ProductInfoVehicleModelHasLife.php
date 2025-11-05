<?php
namespace App\Model\Product;
use App\BaseModel;
use App\Model\Common\VehicleLife;
use App\Model\Common\VehicleModel;
use App\Product;
use App\ProductInfo;
use Illuminate\Database\Eloquent\Model;

class ProductInfoVehicleModelHasLife extends Model
{
    protected $table = 'product_info_vehicle_model_has_life';

    public function product ()
    {
        return $this->belongsTo(ProductInfo::class,'product_info_id');
    }

    public function model ()
    {
        return $this->belongsTo(VehicleModel::class,'model_id');
    }

    public function life() {
        return $this->belongsTo(VehicleLife::class,'life_id');
    }
}
