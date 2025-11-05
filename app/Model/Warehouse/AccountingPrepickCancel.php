<?php

namespace App\Model\Warehouse;

use App\Employee;
use Illuminate\Database\Eloquent\Model;
use App\BaseModel;
use Auth;
use \Carbon\Carbon;
use App\Product;
use App\Model\Product\Unit;
use DB;
use App\Model\Product\ProductUnit;
use Illuminate\Support\Facades\Redis;
use App\Model\Common\Notification;

class AccountingPrepickCancel extends BaseModel
{
    public function products() {
        return $this->hasMany(AccountingPrepickCancelDetail::class, 'accounting_prepick_cancel_id','id');
    }

    public function employeeCancel () {
        return $this->belongsTo(Employee::class, 'employee_id','id');
    }

    public static function getDataForShow($id) {
        $result = self::where('id', $id)
            ->with([
                'employee_create' => withInfo(),
                'employeeCancel' => withInfo(),
                'products.customers.customer',
            ])
            ->firstOrFail();
        return $result;
    }

    public static function searchByFilter($request) {
        $result = self::with([
            'products',
            'employee_create' => withInfo(),
            'employeeCancel' => withInfo(),
        ]);

        $logged_user = Auth::user();


        if (!empty($request->company)) {
            $result = $result->where('company_id', $request->company);
        } else {
            $result = $result->where('company_id', $logged_user->info->company_id);
        }

        if (!empty($request->product)) {
            $result = $result->whereHas('products', function ($q) use ($request) {
                $q->where('product_name', 'like', '%' . $request->product . '%')
                    ->orWhere('product_code', 'like', '%' . $request->product . '%');
            });
        }

        if (!empty($request->from_date)) {
            $from_date = !empty($request->from_date) ? Carbon::createFromFormat('d/m/Y', $request->from_date)->format('Y-m-d') : date('Y-m-d');

            $result = $result->where('created_at', '>=', $from_date);
        }

        if (!empty($request->to_date)) {
            $to_date = !empty($request->to_date) ? Carbon::createFromFormat('d/m/Y', $request->to_date)->format('Y-m-d') : date('Y-m-d');

            $result = $result->where('created_at', '<=', $to_date);
        }


         if (!empty($request->employee_id)) {
             $result = $result->where('employee_id', $request->employee_id);
         }

        if (!empty($request->created_by)) {
            $result = $result->where('created_by', $request->created_by);
        }

        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%'.$request->code.'%');
        }

        if (empty($request->get('order'))) {
            $result = $result->orderBy('created_at', 'DESC');
        }

        return $result;
    }

    public function generateCode() {
        $this->code = "KTPHHG-".generateCode(5, $this->id);
        $this->save();
    }

    public function validateProducts($products) {
        $valid = false;
        foreach ($products as $product) {
            foreach ($product['customers'] as $customer) {
                if ($customer['qty'] > 0) $valid = true;
                if ($customer['qty'] <= 0) continue;
                $params = [
                    'unit_id' => $customer['unit_id'],
                    'employee_id' => $this->employee_id,
                    'customer_id' => $customer['customer_id']
                ];
                $product = Product::getAccountingStockDetail($customer['product_id'], [], $params);
                if (!$product || $product->prepick_qty < $customer['qty']) return false;
            }
        }

        return $valid;

    }

    public function syncProducts($products) {
        AccountingPrepickCancelDetail::where('accounting_prepick_cancel_id', $this->id)->delete();
        foreach ($products as $p) {
            $product = Product::findOrFail($p['product_id']);
            $detail = new AccountingPrepickCancelDetail();
            $detail->product_id = $p['product_id'];
            $detail->product_name = $product->name;
            $detail->model_id = $product->model_id;
            $detail->model_name = $product->model->name;
            $detail->brand_id = $product->brand_id;
            $detail->brand_name = $product->brand->name;
            $detail->product_code = $product->code;
            $detail->accounting_prepick_cancel_id = $this->id;
            $detail->save();

            $detail->syncCustomers($p['customers']);

        }


    }

    public function canView() {
        if (Auth::user()->isWarehouseAccountant($this->warehouse_id)) return true;
        if ($this->created_by == Auth::user()->id) return true;
        return false;
    }

    public function updateWarehouse() {
        $employee_id = $this->employee_id;
        foreach ($this->products as $product) {
            foreach ($product->customers as $customer) {
                $prepick_details = PrepickDetail::where('product_id', $customer->product_id)
                    ->where('employee_id', $employee_id)
                    ->where('customer_id', $customer->customer_id)
                    ->where('qty', '>', 0)
                    ->orderBy('expire_date', 'ASC')
                    ->get();

                $tmp_qty = $customer->cancel_qty;
                foreach($prepick_details as $prepick) {
                    $prepick_log = new PrepickLog();
                    $prepick_log->prepick_detail_id = $prepick->id;
                    $prepick_log->objectable_id = $customer->id;
                    $prepick_log->objectable_type = get_class($customer);
                    $prepick_log->qty_before = $prepick->qty;
                    if ($prepick->qty > $tmp_qty) {
                        $prepick->qty -= $tmp_qty;
                        $prepick_log->change = -$tmp_qty;
                        $prepick->save();
                        $tmp_qty = 0;
                    } else {
                        $tmp_qty = $tmp_qty - $prepick->qty;
                        $prepick_log->change = -$prepick->qty;
                        $prepick->qty = 0;
                        $prepick->save();
                    }
                    $prepick_log->qty_after = $prepick->qty;
                    $prepick_log->save();
                    if ($tmp_qty == 0) break;
                }
            }

        }
    }
}
