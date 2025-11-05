<?php

namespace App\Model\Sale;

use App\Model\Customers\WrServiceQuotation;
use App\Model\Sale\Firm\Quotation\FirmQuotation;
use Illuminate\Database\Eloquent\Model;
use App\BaseModel;

class CustomerContact extends BaseModel
{
    public static function boot()
    {
        parent::boot();

        self::saving(function($model){
            $model->account_name = mb_strtoupper($model->account_name, "UTF-8");
            $model->bank_name = mb_strtoupper($model->bank_name, "UTF-8");
        });
    }

    public function bank_province() {
        return $this->belongsTo('App\Model\Common\Province','bank_province_id','id');
    }

    public function registers() {
        return $this->hasMany('App\Model\Sale\CustomerRegister', 'customer_contact_id', 'id');
    }

    public function firm_quotations() {
        return $this->hasMany(FirmQuotation::class, 'customer_contact_id');
    }

    public function wr_service_quotations() {
        return $this->hasMany(WrServiceQuotation::class, 'customer_contact_id');
    }

    public function customer_contact_accounts() {
        return $this->hasMany(CustomerContactHasBankAccount::class, 'customer_contact_id');
    }
}
