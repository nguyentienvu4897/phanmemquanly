<?php

namespace App\Model\Warehouse;

use App\BaseModel;
use Illuminate\Database\Eloquent\Model;

class ArrangeGood extends BaseModel
{
    protected $fillable = ['type_name', 'weight', 'price', 'company_price'];

    const HOAT_DONG = 1;
    const KHOA = 0;

    public const STATUSES = [
        [
            'id' => self::HOAT_DONG,
            'name' => 'Hoạt động',
            'type' => 'success'
        ],
        [
            'id' => self::KHOA,
            'name' => 'Khóa',
            'type' => 'danger'
        ],
    ];

    public static function searchByFilter($request)
    {
        $query = ArrangeGood::query()->where('company_id', auth()->user()->info->company_id);

        if (!empty($request->company_id)) {
            $query->where('company_id', $request->company_id);
        }

        if (!empty($request->created_by)) {
            $query->where('created_by', $request->created_by);
        }

        if (!empty($request->updated_by)) {
            $query->where('created_by', $request->updated_by);
        }

        if (!empty($request->type_name)) {
            $query->where('type_name', 'like', '%'.$request->type_name.'%');
        }
        return $query;
    }
}
