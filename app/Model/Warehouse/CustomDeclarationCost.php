<?php

namespace App\Model\Warehouse;
use Illuminate\Database\Eloquent\Model;

class CustomDeclarationCost extends Model
{
    protected $fillable = [
        'custom_declaration_id',
        'cost_id',
        'name',
        'amount',
        'currency_id',
        'currency_name',
        'exchange_price',
        'amount_exchange',
        'supplier_id',
        'supplier_code',
        'supplier_name',
        'attachment'
    ];



}
