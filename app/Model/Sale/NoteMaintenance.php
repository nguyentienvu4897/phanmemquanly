<?php

namespace App\Model\Sale;

use App\BaseModel;

class NoteMaintenance extends BaseModel
{

    public static function searchByFilter($request) {
        $result = self::select('*');

        if (!empty($request->name)) {
            $result = $result->where('name', 'like', '%'.$request->name.'%');
        }

        if (!empty($request->key_name)) {
            $result = $result->where('key_name', 'like', '%'.$request->key_name.'%');
        }
        return $result;
    }

    public static function getForSelect()
    {
        return self::select(['id', 'name', 'key_name'])->orderBy('name', 'ASC')->get();
    }


}
