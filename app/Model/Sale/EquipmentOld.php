<?php

namespace App\Model\Sale;

use App\BaseModel;
use App\Product;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class ExternalEquipment
 * @package App\Model\Sale
 * @property $customer_id
 * @property $product_id
 * @property $supplier_id
 * @property $qty
 * @property $used_place
 * @property $status
 *
 * Relationship
 * @property-read $customer
 * @property-read $product
 * @property-read $supplier
 */
class EquipmentOld extends BaseModel
{
    protected $table = 'equipments_old';

    protected $fillable = [
        'customer_id',
        'product_id',
        'product_export_date',
        'qty',
        'used_place',
    ];

    /**
     * @return BelongsTo
     */
    public function customer() {
        return $this->belongsTo(Customer::class);
    }

    /**
     * @return BelongsTo
     */
    public function product() {
        return $this->belongsTo(Product::class);
    }
}
