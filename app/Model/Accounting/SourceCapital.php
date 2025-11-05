<?php

namespace App\Model\Accounting;

use App\BaseModel;

class SourceCapital extends BaseModel
{
    const STATUS_ACTIVE = 1;
    const STATUS_BLOCK = 0;

    protected $fillable = ['name'];

    public static function searchByFilter($request)
    {
        $result = self::query()->where('status', 1)->select('*');

        if (!empty($request->name)) {
            $result = $result->where('name', 'like', '%' . $request->name . '%');
        }

        return $result;
    }

    public static function getForSelect()
    {
        return self::query()
            ->where('status', self::STATUS_ACTIVE)
            ->select(['id', 'name'])
            ->orderBy('name', 'ASC')
            ->get();
    }
}
