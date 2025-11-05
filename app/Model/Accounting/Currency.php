<?php

namespace App\Model\Accounting;

use App\BaseModel;
use Illuminate\Database\Eloquent\Model;

class Currency extends Model
{
    const STATUS_ACTIVE = 1;
    const STATUS_BLOCK = 2;

    protected $fillable = ['name', 'code', 'other_name', 'status', 'exchange_rate'];
    protected $table = 'currencies';

    public static function searchByFilter($request) {
        $result = self::select('*');

        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%'.$request->code.'%');
        }

        if (!empty($request->name)) {
            $result = $result->where('name', 'like', '%'.$request->name.'%');
        }

        return $result;
    }

    public static function getForSelect()
    {
        return Currency::query()->select('id', 'name', 'code', 'exchange_rate')->where('status', Currency::STATUS_ACTIVE)->get();
    }

    public static function getByCode()
    {
        return Currency::query()->select('id', 'name')->where('status', Currency::STATUS_ACTIVE)->pluck('id', 'name');
    }
}
