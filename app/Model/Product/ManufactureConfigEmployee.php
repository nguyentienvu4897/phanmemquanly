<?php

namespace App\Model\Product;

use App\Employee;
use Illuminate\Database\Eloquent\Model;


class ManufactureConfigEmployee extends Model
{

    public function buyer() {
        return $this->belongsTo(Employee::class, 'buyer_id', 'id');
    }

    public function deputy() {
        return $this->belongsTo(Employee::class, 'deputy_id', 'id');
    }

    public function represent() {
        return $this->belongsTo(Employee::class, 'represent_id', 'id');
    }

    public static function getData() {
        return ManufactureConfigEmployee::query()->get();
    }

}
