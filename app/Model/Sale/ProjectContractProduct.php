<?php

namespace App\Model\Sale;

use App\BaseModel;
use App\Model\Product\Brand;
use App\Model\Product\Manufacture;
use App\Product;
use Illuminate\Database\Eloquent\Model;


/**
 * Class ProjectContractProduct
 * @property integer quotation_id
 * @property integer $product_id
 * @property string $model_name
 * @property integer $product_attributes
 * @property integer $unit_id
 * @property string $unit_name
 * @property float $quantity
 * @property float $price
 * @property float $total_amount
 * @property float $extra_cost
 * @property float $warning_price
 * @property string $note
 * @property integer $model_id
 * @property string $brand_name
 * @property string $manufacture_name
 * @property string $origin_name
 * @property string $product_type
 * @property string $barcode
 * @property string $serial_number
 * @property string $code
 * @property string $avatar
 * @property string $product_videos
 * @property string $product_galleries
 * @property string $product_categories
 * @property string $extend_attributes
 * @property integer $brand_id
 * @property integer $manufacture_id
 * @property integer $origin_id
 * @property integer $promo_campaign_id
 * @property float $norm
 * @property integer $guarantee
 * @property string $guarantee_type
 * @property float $sale_max_percent
 * @property float $exported_qty
 * @property float $adjusted_price
 * @property float $unit_coefficient
 * @property string $standard_accessories

 * @package App\Model\Sale
 */

class ProjectContractProduct extends BaseModel
{

    protected $fillable = [
        'project_contract_id',
        'product_id',
        'model_name',
        'product_attributes',
        'unit_id',
        'unit_name',
        'quantity',
        'price',
        'total_amount',
        'extra_cost',
        'warning_price',
        'note',
        'model_id',
        'brand_name',
        'manufacture_name',
        'origin_name',
        'product_type',
        'barcode',
        'serial_number',
        'code',
        'avatar',
        'product_videos',
        'product_galleries',
        'product_categories',
        'brand_id',
        'manufacture_id',
        'origin_id',
        'group_id',
        'promo_campaign_id',
        'norm',
        'guarantee',
        'sale_max_percent',
        'exported_qty',
        'adjusted_price',
        'unit_coefficient',
        'standard_accessories',
    ];

    public function manufacture() {
        return $this->belongsTo( Manufacture::class, 'manufacture_id', 'id' );
    }

    public function real_product() {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }

    public function brand() {
        return $this->belongsTo( Brand::class, 'brand_id', 'id' );
    }
}
