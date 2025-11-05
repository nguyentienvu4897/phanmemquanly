<?php

namespace App\Model\Warehouse;

use App\Model\Order\Invoice2ProductGuarantee;
use App\Model\Order\InvoiceProduct2;
use App\Model\Order\PurchaseInvoice;
use Illuminate\Database\Eloquent\Model;

class OrderImportRequestProduct extends Model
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
        return $this->hasMany('App\Model\Warehouse\OrderImportRequestProductDetail', 'parent_id', 'id');
    }

    public function parent() {
        return $this->belongsTo( 'App\Model\Warehouse\OrderImportRequest', 'parent_id', 'id' );
    }

    public function custom_declaration_product () {
        return $this->belongsTo(CustomDeclarationProduct::class, 'custom_declaration_product_id', 'id');
    }

    public function invoice_product_guarantee () {
        return $this->belongsTo(Invoice2ProductGuarantee::class, 'invoice_product_guarantee_id', 'id');
    }

    public function invoice_product () {
        return $this->belongsTo(InvoiceProduct2::class, 'invoice_product2_id', 'id');
    }

    public function purchase_invoice () {
        return $this->belongsTo(PurchaseInvoice::class, 'pi_number', 'pi_number');
    }

}
