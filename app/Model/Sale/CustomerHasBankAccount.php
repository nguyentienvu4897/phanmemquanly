<?php

namespace App\Model\Sale;

use App\BaseModel;
use App\Model\Common\Province;
use Illuminate\Database\Eloquent\Model;

class CustomerHasBankAccount extends BaseModel
{
    protected $table = 'customer_has_bank_accounts';
    protected $fillable = [
        'customer_id',
        'account_number',
        'account_name',
        'bank_name',
        'bank_province_id',
        'bank_branch',
    ];

    public function bank_province()
    {
        return $this->belongsTo(Province::class, 'bank_province_id', 'id');
    }

    public static function getCustomerAccounts($customer_id)
    {
        return self::where('customer_id', $customer_id)->get();
    }

    public static function getCustomerAccount($customer_id, $account_id)
    {
        return self::where('customer_id', $customer_id)->where('id', $account_id)->first();
    }
}
