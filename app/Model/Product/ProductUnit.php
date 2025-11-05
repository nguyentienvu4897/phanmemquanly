<?php

namespace App\Model\Product;

use Illuminate\Database\Eloquent\Model;
use Auth;

class ProductUnit extends Model {

    public function product() {
        return $this->belongsTo( 'App\Product', 'product_id', 'id' );
    }

    public function unit() {
        return $this->belongsTo( 'App\Model\Product\Unit', 'unit_id', 'id' );
    }

    public function prices() {
        return $this->hasMany('App\Model\Product\ProductUnitPrice', 'product_unit_id', 'id');
    }

    public function unit_price() {
        return $this->hasOne('App\Model\Product\ProductUnitPrice', 'product_unit_id', 'id')->where('price_type_id', 1);
    }

    public static function whereInMultiple(array $columns, $values, array $preConditions = [], bool $notIn = false)
    {
        $values = array_map(function (array $value) {
            $char = '\\';
            $value = str_replace(
                [$char, '%', '_', '\''],
                [$char . $char, $char . '%', $char . '_', $char . '\''],
                $value
            );
            return "('" . implode("', '", $value) . "')";
        }, $values);

        $query = static::query();
        if (count($preConditions)) {
            $query->where($preConditions);
        }

        if ($notIn) {
            return $query->whereRaw(
                '(' . implode(', ', $columns) . ') not in (' . implode(', ', $values) . ')'
            );
        } else {
            return $query->whereRaw(
                '(' . implode(', ', $columns) . ') in (' . implode(', ', $values) . ')'
            );
        }
    }
}
