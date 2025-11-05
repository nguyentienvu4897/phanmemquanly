<?php

namespace App\Model\Warehouse;

use App\Model\Order\BuyContractProductDetail2;
use Illuminate\Database\Eloquent\Model;

class ProductImportDetailAccounting extends Model
{
    public function product () {
        return $this->belongsTo('App\Product', 'product_id','id');
    }

    public function product_import_detail () {
        return $this->belongsTo(ProductImportDetail::class, 'product_import_detail_id','id');
    }

    


}
