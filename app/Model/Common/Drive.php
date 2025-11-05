<?php

namespace App\Model\Common;

use Illuminate\Database\Eloquent\Model;

class Drive extends Model
{
    public static function getForSelect() {
        return self::where('status', 1)
            ->select(['id', 'name'])
            ->orderBy('name', 'ASC')
            ->get();
    }
}
