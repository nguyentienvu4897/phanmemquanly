<?php

namespace App\Model\Order;
use Illuminate\Database\Eloquent\Model;

class BuyContractProduct2 extends Model
{
    protected $table = "buy_contract_product2";

    public function unit() {
        return $this->belongsTo( 'App\Model\Product\Unit', 'unit_id', 'id' );
    }

    public function model() {
        return $this->belongsTo( 'App\Model\Product\ProductModel', 'model_id', 'id' );
    }

    public function product() {
        return $this->belongsTo( 'App\Product', 'product_id', 'id' );
    }

    public function details() {
        return $this->hasMany('App\Model\Order\BuyContractProductDetail2', 'parent_id', 'id');
    }

    public function units() {
        return $this->hasMany('App\Model\Product\ProductUnit', 'product_id', 'product_id');
    }

    public function purchase_invoice ()
    {
        return $this->belongsTo(PurchaseInvoice::class, 'pi_number', 'pi_number');
    }

    public function purchase_invoice_product()
    {
        return $this->belongsTo(PurchaseInvoiceProduct::class, 'purchase_invoice_product_id', 'id');
    }
    public static function getDataForAnnex($contract_id, $product_id)
    {
        $product = BuyContractProduct2::query()->select([
            '*', 'id as buy_contract_product2_id'
        ])
        ->with([
            'details' => function ($q) {
                $q->select(['*', 'id as buy_contract_detail2_id'])->where('available_qty', '>', 0)
                ->with([
                    'order_request.employee_create.info.department',
                    'order_summary'
                ]);
            },
            'product.units'
        ])
        ->where('parent_id', $contract_id)
        ->where('product_id', $product_id)
        ->first();
        return $product;
    }
}
