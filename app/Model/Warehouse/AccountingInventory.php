<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;
use App\BaseModel;
use App\Employee;
use App\Model\Common\Company;
use App\Product;
use App\Model\Product\Unit;
use Auth;
use DB;
use \Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use File;


/**
 * @property int $id
 * @property int $warehouse_id
 * @property string $inventory_date
 * @property int $created_by
 * @property string $note
 * @property int $company_id
 * @property int $department_id
 */
class AccountingInventory extends BaseModel
{

    protected $fillable = [
        'warehouse_id',
        'inventory_date',
        'note',
        'status',
        'created_by',
        'updated_by',
        'company_id',
        'department_id',
        'attachments',
        'is_resulted',
        'resulted_by',
        'resulted_time'
    ];

    const DANG_TAO = 1;
    const DANG_KIEM = 2;
    const CHO_KT_DUYET = 3;
    const CHO_XU_LY = 4;
    const DANG_XU_LY = 5;
    const HOAN_THANH = 6;

    public const STATUSES = [
        [
            'id' => self::DANG_TAO,
            'name' => 'Đang tạo',
            'type' => 'danger'
        ],
        [
            'id' => self::DANG_KIEM,
            'name' => 'Đang kiểm',
            'type' => 'danger'
        ],
        [
            'id' => self::CHO_KT_DUYET,
            'name' => 'Chờ KT duyệt',
            'type' => 'danger'
        ],
        [
            'id' => self::CHO_XU_LY,
            'name' => 'Chờ xử lý',
            'type' => 'danger'
        ],
        [
            'id' => self::DANG_XU_LY,
            'name' => 'Đang xử lý',
            'type' => 'danger'
        ],
        [
            'id' => self::HOAN_THANH,
            'name' => 'Hoàn thành',
            'type' => 'success'
        ],
    ];

    public static function boot()
    {
        parent::boot();
        self::created(function ($model) {
            $model->company_id = auth()->user()->info->company_id;
            $model->department_id = auth()->user()->info->department_id;
            $model->save();
        });
    }

    public function warehouse() {
        return $this->belongsTo('App\Model\Warehouse\Warehouse', 'warehouse_id','id');
    }

    public function products() {
        return $this->hasMany(AccountingInventoryProduct::class, 'accounting_inventory_id', 'id');
    }

    public function employees () {
        return $this->hasMany(AccountingInventoryEmployee::class, 'accounting_inventory_id', 'id');
    }

    public function acc_warehouses () {
        return $this->hasMany(AccountingInventoryEmployee::class, 'accounting_inventory_id', 'id');
    }

    public function generateCode()
    {
        $this->code = \Auth::user()->info->company->code . ".PKK." . date("Y") .generateCode(6, $this->id);
        $this->save();
    }

    public function getLinkAttribute()
    {
        return '<a href="' . route('accountingInventory.show', $this->id) . '" target="_blank">' . $this->code . '</a>';
    }

    public function syncProducts ($products) {
        AccountingInventoryProduct::query()->where('accounting_inventory_id', $this->id)->delete();
        AccountingInventoryProductWarehouse::query()->where('accounting_inventory_id', $this->id)->delete();
        foreach ($products as $item) {
            $pro = new AccountingInventoryProduct();
            $item['accounting_inventory_id'] = $this->id;

            $product = Product::query()->with(['model'])->find($item['product_id']);
            $item['product_code'] = $product->code;
            $item['product_name'] = $product->name;
            $item['model_name'] = $product->model->name;

            $unit = Unit::query()->find($item['unit_id']);
            $item['unit_name'] = $unit->name;

            $pro->fill($item);
            $pro->save();
            foreach ($item['acc_warehouses'] as $acc_warehouse) {
                $acc = new AccountingInventoryProductWarehouse();
                $acc_warehouse['accounting_inventory_id'] = $this->id;
                $acc_warehouse['accounting_inventory_product_id'] = $pro->id;
                $acc->fill($acc_warehouse);
                $acc->save();
            }

            foreach ($item['positions'] as $position) {
                $acc = new AccountingInventoryProductPosition();
                $position['accounting_inventory_id'] = $this->id;
                $position['accounting_inventory_product_id'] = $pro->id;
                $acc->fill($position);
                $acc->save();
            }

        }
    }

