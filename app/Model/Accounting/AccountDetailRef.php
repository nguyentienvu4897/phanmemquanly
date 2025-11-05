<?php

namespace App\Model\Accounting;

use Illuminate\Database\Eloquent\Model;

/**
 * @property $account_detail_id
 * @property $account_ref_id
 */
class AccountDetailRef extends Model
{
    protected $fillable = ['account_detail_id', 'account_ref_id'];

    public function account_detail()
    {
        return $this->belongsTo(AccountDetail::class, 'account_detail_id', 'id');
    }
}
