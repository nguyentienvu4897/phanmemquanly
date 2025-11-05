<?php

use App\Employee;
use App\Model\Order\BuyContractProductDetail2;
use App\Model\Warehouse\PrepickDetail;
use App\Model\Warehouse\PrepickLog;
use App\Model\Warehouse\ProductImportDetail;
use App\Model\Warehouse\ProductImportDetailCustomer;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReRunPrepickDetail extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::beginTransaction();
        try{
            $perpick_details = PrepickDetail::query()
            ->select(['id','customer_id', 'employee_id', 'qty', 'expire_date', 'created_at'])
            ->whereNull('objectable_id')
            ->whereNull('objectable_type')
            ->whereNull('product_id')
            ->get();
            foreach ($perpick_details as $prepick_detail) {
                $import_foreign_customers = ProductImportDetailCustomer::query()->select([
                    'pidc.id',
                    'pidc.customer_id',
                    'pidc.product_id',
                    'pidc.expire_prepick_date',
                    'pidc.qty',
                    'pidc.unit_coefficient',
                    'pidc.created_at',
                    'or2.created_by'
                ])
                ->from('product_import_detail_customers as pidc')
                ->leftJoin('product_imports as pis', 'pidc.product_import_id', '=', 'pis.id')
                ->leftJoin('order_request2 as or2', 'pidc.order_request2_id', '=', 'or2.id')
                ->where('pis.type', 11)
                ->where('pidc.allocation', 1)
                ->where('pidc.customer_id', $prepick_detail->customer_id)
                ->where('pidc.expire_prepick_date', $prepick_detail->expire_date)
                ->where('or2.created_by', $prepick_detail->employee_id)
                ->get();
                foreach ($import_foreign_customers as $customer) {
                    $employee_id = $customer->created_by;
                    $expire_date = $customer->expire_prepick_date;
                    $customer_id = $customer->customer_id;
                    $this->prepick($customer, $employee_id, $customer_id, $expire_date);
                }
                if (count($import_foreign_customers) > 0) {
                    PrepickLog::query()->where('prepick_detail_id', $prepick_detail->id)->delete();
                    $prepick_detail->delete();
                }

                $import_inland_new_customers = ProductImportDetailCustomer::query()->select([
                    'pidc.id',
                    'pidc.customer_id',
                    'pidc.product_id',
                    'pidc.expire_prepick_date',
                    'pidc.qty',
                    'pidc.unit_coefficient',
                    'pidc.created_at',
                    'or2.created_by'
                    ])
                ->from('product_import_detail_customers as pidc')
                ->leftJoin('product_imports as pis', 'pidc.product_import_id', '=', 'pis.id')
                ->leftJoin('inland_order_request_news as or2', 'pidc.inland_order_request_new_id', '=', 'or2.id')
                ->where('pis.type', 15)
                ->where('pidc.allocation', 1)
                ->where('pidc.customer_id', $prepick_detail->customer_id)
                ->where('pidc.expire_prepick_date', $prepick_detail->expire_date)
                ->where('or2.created_by', $prepick_detail->employee_id)
                ->get();

                foreach ($import_inland_new_customers as $inland_new_customer) {
                    $employee_id = $inland_new_customer->created_by;
                    $expire_date = $inland_new_customer->expire_prepick_date;
                    $customer_id = $inland_new_customer->customer_id;
                    $this->prepick($inland_new_customer, $employee_id, $customer_id, $expire_date);
                }
                if (count($import_inland_new_customers) > 0) {
                    PrepickLog::query()->where('prepick_detail_id', $prepick_detail->id)->delete();
                    $prepick_detail->delete();
                }

                $import_inland_customers = ProductImportDetailCustomer::query()->select([
                    'pidc.id',
                    'pidc.customer_id',
                    'pidc.product_id',
                    'pidc.expire_prepick_date',
                    'pidc.qty',
                    'pidc.unit_coefficient',
                    'pidc.created_at',
                    'or2.created_by'
                ])
                ->from('product_import_detail_customers as pidc')
                ->leftJoin('product_imports as pis', 'pidc.product_import_id', '=', 'pis.id')
                ->leftJoin('inland_order_requests as or2', 'pidc.inland_order_request_id', '=', 'or2.id')
                ->where('pis.type', 2)
                ->where('pidc.allocation', 1)
                ->where('pidc.customer_id', $prepick_detail->customer_id)
                ->where('pidc.expire_prepick_date', $prepick_detail->expire_date)
                ->where('or2.created_by', $prepick_detail->employee_id)
                ->get();

                foreach ($import_inland_customers as $inland_customer) {
                    $employee_id = $inland_customer->created_by;
                    $expire_date = $inland_customer->expire_prepick_date;
                    $customer_id = $inland_customer->customer_id;
                    $this->prepick($inland_customer, $employee_id, $customer_id, $expire_date);
                }
                if (count($import_inland_customers) > 0) {
                    PrepickLog::query()->where('prepick_detail_id', $prepick_detail->id)->delete();
                    $prepick_detail->delete();
                }

                $import_details = ProductImportDetail::query()
                ->select([
                    'pids.id',
                    'pids.expire_prepick_date' ,
                    'pir.customer_id',
                    'pis.employee_created_request_id',
                    'pids.qty',
                    'pids.unit_coefficient',
                    'pids.product_id'
                ])
                ->from('product_import_details as pids')
                ->leftJoin('product_imports as pis', 'pids.parent_id', '=', 'pis.id')
                ->leftJoin('product_import_requests as pir', 'pis.product_import_request_id', '=', 'pir.id')
                ->where('pis.type', 14)
                ->where('pir.customer_id', $prepick_detail->customer_id)
                ->where('pids.expire_prepick_date', $prepick_detail->expire_date)
                ->where('pis.employee_created_request_id', $prepick_detail->employee_id)
                ->get();

                foreach ($import_details as $p) {
                    $employee_id = $p->employee_created_request_id;
                    $expire_date = $p->expire_prepick_date;
                    $customer_id = $p->customer_id;
                    $this->prepick($p, $employee_id, $customer_id, $expire_date);
                }
                if (count($import_details) > 0) {
                    PrepickLog::query()->where('prepick_detail_id', $prepick_detail->id)->delete();
                    $prepick_detail->delete();
                }

            }
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            dd($e);
        }

    }

    public function prepick($detail, $employee_id, $customer_id, $expire_date)
    {
        $qty = $detail->qty * $detail->unit_coefficient;
        if (!$qty || $qty < 0) dd('error qty');
        $product_id = $detail->product_id;
        if (!$product_id) dd('error product_id');
        $employee = Employee::query()->with(['info'])->find($employee_id);
        if (!$employee_id) dd('error employee_id');
        $prepick_detail = PrepickDetail::query()
            ->where('employee_id', $employee_id)
            ->where('customer_id', $customer_id)
            ->where('expire_date', $expire_date)
            ->where('product_id', $product_id)
            ->first();
        if (!$prepick_detail) {
            $prepick_detail = new PrepickDetail();
            $prepick_detail->employee_id = $employee_id;
            $prepick_detail->customer_id = $customer_id;
            $prepick_detail->expire_date = $expire_date;
            $prepick_detail->product_id = $product_id;
            $prepick_detail->objectable_id = $detail->id;
            $prepick_detail->objectable_type = get_class($detail);
            $prepick_detail->company_id = $employee->info->company_id;
            $prepick_detail->qty = 0;
        }
        $prepick_log = new PrepickLog();

        $prepick_log->objectable_id = $detail->id;
        $prepick_log->objectable_type = get_class($detail);

        $prepick_log->qty_before = $prepick_detail->qty;
        $prepick_log->change = $qty;

        $prepick_detail->qty += $qty;
        $prepick_detail->save();

        $prepick_log->prepick_detail_id = $prepick_detail->id;
        $prepick_log->qty_after = $prepick_detail->qty;
        $prepick_log->save();

    }
}
