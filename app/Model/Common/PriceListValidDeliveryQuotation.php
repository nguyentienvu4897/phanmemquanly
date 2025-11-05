<?php

namespace App\Model\Common;

use App\BaseModel;
use App\Model\Sale\Supplier;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphOne;

class PriceListValidDeliveryQuotation extends Model
{
    public function supplier () {
        return $this->belongsTo(Supplier::class, 'supplier_id', 'id');
    }

    /**
     * @return MorphOne
     */
    public function attachment()
    {
        return $this->morphOne(File::class, 'fileable');
    }
}
