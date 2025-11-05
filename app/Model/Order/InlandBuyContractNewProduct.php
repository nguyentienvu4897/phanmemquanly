<?php

namespace App\Model\Order;
use Illuminate\Database\Eloquent\Model;

class InlandBuyContractNewProduct extends Model
{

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
        return $this->hasMany('App\Model\Order\InlandBuyContractNewProductDetail', 'parent_id', 'id');
    }

    public function units() {
        return $this->hasMany('App\Model\Product\ProductUnit', 'product_id', 'product_id');
    }

    public function inland_purchase_invoice ()
    {
        return $this->belongsTo(InlandPurchaseInvoice::class, 'pi_number', 'pi_number');
    }

    public function inland_purchase_invoice_product()
    {
        return $this->belongsTo(InlandPurchaseInvoiceProduct::class, 'inland_purchase_invoice_product_id', 'id');
    }

    public static function getDataForAnnex($contract_id, $product_id)
    {
        $product = InlandBuyContractNewProduct::query()->select([
            '*', 'id as inland_buy_contract_new_product_id'
        ])
        ->with([
            'details' => function ($q) {
                $q->select(['*', 'id as inland_buy_contract_new_detail_id'])->where('available_qty', '>', 0)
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
