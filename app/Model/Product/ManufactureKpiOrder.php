<?php

namespace App\Model\Product;

use Illuminate\Database\Eloquent\Model;


class ManufactureKpiOrder extends Model
{

    public static function getData() {
        return ManufactureKpiOrder::query()
        ->where('company_id', auth()->user()->info->company_id)
        ->get();
    }

}
