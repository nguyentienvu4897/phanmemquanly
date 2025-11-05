<?php

namespace App\Model\Accounting;

use Illuminate\Database\Eloquent\Model;

class Bank extends Model
{
    protected $fillable = ['name', 'code', 'international_business_name', 'business_address'];
    protected $table = 'banks';

    public static function searchByFilter($request)
    {
        $result = self::query()->with('branch')->select('*');

        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%' . $request->code . '%');
        }

        if (!empty($request->name)) {
            $result = $result->where('name', 'like', '%' . $request->name . '%');
        }

        return $result;
    }

    public function branch()
    {
        return $this->hasMany(BankBranch::class, 'bank_id');
    }

    public static function get_for_select()
    {
        return Bank::query()->select('id', 'code', 'name')->get();
    }
}
