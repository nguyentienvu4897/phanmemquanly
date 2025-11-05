<?php

namespace App\Model\Product;

use Illuminate\Database\Eloquent\Model;

class PriceLog extends Model {
    public static function searchByFilter($filter) {
        $result = self::from('price_logs');

        if (empty($filter->order)) {
            $result = $result->orderBy('date', 'DESC');
        }

        return $result;
    }
}
