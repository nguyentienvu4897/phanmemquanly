<?php

namespace App\Model\IncomeExpenditure;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;


class BillProfitDetail extends Model
{
    protected $fillable = [
        'bill_profit_id',
        'date',
        'objectable_code',
        'objectable_type',
        'objectable_id',
        'money_debt',
        'money_has',
        'money_calculate_interest',
        'money_interest'
    ];

    /**
     * @param $value
     */
    public function setDateAttribute($value)
    {
        $this->attributes['date'] = Carbon::createFromFormat('d/m/Y', $value)->format('Y-m-d');
    }

    /**
     * @param $value
     * @return string
     */
    public function getDateAttribute($value) {
        return Carbon::parse($value)->format('d/m/Y');
    }

    public function bill_profit()
    {
        return $this->belongsTo(BillProfit::class, 'bill_profit_id', 'id');
    }


    public function objectable()
    {
        return $this->morphTo();
    }


}
