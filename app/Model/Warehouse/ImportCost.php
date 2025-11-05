<?php

namespace App\Model\Warehouse;

use App\Model\Sale\Supplier;
use Illuminate\Database\Eloquent\Model;

class ImportCost extends Model
{
    public CONST QUOC_TE = 1;
    public CONST NOI_DIA = 2;
    public CONST NCC = 3;
    public CONST HOP_DONG_MUA = 4;
    public CONST BOC_XEP = 5;

    public function getExchangedValueAttribute() {
        return $this->value * $this->exchange_rate;
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id', 'id');
    }
}
