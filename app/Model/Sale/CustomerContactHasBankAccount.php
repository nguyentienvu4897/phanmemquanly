<?php

namespace App\Model\Sale;

use App\BaseModel;
use Illuminate\Database\Eloquent\Model;

class CustomerContactHasBankAccount extends BaseModel
{
    protected $table = 'customer_contact_has_bank_accounts';
    protected $fillable = [
        'customer_id',
        'customer_contact_id',
        'account_number',
        'account_name',
        'bank_name',
        'bank_province_id',
        'bank_branch',
    ];
}
