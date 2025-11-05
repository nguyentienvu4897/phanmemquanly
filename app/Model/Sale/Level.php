<?php

namespace App\Model\Sale;

use App\BaseModel;
use Illuminate\Database\Eloquent\Model;

class Level extends Model
{

    protected $fillable = ['name'];

    public static function searchByFilter($request) {
        $result = self::select('*');

        if (!empty($request->name)) {
            $result = $result->where('name', 'like', '%'.$request->name.'%');
        }

        return $result;
    }

    public static function getForSelect()
    {
        return self::select(['id', 'name'])->get();
    }



}
