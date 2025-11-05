<?php

namespace App\Model\Warehouse;

use App\Model\Order\Invoice2ProductGuarantee;
use App\Model\Order\PurchaseInvoice;
use Illuminate\Database\Eloquent\Model;

class CustomDeclarationProduct extends Model
{
    protected $fillable = [
        'custom_declaration_id',
        'pi_number',
        'pi_date',
        'product_id',
        'product_name',
        'product_code',
        'model_id',
        'model_name',
        'brand_id',
        'brand_name',
        'unit_id',
        'unit_name',
        'all_barcodes',
        'unit_coefficient',
        'qty',
        'price',
        'amount',
        'price_exchange',
        'amount_exchange',
        'cost_supplier',
        'cost_foreign',
        'amount_for_tax_tmp',
        'amount_for_tax',
        'import_tax',
        'amount_import_tax',
        'environment_tax_coefficient',
        'need_environment_tax',
        'amount_environment_tax',
        'anti_dumping_duty',
        'amount_anti_dumping_duty',
        'amount_after_vat',
        'vat_percent',
        'vat_cost'
    ];

    public function unit() {
        return $this->belongsTo( 'App\Model\Product\Unit', 'unit_id', 'id' );
    }

    public function model() {
        return $this->belongsTo( 'App\Model\Product\ProductModel', 'model_id', 'id' );
    }

    public function product() {
        return $this->belongsTo( 'App\Product', 'product_id', 'id' );
    }

    public function details () {
        return $this->hasMany(CustomDeclarationProductDetail::class, 'custom_declaration_product_id', 'id');
    }

    public function invoice_product_guarantee () {
        return $this->belongsTo(Invoice2ProductGuarantee::class, 'invoice_product_guarantee_id', 'id');
    }

    public function purchase_invoice () {
        return $this->belongsTo(PurchaseInvoice::class, 'pi_number', 'pi_number');
    }

}
