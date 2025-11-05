<?php

namespace App\Model\Common;

use Illuminate\Database\Eloquent\Model;

class Config extends Model
{
    //
    public static function getConfig($column = null)
    {
        if ($column) {
            return self::query()->value($column);
        }

        return self::first();
    }
}
