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

class AccountingInventoryProductPosition extends BaseModel
{

    protected $fillable = [
        'accounting_inventory_id',
        'accounting_inventory_product_id',
        'position_id',
        'qty',
        'real_inventory_qty'
    ];

    public function position () {
        return $this->belongsTo(Position::class, 'position_id', 'id');
    }
}
