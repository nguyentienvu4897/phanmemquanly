<?php

namespace App\Model\Warehouse\Inventory;

use App\Model\Product\Unit;
use App\Product;
use Illuminate\Database\Eloquent\Model;

class InventoryAuditReportDetail extends Model
{

    protected $casts = [
        'acc_warehouses' => 'json',
    ];


}
