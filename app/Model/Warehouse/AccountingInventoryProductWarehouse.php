<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;
use App\BaseModel;
use App\Product;
use App\Model\Product\Unit;
use Auth;
use DB;
use \Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use File;

class AccountingInventoryProductWarehouse extends BaseModel
{

    protected $fillable = [
        'accounting_inventory_id',
        'accounting_inventory_product_id',
        'accounting_warehouse_id',
        'qty',
        'diff_qty',
        'real_inventory_qty'
    ];

    public function accounting_warehouse () {
        return $this->belongsTo(AccountingWarehouse::class, 'accounting_warehouse_id', 'id');
    }
}
