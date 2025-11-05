<?php

namespace App\Model\Product;

use Illuminate\Database\Eloquent\Model;

class PriceType extends Model {
    public static function getAll() {
        $one =  PriceType::query()->where('id', 1)->first();
        $five =  PriceType::query()->where('id', 5)->first();
        $two =  PriceType::query()->where('id', 2)->first();
        $three =  PriceType::query()->where('id', 3)->first();
        $four =  PriceType::query()->where('id', 4)->first();

        return collect([$one, $five, $two, $three, $four]);
    }
}
