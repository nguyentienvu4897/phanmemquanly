<?php

namespace App\Model\Warehouse;

use App\Model\Product\ProductUnit;
use App\Model\Product\Unit;
use App\Product;
use Illuminate\Database\Eloquent\Model;

class AccountingPrepickCancelDetail extends Model
{
    public function customers() {
        return $this->hasMany(AccountingPrepickCancelDetailCustomer::class, 'accounting_prepick_cancel_detail_id');
    }

    public function product () {
        return $this->belongsTo('App\Product', 'product_id','id');
    }

    public function brand () {
        return $this->belongsTo('App\Model\Product\Brand', 'brand_id','id');
    }

    public function model () {
        return $this->belongsTo('App\Model\Product\ProductModel', 'model_id','id');
    }

    public function syncCustomers($customers) {
        AccountingPrepickCancelDetailCustomer::where('accounting_prepick_cancel_detail_id', $this->id)->delete();
        foreach ($customers as $customer) {
            if ($customer['qty'] <= 0) continue;
            $unit = Unit::findOrFail($customer['unit_id']);
            $product_unit = ProductUnit::where('product_id', $customer['product_id'])
                ->where('unit_id', $customer['unit_id'])
                ->firstOrFail();

            $detailCustomer = new AccountingPrepickCancelDetailCustomer();

            $detailCustomer->product_id = $customer['product_id'];
            $detailCustomer->qty = $customer['qty'];
            $detailCustomer->unit_id = $customer['unit_id'];
            $detailCustomer->unit_name = $unit->name;
            $detailCustomer->unit_coefficient = $product_unit->unit_coefficient;
            $detailCustomer->cancel_qty = $detailCustomer->unit_coefficient * $customer['qty'];
            $detailCustomer->accounting_prepick_cancel_detail_id = $this->id;
            $detailCustomer->customer_id = $customer['customer_id'];
            $detailCustomer->save();
        }

    }

}
