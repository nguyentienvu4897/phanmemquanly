<?php

namespace App\Model\Warehouse;

use App\Model\Order\BuyContractProductDetail2;
use Illuminate\Database\Eloquent\Model;

class ProductExportDetailAccounting extends Model
{

    protected $table = 'product_export_detail_accounting';

    public function product () {
        return $this->belongsTo('App\Product', 'product_id','id');
    }

    public function product_export_detail () {
        return $this->belongsTo(ProductExportDetail::class, 'product_export_detail_id','id');
    }

    public function parent () {
        return $this->belongsTo(ProductExport::class, 'product_export_id','id');
    }

}
