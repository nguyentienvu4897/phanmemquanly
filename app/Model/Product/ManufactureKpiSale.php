<?php

namespace App\Model\Product;

use Illuminate\Database\Eloquent\Model;


class ManufactureKpiSale extends Model
{

    public static function getData() {
        return ManufactureKpiSale::query()->get();
    }

}