    public function syncEmployees ($employees) {
        AccountingInventoryEmployee::query()->where('accounting_inventory_id', $this->id)->delete();
        foreach ($employees as $item) {
            $em = new AccountingInventoryEmployee();
            $item['accounting_inventory_id'] = $this->id;

            $employee = Employee::query()->with(['info'])->find($item['employee_id']);
            $item['employee_code'] = $employee->info->code;
            $item['employee_name'] = $employee->info->fullname;
            $em->fill($item);
            $em->save();
        }

    }


    public static function getDataForEdit($id) {
        $data = self::where('id', $id)
            ->with([
                'warehouse',
                'products.acc_warehouses.accounting_warehouse',
                'products.positions.position',
                'employees'
            ])
            ->first();
        return $data;
    }

    public static function searchByFilter($request) {
        $result = self::with([
            'employee_create' => withInfo(),
            'warehouse' => function($q) {
                $q->select(['id', 'name']);
            },
        ]);

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->warehouse_id)) {
            $result = $result->where('warehouse_id', $request->warehouse_id);
        }

        if (empty($request->order)) {
            $result = $result->orderBy('id', 'DESC');
        }

        return $result;
    }


    public function canEdit() {
        return $this->created_by == auth()->user()->id && $this->status == self::DANG_TAO;
    }

    public function canUpdateResult() {
        return $this->status == self::DANG_KIEM;
    }
    public function canApproveResult() {
        return $this->status == self::CHO_KT_DUYET;
    }

    public static function exportExcel($query) {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setCellValue('A1', 'Tên hàng');
        $sheet->setCellValue('B1', 'Mã hàng');
        $sheet->setCellValue('C1', 'Kho');
        $sheet->setCellValue('D1', 'Vị trí');
        $sheet->setCellValue('E1', 'ĐVT');
        $sheet->setCellValue('F1', 'Số lượng');
        $sheet->setCellValue('G1', 'Giá trị');
        $sheet->setCellValue('H1', 'Người nhập');
        $sheet->setCellValue('I1', 'Ngày nhập');

        $cellRange = 'A1:L15000';
        $sheet->getStyle($cellRange)->getFont()->setName('Times New Roman');
        $sheet->getStyle($cellRange)->getAlignment()->setWrapText(true);
        $sheet->getColumnDimension('A')->setWidth(30);
        $sheet->getColumnDimension('B')->setWidth(15);
        $sheet->getColumnDimension('C')->setWidth(30);
        $sheet->getColumnDimension('D')->setWidth(25);
        $sheet->getColumnDimension('E')->setWidth(15);
        $sheet->getColumnDimension('F')->setWidth(15);
        $sheet->getColumnDimension('G')->setWidth(20);
        $sheet->getColumnDimension('H')->setWidth(20);
        $sheet->getColumnDimension('I')->setWidth(20);

        foreach ($query->cursor() as $i => $obj) {
            $index = $i + 2;
            $sheet->setCellValue('A'.$index, $obj->product->name);
            $sheet->setCellValue('B'.$index, $obj->product->code);
            $sheet->setCellValue('C'.$index, $obj->warehouse->name);
            $sheet->setCellValue('D'.$index, $obj->position->name);
            $sheet->setCellValue('E'.$index, $obj->unit->name);
            $sheet->setCellValue('F'.$index, formatCurrency($obj->qty));
            $sheet->setCellValue('G'.$index, formatCurrency($obj->total_price));
            $sheet->setCellValue('H'.$index, $obj->employee_create->fullname);
            $sheet->setCellValue('I'.$index, Carbon::parse($obj->created_at)->format('d/m/Y'));
        }

        $writer = new Xlsx($spreadsheet);
        $file = 'Ton_dau_'.time().'_'.randomString(5).'.xlsx';
        $des = storage_path().'/exports/'.$file;
        $writer->save($file);
        File::move($file, $des);
        return $des;
    }
}
