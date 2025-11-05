<?php

namespace App\Model\Common;

use App\Model\Accounting\Bank;
use App\Model\Accounting\Currency;
use Illuminate\Database\Eloquent\Model;
use Auth;

class CompanyAccount extends Model
{
    public $fillable = [
        'bank_id',
        'bank_branch_id',
        'account_name',
        'account_number',
        'company_id',
        'bank_name',
        'bank_branch',
        'status',
        'currency_id'
    ];

    public static function boot()
    {
        parent::boot();

        self::saving(function ($model) {
            $model->account_name = mb_strtoupper($model->account_name, "UTF-8");
            $model->bank_name = mb_strtoupper($model->bank_name, "UTF-8");
        });
    }

    public function bank()
    {
        return $this->belongsTo(Bank::class, 'bank_id', 'id');
    }

    public function currency()
    {
        return $this->belongsTo(Currency::class, 'currency_id', 'id');
    }

    public static function getForSelect()
    {
        return self::where('company_id', Auth::user()->info->company->id)->with(['currency'])->get();
    }


    public static function bank_for_select()
    {
        $company_id = auth()->user()->info->company_id;
        $data = CompanyAccount::query()->with(['bank'])
            ->select('bank_id',
            'bank_name')->whereNotNull('bank_id')->distinct('bank_id')->get();
        foreach($data as $item) {
            $item->bank_code = $item->bank->code ?? null;
        }
        return $data;
    }

    public static function searchByFilter($request)
    {
        $result = self::where('company_id', Auth::user()->info->company->id);

        if (!empty($request->account_number)) {
            $result = $result->where('account_number', $request->account_number);
        }

        if (!empty($request->account_name)) {
            $result = $result->where('account_name', 'like', '%' . $request->account_name . '%');
        }

        if (!empty($request->bank_name)) {
            $result = $result->where('bank_name', 'like', '%' . $request->bank_name . '%');
        }

        if (!empty($request->bank_branch)) {
            $result = $result->where('bank_branch', 'like', '%' . $request->bank_branch . '%');
        }

        if($request->status == '0') {
            $result = $result->where('status', 0);
        }

        if (!empty($request->status)) {
            $result = $result->where('status', $request->status);
        }

        return $result;
    }


}
