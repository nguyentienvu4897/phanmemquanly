<?php

namespace App\Model\Common;

use App\BaseModel;
use Illuminate\Database\Eloquent\Model;

class WorkingPosition extends BaseModel
{
    protected $fillable = ['name', 'code', 'created_by', 'updated_by'];
    protected $table = 'working_positions';

    public static function searchByFilter($request)
    {
        $result = self::query()->select('*');

        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%' . $request->code . '%');
        }

        if (!empty($request->name)) {
            $result = $result->where('name', 'like', '%' . $request->name . '%');
        }

        return $result;
    }
}
