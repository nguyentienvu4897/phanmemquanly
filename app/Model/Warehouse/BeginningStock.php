<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;
use App\BaseModel;
use App\Model\Common\Company;
use App\Product;
use App\Model\Product\Unit;
use Auth;
use DB;
use \Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use File;

class BeginningStock extends BaseModel
{
    public function warehouse() {
        return $this->belongsTo('App\Model\Warehouse\Warehouse', 'warehouse_id','id');
    }

    public function position() {
        return $this->belongsTo('App\Model\Warehouse\Position', 'position_id','id');
    }

    public function product() {
        return $this->belongsTo('App\Product', 'product_id','id');
    }

    public function unit() {
        return $this->belongsTo('App\Model\Product\Unit', 'unit_id','id');
    }

    public function company() {
        return $this->belongsTo(Company::class, 'company_id', 'id');
    }

    public static function getDataForEdit($id) {
        $data = self::where('id', $id)
            ->with([
                'warehouse',
                'position',
                'product'
            ])
            ->first();
        $result = $data->toArray();
        $result['units'] = $data->product->units_info;
        return $result;
    }

    public static function searchByFilter($request, $user = null) {
        $result = self::with([
            'employee_create' => withInfo(),
            'product' => function($q) {
                $q->select(['id', 'code', 'name']);
            },
            'unit' => function($q) {
                $q->select(['id', 'name']);
            },
            'warehouse' => function($q) {
                $q->select(['id', 'name']);
            },
            'position' => function($q) {
                $q->select(['id', 'name']);
            },
        ]);

        $logged_user = $user;
        if(! $user) {
            $logged_user = auth()->user();
        }

        if ($logged_user->can('Xem khai báo tồn kho vật lý theo tổng công ty')) {
        } else if ($logged_user->can('Xem khai báo tồn kho vật lý theo công ty')) {
            $result = $result->where('company_id', auth()->user()->info->company_id);
        }

        if ($request->company) {
            $result = $result->where('company_id', $request->company);
        }

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->warehouse)) {
            $result = $result->where('warehouse_id', $request->warehouse);
        }

        if (!empty($request->product_name)) {
            $product_ids = Product::where('name', 'like', '%'.$request->product_name.'%')->orWhere('code', 'like', '%'.$request->product_name.'%')->pluck('id')->toArray();
            $result = $result->whereIn('product_id', $product_ids);
        }

        if (!empty($request->product_code)) {
            $product_ids = Product::where('code', 'like', '%'.$request->product_code.'%')->pluck('id')->toArray();
            $result = $result->whereIn('product_id', $product_ids);
        }

        if (!empty($request->position_name)) {
            $position_ids = Position::where('name', 'like', '%'.$request->position_name.'%')->pluck('id')->toArray();
            $result = $result->whereIn('position_id', $position_ids);
        }

        if (empty($request->order)) {
            $result = $result->orderBy('id', 'DESC');
        }

        return $result;
    }

    public function updateWarehouse() {
        $l = new WarehouseImportLot();
        $l->product_id = $this->product_id;
        $l->product_name = $this->product->name;
        $l->model_id = $this->product->model_id;
        $l->model_name = $this->product->model->name;
        $l->unit_id = $this->unit_id;
        $l->unit_name = $this->unit->name;
        $l->brand_id = $this->product->brand_id;
        $l->brand_name = $this->product->brand->name;
        $l->code = $this->product->code;
        $l->request_qty = $this->qty;
        $l->qty = $this->qty;
        $l->unit_coefficient = $this->unit_coefficient;
        $l->import_qty = $this->import_qty;
        $l->remain_qty = $this->import_qty;
        $l->type = WarehouseImportLot::NHAP_TON_DAU;
        $l->beginning_stock_id = $this->id;
        $l->lot_number = "TONDAUKHO-".$this->id."-".$l->product_id."-".$l->unit_id;
        $l->company_id = $this->company_id;
        $l->save();

        $stock = Stock::where('warehouse_id', $this->warehouse_id)->where('product_id', $this->product_id)->first();
        if (!$stock) {
            $stock = new Stock();
            $stock->warehouse_id = $this->warehouse_id;
            $stock->product_id = $this->product_id;
            $stock->total_qty = 0;
            $stock->accounting_qty = 0;
            $qty = 0;
        } else {
            $lastest_log = StockLog::where('stock_id', $stock->id)
                ->orderBy('id', 'DESC')
                ->first();
            $qty =  $lastest_log ? $lastest_log->qty_after : 0;
        }

        $stock_log = new StockLog();
        $stock_log->qty_before = $qty;
        $stock_log->change = $l->import_qty;
        $stock_log->qty_after = $qty + $l->import_qty;
        $stock_log->objectable_id = $this->id;
        $stock_log->objectable_type = get_class($this);
        $stock_log->type = StockLog::NHAP_TON_DAU;
        $stock_log->timestamps = false;
        $stock_log->created_at = config('beginning_stock');


        $stock->total_qty += $l->import_qty;
        $stock->accounting_qty += $l->import_qty;
        $stock->save();

        $stock_of_company = StockOfCompany::query()->where('stock_id', $stock->id)->where('company_id', auth()->user()->info->company_id)
        ->first();
        if (!$stock_of_company) {
            $stock_of_company = new StockOfCompany();
            $stock_of_company->stock_id = $stock->id;
            $stock_of_company->product_id = $stock->product_id;
            $stock_of_company->company_id = $this->company_id;
            $stock_of_company->qty = 0;
        }
        $stock_of_company->qty += $l->import_qty;
        $stock_of_company->save();

        $stock_log->stock_id = $stock->id;
        $stock_log->save();
        // lưu id tồn kho về các tồn các kho kế toán
        $acc_stocks = AccountingStock::query()->from('accounting_stocks as acs')
        ->select(['acs.*'])
        ->leftJoin('accounting_warehouses as aw', 'acs.accounting_warehouse_id', '=', 'aw.id',)
        ->where('aw.warehouse_id', $this->warehouse_id)
        ->where('acs.product_id', $this->product_id)
        ->get();
        foreach ($acc_stocks as $acc_stock) {
            $acc_stock->stock_id = $stock->id;
            $acc_stock->save();
        }

        $stock_position = StockPosition::where('stock_id', $stock->id)
            ->where('product_id', $this->product_id)
            ->where('position_id', $this->position_id)
            ->first();
        if (!$stock_position) {
            $stock_position = new StockPosition();
            $stock_position->stock_id = $stock->id;
            $stock_position->product_id = $this->product_id;
            $stock_position->position_id = $this->position_id;
            $stock_position->qty = 0;
            $stock_position_qty = 0;
        } else {
            $lastest_position_log = StockPositionLog::where('stock_position_id', $stock_position->id)
                ->orderBy('id', 'DESC')
                ->first();
            $stock_position_qty = $lastest_position_log ? $lastest_position_log->qty_after : 0;
        }

        $stock_position_log = new StockPositionLog();
        $stock_position_log->qty_before = $stock_position_qty;
        $stock_position_log->change = $l->import_qty;
        $stock_position_log->qty_after = $stock_position_qty + $l->import_qty;
        $stock_position_log->objectable_id = $this->id;
        $stock_position_log->objectable_type = get_class($this);
        $stock_position_log->type = StockPositionLog::NHAP_TON_DAU;
        $stock_position_log->timestamps = false;
        $stock_position_log->created_at = config('beginning_stock');

        $stock_position->qty += $l->import_qty;
        $stock_position->save();

        $stock_position_company = StockPositionOfCompany::query()->where('stock_position_id', $stock_position->id)
        ->where('company_id', auth()->user()->info->company_id)
        ->first();
        if (!$stock_position_company) {
            $stock_position_company = new StockPositionOfCompany();
            $stock_position_company->stock_position_id = $stock_position->id;
            $stock_position_company->position_id = $stock_position->position_id;
            $stock_position_company->product_id = $stock_position->product_id;
            $stock_position_company->company_id = auth()->user()->info->company_id;
            $stock_position_company->qty = 0;
        }
        $stock_position_company->qty += $l->import_qty;
        $stock_position_company->save();

        $stock_position_log->stock_position_id = $stock_position->id;
        $stock_position_log->save();

        $stock_position_detail = new StockPositionDetail();
        $stock_position_detail->stock_position_id = $stock_position->id;
        $stock_position_detail->product_id = $this->product_id;
        $stock_position_detail->position_id = $this->position_id;
        $stock_position_detail->import_lot_id = $l->id;
        $stock_position_detail->qty = $l->import_qty;
        $stock_position_detail->company_id = $this->company_id;
        $stock_position_detail->save();


        // stock_position_detail_logs
        $lastest_position_detail_log = StockPositionDetailLog::where('stock_position_detail_id', $stock_position_detail->id)
            ->orderBy('id', 'DESC')
            ->first();

        $stock_position_detail_qty = $lastest_position_detail_log ? $lastest_position_detail_log->qty_after : 0;

        $stock_position_detail_log = new StockPositionDetailLog();
        $stock_position_detail_log->stock_position_detail_id = $stock_position_detail->id;
        $stock_position_detail_log->product_id = $l->product_id;
        $stock_position_detail_log->position_id = $stock_position_detail->position_id ;
        $stock_position_detail_log->import_lot_id = $l->id ;
        $stock_position_detail_log->qty_before = $stock_position_detail_qty;
        $stock_position_detail_log->change = $l->import_qty;
        $stock_position_detail_log->qty_after = $stock_position_detail_qty + $l->import_qty;
        $stock_position_detail_log->objectable_id = $this->id;
        $stock_position_detail_log->objectable_type = get_class($this);
        $stock_position_detail_log->type = StockPositionDetailLog::NHAP_TON_DAU;
        $stock_position_detail_log->timestamps = false;
        $stock_position_detail_log->created_at = Carbon::now();

        $stock_position_detail_log->save();
    }

    public function reCalculateWarehouse($change_qty) {
        $l = WarehouseImportLot::where('beginning_stock_id', $this->id)->firstOrFail();
        $l->request_qty = $this->qty;
        $l->qty = $this->qty;
        $l->unit_coefficient = $this->unit_coefficient;
        $l->import_qty = $this->import_qty;
        $l->remain_qty = $this->import_qty;
        $l->save();

        $stock = Stock::where('warehouse_id', $this->warehouse_id)->where('product_id', $this->product_id)->firstOrFail();

        $stock_log = StockLog::where('objectable_id', $this->id)->where('objectable_type', get_class($this))->firstOrFail();
        $stock_log->change = $this->import_qty;
        $stock_log->qty_after += $change_qty;
        $stock_log->save();

        $affect_stock_logs = StockLog::where('type', StockLog::NHAP_TON_DAU)
            ->where('stock_id', $stock->id)
            ->where('id', '>', $stock_log->id)
            ->get();
        foreach($affect_stock_logs as $log) {
            $log->qty_before += $change_qty;
            $log->qty_after += $change_qty;
            $log->save();
        }


        $stock->total_qty += $change_qty;
        $stock->accounting_qty += $change_qty;
        $stock->save();

        $stock_position = StockPosition::where('stock_id', $stock->id)
            ->where('product_id', $this->product_id)
            ->where('position_id', $this->position_id)
            ->firstOrFail();

        $stock_position_log = StockPositionLog::where('objectable_id', $this->id)->where('objectable_type', get_class($this))->firstOrFail();
        $stock_position_log->change = $this->import_qty;
        $stock_position_log->qty_after += $change_qty;
        $stock_position_log->save();

        $affect_stock_position_logs = StockPositionLog::where('type', StockPositionLog::NHAP_TON_DAU)
            ->where('stock_position_id', $stock_position->id)
            ->where('id', '>', $stock_position_log->id)
            ->get();
        foreach($affect_stock_position_logs as $log) {
            $log->qty_before += $change_qty;
            $log->qty_after += $change_qty;
            $log->save();
        }

        $stock_position->qty += $change_qty;
        $stock_position->save();

        $stock_position_detail = StockPositionDetail::where('import_lot_id', $l->id)->firstOrFail();
        $stock_position_detail->qty += $change_qty;
        $stock_position_detail->save();
    }

    public function removeFromWarehouse() {
        $change_qty = -$this->import_qty;
        $l = WarehouseImportLot::where('beginning_stock_id', $this->id)->firstOrFail();

        $stock = Stock::where('warehouse_id', $this->warehouse_id)->where('product_id', $this->product_id)->firstOrFail();

        $stock_log = StockLog::where('objectable_id', $this->id)->where('objectable_type', get_class($this))->firstOrFail();

        $affect_stock_logs = StockLog::where('type', StockLog::NHAP_TON_DAU)
            ->where('stock_id', $stock->id)
            ->where('id', '>', $stock_log->id)
            ->get();
        foreach($affect_stock_logs as $log) {
            $log->qty_before += $change_qty;
            $log->qty_after += $change_qty;
            $log->save();
        }

        $stock_log->delete();

        $stock->total_qty += $change_qty;
        $stock->accounting_qty += $change_qty;
        $stock->save();

        $stock_position = StockPosition::where('stock_id', $stock->id)
            ->where('product_id', $this->product_id)
            ->where('position_id', $this->position_id)
            ->firstOrFail();

        $stock_position_log = StockPositionLog::where('objectable_id', $this->id)->where('objectable_type', get_class($this))->firstOrFail();

        $affect_stock_position_logs = StockPositionLog::where('type', StockPositionLog::NHAP_TON_DAU)
            ->where('stock_position_id', $stock_position->id)
            ->where('id', '>', $stock_position_log->id)
            ->get();
        foreach($affect_stock_position_logs as $log) {
            $log->qty_before += $change_qty;
            $log->qty_after += $change_qty;
            $log->save();
        }

        $stock_position_log->delete();

        $stock_position->qty += $change_qty;
        $stock_position->save();

        StockPositionDetail::where('import_lot_id', $l->id)->delete();

        if ($stock_position->qty == 0) {
            $stock_position->delete();
        }
        if ($stock->total_qty == 0) {
            AccountingStock::query()->where('stock_id', $stock->id)->update(['stock_id' => null]);
            $stock->delete();
        }

        $l->delete();
        $this->delete();
    }

    public function canEdit() {
        return !$this->warehouse->checkActive($this->product_id, $this->company_id);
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
