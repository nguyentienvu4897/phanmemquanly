<?php

namespace App\Model\Warehouse;
use Illuminate\Database\Eloquent\Model;

class TransferProductAllocationDetail extends Model
{
    public function employee() {
        return $this->belongsTo( 'App\Employee', 'employee_id', 'id' );
    }

    public function product() {
        return $this->belongsTo( 'App\Product', 'product_id', 'id' );
    }

    public function parent() {
        return $this->belongsTo(TransferProductAllocation::class, 'parent_id', 'id');
    }
}
