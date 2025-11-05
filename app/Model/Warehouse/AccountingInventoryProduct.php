<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;
use App\BaseModel;
use App\Model\Product\ProductModel;
use App\Product;
use App\Model\Product\Unit;
use Auth;
use DB;
use \Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use File;

class AccountingInventoryProduct extends BaseModel
{
    protected $fillable = [
        'accounting_inventory_id',
        'product_id',
        'product_code',
        'product_name',
        'unit_id',
        'unit_name',
        'model_id',
        'model_name',
        'qty',
        'real_inventory_qty',
        'diff_inventory_position_qty',
        'diff_stock_qty',

    ];

    public function product() {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }

    public function unit () {
        return $this->belongsTo(Unit::class, 'unit_id', 'id');
    }

    public function model () {
        return $this->belongsTo(ProductModel::class, 'model_id', 'id');
    }

    public function acc_warehouses() {
        return $this->hasMany(AccountingInventoryProductWarehouse::class, 'accounting_inventory_product_id', 'id');
    }

    public function positions() {
        return $this->hasMany(AccountingInventoryProductPosition::class, 'accounting_inventory_product_id', 'id');
    }
}
