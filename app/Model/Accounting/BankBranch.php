<?php

namespace App\Model\Accounting;

use Illuminate\Database\Eloquent\Model;

class BankBranch extends Model
{
    protected $fillable = ['name', 'bank_id', 'province_id'];
    protected $table = 'bank_branches';

    public static function searchByFilter($request)
    {
        $result = self::select('*');

        if (!empty($request->bank_id)) {
            $result = $result->where('bank_id', $request->bank_id);
        }

        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%' . $request->code . '%');
        }

        if (!empty($request->name)) {
            $result = $result->where('name', 'like', '%' . $request->name . '%');
        }

        return $result;
    }

    public static function getBranchByBankId($bankId)
    {
        return self::query()->where('bank_id', $bankId)->get();
    }

    public static function get_for_select()
    {
        return self::query()->select('id', 'name', 'bank_id', 'province_id')->get();
    }
}
