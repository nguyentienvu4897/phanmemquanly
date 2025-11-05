<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;

class BorrowSellProductDetail extends Model
{
    public function borrow_sell_request_detail () {
        return $this->belongsTo(BorrowSellRequestProductDetail::class, 'borrow_sell_request_detail_id', 'id');
    }

    public function product_export_request () {
        return $this->belongsTo('App\Model\Warehouse\ProductExportRequest', 'product_export_request_id','id');
    }

    public function product_export_request_detail () {
        return $this->belongsTo('App\Model\Warehouse\ProductExportRequestDetail', 'product_export_request_detail_id','id');
    }

    public function product () {
        return $this->belongsTo('App\Product', 'product_id','id');
    }

    public function unit () {
        return $this->belongsTo('App\Model\Product\Unit', 'unit_id','id');
    }

    public function parent () {
        return $this->belongsTo('App\Model\Warehouse\BorrowSellProduct', 'parent_id','id');
    }
}
