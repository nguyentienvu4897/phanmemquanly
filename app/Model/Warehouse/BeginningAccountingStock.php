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

class BeginningAccountingStock extends BaseModel
{


    public function product() {
        return $this->belongsTo('App\Product', 'product_id','id');
    }

    public function unit() {
        return $this->belongsTo('App\Model\Product\Unit', 'unit_id','id');
    }

    public function accounting_warehouse () {
        return $this->belongsTo(AccountingWarehouse::class, 'accounting_warehouse_id', 'id');
    }

    public static function getDataForEdit($id) {
        $data = self::where('id', $id)
            ->with([
                'accounting_warehouse',
                'product'
            ])
            ->first();
        $result = $data->toArray();
        $result['units'] = $data->product->units_info;
        return $result;
    }

    public static function searchByFilter($request) {
        $result = self::with([
            'employee_create' => withInfo(),
            'product' => function($q) {
                $q->select(['id', 'code', 'name']);
            },
            'unit' => function($q) {
                $q->select(['id', 'name']);
            },
            'accounting_warehouse' => function($q) {
                $q->select(['id', 'name', 'code']);
            },
        ]);

        if (auth()->user()->can('Xem khai báo tồn kho kế toán theo tổng công ty')) {
        } else if (auth()->user()->can('Xem khai báo tồn kho kế toán theo công ty')) {
            $warehouse_ids = AccountingWarehouse::getByCompany()->pluck('id')->toArray();
            $result = $result->whereIn('accounting_warehouse_id', $warehouse_ids);
        }

        if ($request->company) {
            $warehouse_ids = AccountingWarehouse::getByCompany(null, $request->company)->pluck('id')->toArray();
            $result = $result->whereIn('accounting_warehouse_id', $warehouse_ids);
        }

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->accounting_warehouse)) {
            $result = $result->where('accounting_warehouse_id', $request->accounting_warehouse);
        }

        if (!empty($request->product_name)) {
            $product_ids = Product::where('name', 'like', '%'.$request->product_name.'%')->orWhere('code', 'like', '%'.$request->product_name.'%')->pluck('id')->toArray();
            $result = $result->whereIn('product_id', $product_ids);
        }

        if (!empty($request->product_code)) {
            $product_ids = Product::where('code', 'like', '%'.$request->product_code.'%')->pluck('id')->toArray();
            $result = $result->whereIn('product_id', $product_ids);
        }

        if (empty($request->order)) {
            $result = $result->orderBy('id', 'DESC');
        }

        return $result;
    }

    public function updateWarehouse() {

        $acc_stock = new AccountingStock();
        $acc_stock->accounting_warehouse_id = $this->accounting_warehouse_id;
        $acc_stock->product_id = $this->product_id;
        $acc_stock->qty = 0;
        $accounting_qty = 0;
        $accounting_value = 0;

        $accounting_stock_log = new AccountingStockLog();
        $accounting_stock_log->qty_before = $accounting_qty;
        $accounting_stock_log->value_before = $accounting_value;
        $accounting_stock_log->change = $this->import_qty;
        $accounting_stock_log->qty_after = $accounting_qty + $this->import_qty;
        $accounting_stock_log->value_after = $accounting_value + $this->total_price;
        $accounting_stock_log->objectable_id = $this->id;
        $accounting_stock_log->objectable_type = get_class($this);
        $accounting_stock_log->type = AccountingStockLog::NHAP_TON_DAU;
        $accounting_stock_log->timestamps = false;
        $accounting_stock_log->created_at = config('beginning_stock');

        $acc_stock->qty += $this->import_qty;
        $acc_stock->save();

        $accounting_stock_log->accounting_stock_id = $acc_stock->id;
        $accounting_stock_log->save();

    }

    public function reCalculateWarehouse($change_qty, $change_value) {
        // $l = WarehouseImportLot::where('beginning_accounting_stock_id', $this->id)->firstOrFail();
        // $l->request_qty = $this->qty;
        // $l->qty = $this->qty;
        // $l->unit_coefficient = $this->unit_coefficient;
        // $l->import_qty = $this->import_qty;
        // $l->remain_qty = $this->import_qty;
        // $l->save();

        $acc_stock = AccountingStock::where('accounting_warehouse_id', $this->accounting_warehouse_id)->where('product_id', $this->product_id)->firstOrFail();

        $accounting_stock_log = AccountingStockLog::query()->where('objectable_id', $this->id)->where('objectable_type', get_class($this))->firstOrFail();
        $accounting_stock_log->change = $this->import_qty;
        $accounting_stock_log->qty_after += $change_qty;
        $accounting_stock_log->value_after += $change_value;
        $accounting_stock_log->save();

        $affect_accounting_stock_logs = AccountingStockLog::where('type', StockLog::NHAP_TON_DAU)
            ->where('accounting_stock_id', $acc_stock->id)
            ->where('id', '>', $accounting_stock_log->id)
            ->get();
        foreach($affect_accounting_stock_logs as $log) {
            $log->qty_before += $change_qty;
            $log->value_before += $change_value;
            $log->qty_after += $change_qty;
            $log->value_after += $change_value;
            $log->save();
        }

        $acc_stock->qty += $change_qty;
        $acc_stock->save();

    }

    public function removeFromWarehouse() {
        AccountingStockLog::where('objectable_id', $this->id)->where('objectable_type', get_class($this))->delete();
        AccountingStock::where('accounting_warehouse_id', $this->accounting_warehouse_id)->where('product_id', $this->product_id)->delete();
        $this->delete();
    }

    public function canEdit() {
        return !$this->accounting_warehouse->checkActive($this->product_id);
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
