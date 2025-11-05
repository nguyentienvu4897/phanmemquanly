<?php

namespace App\Model\Customers;

use App\BaseModel;
use App\Employee;
use Illuminate\Database\Eloquent\Model;


class SupplierConfigEmployee extends BaseModel
{
    public function buyer() {
        return $this->belongsTo(Employee::class, 'buyer_id', 'id');
    }

    public static function getData() {
        return self::query()->get();
    }

}
