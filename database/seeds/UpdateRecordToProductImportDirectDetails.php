<?php

use App\Employee;
use App\Model\Warehouse\AccountingStockLog;
use App\Model\Warehouse\ProductImport;
use App\Model\Warehouse\ProductImportDetail;
use App\Model\Warehouse\ProductImportDetailAccounting;
use App\Model\Warehouse\ProductImportDetailCustomer;
use App\Model\Warehouse\ProductImportDirectDetail;
use App\Model\Warehouse\ProductImportDirectDetailLog;
use Illuminate\Database\Seeder;

class UpdateRecordToProductImportDirectDetails extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Nhập cho Hà nội
        // $acc_stocks = DB::table('accounting_stocks as acc')
        // ->join('accounting_stock_logs as acc_logs', 'acc.id', '=', 'acc_logs.accounting_stock_id')
        // ->join('accounting_warehouses', function($join) {
        //     $join->on('accounting_warehouses.id', '=', 'acc.accounting_warehouse_id')
        //     ->where('accounting_warehouses.is_import_export_direct', '=', 1)
        //      ->where('accounting_warehouses.company_id', '=', 1); // Công ty hà nội
        // })
        // ->select(['acc.product_id as product_id', DB::raw('SUM(acc_logs.change) as qty')])
        // ->groupBy(['acc.product_id', 'acc_logs.company_id'])
        // ->where('qty', '>', 0)->get();

        // $employee = Employee::findOrFail(34); // Đào thị thúy



        // Nhập cho Hải phòng
        // $acc_stocks = DB::table('accounting_stocks as acc')
        // ->join('accounting_stock_logs as acc_logs', 'acc.id', '=', 'acc_logs.accounting_stock_id')
        // ->join('accounting_warehouses', function($join) {
        //     $join->on('accounting_warehouses.id', '=', 'acc.accounting_warehouse_id')
        //     ->where('accounting_warehouses.is_import_export_direct', '=', 1)
        //     ->where('accounting_warehouses.company_id', '=', 2); // Công ty Hải phòng
        // })
        // ->select(['acc.product_id as product_id', DB::raw('SUM(acc_logs.change) as qty')])
        // ->groupBy(['acc.product_id', 'acc_logs.company_id'])
        // ->where('qty', '>', 0)->get();

        // $employee = Employee::findOrFail(333); // Nguyễn Thu Thủy (Hải Phòng)
        // foreach ($acc_stocks as $acc) {
        //     $product_import_direct = ProductImportDirectDetail::where('product_id', $acc->product_id)->select(['product_id', DB::raw('SUM(qty) as qty')])->groupBy(['product_id'])->first();
        //     $product_import_direct_detail = new ProductImportDirectDetail();
        //     if (isset($product_import_direct)) {
        //         if ($acc->qty > $product_import_direct->qty) {
        //             $qty = $acc->qty - $product_import_direct->qty;
        //             $product_import_direct_detail->employee_id = $employee->id;
        //             $product_import_direct_detail->company_id = $employee->info->company_id;
        //             $product_import_direct_detail->department_id = $employee->info->department_id;
        //             $product_import_direct_detail->part_id = $employee->info->part_id ?? null;
        //             $product_import_direct_detail->product_id = $acc->product_id;
        //             $product_import_direct_detail->objectable_id = null;
        //             $product_import_direct_detail->objectable_type = AccountingStockLog::class;
        //             $product_import_direct_detail->qty = 0;

        //             $product_import_direct_detail_log = new ProductImportDirectDetailLog();

        //             $product_import_direct_detail_log->objectable_id = null;
        //             $product_import_direct_detail_log->objectable_type = AccountingStockLog::class;

        //             $product_import_direct_detail_log->qty_before = $product_import_direct_detail->qty;
        //             $product_import_direct_detail_log->change = $qty;

        //             $product_import_direct_detail->qty += $qty;
        //             $product_import_direct_detail->save();

        //             $product_import_direct_detail_log->product_import_direct_detail_id = $product_import_direct_detail->id;
        //             $product_import_direct_detail_log->qty_after = $product_import_direct_detail->qty;
        //             $product_import_direct_detail_log->save();
        //         }
        //     } else {
        //         $qty = $acc->qty;
        //         $product_import_direct_detail->employee_id = $employee->id;
        //         $product_import_direct_detail->company_id = $employee->info->company_id;
        //         $product_import_direct_detail->department_id = $employee->info->department_id;
        //         $product_import_direct_detail->part_id = $employee->info->part_id ?? null;
        //         $product_import_direct_detail->product_id = $acc->product_id;
        //         $product_import_direct_detail->objectable_id = null;
        //         $product_import_direct_detail->objectable_type = AccountingStockLog::class;
        //         $product_import_direct_detail->qty = 0;

        //         $product_import_direct_detail_log = new ProductImportDirectDetailLog();

        //         $product_import_direct_detail_log->objectable_id = null;
        //         $product_import_direct_detail_log->objectable_type = AccountingStockLog::class;

        //         $product_import_direct_detail_log->qty_before = $product_import_direct_detail->qty;
        //         $product_import_direct_detail_log->change = $qty;

        //         $product_import_direct_detail->qty += $qty;
        //         $product_import_direct_detail->save();

        //         $product_import_direct_detail_log->product_import_direct_detail_id = $product_import_direct_detail->id;
        //         $product_import_direct_detail_log->qty_after = $product_import_direct_detail->qty;
        //         $product_import_direct_detail_log->save();
        //     }
        // }



        // Nhập cho Bùi thị Thịnh miền trung
        // $products = ProductImportDetail::where('parent_id', 7734)->get();
        // $employee = Employee::findOrFail(408); // Bùi Thị Thịnh (Cn miền Trung)

        // foreach ($products as $product) {
        //     $product_import_direct_detail = new ProductImportDirectDetail();
        //         $qty = $product->import_qty;
        //         $product_import_direct_detail->employee_id = $employee->id;
        //         $product_import_direct_detail->company_id = 1;
        //         $product_import_direct_detail->department_id = null;
        //         $product_import_direct_detail->part_id = null;
        //         $product_import_direct_detail->product_id = $product->product_id;
        //         $product_import_direct_detail->objectable_id = null;
        //         $product_import_direct_detail->objectable_type = AccountingStockLog::class;
        //         $product_import_direct_detail->qty = 0;

        //         $product_import_direct_detail_log = new ProductImportDirectDetailLog();

        //         $product_import_direct_detail_log->objectable_id = null;
        //         $product_import_direct_detail_log->objectable_type = AccountingStockLog::class;

        //         $product_import_direct_detail_log->qty_before = $product_import_direct_detail->qty;
        //         $product_import_direct_detail_log->change = $qty;

        //         $product_import_direct_detail->qty += $qty;
        //         $product_import_direct_detail->save();

        //         $product_import_direct_detail_log->product_import_direct_detail_id = $product_import_direct_detail->id;
        //         $product_import_direct_detail_log->qty_after = $product_import_direct_detail->qty;
        //         $product_import_direct_detail_log->save();
        // }

        // Nhập cho Bùi thị Thịnh miền trung
        // $products = ProductImportDetail::where('parent_id', 8146)->where('product_id', 7356)->get();
        // $employee = Employee::findOrFail(333); // Nguyễn Thu Thủy (Hải Phòng)

        // foreach ($products as $product) {
        //     $product_import_direct_detail = new ProductImportDirectDetail();
        //         $qty = $product->import_qty;
        //         $product_import_direct_detail->employee_id = $employee->id;
        //         $product_import_direct_detail->company_id = 1;
        //         $product_import_direct_detail->department_id = null;
        //         $product_import_direct_detail->part_id = null;
        //         $product_import_direct_detail->product_id = $product->product_id;
        //         $product_import_direct_detail->objectable_id = null;
        //         $product_import_direct_detail->objectable_type = AccountingStockLog::class;
        //         $product_import_direct_detail->qty = 0;

        //         $product_import_direct_detail_log = new ProductImportDirectDetailLog();

        //         $product_import_direct_detail_log->objectable_id = null;
        //         $product_import_direct_detail_log->objectable_type = AccountingStockLog::class;

        //         $product_import_direct_detail_log->qty_before = $product_import_direct_detail->qty;
        //         $product_import_direct_detail_log->change = $qty;

        //         $product_import_direct_detail->qty += $qty;
        //         $product_import_direct_detail->save();

        //         $product_import_direct_detail_log->product_import_direct_detail_id = $product_import_direct_detail->id;
        //         $product_import_direct_detail_log->qty_after = $product_import_direct_detail->qty;
        //         $product_import_direct_detail_log->save();
        // }

        // Nhập cho Nguyễn Văn Tường
        // $products = ProductImportDetail::where('parent_id', 8183)->get();
        // $employee = Employee::findOrFail(130); // Nguyễn Văn Tường

        // foreach ($products as $product) {
        //     $product_import_direct_detail = new ProductImportDirectDetail();
        //         $qty = $product->import_qty;
        //         $product_import_direct_detail->employee_id = $employee->id;
        //         $product_import_direct_detail->company_id = 1;
        //         $product_import_direct_detail->department_id = null;
        //         $product_import_direct_detail->part_id = null;
        //         $product_import_direct_detail->product_id = $product->product_id;
        //         $product_import_direct_detail->objectable_id = null;
        //         $product_import_direct_detail->objectable_type = AccountingStockLog::class;
        //         $product_import_direct_detail->qty = 0;

        //         $product_import_direct_detail_log = new ProductImportDirectDetailLog();

        //         $product_import_direct_detail_log->objectable_id = null;
        //         $product_import_direct_detail_log->objectable_type = AccountingStockLog::class;

        //         $product_import_direct_detail_log->qty_before = $product_import_direct_detail->qty;
        //         $product_import_direct_detail_log->change = $qty;

        //         $product_import_direct_detail->qty += $qty;
        //         $product_import_direct_detail->save();

        //         $product_import_direct_detail_log->product_import_direct_detail_id = $product_import_direct_detail->id;
        //         $product_import_direct_detail_log->qty_after = $product_import_direct_detail->qty;
        //         $product_import_direct_detail_log->save();
        // }

        // $products = ProductImportDetail::where('parent_id', 9055)->get();
        // $employee = Employee::findOrFail(159); // Đặng Đỗ Minh Hằng updated_at 2024/05/07

        // $product_import_direct_details = ProductImportDirectDetail::where('employee_id', $employee->id)->where('qty', '>', 0)->get();
        // foreach ($product_import_direct_details as $item) {
        //     $item->qty = 0;
        //     $item->save();

        //     $product_import_direct_detail_log = ProductImportDirectDetailLog::where('product_import_direct_detail_id', $item->id)->get();
        //     foreach ($product_import_direct_detail_log as $log) {
        //         $log->qty_before = 0;
        //         $log->change = 0;
        //         $log->qty_after = 0;

        //         $log->save();
        //     }
        // }


        // Nhập cho Nguyễn Thị Thu Hiền
        // $products = ProductImportDetail::where('parent_id', 7616)->where('product_id', 26354)->get();
        // $employee = Employee::findOrFail(305); // Nguyễn Thị Thu Hiền

        // foreach ($products as $product) {
        //     $product_import_direct_detail = new ProductImportDirectDetail();
        //         $qty = $product->import_qty;
        //         $product_import_direct_detail->employee_id = $employee->id;
        //         $product_import_direct_detail->company_id = 1;
        //         $product_import_direct_detail->department_id = null;
        //         $product_import_direct_detail->part_id = null;
        //         $product_import_direct_detail->product_id = $product->product_id;
        //         $product_import_direct_detail->objectable_id = $product->id;
        //         $product_import_direct_detail->objectable_type = ProductImportDetail::class;
        //         $product_import_direct_detail->qty = 0;

        //         $product_import_direct_detail_log = new ProductImportDirectDetailLog();

        //         $product_import_direct_detail_log->objectable_id = $product->id;
        //         $product_import_direct_detail_log->objectable_type = ProductImportDetail::class;

        //         $product_import_direct_detail_log->qty_before = $product_import_direct_detail->qty;
        //         $product_import_direct_detail_log->change = $qty;

        //         $product_import_direct_detail->qty += $qty;
        //         $product_import_direct_detail->save();

        //         $product_import_direct_detail_log->product_import_direct_detail_id = $product_import_direct_detail->id;
        //         $product_import_direct_detail_log->qty_after = $product_import_direct_detail->qty;
        //         $product_import_direct_detail_log->save();
        // }

        // Nhập cho Nguyễn Bá Lộc (10/09/2024)
        // $products = ProductImportDetailCustomer::where('product_import_id', 13481)->where('product_id', 16224)->where('allocation', 0)->get();
        // $employee = Employee::findOrFail(610); // Nguyễn Bá Lộc (10/09/2024)

        // foreach ($products as $product) {
        //     $product_import_direct_detail = new ProductImportDirectDetail();
        //         $qty = $product->qty;
        //         $product_import_direct_detail->employee_id = $employee->id;
        //         $product_import_direct_detail->company_id = 1;
        //         $product_import_direct_detail->department_id = null;
        //         $product_import_direct_detail->part_id = null;
        //         $product_import_direct_detail->product_id = $product->product_id;
        //         $product_import_direct_detail->objectable_id = $product->id;
        //         $product_import_direct_detail->objectable_type = ProductImportDetailCustomer::class;
        //         $product_import_direct_detail->qty = 0;

        //         $product_import_direct_detail_log = new ProductImportDirectDetailLog();

        //         $product_import_direct_detail_log->objectable_id = $product->id;
        //         $product_import_direct_detail_log->objectable_type = ProductImportDetailCustomer::class;

        //         $product_import_direct_detail_log->qty_before = $product_import_direct_detail->qty;
        //         $product_import_direct_detail_log->change = $qty;

        //         $product_import_direct_detail->qty += $qty;
        //         $product_import_direct_detail->save();

        //         $product_import_direct_detail_log->product_import_direct_detail_id = $product_import_direct_detail->id;
        //         $product_import_direct_detail_log->qty_after = $product_import_direct_detail->qty;
        //         $product_import_direct_detail_log->save();
        // }

        // Nhập cho Bick Pkuong (21/09/2024)
        // $products = ProductImportDetailCustomer::where('product_import_id', 13662)->where('allocation', 1)->get();
        // $employee = Employee::findOrFail(590); // Nguyễn Bá Lộc (10/09/2024)

        // foreach ($products as $product) {
        //     $product_import_direct_detail = new ProductImportDirectDetail();
        //         $qty = $product->qty;
        //         $product_import_direct_detail->employee_id = $employee->id;
        //         $product_import_direct_detail->company_id = 1;
        //         $product_import_direct_detail->department_id = null;
        //         $product_import_direct_detail->part_id = null;
        //         $product_import_direct_detail->product_id = $product->product_id;
        //         $product_import_direct_detail->objectable_id = $product->id;
        //         $product_import_direct_detail->objectable_type = ProductImportDetailCustomer::class;
        //         $product_import_direct_detail->qty = 0;

        //         $product_import_direct_detail_log = new ProductImportDirectDetailLog();

        //         $product_import_direct_detail_log->objectable_id = $product->id;
        //         $product_import_direct_detail_log->objectable_type = ProductImportDetailCustomer::class;

        //         $product_import_direct_detail_log->qty_before = $product_import_direct_detail->qty;
        //         $product_import_direct_detail_log->change = $qty;

        //         $product_import_direct_detail->qty += $qty;
        //         $product_import_direct_detail->save();

        //         $product_import_direct_detail_log->product_import_direct_detail_id = $product_import_direct_detail->id;
        //         $product_import_direct_detail_log->qty_after = $product_import_direct_detail->qty;
        //         $product_import_direct_detail_log->save();
        // }


        // // Nhập cho Ngô Xuân Cường (18/12/2024)
        // $products = ProductImportDetailCustomer::where('product_import_id', 16667)->where('product_id', 16285)->where('allocation', 0)->get();
        // $employee = Employee::findOrFail(484); // Ngô Xuân Cường (18/12/2024)

        // // Nhập cho Nguyễn Đức Khiêm (18/12/2024)
        // $products = ProductImportDetailCustomer::where('product_import_id', 12218)->where('allocation', 1)->get();
        // $employee = Employee::findOrFail(834); // Nguyễn Đức Khiêm (18/12/2024)

        // Nhập cho Hoàng quốc việt (20/02/2025)
        $products = ProductImportDetailCustomer::where('product_import_id', 13453)->where('allocation', 1)->get();
        $employee = Employee::findOrFail(219); // Hoàng quốc việt (20/02/2025)

        foreach ($products as $product) {
            $product_import_direct_detail = new ProductImportDirectDetail();

            $qty = $product->qty;
            $product_import_direct_detail->employee_id = $employee->id;
            $product_import_direct_detail->company_id = 1;
            $product_import_direct_detail->department_id = null;
            $product_import_direct_detail->part_id = null;
            $product_import_direct_detail->product_id = $product->product_id;
            $product_import_direct_detail->objectable_id = $product->id;
            $product_import_direct_detail->objectable_type = ProductImportDetailCustomer::class;
            $product_import_direct_detail->qty = 0;

            $product_import_direct_detail_log = new ProductImportDirectDetailLog();

            $product_import_direct_detail_log->objectable_id = $product->id;
            $product_import_direct_detail_log->objectable_type = ProductImportDetailCustomer::class;

            $product_import_direct_detail_log->qty_before = $product_import_direct_detail->qty;
            $product_import_direct_detail_log->change = $qty;

            $product_import_direct_detail->qty += $qty;
            $product_import_direct_detail->save();

            $product_import_direct_detail_log->product_import_direct_detail_id = $product_import_direct_detail->id;
            $product_import_direct_detail_log->qty_after = $product_import_direct_detail->qty;
            $product_import_direct_detail_log->save();
        }
    }
}
