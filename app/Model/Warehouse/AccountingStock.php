<?php

namespace App\Model\Warehouse;

use App\BaseModel;
use Illuminate\Database\Eloquent\Model;

class AccountingStock extends BaseModel
{
    public function accounting_warehouse () {
        return $this->belongsTo(AccountingWarehouse::class, 'accounting_warehouse_id', 'id');
    }

    public function stock()
    {
        return $this->belongsTo('App\Model\Warehouse\Stock','stock_id','id');
    }
}
