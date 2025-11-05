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

class AccountingInventoryEmployee extends BaseModel
{

    protected $fillable = [
        'accounting_inventory_id',
        'employee_id',
        'employee_code',
        'employee_name'
    ];

    public function employee () {
        return $this->belongsTo(Employee::class, 'employee_id', 'id');
    }
}
