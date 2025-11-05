<?php

namespace App\Model\Product;

use Illuminate\Database\Eloquent\Model;

class ProductVersion extends Model
{
    protected $fillable = [
        'product_id', 'time', 'product_data', 'updated_by ', 'created_by'
    ];

    public function histories () {
        return $this->hasMany('App\Model\Product\ProductHistory','product_version_id','id');
    }

    public function user() {
        return $this->belongsTo( 'App\Employee', 'created_by', 'id' );
    }
}
