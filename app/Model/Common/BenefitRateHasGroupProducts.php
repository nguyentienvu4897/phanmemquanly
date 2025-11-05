<?php

namespace App\Model\Common;

use App\Model\Product\Group;
use App\Product;
use Illuminate\Database\Eloquent\Model;

class BenefitRateHasGroupProducts extends Model
{
    public function group() {
        return $this->belongsTo(Group::class,'group_id');
    }

    public function benefit_rate() {
        return $this->belongsTo(BenefitRates::class, 'benefit_rate_id');
    }

    public static function getCoefficientOfProduct($id)
    {
        $group_id = Product::findOrFail($id)->group_id;
        $object = self::where('group_id', $group_id)->first();
        if ($object) {
            return $object->benefit_rate->coefficient;
        }
        return 1;
    }
}
