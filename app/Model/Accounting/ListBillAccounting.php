<?php

namespace App\Model\Accounting;

use App\BaseModel;
use Illuminate\Database\Eloquent\Model;

class ListBillAccounting extends BaseModel
{
    protected $fillable = [];
    const TYPES = [
        [
            'id' => 1,
            'name' => 'Đề nghị xuất'
        ],
        [
            'id' => 2,
            'name' => 'Đề nghị nhập'
        ],
        [
            'id' => 3,
            'name' => 'Xuất hàng'
        ],
        [
            'id' => 4,
            'name' => 'Nhập hàng'
        ],
        [
            'id' => 5,
            'name' => 'Thu'
        ],
        [
            'id' => 6,
            'name' => 'Chi'
        ],
        [
            'id' => 7,
            'name' => 'Phiếu kế toán'
        ],
        [
            'id' => 8,
            'name' => 'Dịch vụ'
        ],
        [
            'id' => 9,
            'name' => 'Khác'
        ],
    ];
    public static function searchByFilter($request)
    {
        $result = self::query()->select('*');

        if (!empty($request->name)) {
            $result = $result->where('name', 'like', '%' . $request->name . '%');
        }

        if (!empty($request->type)) {
            $result = $result->where('type', $request->type);
        }

        return $result;
    }


    public static function get_for_select()
    {
        return Bank::query()->select('id', 'code', 'name')->get();
    }
}
