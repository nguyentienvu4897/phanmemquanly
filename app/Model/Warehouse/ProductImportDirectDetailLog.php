<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;

class ProductImportDirectDetailLog extends Model
{
    public function objectable() {
        return $this->morphTo();
    }

    public function product_import_direct_detail() {
        return $this->belongsTo(ProductImportDirectDetail::class, 'product_import_direct_detail_id', 'id');
    }
}
